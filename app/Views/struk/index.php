<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="max-w-2xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <!-- Header Struk -->
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 sm:px-6 py-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#6B3F1D]">Struk Digital</p>
                <h1 class="ts-title text-xl sm:text-2xl text-[#3B1B0B] tabular-nums"><?= esc($pesanan['kode']) ?></h1>
                <p class="text-xs text-[#6B3F1D] mt-0.5">
                    <?= esc($pengaturan['nama_toko']) ?> &middot; <?= esc($pengaturan['alamat']) ?>
                </p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold <?= $sudahLunas ? 'bg-[#16A34A] text-white' : 'bg-[#881313] text-white' ?>">
                <?= $sudahLunas ? 'LUNAS' : esc($pesanan['status']) ?>
            </span>
        </div>

        <div class="p-5 sm:p-6 space-y-5">
            <!-- Info Pemesan -->
            <dl class="grid gap-3 sm:grid-cols-2 text-sm bg-[#FFF9EC] border border-[#E8D7B6] rounded-xl p-4">
                <div>
                    <dt class="text-xs text-[#6B3F1D]">Nama Pemesan</dt>
                    <dd class="font-bold text-[#3B1B0B]"><?= esc($pesanan['nama_pemesan']) ?></dd>
                </div>
                <div>
                    <dt class="text-xs text-[#6B3F1D]">Metode Pengambilan</dt>
                    <dd class="font-bold text-[#3B1B0B]">
                        <?= $pesanan['cara_ambil'] === 'gosend' ? 'Diantar GoSend' : 'Ambil di Tempat' ?>
                    </dd>
                </div>
                <?php if (! empty($pesanan['alamat_kirim'])): ?>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[#6B3F1D]">Detail Kontak &amp; Pengiriman</dt>
                        <dd class="font-medium text-[#3B1B0B]"><?= esc($pesanan['alamat_kirim']) ?></dd>
                    </div>
                <?php endif; ?>
            </dl>

            <!-- Rincian Item -->
            <div>
                <h2 class="text-sm font-bold text-[#3B1B0B] mb-2">Rincian Pesanan</h2>
                <ul class="divide-y divide-[#E8D7B6] border-y border-[#E8D7B6] text-sm">
                    <?php foreach ($detail as $row): ?>
                        <li class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-[#3B1B0B]">
                                    <?= esc($row['nama_produk']) ?> - <?= esc($row['nama_menu']) ?> (Box <?= esc($row['ukuran']) ?>)
                                </p>
                                <p class="text-xs text-[#6B3F1D] tabular-nums">
                                    <?= (int) $row['jumlah'] ?> x Rp<?= number_format((int) $row['harga_satuan'], 0, ',', '.') ?>
                                </p>
                            </div>
                            <p class="font-bold text-[#3B1B0B] tabular-nums">
                                Rp<?= number_format((int) $row['subtotal'], 0, ',', '.') ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="flex items-center justify-between pt-3 text-base font-bold text-[#3B1B0B]">
                    <span>Total Pembayaran</span>
                    <span class="text-xl text-[#881313] tabular-nums">Rp<?= number_format((int) $pesanan['total'], 0, ',', '.') ?></span>
                </div>
            </div>

            <?php if ($pesanan['cara_ambil'] === 'gosend'): ?>
                <p class="text-xs text-[#6B3F1D] bg-[#FFF4C4]/70 border border-[#E8D7B6] rounded-xl p-3">
                    Catatan: Total di atas adalah harga produk. Ongkos kirim GoSend dikoordinasikan terpisah melalui WhatsApp outlet.
                </p>
            <?php endif; ?>

            <!-- Tombol Aksi (Tersembunyi saat Print/PDF) -->
            <div class="flex flex-col sm:flex-row gap-3 pt-2 print:hidden">
                <a href="<?= esc($urlWa) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex-1 inline-flex items-center justify-center min-h-[48px] px-5 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm sm:text-base transition-colors">
                    Kirim ke WhatsApp Outlet
                </a>
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 rounded-full border-2 border-[#3B1B0B] hover:bg-[#3B1B0B] hover:text-[#FFF1D6] text-[#3B1B0B] font-bold text-sm transition-colors">
                    Unduh / Cetak Struk
                </button>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>