<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-8">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Dashboard Admin</h1>
        <p class="text-sm text-[#6B3F1D]">Halo, <?= esc((string) session()->get('admin_username')) ?>. Berikut ringkasan pesanan dan visualisasi penjualan.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold text-[#6B3F1D]">Perlu Diproses (Dibayar / Diproses)</p>
            <p class="mt-2 text-3xl font-bold text-[#881313] tabular-nums"><?= (int) $perluDiproses ?></p>
        </div>
        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold text-[#6B3F1D]">Pesanan Selesai</p>
            <p class="mt-2 text-3xl font-bold text-[#3B1B0B] tabular-nums"><?= (int) $totalSelesai ?></p>
        </div>
        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold text-[#6B3F1D]">Total Omzet (Status Selesai)</p>
            <p class="mt-2 text-2xl sm:text-3xl font-bold text-[#3B1B0B] tabular-nums">
                Rp<?= number_format((int) $totalOmzet, 0, ',', '.') ?>
            </p>
        </div>
    </div>

    <!-- Visualisasi Penjualan Bulanan & Menu Terfavorit -->
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-base text-[#3B1B0B]">Grafik Omzet Bulanan</h2>
                <a href="<?= site_url('admin/laporan') ?>" class="text-xs font-bold text-[#881313] underline">Laporan Lengkap</a>
            </div>
            <?php if (empty($penjualanBulanan)): ?>
                <p class="text-sm text-[#6B3F1D]">Belum ada data penjualan Selesai untuk ditampilkan.</p>
            <?php else: ?>
                <?php $maksOmzet = max(1, max(array_map(static fn ($r) => (int) $r['total_omzet'], $penjualanBulanan))); ?>
                <div class="space-y-3">
                    <?php foreach ($penjualanBulanan as $row): ?>
                        <?php $persen = (int) round(((int) $row['total_omzet'] / $maksOmzet) * 100); ?>
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs font-semibold">
                                <span class="tabular-nums"><?= esc($row['bulan']) ?></span>
                                <span class="tabular-nums text-[#881313]">Rp<?= number_format((int) $row['total_omzet'], 0, ',', '.') ?></span>
                            </div>
                            <div class="w-full h-3 rounded-full bg-[#FFF4C4] overflow-hidden">
                                <div class="h-full rounded-full bg-[#FFC21A]" style="width: <?= max(4, $persen) ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm space-y-4">
            <h2 class="font-bold text-base text-[#3B1B0B]">5 Menu Terfavorit</h2>
            <?php if (empty($menuTerfavorit)): ?>
                <p class="text-sm text-[#6B3F1D]">Belum ada data menu terjual (status Selesai).</p>
            <?php else: ?>
                <?php $maksQty = max(1, max(array_map(static fn ($r) => (int) $r['total_terjual'], $menuTerfavorit))); ?>
                <div class="space-y-3">
                    <?php foreach ($menuTerfavorit as $m): ?>
                        <?php $persen = (int) round(((int) $m['total_terjual'] / $maksQty) * 100); ?>
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs font-semibold">
                                <span><?= esc($m['nama']) ?> <span class="text-[#6B3F1D]">(<?= esc($m['kelompok']) ?>)</span></span>
                                <span class="tabular-nums text-[#3B1B0B]"><?= (int) $m['total_terjual'] ?> box</span>
                            </div>
                            <div class="w-full h-3 rounded-full bg-[#FFF9EC] overflow-hidden border border-[#E8D7B6]">
                                <div class="h-full rounded-full bg-[#881313]" style="width: <?= max(6, $persen) ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 py-4 flex items-center justify-between">
            <h2 class="font-bold text-base text-[#3B1B0B]">5 Pesanan Terbaru</h2>
            <a href="<?= site_url('admin/pesanan') ?>" class="text-xs font-bold text-[#881313] underline">Lihat Semua</a>
        </div>

        <?php if (empty($pesananTerbaru)): ?>
            <p class="p-6 text-sm text-[#6B3F1D]">Belum ada pesanan masuk.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FFF9EC] text-xs uppercase text-[#6B3F1D] border-b border-[#E8D7B6]">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Pemesan</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7B6]">
                        <?php foreach ($pesananTerbaru as $p): ?>
                            <tr>
                                <td class="px-4 py-3 font-bold tabular-nums"><?= esc($p['kode']) ?></td>
                                <td class="px-4 py-3"><?= esc($p['nama_pemesan']) ?></td>
                                <td class="px-4 py-3 font-semibold tabular-nums">Rp<?= number_format((int) $p['total'], 0, ',', '.') ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FFF4C4] text-[#3B1B0B]">
                                        <?= esc($p['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="<?= site_url('admin/pesanan/' . $p['id']) ?>" class="font-bold text-[#881313] underline">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
