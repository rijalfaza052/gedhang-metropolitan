<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Kelola Olahan &amp; 30 Varian Menu</h1>
        <p class="text-sm text-[#6B3F1D]">Atur ketersediaan Pisang Nugget / Pisang Lumpia, tambah menu baru, ganti foto, dan ubah harga Box M/L.</p>
    </div>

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

    <!-- Search Bar & Tombol Tambah Menu -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="relative w-full sm:max-w-sm">
            <label for="cari-menu-admin" class="sr-only">Cari varian menu</label>
            <input type="search"
                   id="cari-menu-admin"
                   placeholder="Cari menu (contoh: C, Choco, Matcha...)"
                   class="w-full min-h-[44px] px-4 py-2 rounded-full border border-[#E8D7B6] bg-white text-sm text-[#3B1B0B] placeholder:text-[#6B3F1D]/70 focus:outline-2 focus:outline-[#3B1B0B]">
        </div>
        <div class="flex items-center gap-3 sm:gap-4">
            <p id="info-jumlah-menu" class="text-xs font-semibold text-[#6B3F1D] tabular-nums whitespace-nowrap">
                Menampilkan <?= count($semuaMenu) ?> dari <?= count($semuaMenu) ?> menu
            </p>
            <button type="button"
                    id="btn-buka-modal-tambah"
                    class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors whitespace-nowrap">
                <span>+ Tambah Menu</span>
            </button>
        </div>
    </div>

    <!-- Tabel Daftar Menu (Read-Only) -->
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FFF4C4] text-xs uppercase text-[#3B1B0B] border-b border-[#E8D7B6]">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Kelompok</th>
                        <th class="px-4 py-3">Nama Varian</th>
                        <th class="px-4 py-3">Harga M</th>
                        <th class="px-4 py-3">Harga L</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 min-w-[150px]">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-menu-admin" class="divide-y divide-[#E8D7B6]">
                    <?php foreach ($semuaMenu as $m): ?>
                        <?php $aktif = ($m['tersedia'] === 't' || $m['tersedia'] === true || $m['tersedia'] === 'true'); ?>
                        <tr data-menu-row data-menu-id="<?= (int) $m['id'] ?>" data-cari="<?= esc(strtolower($m['kelompok'] . ' ' . $m['nama'])) ?>">
                            <td class="px-4 py-3.5">
                                <img src="<?= base_url($m['foto_path']) ?>"
                                     alt="<?= esc($m['nama']) ?>"
                                     width="40"
                                     height="40"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-10 h-10 rounded-lg object-cover border border-[#E8D7B6] bg-[#FFF9EC]">
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-[#3B1B0B]"><?= esc($m['kelompok']) ?></td>
                            <td class="px-4 py-3.5 font-bold text-[#3B1B0B]"><?= esc($m['nama']) ?></td>
                            <td class="px-4 py-3.5 text-[#6B3F1D] tabular-nums">Rp<?= number_format((int) $m['harga_m'], 0, ',', '.') ?></td>
                            <td class="px-4 py-3.5 text-[#6B3F1D] tabular-nums">Rp<?= number_format((int) $m['harga_l'], 0, ',', '.') ?></td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center min-h-[32px] px-2.5 py-1 rounded-full text-xs font-bold <?= $aktif ? 'bg-[#16A34A]/15 text-[#16A34A]' : 'bg-[#EF4444]/15 text-[#EF4444]' ?>">
                                    <?= $aktif ? 'Tersedia' : 'Habis' ?>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 min-w-[150px] bg-white">
                                <div class="flex flex-col gap-2 w-full">
                                    <button type="button"
                                            data-btn-edit="<?= (int) $m['id'] ?>"
                                            data-kelompok="<?= esc($m['kelompok']) ?>"
                                            data-nama="<?= esc($m['nama']) ?>"
                                            data-harga-m="<?= (int) $m['harga_m'] ?>"
                                            data-harga-l="<?= (int) $m['harga_l'] ?>"
                                            data-tersedia="<?= $aktif ? '1' : '0' ?>"
                                            data-foto="<?= base_url($m['foto_path']) ?>"
                                            class="inline-flex items-center justify-center min-h-[38px] px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold transition-colors w-full"
                                            style="display: flex !important;">
                                        Edit
                                    </button>
                                    <button type="button"
                                            data-btn-hapus="<?= (int) $m['id'] ?>"
                                            data-menu-nama="<?= esc($m['nama']) ?>"
                                            class="inline-flex items-center justify-center min-h-[38px] px-4 py-2 rounded-full bg-[#DC2626] hover:bg-[#DC2626] text-white text-xs font-bold transition-colors w-full"
                                            style="display: flex !important; background-color: #DC2626 !important;">
                                        Hapus
                                    </button>
                                </div>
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

<!-- Modal Tambah Menu -->
<div id="modal-tambah-menu"
     class="hidden fixed inset-0 z-[80] flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-tambah-judul">
    <div class="absolute inset-0 bg-[#1E0E06]/70 backdrop-blur-md" data-modal-backdrop></div>
    <div class="relative w-full max-w-md bg-white rounded-2xl border border-[#E8D7B6] p-6 sm:p-7 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between gap-3 mb-5">
            <h2 id="modal-tambah-judul" class="ts-title text-lg text-[#3B1B0B]">Tambah Menu Baru</h2>
            <button type="button" data-modal-close class="text-2xl text-[#6B3F1D] hover:text-[#3B1B0B]">×</button>
        </div>

        <form id="form-modal-tambah"
              action="<?= site_url('admin/menu/tambah') ?>"
              method="post"
              enctype="multipart/form-data"
              data-confirm-title="Tambah Menu Baru"
              data-confirm-message="Buat menu baru dengan data ini?"
              data-confirm-ok="Ya, Buat"
              data-confirm-variant="primary"
              class="space-y-4">
            <?= csrf_field() ?>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="modal-tambah-kelompok" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Kelompok *</label>
                    <select id="modal-tambah-kelompok" name="kelompok" required
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold text-[#3B1B0B]">
                        <?php foreach ($kelompokList as $klp): ?>
                            <option value="<?= esc($klp) ?>"><?= esc($klp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="modal-tambah-nama" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Nama Varian *</label>
                    <input type="text" id="modal-tambah-nama" name="nama" required maxlength="80" placeholder="Contoh: Choco Cheese"
                           class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B]">
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="modal-tambah-harga-m" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Harga M *</label>
                    <input type="number" id="modal-tambah-harga-m" name="harga_m" required min="1000" step="500" placeholder="Contoh: 20000"
                           class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B] tabular-nums">
                </div>
                <div>
                    <label for="modal-tambah-harga-l" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Harga L *</label>
                    <input type="number" id="modal-tambah-harga-l" name="harga_l" required min="1000" step="500" placeholder="Contoh: 30000"
                           class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B] tabular-nums">
                </div>
            </div>

            <div>
                <label for="modal-tambah-status" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Status</label>
                <select id="modal-tambah-status" name="tersedia"
                        class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold text-[#3B1B0B]">
                    <option value="1">Tersedia</option>
                    <option value="0">Habis</option>
                </select>
            </div>

            <div class="space-y-3 p-4 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC]">
                <div class="flex items-center gap-3">
                    <img id="modal-tambah-preview" src="<?= base_url('assets/images/menu/choco.webp') ?>" alt="Preview"
                         class="w-16 h-16 rounded-lg object-cover border border-[#E8D7B6] bg-white shrink-0">
                    <div class="flex-1 min-w-0">
                        <label for="modal-tambah-foto" class="block text-xs font-semibold text-[#3B1B0B] mb-2">Foto Menu (JPG/PNG/WebP, maks 5 MB)</label>
                        <input type="file" id="modal-tambah-foto" name="foto" accept="image/jpeg, image/png, image/webp" data-preview-target="modal-tambah-preview"
                               class="text-[11px] text-[#6B3F1D] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#FFF4C4] file:text-[#3B1B0B] hover:file:bg-[#FFC21A]">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" data-modal-close class="flex-1 min-h-[42px] px-4 py-2 rounded-full border-2 border-[#3B1B0B]/20 bg-[#FFF9EC] hover:bg-[#FFF4C4] text-sm font-bold text-[#3B1B0B] transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 min-h-[42px] px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-sm font-bold text-[#3B1B0B] transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Menu -->
<div id="modal-edit-menu"
     class="hidden fixed inset-0 z-[80] flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-edit-judul">
    <div class="absolute inset-0 bg-[#1E0E06]/70 backdrop-blur-md" data-modal-backdrop></div>
    <div class="relative w-full max-w-md bg-white rounded-2xl border border-[#E8D7B6] p-6 sm:p-7 shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between gap-3 mb-5">
            <h2 id="modal-edit-judul" class="ts-title text-lg text-[#3B1B0B]">Edit Menu</h2>
            <button type="button" data-modal-close class="text-2xl text-[#6B3F1D] hover:text-[#3B1B0B]">×</button>
        </div>

        <form id="form-modal-edit"
              method="post"
              enctype="multipart/form-data"
              data-confirm-title="Simpan Perubahan Menu"
              data-confirm-message="Simpan perubahan menu ini?"
              data-confirm-ok="Ya, Simpan"
              data-confirm-variant="primary"
              class="space-y-4">
            <?= csrf_field() ?>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="modal-edit-kelompok" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Kelompok *</label>
                    <select id="modal-edit-kelompok" name="kelompok" required
                            class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold text-[#3B1B0B]">
                        <?php foreach ($kelompokList as $klp): ?>
                            <option value="<?= esc($klp) ?>"><?= esc($klp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="modal-edit-nama" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Nama Varian *</label>
                    <input type="text" id="modal-edit-nama" name="nama" required maxlength="80" placeholder="Nama varian"
                           class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B]">
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="modal-edit-harga-m" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Harga M *</label>
                    <input type="number" id="modal-edit-harga-m" name="harga_m" required min="1000" step="500"
                           class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B] tabular-nums">
                </div>
                <div>
                    <label for="modal-edit-harga-l" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Harga L *</label>
                    <input type="number" id="modal-edit-harga-l" name="harga_l" required min="1000" step="500"
                           class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs text-[#3B1B0B] tabular-nums">
                </div>
            </div>

            <div>
                <label for="modal-edit-status" class="block text-xs font-semibold text-[#3B1B0B] mb-1">Status</label>
                <select id="modal-edit-status" name="tersedia"
                        class="w-full min-h-[42px] px-3 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-xs font-semibold text-[#3B1B0B]">
                    <option value="1">Tersedia</option>
                    <option value="0">Habis</option>
                </select>
            </div>

            <div class="space-y-3 p-4 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC]">
                <div class="flex items-center gap-3">
                    <img id="modal-edit-preview" src="" alt="Preview"
                         class="w-16 h-16 rounded-lg object-cover border border-[#E8D7B6] bg-white shrink-0">
                    <div class="flex-1 min-w-0">
                        <label for="modal-edit-foto" class="block text-xs font-semibold text-[#3B1B0B] mb-2">Ganti Foto (JPG/PNG/WebP, maks 5 MB)</label>
                        <input type="file" id="modal-edit-foto" name="foto" accept="image/jpeg, image/png, image/webp" data-preview-target="modal-edit-preview"
                               class="text-[11px] text-[#6B3F1D] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-full file:border-0 file:text-[11px] file:font-bold file:bg-[#FFF4C4] file:text-[#3B1B0B] hover:file:bg-[#FFC21A]">
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" data-modal-close class="flex-1 min-h-[42px] px-4 py-2 rounded-full border-2 border-[#3B1B0B]/20 bg-[#FFF9EC] hover:bg-[#FFF4C4] text-sm font-bold text-[#3B1B0B] transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 min-h-[42px] px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-sm font-bold text-[#3B1B0B] transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="modal-hapus-menu"
     class="hidden fixed inset-0"
     style="z-index: 9997;"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-hapus-judul">
    <!-- Overlay / Backdrop -->
    <div class="absolute inset-0" 
         style="position: fixed; inset: 0; z-index: 9998; background: rgba(30, 14, 6, 0.70); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);" 
         data-modal-backdrop></div>
    
    <!-- Wrapper untuk centering modal -->
    <div style="position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 16px; pointer-events: none;">
        <!-- Kotak Modal -->
        <div style="pointer-events: auto; width: 90%; max-width: 380px !important; margin: 0 auto; padding: 24px; border-radius: 16px; background-color: #FFF9EC !important; border: 1px solid #E8D7B6; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1); filter: none !important; backdrop-filter: none !important; opacity: 1 !important; position: relative; z-index: 10000;">
            <!-- Icon Warning - Hanya warna merah -->
            <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                <svg style="width: 24px; height: 24px; color: #B91C1C;" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
            </div>

            <h2 id="modal-hapus-judul" style="font-size: 16px; font-weight: 700; color: #3B1B0B; text-align: center; margin-bottom: 8px; opacity: 1 !important;">
                Hapus Menu
            </h2>
            <p style="font-size: 14px; color: #3B1B0B; text-align: center; margin-bottom: 4px; opacity: 1 !important;">
                Hapus varian "<span id="modal-hapus-nama-menu" style="font-weight: 600;"></span>"?
            </p>
            <p style="font-size: 12px; color: #6B3F1D; opacity: 1 !important; text-align: center; margin-bottom: 24px;">
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="form-modal-hapus" method="post" style="display: flex; justify-content: center; gap: 12px; width: 100%;">
                <?= csrf_field() ?>
                <button type="button" 
                        data-modal-close 
                        style="flex: 1; min-width: 110px; min-height: 36px; padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 9999px; border: 1px solid #E8D7B6; background-color: #FFF9EC; color: #3B1B0B; font-size: 14px; font-weight: 600; cursor: pointer; transition: background-color 0.2s; opacity: 1 !important;"
                        onmouseover="this.style.backgroundColor='#FFF4C4'"
                        onmouseout="this.style.backgroundColor='#FFF9EC'">
                    Batal
                </button>
                <button type="submit"
                        style="flex: 1; min-width: 110px; min-height: 36px; padding-left: 16px; padding-right: 16px; padding-top: 8px; padding-bottom: 8px; border-radius: 9999px; background-color: #B91C1C; color: #ffffff; font-size: 14px; font-weight: 700; cursor: pointer; transition: background-color 0.2s; display: flex; align-items: center; justify-content: center; gap: 6px; opacity: 1 !important; border: none;"
                        onmouseover="this.style.backgroundColor='#991B1B'"
                        onmouseout="this.style.backgroundColor='#B91C1C'">
                    <svg style="width: 16px; height: 16px; opacity: 1 !important;" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                    </svg>
                    <span>Hapus</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // ===== PENCARIAN =====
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

    // ===== PREVIEW IMAGE =====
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

    // ===== MODAL FUNCTIONALITY =====
    const modals = {
        tambah: document.getElementById('modal-tambah-menu'),
        edit: document.getElementById('modal-edit-menu'),
        hapus: document.getElementById('modal-hapus-menu'),
    };

    const closeAllModals = () => {
        Object.values(modals).forEach(modal => {
            if (modal) modal.classList.add('hidden');
        });
        // Kembalikan scroll halaman
        document.body.style.overflow = '';
    };

    const openModal = (modalKey) => {
        closeAllModals();
        if (modals[modalKey]) {
            modals[modalKey].classList.remove('hidden');
            // Kunci scroll halaman saat modal buka
            document.body.style.overflow = 'hidden';
        }
    };

    // Close modal on backdrop click
    Object.values(modals).forEach(modal => {
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal || e.target.getAttribute('data-modal-backdrop') === '') {
                    closeAllModals();
                }
            });
        }
    });

    // Close modal on button click
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', closeAllModals);
    });

    // Close on ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllModals();
    });

    // Cegah space scroll saat modal terbuka
    document.addEventListener('keydown', (e) => {
        const anyModalOpen = Object.values(modals).some(m => m && !m.classList.contains('hidden'));
        if (anyModalOpen && e.key === ' ' && e.target === document.body) {
            e.preventDefault();
        }
    });

    // ===== TOMBOL TAMBAH MENU =====
    const btnBukaTambah = document.getElementById('btn-buka-modal-tambah');
    if (btnBukaTambah) {
        btnBukaTambah.addEventListener('click', () => {
            openModal('tambah');
            document.getElementById('form-modal-tambah').reset();
        });
    }

    // ===== TOMBOL EDIT & HAPUS (dengan Event Delegation) =====
    // Setup event listeners dengan delegasi untuk handle dynamic buttons
    document.addEventListener('click', (e) => {
        // EDIT BUTTON
        if (e.target.closest('[data-btn-edit]')) {
            const btn = e.target.closest('[data-btn-edit]');
            const menuId = parseInt(btn.getAttribute('data-btn-edit'), 10);
            
            // Ambil data langsung dari data attributes (nilai murni dari database)
            const kelompok = btn.getAttribute('data-kelompok') || '';
            const nama = btn.getAttribute('data-nama') || '';
            const hargaM = btn.getAttribute('data-harga-m') || '';
            const hargaL = btn.getAttribute('data-harga-l') || '';
            const status = btn.getAttribute('data-tersedia') || '1';
            const fotoSrc = btn.getAttribute('data-foto') || '';

            // Isi form edit dengan nilai murni (integer)
            document.getElementById('modal-edit-kelompok').value = kelompok;
            document.getElementById('modal-edit-nama').value = nama;
            document.getElementById('modal-edit-harga-m').value = hargaM;
            document.getElementById('modal-edit-harga-l').value = hargaL;
            document.getElementById('modal-edit-status').value = status;
            document.getElementById('modal-edit-preview').src = fotoSrc;

            // Set form action
            const formEdit = document.getElementById('form-modal-edit');
            formEdit.action = `<?= site_url('admin/menu/') ?>${menuId}`;

            openModal('edit');
        }

        // HAPUS BUTTON
        if (e.target.closest('[data-btn-hapus]')) {
            const btn = e.target.closest('[data-btn-hapus]');
            const menuId = parseInt(btn.getAttribute('data-btn-hapus'), 10);
            const menuNama = btn.getAttribute('data-menu-nama') || 'menu';

            // Set nama menu di modal
            document.getElementById('modal-hapus-nama-menu').textContent = menuNama;

            const formHapus = document.getElementById('form-modal-hapus');
            formHapus.action = `<?= site_url('admin/menu/hapus/') ?>${menuId}`;
            formHapus.method = 'POST';

            openModal('hapus');
        }
    });

    // Utility function untuk escape HTML
    const escapeHtml = (text) => {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    };
});
</script>
<?= $this->endSection() ?>
