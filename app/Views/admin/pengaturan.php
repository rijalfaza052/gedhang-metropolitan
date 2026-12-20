<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl space-y-6">
    <div>
        <h1 class="ts-title text-2xl text-[#3B1B0B]">Pengaturan Toko</h1>
        <p class="text-sm text-[#6B3F1D]">Informasi ini tampil di Beranda, Footer, dan Struk Digital.</p>
    </div>

    <form action="<?= site_url('admin/pengaturan') ?>" method="post" class="bg-white border border-[#E8D7B6] rounded-2xl p-6 space-y-4 shadow-sm">
        <?= csrf_field() ?>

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
                class="min-h-[48px] px-7 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm">
            Simpan Pengaturan
        </button>
    </form>
</div>
<?= $this->endSection() ?>
