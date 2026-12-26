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

<!-- Daftar 4 Kelompok dengan Carousel 2x2 (4 Menu per Slide) -->
<section class="bg-[#FFF9EC] max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-12">
    <?php foreach ($menuPerKelompok as $kelompok => $items): ?>
        <?php
        $stripId     = 'strip-' . strtolower($kelompok);
        $slides      = ! empty($items) ? array_chunk($items, 4) : [];
        $totalSlides = count($slides);
        $multiSlide  = $totalSlides > 1;
        ?>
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

                <?php if ($totalSlides > 0): ?>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                data-slide-target="<?= esc($stripId) ?>"
                                data-slide-dir="prev"
                                aria-label="Halaman sebelumnya kelompok <?= esc($kelompok) ?>"
                                <?= ! $multiSlide ? 'disabled' : '' ?>
                                class="inline-flex items-center justify-center w-10 h-10 md:w-11 md:h-11 rounded-xl border-2 border-[#E8D7B6] bg-[#FFF9EC] hover:bg-[#FFC21A]/20 text-[#3B1B0B] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B] font-bold transition-opacity <?= ! $multiSlide ? 'opacity-40 cursor-not-allowed' : '' ?>">
                            &larr;
                        </button>
                        <button type="button"
                                data-slide-target="<?= esc($stripId) ?>"
                                data-slide-dir="next"
                                aria-label="Halaman berikutnya kelompok <?= esc($kelompok) ?>"
                                <?= ! $multiSlide ? 'disabled' : '' ?>
                                class="inline-flex items-center justify-center w-10 h-10 md:w-11 md:h-11 rounded-xl border-2 border-[#E8D7B6] bg-[#FFF9EC] hover:bg-[#FFC21A]/20 text-[#3B1B0B] dark:bg-[#2B150A] dark:border dark:border-white/12 dark:text-white dark:hover:bg-[#3B1B0B] font-bold transition-opacity <?= ! $multiSlide ? 'opacity-40 cursor-not-allowed' : '' ?>">
                            &rarr;
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (empty($items)): ?>
                <p class="rounded-2xl border border-[#E8D7B6] bg-white p-5 text-sm text-[#6B3F1D]">
                    Varian kelompok <?= esc($kelompok) ?> sedang kosong saat ini.
                </p>
            <?php else: ?>
                <div id="<?= esc($stripId) ?>"
                     data-carousel-slider
                     data-total-slides="<?= $totalSlides ?>"
                     style="touch-action: pan-x pan-y; overscroll-behavior-x: contain; overscroll-behavior-y: auto;"
                     class="flex overflow-x-auto overflow-y-hidden snap-x snap-proximity overscroll-x-contain overscroll-y-auto scroll-smooth gap-4 no-scrollbar pb-1">
                    <?php foreach ($slides as $slideIndex => $slideItems): ?>
                        <div data-carousel-slide
                             data-slide-index="<?= $slideIndex ?>"
                             class="w-full shrink-0 snap-start grid grid-cols-2 grid-rows-2 gap-3 md:grid-cols-4 md:grid-rows-1 md:gap-4">
                            <?php foreach ($slideItems as $item): ?>
                                <article data-animate="card"
                                         class="flex flex-col h-full bg-white border border-[#E8D7B6] rounded-xl md:rounded-2xl overflow-hidden shadow-sm">
                                    <div class="aspect-[4/3] w-full shrink-0 overflow-hidden rounded-t-xl bg-[#5C2E11]">
                                        <img src="<?= base_url($item['foto_path']) ?>"
                                             alt="<?= esc($item['nama']) ?>"
                                             width="400"
                                             height="300"
                                             loading="lazy"
                                             decoding="async"
                                             class="w-full h-full object-cover object-center">
                                    </div>

                                    <form action="<?= site_url('keranjang/tambah') ?>"
                                          method="post"
                                          data-menu-form
                                          class="p-2.5 md:p-3 flex-1 flex flex-col gap-1.5 md:gap-2">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="produk_id" value="<?= esc((string) ($produkTerpilih ?? '')) ?>" data-hidden-produk>
                                        <input type="hidden" name="menu_id" value="<?= esc((string) $item['id']) ?>">

                                        <div class="space-y-1.5">
                                            <h3 title="<?= esc($item['nama']) ?>" class="text-xs md:text-sm font-semibold text-[#3B1B0B] truncate"><?= esc($item['nama']) ?></h3>
                                            <p class="text-[11px] md:text-xs font-medium text-[#881313] tabular-nums"
                                               data-harga-display
                                               data-harga-default="M Rp<?= number_format($item['harga_m'], 0, ',', '.') ?> | L Rp<?= number_format($item['harga_l'], 0, ',', '.') ?>">
                                                M Rp<?= number_format($item['harga_m'], 0, ',', '.') ?> | L Rp<?= number_format($item['harga_l'], 0, ',', '.') ?>
                                            </p>

                                            <!-- Pilihan Ukuran M atau L (wajib dipilih, tidak auto-terpilih) -->
                                            <div class="grid grid-cols-2 gap-1.5 md:gap-2 pt-0.5">
                                                <label class="flex items-center justify-center gap-1 py-1.5 px-1.5 text-[11px] md:text-xs rounded-lg border border-[#E8D7B6] bg-white hover:bg-[#FFF9EC] font-semibold text-[#3B1B0B] dark:bg-[#1E0E06] dark:border-white/12 dark:text-white cursor-pointer">
                                                    <input type="radio"
                                                           name="ukuran"
                                                           value="M"
                                                           data-harga="<?= esc((string) $item['harga_m']) ?>"
                                                           class="accent-[#881313] dark:accent-[#FFC21A]">
                                                    <span>Box M</span>
                                                </label>
                                                <label class="flex items-center justify-center gap-1 py-1.5 px-1.5 text-[11px] md:text-xs rounded-lg border border-[#E8D7B6] bg-white hover:bg-[#FFF9EC] font-semibold text-[#3B1B0B] dark:bg-[#1E0E06] dark:border-white/12 dark:text-white cursor-pointer">
                                                    <input type="radio"
                                                           name="ukuran"
                                                           value="L"
                                                           data-harga="<?= esc((string) $item['harga_l']) ?>"
                                                           class="accent-[#881313] dark:accent-[#FFC21A]">
                                                    <span>Box L</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="space-y-1.5 mt-auto pt-1">
                                            <input type="text"
                                                   name="catatan"
                                                   maxlength="150"
                                                   placeholder="Catatan"
                                                   aria-label="Catatan untuk <?= esc($item['nama']) ?>"
                                                   class="w-full py-1.5 px-2.5 text-[11px] md:text-xs rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] text-[#3B1B0B] placeholder:text-[#6B3F1D]/70 dark:bg-[#1E0E06] dark:border-white/12 dark:text-white dark:placeholder:text-white/70 focus:outline-2 focus:outline-[#881313] dark:focus:outline-[#FFC21A]">

                                            <p data-form-error class="hidden text-[11px] font-semibold text-[#881313]"></p>

                                            <button type="submit"
                                                    data-cart-add-btn
                                                    aria-label="Tambah <?= esc($item['nama']) ?> ke Keranjang"
                                                    class="w-full h-10 flex items-center justify-center gap-2 rounded-full bg-[#FFC21A] hover:bg-[#FFC21A]/90 active:scale-[0.98] text-[#3B1B0B] text-xs md:text-sm font-bold transition-all disabled:opacity-60 disabled:cursor-wait">
                                                <span>Tambah</span>
                                                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
                                                </svg>
                                            </button>

                                            <div data-cart-stepper
                                                 class="hidden w-full h-10 grid-cols-3 items-center rounded-full border-2 border-[#FFC21A] bg-[#FFF9EC] dark:bg-[#2B150A] overflow-hidden">
                                                <button type="button"
                                                        data-stepper-minus
                                                        aria-label="Kurangi <?= esc($item['nama']) ?>"
                                                        class="h-full inline-flex items-center justify-center font-extrabold text-base text-[#3B1B0B] dark:text-white hover:bg-[#FFC21A]/25 dark:hover:bg-[#3B1B0B] transition-colors disabled:opacity-50">
                                                    &minus;
                                                </button>
                                                <span data-stepper-qty
                                                      aria-live="polite"
                                                      class="h-full inline-flex items-center justify-center text-xs md:text-sm font-extrabold text-[#3B1B0B] dark:text-white tabular-nums select-none">
                                                    1
                                                </span>
                                                <button type="button"
                                                        data-stepper-plus
                                                        aria-label="Tambah <?= esc($item['nama']) ?>"
                                                        class="h-full inline-flex items-center justify-center font-extrabold text-base text-[#3B1B0B] dark:text-white hover:bg-[#FFC21A]/25 dark:hover:bg-[#3B1B0B] transition-colors disabled:opacity-50">
                                                    +
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($multiSlide): ?>
                    <div class="flex items-center justify-center gap-3 pt-1" data-carousel-pager="<?= esc($stripId) ?>">
                        <div class="flex items-center gap-1.5">
                            <?php for ($i = 0; $i < $totalSlides; $i++): ?>
                                <button type="button"
                                        data-carousel-dot="<?= $i ?>"
                                        aria-label="Halaman <?= $i + 1 ?> kelompok <?= esc($kelompok) ?>"
                                        aria-current="<?= $i === 0 ? 'true' : 'false' ?>"
                                        class="h-2 rounded-full transition-all <?= $i === 0 ? 'w-5 bg-[#881313] dark:bg-[#FFC21A]' : 'w-2 bg-[#3B1B0B]/25 dark:bg-white/25' ?>"></button>
                            <?php endfor; ?>
                        </div>
                        <span data-carousel-label class="text-[11px] md:text-xs font-semibold text-[#6B3F1D] dark:text-white/70 tabular-nums">
                            1 / <?= $totalSlides ?>
                        </span>
                    </div>
                <?php endif; ?>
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
<!-- Toast Notifikasi Ringkas -->
<div id="gm-toast"
     role="status"
     aria-live="polite"
     class="pointer-events-none fixed bottom-5 left-1/2 -translate-x-1/2 z-[90] opacity-0 translate-y-2 transition-all duration-200 px-4 py-2.5 rounded-full bg-[#3B1B0B] dark:bg-[#2B150A] border border-[#FFC21A]/50 text-[#FFF1D6] dark:text-white text-xs sm:text-sm font-semibold shadow-xl whitespace-nowrap">
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    window.GM_CART_MAP = <?= json_encode($keranjangMap ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    window.GM_CART_URLS = {
        tambah: <?= json_encode(site_url('keranjang/tambah')) ?>,
        ubah: <?= json_encode(site_url('keranjang/ubah')) ?>,
        hapus: <?= json_encode(site_url('keranjang/hapus')) ?>
    };
    window.GM_CSRF = {
        name: <?= json_encode(csrf_token()) ?>,
        hash: <?= json_encode(csrf_hash()) ?>
    };
</script>
<script defer src="<?= base_url('assets/js/katalog.js') ?>"></script>
<?= $this->endSection() ?>
