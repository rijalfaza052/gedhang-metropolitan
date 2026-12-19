# DESIGN.md — Website Pemesanan Gedhang Metropolitan

Dial: **ENERGY 2 / RHYTHM 2 / MOTION 2**

**Design Read:** Mobile-first F&B ordering storefront untuk pembeli camilan di Surabaya, dengan gaya *warm street-bakery* yang berakar pada warna kuning, cokelat *cocoa*, dan *maroon* dari logo Gedhang Metropolitan. Dibangun di atas **CodeIgniter 4 View + Tailwind CSS**.

---

## 1. Color System (Extracted from `logo.jpeg` & Product Box Photos)

| Peran | Nama / Penggunaan | Kode Hex | Tailwind Class Saran |
| :--- | :--- | :--- | :--- |
| **Base Background** | Warm Cream (latar utama halaman & navbar) | `#FFF9EC` | `bg-[#FFF9EC]` |
| **Secondary Surface** | Soft Banana Cream (latar *Hero Section* & *Tentang Kami*) | `#F7ECD4` | `bg-[#F7ECD4]` |
| **Card Surface** | Putih bersih untuk kartu menu | `#FFFFFF` | `bg-white` |
| **Card Border** | Border krem lembut untuk kartu | `#E9D9B8` | `border-[#E9D9B8]` |
| **Primary Text / Cocoa Surface** | Deep Cocoa (> 11:1 kontras di atas `#FFF9EC`) | `#3B1D0A` | `text-[#3B1D0A]` |
| **Muted Text** | Warm Cocoa (WCAG AA compliant di atas `#FFF9EC`) | `#6B3F1D` | `text-[#6B3F1D]` |
| **Brand Accent (CTA / Highlights)** | Banana Gold — **wajib** dipasangkan dengan teks gelap `#3B1D0A`, jangan teks putih | `#FACC15` | `bg-yellow-400 text-[#3B1D0A]` |
| **Primary Hover** | Kuning lebih gelap untuk state *hover* tombol | `#EAB308` | `hover:bg-yellow-500` |
| **Secondary Brand Accent** | Logo Maroon (badge, ring logo, focus ring) | `#881313` | `text-[#881313]` / `ring-[#881313]` |
| **Footer Background** | Cocoa sangat gelap / arang hangat untuk footer | `#1F0F05` / `#111111` | `bg-[#1F0F05]` |

---

## 2. Typography & Readability

* **Headings:** Bold, warm display sans (`Plus Jakarta Sans` atau system geometric fallback), gunakan *fluid* `clamp()` sizing agar judul tidak pernah meluap di layar `360px`.
* **Body & Prices:** Sans-serif bersih dengan **`tabular-nums`** pada harga `Rp` agar perbandingan harga M/L sejajar rapi.
* **Skala Tipografi Acuan:**
  * **Brand Logo Text:** `20px–24px`, `Bold (700)`, `leading-tight`.
  * **Hero Heading (H1):** `clamp(1.75rem, 4vw, 3rem)`, `Bold (700)`, `leading-[1.15]`.
  * **Section Heading (H2):** `clamp(1.5rem, 3vw, 2rem)`, `Bold (700)`.
  * **Step Title (H3):** `22px–26px`, `Bold (700)` — dengan prefiks angka `01`, `02`, `03` (`text-[#881313]` atau `text-[#6B3F1D]`).
  * **Card Title:** `16px`, `SemiBold (600)`.
  * **Body / Deskripsi:** `14px–15px`, `Regular (400)`, `leading-relaxed`.
  * **Price Text:** `13px–14px`, `Medium (500)`, `tabular-nums`.

---

## 3. Logo & Product Photography Rules

