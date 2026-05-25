# Flowchart Role Admin - RuangAksara

Flowchart ini hanya memetakan alur untuk role admin. Menu "Kelola Data Petugas" tetap dimasukkan karena itu adalah fitur yang diakses dari dashboard admin untuk mengelola akun petugas, bukan alur login petugas.

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin membuka halaman login admin<br/>/admin/login]
    B --> C[Isi email dan password admin]
    C --> D{Akun valid dan role admin?}
    D -- Tidak --> E[Tampilkan error<br/>kembali ke login admin]
    E --> C
    D -- Ya --> F[Masuk ke Dashboard Admin<br/>/admin]

    F --> G{Pilih menu admin}

    G --> H[Home / Dashboard]
    H --> H1[Lihat genre terbaru dan buku terbaru]
    H1 --> G

    G --> U[Kelola Data User<br/>/admin/users]
    U --> U1[Lihat daftar user<br/>filter alamat dan pagination]
    U1 --> U2{Aksi data user}
    U2 -- Cetak laporan --> U3[Generate PDF<br/>laporan-data-user.pdf]
    U2 -- Hapus user --> U4{Role data = user?}
    U4 -- Ya --> U5[Hapus akun user]
    U4 -- Tidak --> U6[Tolak aksi hapus]
    U3 --> U1
    U5 --> U1
    U6 --> U1
    U2 -- Kembali ke menu --> G

    G --> AD[Kelola Data Admin<br/>/admin/admin-data]
    AD --> AD1[Lihat daftar admin]
    AD1 --> AD2{Aksi data admin}
    AD2 -- Tambah admin --> AD3[Isi nama dan email admin]
    AD3 --> AD4{Email belum dipakai?}
    AD4 -- Tidak --> AD5[Tampilkan validasi email]
    AD5 --> AD3
    AD4 -- Ya --> AD6[Buat akun admin<br/>password acak]
    AD6 --> AD7{Email password terkirim?}
    AD7 -- Ya --> AD8[Admin baru tersimpan<br/>pesan sukses]
    AD7 -- Tidak --> AD9[Admin baru tersimpan<br/>pesan warning email gagal]
    AD2 -- Edit admin --> AD10[Ubah nama dan email admin]
    AD10 --> AD11{Email tidak dipakai akun lain?}
    AD11 -- Tidak --> AD12[Tampilkan validasi email]
    AD12 --> AD10
    AD11 -- Ya --> AD13[Simpan perubahan admin]
    AD2 -- Hapus admin --> AD14[Hapus akun admin]
    AD8 --> AD1
    AD9 --> AD1
    AD13 --> AD1
    AD14 --> AD1
    AD2 -- Kembali ke menu --> G

    G --> BK[Kelola Data Buku<br/>/admin/books]
    BK --> BK1[Lihat daftar buku<br/>filter genre dan tanggal]
    BK1 --> BK2{Aksi data buku}
    BK2 -- Cetak laporan --> BK3[Generate PDF<br/>laporan-data-buku.pdf]
    BK2 -- Tambah buku --> BK4[Isi judul, penulis, ringkasan,<br/>genre, stok, dan cover]
    BK4 --> BK5{Validasi data dan upload cover berhasil?}
    BK5 -- Tidak --> BK4
    BK5 -- Ya --> BK6[Simpan buku baru]
    BK2 -- Detail buku --> BK7[Lihat detail buku dan ulasan pembaca]
    BK7 --> BK8{Aksi detail buku}
    BK8 -- Edit buku --> BK9[Ubah data buku atau cover]
    BK9 --> BK10[Simpan perubahan buku]
    BK8 -- Hapus ulasan --> BK11[Hapus ulasan pembaca]
    BK8 -- Kembali --> BK1
    BK2 -- Kelola genre --> BK12[Tambah genre atau hapus genre]
    BK3 --> BK1
    BK6 --> BK1
    BK10 --> BK7
    BK11 --> BK7
    BK12 --> BK1
    BK2 -- Kembali ke menu --> G

    G --> PT[Kelola Data Petugas<br/>/admin/petugas]
    PT --> PT1[Lihat daftar petugas]
    PT1 --> PT2{Aksi data petugas}
    PT2 -- Cetak laporan --> PT3[Generate PDF<br/>laporan-petugas.pdf]
    PT2 -- Tambah petugas --> PT4[Isi nama dan email petugas]
    PT4 --> PT5{Email unik?}
    PT5 -- Tidak --> PT6[Tampilkan validasi email]
    PT6 --> PT4
    PT5 -- Ya --> PT7[Buat akun petugas<br/>password acak dan kirim email]
    PT2 -- Edit petugas --> PT8[Ubah nama, email,<br/>opsional password]
    PT8 --> PT9[Simpan perubahan petugas]
    PT2 -- Hapus petugas --> PT10[Hapus akun petugas]
    PT3 --> PT1
    PT7 --> PT1
    PT9 --> PT1
    PT10 --> PT1
    PT2 -- Kembali ke menu --> G

    G --> LN[Kelola Peminjaman<br/>/admin/loans]
    LN --> LN1[Lihat daftar peminjaman<br/>filter tanggal dan status]
    LN1 --> LN2{Status peminjaman}
    LN2 -- pending --> LN3{Keputusan admin}
    LN3 -- Setujui --> LN4[Status menjadi disetujui]
    LN3 -- Tolak --> LN5[Status menjadi ditolak]
    LN2 -- disetujui --> LN6{Konfirmasi lanjutan}
    LN6 -- Sudah diambil --> LN7[Status menjadi dipinjam]
    LN6 -- Batalkan --> LN8[Status menjadi dibatalkan]
    LN2 -- Status lain --> LN9[Lihat data saja]
    LN1 --> LN10[Cetak laporan PDF<br/>laporan-peminjaman.pdf]
    LN4 --> LN1
    LN5 --> LN1
    LN7 --> LN1
    LN8 --> LN1
    LN9 --> LN1
    LN10 --> LN1
    LN1 --> G

    G --> RT[Pengajuan Pengembalian<br/>/admin/returns]
    RT --> RT1[Lihat daftar pengajuan<br/>filter return_status]
    RT1 --> RT2{Status pengembalian}
    RT2 -- menunggu_pengembalian --> RT3{Keputusan admin}
    RT3 -- Setujui --> RT4[Status menjadi dikembalikan<br/>return_status disetujui<br/>tanggal dikembalikan diisi]
    RT3 -- Tolak --> RT5[Status kembali dipinjam<br/>return_status ditolak]
    RT2 -- disetujui / ditolak --> RT6[Lihat data saja]
    RT1 --> RT7[Cetak laporan PDF<br/>laporan-pengajuan-pengembalian.pdf]
    RT4 --> RT1
    RT5 --> RT1
    RT6 --> RT1
    RT7 --> RT1
    RT1 --> G

    G --> Z([Selesai / keluar dari admin])
```

## Cara Ekspor Agar Tetap HD

Paling aman: ekspor sebagai SVG atau PDF, karena keduanya vector dan tidak pecah saat diperbesar.

1. Buka Mermaid Live Editor: https://mermaid.live
2. Buka file `docs/admin-flowchart.mmd`, lalu salin semua isinya.
3. Tempel ke Mermaid Live Editor.
4. Pilih menu Export.
5. Untuk kualitas terbaik, pilih SVG atau PDF.
6. Kalau harus PNG, pilih ukuran besar atau scale 3x sampai 4x. Usahakan lebar minimal 3000 px.
7. Saat dimasukkan ke Word, PowerPoint, Canva, atau laporan, gunakan file SVG/PDF jika tersedia. Jangan screenshot preview kecil karena hasilnya mudah pecah.

Rekomendasi:

- Untuk laporan digital: SVG.
- Untuk dicetak: PDF.
- Untuk dikirim sebagai gambar: PNG scale 4x.
