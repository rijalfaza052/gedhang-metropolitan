<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$sudahDibayar = ! in_array($pesanan['status'], [
    \App\Models\PesananModel::STATUS_MENUNGGU,
    \App\Models\PesananModel::STATUS_BATAL,
], true);
?>
<section class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-sm">
        <div class="bg-[#FFF9EC] border-b border-[#E8D7B6] px-5 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#881313]">Pembayaran QRIS</p>
                <h1 class="ts-title text-xl sm:text-2xl text-[#3B1B0B] tabular-nums"><?= esc($pesanan['kode']) ?></h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold <?= $sudahDibayar ? 'bg-[#16A34A] text-white' : 'bg-[#3B1B0B] text-[#FFF1D6]' ?>">
                <?= $sudahDibayar ? 'Sudah Dibayar' : esc($pesanan['status']) ?>
            </span>
        </div>

        <div class="p-5 sm:p-6 space-y-6">
            <div class="grid gap-3 sm:grid-cols-2 text-sm bg-[#FFF9EC] border border-[#E8D7B6] rounded-xl p-4">
                <div>
                    <p class="text-xs text-[#6B3F1D]">Nama Pemesan</p>
                    <p class="font-bold text-[#3B1B0B]"><?= esc($pesanan['nama_pemesan']) ?></p>
                </div>
                <div>
                    <p class="text-xs text-[#6B3F1D]">Pengambilan</p>
                    <p class="font-bold text-[#3B1B0B]"><?= $pesanan['cara_ambil'] === 'gosend' ? 'Diantar GoSend' : 'Ambil di Tempat' ?></p>
                </div>
            </div>

            <div class="space-y-2">
                <h2 class="text-sm font-bold text-[#3B1B0B]">Rincian Menu</h2>
                <ul class="divide-y divide-[#E8D7B6] border-y border-[#E8D7B6] text-sm">
                    <?php foreach ($detail as $row): ?>
                        <li class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-[#3B1B0B]">
                                    <?= esc($row['nama_produk']) ?> - <?= esc($row['nama_menu']) ?> (Box <?= esc($row['ukuran']) ?>)
                                </p>
                                <p class="text-xs text-[#6B3F1D] tabular-nums">
                                    <?= (int) $row['jumlah'] ?> x Rp<?= number_format((int) $row['harga_satuan'], 0, ',', '.') ?>
                                </p>
                            </div>
                            <p class="font-bold text-[#3B1B0B] tabular-nums">
                                Rp<?= number_format((int) $row['subtotal'], 0, ',', '.') ?>
                            </p>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="flex items-center justify-between pt-2 text-base font-bold text-[#3B1B0B]">
                    <span>Total Bayar</span>
                    <span class="text-xl text-[#881313] tabular-nums">Rp<?= number_format((int) $pesanan['total'], 0, ',', '.') ?></span>
                </div>
            </div>

            <?php if (! empty($midtransError)): ?>
                <div class="rounded-xl bg-[#881313] text-white p-4 text-sm">
                    <?= esc($midtransError) ?>
                </div>
            <?php endif; ?>

            <?php if ($sudahDibayar): ?>
                <a href="<?= site_url('struk/' . $pesanan['token_struk']) ?>"
                   class="w-full min-h-[48px] inline-flex items-center justify-center px-6 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-base transition-colors">
                    Buka Struk
                </a>
            <?php elseif (! empty($snapToken)): ?>
                <div class="space-y-3">
                    <button type="button"
                            id="btn-bayar-qris"
                            class="w-full min-h-[48px] px-6 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-base transition-colors">
                        Bayar Sekarang (QRIS)
                    </button>
                    <p id="pesan-status-bayar" class="text-xs text-center text-[#6B3F1D]">
                        Selesaikan pembayaran melalui popup QRIS.
                    </p>
                </div>
            <?php else: ?>
                <button type="button"
                        onclick="window.location.reload()"
                        class="w-full min-h-[48px] inline-flex items-center justify-center px-6 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-base transition-colors">
                    Muat Ulang Pembayaran QRIS
                </button>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($snapToken)): ?>
    <script src="<?= esc($snapJsUrl) ?>" data-client-key="<?= esc($midtransClientKey) ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnBayar = document.getElementById('btn-bayar-qris');
            const infoEl = document.getElementById('pesan-status-bayar');
            const snapToken = <?= json_encode($snapToken) ?>;
            const urlStruk = <?= json_encode(site_url('struk/' . $pesanan['token_struk'])) ?>;
            const urlStatus = <?= json_encode(site_url('pesanan/' . $pesanan['kode'] . '/status')) ?>;
            let timerPolling = null;

            const mulaiPollingStatus = () => {
                if (timerPolling) return;
                timerPolling = setInterval(async () => {
                    try {
                        const res = await fetch(urlStatus);
                        const data = await res.json();
                        if (data && data.lunas) {
                            clearInterval(timerPolling);
                            window.location.href = data.url_struk || urlStruk;
                        }
                    } catch (e) {}
                }, 4000);
            };

            const bukaSnap = () => {
                if (typeof window.snap === 'undefined') return;
                window.snap.pay(snapToken, {
                    onSuccess: () => {
                        window.location.href = urlStruk;
                    },
                    onPending: () => {
                        if (infoEl) infoEl.textContent = 'Menunggu konfirmasi pembayaran QRIS...';
                        mulaiPollingStatus();
                    },
                    onError: () => {
                        if (infoEl) infoEl.textContent = 'Pembayaran gagal. Silakan klik tombol untuk mencoba lagi.';
                    },
                    onClose: () => {
                        if (btnBayar) btnBayar.textContent = 'Bayar Lagi (QRIS)';
                        mulaiPollingStatus();
                    }
                });
            };

            if (btnBayar) {
                btnBayar.addEventListener('click', bukaSnap);
            }
        });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>