# Panduan Fitur & Penggunaan — LMS Les Akademik Private

Dokumen ini berisi daftar fitur yang tersedia pada aplikasi LMS Les Akademik Private beserta panduan langkah demi langkah cara penggunaannya untuk **Admin** dan **Siswa**.

---

## 1. Persiapan Awal & Akses Login

### Akun Demo (Seeder)
Jika menjalankan `php artisan db:seed`, tersedia dua akun awal:
- **Admin:** `admin@lms.test` (password: `password`)
- **Siswa:** `siswa@lms.test` (password: `password`)

> **Catatan Keamanan:** Segera ganti password akun demo setelah login pertama melalui menu **Settings -> Security**.

### Alur Masuk Aplikasi
1. Buka URL aplikasi (`/`). Pengunjung yang belum login otomatis diarahkan ke halaman **Masuk** (`/login`).
2. Masukkan **Alamat Email** dan **Kata Sandi**, lalu klik **Masuk**.
3. Registrasi publik dinonaktifkan; seluruh akun siswa dibuat dan dikelola oleh Admin.
4. Untuk mengganti tema tampilan (**Mode Terang**, **Mode Gelap**, atau **Ikuti Sistem**), klik ikon matahari/bulan di pojok kanan atas header (atau halaman login).

---

## 2. Fitur Admin

Menu Admin pada sidebar terbagi menjadi **Utama**, **Master Data**, dan **Pembelajaran**.

### 2.1 Dashboard Operasional (`/dashboard`)
Menampilkan ringkasan data operasional secara real-time:
- Total **Siswa Aktif** dan **Kelas Aktif**.
- Jumlah pertemuan yang **Belum Presensi**.
- Jumlah pengumpulan **Tugas Perlu Dinilai**.
- Daftar **Jadwal Pertemuan Hari Ini**.

### 2.2 Master Data — Data Siswa (`/admin/students`)
Digunakan untuk mengelola profil siswa, data orang tua/wali, dan akun login siswa.

**Cara menggunakan:**
1. **Tambah Siswa Baru:** Klik **Tambah Siswa** -> isi data pribadi siswa (nama, telepon, jenjang `SD/SMP/SMA/Lainnya`, tingkat/kelas, status) -> isi data Orang Tua/Wali (opsional) -> centang **Buatkan akun login LMS untuk siswa ini** jika siswa perlu login (wajib mengisi email dan password awal minimal 8 karakter) -> klik **Simpan Data Siswa**.
2. **Pencarian & Filter:** Gunakan kolom pencarian (nama/telepon/email) serta filter **Jenjang** dan **Status**.
3. **Kelola Akun Siswa Lama (`/admin/students/{id}`):**
   - Jika siswa belum memiliki akun login, klik **Buatkan Akun Login** lalu masukkan email dan password awal.
   - Jika siswa sudah memiliki akun, gunakan **Reset Password** untuk mengganti password atau **Nonaktifkan Akun / Aktifkan Akun** untuk membatasi akses login.
   - Halaman detail juga menampilkan riwayat kelas yang diikuti siswa.

### 2.3 Master Data — Mata Pelajaran (`/admin/subjects`)
Digunakan untuk mengelola bidang studi akademik (misalnya Matematika, Fisika, Bahasa Inggris).

**Cara menggunakan:**
1. Klik **Tambah Mata Pelajaran**, isi nama, kode (opsional, unik), deskripsi, dan status aktif.
2. Klik ikon pensil untuk mengedit, atau ikon tempat sampah untuk menghapus (mata pelajaran yang masih memiliki program tidak dapat dihapus).

### 2.4 Master Data — Program Belajar (`/admin/programs`)
Digunakan untuk membuat paket atau kurikulum les berdasarkan mata pelajaran (misalnya *Persiapan UTBK Matematika*).

**Cara menggunakan:**
1. Klik **Tambah Program**, pilih **Mata Pelajaran**, isi nama program, jenjang, tingkat/kelas, dan target pembelajaran.
2. Gunakan filter mata pelajaran dan kolom pencarian untuk mencari program tertentu.

