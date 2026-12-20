<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="ts-title text-2xl text-[#3B1B0B]">Kelola Pesanan</h1>
            <p class="text-sm text-[#6B3F1D]">Filter dan perbarui status pesanan sesuai alur State Machine.</p>
        </div>
    </div>

    <!-- Filter Status -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="<?= site_url('admin/pesanan') ?>"
           class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold <?= $filterStatus === '' ? 'bg-[#FFC21A] text-[#3B1B0B]' : 'bg-white border border-[#E8D7B6] text-[#3B1B0B]' ?>">
            Semua
        </a>
        <?php foreach ($semuaStatus as $st): ?>
            <a href="<?= site_url('admin/pesanan?status=' . urlencode($st)) ?>"
               class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold <?= $filterStatus === $st ? 'bg-[#3B1B0B] text-[#FFF1D6]' : 'bg-white border border-[#E8D7B6] text-[#3B1B0B]' ?>">
                <?= esc($st) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <?php if (empty($daftarPesanan)): ?>
            <p class="p-6 text-sm text-[#6B3F1D]">Tidak ada pesanan untuk filter ini.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FFF4C4] text-xs uppercase text-[#3B1B0B] border-b border-[#E8D7B6]">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Pemesan</th>
                            <th class="px-4 py-3">Pengambilan</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8D7B6]">
                        <?php foreach ($daftarPesanan as $p): ?>
                            <tr>
                                <td class="px-4 py-3 font-bold tabular-nums"><?= esc($p['kode']) ?></td>
                                <td class="px-4 py-3"><?= esc($p['nama_pemesan']) ?></td>
                                <td class="px-4 py-3"><?= $p['cara_ambil'] === 'gosend' ? 'GoSend' : 'Ambil' ?></td>
                                <td class="px-4 py-3 font-semibold tabular-nums">Rp<?= number_format((int) $p['total'], 0, ',', '.') ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FFF4C4] text-[#3B1B0B]">
                                        <?= esc($p['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="<?= site_url('admin/pesanan/' . $p['id']) ?>" class="font-bold text-[#3B1B0B] underline">Kelola</a>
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
