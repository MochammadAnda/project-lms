# Sistem Desain (Design System) - Web LMS

Dokumen ini berisi panduan visual, arsitektur tata letak (*layout*), sistem warna, dan aturan tipografi untuk pengembangan aplikasi web Learning Management System (LMS). Fokus utama dari desain ini adalah **keterbacaan tinggi**, **minim distraksi**, dan **kenyamanan mata** untuk sesi belajar jangka panjang.

---

## 1. Filosofi Desain
* **Focus-First (Fokus pada Konten):** Elemen antarmuka (UI) menggunakan warna netral yang lembut agar konten pembelajaran (video, teks, kuis) menjadi pusat perhatian utama.
* **Clarity & Hierarchy (Kejelasan & Hierarki):** Struktur informasi disusun secara logis sehingga siswa selalu tahu di mana posisi mereka dalam suatu modul dan apa langkah selanjutnya.
* **Eye-Comfort (Nyaman di Mata):** Menghindari penggunaan warna putih murni (`#FFFFFF`) sebagai latar belakang utama dan hitam pekat (`#000000`) untuk teks guna mengurangi kelelahan mata (*eye strain*).

---

## 2. Palet Warna (Color System)

Pemilihan warna menggabungkan nuansa **Indigo/Biru** (melambangkan fokus, kepercayaan, dan ketenangan) dengan aksen **Emerald** (progres dan keberhasilan) di atas latar belakang netral yang hangat (*Slate/Off-white*).

### A. Warna Utama & Aksen (Brand & Accent)
| Peran | Nama Token | Kode Hex | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary** | `Indigo-600` | `#4F46E5` | Tombol utama (CTA), indikator modul aktif, tautan penting. |
| **Primary Hover** | `Indigo-700` | `#4338CA` | Efek *hover* pada tombol utama. |
| **Primary Subtle** | `Indigo-50` | `#EEF2FF` | Latar belakang *item* navigasi yang sedang aktif atau *highlight* ringan. |
| **Secondary** | `Sky-500` | `#0EA5E9` | Lencana (*badge*) kategori kursus, elemen interaktif sekunder. |

### B. Warna Netral (Surface & Text)
| Peran | Nama Token | Kode Hex | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Background App** | `Slate-50` | `#F8FAFC` | Latar belakang utama halaman aplikasi. |
| **Surface / Card** | `White` | `#FFFFFF` | Latar belakang kartu kursus, kotak materi bacaan, *sidebar*, dan *navbar*. |
| **Border / Divider**| `Slate-200` | `#E2E8F0` | Garis pemisah antar bagian, batas kartu (*card border*), garis input form. |
| **Text Primary** | `Slate-900` | `#0F172A` | Judul utama, teks materi bacaan utama. |
| **Text Secondary** | `Slate-600` | `#475569` | Subjudul, deskripsi singkat kursus, metadata (durasi, nama pengajar). |
| **Text Muted** | `Slate-400` | `#94A3B8` | *Placeholder* teks, label non-aktif, informasi waktu lampau. |

### C. Warna Semantik (Status & Feedback)
| Status | Warna Utama | Latar Belakang Halus | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Success** (Selesai/Lulus) | `#10B981` (`Emerald-500`) | `#ECFDF5` (`Emerald-50`) | *Progress bar* selesai, centang modul tuntas, skor kuis lulus. |
| **Warning** (Perhatian) | `#F59E0B` (`Amber-500`) | `#FFFBEB` (`Amber-50`) | Tenggat waktu tugas mendekat, status kuis *in-progress*. |
| **Danger** (Gagal/Error) | `#EF4444` (`Red-500`) | `#FEF2F2` (`Red-50`) | Jawaban kuis salah, batas waktu terlewat, pesan *error* sistem. |

---

## 3. Tipografi (Typography)

Menggunakan kombinasi jenis huruf modern yang dirancang khusus untuk layar digital (*screen legibility*).

* **Font Utama (UI & Headings):** `Plus Jakarta Sans` atau `Inter` (Sans-serif).
* **Font Bacaan Panjang (Opsional untuk Artikel/Modul):** `Inter` atau `Merriweather` (Serif lembut untuk nuansa buku).
* **Font Kode (Untuk materi pemrograman):** `JetBrains Mono` atau `Fira Code` (Monospace).

### Skala Tipografi (Type Scale)
*Menggunakan basis `1rem = 16px`.*

| Elemen | Ukuran (Desktop / Mobile) | Weight | Line Height | Letter Spacing | Penggunaan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **H1 (Page Title)** | `2.25rem` (36px) / `1.75rem` (28px) | `700` (Bold) | `1.2` | `-0.02em` | Judul utama halaman atau judul besar kursus. |
| **H2 (Section Title)** | `1.5rem` (24px) / `1.25rem` (20px) | `600` (SemiBold) | `1.3` | `-0.01em` | Judul bab dalam materi bacaan, bagian dashboard. |
| **H3 (Card / Sub-bab)**| `1.125rem` (18px) / `1rem` (16px) | `600` (SemiBold) | `1.4` | `0em` | Judul pada kartu kursus, sub-judul materi. |
| **Body Large (Materi)**| `1.0625rem` (17px) / `1rem` (16px)| `400` (Regular) | `1.75` | `0em` | **Teks isi modul pembelajaran** (Jarak baris lebar agar mudah dibaca). |
| **Body Default (UI)** | `0.9375rem` (15px) / `0.875rem` (14px)| `400` (Regular) | `1.5` | `0em` | Deskripsi umum, teks menu navigasi, komentar diskusi. |
| **Caption / Meta** | `0.75rem` (12px) | `500` (Medium) | `1.4` | `0.02em` | Label durasi video, status progres, tag kategori. |

