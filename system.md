# LMS Les Akademik Private

## Product Requirements & Technical Blueprint

> Dokumen acuan pengembangan LMS les akademik private menggunakan
> Laravel + Vue Starter Kit yang sudah terpasang.
>
> **Pendekatan:** Modular Monolith\
> **Frontend:** Vue 3 + Inertia.js + Vite + Tailwind CSS (mengikuti
> starter kit yang sudah terpasang)\
> **Backend:** Laravel\
> **Database:** PostgreSQL atau MySQL\
> **Bahasa antarmuka:** Indonesia

------------------------------------------------------------------------

## 1. Tujuan Produk

Membangun Learning Management System (LMS) untuk membantu operasional
les akademik private dari pengelolaan siswa, program belajar, jadwal
pertemuan, materi, tugas, penilaian, perkembangan akademik, hingga
pembayaran.

Sistem harus mudah digunakan oleh admin/tutor dan siswa. Struktur
aplikasi perlu disiapkan agar nantinya dapat dikembangkan untuk beberapa
tutor dan akses orang tua tanpa perlu membangun ulang fondasi sistem.

### Prinsip pengembangan

1.  Prioritaskan fitur yang benar-benar dibutuhkan untuk operasional les
    private.
2.  Gunakan Laravel sebagai backend utama dan Vue melalui Inertia.js
    sebagai frontend.
3.  Pertahankan pola dan konfigurasi Laravel Vue Starter Kit yang sudah
    terpasang.
4.  Jangan membuat REST API terpisah untuk kebutuhan halaman web jika
    Inertia sudah mencukupi.
5.  Gunakan modular monolith, bukan microservices.
6.  Terapkan authorization di backend; menyembunyikan tombol di frontend
    bukan pengganti pemeriksaan akses.
7.  Buat kode yang mudah dirawat, konsisten, tervalidasi, dan siap
    dikembangkan.

------------------------------------------------------------------------

## 2. Ruang Lingkup dan Role Pengguna

### 2.1 Admin / Owner

Admin mengelola keseluruhan sistem:

-   Dashboard operasional.
-   Data siswa dan wali/orang tua.
-   Data tutor (jika sudah menggunakan lebih dari satu tutor).
-   Mata pelajaran.
-   Program les dan kelas.
-   Jadwal serta presensi.
-   Materi dan tugas.
-   Penilaian dan laporan perkembangan.
-   Paket harga, invoice, dan pembayaran.
-   Pengaturan akun dan notifikasi.

### 2.2 Tutor

Tutor memiliki akses sesuai penugasan:

-   Melihat kelas dan siswa yang ditangani.
-   Melihat jadwal mengajar.
-   Mengelola materi kelas.
-   Membuat tugas dan kuis.
-   Memeriksa jawaban dan memberikan nilai.
-   Mengisi presensi.
-   Menulis catatan evaluasi siswa.

### 2.3 Siswa

Siswa dapat:

-   Melihat dashboard dan jadwal sendiri.
-   Melihat program/kelas yang diikuti.
-   Mengakses materi yang diberikan.
-   Melihat dan mengumpulkan tugas.
-   Mengerjakan kuis.
-   Melihat nilai dan feedback.
-   Melihat ringkasan perkembangan belajar.
-   Melihat tagihan dan status pembayaran yang relevan.

### 2.4 Orang Tua / Wali (tahap lanjutan)

Orang tua dapat melihat data anak yang terhubung dengannya:

-   Jadwal dan kehadiran.
-   Nilai dan perkembangan.
-   Tugas yang belum selesai.
-   Catatan evaluasi tutor.
-   Tagihan dan status pembayaran.

**Strategi implementasi role:** Untuk MVP, implementasikan Admin dan
Siswa terlebih dahulu jika operasional masih dikelola sendiri. Siapkan
desain relasi agar Tutor dan Orang Tua dapat ditambahkan. Jangan membuat
role atau permission yang tidak digunakan hanya demi kompleksitas.

------------------------------------------------------------------------

## 3. Modul dan Fitur

### 3.1 Authentication dan Account Management

Gunakan autentikasi bawaan Laravel Vue Starter Kit yang sudah terpasang.

Kebutuhan:

-   Login dan logout.
-   Registrasi hanya jika memang dibutuhkan; untuk sistem privat,
    pertimbangkan admin yang membuat akun siswa.
