<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin - Gedhang Metropolitan') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/font.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="bg-[#FFF9EC] text-[#3B1B0B] min-h-screen flex flex-col">
    <header class="bg-[#3B1B0B] text-[#FFF1D6] border-b border-[#E8C79B]/20 print:hidden">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="<?= site_url('admin') ?>" class="font-bold text-base sm:text-lg text-[#FFC21A]">
                Admin Gedhang Metropolitan
            </a>

            <?php
            $badgePesananBaru = isset($jumlahPesananBaru)
                ? (int) $jumlahPesananBaru
                : (new \App\Models\PesananModel())->where('status', \App\Models\PesananModel::STATUS_DIBAYAR)->countAllResults();
            ?>
            <nav aria-label="Menu Admin" class="flex flex-wrap items-center gap-2 sm:gap-4 text-xs sm:text-sm font-semibold">
                <a href="<?= site_url('admin') ?>" class="px-2.5 py-2 rounded-lg hover:bg-[#5C2E11]">Dashboard</a>
                <a href="<?= site_url('admin/pesanan') ?>" class="inline-flex items-center gap-1.5 px-2.5 py-2 rounded-lg hover:bg-[#5C2E11]">
                    <span>Pesanan</span>
                    <span id="admin-nav-order-badge"
                          class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-[#881313] text-white text-[11px] font-bold tabular-nums <?= $badgePesananBaru > 0 ? '' : 'hidden' ?>">
                        <?= $badgePesananBaru ?>
                    </span>
                </a>
                <a href="<?= site_url('admin/menu') ?>" class="px-2.5 py-2 rounded-lg hover:bg-[#5C2E11]">Menu</a>
                <a href="<?= site_url('admin/pengaturan') ?>" class="px-2.5 py-2 rounded-lg hover:bg-[#5C2E11]">Pengaturan</a>
                <a href="<?= site_url('admin/laporan') ?>" class="px-2.5 py-2 rounded-lg hover:bg-[#5C2E11]">Laporan</a>

                <form action="<?= site_url('admin/logout') ?>" method="post" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit"
                            class="min-h-[38px] px-3.5 py-1.5 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] text-xs font-bold">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        <?php if (session()->getFlashdata('sukses')): ?>
            <div role="status" class="mb-6 rounded-xl border border-[#EAB308] bg-[#FFF4C4] text-[#3B1B0B] px-4 py-3 text-sm font-semibold">
                <?= esc((string) session()->getFlashdata('sukses')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div role="alert" class="mb-6 rounded-xl bg-[#3B1B0B] text-[#FFF9EC] px-4 py-3 text-sm font-semibold">
                <?= esc((string) session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Modal Konfirmasi CRUD Admin (Global, Tanpa window.confirm) -->
    <div id="admin-confirm-modal"
         class="hidden fixed inset-0 z-[95] items-center justify-center p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="admin-confirm-title">
        <div data-admin-confirm-close class="absolute inset-0 bg-[#1E0E06]/70 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-sm rounded-2xl border border-[#E8D7B6] dark:border-white/12 bg-white dark:bg-[#2B150A] p-5 sm:p-6 shadow-2xl space-y-4">
            <div class="flex items-start justify-between gap-3">
                <h2 id="admin-confirm-title" class="text-base sm:text-lg font-bold text-[#3B1B0B] dark:text-white">
                    Konfirmasi
                </h2>
                <button type="button"
                        data-admin-confirm-close
                        aria-label="Tutup konfirmasi"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-full text-xl leading-none text-[#6B3F1D] dark:text-white/70 hover:bg-[#FFF9EC] dark:hover:bg-[#3B1B0B]">
                    &times;
                </button>
            </div>
            <p id="admin-confirm-message" class="text-sm text-[#6B3F1D] dark:text-white/80 leading-relaxed">
                Lanjutkan tindakan ini?
            </p>
            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <button type="button"
                        data-admin-confirm-close
                        class="min-h-[44px] px-4 py-2 rounded-full border border-[#E8D7B6] dark:border-white/20 bg-[#FFF9EC] dark:bg-[#1E0E06] hover:bg-[#FFF4C4] dark:hover:bg-[#3B1B0B] text-sm font-bold text-[#3B1B0B] dark:text-white transition-colors">
                    Batal
                </button>
                <button type="button"
                        id="admin-confirm-ok"
                        class="min-h-[44px] px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-sm font-bold text-[#3B1B0B] transition-colors">
                    Ya, Simpan
                </button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('admin-confirm-modal');
        const titleEl = document.getElementById('admin-confirm-title');
        const msgEl = document.getElementById('admin-confirm-message');
        const okBtn = document.getElementById('admin-confirm-ok');
        if (!modal || !titleEl || !msgEl || !okBtn) return;

        let pendingForm = null;

        const closeModal = () => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            pendingForm = null;
        };

        const openModal = (form) => {
            titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi';
            msgEl.textContent = form.getAttribute('data-confirm-message') || 'Lanjutkan tindakan ini?';
            okBtn.textContent = form.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';

            const isDanger = form.getAttribute('data-confirm-variant') === 'danger';
            okBtn.className = isDanger
                ? 'min-h-[44px] px-4 py-2 rounded-full bg-rose-600 hover:bg-rose-700 text-sm font-bold text-white transition-colors'
                : 'min-h-[44px] px-4 py-2 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-sm font-bold text-[#3B1B0B] transition-colors';

            pendingForm = form;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            okBtn.focus();
        };

        modal.querySelectorAll('[data-admin-confirm-close]').forEach((el) => {
            el.addEventListener('click', closeModal);
        });

        okBtn.addEventListener('click', () => {
            const form = pendingForm;
            closeModal();
            if (form) {
                HTMLFormElement.prototype.submit.call(form);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-message')) return;
            event.preventDefault();
            openModal(form);
        });
    });
    </script>
</body>
</html>