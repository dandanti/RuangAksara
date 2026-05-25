# DFD Level 0 Sistem Perpustakaan Ruang Aksara

Project: LibrarySmiski / Ruang Aksara

DFD ini disusun berdasarkan struktur route, controller, model, dan migrasi pada project. Fokusnya adalah proses utama sistem, aktor luar, data store, serta arus data yang benar-benar muncul di aplikasi.

## 1. Aktor Luar

| Aktor | Peran |
|---|---|
| User / Anggota | Registrasi, login, melihat katalog buku, mengajukan peminjaman, mengajukan pengembalian, melihat profil/riwayat, membuat ulasan, dan mengelola wishlist |
| Admin | Mengelola buku, genre, user, petugas, admin, peminjaman, pengembalian, ulasan, dan laporan |
| Petugas | Mengelola buku, genre, user, peminjaman, pengembalian, ulasan, dan laporan sesuai menu petugas |
| Layanan Email | Menerima perintah pengiriman email akun admin atau petugas |

## 2. Data Store

| Kode | Data Store | Isi Data |
|---|---|---|
| D1 | users | Data akun user, admin, petugas, alamat, role, email, dan password |
| D2 | books | Data buku, penulis, ringkasan, kategori, stok, dan path gambar |
| D3 | genres | Data genre/kategori buku dan path gambar genre |
| D4 | loans | Data peminjaman, pengembalian, status pinjam, status pengembalian, catatan, dan kondisi buku |
| D5 | reviews | Data rating, kondisi buku, dan ulasan setelah buku dikembalikan |
| D6 | sessions | Data sesi login dan wishlist sementara |
| D7 | storage file | File gambar buku dan gambar genre |

## 3. Diagram DFD Level 0

```mermaid
flowchart LR
    U[User / Anggota]
    A[Admin]
    P[Petugas]
    E[Layanan Email]

    P1((1.0 Kelola Akun & Autentikasi))
    P2((2.0 Kelola Katalog Buku & Genre))
    P3((3.0 Kelola Peminjaman))
    P4((4.0 Kelola Pengembalian))
    P5((5.0 Kelola Ulasan & Wishlist))
    P6((6.0 Kelola Laporan))

    D1[(D1 users)]
    D2[(D2 books)]
    D3[(D3 genres)]
    D4[(D4 loans)]
    D5[(D5 reviews)]
    D6[(D6 sessions)]
    D7[(D7 storage file)]

    U -->|Data registrasi, login, reset password| P1
    A -->|Login admin, data admin, data petugas| P1
    P -->|Login petugas| P1
    P1 -->|Status login, profil akun| U
    P1 -->|Status login, data akun| A
    P1 -->|Status login petugas| P
    P1 <-->|Simpan/ambil akun dan role| D1
    P1 <-->|Simpan sesi login| D6
    P1 -->|Email akun admin/petugas| E

    U -->|Permintaan katalog, filter genre, detail buku| P2
    A -->|Tambah/ubah buku, tambah/hapus genre, upload gambar| P2
    P -->|Tambah/ubah buku, tambah genre, upload gambar| P2
    P2 -->|Daftar buku, detail buku, data genre| U
    P2 -->|Data buku dan genre terkelola| A
    P2 -->|Data buku dan genre terkelola| P
    P2 <-->|Data buku| D2
    P2 <-->|Data genre| D3
    P2 <-->|File gambar buku/genre| D7

    U -->|Data pengajuan pinjam: buku, tanggal pinjam, tanggal kembali| P3
    A -->|Setujui, tolak, konfirmasi dipinjam, batalkan pinjaman| P3
    P -->|Setujui, tolak, konfirmasi dipinjam, batalkan pinjaman| P3
    P3 -->|Status peminjaman dan riwayat pinjam| U
    P3 -->|Daftar transaksi peminjaman| A
    P3 -->|Daftar transaksi peminjaman| P
    P3 <-->|Data transaksi pinjam| D4
    P3 -->|Cek data user peminjam| D1
    P3 -->|Cek data buku yang dipinjam| D2

    U -->|Pengajuan pengembalian, catatan, kondisi rusak/tidak| P4
    A -->|Setujui/tolak pengembalian| P4
    P -->|Setujui/tolak pengembalian| P4
    P4 -->|Status pengembalian| U
    P4 -->|Daftar pengajuan pengembalian| A
    P4 -->|Daftar pengajuan pengembalian| P
    P4 <-->|Update status pengembalian| D4
    P4 -->|Cek data buku| D2

    U -->|Rating, kondisi buku, ulasan| P5
    U -->|Tambah/hapus wishlist| P5
    A -->|Hapus ulasan| P5
    P -->|Hapus ulasan| P5
    P5 -->|Daftar ulasan buku dan wishlist| U
    P5 -->|Data ulasan buku| A
    P5 -->|Data ulasan buku| P
    P5 <-->|Data ulasan| D5
    P5 -->|Validasi loan sudah dikembalikan| D4
    P5 -->|Ambil data buku untuk ulasan/wishlist| D2
    P5 <-->|Data wishlist sementara| D6

    A -->|Filter laporan buku, user, petugas, peminjaman, pengembalian| P6
    P -->|Filter laporan user dan peminjaman| P6
    P6 -->|PDF laporan| A
    P6 -->|PDF laporan| P
    P6 -->|Ambil data user/admin/petugas| D1
    P6 -->|Ambil data buku| D2
    P6 -->|Ambil data peminjaman/pengembalian| D4
```

