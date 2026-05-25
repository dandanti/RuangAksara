# Perancangan Database dan Arsitektur Database

Project: LibrarySmiski / Ruang Aksara

## 1. Tujuan Database

Database dirancang untuk menyimpan dan mengelola data utama sistem perpustakaan, yaitu:

- data pengguna, admin, dan petugas
- data buku dan genre
- data peminjaman buku
- data pengajuan pengembalian buku
- data ulasan buku setelah buku dikembalikan
- data pendukung Laravel seperti session, cache, reset password, dan job queue

## 2. Arsitektur Database

Sistem menggunakan arsitektur Laravel MVC dengan database relasional. Data tidak diakses langsung dari tampilan, tetapi melewati controller dan model Eloquent.

```mermaid
flowchart TD
    A[Pengguna / Admin / Petugas] --> B[Route Laravel]
    B --> C[Controller]
    C --> D[Model Eloquent]
    D --> E[(Database Relasional)]
    C --> F[Storage File]
    C --> G[PDF Report]

    E --> E1[users]
    E --> E2[books]
    E --> E3[genres]
    E --> E4[loans]
    E --> E5[reviews]
    E --> E6[Laravel system tables]

    F --> F1[Gambar Buku]
    F --> F2[Gambar Genre]
```

Keterangan:

- Controller mengatur proses bisnis seperti login, tambah buku, pinjam buku, pengembalian, dan ulasan.
- Model Eloquent menjadi penghubung antara kode Laravel dan tabel database.
- Database menyimpan data terstruktur.
- File gambar tidak disimpan langsung sebagai binary di database. Database hanya menyimpan path gambar pada kolom `gambar`.
- Wishlist saat ini disimpan di session, belum menjadi tabel permanen.

## 3. Entitas Utama

### users

Menyimpan semua akun dalam satu tabel. Perbedaan user, admin, dan petugas ditentukan lewat kolom `role`.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| name | string | Nama pengguna |
| email | string | Email, unik |
| email_verified_at | timestamp nullable | Waktu verifikasi email |
| password | string | Password yang sudah di-hash |
| alamat | string nullable | Alamat pengguna |
| role | string | Hak akses: `user`, `admin`, `petugas` |
| remember_token | string nullable | Token login Laravel |
| created_at, updated_at | timestamp | Waktu pembuatan dan perubahan data |

### genres

Menyimpan kategori atau genre buku.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| nama | string | Nama genre |
| gambar | string nullable | Path gambar genre |
| created_at, updated_at | timestamp | Waktu pembuatan dan perubahan data |

### books

Menyimpan data koleksi buku.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| judul | string | Judul buku |
| penulis | string nullable | Nama penulis |
| ringkasan | text nullable | Ringkasan buku |
| kategori | string nullable | Nama genre buku |
| stok | integer | Jumlah stok buku |
| gambar | string nullable | Path gambar sampul buku |
| created_at, updated_at | timestamp | Waktu pembuatan dan perubahan data |

Catatan desain: `books.kategori` saat ini berisi nama genre dan divalidasi terhadap `genres.nama`. Secara konsep, ini adalah relasi buku ke genre, tetapi belum memakai foreign key.

### loans

Menyimpan transaksi peminjaman dan pengembalian buku.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | Foreign key ke `users.id` |
| book_id | bigint | Foreign key ke `books.id` |
| tanggal_pinjam | date | Tanggal mulai pinjam |
| tanggal_pengembalian | date nullable | Tanggal rencana/pengembalian |
| tanggal_dikembalikan | date nullable | Tanggal buku benar-benar dikembalikan |
| catatan_pengembalian | text nullable | Catatan/alasan saat pengajuan pengembalian |
| buku_rusak | boolean | Penanda kondisi buku rusak |
| status | string | Status peminjaman |
| return_status | string nullable | Status proses pengembalian |
| is_receipt_seen | boolean | Penanda bukti/receipt sudah dilihat |
| created_at, updated_at | timestamp | Waktu pembuatan dan perubahan data |

Nilai status yang dipakai:

