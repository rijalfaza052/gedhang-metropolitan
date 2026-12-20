<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Kelola 30 Varian Menu</h1>
        <p class="text-sm text-[#6B3F1D]">Ubah harga Box M, Box L, atau status ketersediaan menu.</p>
    </div>

    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FFF4C4] text-xs uppercase text-[#3B1B0B] border-b border-[#E8D7B6]">
                    <tr>
                        <th class="px-4 py-3">Kelompok</th>
                        <th class="px-4 py-3">Nama Varian</th>
                        <th class="px-4 py-3">Harga M</th>
                        <th class="px-4 py-3">Harga L</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8D7B6]">
                    <?php foreach ($semuaMenu as $m): ?>
                        <?php $aktif = ($m['tersedia'] === 't' || $m['tersedia'] === true || $m['tersedia'] === 'true'); ?>
                        <tr>
                            <form action="<?= site_url('admin/menu/' . $m['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <td class="px-4 py-3 font-semibold text-[#881313]"><?= esc($m['kelompok']) ?></td>
                                <td class="px-4 py-3 font-bold"><?= esc($m['nama']) ?></td>
                                <td class="px-4 py-3">
                                    <input type="number" name="harga_m" min="1000" step="500"
                                           value="<?= (int) $m['harga_m'] ?>"
                                           class="w-28 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] tabular-nums">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="harga_l" min="1000" step="500"
                                           value="<?= (int) $m['harga_l'] ?>"
                                           class="w-28 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] tabular-nums">
                                </td>
                                <td class="px-4 py-3">
                                    <select name="tersedia" class="min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold">
                                        <option value="1" <?= $aktif ? 'selected' : '' ?>>Tersedia</option>
                                        <option value="0" <?= ! $aktif ? 'selected' : '' ?>>Habis</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3">
                                    <button type="submit"
                                            class="min-h-[40px] px-4 py-1.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold">
                                        Simpan
                                    </button>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