* **Logo (`public/assets/images/logo.jpeg`):** Render di dalam bingkai lingkaran (`rounded-full overflow-hidden`) dengan sedikit skala (`scale-[1.06]`) untuk memotong pola *checkerboard* sudut bawaan dengan bersih sambil menjaga ring *maroon* tetap tajam.
* **Products (2/2 tersedia):**
  * `Pisang Nugget` -> `assets/images/produk/pisang-nugget.jpeg`
  * `Pisang Lumpia` -> `assets/images/produk/pisang-lumpia.jpeg`
* **Menu Variants (27/30 foto persis tersedia di `assets/images/menu/`):**
  * Tampilkan foto yang persis cocok untuk 27 varian yang sudah punya foto (`Choco` 9/9, `Tiramisu` 9/9, `Cheese` 3/3, `Matcha` 6/9).
  * Untuk 3 varian Matcha yang belum memiliki foto individual (`matcha-peanut`, `matcha-cheese-oreo`, `matcha-cheese-milo`), gunakan *fallback* jujur ke `matcha.jpeg` disertai catatan halus (*"Foto varian dasar"*), dan deteksi otomatis foto *slug* persis jika nanti ditambahkan.

---

## 4. Layout, Responsive 360px & Horizontal Scroll

* **Zero Horizontal Overflow:** Nol *overflow* horizontal di level halaman mulai dari `360px` ke atas (`overflow-x-clip` pada *outer wrapper*, jangan pakai *slab* `100vh` kaku).
* **Tap Targets:** Minimal `44x44px` pada semua pemilih ukuran (`M`/`L`), tombol jumlah `+/-`, tab kelompok, dan kontrol checkout.
* **Horizontal Scroll Strip pada Kelompok Menu:** Kelompok menu menggunakan strip geser horizontal (`overflow-x-auto snap-x snap-mandatory` dengan `data-lenis-prevent`) ditambah tombol geser kiri/kanan yang aksesibel dengan keyboard.

---

## 5. Urutan Layout Landing Page (`/`)

Urutan section di halaman **Beranda (`/`)**:

1. **Header / Navbar** (`sticky top-0 z-50 bg-[#FFF9EC]/95 backdrop-blur border-b border-[#E9D9B8]`)
   * Kiri: Logo bulat (`scale-[1.06]`) + **"Gedhang Metropolitan"**.
   * Kanan: `Beranda` (`/`), `Menu` (`/menu`), `Kontak` (`/#kontak`), `Tentang Kami` (`/#tentang-kami`), dan ikon **Keranjang** (`bg-yellow-400 text-[#3B1D0A]`) dengan *badge* jumlah item (`bg-[#881313] text-white`).
   * **Aksesibilitas:** Sembunyikan *skip-link* *"Langsung ke konten utama"* dengan class `sr-only focus:not-sr-only`.
2. **Bagian 1 — Hero Section** (`bg-[#F7ECD4]`)
   * Headline (`<h1>` langsung terlihat saat *load* untuk melindungi LCP 4G < 3 detik): *"Nikmati Olahan **Pisang** Favorit, Pesan Praktis dari Rumah"*.
   * Subheadline: Penjelasan singkat pilih varian, bayar QRIS, konfirmasi WA.
   * CTA: **`Jelajahi Menu`** (mengarah ke **`/menu`**) & **`Tentang Kami`** (scroll ke section Tentang Kami).
   * Kanan: Foto box kuning Gedhang Metropolitan (`rounded-2xl shadow-lg`).
3. **Bagian 2 — Menu Favorit** *(Urutan ke-2)*
   * Header kiri: **"Menu favorit"** + subjudul *"Pilihan Varian Favorit"*.
   * Strip/grid 4 kartu favorit (`Choco Cheese` Mulai Rp22.000, `Tiramisu Oreo` Mulai Rp20.000, `Matcha Milo` Mulai Rp20.000, `Cheese Oreo` Mulai Rp22.000) dengan harga `tabular-nums`.
   * **Wajib di Bawah Kartu Favorit:** Tulisan/label **"Menu"** dan di bawahnya tautan/tombol **"Jelajahi Menu"** menuju halaman **`/menu`**.
