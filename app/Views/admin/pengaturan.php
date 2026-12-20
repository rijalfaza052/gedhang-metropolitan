<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Pengaturan Toko &amp; Beranda</h1>
        <p class="text-sm text-[#6B3F1D]">Kelola identitas outlet dan teks tampilan utama secara terpisah.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2 lg:items-start">
        <!-- Kartu 1: Identitas & Kontak Outlet -->
        <form action="<?= site_url('admin/pengaturan') ?>" method="post" class="bg-white border border-[#E8D7B6] rounded-2xl p-6 space-y-4 shadow-sm">
            <?= csrf_field() ?>
            <input type="hidden" name="bagian" value="toko">

            <h2 class="text-base font-bold text-[#3B1B0B] border-b border-[#E8D7B6] pb-3">Identitas &amp; Kontak Outlet</h2>

            <div>
                <label for="nama_toko" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Nama Toko</label>
                <input type="text" id="nama_toko" name="nama_toko" required
                       value="<?= esc($pengaturan['nama_toko'] ?? '') ?>"
                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Alamat Outlet</label>
                <textarea id="alamat" name="alamat" rows="2" required
                          class="w-full px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm"><?= esc($pengaturan['alamat'] ?? '') ?></textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="jam_buka" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Jam Operasional</label>
                    <input type="text" id="jam_buka" name="jam_buka" required
                           value="<?= esc($pengaturan['jam_buka'] ?? '') ?>"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm">
                </div>
                <div>
                    <label for="no_wa" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Nomor WhatsApp (628xxx)</label>
                    <input type="text" id="no_wa" name="no_wa" required
                           value="<?= esc($pengaturan['no_wa'] ?? '') ?>"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm tabular-nums">
                </div>
            </div>

            <div>
                <label for="info_aplikasi" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Info Platform Lainnya</label>
                <input type="text" id="info_aplikasi" name="info_aplikasi"
                       value="<?= esc($pengaturan['info_aplikasi'] ?? '') ?>"
                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm">
            </div>

            <button type="submit"
                    class="min-h-[44px] px-6 py-2.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm">
                Simpan Info Outlet
            </button>
        </form>

        <!-- Kartu 2: Teks Hero Halaman Beranda -->
        <form action="<?= site_url('admin/pengaturan') ?>" method="post" class="bg-white border border-[#E8D7B6] rounded-2xl p-6 space-y-4 shadow-sm">
            <?= csrf_field() ?>
            <input type="hidden" name="bagian" value="hero">

            <h2 class="text-base font-bold text-[#881313] border-b border-[#E8D7B6] pb-3">Teks Hero Halaman Beranda</h2>

            <div>
                <label for="hero_judul" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Judul Utama Beranda</label>
                <input type="text" id="hero_judul" name="hero_judul" required maxlength="100"
                       value="<?= esc($pengaturan['hero_judul'] ?? 'Gedhang Metropolitan') ?>"
                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm">
            </div>

            <div>
                <label for="hero_tagline" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Tagline (Subjudul Miring)</label>
                <input type="text" id="hero_tagline" name="hero_tagline" required maxlength="150"
                       value="<?= esc($pengaturan['hero_tagline'] ?? 'Renyah di Luar, 30 Rasa Glaze!') ?>"
                       class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm">
            </div>

            <div>
                <label for="hero_deskripsi" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Deskripsi Singkat Beranda</label>
                <textarea id="hero_deskripsi" name="hero_deskripsi" rows="3" required
                          class="w-full px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm"><?= esc($pengaturan['hero_deskripsi'] ?? 'Nikmati olahan pisang hangat dengan topping melimpah pilihan Box M atau L, bayar lewat QRIS, lalu konfirmasi langsung ke WhatsApp outlet.') ?></textarea>
            </div>

            <button type="submit"
                    class="min-h-[44px] px-6 py-2.5 rounded-full bg-[#3B1B0B] hover:bg-[#5C2E11] text-[#FFF1D6] font-bold text-sm">
                Simpan Teks Beranda
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
