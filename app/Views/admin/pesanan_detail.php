<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6 max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="<?= site_url('admin/pesanan') ?>" class="text-xs font-bold text-[#3B1B0B] underline">&larr; Kembali ke Daftar Pesanan</a>
            <h1 class="ts-title text-2xl text-[#3B1B0B] mt-1 tabular-nums"><?= esc($pesanan['kode']) ?></h1>
        </div>
        <a href="<?= site_url('struk/' . $pesanan['token_struk']) ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="min-h-[44px] inline-flex items-center px-5 py-2 rounded-full border-2 border-[#3B1B0B] text-xs sm:text-sm font-bold text-[#3B1B0B] hover:bg-[#3B1B0B] hover:text-[#FFF1D6]">
            Lihat / Cetak Struk
        </a>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <!-- Info & Rincian -->
        <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 space-y-4 shadow-sm">
            <h2 class="font-bold text-base text-[#3B1B0B]">Informasi Pemesan</h2>
            <dl class="text-sm space-y-2">
                <div><dt class="text-xs text-[#6B3F1D]">Nama:</dt><dd class="font-bold"><?= esc($pesanan['nama_pemesan']) ?></dd></div>
                <div><dt class="text-xs text-[#6B3F1D]">Pengambilan:</dt><dd class="font-bold"><?= $pesanan['cara_ambil'] === 'gosend' ? 'Diantar GoSend' : 'Ambil di Tempat' ?></dd></div>
                <?php if (! empty($pesanan['alamat_kirim'])): ?>
                    <div><dt class="text-xs text-[#6B3F1D]">Kontak &amp; Alamat:</dt><dd><?= esc($pesanan['alamat_kirim']) ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-xs text-[#6B3F1D]">Status Saat Ini:</dt><dd class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-bold bg-[#FFF4C4] text-[#3B1B0B]"><?= esc($pesanan['status']) ?></dd></div>
            </dl>

            <h3 class="font-bold text-sm text-[#3B1B0B] pt-2 border-t border-[#E8D7B6]">Item Pesanan</h3>
            <ul class="divide-y divide-[#E8D7B6] text-sm">
                <?php foreach ($detail as $row): ?>
                    <li class="py-2 flex justify-between gap-2">
                        <div>
                            <span><?= (int) $row['jumlah'] ?>x <?= esc($row['nama_produk']) ?> - <?= esc($row['nama_menu']) ?> (<?= esc($row['ukuran']) ?>)</span>
                            <?php if (! empty($row['catatan'])): ?>
                                <p class="text-xs text-[#3B1B0B] font-medium">Catatan: <?= esc($row['catatan']) ?></p>
                            <?php endif; ?>
                        </div>
                        <span class="font-bold tabular-nums shrink-0">Rp<?= number_format((int) $row['subtotal'], 0, ',', '.') ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="flex justify-between font-bold text-base pt-2 border-t border-[#E8D7B6]">
                <span>Total Produk</span>
                <span class="text-[#3B1B0B] tabular-nums">Rp<?= number_format((int) $pesanan['total'], 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- Aksi Admin: Ubah Status (State Machine) & Ongkir -->
        <div class="space-y-6">
            <?php if (! empty($urlWaPembeli) && $pesanan['status'] === 'Selesai'): ?>
                <div class="bg-[#FFF4C4] border border-[#EAB308] rounded-2xl p-5 space-y-3 shadow-sm">
                    <h2 class="font-bold text-base text-[#3B1B0B]">Kabari Pembeli Pesanan Sudah Siap</h2>
                    <p class="text-xs text-[#6B3F1D]">
                        Klik tombol di bawah untuk langsung mengirim pesan WhatsApp ke pembeli bahwa pesanannya sudah selesai/siap.
                    </p>
                    <a href="<?= esc($urlWaPembeli) ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       id="btn-wa-pembeli"
                       class="w-full min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm">
                        Kirim Notifikasi WA ke Pembeli
                    </a>
                </div>
                <?php if (session()->getFlashdata('siap_kirim_wa_pembeli')): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const btn = document.getElementById('btn-wa-pembeli');
                            if (btn) window.open(btn.href, '_blank', 'noopener,noreferrer');
                        });
                    </script>
                <?php endif; ?>
            <?php endif; ?>

            <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 space-y-4 shadow-sm">
                <h2 class="font-bold text-base text-[#3B1B0B]">Perbarui Status Pesanan</h2>
                <?php if (empty($statusTujuan)): ?>
                    <p class="text-sm text-[#6B3F1D]">Pesanan sudah berada di status akhir (<?= esc($pesanan['status']) ?>).</p>
                <?php else: ?>
                    <form action="<?= site_url('admin/pesanan/' . $pesanan['id'] . '/status') ?>" method="post" class="space-y-3">
                        <?= csrf_field() ?>
                        <select name="status" class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm font-semibold">
                            <?php foreach ($statusTujuan as $st): ?>
                                <option value="<?= esc($st) ?>"><?= esc($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit"
                                class="w-full min-h-[44px] px-5 py-2.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm">
                            Simpan Status Baru
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if ($pesanan['cara_ambil'] === 'gosend'): ?>
                <div class="bg-white border border-[#E8D7B6] rounded-2xl p-5 space-y-4 shadow-sm">
                    <h2 class="font-bold text-base text-[#3B1B0B]">Catat Ongkir GoSend</h2>
                    <form action="<?= site_url('admin/pesanan/' . $pesanan['id'] . '/ongkir') ?>" method="post" class="space-y-3">
                        <?= csrf_field() ?>
                        <input type="number"
                               name="ongkir"
                               min="0"
                               value="<?= esc((string) ($pesanan['ongkir'] ?? 0)) ?>"
                               class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm tabular-nums">
                        <button type="submit"
                                class="w-full min-h-[44px] px-5 py-2.5 rounded-full border-2 border-[#3B1B0B] hover:bg-[#3B1B0B] hover:text-[#FFF1D6] font-bold text-sm">
                            Simpan Ongkir
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
