<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="bg-[#F7ECD4] border-b border-[#E9D9B8]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="font-bold text-[#3B1D0A]" style="font-size: clamp(1.5rem, 3.5vw, 2.25rem);">
                    Katalog Menu Gedhang Metropolitan
                </h1>
                <p class="mt-1 text-sm text-[#6B3F1D]">
                    Satu box berisi satu varian rasa. Pilih jenis produk dulu, lalu pilih ukuran M atau L di varian favoritmu.
                </p>
            </div>
            <?php if (! $statusToko['buka']): ?>
                <div class="px-3.5 py-2 rounded-xl bg-[#881313] text-white text-xs sm:text-sm font-semibold self-start">
                    Outlet tutup (buka <?= esc($pengaturan['jam_buka']) ?>). Menu tetap dapat dilihat.
                </div>
            <?php endif; ?>
        </div>

        <!-- Langkah 1: Pilih Jenis Produk -->
        <fieldset class="space-y-2">
            <legend class="text-sm font-bold text-[#3B1D0A]">1. Pilih Jenis Produk:</legend>
            <?php if (empty($daftarProduk)): ?>
                <p class="text-sm text-[#881313] bg-white border border-[#E9D9B8] rounded-xl p-4">
                    Belum ada produk aktif saat ini.
                </p>
            <?php else: ?>
                <div class="grid gap-3 sm:grid-cols-2 max-w-2xl">
                    <?php foreach ($daftarProduk as $produk): ?>
                        <?php $checked = ($produkTerpilih === $produk['id']); ?>
                        <label class="flex items-center gap-3 p-3 rounded-2xl border-2 bg-white transition-colors min-h-[56px] <?= $checked ? 'border-[#881313] bg-[#FFF9EC]' : 'border-[#E9D9B8] hover:border-[#6B3F1D]' ?>"
                               data-produk-card>
                            <input type="radio"
                                   name="pilihan_produk"
                                   value="<?= esc((string) $produk['id']) ?>"
                                   data-produk-nama="<?= esc($produk['nama']) ?>"
                                   <?= $checked ? 'checked' : '' ?>
                                   class="w-5 h-5 accent-[#881313]">
                            <img src="<?= base_url($produk['foto_url']) ?>"
                                 alt="<?= esc($produk['nama']) ?>"
                                 width="56"
                                 height="56"
                                 class="w-12 h-12 rounded-xl object-cover shrink-0 bg-[#F7ECD4]">
                            <div>
                                <span class="block font-semibold text-sm sm:text-base text-[#3B1D0A]"><?= esc($produk['nama']) ?></span>
                                <span class="block text-xs text-[#6B3F1D]">30 varian rasa (M / L)</span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </fieldset>
    </div>
</section>

<!-- Sticky Tab Filter Kelompok -->
<div class="sticky top-16 z-40 bg-[#FFF9EC]/95 backdrop-blur border-b border-[#E9D9B8]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center gap-2 overflow-x-auto">
        <button type="button"
                data-filter-kelompok="semua"
                aria-pressed="true"
                class="shrink-0 min-h-[44px] px-4 py-2 rounded-xl text-sm font-semibold bg-[#3B1D0A] text-[#FFF9EC]">
            Semua (30)
        </button>
        <?php foreach ($menuPerKelompok as $kelompok => $items): ?>
            <button type="button"
                    data-filter-kelompok="<?= esc($kelompok) ?>"
                    aria-pressed="false"
                    class="shrink-0 min-h-[44px] px-4 py-2 rounded-xl text-sm font-semibold bg-white border border-[#E9D9B8] text-[#3B1D0A] hover:bg-[#F7ECD4]">
                <?= esc($kelompok) ?> (<?= count($items) ?>)
            </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- Daftar 4 Kelompok dengan Horizontal Scroll Strip -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-12">
    <?php foreach ($menuPerKelompok as $kelompok => $items): ?>
        <?php $stripId = 'strip-' . strtolower($kelompok); ?>
        <div id="kelompok-<?= esc(strtolower($kelompok)) ?>"
             data-kelompok-section="<?= esc($kelompok) ?>"
             class="space-y-4 scroll-mt-32">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 data-animate="words" class="font-bold text-[#3B1D0A]" style="font-size: clamp(1.35rem, 2.8vw, 1.85rem);">
                        Kelompok <?= esc($kelompok) ?>
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B3F1D]"><?= count($items) ?> pilihan varian</p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button"
                            data-scroll-target="<?= esc($stripId) ?>"
                            data-scroll-dir="prev"
                            aria-label="Geser kelompok <?= esc($kelompok) ?> ke kiri"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-[#E9D9B8] bg-white hover:bg-[#F7ECD4] text-[#3B1D0A] font-bold">
                        &larr;
                    </button>
                    <button type="button"
                            data-scroll-target="<?= esc($stripId) ?>"
                            data-scroll-dir="next"
                            aria-label="Geser kelompok <?= esc($kelompok) ?> ke kanan"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-[#E9D9B8] bg-white hover:bg-[#F7ECD4] text-[#3B1D0A] font-bold">
                        &rarr;
                    </button>
                </div>
            </div>

            <?php if (empty($items)): ?>
                <p class="rounded-2xl border border-[#E9D9B8] bg-white p-5 text-sm text-[#6B3F1D]">
                    Varian kelompok <?= esc($kelompok) ?> sedang kosong saat ini.
                </p>
            <?php else: ?>
                <div id="<?= esc($stripId) ?>"
                     class="flex gap-4 overflow-x-auto snap-x snap-mandatory pb-4">
                    <?php foreach ($items as $item): ?>
                        <article data-animate="card"
                                 class="snap-start shrink-0 w-[80vw] max-w-[290px] sm:w-[275px] bg-white border border-[#E9D9B8] rounded-2xl overflow-hidden flex flex-col">
                            <div class="relative">
                                <img src="<?= base_url($item['foto_path']) ?>"
                                     alt="<?= esc($item['nama']) ?>"
                                     width="400"
                                     height="400"
                                     loading="lazy"
                                     class="w-full aspect-square object-cover bg-[#F7ECD4]">
                                <?php if ($item['foto_fallback']): ?>
                                    <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-[#3B1D0A]/85 text-[#FFF9EC] text-[11px] font-medium">
                                        Foto varian dasar
                                    </span>
                                <?php endif; ?>
                            </div>

                            <form action="<?= site_url('keranjang/tambah') ?>"
                                  method="post"
                                  data-menu-form
                                  class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <?= csrf_field() ?>
                                <input type="hidden" name="produk_id" value="<?= esc((string) ($produkTerpilih ?? '')) ?>" data-hidden-produk>
                                <input type="hidden" name="menu_id" value="<?= esc((string) $item['id']) ?>">

                                <div class="space-y-2">
                                    <h3 class="font-semibold text-base text-[#3B1D0A] leading-snug"><?= esc($item['nama']) ?></h3>
                                    <p class="text-sm font-bold text-[#881313] tabular-nums"
                                       data-harga-display
                                       data-harga-default="M Rp<?= number_format($item['harga_m'], 0, ',', '.') ?> | L Rp<?= number_format($item['harga_l'], 0, ',', '.') ?>">
                                        M Rp<?= number_format($item['harga_m'], 0, ',', '.') ?> | L Rp<?= number_format($item['harga_l'], 0, ',', '.') ?>
                                    </p>

                                    <!-- Pilihan Ukuran M atau L (wajib dipilih, tidak auto-terpilih) -->
                                    <div class="grid grid-cols-2 gap-2 pt-1">
                                        <label class="flex items-center justify-center gap-1.5 min-h-[44px] px-2 rounded-lg border border-[#E9D9B8] bg-[#FFF9EC] text-xs sm:text-sm font-semibold text-[#3B1D0A]">
                                            <input type="radio"
                                                   name="ukuran"
                                                   value="M"
                                                   data-harga="<?= esc((string) $item['harga_m']) ?>"
                                                   class="accent-[#881313]">
                                            <span>Box M</span>
                                        </label>
                                        <label class="flex items-center justify-center gap-1.5 min-h-[44px] px-2 rounded-lg border border-[#E9D9B8] bg-[#FFF9EC] text-xs sm:text-sm font-semibold text-[#3B1D0A]">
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
                                        <div class="inline-flex items-center border border-[#E9D9B8] rounded-xl overflow-hidden">
                                            <button type="button"
                                                    data-qty-btn="-1"
                                                    aria-label="Kurangi jumlah <?= esc($item['nama']) ?>"
                                                    class="w-11 h-11 flex items-center justify-center bg-[#FFF9EC] hover:bg-[#F7ECD4] font-bold text-[#3B1D0A]">
                                                -
                                            </button>
                                            <input type="number"
                                                   name="jumlah"
                                                   value="1"
                                                   min="1"
                                                   max="50"
                                                   readonly
                                                   aria-label="Jumlah <?= esc($item['nama']) ?>"
                                                   class="w-10 text-center text-sm font-bold text-[#3B1D0A] tabular-nums bg-white focus:outline-none">
                                            <button type="button"
                                                    data-qty-btn="1"
                                                    aria-label="Tambah jumlah <?= esc($item['nama']) ?>"
                                                    class="w-11 h-11 flex items-center justify-center bg-[#FFF9EC] hover:bg-[#F7ECD4] font-bold text-[#3B1D0A]">
                                                +
                                            </button>
                                        </div>
                                    </div>

                                    <p data-form-error class="hidden text-xs font-semibold text-[#881313]"></p>

                                    <button type="submit"
                                            class="w-full min-h-[44px] px-4 py-2.5 rounded-xl bg-[#FACC15] hover:bg-[#EAB308] text-[#3B1D0A] font-bold text-sm transition-colors">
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script defer src="<?= base_url('assets/js/katalog.js') ?>"></script>
<?= $this->endSection() ?>