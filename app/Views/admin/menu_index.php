<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Kelola Olahan &amp; 30 Varian Menu</h1>
        <p class="text-sm text-[#6B3F1D]">Atur ketersediaan Pisang Nugget / Pisang Lumpia, harga Box M/L, dan status 30 varian rasa.</p>
    </div>

    <!-- Kelola Jenis Olahan -->
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm max-w-2xl">
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 py-3">
            <h2 class="font-bold text-sm text-[#3B1B0B]">Status Jenis Olahan</h2>
        </div>
        <div class="divide-y divide-[#E8D7B6]">
            <?php foreach ($semuaProduk as $p): ?>
                <?php $produkAktif = ($p['aktif'] === 't' || $p['aktif'] === true || $p['aktif'] === 'true'); ?>
                <form action="<?= site_url('admin/produk/' . $p['id']) ?>" method="post"
                      class="px-5 py-4 flex flex-wrap items-center justify-between gap-4">
                    <?= csrf_field() ?>
                    <span class="font-bold text-sm text-[#3B1B0B]"><?= esc($p['nama']) ?></span>
                    <div class="flex items-center gap-3">
                        <select name="aktif"
                                aria-label="Status <?= esc($p['nama']) ?>"
                                class="w-40 min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold text-[#3B1B0B]">
                            <option value="1" <?= $produkAktif ? 'selected' : '' ?>>Tersedia</option>
                            <option value="0" <?= ! $produkAktif ? 'selected' : '' ?>>Habis / Nonaktif</option>
                        </select>
                        <button type="submit"
                                class="min-h-[42px] px-5 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold">
                            Simpan
                        </button>
                    </div>
                </form>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Pencarian Cepat 30 Varian Menu -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-sm">
            <label for="cari-menu-admin" class="sr-only">Cari varian menu</label>
            <input type="search"
                   id="cari-menu-admin"
                   placeholder="Cari menu (contoh: C, Choco, Matcha...)"
                   class="w-full min-h-[44px] px-4 py-2 rounded-full border border-[#E8D7B6] bg-white text-sm text-[#3B1B0B] placeholder:text-[#6B3F1D]/70 focus:outline-2 focus:outline-[#3B1B0B]">
        </div>
        <p id="info-jumlah-menu" class="text-xs font-semibold text-[#6B3F1D] tabular-nums">
            Menampilkan <?= count($semuaMenu) ?> dari <?= count($semuaMenu) ?> menu
        </p>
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
                <tbody id="tabel-menu-admin" class="divide-y divide-[#E8D7B6]">
                    <?php foreach ($semuaMenu as $m): ?>
                        <?php $aktif = ($m['tersedia'] === 't' || $m['tersedia'] === true || $m['tersedia'] === 'true'); ?>
                        <tr data-menu-row data-cari="<?= esc(strtolower($m['kelompok'] . ' ' . $m['nama'])) ?>">
                            <form action="<?= site_url('admin/menu/' . $m['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <td class="px-4 py-3.5 font-semibold text-[#3B1B0B]"><?= esc($m['kelompok']) ?></td>
                                <td class="px-4 py-3.5 font-bold"><?= esc($m['nama']) ?></td>
                                <td class="px-4 py-3.5">
                                    <input type="number" name="harga_m" min="1000" step="500"
                                           value="<?= (int) $m['harga_m'] ?>"
                                           class="w-28 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] tabular-nums">
                                </td>
                                <td class="px-4 py-3.5">
                                    <input type="number" name="harga_l" min="1000" step="500"
                                           value="<?= (int) $m['harga_l'] ?>"
                                           class="w-28 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] tabular-nums">
                                </td>
                                <td class="px-4 py-3.5">
                                    <select name="tersedia" class="w-32 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold">
                                        <option value="1" <?= $aktif ? 'selected' : '' ?>>Tersedia</option>
                                        <option value="0" <?= ! $aktif ? 'selected' : '' ?>>Habis</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3.5">
                                    <button type="submit"
                                            class="min-h-[40px] px-4 py-1.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold">
                                        Simpan
                                    </button>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="row-menu-kosong" class="hidden">
                        <td colspan="6" class="px-4 py-6 text-center text-sm text-[#6B3F1D]">
                            Tidak ada menu yang cocok dengan pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputCari = document.getElementById('cari-menu-admin');
    const rows = document.querySelectorAll('[data-menu-row]');
    const rowKosong = document.getElementById('row-menu-kosong');
    const infoEl = document.getElementById('info-jumlah-menu');
    const total = rows.length;

    if (!inputCari) return;

    inputCari.addEventListener('input', () => {
        const kata = inputCari.value.trim().toLowerCase();
        let tampil = 0;

        rows.forEach((row) => {
            const teks = row.getAttribute('data-cari') || '';
            const cocok = kata === '' || teks.includes(kata);
            row.classList.toggle('hidden', !cocok);
            if (cocok) tampil++;
        });

        if (rowKosong) {
            rowKosong.classList.toggle('hidden', tampil > 0);
        }
        if (infoEl) {
            infoEl.textContent = `Menampilkan ${tampil} dari ${total} menu`;
        }
    });
});
</script>
<?= $this->endSection() ?>