> **Aturan Lebar Bacaan (Measure):** Untuk materi berbentuk artikel/teks, batasi lebar kontainer teks maksimal **`65ch` hingga `75ch`** (sekitar `680px - 720px`) agar mata pembaca tidak lelah berpindah baris.

---

## 4. Arsitektur Tata Letak (Layout & Grid)

Aplikasi dibagi menjadi dua mode tata letak utama: **Mode Eksplorasi (Dashboard)** dan **Mode Fokus Belajar (Course Player)**.

### A. Mode Eksplorasi (Dashboard & Katalog Kursus)
Menggunakan pola klasik *Sidebar + Topbar + Fluid Grid*.

```text
+-------------------------------------------------------------------+
| [Logo LMS]           [Search Bar Global...]       [Notif] [Profil] |  <-- Topbar (Height: 64px, Sticky)
+---------------+---------------------------------------------------+
|               |                                                   |
|  Sidebar      |  Main Content Area (Max-width: 1280px, Centered)  |
|  (Width:      |  Padding: 24px (Mobile) / 32px (Desktop)          |
|   240px)      |                                                   |
|               |  +---------------------------------------------+  |
|  - Dashboard  |  | Banner Lanjutkan Belajar (Resume Course)    |  |
|  - Kursusku   |  +---------------------------------------------+  |
|  - Katalog    |                                                   |
|  - Jadwal     |  Grid Kursus (3 Kolom Desktop, 2 Tablet, 1 HP)    |
|  - Sertifikat |  +-------------+  +-------------+  +-----------+  |
|               |  | Card Kursus |  | Card Kursus |  | Card      |  |
|               |  +-------------+  +-------------+  +-----------+  |
+---------------+---------------------------------------------------+
```

* **Grid System:** 12-column CSS Grid dengan jarak antar kolom (*gap*) sebesar `24px`.
* **Responsivitas:** Pada layar tablet/mobile (`< 1024px`), *Sidebar* berubah menjadi *Drawer Menu* (tersembunyi di balik ikon hamburger).

### B. Mode Fokus Belajar (Course Player / Ruang Kelas)
Saat pengguna masuk ke dalam materi kursus, navigasi utama aplikasi disembunyikan untuk memaksimalkan ruang belajar.

```text
+-------------------------------------------------------------------+
| [<- Kembali]  Judul Kursus: Dasar Pemrograman Web   [Progress 60%]|  <-- Minimal Header (Height: 56px)
+-----------------------------------------------+-------------------+
|                                               |                   |
|  Area Konten Utama (Fleksibel ~72% lebar)     |  Silabus / Modul  |
|                                               |  (Width: 340px,   |
|  +-----------------------------------------+  |   Scrollable)     |
|  |                                         |  |                   |
|  |      Video Player (Rasio 16:9)          |  |  [v] Bab 1: Intro  |
|  |      atau Kontainer Artikel / Kuis      |  |   - [x] Materi 1  |
|  |                                         |  |   - [>] Materi 2  |
|  +-----------------------------------------+  |   - [ ] Kuis 1    |
|                                               |                   |
|  [Tab: Ringkasan | Catatan | Diskusi | File]  |  [>] Bab 2: HTML  |
|  Konten tab berada di sini (Max-width 720px)  |   - [ ] Materi 3  |
|                                               |   - [ ] Materi 4  |
|  [ < Materi Sebelumnya ]   [ Selesai & Lanjut > ]                 |
+-----------------------------------------------+-------------------+
```

* **Silabus Sidebar (Kanan):** Ditempatkan di sebelah kanan (atau dapat dilipat/*collapsible*) agar pengguna di Indonesia (membaca dari kiri ke kanan) langsung melihat konten materi terlebih dahulu saat halaman dimuat.
* **Aksi Navigasi Bawah:** Tombol **"Selesai & Lanjut"** selalu berada di bagian bawah area konten untuk memandu alur belajar secara linear.

---

## 5. Spesifikasi Komponen Kunci (UI Components)

### 1. Kartu Kursus (Course Card)
* **Border Radius:** `12px` (`rounded-xl`).
* **Border:** `1px solid #E2E8F0` dengan *shadow* sangat halus (`0 1px 3px rgba(0,0,0,0.05)`).
* **Struktur Vertikal:**
  1. *Thumbnail* gambar dengan rasio `16:9`.
  2. *Badge* kategori di atas judul (ukuran `12px`, latar `Indigo-50`, teks `Indigo-600`).
  3. Judul kursus (maksimal 2 baris, gunakan *line-clamp* jika lebih).
  4. *Progress bar* di bagian bawah kartu (tinggi `6px`, sudut membulat penuh, warna `Emerald-500`) disertai teks persentase (misal: *"75% Selesai"*).

### 2. Tombol (Buttons)
* **Tinggi Standar:** `40px` untuk tombol standar, `48px` untuk tombol aksi utama di ruang belajar.
* **Border Radius:** `8px` (`rounded-lg`).
* **Padding Horizontal:** `16px` hingga `20px`.

### 3. Spasi (Spacing System)
Menggunakan kelipatan **4px / 8px** untuk konsistensi visual di seluruh komponen:
* `4px` (`0.25rem`): Jarak ikon dengan teks di dalam tombol/lencana.
* `8px` (`0.5rem`): Jarak antar elemen kecil yang saling berkaitan (label dan input).
* `16px` (`1rem`): Padding dalam komponen kecil, jarak antar item dalam daftar modul.
* `24px` (`1.5rem`): Padding di dalam Kartu (*Card*), jarak antar kolom Grid.
* `32px` (`2rem`): Margin pemisah antar bagian utama halaman (*Section*).