-   Reset password.
-   Profil pengguna.
-   Ganti password.
-   Status akun aktif/nonaktif.
-   Role dan authorization.

Ketentuan:

-   Jangan mengganti sistem autentikasi starter kit tanpa alasan teknis.
-   Periksa struktur starter kit sebelum mengubah route, middleware,
    layout, atau komponen auth.
-   Semua halaman privat wajib dilindungi middleware autentikasi.
-   Validasi akses data harus dilakukan di server.

### 3.2 Dashboard

**Dashboard Admin:**

-   Total siswa aktif.
-   Total kelas/program aktif.
-   Jadwal hari ini.
-   Pertemuan yang belum memiliki presensi.
-   Tugas yang perlu diperiksa.
-   Tagihan belum dibayar.
-   Ringkasan pendapatan berdasarkan periode.
-   Aktivitas terbaru.

**Dashboard Tutor:**

-   Jadwal mengajar hari ini.
-   Kelas yang ditangani.
-   Tugas yang perlu diperiksa.
-   Ringkasan siswa.

**Dashboard Siswa:**

-   Jadwal les berikutnya.
-   Program yang sedang diikuti.
-   Materi terbaru.
-   Tugas aktif dan tenggat waktu.
-   Nilai terbaru.
-   Ringkasan kehadiran dan perkembangan.

Tampilkan data dashboard berdasarkan role dan hak akses. Jangan
menampilkan angka dummy pada dashboard production.

### 3.3 Manajemen Siswa

Data siswa minimal:

-   Nama lengkap.
-   Email (opsional sesuai kebijakan akun).
-   Nomor telepon.
-   Tanggal lahir (opsional).
-   Jenis kelamin (opsional).
-   Alamat (opsional).
-   Jenjang pendidikan: SD, SMP, SMA, atau lainnya.
-   Tingkat/kelas.
-   Sekolah (opsional).
-   Status: aktif atau nonaktif.
-   Akun pengguna yang terhubung (jika siswa dapat login).

Data orang tua/wali:

-   Nama.
-   Nomor telepon.
-   Email (opsional).
-   Hubungan dengan siswa.

Satu wali dapat terhubung dengan lebih dari satu siswa. Jangan menyimpan
data wali berulang pada setiap siswa jika nantinya satu wali dapat
memiliki beberapa anak.

Fitur:

-   CRUD siswa.
-   Pencarian dan filter.
-   Detail siswa.
-   Riwayat keikutsertaan kelas.
-   Riwayat jadwal, presensi, nilai, dan pembayaran.
-   Aktivasi/nonaktivasi akun.

### 3.4 Tutor

Modul ini dapat diaktifkan ketika ada tutor selain owner.

Data tutor:

-   Profil tutor.
-   Kontak.
-   Keahlian/mata pelajaran.
-   Status aktif/nonaktif.
-   Akun pengguna terkait.

Fitur:

-   CRUD tutor.
-   Penugasan tutor ke kelas.
-   Riwayat kelas dan jadwal mengajar.
-   Pembatasan akses sesuai kelas yang ditugaskan.

### 3.5 Mata Pelajaran, Program, dan Kelas

Pisahkan konsep berikut:

-   **Mata pelajaran:** bidang akademik, misalnya Matematika, IPA,
    Fisika, atau Bahasa Inggris.
-   **Program:** paket/jenis layanan les, misalnya Persiapan Ujian
    Matematika SMP.
-   **Kelas:** kelompok pembelajaran yang memiliki siswa, tutor, jadwal,
    dan materi.

Data program:

-   Nama program.
-   Mata pelajaran.
-   Jenjang dan tingkat.
-   Deskripsi.
-   Target pembelajaran.
-   Status aktif/nonaktif.

Data kelas:

-   Nama/kode kelas.
-   Program.
-   Tutor (dapat lebih dari satu jika dibutuhkan).
-   Daftar siswa.
-   Tanggal mulai dan selesai.
-   Status kelas.
-   Catatan.

Fitur:

-   CRUD mata pelajaran.
-   CRUD program.
-   Membuat kelas dari program.
-   Menambahkan/mengeluarkan siswa dari kelas.
-   Menetapkan tutor.
-   Melihat riwayat kelas.

Untuk les one-on-one, satu kelas dapat berisi satu siswa. Desain jangan
mengasumsikan semua kelas harus berisi banyak siswa.

### 3.6 Jadwal, Pertemuan, dan Presensi