4. **Bagian 3 — Cara Pesan (3 Langkah Mudah)** *(Urutan ke-3)*
   * `01` **Pilih Varian Menu** (Pilih Pisang Nugget / Lumpia, ukuran M/L, dan 1 rasa).
   * `02` **Isi Data Pemesanan** (Buka keranjang, isi nama pemesan, pilih ambil di tempat atau GoSend + alamat & patokan). *Catatan: tanpa mewajibkan nomor WA sesuai FR-05 & NFR-06.*
   * `03` **Bayar QRIS & Konfirmasi WhatsApp** (Bayar lewat Midtrans sampai muncul struk `LUNAS`, lalu tekan Kirim ke WhatsApp).
5. **Bagian 4 — Tentang Kami & Info Outlet** (`bg-[#F7ECD4]`, `id="tentang-kami"`)
   * Deskripsi singkat, Alamat (`Jln Ketintang Baru 3 No. 36`), Jam Operasional (`14.00–21.30 WIB`), dan info platform pesan antar (`GoFood, GrabFood, ShopeeFood`).
6. **Bagian 5 — Footer** (`bg-[#1F0F05] text-[#FFF9EC]`, `id="kontak"`)
   * Identitas & jam buka, nomor pesan antar (`+62-888-488-94-23`), dan keterangan GoFood, GrabFood, ShopeeFood (tanpa tautan).

---

## 6. Rancangan Halaman Menu / Katalog Lengkap (`/menu`)

Sesuai **FR-02 & FR-03**:

* **Navigasi Masuk:** Dari menu `Menu` di Navbar, tombol `Jelajahi Menu` di Hero, maupun di bawah section Menu Favorit.
* **Konsep Tampilan:** Kelompok menu ditampilkan per kategori (`Choco`, `Tiramisu`, `Matcha`, `Cheese`) menggunakan *sticky anchor jump* di atas + strip geser horizontal (`overflow-x-auto snap-x snap-mandatory` dengan `data-lenis-prevent` dan tombol panah kiri/kanan).
* **Pemilih Produk & Ukuran (AB-05 & FR-03):**
  * Pilih jenis produk: **Pisang Nugget** atau **Pisang Lumpia**.
  * Pilih ukuran box: **M** atau **L** (harga otomatis mengikuti tabel dengan `tabular-nums`).
  * Satu box = **satu varian menu** dari daftar (tidak bisa menggabungkan 2 varian bebas).
* **Daftar Lengkap 30 Menu (BRD Bab 2.4):**
  1. **Choco (9 menu):** Choco (`M: Rp15.000 | L: Rp25.000`), Choco Cheese (`Rp22.000 | Rp32.000`), Choco Oreo (`Rp20.000 | Rp30.000`), Choco Milo (`Rp20.000 | Rp30.000`), Choco Wijen (`Rp20.000 | Rp30.000`), Choco Almond (`Rp20.000 | Rp30.000`), Choco Peanut (`Rp20.000 | Rp30.000`), Choco Cheese Oreo (`Rp25.000 | Rp35.000`), Choco Cheese Milo (`Rp25.000 | Rp35.000`).
  2. **Tiramisu (9 menu):** Tiramisu (`Rp15.000 | Rp25.000`), Tiramisu Cheese (`Rp22.000 | Rp32.000`), Tiramisu Oreo (`Rp20.000 | Rp30.000`), Tiramisu Milo (`Rp20.000 | Rp30.000`), Tiramisu Wijen (`Rp20.000 | Rp30.000`), Tiramisu Almond (`Rp20.000 | Rp30.000`), Tiramisu Peanut (`Rp20.000 | Rp30.000`), Tiramisu Cheese Oreo (`Rp25.000 | Rp35.000`), Tiramisu Cheese Milo (`Rp25.000 | Rp35.000`).
  3. **Matcha (9 menu):** Matcha (`Rp15.000 | Rp25.000`), Matcha Cheese (`Rp22.000 | Rp32.000`), Matcha Oreo (`Rp20.000 | Rp30.000`), Matcha Milo (`Rp20.000 | Rp30.000`), Matcha Wijen (`Rp20.000 | Rp30.000`), Matcha Almond (`Rp20.000 | Rp30.000`), Matcha Peanut (`Rp20.000 | Rp30.000` *fallback*), Matcha Cheese Oreo (`Rp25.000 | Rp35.000` *fallback*), Matcha Cheese Milo (`Rp25.000 | Rp35.000` *fallback*).
  4. **Cheese (3 menu):** Cheese (`Rp17.000 | Rp27.000`), Cheese Oreo (`Rp22.000 | Rp32.000`), Cheese Milo (`Rp22.000 | Rp32.000`).