### 2.5 Master Data — Kelas (`/admin/classes`)
Digunakan untuk membuat kelas (mendukung kelas privat one-on-one berisi 1 siswa maupun kelas kelompok) dan menempatkan siswa.

**Cara menggunakan:**
1. **Buat Kelas:** Klik **Buat Kelas** -> pilih **Program Belajar**, isi **Nama Kelas**, **Kode Kelas** (unik), tanggal mulai/selesai, dan status (`active`, `completed`, `inactive`).
2. **Tambah/Keluarkan Siswa (`/admin/classes/{id}`):** Buka detail kelas -> pilih siswa aktif dari dropdown -> klik **Tambah Siswa**. Untuk mengeluarkan siswa, klik **Keluarkan** pada baris siswa terkait.

### 2.6 Pembelajaran — Jadwal & Pertemuan (`/admin/meetings`)
Digunakan untuk menjadwalkan sesi belajar beserta validasi bentrok otomatis (untuk tutor dan siswa).

**Cara menggunakan:**
1. **Buat Pertemuan Tunggal:**
   - Klik **Buat Pertemuan**.
   - Pilih **Kelas** dan **Target Peserta** (**Seluruh Siswa Kelas** atau **1 Siswa Tertentu** untuk sesi privat khusus).
   - Isi tanggal, jam mulai, jam selesai, metode (`Online` / `Offline`), dan lokasi atau link meeting.
2. **Buat Jadwal Beragam / Berulang:**
   - Klik **Jadwal Beragam / Berulang**, pilih **Kelas** dan **Target Peserta**.
   - Pilih salah satu mode:
     - **Mingguan (Jam per Hari):** Pilih tanggal mulai, jumlah pertemuan (1–30), lalu aktifkan hari-hari pertemuan. Setiap hari dapat diatur jam mulai dan jam selesai yang berbeda.
     - **Tanggal & Jam Kustom:** Klik **Tambah Tanggal** untuk menyusun daftar tanggal dan jam pertemuan secara bebas.
   - Jika ada tanggal/jam yang bentrok dengan jadwal tutor atau siswa lain, sistem akan menolak dan membatalkan transaksi secara otomatis dengan pesan bentrok yang jelas.
3. **Edit / Batalkan:** Klik ikon pensil untuk mengubah/reschedule jadwal, atau ikon silang untuk membatalkan pertemuan.

### 2.7 Pembelajaran — Presensi (`/admin/attendances`)
Digunakan untuk mencatat kehadiran siswa per pertemuan.

**Cara menggunakan:**
1. Buka menu **Presensi** (atau klik ikon clipboard langsung dari baris pertemuan di menu **Jadwal & Pertemuan**).
2. Klik **Catat Presensi** pada pertemuan yang diinginkan.
3. Pilih status kehadiran masing-masing siswa (`Hadir`, `Izin`, `Sakit`, `Tanpa Keterangan`) dan tambahkan catatan jika perlu.
   - *Catatan:* Untuk pertemuan privat **1 Siswa Tertentu**, hanya siswa tersebut yang muncul pada daftar presensi.
4. Centang **Tandai pertemuan selesai** jika sesi sudah berakhir, lalu klik **Simpan Presensi**.

### 2.8 Pembelajaran — Materi Belajar (`/admin/materials`)
Digunakan untuk membagikan materi belajar per kelas dan bab/topik. File disimpan di **private storage** sehingga hanya dapat diakses oleh admin dan siswa kelas tersebut.

**Cara menggunakan:**
1. **Tambah Bab/Topik (Opsional):** Klik **Tambah Bab**, pilih kelas, dan masukkan judul bab.
2. **Tambah Materi:**
   - Klik **Tambah Materi**, pilih kelas dan bab (opsional).
   - Pilih **Jenis Materi**:
     - **File Dokumen / Gambar:** Unggah PDF, Word, PowerPoint, Excel, atau gambar (maksimal 10MB).
     - **Tautan Video / Eksternal:** Masukkan URL tautan.
     - **Teks Penjelasan:** Tulis materi bacaan langsung.
3. Klik ikon mata pada daftar materi untuk mengubah status antara **Published** dan **Draft**.