Jadwal berulang dan pertemuan aktual sebaiknya dibedakan. Jadwal dapat
menjadi pola/rencana, sedangkan pertemuan menyimpan sesi yang
benar-benar dijadwalkan.

Data pertemuan:

-   Kelas.
-   Tutor.
-   Tanggal.
-   Waktu mulai dan selesai.
-   Metode: online/offline.
-   Lokasi atau tautan meeting.
-   Status: scheduled, completed, cancelled, atau rescheduled.
-   Catatan pertemuan.

Presensi:

-   Siswa.
-   Pertemuan.
-   Status: hadir, izin, sakit, atau tanpa keterangan.
-   Catatan.
-   Waktu pencatatan.

Fitur:

-   Tampilan kalender dan daftar jadwal.
-   Membuat dan mengubah jadwal.
-   Membatalkan atau menjadwalkan ulang.
-   Presensi per pertemuan.
-   Riwayat kehadiran.
-   Validasi bentrok jadwal tutor dan siswa.
-   Pengingat jadwal (tahap lanjutan).

Simpan waktu dengan konsisten dan gunakan timezone aplikasi yang sesuai,
misalnya `Asia/Jakarta`.

### 3.7 Materi Pembelajaran

Struktur materi yang disarankan:

`Program/Kelas -> Bab/Topik -> Materi`

Jenis materi:

-   PDF/dokumen.
-   Gambar.
-   Video atau tautan video.
-   Tautan eksternal.
-   Teks penjelasan.

Data materi:

-   Judul.
-   Deskripsi.
-   Bab/topik.
-   Kelas atau program terkait.
-   File atau URL.
-   Urutan tampil.
-   Status publikasi.
-   Pembuat.

Fitur:

-   CRUD bab/topik.
-   Upload dan hapus materi.
-   Mengurutkan materi.
-   Publikasi/draft.
-   Siswa hanya dapat melihat materi kelas yang diikutinya.

Gunakan private storage untuk dokumen yang tidak boleh diakses publik.
Validasi tipe dan ukuran file di backend. Jangan menyimpan file besar
langsung sebagai blob database.

### 3.8 Tugas, Kuis, dan Pengumpulan

**Tugas:**

-   Judul dan instruksi.
-   Kelas.
-   Materi/topik terkait.
-   Tenggat waktu.
-   Lampiran.
-   Status draft/published/closed.

**Pengumpulan tugas:**

-   Siswa.
-   Tugas.
-   Jawaban teks dan/atau file.
-   Waktu pengumpulan.
-   Status.
-   Nilai.
-   Feedback tutor.

**Kuis tahap lanjutan:**

-   Pilihan ganda.
-   Benar/salah.
-   Isian singkat.
-   Esai.
-   Bank soal.
-   Batas waktu.
-   Pengacakan soal (opsional).

Aturan:

-   Siswa hanya dapat mengakses tugas kelasnya.
-   Validasi tenggat waktu di backend.
-   Simpan riwayat pengumpulan jika siswa boleh melakukan revisi.
-   Nilai dan feedback hanya dapat diubah oleh pihak yang berwenang.

### 3.9 Penilaian dan Progress Siswa

Fitur:

-   Nilai tugas dan kuis.
-   Catatan evaluasi per pertemuan.
-   Rekap nilai per mata pelajaran/program.
-   Grafik perkembangan nilai.
-   Rekap kehadiran.
-   Kompetensi yang sudah dikuasai dan perlu ditingkatkan (dapat
    ditambahkan setelah MVP).

Hindari membuat satu angka progress yang tidak memiliki definisi jelas.
Jika menampilkan persentase, dokumentasikan rumusnya, misalnya
berdasarkan materi yang ditandai selesai atau tugas yang diselesaikan.

### 3.10 Paket, Invoice, dan Pembayaran

Paket:

-   Nama paket.
-   Jumlah pertemuan atau periode.
-   Harga.
-   Masa berlaku.
-   Deskripsi.
-   Status aktif/nonaktif.

Invoice:

-   Nomor invoice.
-   Siswa/pelanggan.
-   Paket atau layanan.
-   Tanggal terbit.
-   Jatuh tempo.
-   Subtotal, diskon (jika ada), dan total.
-   Status: draft, unpaid, partially_paid, paid, overdue, cancelled.

Pembayaran:

-   Invoice.
-   Tanggal pembayaran.
-   Nominal.
-   Metode pembayaran.
-   Referensi transaksi (opsional).
-   Bukti pembayaran.
-   Status verifikasi.