- `pending`
- `disetujui`
- `ditolak`
- `dipinjam`
- `dibatalkan`
- `menunggu_pengembalian`
- `dikembalikan`

Nilai `return_status` yang dipakai:

- `menunggu_pengembalian`
- `disetujui`
- `ditolak`

### reviews

Menyimpan ulasan user terhadap buku yang sudah dikembalikan.

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | Foreign key ke `users.id` |
| book_id | bigint | Foreign key ke `books.id` |
| loan_id | bigint | Foreign key ke `loans.id` |
| rating | integer | Nilai 1 sampai 5 |
| kondisi_buku | string | Kondisi buku menurut user |
| ulasan | text | Isi ulasan |
| created_at, updated_at | timestamp | Waktu pembuatan dan perubahan data |

## 4. ERD

File diagram versi lengkap sudah disiapkan di:

- `docs/rancangan-database-lengkap.mmd` untuk Mermaid
- `docs/rancangan-database-lengkap.dbml` untuk dbdiagram.io

ERD di bawah adalah versi inti yang sesuai dengan database project saat ini.

```mermaid
erDiagram
    USERS ||--o{ LOANS : meminjam
    BOOKS ||--o{ LOANS : dipinjam
    USERS ||--o{ REVIEWS : menulis
    BOOKS ||--o{ REVIEWS : diulas
    LOANS ||--o| REVIEWS : menghasilkan
    GENRES ||--o{ BOOKS : mengelompokkan

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string alamat
        string role
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    GENRES {
        bigint id PK
        string nama
        string gambar
        timestamp created_at
        timestamp updated_at
    }

    BOOKS {
        bigint id PK
        string judul
        string penulis
        text ringkasan
        string kategori
        integer stok
        string gambar
        timestamp created_at
        timestamp updated_at
    }

    LOANS {
        bigint id PK
        bigint user_id FK
        bigint book_id FK
        date tanggal_pinjam
        date tanggal_pengembalian
        date tanggal_dikembalikan
        text catatan_pengembalian
        boolean buku_rusak
        string status
        string return_status
        boolean is_receipt_seen
        timestamp created_at
        timestamp updated_at
    }

    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint book_id FK
        bigint loan_id FK
        integer rating
        string kondisi_buku
        text ulasan
        timestamp created_at
        timestamp updated_at
    }
```

Catatan ERD: relasi `GENRES` ke `BOOKS` saat ini bersifat logis melalui `books.kategori = genres.nama`, bukan foreign key fisik.

## 5. Relasi Antar Tabel

| Relasi | Kardinalitas | Penjelasan |
|---|---:|---|
| users ke loans | 1:N | Satu user dapat memiliki banyak peminjaman |
| books ke loans | 1:N | Satu buku dapat muncul pada banyak transaksi peminjaman |
| users ke reviews | 1:N | Satu user dapat menulis banyak ulasan |
| books ke reviews | 1:N | Satu buku dapat memiliki banyak ulasan |
| loans ke reviews | 1:0..1 | Satu peminjaman dapat menghasilkan maksimal satu ulasan |
| genres ke books | 1:N | Satu genre dapat memiliki banyak buku |

## 6. Alur Data Peminjaman

```mermaid
stateDiagram-v2
    [*] --> pending: user mengajukan pinjam
    pending --> disetujui: admin/petugas approve
    pending --> ditolak: admin/petugas reject
    disetujui --> dipinjam: buku dikonfirmasi dipinjam
    dipinjam --> menunggu_pengembalian: user ajukan pengembalian
    menunggu_pengembalian --> dikembalikan: pengembalian disetujui
    menunggu_pengembalian --> dipinjam: pengembalian ditolak
    pending --> dibatalkan: dibatalkan
    dikembalikan --> [*]
    ditolak --> [*]
    dibatalkan --> [*]
```

## 7. Indeks Database

Indeks yang sudah dirancang untuk membantu pencarian, filter, dan laporan:

