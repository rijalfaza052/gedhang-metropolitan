<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Kelola Olahan &amp; 30 Varian Menu</h1>
        <p class="text-sm text-[#6B3F1D]">Atur ketersediaan Pisang Nugget / Pisang Lumpia, tambah menu baru, ganti foto, dan ubah harga Box M/L.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2 lg:items-start">
        <!-- Kelola Jenis Olahan -->
        <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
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

        <!-- Tambah Menu Baru -->
        <form action="<?= site_url('admin/menu/tambah') ?>"
              method="post"
              enctype="multipart/form-data"
              class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
            <?= csrf_field() ?>
            <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-5 py-3">
                <h2 class="font-bold text-sm text-[#3B1B0B]">Tambah Menu Baru</h2>
            </div>
            <div class="p-5 space-y-4">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="tambah-kelompok" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Kelompok</label>
                        <select id="tambah-kelompok" name="kelompok" required
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold">
                            <?php foreach ($kelompokList as $klp): ?>
                                <option value="<?= esc($klp) ?>"><?= esc($klp) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="tambah-nama" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Nama Varian</label>
                        <input type="text" id="tambah-nama" name="nama" required maxlength="80" placeholder="Contoh: Choco Hazel"
                               class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs">
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div>
                        <label for="tambah-harga-m" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Harga M</label>
                        <input type="number" id="tambah-harga-m" name="harga_m" required min="1000" step="500" value="20000"
                               class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs tabular-nums">
                    </div>
                    <div>
                        <label for="tambah-harga-l" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Harga L</label>
                        <input type="number" id="tambah-harga-l" name="harga_l" required min="1000" step="500" value="30000"
                               class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs tabular-nums">
                    </div>
                    <div>
                        <label for="tambah-tersedia" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Status</label>
                        <select id="tambah-tersedia" name="tersedia"
                                class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold">
                            <option value="1">Tersedia</option>
                            <option value="0">Habis</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <img id="preview-tambah-foto"
                         src="<?= base_url('assets/images/menu/choco.jpeg') ?>"
                         alt="Preview foto menu baru"
                         class="w-16 h-16 rounded-xl object-cover border border-[#E8D7B6] bg-[#FFF9EC] shrink-0">
                    <div class="flex-1 min-w-[200px]">
                        <label for="tambah-foto" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Foto Menu (JPG/PNG, maks 5 MB)</label>
                        <input type="file"
                               id="tambah-foto"
                               name="foto"
                               accept="image/jpeg, image/png"
                               data-preview-target="preview-tambah-foto"
                               class="block w-full text-xs text-[#6B3F1D] file:mr-3 file:py-2 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#FFF4C4] file:text-[#3B1B0B] hover:file:bg-[#FFC21A]">
                    </div>
                </div>

                <button type="submit"
                        class="min-h-[42px] px-6 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold">
                    + Tambah Menu
                </button>
            </div>
        </form>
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
                        <th class="px-4 py-3">Foto &amp; Ganti</th>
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
                        <?php
                        $aktif  = ($m['tersedia'] === 't' || $m['tersedia'] === true || $m['tersedia'] === 'true');
                        $formId = 'form-menu-' . $m['id'];
                        $prevId = 'preview-menu-' . $m['id'];
                        ?>
                        <tr data-menu-row data-cari="<?= esc(strtolower($m['kelompok'] . ' ' . $m['nama'])) ?>">
                            <td class="px-4 py-3.5">
                                <form id="<?= esc($formId) ?>"
                                      action="<?= site_url('admin/menu/' . $m['id']) ?>"
                                      method="post"
                                      enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                </form>
                                <div class="flex items-center gap-3">
                                    <img id="<?= esc($prevId) ?>"
                                         src="<?= base_url($m['foto_path']) ?>"
                                         alt="<?= esc($m['nama']) ?>"
                                         width="56"
                                         height="56"
                                         class="w-14 h-14 rounded-xl object-cover border border-[#E8D7B6] bg-[#FFF9EC] shrink-0">
                                    <input type="file"
                                           form="<?= esc($formId) ?>"
                                           name="foto"
                                           accept="image/jpeg, image/png"
                                           aria-label="Ganti foto <?= esc($m['nama']) ?>"
                                           data-preview-target="<?= esc($prevId) ?>"
                                           class="w-40 text-[11px] text-[#6B3F1D] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#FFF4C4] file:text-[#3B1B0B] hover:file:bg-[#FFC21A]">
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-[#3B1B0B]"><?= esc($m['kelompok']) ?></td>
                            <td class="px-4 py-3.5 font-bold"><?= esc($m['nama']) ?></td>
                            <td class="px-4 py-3.5">
                                <input type="number" form="<?= esc($formId) ?>" name="harga_m" min="1000" step="500"
                                       value="<?= (int) $m['harga_m'] ?>"
                                       class="w-28 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] tabular-nums">
                            </td>
                            <td class="px-4 py-3.5">
                                <input type="number" form="<?= esc($formId) ?>" name="harga_l" min="1000" step="500"
                                       value="<?= (int) $m['harga_l'] ?>"
                                       class="w-28 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] tabular-nums">
                            </td>
                            <td class="px-4 py-3.5">
                                <select form="<?= esc($formId) ?>" name="tersedia" class="w-32 min-h-[40px] px-2.5 py-1 rounded-lg border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold">
                                    <option value="1" <?= $aktif ? 'selected' : '' ?>>Tersedia</option>
                                    <option value="0" <?= ! $aktif ? 'selected' : '' ?>>Habis</option>
                                </select>
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="submit"
                                        form="<?= esc($formId) ?>"
                                        class="min-h-[40px] px-4 py-1.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold">
                                    Simpan
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="row-menu-kosong" class="hidden">
                        <td colspan="7" class="px-4 py-6 text-center text-sm text-[#6B3F1D]">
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

    if (inputCari) {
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
    }

    // Preview otomatis saat admin memilih foto baru (JPG/PNG)
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            const targetId = input.getAttribute('data-preview-target');
            const img = targetId ? document.getElementById(targetId) : null;
            if (!file || !img) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                if (e.target && typeof e.target.result === 'string') {
                    img.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    });
});
</script>
<?= $this->endSection() ?>
