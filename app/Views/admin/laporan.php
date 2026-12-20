<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="ts-title text-2xl text-[#3B1B0B]">Laporan Penjualan &amp; Dataset Pembeli</h1>
            <p class="text-sm text-[#6B3F1D]">Rekap omzet bulanan (status Selesai) dan daftar seluruh pembeli.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 print:hidden">
            <a href="<?= site_url('admin/laporan/csv') ?>"
               class="min-h-[44px] inline-flex items-center px-5 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs sm:text-sm font-bold">
                Unduh Dataset (CSV)
            </a>
            <button type="button"
                    onclick="window.print()"
                    class="min-h-[44px] inline-flex items-center px-5 py-2 rounded-full border-2 border-[#3B1B0B] hover:bg-[#3B1B0B] hover:text-[#FFF1D6] text-[#3B1B0B] text-xs sm:text-sm font-bold">
                Print / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Rekap Penjualan per Bulan -->
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 py-4">
            <h2 class="font-bold text-base text-[#3B1B0B]">Penjualan per Bulan (Status Selesai)</h2>
        </div>

        <?php if (empty($rekapBulanan)): ?>
            <p class="p-6 text-sm text-[#6B3F1D]">Belum ada pesanan berstatus Selesai.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FFF9EC] text-xs uppercase text-[#6B3F1D] border-b border-[#E8D7B6]">
                        <tr>
                            <th class="px-4 py-3">Bulan</th>
                            <th class="px-4 py-3">Jumlah Pesanan Selesai</th>
                            <th class="px-4 py-3">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7B6]">
                        <?php foreach ($rekapBulanan as $r): ?>
                            <tr>
                                <td class="px-4 py-3 font-bold tabular-nums"><?= esc($r['bulan']) ?></td>
                                <td class="px-4 py-3 tabular-nums"><?= (int) $r['jumlah_transaksi'] ?> pesanan</td>
                                <td class="px-4 py-3 font-bold text-[#3B1B0B] tabular-nums">
                                    Rp<?= number_format((int) $r['total_omzet'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Dataset Pembeli -->
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 py-4">
            <h2 class="font-bold text-base text-[#3B1B0B]">Dataset Pembeli</h2>
        </div>

        <?php if (empty($datasetPembeli)): ?>
            <p class="p-6 text-sm text-[#6B3F1D]">Belum ada data pembeli.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#FFF9EC] text-xs uppercase text-[#6B3F1D] border-b border-[#E8D7B6]">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Nama Pemesan</th>
                            <th class="px-4 py-3">Ambil</th>
                            <th class="px-4 py-3">Kontak &amp; Alamat</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7B6]">
                        <?php foreach ($datasetPembeli as $d): ?>
                            <tr>
                                <td class="px-4 py-3 font-bold tabular-nums"><?= esc($d['kode']) ?></td>
                                <td class="px-4 py-3 tabular-nums"><?= esc(substr((string) $d['dibuat_pada'], 0, 16)) ?></td>
                                <td class="px-4 py-3 font-semibold"><?= esc($d['nama_pemesan']) ?></td>
                                <td class="px-4 py-3"><?= $d['cara_ambil'] === 'gosend' ? 'GoSend' : 'Ambil' ?></td>
                                <td class="px-4 py-3 max-w-xs"><?= esc((string) ($d['alamat_kirim'] ?? '-')) ?></td>
                                <td class="px-4 py-3 font-bold tabular-nums">Rp<?= number_format((int) $d['total'], 0, ',', '.') ?></td>
                                <td class="px-4 py-3"><?= esc($d['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
