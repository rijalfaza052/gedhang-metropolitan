<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="bg-[#FFF9EC] border-b border-[#E8D7B6]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h1 class="ts-title text-[#3B1B0B]" style="font-size: clamp(1.75rem, 3.6vw, 2.5rem);">
                    Katalog 30 Varian Menu
                </h1>
                <p class="mt-1 text-sm text-[#6B3F1D]">
                    Satu box berisi satu varian rasa. Pilih jenis olahan dulu, lalu pilih Box M atau Box L pada rasa yang diinginkan.
                </p>
            </div>
            <div class="inline-flex flex-wrap items-center gap-2 sm:gap-3 px-4 py-2.5 rounded-2xl bg-[#FFF9EC] dark:bg-[#2B150A] border border-[#3B1B0B]/15 dark:border-white/12 text-xs sm:text-sm text-[#3B1B0B] dark:text-white self-start sm:self-end">
                <span class="font-bold text-[#881313] dark:!text-white">Isi Box:</span>
                <span class="font-semibold tabular-nums dark:text-white">Box M = 20 biji</span>
                <span class="text-[#6B3F1D] dark:text-white/70" aria-hidden="true">|</span>
                <span class="font-semibold tabular-nums dark:text-white">Box L = 30 biji</span>
            </div>
        </div>

        <!-- Langkah 1: Pilih Jenis Produk -->
        <fieldset class="space-y-2.5">
            <legend class="text-sm font-bold text-[#3B1B0B]">1. Pilih Jenis Olahan:</legend>
            <?php if (empty($daftarProduk)): ?>
                <p class="text-sm text-[#881313] bg-white border border-[#E8D7B6] rounded-xl p-4">
                    Belum ada produk aktif saat ini.
                </p>
            <?php else: ?>
                <div class="grid gap-3 sm:grid-cols-2 max-w-2xl">
                    <?php foreach ($daftarProduk as $produk): ?>
                        <?php $checked = ($produkTerpilih === $produk['id']); ?>
                        <label class="flex items-center gap-3 p-3 rounded-2xl border-2 transition-colors min-h-[56px] <?= $checked ? 'border-[#881313] bg-[#FFC21A] dark:border-[#FFC21A] dark:bg-[#FFC21A]' : 'border-[#E8D7B6] bg-white dark:border-white/12 dark:bg-[#2B150A] hover:border-[#6B3F1D]' ?>"
                               data-produk-card>
                            <input type="radio"
                                   name="pilihan_produk"
                                   value="<?= esc((string) $produk['id']) ?>"
                                   data-produk-nama="<?= esc($produk['nama']) ?>"
                                   <?= $checked ? 'checked' : '' ?>
                                   class="w-5 h-5 accent-[#881313] dark:accent-[#FFC21A] bg-transparent">
                            <img src="<?= base_url($produk['foto_url']) ?>"
                                 alt="<?= esc($produk['nama']) ?>"
                                 width="56"
                                 height="56"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-12 h-12 rounded-xl object-cover shrink-0 bg-[#FFF9EC]">
                            <div>
                                <span class="block font-bold text-sm sm:text-base text-[#3B1B0B]"><?= esc($produk['nama']) ?></span>
                                <span class="block text-xs text-[#6B3F1D]">30 varian rasa &middot; Box M / L</span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </fieldset>
    </div>
</section>

<!-- Sticky Tab Filter Kelompok -->
<div class="sticky top-16 z-40 bg-[#FFF9EC]/95 backdrop-blur border-b border-[#E8D7B6]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-2 overflow-x-auto">
        <button type="button"
                data-filter-kelompok="semua"
                aria-pressed="true"
                class="shrink-0 min-h-[44px] px-4 py-2 rounded-full text-sm font-bold bg-[#FFC21A] text-[#3B1B0B]">
            Semua (30)
        </button>
        <?php foreach ($menuPerKelompok as $kelompok => $items): ?>
            <button type="button"
                    data-filter-kelompok="<?= esc($kelompok) ?>"
                    aria-pressed="false"
                    class="shrink-0 min-h-[44px] px-4 py-2 rounded-full text-sm font-semibold bg-white border border-[#E8D7B6] text-[#5C2E11] hover:bg-[#FFF9EC] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B]">
                <?= esc($kelompok) ?> (<?= count($items) ?>)
            </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- Daftar 4 Kelompok dengan Horizontal Scroll Strip -->
<section class="bg-[#FFF9EC] max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-12">
    <?php foreach ($menuPerKelompok as $kelompok => $items): ?>
        <?php $stripId = 'strip-' . strtolower($kelompok); ?>
        <div id="kelompok-<?= esc(strtolower($kelompok)) ?>"
             data-kelompok-section="<?= esc($kelompok) ?>"
             class="space-y-4 scroll-mt-32">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 data-animate="words" class="ts-title text-[#3B1B0B]" style="font-size: clamp(1.35rem, 2.8vw, 1.9rem);">
                        Kelompok <?= esc($kelompok) ?>
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B3F1D]"><?= count($items) ?> pilihan varian</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button"
                            data-scroll-target="<?= esc($stripId) ?>"
                            data-scroll-dir="prev"
                            aria-label="Geser kelompok <?= esc($kelompok) ?> ke kiri"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-[#E8D7B6] bg-[#FFF9EC] hover:bg-[#FFC21A]/20 text-[#3B1B0B] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B] font-bold">
                        &larr;
                    </button>
                    <button type="button"
                            data-scroll-target="<?= esc($stripId) ?>"
                            data-scroll-dir="next"
                            aria-label="Geser kelompok <?= esc($kelompok) ?> ke kanan"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-xl border-2 border-[#E8D7B6] bg-[#FFF9EC] hover:bg-[#FFC21A]/20 text-[#3B1B0B] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B] font-bold">
                        &rarr;
                    </button>
                </div>
            </div>

            <?php if (empty($items)): ?>
                <p class="rounded-2xl border border-[#E8D7B6] bg-white p-5 text-sm text-[#6B3F1D]">
                    Varian kelompok <?= esc($kelompok) ?> sedang kosong saat ini.
                </p>
            <?php else: ?>
                <div id="<?= esc($stripId) ?>"
                     class="flex gap-4 overflow-x-auto snap-x snap-mandatory pb-4">
                    <?php foreach ($items as $item): ?>
                        <article data-animate="card"
                                 class="snap-start shrink-0 w-[80vw] max-w-[290px] sm:w-[275px] bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm flex flex-col">
                            <img src="<?= base_url($item['foto_path']) ?>"
                                 alt="<?= esc($item['nama']) ?>"
                                 width="400"
                                 height="400"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full aspect-square object-cover bg-[#5C2E11]">

                            <form action="<?= site_url('keranjang/tambah') ?>"
                                  method="post"
                                  data-menu-form
                                  class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <?= csrf_field() ?>
                                <input type="hidden" name="produk_id" value="<?= esc((string) ($produkTerpilih ?? '')) ?>" data-hidden-produk>
                                <input type="hidden" name="menu_id" value="<?= esc((string) $item['id']) ?>">

                                <div class="space-y-2">
                                    <h3 class="font-bold text-base text-[#3B1B0B] leading-snug"><?= esc($item['nama']) ?></h3>
                                    <p class="text-sm font-bold text-[#881313] tabular-nums"
                                       data-harga-display
                                       data-harga-default="M Rp<?= number_format($item['harga_m'], 0, ',', '.') ?> | L Rp<?= number_format($item['harga_l'], 0, ',', '.') ?>">
                                        M Rp<?= number_format($item['harga_m'], 0, ',', '.') ?> | L Rp<?= number_format($item['harga_l'], 0, ',', '.') ?>
                                    </p>

                                    <!-- Pilihan Ukuran M atau L (wajib dipilih, tidak auto-terpilih) -->
                                    <div class="grid grid-cols-2 gap-2 pt-1">
                                        <label class="flex items-center justify-center gap-1.5 min-h-[44px] px-2 rounded-lg border-2 border-[#E8D7B6] bg-white hover:bg-[#FFF9EC] text-xs sm:text-sm font-semibold text-[#3B1B0B]">
                                            <input type="radio"
                                                   name="ukuran"
                                                   value="M"
                                                   data-harga="<?= esc((string) $item['harga_m']) ?>"
                                                   class="accent-[#881313]">
                                            <span>Box M</span>
                                        </label>
                                        <label class="flex items-center justify-center gap-1.5 min-h-[44px] px-2 rounded-lg border-2 border-[#E8D7B6] bg-white hover:bg-[#FFF9EC] text-xs sm:text-sm font-semibold text-[#3B1B0B]">
                                            <input type="radio"
                                                   name="ukuran"
                                                   value="L"
                                                   data-harga="<?= esc((string) $item['harga_l']) ?>"
                                                   class="accent-[#881313]">
                                            <span>Box L</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="space-y-2 pt-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-medium text-[#6B3F1D]">Jumlah:</span>
                                        <div class="inline-flex items-center border-2 border-[#E8D7B6] dark:border dark:border-white/12 dark:bg-[#2B150A] dark:text-white rounded-xl overflow-hidden">
                                            <button type="button"
                                                    data-qty-btn="-1"
                                                    aria-label="Kurangi jumlah <?= esc($item['nama']) ?>"
                                                    class="w-11 h-11 flex items-center justify-center bg-white hover:bg-[#FFF9EC] font-bold text-[#3B1B0B] dark:bg-transparent dark:text-white dark:hover:bg-[#3B1B0B]">
                                                -
                                            </button>
                                            <input type="number"
                                                   name="jumlah"
                                                   value="0"
                                                   min="0"
                                                   max="50"
                                                   readonly
                                                   aria-label="Jumlah <?= esc($item['nama']) ?>"
                                                   class="w-10 text-center text-sm font-bold text-[#3B1B0B] tabular-nums bg-transparent dark:!bg-transparent dark:text-white border-0 shadow-none outline-none focus:outline-none">
                                            <button type="button"
                                                    data-qty-btn="1"
                                                    aria-label="Tambah jumlah <?= esc($item['nama']) ?>"
                                                    class="w-11 h-11 flex items-center justify-center bg-white hover:bg-[#FFF9EC] font-bold text-[#3B1B0B] dark:bg-transparent dark:text-white dark:hover:bg-[#3B1B0B]">
                                                +
                                            </button>
                                        </div>
                                    </div>

                                    <input type="text"
                                           name="catatan"
                                           maxlength="150"
                                           placeholder="Catatan rasa/topping (opsional)"
                                           aria-label="Catatan untuk <?= esc($item['nama']) ?>"
                                           class="w-full min-h-[40px] px-3 py-1.5 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B] placeholder:text-[#6B3F1D]/70 dark:bg-[#1E0E06] dark:border-white/12 dark:text-white dark:placeholder:text-white/70 focus:outline-2 focus:outline-[#881313] dark:focus:outline-[#FFC21A]">

                                    <p data-form-error class="hidden text-xs font-semibold text-[#881313]"></p>

                                    <button type="submit"
                                            class="w-full min-h-[44px] px-4 py-2.5 rounded-full bg-[#FFC21A] hover:bg-[#FFC21A]/90 text-[#3B1B0B] font-bold text-sm transition-colors">
                                        Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>

<!-- Modal Konfirmasi Tambah ke Keranjang -->
<div id="modal-keranjang"
     class="hidden fixed inset-0 z-[80] items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-keranjang-judul">
    <div data-modal-tutup
         class="absolute inset-0 bg-[#1E0E06]/70 backdrop-blur-md"
         style="-webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);"></div>

    <div id="modal-keranjang-panel"
         class="relative w-full max-w-md rounded-3xl border border-[#E8D7B6] dark:border-white/12 bg-white dark:bg-[#2B150A] text-[#3B1B0B] dark:text-white p-6 sm:p-7 shadow-2xl">
        <button type="button"
                data-modal-tutup
                aria-label="Tutup konfirmasi keranjang"
                class="absolute top-3.5 right-3.5 inline-flex h-11 w-11 items-center justify-center rounded-full text-2xl leading-none text-[#6B3F1D] dark:text-white/70 hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B] focus-visible:outline-2 focus-visible:outline-[#FFC21A]">
            <span aria-hidden="true">&times;</span>
        </button>

        <div class="flex flex-col items-center text-center space-y-4">
            <div id="modal-keranjang-ceklis"
                 class="w-16 h-16 rounded-full bg-[#16A34A]/15 border-2 border-[#16A34A] flex items-center justify-center text-[#16A34A]">
                <svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div class="space-y-1">
                <h2 id="modal-keranjang-judul" class="ts-title text-xl sm:text-2xl text-[#3B1B0B] dark:text-white">
                    Berhasil Ditambahkan!
                </h2>
                <p id="modal-keranjang-ringkasan" class="text-sm font-semibold text-[#6B3F1D] dark:text-white/80"></p>
                <p id="modal-keranjang-subtotal" class="text-base font-bold text-[#881313] dark:text-[#FFC21A] tabular-nums"></p>
                <p id="modal-keranjang-total-item" class="text-xs text-[#6B3F1D] dark:text-white/70 tabular-nums"></p>
            </div>

            <div class="w-full grid gap-2.5 sm:grid-cols-2 pt-2">
                <button type="button"
                        data-modal-tutup
                        class="min-h-[46px] px-4 py-2.5 rounded-full border-2 border-[#3B1B0B]/20 dark:border-white/20 bg-[#FFF9EC] dark:bg-[#1E0E06] hover:bg-[#FFF4C4] dark:hover:bg-[#3B1B0B] text-sm font-bold text-[#3B1B0B] dark:text-white transition-colors">
                    Tambah Menu Lain
                </button>
                <a href="<?= site_url('keranjang') ?>"
                   class="inline-flex items-center justify-center gap-1.5 min-h-[46px] px-4 py-2.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-sm font-bold text-[#1E0E06] transition-colors">
                    <span>Langsung Checkout</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer src="<?= base_url('assets/js/katalog.js') ?>"></script>
<?= $this->endSection() ?>
