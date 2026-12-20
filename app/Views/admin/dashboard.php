<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-8">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Dashboard Admin</h1>
        <p class="text-sm text-[#6B3F1D]">Halo, <?= esc((string) session()->get('admin_username')) ?>. Berikut ringkasan pesanan dan visualisasi penjualan.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-semibold text-[#6B3F1D]">Perlu Diselesaikan (Sudah Dibayar)</p>
            <p class="mt-2 text-3xl font-bold text-[#3B1B0B] tabular-nums"><?= (int) $perluDiproses ?></p>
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
                <a href="<?= site_url('admin/laporan') ?>" class="text-xs font-bold text-[#3B1B0B] underline">Laporan Lengkap</a>
            </div>
            <?php if (empty($penjualanBulanan)): ?>
                <p class="text-sm text-[#6B3F1D]">Belum ada data penjualan Selesai untuk ditampilkan.</p>
            <?php else: ?>
                <?php
                $jumlahTitik = count($penjualanBulanan);
                $maksOmzet   = max(1, max(array_map(static fn ($r) => (int) $r['total_omzet'], $penjualanBulanan)));
                $svgW        = 400;
                $svgH        = 150;
                $padX        = 36;
                $padTop      = 22;
                $padBot      = 18;
                $areaH       = $svgH - $padTop - $padBot;

                $points = [];
                foreach ($penjualanBulanan as $i => $row) {
                    $x = $jumlahTitik === 1
                        ? $svgW / 2
                        : $padX + ($i * (($svgW - $padX * 2) / ($jumlahTitik - 1)));
                    $y = $padTop + $areaH - (((int) $row['total_omzet'] / $maksOmzet) * $areaH);
                    $points[] = [
                        'x'     => round($x, 1),
                        'y'     => round($y, 1),
                        'bulan' => $row['bulan'],
                        'omzet' => (int) $row['total_omzet'],
                    ];
                }
                $polylineStr = implode(' ', array_map(static fn ($pt) => "{$pt['x']},{$pt['y']}", $points));
                ?>
                <div class="space-y-3">
                    <svg viewBox="0 0 <?= $svgW ?> <?= $svgH ?>" class="w-full h-40 overflow-visible" role="img" aria-label="Grafik garis tren omzet bulanan">
                        <line x1="<?= $padX ?>" y1="<?= $padTop ?>" x2="<?= $svgW - $padX ?>" y2="<?= $padTop ?>" stroke="#E8D7B6" stroke-dasharray="4 4" />
                        <line x1="<?= $padX ?>" y1="<?= $padTop + ($areaH / 2) ?>" x2="<?= $svgW - $padX ?>" y2="<?= $padTop + ($areaH / 2) ?>" stroke="#E8D7B6" stroke-dasharray="4 4" />
                        <line x1="<?= $padX ?>" y1="<?= $svgH - $padBot ?>" x2="<?= $svgW - $padX ?>" y2="<?= $svgH - $padBot ?>" stroke="#3B1B0B" stroke-opacity="0.2" />

                        <?php if ($jumlahTitik > 1): ?>
                            <polyline fill="none" stroke="#FFC21A" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" points="<?= $polylineStr ?>" />
                        <?php endif; ?>

                        <?php foreach ($points as $pt): ?>
                            <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="6" fill="#FFC21A" stroke="#3B1B0B" stroke-width="2.5" />
                            <text x="<?= $pt['x'] ?>" y="<?= $pt['y'] - 11 ?>" text-anchor="middle" fill="#3B1B0B" font-size="11" font-weight="700">
                                Rp<?= number_format($pt['omzet'], 0, ',', '.') ?>
                            </text>
                        <?php endforeach; ?>
                    </svg>

                    <div class="flex items-center justify-around gap-2 border-t border-[#E8D7B6] pt-2">
                        <?php foreach ($points as $pt): ?>
                            <span class="text-xs font-semibold text-[#6B3F1D] tabular-nums"><?= esc($pt['bulan']) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 shadow-sm space-y-4">
            <h2 class="font-bold text-base text-[#3B1B0B]">Ranking 5 Menu Terfavorit</h2>
            <?php if (empty($menuTerfavorit)): ?>
                <p class="text-sm text-[#6B3F1D]">Belum ada data menu terjual (status Selesai).</p>
            <?php else: ?>
                <?php $maksQty = max(1, max(array_map(static fn ($r) => (int) $r['total_terjual'], $menuTerfavorit))); ?>
                <div class="pt-2">
                    <div class="h-44 flex items-end justify-around gap-3 border-b-2 border-[#3B1B0B]/15 px-2 pb-1">
                        <?php foreach ($menuTerfavorit as $idx => $m): ?>
                            <?php
                            $peringkat = $idx + 1;
                            $persen    = (int) round(((int) $m['total_terjual'] / $maksQty) * 100);
                            $barCss    = $peringkat === 1 ? 'bg-[#FFC21A] border-[#3B1B0B]/20' : 'bg-[#3B1B0B] border-[#3B1B0B]';
                            ?>
                            <div class="flex-1 max-w-[68px] h-full flex flex-col items-center justify-end gap-1.5">
                                <span class="text-[11px] font-bold text-[#3B1B0B] tabular-nums whitespace-nowrap">
                                    <?= (int) $m['total_terjual'] ?> box
                                </span>
                                <div class="w-full rounded-t-xl border transition-all <?= $barCss ?>"
                                     style="height: <?= max(16, $persen) ?>%;"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-start justify-around gap-3 px-2 pt-2">
                        <?php foreach ($menuTerfavorit as $idx => $m): ?>
                            <div class="flex-1 max-w-[68px] text-center space-y-0.5">
                                <span class="inline-block text-[10px] font-bold px-1.5 py-0.5 rounded-full <?= $idx === 0 ? 'bg-[#FFC21A] text-[#3B1B0B]' : 'bg-[#3B1B0B]/10 text-[#3B1B0B]' ?>">
                                    #<?= $idx + 1 ?>
                                </span>
                                <p class="text-[11px] font-semibold text-[#3B1B0B] leading-tight line-clamp-2">
                                    <?= esc($m['nama']) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 py-4 flex items-center justify-between">
            <h2 class="font-bold text-base text-[#3B1B0B]">5 Pesanan Terbaru</h2>
            <a href="<?= site_url('admin/pesanan') ?>" class="text-xs font-bold text-[#3B1B0B] underline">Lihat Semua</a>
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
                                    <a href="<?= site_url('admin/pesanan/' . $p['id']) ?>" class="font-bold text-[#3B1B0B] underline">Detail</a>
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