### 2.9 Pembelajaran — Tugas & Penilaian (`/admin/assignments`)
Digunakan untuk membuat tugas, memeriksa jawaban siswa, serta memberikan nilai dan feedback.

**Cara menggunakan:**
1. **Buat Tugas:** Klik **Buat Tugas**, pilih kelas, isi judul, instruksi, tenggat waktu (opsional), nilai maksimal, lampiran soal (opsional, maks 10MB), dan status (`Published`, `Draft`, `Ditutup`).
2. **Periksa & Nilai Jawaban (`/admin/assignments/{id}`):**
   - Buka detail tugas untuk melihat daftar pengumpulan siswa.
   - Unduh file jawaban siswa (jika ada) melalui tombol file.
   - Klik **Beri Nilai** (atau **Edit Nilai**), masukkan skor dan feedback tutor, lalu klik **Simpan Nilai**.

---

## 3. Fitur Siswa

Menu Siswa pada sidebar terbagi menjadi **Utama** dan **Pembelajaran**.

### 3.1 Dashboard Siswa (`/dashboard`)
Menampilkan ringkasan belajar pribadi:
- Jumlah **Kelas Diikuti** dan **Tugas Aktif**.
- Persentase **Kehadiran** dan **Rata-rata Nilai**.
- Daftar **Jadwal Les Berikutnya** dan **Tugas & Nilai Terbaru**.

### 3.2 Kelas Saya (`/student/classes`)
Menampilkan daftar kelas yang diikuti siswa. Klik kartu kelas untuk melihat kode kelas, target belajar, dan catatan program.

### 3.3 Jadwal Les (`/student/meetings`)
Menampilkan jadwal pertemuan kelas yang diikuti siswa (termasuk pertemuan privat khusus dirinya, tanpa menampilkan pertemuan privat milik siswa lain). Siswa dapat melihat tanggal, jam, metode (`online`/`offline`), link/lokasi, serta status presensinya.

### 3.4 Materi Belajar (`/student/materials`)
Menampilkan materi yang berstatus **Published** khusus untuk kelas yang diikuti siswa:
- Materi teks dapat dibaca langsung di kartu materi.
- Materi tautan dapat dibuka melalui tombol **Buka Tautan**.
- Materi file dapat diunduh melalui tombol **Unduh**. Akses ke materi kelas lain otomatis ditolak oleh server (`403`).

### 3.5 Tugas & Nilai (`/student/assignments`)
Digunakan untuk melihat instruksi tugas, mengunduh lampiran soal, mengumpulkan jawaban, dan melihat nilai.

**Cara menggunakan:**
1. Buka menu **Tugas & Nilai**, lalu klik **Buka** pada tugas yang ingin dikerjakan.
2. Jika tersedia lampiran soal, klik **Unduh Lampiran**.
3. Isi **Jawaban Teks** dan/atau unggah **File Jawaban** (maksimal 10MB), lalu klik **Kumpulkan Tugas** (atau **Perbarui Jawaban** sebelum tenggat waktu berakhir).
4. Pengumpulan setelah tenggat waktu atau pada tugas berstatus `Ditutup` akan ditolak otomatis oleh sistem.
5. Setelah dinilai tutor, skor dan feedback akan muncul pada halaman detail tugas.

### 3.6 Nilai & Progress (`/student/progress`)
Menampilkan rekap lengkap perkembangan belajar siswa:
- Ringkasan **Tingkat Kehadiran** (`Hadir`, `Izin`, `Sakit`, `Tanpa Keterangan`).
- **Rata-rata Nilai** dari seluruh tugas yang sudah dinilai.
- **Riwayat Nilai Tugas** lengkap dengan feedback tutor.
- **Riwayat Kehadiran** 15 pertemuan terakhir.

---

## 4. Fitur Pengaturan Akun (`/settings/profile`)

Baik Admin maupun Siswa dapat mengakses menu pengaturan dari profil di bagian bawah sidebar untuk:
- Memperbarui **Nama** dan **Email**.
- Mengganti **Kata Sandi**, mengaktifkan **Two-Factor Authentication (2FA)**, atau mengelola **Passkeys**.
- Mengatur **Tema Tampilan** (`Terang`, `Gelap`, `Sistem`).
