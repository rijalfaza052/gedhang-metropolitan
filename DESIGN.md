# DESIGN.md - Website Pemesanan Gedhang Metropolitan

Dial: **ENERGY 2 / RHYTHM 2 / MOTION 2**

**Design Read:** Mobile-first F&B ordering storefront untuk pembeli camilan di Surabaya (**Gedhang Metropolitan**). Menggunakan pendekatan **Warm Cocoa-to-Cream Rhythm**: Navbar, Hero, dan Footer tampil berani dengan latar cokelat tua (*Dark Cocoa*), lalu mengalir lembut ke area konten berlatar krem hangat (`#FFF9EC`), putih bersih (`#FFFFFF`), dan kuning pastel pisang (`#FFF4C4`) agar segar, menggugah selera, dan tidak membosankan.

---

## 1. Color System (Warm Cocoa-to-Cream Rhythm)

| Peran | Nama / Penggunaan | Kode Hex | Tailwind Class |
| :--- | :--- | :--- | :--- |
| **Dark Cocoa (Hero/Navbar)** | Latar utama Navbar & Hero | `#46210B` / `#5C2E11` | `bg-[#46210B]` |
| **Deep Cocoa (Footer & Text Dark)** | Latar Footer & teks utama di latar terang | `#3B1B0B` | `bg-[#3B1B0B]` / `text-[#3B1B0B]` |
| **Warm Cream (Main Body Light)** | Latar utama Menu Favorit, Cara Pesan, `/menu`, `/keranjang` | `#FFF9EC` | `bg-[#FFF9EC]` |
| **Soft Banana Cream (Alt Section)** | Latar selang-seling kuning lembut | `#FFF4C4` | `bg-[#FFF4C4]` |
| **Card Surface (Light)** | Putih hangat untuk kartu produk/menu | `#FFFFFF` | `bg-white border border-[#E8D7B6]` |
| **Muted Text (on light)** | Cokelat hangat untuk deskripsi di latar terang | `#6B3F1D` | `text-[#6B3F1D]` |
| **Primary Text (on dark)** | Krem lembut untuk teks utama di Hero & Footer | `#FFF1D6` | `text-[#FFF1D6]` |
| **Muted Text (on dark)** | Warm Beige untuk deskripsi di latar cokelat | `#E8C79B` | `text-[#E8C79B]` |
| **Brand Accent (CTA / Highlights)** | Banana Gold dengan teks gelap `#3B1B0B` | `#FFC21A` | `bg-[#FFC21A] text-[#3B1B0B]` |
| **Secondary Brand Accent** | Logo Maroon (ring logo, badge keranjang, angka langkah) | `#881313` | `bg-[#881313]` |

---

## 2. Photography & Typography

- **Tipografi Lokal:** `Public Sans` (`public/assets/css/font.css` + `OFL.txt`) + `tabular-nums` pada seluruh harga `Rp`.
- **Hero 3D Nugget Box:** `assets/images/hero-gedhang-box.jpeg` menampilkan box putih Gedhang Metropolitan berilustrasi pisang dengan isian crispy banana nuggets asli.
- **Menu Variants (30/30 lengkap & simetris 1:1):** Seluruh 30 varian rasa di `assets/images/menu/`.
