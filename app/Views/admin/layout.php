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
</body>
</html>