MVP dapat menggunakan konfirmasi transfer manual. Payment gateway tidak
wajib pada tahap awal.

**Penting:** Jangan mengasumsikan satu invoice selalu dibayar sekali.
Jika mendukung cicilan atau pembayaran sebagian, desain relasi invoice
dan payments harus memungkinkan beberapa pembayaran untuk satu invoice.

### 3.11 Notifikasi

Tahap awal:

-   Notifikasi tugas baru.
-   Pengingat tenggat tugas.
-   Perubahan jadwal.
-   Nilai/feedback tersedia.
-   Invoice dibuat atau jatuh tempo.

Gunakan Laravel Notifications. Untuk pengiriman terjadwal atau proses
berat, gunakan Laravel Queue. Integrasi WhatsApp/email dapat ditambahkan
setelah alur inti stabil.

------------------------------------------------------------------------

## 4. Prioritas MVP

Bangun sistem secara bertahap. Jangan mengimplementasikan semua modul
sekaligus.

### MVP --- wajib berfungsi

1.  Login dan role dasar.
2.  Dashboard Admin dan Siswa.
3.  CRUD siswa.
4.  CRUD mata pelajaran.
5.  CRUD program dan kelas.
6.  Penempatan siswa ke kelas.
7.  Jadwal/pertemuan.
8.  Presensi.
9.  Upload dan akses materi.
10. Tugas dan pengumpulan tugas.
11. Penilaian dan feedback sederhana.

### Tahap 2

1.  Tutor multi-user dan pembatasan akses tutor.
2.  Kuis dan bank soal.
3.  Grafik progress dan laporan akademik.
4.  Paket, invoice, dan pembayaran.
5.  Notifikasi otomatis.
6.  Akses orang tua/wali.

### Tahap 3

1.  Integrasi WhatsApp.
2.  Payment gateway.
3.  AI Learning Assistant.
4.  AI Question Generator.
5.  Gamification.
6.  Aplikasi mobile jika memang dibutuhkan.

------------------------------------------------------------------------

## 5. Rekomendasi Arsitektur Teknis

Gunakan **Modular Monolith**. Satu aplikasi Laravel menangani backend
dan halaman web Vue melalui Inertia.

Alur umum:

1.  Browser membuka halaman Vue melalui route Laravel.
2.  Laravel menjalankan middleware, authorization, validasi, dan
    business logic.
3.  Controller mengirim data halaman melalui Inertia.
4.  Vue merender halaman.
5.  Form dikirim ke route Laravel dan diproses kembali oleh backend.

### Stack

  -----------------------------------------------------------------------
  Bagian                              Rekomendasi
  ----------------------------------- -----------------------------------
  Backend                             Laravel sesuai versi starter kit

  Frontend                            Vue 3

  Bridge                              Inertia.js

  Build                               Vite

  Styling                             Tailwind CSS sesuai starter kit

  Database                            PostgreSQL atau MySQL

  Authentication                      Laravel Vue Starter Kit

  Authorization                       Policy/Gate; Spatie Permission jika
                                      kebutuhan role berkembang

  Charts                              ApexCharts atau library Vue sejenis

  Calendar                            FullCalendar

  File storage                        Laravel Filesystem; S3-compatible
                                      storage bila diperlukan

  Queue                               Laravel Queue

  PDF                                 DomPDF atau solusi PDF Laravel yang
                                      sesuai
  -----------------------------------------------------------------------

Jangan menambahkan dependency sebelum memastikan starter kit atau
project belum menyediakan solusi serupa.

### Ketentuan khusus karena starter kit sudah terpasang

Sebelum coding:

-   Periksa `composer.json` dan `package.json`.
-   Periksa struktur `routes/web.php`.
-   Periksa model `User`, migration, middleware, dan konfigurasi auth.
-   Periksa struktur `resources/js` atau direktori frontend yang
    digunakan starter kit.
-   Periksa layout, komponen UI, dan pola form yang sudah tersedia.
-   Pertahankan konfigurasi Vite dan Inertia yang sudah berjalan.
-   Jangan menjalankan installer starter kit lagi.
-   Jangan mengganti autentikasi bawaan tanpa kebutuhan yang jelas.
-   Ikuti konvensi penamaan dan struktur yang sudah ada.

------------------------------------------------------------------------

