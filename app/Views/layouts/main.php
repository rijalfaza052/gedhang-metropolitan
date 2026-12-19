<?php
$toko = $pengaturan ?? [
    'nama_toko'     => 'Gedhang Metropolitan',
    'alamat'        => 'Jln Ketintang Baru 3 No. 36',
    'jam_buka'      => '14.00-21.30 WIB',
    'no_wa'         => '628884889423',
    'info_aplikasi' => 'Tersedia juga di GoFood, GrabFood, dan ShopeeFood',
];
$jumlahKeranjang = (int) ($jumlahKeranjang ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Gedhang Metropolitan - Pisang Nugget & Pisang Lumpia') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/libs/lenis/lenis.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/font.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="bg-[#FFF9EC] text-[#3B1B0B] antialiased overflow-x-clip min-h-screen flex flex-col">
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-[#FFC21A] focus:text-[#3B1B0B] focus:font-semibold focus:outline-2 focus:outline-[#881313]">
        Langsung ke konten utama
    </a>

    <header class="sticky top-0 z-50 bg-[#46210B]/95 backdrop-blur border-b border-[#E8C79B]/20 text-[#FFF1D6]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="<?= site_url('/') ?>" class="flex items-center gap-2.5 min-h-[44px] focus-visible:outline-2 focus-visible:outline-[#FFC21A] rounded-lg">
                <span class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-[#FFC21A] shrink-0 bg-[#FFC21A]">
                    <img src="<?= base_url('assets/images/logo.jpeg') ?>"
                         alt="Logo Gedhang Metropolitan"
                         width="40"
                         height="40"
                         class="w-full h-full object-cover scale-[1.06]">
                </span>
                <span class="font-bold text-base sm:text-xl leading-tight tracking-tight text-[#FFF1D6]">
                    <?= esc($toko['nama_toko']) ?>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-semibold text-[#E8C79B]">
                <a href="<?= site_url('/') ?>" class="py-2 hover:text-[#FFC21A] focus-visible:outline-2 focus-visible:outline-[#FFC21A] rounded">Beranda</a>
                <a href="<?= site_url('menu') ?>" class="py-2 hover:text-[#FFC21A] focus-visible:outline-2 focus-visible:outline-[#FFC21A] rounded">Menu</a>
                <a href="<?= site_url('/') ?>#tentang-kami" class="py-2 hover:text-[#FFC21A] focus-visible:outline-2 focus-visible:outline-[#FFC21A] rounded">Tentang Kami</a>
                <a href="<?= site_url('/') ?>#kontak" class="py-2 hover:text-[#FFC21A] focus-visible:outline-2 focus-visible:outline-[#FFC21A] rounded">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="<?= site_url('keranjang') ?>"
                   class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors focus-visible:outline-2 focus-visible:outline-[#FFF1D6]">
                    <span>Keranjang</span>
                    <span id="navbar-cart-count" class="inline-flex items-center justify-center min-w-[24px] h-6 px-1.5 rounded-full bg-[#881313] text-white text-xs font-bold tabular-nums">
                        <?= $jumlahKeranjang ?>
                    </span>
                </a>

                <button type="button"
                        id="mobile-nav-toggle"
                        aria-expanded="false"
                        aria-controls="mobile-nav-drawer"
                        class="md:hidden inline-flex items-center justify-center min-h-[44px] px-3 rounded-xl border border-[#E8C79B]/25 bg-[#5C2E11] text-[#FFF1D6] font-semibold text-sm focus-visible:outline-2 focus-visible:outline-[#FFC21A]">
                    Navigasi
                </button>
            </div>
        </div>

        <nav id="mobile-nav-drawer" aria-label="Navigasi mobile" class="hidden md:hidden border-t border-[#E8C79B]/20 bg-[#3B1B0B] text-[#FFF1D6] px-4 py-3">
            <ul class="flex flex-col gap-1 text-sm font-semibold">
                <li><a href="<?= site_url('/') ?>" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#5C2E11]">Beranda</a></li>
                <li><a href="<?= site_url('menu') ?>" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#5C2E11]">Menu</a></li>
                <li><a href="<?= site_url('/') ?>#tentang-kami" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#5C2E11]">Tentang Kami</a></li>
                <li><a href="<?= site_url('/') ?>#kontak" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#5C2E11]">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main id="konten-utama" class="flex-1">
        <?php if (session()->getFlashdata('sukses')): ?>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div role="status" class="rounded-xl border border-[#EAB308] bg-[#FFF4C4] text-[#3B1B0B] px-4 py-3 text-sm font-semibold flex items-center justify-between gap-3">
                    <span><?= esc((string) session()->getFlashdata('sukses')) ?></span>
                    <a href="<?= site_url('keranjang') ?>" class="shrink-0 underline font-bold text-[#881313]">Lihat Keranjang</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div role="alert" class="rounded-xl border border-[#E8C79B]/30 bg-[#881313] text-white px-4 py-3 text-sm font-semibold">
                    <?= esc((string) session()->getFlashdata('error')) ?>
                </div>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <footer id="kontak" class="bg-[#3B1B0B] text-[#FFF1D6] border-t border-[#E8C79B]/20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid gap-8 md:grid-cols-3">
            <div>
                <p class="font-bold text-lg text-[#FFC21A]"><?= esc($toko['nama_toko']) ?></p>
                <p class="mt-2 text-sm text-[#E8C79B] leading-relaxed"><?= esc($toko['alamat']) ?></p>
                <p class="mt-1 text-sm text-[#E8C79B]">Jam Buka: <?= esc($toko['jam_buka']) ?></p>
            </div>
            <div>
                <p class="font-semibold text-base text-[#FFC21A]">Pesan Antar &amp; Bantuan</p>
                <p class="mt-2 text-sm text-[#E8C79B]">WhatsApp Outlet: +62-888-488-94-23</p>
                <a href="https://wa.me/<?= esc($toko['no_wa']) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center min-h-[44px] mt-2 px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-sm font-bold">
                    Chat WhatsApp Outlet
                </a>
            </div>
            <div>
                <p class="font-semibold text-base text-[#FFC21A]">Platform Lainnya</p>
                <p class="mt-2 text-sm text-[#E8C79B] leading-relaxed"><?= esc($toko['info_aplikasi']) ?></p>
            </div>
        </div>
        <div class="border-t border-[#E8C79B]/15 py-4 px-4 sm:px-6 text-center text-xs text-[#E8C79B]/80">
            &copy; <?= date('Y') ?> <?= esc($toko['nama_toko']) ?>. Semua pesanan dibayar via QRIS dan diproses di outlet.
        </div>
    </footer>

    <script defer src="<?= base_url('assets/libs/lenis/lenis.min.js') ?>"></script>
    <script defer src="<?= base_url('assets/libs/gsap/gsap.min.js') ?>"></script>
    <script defer src="<?= base_url('assets/libs/gsap/ScrollTrigger.min.js') ?>"></script>
    <script defer src="<?= base_url('assets/libs/motion/motion.js') ?>"></script>
    <script defer src="<?= base_url('assets/js/gedhang-motion.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
