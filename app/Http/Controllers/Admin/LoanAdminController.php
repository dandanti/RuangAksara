<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LoanAdminController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with(['user', 'book'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->tanggal_awal, fn($q) => $q->whereDate('tanggal_pinjam', '>=', $request->tanggal_awal))
            ->when($request->tanggal_akhir, fn($q) => $q->whereDate('tanggal_pinjam', '<=', $request->tanggal_akhir))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->is('petugas/*')) {
            return view('petugas.loans.index', compact('loans'));
        }

        return view('admin.loans.index', compact('loans'));
    }


    public function approve(Loan $loan)
    {
        $loan->update(['status' => 'disetujui']);
        return back();
    }

    public function reject(Loan $loan)
    {
        $loan->update(['status' => 'ditolak']);
        return back();
    }

    public function borrowed(Loan $loan)
    {
        $loan->update(['status' => 'dipinjam']);
        return back();
    }

    public function cancel(Loan $loan)
    {
        $loan->update(['status' => 'dibatalkan']);
        return back();
    }

    public function print(Request $request)
    {
        $loans = Loan::with(['user', 'book'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->tanggal_awal, fn($q) => $q->whereDate('tanggal_pinjam', '>=', $request->tanggal_awal))
            ->when($request->tanggal_akhir, fn($q) => $q->whereDate('tanggal_pinjam', '<=', $request->tanggal_akhir))
            ->latest()
            ->get();

        $judulTanggal = '';

        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $start = Carbon::parse($request->tanggal_awal)->format('d');
            $end = Carbon::parse($request->tanggal_akhir)->translatedFormat('d F Y');

            $judulTanggal = $start . '-' . $end;
        }

        $pdf = Pdf::loadView('admin.loans.print', compact('loans', 'judulTanggal'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-peminjaman.pdf');
    }

    public function returns(Request $request)
    {
        $returnStatuses = $this->returnStatuses();
        $selectedStatus = $request->query('status');

        $loans = $this->returnQuery($request)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        if ($request->is('petugas/*')) {
            return view('petugas.returns.index', compact('loans', 'returnStatuses', 'selectedStatus'));
        }

        return view('admin.returns.index', compact('loans', 'returnStatuses', 'selectedStatus'));
    }

    public function printReturns(Request $request)
    {
        $loans = $this->returnQuery($request)
            ->latest()
            ->get();

        $returnStatuses = $this->returnStatuses();
        $selectedStatus = $request->query('status');
        $judulStatus = $selectedStatus && isset($returnStatuses[$selectedStatus])
            ? ' - ' . $returnStatuses[$selectedStatus]
            : '';

        $pdf = Pdf::loadView('admin.returns.print', compact('loans', 'judulStatus'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream('laporan-pengajuan-pengembalian.pdf');
    }

   public function approveReturn(Loan $loan)
    {
        $loan->update([
            'status' => 'dikembalikan',
            'return_status' => 'disetujui',
            'tanggal_pengembalian' => now()->toDateString(),
            'tanggal_dikembalikan' => now()->toDateString(),
        ]);

        return back()->with('success', 'Pengembalian berhasil disetujui.');
    }

    public function rejectReturn(Loan $loan)
    {
        $loan->update([
            'status' => 'dipinjam',
            'return_status' => 'ditolak',
        ]);

        return back()->with('success', 'Pengembalian ditolak.');
    }

    private function returnStatuses(): array
    {
        return [
            'menunggu_pengembalian' => 'Menunggu Pengembalian',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ];
    }

    private function returnQuery(Request $request)
    {
        $query = Loan::with(['user', 'book'])
            ->where(function ($q) {
                $q->whereNotNull('return_status')
                    ->orWhereIn('status', ['menunggu_pengembalian', 'dikembalikan'])
                    ->orWhere(function ($legacyRejected) {
                        $legacyRejected->where('status', 'dipinjam')
                            ->whereNotNull('catatan_pengembalian');
                    });
            });

        if ($request->filled('status')) {
            $status = $request->query('status');

            $query->where(function ($q) use ($status) {
                $q->where('return_status', $status);

                if ($status === 'menunggu_pengembalian') {
                    $q->orWhere('status', 'menunggu_pengembalian');
                }

                if ($status === 'disetujui') {
                    $q->orWhere('status', 'dikembalikan');
                }

                if ($status === 'ditolak') {
                    $q->orWhere(function ($legacyRejected) {
                        $legacyRejected->where('status', 'dipinjam')
                            ->whereNotNull('catatan_pengembalian');
                    });
                }
            });
        }

        return $query;
    }

    

   
}