## 6. Rancangan Entitas Database Awal

Berikut daftar entitas konseptual. Nama kolom dan normalisasi final
harus ditentukan setelah memeriksa struktur starter kit dan membuat ERD.

  -----------------------------------------------------------------------
  Modul                               Tabel konseptual
  ----------------------------------- -----------------------------------
  Akun                                `users`

  Profil                              `students`, `tutors`, `parents`

  Relasi wali                         `parent_student`

  Akademik                            `subjects`, `programs`

  Kelas                               `classes`, `class_students`,
                                      `class_tutors`

  Jadwal                              `schedules` (jika diperlukan),
                                      `meetings`

  Presensi                            `attendances`

  Materi                              `chapters`, `learning_materials`

  Tugas                               `assignments`,
                                      `assignment_attachments`,
                                      `submissions`

  Kuis                                `quizzes`, `questions`,
                                      `question_options`,
                                      `quiz_attempts`, `quiz_answers`

  Penilaian                           `grades`, `student_progress`,
                                      `learning_notes`

  Keuangan                            `packages`, `invoices`,
                                      `invoice_items`, `payments`

  Sistem                              `notifications` (Laravel), tabel
                                      queue sesuai konfigurasi
  -----------------------------------------------------------------------

### Relasi penting

-   `users` dapat memiliki profil siswa atau tutor sesuai role.
-   `parents` dapat terhubung dengan banyak `students`.
-   `programs` terhubung dengan `subjects`.
-   `classes` terhubung dengan satu program.
-   `classes` dan `students` memiliki relasi many-to-many melalui
    `class_students`.
-   `classes` dan `tutors` dapat memiliki relasi many-to-many melalui
    `class_tutors`.
-   `meetings` terhubung dengan kelas dan tutor.
-   `attendances` menghubungkan siswa dengan pertemuan.
-   `learning_materials` terhubung dengan bab/topik dan kelas atau
    program sesuai kebutuhan akses.
-   `assignments` terhubung dengan kelas.
-   `submissions` menghubungkan siswa dengan tugas.
-   `invoices` dapat memiliki beberapa `payments`.

Gunakan foreign key, index, unique constraint, dan aturan delete yang
disengaja. Hindari cascade delete untuk transaksi keuangan dan riwayat
akademik yang perlu dipertahankan.

------------------------------------------------------------------------

## 7. Struktur Kode yang Disarankan

Jangan memaksakan struktur folder baru sebelum memeriksa struktur
project saat ini. Gunakan pola berikut sebagai target pengorganisasian
bertahap:

``` text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Student/
│   │   └── Tutor/
│   └── Requests/
│       ├── Student/
│       ├── Class/
│       └── Assignment/
├── Models/
├── Policies/
├── Services/
└── Notifications/

resources/
└── js/
    ├── components/
    ├── layouts/
    ├── pages/
    │   ├── Admin/
    │   │   ├── Dashboard/
    │   │   ├── Students/
    │   │   ├── Subjects/
    │   │   ├── Programs/
    │   │   ├── Classes/
    │   │   ├── Schedules/
    │   │   ├── Materials/
    │   │   ├── Assignments/
    │   │   └── Payments/
    │   ├── Student/
    │   └── Tutor/
    ├── types/
    └── lib/

routes/
└── web.php

database/
├── migrations/
├── factories/
└── seeders/
```

Gunakan Form Request untuk validasi yang kompleks, Policy untuk
otorisasi resource, dan Service/Action class bila business logic mulai
kompleks. Jangan membuat abstraksi berlebihan untuk CRUD sederhana.

------------------------------------------------------------------------

## 8. UI/UX Guidelines

Buat antarmuka yang profesional, modern, bersih, dan mudah digunakan
untuk kegiatan belajar.

### Prinsip desain

-   Responsive untuk desktop, tablet, dan mobile.
-   Navigasi sidebar untuk dashboard.
-   Hierarki informasi jelas.
-   Form mudah dipahami.
-   Tabel memiliki pencarian, filter, pagination, dan empty state.
-   Gunakan dialog konfirmasi untuk aksi destruktif.
-   Tampilkan loading, success, dan error state.
-   Gunakan konsistensi warna, spacing, typography, dan komponen.
-   Hindari dashboard yang penuh dekorasi tetapi minim informasi.

### Halaman utama

**Admin:**

