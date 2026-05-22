# Rencana Pengembangan Aplikasi Pencatat Arisan

Dokumen ini berisi panduan tingkat tinggi (high-level) untuk mengimplementasikan fitur-fitur inti dari Aplikasi Pencatat Arisan menggunakan stack Laravel, Tailwind CSS, dan MySQL. Instruksi ini dirancang untuk dieksekusi oleh programmer junior atau AI assistant.

## 1. Persiapan Database & Model (Migration & Eloquent)

Buat struktur database dan relasi antar model untuk entitas berikut:

*   **Arisan (`Arisan`)**: Menyimpan data master arisan.
    *   *Kolom yang disarankan*: `nama_arisan`, `deskripsi`, `nominal_iuran`, `tanggal_mulai`, `status` (aktif/selesai).
*   **Peserta (`Peserta`)**: Menyimpan data anggota/peserta arisan.
    *   *Kolom yang disarankan*: `nama`, `no_telepon`, `alamat`.
*   **Pembayaran (`Pembayaran`)**: Menyimpan catatan transaksi iuran dari peserta untuk arisan tertentu.
    *   *Kolom yang disarankan*: `arisan_id`, `peserta_id`, `tanggal_bayar`, `jumlah_bayar`, `status_pembayaran`.

**Tugas:**
- Buat file migration untuk ketiga tabel di atas beserta relasinya (contoh: Pembayaran *belongsTo* Arisan dan Peserta).
- Buat model Eloquent dan definisikan relasi antar model.

## 2. Pengaturan Rute (Routes)

Definisikan rute web standar (CRUD) di `routes/web.php` untuk masing-masing fitur. Kelompokkan menggunakan *resource routing* agar rapi.

**Tugas:**
- Route untuk manajemen Arisan (`/arisan`).
- Route untuk manajemen Peserta (`/peserta`).
- Route untuk manajemen Pembayaran (`/pembayaran`).

## 3. Pembuatan Controller (Logika Bisnis)

Buat Controller untuk menangani permintaan dari rute yang telah dibuat.

**Tugas:**
- **`ArisanController`**: Menangani fungsi untuk menampilkan daftar arisan, membuat arisan baru, mengedit, dan menghapus arisan.
- **`PesertaController`**: Menangani fungsi untuk mengelola daftar peserta (CRUD).
- **`PembayaranController`**: Menangani logika untuk mencatat pembayaran iuran dari peserta. Harus bisa menampilkan riwayat pembayaran per arisan atau per peserta.

## 4. Pembuatan Tampilan (Views dengan Tailwind CSS)

Gunakan Blade template dan Tailwind CSS untuk membangun antarmuka pengguna yang responsif dan modern.

**Tugas:**
- Buat *layout* utama aplikasi (misal: header, sidebar navigasi, konten area).
- **View Daftar Arisan**: Halaman tabel/kartu untuk menampilkan semua arisan aktif beserta tombol tambah/edit.
- **View Daftar Peserta**: Halaman untuk mengelola peserta.
- **View Daftar Pembayaran**: Halaman antarmuka kasir/pencatatan untuk memudahkan admin mencentang atau memasukkan data pembayaran peserta setiap periodenya.
- *Catatan*: Pastikan desain menggunakan kelas-kelas utilitas Tailwind standar agar rapi dan seragam.

## 5. Pengujian Sederhana (Manual Testing)

Setelah semua komponen di atas selesai:
- Pastikan data bisa disimpan ke database MySQL.
- Pastikan relasi antar data tampil dengan benar di halaman View (misal: di halaman Detail Arisan, terlihat siapa saja pesertanya dan siapa yang sudah bayar).

---
*Catatan untuk Pengembang/AI: Jalankan perintah artisan standar (`make:model -m`, `make:controller`) untuk mempercepat pembuatan struktur file.*