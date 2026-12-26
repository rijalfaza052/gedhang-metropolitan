<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Bagian 1: Hero Dark Cocoa dengan 3D Nugget Box Asli -->
<section data-hero-section class="relative overflow-hidden bg-gradient-to-b from-[#46210B] to-[#5C2E11] text-[#FFF1D6] flex items-center min-h-[500px] sm:min-h-[540px] md:min-h-[580px] lg:min-h-[620px]">
    <!-- Background 3D Box Photo: Full-Bleed di Mobile, Porsi 72% Sisi Kanan di Desktop dengan Mask Transparan Tanpa Garis Sambungan -->
    <div class="hidden md:block absolute inset-y-0 right-0 w-[72%] pointer-events-none"
         aria-hidden="true"
         style="-webkit-mask-image: linear-gradient(to right, transparent 0%, black 40%, black 100%); mask-image: linear-gradient(to right, transparent 0%, black 40%, black 100%);">
        <img src="<?= base_url('assets/images/hero-gedhang-box.webp') ?>"
             alt=""
             width="1200"
             height="900"
             fetchpriority="high"
             decoding="async"
             data-hero-parallax-img
             class="w-full h-full object-cover object-center scale-[1.06] transition-transform duration-300 ease-out will-change-transform">
    </div>
    <div class="md:hidden absolute inset-0 pointer-events-none" aria-hidden="true">
        <img src="<?= base_url('assets/images/hero-gedhang-box.webp') ?>"
             alt=""
             width="1200"
             height="900"
             fetchpriority="high"
             decoding="async"
             class="w-full h-full object-cover object-[72%_center]">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1E0E06]/95 via-[#1E0E06]/80 to-[#1E0E06]/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#1E0E06]/85 via-transparent to-[#1E0E06]/45"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 pt-24 pb-12 sm:pt-28 sm:pb-14 md:pt-28 md:pb-16 lg:pt-32 lg:pb-20 w-full">
        <div class="grid gap-8 md:grid-cols-12 md:items-center">
            <!-- Kiri: Tipografi, Status, & CTA -->
            <div class="md:col-span-6 space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs sm:text-sm font-medium bg-black/35 backdrop-blur-sm border border-white/15 whitespace-nowrap <?= $statusToko['buka'] ? 'text-emerald-200' : 'text-amber-100' ?>">
                    <span class="w-2 h-2 rounded-full shrink-0 <?= $statusToko['buka'] ? 'bg-emerald-400' : 'bg-rose-400' ?>"></span>
                    <span>
                        <?php if ($statusToko['buka']): ?>
                            Buka Sekarang &middot; s/d <?= esc(str_replace(':', '.', \App\Services\JamBukaService::JAM_TUTUP)) ?> WIB
                        <?php else: ?>
                            Tutup &middot; Buka <?= esc(str_replace('-', '–', (string) ($pengaturan['jam_buka'] ?? '14.00–21.30 WIB'))) ?>
                        <?php endif; ?>
                    </span>
                </div>

                <h1 class="ts-title text-[#FFF1D6] leading-[0.98]" style="font-size: clamp(2.35rem, 5vw, 3.85rem);">
                    <?= nl2br(esc($pengaturan['hero_judul'] ?? 'Gedhang Metropolitan')) ?>
                </h1>

                <p class="text-xl sm:text-2xl italic font-semibold text-[#FFF1D6] tracking-tight">
                    <?= esc($pengaturan['hero_tagline'] ?? 'Renyah di Luar, 30 Rasa Glaze!') ?>
                </p>

                <p class="text-sm sm:text-base text-[#E8C79B] leading-relaxed max-w-md">
                    <?= esc($pengaturan['hero_deskripsi'] ?? 'Nikmati olahan pisang hangat dengan topping melimpah pilihan Box M atau L, bayar lewat QRIS, lalu konfirmasi langsung ke WhatsApp outlet.') ?>
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="<?= site_url('menu') ?>"
                       class="inline-flex items-center gap-2 justify-center min-h-[48px] px-7 py-3 rounded-full bg-[#FFC21A] hover:bg-[#FFC21A]/90 text-[#3B1B0B] font-bold text-sm sm:text-base shadow-[0_8px_24px_rgba(255,194,26,0.3)] transition-colors focus-visible:outline-2 focus-visible:outline-[#FFF1D6]">
                        <span>Order Sekarang</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#tentang-kami"
                       class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-full border border-[#E8C79B]/50 hover:bg-[#FFF1D6]/10 text-[#FFF1D6] font-semibold text-sm sm:text-base transition-colors focus-visible:outline-2 focus-visible:outline-[#FFC21A]">
                        Tentang Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian 2: Menu Favorit (Warm Cream #FFF9EC) -->
<section class="bg-[#FFF9EC] text-[#3B1B0B]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="flex items-end justify-between gap-4 mb-7">
            <div>
                <h2 data-animate="words" class="ts-title text-[#3B1B0B]" style="font-size: clamp(1.6rem, 3.2vw, 2.25rem);">
                    Menu Favorit
                </h2>
                <p class="mt-2 text-sm sm:text-base text-[#3B1B0B]/70">Pilihan varian favorit pelanggan.</p>
            </div>

            <div class="flex items-center gap-2 md:hidden">
                <button type="button"
                        data-scroll-target="favorit-strip"
                        data-scroll-dir="prev"
                        aria-label="Geser menu favorit ke kiri"
                        class="inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-[#3B1B0B]/10 bg-white text-[#3B1B0B] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B] font-bold hover:border-[#FFC21A] transition-colors">
                    &larr;
                </button>
                <button type="button"
                        data-scroll-target="favorit-strip"
                        data-scroll-dir="next"
                        aria-label="Geser menu favorit ke kanan"
                        class="inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-[#3B1B0B]/10 bg-white text-[#3B1B0B] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B] font-bold hover:border-[#FFC21A] transition-colors">
                    &rarr;
                </button>
            </div>
        </div>

        <?php if (empty($menuFavorit)): ?>
            <div class="rounded-2xl border-2 border-[#3B1B0B]/10 bg-white p-6 text-sm text-[#3B1B0B]/70">
                Menu favorit belum tersedia saat ini. Silakan lihat daftar menu lengkap di halaman Menu.
            </div>
        <?php else: ?>
            <div id="favorit-strip"
                 class="flex gap-4 overflow-x-auto snap-x snap-mandatory pb-3 md:grid md:grid-cols-4 md:overflow-visible md:pb-0">
                <?php foreach ($menuFavorit as $item): ?>
                    <a href="<?= site_url('menu') ?>#kelompok-<?= esc(strtolower($item['kelompok'])) ?>"
                       data-animate="card"
                       class="snap-start shrink-0 w-[74vw] max-w-[270px] md:w-auto md:max-w-none bg-white border-2 border-[#3B1B0B]/10 hover:border-[#FFC21A] rounded-2xl overflow-hidden shadow-sm transition-colors flex flex-col focus-visible:outline-2 focus-visible:outline-[#881313]">
                        <img src="<?= base_url($item['foto_path']) ?>"
                             alt="<?= esc($item['nama']) ?>"
                             width="400"
                             height="400"
                             loading="lazy"
                             decoding="async"
                             class="w-full aspect-square object-cover bg-[#46210B]">
                        <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#FFC21A]/20 text-[#3B1B0B] text-xs font-semibold">
                                    <?= esc($item['kelompok']) ?>
                                </span>
                                <h3 class="mt-1.5 text-base font-bold text-[#3B1B0B]"><?= esc($item['nama']) ?></h3>
                            </div>
                            <p class="text-sm font-semibold text-[#881313] tabular-nums">
                                Mulai Rp<?= number_format($item['harga_m'], 0, ',', '.') ?>
                            </p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-8 pt-6 border-t-2 border-[#3B1B0B]/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-bold text-[#881313]">Menu</p>
                <p class="text-sm text-[#3B1B0B]/70">Lihat 30 varian rasa lengkap dari kelompok Choco, Tiramisu, Matcha, dan Cheese.</p>
            </div>
            <a href="<?= site_url('menu') ?>"
               class="inline-flex items-center gap-2 justify-center min-h-[44px] px-6 py-2.5 rounded-full bg-[#FFC21A] hover:bg-[#FFC21A]/90 text-[#3B1B0B] font-bold text-sm transition-colors shrink-0 focus-visible:outline-2 focus-visible:outline-[#881313]">
                <span>Jelajahi Menu</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

<!-- Bagian 3: Pilihan Olahan Pisang (Warm Cream #FFF9EC) -->
<section class="bg-[#FFF9EC] text-[#3B1B0B] border-y-2 border-[#3B1B0B]/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="mb-7">
            <h2 data-animate="words" class="ts-title text-[#3B1B0B]" style="font-size: clamp(1.6rem, 3.2vw, 2.25rem);">
                Pilihan Olahan Pisang
            </h2>
            <p class="mt-2 text-sm sm:text-base text-[#3B1B0B]/70">Semua 30 varian rasa tersedia untuk Pisang Nugget maupun Pisang Lumpia.</p>
        </div>

        <?php if (empty($daftarProduk)): ?>
            <p class="text-sm text-[#3B1B0B]/70">Produk sedang diperbarui oleh outlet.</p>
        <?php else: ?>
            <div class="grid gap-6 md:grid-cols-2 max-w-4xl">
                <?php foreach ($daftarProduk as $produk): ?>
                    <?php $slugProduk = strtolower(str_replace(' ', '-', $produk['nama'])); ?>
                    <a href="<?= site_url('menu/' . $slugProduk) ?>"
                       data-animate="card"
                       class="group bg-white border-2 border-[#3B1B0B]/10 hover:border-[#881313] rounded-2xl overflow-hidden shadow-sm transition-colors flex flex-col focus-visible:outline-2 focus-visible:outline-[#881313]">
                        <img src="<?= base_url($produk['foto_url']) ?>"
                             alt="<?= esc($produk['nama']) ?>"
                             width="600"
                             height="450"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-52 sm:h-60 object-cover bg-[#FFF9EC]">
                        <div class="p-5 sm:p-6 flex items-center justify-between gap-4">
                            <div>
                                <h3 class="ts-title text-xl text-[#3B1B0B]"><?= esc($produk['nama']) ?></h3>
                                <p class="mt-1 text-sm text-[#3B1B0B]/70">30 varian rasa &middot; Box M &amp; L</p>
                            </div>
                            <span class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-full bg-[#FFC21A] group-hover:bg-[#FFC21A]/90 text-[#3B1B0B] font-bold text-sm transition-colors shrink-0">
                                Pilih
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Bagian 4: Cara Pesan - 4 Langkah Mudah (Warm Cream #FFF9EC) -->
<section class="bg-[#FFF9EC] text-[#3B1B0B]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <h2 data-animate="words" class="ts-title text-[#3B1B0B] mb-6" style="font-size: clamp(1.6rem, 3.2vw, 2.25rem);">
            Cara Pesan di Gedhang Metropolitan
        </h2>
        <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <div data-animate="card" class="bg-white border-2 border-[#3B1B0B]/10 rounded-2xl p-6 shadow-sm">
                <p class="text-xl font-bold text-[#881313] tabular-nums">01</p>
                <h3 class="mt-3 text-lg font-bold text-[#3B1B0B]">Pilih Menu &amp; Ukuran</h3>
                <p class="mt-2.5 text-sm text-[#3B1B0B]/70 leading-relaxed">
                    Pilih varian favoritmu, tentukan ukuran <strong>Box M</strong> atau <strong>Box L</strong>, tambahkan catatan jika perlu, lalu klik <strong>Tambah</strong>. Jumlah bisa langsung diatur atau dibatalkan lewat tombol <strong>- / +</strong> tanpa harus membuka keranjang.
                </p>
            </div>
            <div data-animate="card" class="bg-white border-2 border-[#3B1B0B]/10 rounded-2xl p-6 shadow-sm">
                <p class="text-xl font-bold text-[#881313] tabular-nums">02</p>
                <h3 class="mt-3 text-lg font-bold text-[#3B1B0B]">Checkout di Keranjang</h3>
                <p class="mt-2.5 text-sm text-[#3B1B0B]/70 leading-relaxed">
                    Buka ikon keranjang di pojok kanan atas, cek kembali pesananmu, isi nama pemesan, lalu pilih metode <strong>Ambil di Tempat</strong> atau <strong>Delivery</strong> beserta alamat tujuan.
                </p>
            </div>
            <div data-animate="card" class="bg-white border-2 border-[#3B1B0B]/10 rounded-2xl p-6 shadow-sm">
                <p class="text-xl font-bold text-[#881313] tabular-nums">03</p>
                <h3 class="mt-3 text-lg font-bold text-[#3B1B0B]">Bayar QRIS &amp; Konfirmasi WA</h3>
                <p class="mt-2.5 text-sm text-[#3B1B0B]/70 leading-relaxed">
                    Selesaikan pembayaran melalui popup <strong>QRIS</strong> hingga tampil struk <strong>LUNAS</strong>, lalu tekan tombol <strong>Kirim ke WhatsApp Outlet</strong> untuk konfirmasi agar pesanan segera diproses.
                </p>
            </div>
            <div data-animate="card" class="bg-white border-2 border-[#3B1B0B]/10 rounded-2xl p-6 shadow-sm">
                <p class="text-xl font-bold text-[#881313] tabular-nums">04</p>
                <h3 class="mt-3 text-lg font-bold text-[#3B1B0B]">Pantau Status Pesanan</h3>
                <p class="mt-2.5 text-sm text-[#3B1B0B]/70 leading-relaxed">
                    Buka menu <strong>Monitoring</strong> di navbar untuk memantau progres pesananmu secara otomatis (<em>Menunggu Pembayaran</em>, <em>Diproses / Dikerjakan</em>, <em>Siap Diambil</em> atau <em>Sedang Diantar</em>, hingga <em>Selesai</em>) tanpa perlu login atau mengetik kode struk.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Bagian 5: Tentang Kami & CTA Penutup (SAMA DENGAN CARA PESAN - Warm Cream #FFF9EC) -->
<section id="tentang-kami" class="bg-[#FFF9EC] text-[#3B1B0B] border-t-2 border-[#3B1B0B]/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 grid gap-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7 space-y-4">
            <h2 data-animate="words" class="ts-title text-[#3B1B0B]" style="font-size: clamp(1.6rem, 3.2vw, 2.25rem);">
                Tentang Gedhang Metropolitan
            </h2>
            <p class="text-sm sm:text-base text-[#3B1B0B]/70 leading-relaxed">
                Setiap pesanan digoreng segar dan diberi topping glaze melimpah setelah pembayaran terkonfirmasi di outlet Surabaya.
            </p>
            <dl class="space-y-2 text-sm pt-2">
                <div>
                    <dt class="font-bold text-[#3B1B0B] inline">Alamat Outlet: </dt>
                    <dd class="inline text-[#3B1B0B]/70"><?= esc($pengaturan['alamat']) ?></dd>
                </div>
                <div>
                    <dt class="font-bold text-[#3B1B0B] inline">Jam Operasional: </dt>
                    <dd class="inline text-[#3B1B0B]/70"><?= esc($pengaturan['jam_buka']) ?></dd>
                </div>
                <div>
                    <dt class="font-bold text-[#3B1B0B] inline">Pesan Antar Lainnya: </dt>
                    <dd class="inline text-[#3B1B0B]/70"><?= esc($pengaturan['info_aplikasi']) ?></dd>
                </div>
            </dl>
        </div>

        <div data-animate="card" class="lg:col-span-5 bg-white border-2 border-[#3B1B0B]/10 rounded-2xl p-6 sm:p-8 shadow-sm space-y-4">
            <h3 class="ts-title text-xl text-[#3B1B0B]">Siap Pesan Camilan Hangat?</h3>
            <p class="text-sm text-[#3B1B0B]/70">
                Langsung pilih rasa favoritmu dari 30 varian yang tersedia di katalog.
            </p>
            <a href="<?= site_url('menu') ?>"
               class="inline-flex items-center gap-2 justify-center w-full sm:w-auto min-h-[48px] px-7 py-3 rounded-full bg-[#FFC21A] hover:bg-[#FFC21A]/90 text-[#3B1B0B] font-bold text-sm sm:text-base transition-colors">
                <span>Jelajahi Menu</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
