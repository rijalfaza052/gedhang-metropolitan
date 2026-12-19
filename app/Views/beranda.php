<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Bagian 1: Hero Section -->
<section class="bg-[#F7ECD4] border-b border-[#E9D9B8]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid gap-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7 space-y-5">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs sm:text-sm font-semibold <?= $statusToko['buka'] ? 'bg-[#FACC15] text-[#3B1D0A]' : 'bg-[#881313] text-white' ?>">
                <span><?= $statusToko['buka'] ? 'Outlet Sedang Buka' : 'Outlet Tutup Sementara' ?></span>
                <span>|</span>
                <span><?= esc($pengaturan['jam_buka']) ?></span>
            </div>

            <h1 class="font-bold text-[#3B1D0A] leading-[1.15]" style="font-size: clamp(1.75rem, 4vw, 3rem);">
                Nikmati Olahan <span class="inline-block px-2 py-0.5 rounded-md bg-[#FACC15] text-[#3B1D0A]">Pisang</span> Favorit, Pesan Praktis dari Rumah
            </h1>

            <p class="text-sm sm:text-base text-[#6B3F1D] leading-relaxed max-w-xl">
                Pilih Pisang Nugget atau Pisang Lumpia dengan 30 varian rasa dari kelompok Choco, Tiramisu, Matcha, dan Cheese. Bayar lewat QRIS, lalu konfirmasi pesanan langsung ke WhatsApp outlet.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="<?= site_url('menu') ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-xl bg-[#FACC15] hover:bg-[#EAB308] text-[#3B1D0A] font-bold text-sm sm:text-base transition-colors focus-visible:outline-2 focus-visible:outline-[#881313]">
                    Jelajahi Menu
                </a>
                <a href="#tentang-kami"
                   class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-xl border-2 border-[#3B1D0A] hover:bg-[#3B1D0A] hover:text-[#FFF9EC] text-[#3B1D0A] font-semibold text-sm sm:text-base transition-colors focus-visible:outline-2 focus-visible:outline-[#881313]">
                    Tentang Kami
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div data-animate="hover" class="max-w-[420px] mx-auto lg:ml-auto rounded-2xl overflow-hidden shadow-lg border border-[#E9D9B8] bg-white">
                <img src="<?= base_url('assets/images/menu/choco-peanut.jpeg') ?>"
                     alt="Kotak Pisang Nugget Choco Peanut Gedhang Metropolitan"
                     width="600"
                     height="600"
                     fetchpriority="high"
                     class="w-full aspect-square object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Bagian 2: Menu Favorit (Horizontal Scroll di Mobile/Tablet) -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h2 data-animate="words" class="font-bold text-[#3B1D0A]" style="font-size: clamp(1.5rem, 3vw, 2rem);">
                Menu Favorit
            </h2>
            <p class="mt-1 text-sm sm:text-base text-[#6B3F1D]">Pilihan Varian Favorit Pelanggan</p>
        </div>

        <div class="flex items-center gap-2 md:hidden">
            <button type="button"
                    data-scroll-target="favorit-strip"
                    data-scroll-dir="prev"
                    aria-label="Geser menu favorit ke kiri"
                    class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-[#E9D9B8] bg-white text-[#3B1D0A] font-bold">
                &larr;
            </button>
            <button type="button"
                    data-scroll-target="favorit-strip"
                    data-scroll-dir="next"
                    aria-label="Geser menu favorit ke kanan"
                    class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-[#E9D9B8] bg-white text-[#3B1D0A] font-bold">
                &rarr;
            </button>
        </div>
    </div>

    <?php if (empty($menuFavorit)): ?>
        <div class="rounded-2xl border border-[#E9D9B8] bg-white p-6 text-sm text-[#6B3F1D]">
            Menu favorit belum tersedia saat ini. Silakan lihat daftar menu lengkap di halaman Menu.
        </div>
    <?php else: ?>
            <div id="favorit-strip"
            class="flex gap-4 overflow-x-auto snap-x snap-mandatory pb-3 md:grid md:grid-cols-4 md:overflow-visible md:pb-0">
            <?php foreach ($menuFavorit as $item): ?>
                <a href="<?= site_url('menu') ?>#kelompok-<?= esc(strtolower($item['kelompok'])) ?>"
                   data-animate="card"
                   class="snap-start shrink-0 w-[74vw] max-w-[270px] md:w-auto md:max-w-none bg-white border border-[#E9D9B8] rounded-2xl overflow-hidden flex flex-col focus-visible:outline-2 focus-visible:outline-[#881313]">
                    <img src="<?= base_url($item['foto_path']) ?>"
                         alt="<?= esc($item['nama']) ?>"
                         width="400"
                         height="400"
                         loading="lazy"
                         class="w-full aspect-square object-cover bg-[#F7ECD4]">
                    <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#881313]"><?= esc($item['kelompok']) ?></p>
                            <h3 class="mt-0.5 text-base font-semibold text-[#3B1D0A]"><?= esc($item['nama']) ?></h3>
                        </div>
                        <p class="text-sm font-medium text-[#6B3F1D] tabular-nums">
                            Mulai Rp<?= number_format($item['harga_m'], 0, ',', '.') ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="mt-8 pt-6 border-t border-[#E9D9B8] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-[#881313]">Menu</p>
            <p class="text-sm text-[#6B3F1D]">Lihat 30 varian rasa lengkap beserta pilihan ukuran M dan L.</p>
        </div>
        <a href="<?= site_url('menu') ?>"
           class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-xl bg-[#FACC15] hover:bg-[#EAB308] text-[#3B1D0A] font-bold text-sm transition-colors focus-visible:outline-2 focus-visible:outline-[#881313]">
            Jelajahi Menu
        </a>
    </div>
</section>

<!-- Bagian 3: Cara Pesan (3 Langkah Mudah) -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-14">
    <h2 data-animate="words" class="font-bold text-[#3B1D0A] mb-6" style="font-size: clamp(1.5rem, 3vw, 2rem);">
        Cara Pesan di Gedhang Metropolitan
    </h2>
    <div class="grid gap-6 md:grid-cols-3">
        <div data-animate="card" class="bg-white border border-[#E9D9B8] rounded-2xl p-6">
            <p class="text-xl font-bold text-[#881313] tabular-nums">01</p>
            <h3 class="mt-2 text-lg sm:text-xl font-bold text-[#3B1D0A]">Pilih Varian Menu</h3>
            <p class="mt-2 text-sm text-[#6B3F1D] leading-relaxed">
                Pilih Pisang Nugget atau Pisang Lumpia, ukuran box M atau L, dan 1 rasa dari kelompok Choco, Tiramisu, Matcha, atau Cheese.
            </p>
        </div>
        <div data-animate="card" class="bg-white border border-[#E9D9B8] rounded-2xl p-6">
            <p class="text-xl font-bold text-[#881313] tabular-nums">02</p>
            <h3 class="mt-2 text-lg sm:text-xl font-bold text-[#3B1D0A]">Isi Data Pemesanan</h3>
            <p class="mt-2 text-sm text-[#6B3F1D] leading-relaxed">
                Buka keranjang, isi nama pemesan, lalu pilih ambil di tempat atau diantar GoSend beserta alamat dan patokan.
            </p>
        </div>
        <div data-animate="card" class="bg-white border border-[#E9D9B8] rounded-2xl p-6">
            <p class="text-xl font-bold text-[#881313] tabular-nums">03</p>
            <h3 class="mt-2 text-lg sm:text-xl font-bold text-[#3B1D0A]">Bayar QRIS &amp; Konfirmasi WA</h3>
            <p class="mt-2 text-sm text-[#6B3F1D] leading-relaxed">
                Selesaikan pembayaran QRIS Midtrans sampai tampil struk LUNAS, lalu tekan Kirim ke WhatsApp outlet.
            </p>
        </div>
    </div>
</section>

<!-- Bagian 4: Tentang Kami & Info Outlet -->
<section id="tentang-kami" class="bg-[#F7ECD4] border-y border-[#E9D9B8]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16 grid gap-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-6 space-y-4">
            <h2 data-animate="words" class="font-bold text-[#3B1D0A]" style="font-size: clamp(1.5rem, 3vw, 2rem);">
                Tentang Gedhang Metropolitan
            </h2>
            <p class="text-sm sm:text-base text-[#6B3F1D] leading-relaxed">
                Kami menyajikan olahan pisang krispi hangat dengan pilihan topping melimpah setiap sore hingga malam di Surabaya. Semua pesanan dibuat segar setelah pembayaran terkonfirmasi.
            </p>
            <dl class="space-y-2 text-sm pt-2">
                <div>
                    <dt class="font-semibold text-[#3B1D0A] inline">Alamat Outlet:</dt>
                    <dd class="inline text-[#6B3F1D]"><?= esc($pengaturan['alamat']) ?></dd>
                </div>
                <div>
                    <dt class="font-semibold text-[#3B1D0A] inline">Jam Operasional:</dt>
                    <dd class="inline text-[#6B3F1D]"><?= esc($pengaturan['jam_buka']) ?></dd>
                </div>
                <div>
                    <dt class="font-semibold text-[#3B1D0A] inline">Pesan Antar Lainnya:</dt>
                    <dd class="inline text-[#6B3F1D]"><?= esc($pengaturan['info_aplikasi']) ?></dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-6 grid gap-4 sm:grid-cols-2">
            <?php if (empty($daftarProduk)): ?>
                <p class="text-sm text-[#6B3F1D]">Produk sedang diperbarui oleh outlet.</p>
            <?php else: ?>
                <?php foreach ($daftarProduk as $produk): ?>
                    <a href="<?= site_url('menu/' . strtolower(str_replace(' ', '-', $produk['nama']))) ?>"
                       data-animate="card"
                       class="bg-white border border-[#E9D9B8] rounded-2xl overflow-hidden flex flex-col">
                        <img src="<?= base_url($produk['foto_url']) ?>"
                             alt="<?= esc($produk['nama']) ?>"
                             width="400"
                             height="300"
                             loading="lazy"
                             class="w-full aspect-[4/3] object-cover bg-[#FFF9EC]">
                        <div class="p-4">
                            <h3 class="font-semibold text-base text-[#3B1D0A]"><?= esc($produk['nama']) ?></h3>
                            <p class="mt-1 text-xs text-[#6B3F1D]">Tersedia ukuran M dan L (30 varian rasa)</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>