-   Dashboard.
-   Siswa.
-   Tutor.
-   Mata Pelajaran.
-   Program.
-   Kelas.
-   Jadwal.
-   Presensi.
-   Materi.
-   Tugas.
-   Penilaian.
-   Paket dan Pembayaran.
-   Laporan.
-   Pengaturan.

**Siswa:**

-   Dashboard.
-   Program/Kelas Saya.
-   Jadwal.
-   Materi.
-   Tugas.
-   Nilai dan Progress.
-   Tagihan.
-   Profil.

Menu harus ditampilkan berdasarkan role dan permission.

------------------------------------------------------------------------

## 9. Security dan Kualitas Data

Wajib diterapkan:

-   Validasi seluruh input di backend.
-   Authorization menggunakan Policy/Gate atau permission yang sesuai.
-   Siswa hanya dapat melihat data miliknya dan kelas yang diikutinya.
-   Tutor hanya dapat mengelola kelas yang ditugaskan.
-   Orang tua hanya dapat melihat anak yang terhubung dengannya.
-   Validasi upload file: MIME/type, ukuran, dan lokasi penyimpanan.
-   Gunakan private storage untuk file sensitif.
-   Jangan menyimpan password dalam bentuk plaintext.
-   Jangan mengekspos secret API di frontend.
-   Gunakan CSRF protection dan mekanisme keamanan bawaan Laravel.
-   Gunakan transaksi database untuk proses multi-tabel yang harus
    konsisten.
-   Simpan riwayat transaksi dan nilai; hindari penghapusan permanen
    tanpa kebijakan.
-   Terapkan backup database dan file secara berkala.

------------------------------------------------------------------------

## 10. Testing dan Kriteria Selesai

Setiap modul dianggap selesai jika:

1.  Halaman dapat diakses oleh role yang benar.
2.  Pengguna tanpa izin ditolak oleh backend.
3.  Validasi input berjalan dan pesan error jelas.
4.  CRUD berjalan sesuai kebutuhan.
5.  Relasi database tersimpan dengan benar.
6.  Tampilan loading, empty, success, dan error tersedia.
7.  Tampilan responsif.
8.  Ada test untuk alur penting.

Prioritaskan test untuk:

-   Login dan akses role.
-   Admin membuat siswa.
-   Admin membuat kelas dan menambahkan siswa.
-   Jadwal tidak bentrok.
-   Presensi per pertemuan.
-   Siswa hanya mengakses materi kelasnya.
-   Siswa mengumpulkan tugas.
-   Tutor memberi nilai.
-   Invoice dan pembayaran (ketika modul keuangan dibuat).

------------------------------------------------------------------------

## 11. Urutan Implementasi

Kerjakan secara berurutan dan pastikan setiap tahap berjalan sebelum
lanjut.

### Tahap 0 --- Audit project

-   Identifikasi versi Laravel dan Vue.
-   Identifikasi starter kit dan pola Inertia.
-   Jalankan project dan pastikan halaman bawaan bekerja.
-   Periksa autentikasi, route, layout, komponen, dan migration.
-   Pastikan koneksi database.
-   Catat struktur yang sudah ada.
-   Jangan menghapus atau mengganti file bawaan yang masih diperlukan.

**Output:** ringkasan kondisi project dan rencana penyesuaian.

### Tahap 1 --- Fondasi

-   Buat migration dan model profil siswa.
-   Siapkan role/authorization sesuai kebutuhan.
-   Buat layout dashboard dan navigasi.
-   Buat seeder data awal.
-   Implementasikan dashboard sesuai role.

**Output:** pengguna dapat login dan melihat dashboard sesuai hak akses.

### Tahap 2 --- Data akademik

-   CRUD siswa.
-   CRUD mata pelajaran.
-   CRUD program.
-   CRUD kelas.
-   Penempatan siswa ke kelas.
-   Penugasan tutor jika sudah dibutuhkan.

**Output:** admin dapat mengelola struktur akademik.

### Tahap 3 --- Aktivitas pembelajaran

-   Jadwal dan pertemuan.
-   Validasi bentrok jadwal.
-   Presensi.
-   Materi dan upload file.

**Output:** kegiatan les dapat dijadwalkan dan materi dapat dibagikan.

### Tahap 4 --- Evaluasi pembelajaran

-   Pembuatan tugas.
-   Pengumpulan tugas.
-   Penilaian dan feedback.
-   Riwayat nilai.
-   Ringkasan perkembangan.

**Output:** proses belajar dapat dipantau.

