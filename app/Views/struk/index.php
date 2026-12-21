<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="max-w-2xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <!-- Header Struk -->
        <div class="bg-[#FFF9EC] border-b border-[#E8D7B6] px-5 sm:px-6 py-5 flex flex-wrap items-center justify-between gap-3">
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
                                <?php if (! empty($row['catatan'])): ?>
                                    <p class="text-xs text-[#881313] font-medium mt-0.5">Catatan: <?= esc($row['catatan']) ?></p>
                                <?php endif; ?>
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
                <p class="text-xs text-[#6B3F1D] dark:text-white/70 bg-[#FFF9EC] dark:bg-[#1E0E06] border border-[#E8D7B6] dark:border-white/12 rounded-xl p-3">
                    Catatan: Total di atas adalah harga produk. Ongkos kirim GoSend dikoordinasikan terpisah melalui WhatsApp outlet.
                </p>
            <?php endif; ?>

            <?php if (! $sudahLunas && $pesanan['status'] === 'Menunggu Pembayaran'): ?>
                <div class="rounded-xl border border-[#EAB308] bg-[#FFF9EC] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
                    <p class="text-xs sm:text-sm text-[#3B1B0B]">
                        Sudah menyelesaikan pembayaran QRIS tapi status belum berubah?
                    </p>
                    <button type="button"
                            onclick="window.location.reload()"
                            class="shrink-0 min-h-[40px] px-4 py-2 rounded-full bg-[#3B1B0B] text-[#FFF1D6] text-xs font-bold">
                        Cek Ulang Status
                    </button>
                </div>
            <?php endif; ?>

            <?php if ($sudahLunas): ?>
                <div class="rounded-xl border border-[#FFC21A]/50 bg-[#FFF9EC] dark:bg-[#1E0E06] p-4 text-xs sm:text-sm text-[#3B1B0B] dark:text-white print:hidden">
                    <p class="font-bold text-[#881313] dark:text-[#FFC21A]">Langkah Terakhir (Wajib):</p>
                    <p class="mt-1">Klik tombol <strong>Kirim ke WhatsApp Outlet</strong> di bawah agar pesananmu langsung diproses oleh admin.</p>
                </div>
            <?php endif; ?>

            <!-- Tombol Aksi (Tersembunyi saat Print/PDF) -->
            <div class="flex flex-col sm:flex-row gap-3 pt-2 print:hidden">
                <a href="<?= esc($urlWa) ?>"
                   id="btn-wa-admin"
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

            <?php if ($sudahLunas): ?>
                <p id="info-auto-wa" class="text-xs text-center text-[#6B3F1D] dark:text-white/70 print:hidden">
                    Pembayaran LUNAS. Mengarahkan ke WhatsApp admin dalam <span id="hitung-mundur-wa" class="font-bold">2</span> detik...
                </p>
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const key = 'gm_auto_wa_' + <?= json_encode($pesanan['kode']) ?>;
                        const btnWa = document.getElementById('btn-wa-admin');
                        const infoEl = document.getElementById('info-auto-wa');
                        if (!btnWa || !btnWa.href) return;

                        try {
                            if (sessionStorage.getItem(key)) {
                                if (infoEl) infoEl.textContent = 'Klik tombol di atas untuk mengirim rincian pesanan ke WhatsApp admin.';
                                return;
                            }
                            sessionStorage.setItem(key, '1');
                        } catch (e) {}

                        let sisa = 2;
                        const timer = setInterval(() => {
                            sisa -= 1;
                            if (sisa > 0) {
                                const angkaEl = document.getElementById('hitung-mundur-wa');
                                if (angkaEl) angkaEl.textContent = String(sisa);
                            } else {
                                clearInterval(timer);
                                if (infoEl) infoEl.textContent = 'Membuka WhatsApp...';
                                window.location.href = btnWa.href;
                            }
                        }, 1000);
                    });
                </script>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>