## 4. Keterangan Proses

### 1.0 Kelola Akun & Autentikasi

Proses ini menangani registrasi user, login user, login admin, reset password, logout, dan pengelolaan akun admin/petugas. Data akun disimpan pada `users`. Session login disimpan pada `sessions`.

### 2.0 Kelola Katalog Buku & Genre

Proses ini menangani tampilan daftar buku untuk user, detail buku, filter kategori, pengelolaan buku oleh admin/petugas, pengelolaan genre, serta upload gambar buku/genre. Data utama berada pada `books` dan `genres`, sedangkan file gambar berada pada storage file.

### 3.0 Kelola Peminjaman

Proses ini menangani pengajuan pinjam dari user dan perubahan status oleh admin/petugas. Status yang digunakan antara lain `pending`, `disetujui`, `ditolak`, `dipinjam`, dan `dibatalkan`. Data transaksi disimpan pada `loans`.

### 4.0 Kelola Pengembalian

Proses ini menangani pengajuan pengembalian dari user, catatan pengembalian, penanda buku rusak, serta persetujuan atau penolakan oleh admin/petugas. Data disimpan pada `loans`, terutama kolom `status`, `return_status`, `tanggal_dikembalikan`, `catatan_pengembalian`, dan `buku_rusak`.

### 5.0 Kelola Ulasan & Wishlist

Proses ini menangani ulasan setelah buku berstatus `dikembalikan`, penghapusan ulasan oleh admin/petugas, serta wishlist user. Ulasan disimpan pada `reviews`. Wishlist belum menjadi tabel permanen dan saat ini disimpan pada session.

### 6.0 Kelola Laporan

Proses ini menghasilkan laporan PDF untuk data buku, user, petugas, peminjaman, dan pengembalian. Data laporan diambil dari `users`, `books`, dan `loans`.

## 5. Catatan Akurasi

- Diagram ini mengikuti fitur aktual project, bukan contoh DFD perpustakaan generik.
- Relasi genre ke buku pada kode masih berbasis `books.kategori = genres.nama`, bukan foreign key `genre_id`.
- Wishlist dimasukkan sebagai aliran ke `sessions` karena belum ada tabel wishlist permanen.
- Email dimasukkan sebagai aktor luar karena project mengirim akun admin/petugas melalui mail service.
- Jika guru/dosen menggunakan istilah "DFD Level 0" sebagai "diagram konteks", gunakan versi ringkas di bawah.

## 6. Alternatif Diagram Konteks

```mermaid
flowchart LR
    U[User / Anggota]
    A[Admin]
    P[Petugas]
    E[Layanan Email]

    S((0. Sistem Perpustakaan Ruang Aksara))

    U -->|Registrasi, login, cari buku, pinjam, ajukan pengembalian, ulasan, wishlist| S
    S -->|Status akun, katalog buku, status pinjam/kembali, riwayat, ulasan| U

    A -->|Login, kelola akun, kelola buku/genre, kelola pinjam/kembali, hapus ulasan, cetak laporan| S
    S -->|Data buku, data user/petugas/admin, transaksi, pengembalian, laporan PDF| A

    P -->|Login, kelola buku/genre, kelola pinjam/kembali, kelola user, hapus ulasan, cetak laporan| S
    S -->|Data buku, data user, transaksi, pengembalian, laporan PDF| P

    S -->|Email akun admin/petugas| E
```
