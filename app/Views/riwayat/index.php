<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="ts-title text-[#3B1B0B] dark:text-white" style="font-size: clamp(1.5rem, 3.5vw, 2.25rem);">
                Monitoring Pesanan
            </h1>
            <p class="mt-1 text-sm text-[#6B3F1D] dark:text-white/70">
                Pantau progres status pesananmu secara langsung di perangkat ini.
            </p>
        </div>
        <a href="<?= site_url('menu') ?>"
           class="inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-full border border-[#E8D7B6] dark:border-white/15 bg-white dark:bg-[#2B150A] hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B] text-sm font-semibold text-[#3B1B0B] dark:text-white self-start transition-colors">
            + Pesan Menu Baru
        </a>
    </div>

    <?php if (empty($daftarPesanan)): ?>
        <div class="rounded-2xl border border-[#E8D7B6] dark:border-white/12 bg-white dark:bg-[#2B150A] p-8 sm:p-10 text-center space-y-4">
            <p class="text-lg font-bold text-[#3B1B0B] dark:text-white">Belum ada pesanan yang tersimpan di perangkat ini</p>
            <p class="text-sm text-[#6B3F1D] dark:text-white/70 max-w-md mx-auto">
                Begitu kamu selesai checkout atau pembayaran QRIS, progres pesanan akan muncul otomatis di halaman ini.
            </p>
            <div>
                <a href="<?= site_url('menu') ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors">
                    Jelajahi Menu
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($daftarPesanan as $pesanan): ?>
                <?php
                $tanggalTampil = $pesanan['dibuat_pada'] !== ''
                    ? date('d M Y, H:i', strtotime($pesanan['dibuat_pada'])) . ' WIB'
                    : '-';
                $ringkasanTeks = ! empty($pesanan['ringkasan_item'])
                    ? implode(', ', $pesanan['ringkasan_item'])
                    : 'Pesanan Gedhang Metropolitan';
                ?>
                <article data-order-card="<?= esc($pesanan['kode']) ?>"
                         class="bg-white dark:bg-[#2B150A] border border-[#E8D7B6] dark:border-white/12 rounded-2xl p-4 sm:p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="space-y-2 min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-bold text-sm sm:text-base text-[#3B1B0B] dark:text-white tabular-nums">
                                <?= esc($pesanan['kode']) ?>
                            </span>
                            <span data-order-badge
                                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold transition-colors <?= esc($pesanan['badge_class']) ?>">
                                <?= esc($pesanan['status_label']) ?>
                            </span>
                        </div>

                        <p class="text-xs text-[#6B3F1D] dark:text-white/60 tabular-nums">
                            <?= esc($tanggalTampil) ?>
                        </p>

                        <p class="text-sm font-medium text-[#3B1B0B] dark:text-white leading-snug">
                            <?= esc($ringkasanTeks) ?>
                            <span class="font-bold text-[#881313] dark:text-[#FFC21A] tabular-nums">
                                &bull; Rp<?= number_format((int) $pesanan['total'], 0, ',', '.') ?>
                            </span>
                        </p>

                        <p class="text-xs text-[#6B3F1D] dark:text-white/70">
                            Metode: <strong class="text-[#3B1B0B] dark:text-white"><?= esc($pesanan['metode_label']) ?></strong>
                        </p>

                        <div class="w-full h-1.5 rounded-full bg-[#3B1B0B]/10 dark:bg-white/10 overflow-hidden pt-0">
                            <div data-order-progress
                                 class="h-full rounded-full bg-[#FFC21A] transition-all duration-500"
                                 style="width: <?= (int) ($pesanan['progress'] ?? 20) ?>%;"></div>
                        </div>
                    </div>

                    <div class="shrink-0 sm:pl-3" data-order-action>
                        <?php if ($pesanan['aksi'] === 'bayar'): ?>
                            <a href="<?= site_url('pesanan/' . $pesanan['kode'] . '/bayar') ?>"
                               class="w-full sm:w-auto inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors">
                                Bayar QRIS
                            </a>
                        <?php else: ?>
                            <a href="<?= site_url('struk/' . $pesanan['token_struk']) ?>"
                               class="w-full sm:w-auto inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-full border-2 border-[#3B1B0B]/25 dark:border-white/25 bg-transparent hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B] text-[#3B1B0B] dark:text-white font-bold text-sm transition-colors">
                                Lihat Struk
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($daftarPesanan)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const POLL_URL = <?= json_encode(site_url('monitoring-pesanan/polling')) ?>;
    let hasAktif = <?= ! empty($hasAktif) ? 'true' : 'false' ?>;
    let timer = null;

    const btnBayarClass = 'w-full sm:w-auto inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors';
    const btnStrukClass = 'w-full sm:w-auto inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-full border-2 border-[#3B1B0B]/25 dark:border-white/25 bg-transparent hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B] text-[#3B1B0B] dark:text-white font-bold text-sm transition-colors';

    const updateCard = (item) => {
        const card = document.querySelector(`[data-order-card="${item.kode}"]`);
        if (!card) return;

        const badge = card.querySelector('[data-order-badge]');
        if (badge) {
            badge.textContent = item.status_label;
            badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold transition-colors ${item.badge_class}`;
        }

        const progress = card.querySelector('[data-order-progress]');
        if (progress) {
            progress.style.width = `${Number(item.progress || 0)}%`;
        }

        const actionWrap = card.querySelector('[data-order-action]');
        if (actionWrap) {
            const link = actionWrap.querySelector('a');
            if (link) {
                link.href = item.url_aksi;
                link.textContent = item.label_aksi;
                link.className = item.aksi === 'bayar' ? btnBayarClass : btnStrukClass;
            }
        }
    };

    const stopPolling = () => {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    const pollStatus = async () => {
        if (document.hidden || !hasAktif) return;
        try {
            const res = await fetch(POLL_URL, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!data || !data.ok) return;

            (data.items || []).forEach(updateCard);
            hasAktif = Boolean(data.has_aktif);
            if (!hasAktif) {
                stopPolling();
            }
        } catch (e) {}
    };

    const startPolling = () => {
        if (!hasAktif || timer) return;
        timer = window.setInterval(pollStatus, 15000);
    };

    startPolling();
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && hasAktif) {
            pollStatus();
        }
    });
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