| Tabel | Kolom Indeks | Kegunaan |
|---|---|---|
| users | role | Filter akun user/admin/petugas |
| users | alamat | Filter laporan user berdasarkan alamat |
| users | created_at | Urutan data terbaru |
| books | kategori | Filter buku berdasarkan genre |
| books | created_at | Urutan buku terbaru |
| genres | created_at | Urutan genre terbaru |
| loans | status | Filter status peminjaman |
| loans | return_status | Filter status pengembalian |
| loans | tanggal_pinjam | Filter laporan berdasarkan tanggal pinjam |
| loans | created_at | Urutan transaksi terbaru |
| reviews | rating | Urutan/filter ulasan berdasarkan rating |
| reviews | created_at | Urutan ulasan terbaru |

Indeks bawaan juga ada pada primary key, foreign key, dan `users.email` yang bersifat unik.

## 8. Tabel Sistem Laravel

Selain tabel utama, project juga memiliki tabel bawaan Laravel:

| Tabel | Fungsi |
|---|---|
| password_reset_tokens | Menyimpan token reset password |
| sessions | Menyimpan session login/user |
| cache | Menyimpan data cache |
| cache_locks | Mengunci proses cache tertentu |
| jobs | Menyimpan antrean job |
| job_batches | Menyimpan batch job |
| failed_jobs | Menyimpan job yang gagal |

## 9. Rekomendasi Perbaikan Desain

Bagian ini bukan wajib untuk menjalankan aplikasi saat ini, tetapi bagus untuk pengembangan berikutnya.

### 9.1 Normalisasi Genre

Desain saat ini:

```text
books.kategori -> genres.nama
```

Desain yang lebih kuat:

```text
books.genre_id -> genres.id
```

Keuntungannya:

- perubahan nama genre tidak merusak data buku
- relasi bisa dijaga langsung oleh foreign key
- query dan laporan lebih konsisten

### 9.2 Batasi Satu Review per Peminjaman

Secara logika aplikasi, satu peminjaman hanya boleh punya satu review. Agar database juga ikut menjaga aturan ini, tambahkan unique index pada `reviews.loan_id`.

### 9.3 Validasi Status di Level Database

Saat ini status dijaga oleh controller. Untuk desain fisik yang lebih kuat, status bisa dibuat lebih ketat menggunakan enum/check constraint:

- `users.role`: `user`, `admin`, `petugas`
- `loans.status`: `pending`, `disetujui`, `ditolak`, `dipinjam`, `dibatalkan`, `menunggu_pengembalian`, `dikembalikan`
- `loans.return_status`: `menunggu_pengembalian`, `disetujui`, `ditolak`
- `reviews.rating`: 1 sampai 5
- `books.stok`: minimal 0

### 9.4 Wishlist Permanen

Wishlist saat ini disimpan di session, jadi dapat hilang jika session berubah. Jika wishlist ingin tersimpan per akun, tambahkan tabel:

| Kolom | Keterangan |
|---|---|
| id | Primary key |
| user_id | Foreign key ke users |
| book_id | Foreign key ke books |
| created_at, updated_at | Timestamp |

Relasi: satu user dapat memiliki banyak wishlist, satu buku dapat masuk ke wishlist banyak user.

### 9.5 Riwayat Stok

Jika ingin laporan stok lebih lengkap, tambahkan tabel `stock_movements` untuk mencatat perubahan stok saat buku ditambah, dipinjam, dikembalikan, atau rusak.

## 10. Kesimpulan

Database project ini sudah memenuhi kebutuhan utama sistem perpustakaan:

- autentikasi dan role akun
- pengelolaan buku dan genre
- transaksi peminjaman
- proses pengembalian
- ulasan buku
- laporan berbasis filter

Struktur yang paling penting adalah hubungan antara `users`, `books`, `loans`, dan `reviews`. Untuk versi pengembangan berikutnya, prioritas perbaikan terbaik adalah mengubah `books.kategori` menjadi `books.genre_id`, menambahkan unique index pada `reviews.loan_id`, dan membuat wishlist menjadi tabel permanen jika fitur itu ingin tersimpan lintas perangkat.
