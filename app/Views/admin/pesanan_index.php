<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="ts-title text-2xl text-[#3B1B0B]">Kelola Pesanan</h1>
            <p class="text-sm text-[#6B3F1D]">Auto-refresh aktif setiap 15 detik untuk memantau pesanan baru masuk.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                    id="btn-toggle-sound"
                    aria-pressed="false"
                    class="min-h-[40px] inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-[#E8D7B6] bg-white hover:bg-[#FFF4C4] text-xs font-bold text-[#3B1B0B] transition-colors">
                Suara: OFF
            </button>
            <button type="button"
                    id="btn-test-sound"
                    class="min-h-[40px] inline-flex items-center px-3.5 py-1.5 rounded-full border border-[#E8D7B6] bg-white hover:bg-[#FFF4C4] text-xs font-semibold text-[#3B1B0B] transition-colors">
                Tes Suara
            </button>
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
        <div id="admin-orders-empty" class="p-6 text-sm text-[#6B3F1D] <?= empty($daftarPesanan) ? '' : 'hidden' ?>">
            Tidak ada pesanan untuk filter ini.
        </div>
        <div id="admin-orders-table-wrap" class="overflow-x-auto <?= empty($daftarPesanan) ? 'hidden' : '' ?>">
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
                <tbody id="admin-orders-tbody" class="divide-y divide-[#E8D7B6]">
                    <?php foreach ($daftarPesanan as $p): ?>
                        <tr>
                            <td class="px-4 py-3 font-bold tabular-nums"><?= esc($p['kode']) ?></td>
                            <td class="px-4 py-3"><?= esc($p['nama_pemesan']) ?></td>
                            <td class="px-4 py-3">Ambil di Tempat</td>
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
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const SOUND_KEY = 'gm_admin_sound_enabled';
    const BASE_TITLE = 'Kelola Pesanan — Admin Gedhang Metropolitan';
    const POLL_URL = <?= json_encode(site_url('admin/pesanan/polling' . ($filterStatus !== '' ? '?status=' . urlencode($filterStatus) : ''))) ?>;
    const seenNewIds = new Set(<?= json_encode($idsBaruAwal ?? []) ?>);
    const btnToggle = document.getElementById('btn-toggle-sound');
    const btnTest = document.getElementById('btn-test-sound');
    const badgeEl = document.getElementById('admin-nav-order-badge');
    const tbody = document.getElementById('admin-orders-tbody');
    const tableWrap = document.getElementById('admin-orders-table-wrap');
    const emptyEl = document.getElementById('admin-orders-empty');

    let soundEnabled = false;
    let audioCtx = null;

    try {
        soundEnabled = localStorage.getItem(SOUND_KEY) === '1';
    } catch (e) {}

    const ensureAudioCtx = () => {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return null;
        if (!audioCtx) audioCtx = new AudioContextClass();
        if (audioCtx.state === 'suspended') audioCtx.resume().catch(() => {});
        return audioCtx;
    };

    const playChime = () => {
        const ctx = ensureAudioCtx();
        if (!ctx) return;

        const now = ctx.currentTime;
        const notes = [880, 1174.66];
        notes.forEach((freq, idx) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, now + idx * 0.14);
            gain.gain.setValueAtTime(0.0001, now + idx * 0.14);
            gain.gain.exponentialRampToValueAtTime(0.18, now + idx * 0.14 + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.14 + 0.35);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now + idx * 0.14);
            osc.stop(now + idx * 0.14 + 0.38);
        });
    };

    const syncSoundBtn = () => {
        if (!btnToggle) return;
        btnToggle.textContent = soundEnabled ? 'Suara: ON' : 'Suara: OFF';
        btnToggle.setAttribute('aria-pressed', String(soundEnabled));
        btnToggle.classList.toggle('bg-[#FFC21A]', soundEnabled);
        btnToggle.classList.toggle('bg-white', !soundEnabled);
    };

    const syncBadgeAndTitle = (count) => {
        const total = Number(count || 0);
        if (badgeEl) {
            badgeEl.textContent = String(total);
            badgeEl.classList.toggle('hidden', total <= 0);
        }
        document.title = total > 0
            ? `(${total}) Pesanan Masuk — Admin Gedhang Metropolitan`
            : BASE_TITLE;
    };

    const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (ch) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    }[ch]));

    const renderRows = (rows) => {
        if (!tbody || !tableWrap || !emptyEl) return;
        if (!Array.isArray(rows) || rows.length === 0) {
            tableWrap.classList.add('hidden');
            emptyEl.classList.remove('hidden');
            tbody.innerHTML = '';
            return;
        }
        emptyEl.classList.add('hidden');
        tableWrap.classList.remove('hidden');
        tbody.innerHTML = rows.map((p) => `
            <tr>
                <td class="px-4 py-3 font-bold tabular-nums">${escapeHtml(p.kode)}</td>
                <td class="px-4 py-3">${escapeHtml(p.nama_pemesan)}</td>
                <td class="px-4 py-3">${escapeHtml(p.pengambilan)}</td>
                <td class="px-4 py-3 font-semibold tabular-nums">Rp${Number(p.total || 0).toLocaleString('id-ID')}</td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FFF4C4] text-[#3B1B0B]">
                        ${escapeHtml(p.status)}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <a href="${escapeHtml(p.url_detail)}" class="font-bold text-[#3B1B0B] underline">Kelola</a>
                </td>
            </tr>
        `).join('');
    };

    const isBusyUI = () => {
        const modalOpen = Boolean(document.querySelector('[role="dialog"]:not(.hidden)'));
        const activeTag = document.activeElement?.tagName;
        const editingForm = activeTag === 'INPUT' || activeTag === 'SELECT' || activeTag === 'TEXTAREA';
        return modalOpen || editingForm;
    };

    const pollOrders = async () => {
        if (document.hidden || isBusyUI()) return;
        try {
            const res = await fetch(POLL_URL, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!data || !data.ok) return;

            syncBadgeAndTitle(data.jumlah_baru);
            renderRows(data.rows);

            let hasNewOrder = false;
            (data.pesanan_baru_ids || []).forEach((id) => {
                if (!seenNewIds.has(id)) {
                    hasNewOrder = true;
                    seenNewIds.add(id);
                }
            });

            if (hasNewOrder && soundEnabled) {
                playChime();
            }
        } catch (e) {}
    };

    if (btnToggle) {
        btnToggle.addEventListener('click', () => {
            soundEnabled = !soundEnabled;
            try { localStorage.setItem(SOUND_KEY, soundEnabled ? '1' : '0'); } catch (e) {}
            if (soundEnabled) ensureAudioCtx();
            syncSoundBtn();
        });
    }

    if (btnTest) {
        btnTest.addEventListener('click', () => {
            playChime();
        });
    }

    syncSoundBtn();
    syncBadgeAndTitle(<?= (int) ($jumlahPesananBaru ?? 0) ?>);
    window.setInterval(pollOrders, 15000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) pollOrders();
    });
});
</script>
<?= $this->endSection() ?>
