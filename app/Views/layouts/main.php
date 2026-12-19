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
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="bg-[#FFF9EC] text-[#3B1D0A] antialiased overflow-x-clip min-h-screen flex flex-col">
    <a href="#konten-utama"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-[#FACC15] focus:text-[#3B1D0A] focus:font-semibold focus:outline-2 focus:outline-[#881313]">
        Langsung ke konten utama
    </a>

    <header class="sticky top-0 z-50 bg-[#FFF9EC]/95 backdrop-blur border-b border-[#E9D9B8]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="<?= site_url('/') ?>" class="flex items-center gap-2.5 min-h-[44px] focus-visible:outline-2 focus-visible:outline-[#881313] rounded-lg">
                <span class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-[#881313] shrink-0 bg-[#FACC15]">
                    <img src="<?= base_url('assets/images/logo.jpeg') ?>"
                         alt="Logo Gedhang Metropolitan"
                         width="40"
                         height="40"
                         class="w-full h-full object-cover scale-[1.06]">
                </span>
                <span class="font-bold text-base sm:text-xl leading-tight tracking-tight text-[#3B1D0A]">
                    <?= esc($toko['nama_toko']) ?>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-semibold">
                <a href="<?= site_url('/') ?>" class="py-2 hover:text-[#881313] focus-visible:outline-2 focus-visible:outline-[#881313] rounded">Beranda</a>
                <a href="<?= site_url('menu') ?>" class="py-2 hover:text-[#881313] focus-visible:outline-2 focus-visible:outline-[#881313] rounded">Menu</a>
                <a href="<?= site_url('/') ?>#tentang-kami" class="py-2 hover:text-[#881313] focus-visible:outline-2 focus-visible:outline-[#881313] rounded">Tentang Kami</a>
                <a href="<?= site_url('/') ?>#kontak" class="py-2 hover:text-[#881313] focus-visible:outline-2 focus-visible:outline-[#881313] rounded">Kontak</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="<?= site_url('keranjang') ?>"
                   class="inline-flex items-center gap-2 min-h-[44px] px-3.5 py-2 rounded-xl bg-[#FACC15] hover:bg-[#EAB308] text-[#3B1D0A] font-semibold text-sm transition-colors focus-visible:outline-2 focus-visible:outline-[#881313]">
                    <span>Keranjang</span>
                    <span id="navbar-cart-count" class="inline-flex items-center justify-center min-w-[24px] h-6 px-1.5 rounded-full bg-[#881313] text-white text-xs font-bold tabular-nums">
                        <?= $jumlahKeranjang ?>
                    </span>
                </a>

                <button type="button"
                        id="mobile-nav-toggle"
                        aria-expanded="false"
                        aria-controls="mobile-nav-drawer"
                        class="md:hidden inline-flex items-center justify-center min-h-[44px] px-3 rounded-xl border border-[#E9D9B8] bg-white text-[#3B1D0A] font-semibold text-sm focus-visible:outline-2 focus-visible:outline-[#881313]">
                    Navigasi
                </button>
            </div>
        </div>

        <nav id="mobile-nav-drawer" aria-label="Navigasi mobile" class="hidden md:hidden border-t border-[#E9D9B8] bg-[#FFF9EC] px-4 py-3">
            <ul class="flex flex-col gap-1 text-sm font-semibold">
                <li><a href="<?= site_url('/') ?>" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#F7ECD4]">Beranda</a></li>
                <li><a href="<?= site_url('menu') ?>" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#F7ECD4]">Menu</a></li>
                <li><a href="<?= site_url('/') ?>#tentang-kami" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#F7ECD4]">Tentang Kami</a></li>
                <li><a href="<?= site_url('/') ?>#kontak" class="flex items-center min-h-[44px] px-3 rounded-lg hover:bg-[#F7ECD4]">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main id="konten-utama" class="flex-1">
        <?php if (session()->getFlashdata('sukses')): ?>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div role="status" class="rounded-xl border border-[#EAB308] bg-[#FEF9C3] text-[#3B1D0A] px-4 py-3 text-sm font-semibold flex items-center justify-between gap-3">
                    <span><?= esc((string) session()->getFlashdata('sukses')) ?></span>
                    <a href="<?= site_url('keranjang') ?>" class="shrink-0 underline font-bold text-[#881313]">Lihat Keranjang</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div role="alert" class="rounded-xl border border-[#881313] bg-[#881313] text-white px-4 py-3 text-sm font-semibold">
                    <?= esc((string) session()->getFlashdata('error')) ?>
                </div>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <footer id="kontak" class="bg-[#1F0F05] text-[#FFF9EC] mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 grid gap-8 md:grid-cols-3">
            <div>
                <p class="font-bold text-lg text-[#FACC15]"><?= esc($toko['nama_toko']) ?></p>
                <p class="mt-2 text-sm text-[#F7ECD4]/90 leading-relaxed"><?= esc($toko['alamat']) ?></p>
                <p class="mt-1 text-sm text-[#F7ECD4]/90">Jam Buka: <?= esc($toko['jam_buka']) ?></p>
            </div>
            <div>
                <p class="font-semibold text-base text-[#FACC15]">Pesan Antar &amp; Bantuan</p>
                <p class="mt-2 text-sm text-[#F7ECD4]/90">WhatsApp Outlet: +62-888-488-94-23</p>
                <a href="https://wa.me/<?= esc($toko['no_wa']) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center min-h-[44px] mt-2 px-4 py-2 rounded-lg bg-[#FACC15] hover:bg-[#EAB308] text-[#3B1D0A] text-sm font-semibold">
                    Chat WhatsApp Outlet
                </a>
            </div>
            <div>
                <p class="font-semibold text-base text-[#FACC15]">Platform Lainnya</p>
                <p class="mt-2 text-sm text-[#F7ECD4]/90 leading-relaxed"><?= esc($toko['info_aplikasi']) ?></p>
            </div>
        </div>
    </footer>

    <script defer src="<?= base_url('assets/libs/gsap/gsap.min.js') ?>"></script>
    <script defer src="<?= base_url('assets/libs/gsap/ScrollTrigger.min.js') ?>"></script>
    <script defer src="<?= base_url('assets/libs/lenis/lenis.min.js') ?>"></script>
    <script defer src="<?= base_url('assets/libs/motion/motion.js') ?>"></script>
    <script defer src="<?= base_url('assets/js/gedhang-motion.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>