### Tahap 5 --- Operasional bisnis

-   Paket les.
-   Invoice.
-   Pembayaran manual.
-   Rekap transaksi.
-   Notifikasi.

**Output:** operasional pembayaran tercatat.

### Tahap 6 --- Penyempurnaan

-   Laporan orang tua.
-   Integrasi WhatsApp.
-   AI.
-   Kuis lanjutan.
-   Optimasi performa dan UX.

**Output:** fitur lanjutan berdasarkan kebutuhan nyata pengguna.

------------------------------------------------------------------------

## 12. Instruksi untuk AI Coding Agent

Gunakan dokumen ini sebagai product requirement dan acuan teknis
project.

### Sebelum melakukan perubahan

1.  Baca struktur repository dan file konfigurasi.
2.  Pastikan Laravel Vue Starter Kit yang sudah terpasang tetap
    digunakan.
3.  Jangan mengasumsikan versi Laravel, struktur folder, package, atau
    komponen UI; periksa repository.
4.  Jelaskan rencana file yang akan dibuat/diubah sebelum melakukan
    perubahan besar.
5.  Identifikasi dampak perubahan terhadap fitur yang sudah ada.

### Saat implementasi

1.  Implementasikan satu modul pada satu waktu.
2.  Buat migration, model, relasi, request validation, policy,
    controller, route, dan halaman Vue yang diperlukan.
3.  Gunakan naming convention Laravel dan pola Inertia yang sudah
    digunakan project.
4.  Gunakan TypeScript jika project starter kit sudah menggunakannya.
5.  Gunakan komponen yang sudah tersedia sebelum membuat komponen baru.
6.  Hindari duplikasi kode.
7.  Jangan membuat API terpisah jika tidak diperlukan.
8.  Jangan menambahkan package tanpa alasan dan penjelasan.
9.  Jangan mengubah file konfigurasi global atau autentikasi tanpa
    menjelaskan dampaknya.
10. Jangan menggunakan data hardcoded untuk menggantikan data database
    pada fitur yang sudah diimplementasikan.
11. Pastikan authorization dilakukan di backend.
12. Buat test untuk alur bisnis penting.

### Setelah implementasi

-   Jalankan migration/test/build yang relevan.
-   Perbaiki error yang muncul.
-   Laporkan file yang dibuat dan diubah.
-   Jelaskan perubahan database.
-   Berikan perintah yang perlu dijalankan.
-   Sebutkan fitur yang sudah selesai dan yang belum.
-   Jangan menyatakan fitur selesai jika belum diuji.

### Batasan penting

-   Jangan membangun seluruh LMS dalam satu perubahan besar.
-   Jangan mengimplementasikan AI, payment gateway, WhatsApp, atau
    mobile app sebelum MVP stabil.
-   Jangan menghapus data atau migration existing.
-   Jangan mengganti stack yang sudah terpasang tanpa persetujuan.
-   Jika ada keputusan bisnis yang belum jelas, tanyakan satu pertanyaan
    paling penting sebelum membuat asumsi yang berdampak pada database
    atau alur bisnis.

------------------------------------------------------------------------

## 13. Definition of Done untuk MVP

MVP dapat dianggap siap digunakan ketika:

-   Admin dapat login dan mengelola siswa.
-   Admin dapat membuat mata pelajaran, program, dan kelas.
-   Admin dapat menambahkan siswa ke kelas.
-   Admin dapat membuat jadwal pertemuan.
-   Sistem mencegah bentrok jadwal sesuai aturan yang ditetapkan.
-   Presensi dapat dicatat per pertemuan.
-   Tutor/admin dapat membagikan materi.
-   Siswa hanya dapat mengakses materi kelasnya.
-   Tugas dapat dibuat dan dikumpulkan.
-   Tutor/admin dapat memberi nilai dan feedback.
-   Siswa dapat melihat tugas, nilai, dan jadwal miliknya.
-   Akses data telah diuji untuk mencegah kebocoran antar siswa.
-   Aplikasi lolos test alur utama dan production build.

------------------------------------------------------------------------

**Catatan penutup:** Dokumen ini adalah blueprint awal. Detail seperti
model pembayaran, aturan reschedule, durasi pertemuan, batas
keterlambatan tugas, dan siapa yang boleh membuat akun perlu
dikonfirmasi berdasarkan operasional les yang sebenarnya sebelum modul
terkait dibangun.
