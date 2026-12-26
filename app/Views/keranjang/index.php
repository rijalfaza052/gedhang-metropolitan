<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
        <div>
            <h1 class="ts-title text-[#3B1B0B]" style="font-size: clamp(1.5rem, 3.5vw, 2.25rem);">
                Keranjang &amp; Checkout
            </h1>
            <p class="mt-1 text-sm text-[#6B3F1D]">
                Periksa kembali pilihan rasa dan ukuran box sebelum melanjutkan ke pembayaran QRIS.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start">
            <a href="<?= site_url('monitoring-pesanan') ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-full border border-[#E8D7B6] dark:border-white/15 bg-white dark:bg-[#2B150A] hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B] text-sm font-semibold text-[#3B1B0B] dark:text-white transition-colors">
                Monitoring Pesanan
            </a>
            <a href="<?= site_url('menu') ?>"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-full border border-[#E8D7B6] dark:border-white/15 bg-white dark:bg-[#2B150A] hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B] text-sm font-semibold text-[#3B1B0B] dark:text-white transition-colors">
                + Tambah Menu Lain
            </a>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <div class="rounded-2xl border border-[#E8D7B6] bg-white p-8 sm:p-10 text-center space-y-4">
            <p class="text-lg font-bold text-[#3B1B0B]">Keranjang belanja masih kosong</p>
            <p class="text-sm text-[#6B3F1D] max-w-md mx-auto">
                Pilih Pisang Nugget atau Pisang Lumpia dengan 30 varian rasa favoritmu di halaman Menu.
            </p>
            <div>
                <a href="<?= site_url('menu') ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors">
                    Jelajahi Menu
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
            <!-- Kolom Kiri: Daftar Item Keranjang -->
            <div class="lg:col-span-7 space-y-4">
                <?php foreach ($items as $item): ?>
                    <article class="bg-white border border-[#E8D7B6] rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center gap-4">
                        <img src="<?= base_url($item['foto_path']) ?>"
                             alt="<?= esc($item['menu']) ?>"
                             width="96"
                             height="96"
                             loading="lazy"
                             decoding="async"
                             class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl object-cover bg-[#5C2E11] shrink-0">

                        <div class="flex-1 min-w-0 space-y-1">
                            <p class="text-xs font-semibold uppercase tracking-wide text-[#881313]">
                                <?= esc($item['produk']) ?> &middot; Box <?= esc($item['ukuran']) ?>
                            </p>
                            <h2 class="text-base font-bold text-[#3B1B0B] truncate">
                                <?= esc($item['menu']) ?>
                            </h2>
                            <p class="text-sm text-[#6B3F1D] tabular-nums">
                                Rp<?= number_format((int) $item['harga'], 0, ',', '.') ?> / box
                            </p>
                            <?php if (! empty($item['catatan'])): ?>
                                <p class="text-xs text-[#881313] font-medium">
                                    Catatan: <?= esc($item['catatan']) ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center justify-between sm:flex-col sm:items-end gap-3">
                            <p class="text-base font-bold text-[#3B1B0B] tabular-nums">
                                Rp<?= number_format((int) $item['subtotal'], 0, ',', '.') ?>
                            </p>

                            <div class="flex items-center gap-2">
                                <form action="<?= site_url('keranjang/ubah') ?>" method="post" class="inline-flex items-center border-2 border-[#E8D7B6] dark:border-white/12 dark:bg-[#1E0E06] rounded-xl overflow-hidden">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="key" value="<?= esc($item['key']) ?>">
                                    <button type="submit"
                                            name="jumlah"
                                            value="<?= max(0, (int) $item['jumlah'] - 1) ?>"
                                            aria-label="Kurangi jumlah <?= esc($item['menu']) ?>"
                                            class="w-11 h-11 flex items-center justify-center bg-white hover:bg-[#FFF9EC] font-bold text-[#3B1B0B] dark:bg-[#1E0E06] dark:text-white dark:hover:bg-[#3B1B0B]">
                                        -
                                    </button>
                                    <span class="w-10 h-11 inline-flex items-center justify-center text-sm font-bold text-[#3B1B0B] tabular-nums bg-white dark:bg-[#1E0E06] dark:text-white">
                                        <?= (int) $item['jumlah'] ?>
                                    </span>
                                    <button type="submit"
                                            name="jumlah"
                                            value="<?= min(50, (int) $item['jumlah'] + 1) ?>"
                                            aria-label="Tambah jumlah <?= esc($item['menu']) ?>"
                                            class="w-11 h-11 flex items-center justify-center bg-white hover:bg-[#FFF9EC] font-bold text-[#3B1B0B] dark:bg-[#1E0E06] dark:text-white dark:hover:bg-[#3B1B0B]">
                                        +
                                    </button>
                                </form>

                                <form action="<?= site_url('keranjang/hapus') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="key" value="<?= esc($item['key']) ?>">
                                    <button type="submit"
                                            class="min-h-[44px] px-3 rounded-xl border border-[#E8D7B6] hover:border-[#881313] hover:text-[#881313] text-xs font-semibold text-[#6B3F1D]">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Kolom Kanan: Ringkasan & Form Data Pemesanan -->
            <div class="lg:col-span-5 bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
                <div class="bg-white border-b border-[#E8D7B6] px-5 sm:px-6 py-4 space-y-2">
                    <h2 class="text-lg font-bold text-[#3B1B0B]">Ringkasan Pesanan</h2>
                    <div class="flex items-center justify-between text-sm text-[#6B3F1D]">
                        <span>Total Box</span>
                        <span class="font-semibold text-[#3B1B0B] tabular-nums"><?= (int) $totalItem ?> box</span>
                    </div>
                    <div class="flex items-center justify-between text-base font-bold text-[#3B1B0B]">
                        <span>Total Pembayaran</span>
                        <span class="text-lg text-[#881313] tabular-nums">Rp<?= number_format((int) $totalHarga, 0, ',', '.') ?></span>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-5">
                    <form action="<?= site_url('pesanan') ?>" method="post" class="space-y-4" data-checkout-form>
                        <?= csrf_field() ?>
                        <input type="hidden" name="idempotency_key" value="<?= esc(bin2hex(random_bytes(16))) ?>">

                        <div>
                            <label for="nama_pemesan" class="block text-sm font-semibold text-[#3B1B0B] mb-1">
                                Nama Pemesan <span class="text-[#881313]">*</span>
                            </label>
                            <input type="text"
                                   id="nama_pemesan"
                                   name="nama_pemesan"
                                   required
                                   maxlength="100"
                                   placeholder="Contoh: Faza"
                                   value="<?= esc(old('nama_pemesan', '')) ?>"
                                   class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#881313]">
                        </div>

                        <div>
                            <label for="no_hp" class="block text-sm font-semibold text-[#3B1B0B] mb-1">
                                Nomor WhatsApp <span class="text-[#881313]">*</span>
                            </label>
                            <input type="tel"
                                   id="no_hp"
                                   name="no_hp"
                                   required
                                   maxlength="20"
                                   placeholder="Contoh: 081234567890"
                                   value="<?= esc(old('no_hp', '')) ?>"
                                   class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#881313]">
                        </div>

                        <fieldset class="space-y-2">
                            <legend class="text-sm font-semibold text-[#3B1B0B]">Metode Pengambilan <span class="text-[#881313]">*</span></legend>
                            <div class="grid grid-cols-2 gap-2.5">
                                <label class="flex items-center gap-2 min-h-[44px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm font-semibold text-[#3B1B0B] dark:bg-[#2B150A] dark:border-[#FFC21A] dark:text-white cursor-pointer">
                                    <input type="radio" name="metode_pengambilan" value="ambil" checked class="accent-[#881313] dark:accent-[#FFC21A]">
                                    <span>Ambil Sendiri</span>
                                </label>
                                <label class="flex items-center gap-2 min-h-[44px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm font-semibold text-[#3B1B0B] dark:bg-[#1E0E06] dark:border-white/12 dark:text-white/70 cursor-pointer">
                                    <input type="radio" name="metode_pengambilan" value="gosend" class="accent-[#881313] dark:accent-[#FFC21A]">
                                    <span>Diantar GoSend</span>
                                </label>
                            </div>
                        </fieldset>

                        <div data-alamat-gosend class="hidden space-y-3 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] p-3.5">
                            <div>
                                <label for="alamat_kirim" class="block text-sm font-semibold text-[#3B1B0B] mb-1">
                                    Alamat Lengkap Pengantaran <span class="text-[#881313]">*</span>
                                </label>
                                <textarea id="alamat_kirim"
                                          name="alamat_kirim"
                                          rows="2"
                                          placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan"
                                          class="w-full px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-white text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#881313]"><?= esc(old('alamat_kirim', '')) ?></textarea>
                            </div>
                            <div>
                                <label for="patokan" class="block text-sm font-semibold text-[#3B1B0B] mb-1">
                                    Patokan Lokasi
                                </label>
                                <input type="text"
                                       id="patokan"
                                       name="patokan"
                                       maxlength="150"
                                       placeholder="Contoh: Sebelah masjid / pagar hitam"
                                       value="<?= esc(old('patokan', '')) ?>"
                                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-white text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#881313]">
                            </div>
                        </div>

                        <div>
                            <label for="catatan" class="block text-sm font-semibold text-[#3B1B0B] mb-1">
                                Catatan Pesanan (Opsional)
                            </label>
                            <input type="text"
                                   id="catatan"
                                   name="catatan"
                                   maxlength="200"
                                   placeholder="Contoh: Topping jangan terlalu penuh"
                                   value="<?= esc(old('catatan', '')) ?>"
                                   class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#881313]">
                        </div>

                        <button type="submit"
                                <?= $statusToko['buka'] ? '' : 'disabled' ?>
                                class="w-full min-h-[48px] px-5 py-3 rounded-full font-bold text-sm sm:text-base transition-colors <?= $statusToko['buka'] ? 'bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B]' : 'bg-[#FFC21A]/80 text-[#3B1B0B] cursor-not-allowed' ?>">
                            <?= $statusToko['buka'] ? 'Lanjut ke Pembayaran QRIS' : 'Outlet Tutup (' . esc($pengaturan['jam_buka']) . ')' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer src="<?= base_url('assets/js/keranjang.js') ?>"></script>
<?= $this->endSection() ?>