---

## 7. Motion & Performance Rules

* **Lenis:** *Smooth vertical scroll* hanya pada halaman pelanggan (bukan `/admin/*`). Dijeda saat popup Midtrans Snap atau dialog modal terbuka (`lenis.stop()` / `data-lenis-prevent`).
* **GSAP + ScrollTrigger:** *Word-by-word reveal* pada judul section di bawah *fold*. Hero `<h1>` tetap langsung terlihat saat *load* untuk melindungi LCP 4G (< 3s).
* **Motion (`window.Motion`):** `inView` card entrance (`y: 16 -> 0`, `0.4s`) dan `hover()` lift (*touch-safe*).
* **Accessibility & Performance:** Hormati `prefers-reduced-motion: reduce`; muat semua script dengan `defer` di akhir `<body>`.

---

## 8. Audit Checklist Kebutuhan Bisnis (BRD/SRS)

* \[ \] **Halaman Katalog Lengkap (`/menu`)** — 30 menu dalam 4 kelompok + pemilih **Pisang Nugget / Pisang Lumpia** & **ukuran M / L** (FR-02, FR-03, AB-05).
* \[ \] **Halaman Keranjang & Checkout (`/keranjang`)** — ubah jumlah & hapus item, hitung total otomatis, input **Nama Pemesan** (wajib), pilihan **Ambil di tempat** / **GoSend** (alamat & patokan wajib bila GoSend), metode bayar **Midtrans QRIS**, dan tombol **Buat Pesanan** (FR-04 s.d. FR-08).
* \[ \] **Validasi Jam Buka 14.00–21.30 WIB (AB-07)** — di luar jam buka, tombol **Buat Pesanan** nonaktif dengan info jam operasional.
* \[ \] **Catatan Ongkir Terpisah (AB-03)** — total di website hanya harga produk; ongkir GoSend dibayar terpisah via WhatsApp.
* \[ \] **Popup Midtrans Snap QRIS + Tombol "Bayar Lagi"** — menjaga pesanan tidak hilang bila popup tertutup (FR-08, FR-09, AB-04).
* \[ \] **Halaman Struk Digital (`/struk/:token`)** — tampil otomatis dengan status `LUNAS`, tautan acak unik, tombol **Unduh Struk** dan **Kirim ke WhatsApp** dengan pesan terisi otomatis (FR-10, FR-11, AB-06, AB-08).
* \[ \] **Panel Admin Lengkap (`/admin/*`)** — Login/Logout, Dashboard, Kelola Pesanan (filter, detail, cetak struk, ongkir, transisi status sah), Kelola Produk & 30 Menu, Pengaturan Toko, Laporan Penjualan hanya pesanan `Selesai` (FR-12 s.d. FR-17).
* \[ \] **Perbaikan Kecil UI:** sembunyikan *skip-link* dengan `sr-only focus:not-sr-only`, rapikan highlight kata *"Pisang"* pada Hero, dan pasang `assets/images/logo.jpeg` serta foto produk asli.