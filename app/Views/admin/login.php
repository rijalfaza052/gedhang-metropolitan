<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Gedhang Metropolitan</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/font.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="bg-[#46210B] text-[#3B1B0B] min-h-screen flex items-center justify-center px-4 py-10">
    <main class="w-full max-w-md bg-white border border-[#E8D7B6] rounded-2xl overflow-hidden shadow-xl">
        <div class="bg-[#FFF4C4] border-b border-[#E8D7B6] px-6 py-5 flex items-center gap-4">
            <img src="<?= base_url('assets/images/logo.jpeg') ?>"
                 alt="Logo Gedhang Metropolitan"
                 width="48"
                 height="48"
                 class="w-12 h-12 rounded-full object-cover ring-2 ring-[#FFC21A] shrink-0">
            <div>
                <h1 class="ts-title text-lg text-[#3B1B0B]">Panel Admin</h1>
                <p class="text-xs text-[#6B3F1D]">Gedhang Metropolitan</p>
            </div>
        </div>

        <div class="p-6 space-y-4">
            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="rounded-xl bg-[#3B1B0B] text-[#FFF9EC] px-4 py-3 text-sm font-semibold">
                    <?= esc((string) session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('sukses')): ?>
                <div role="status" class="rounded-xl bg-[#FFF4C4] border border-[#EAB308] text-[#3B1B0B] px-4 py-3 text-sm font-semibold">
                    <?= esc((string) session()->getFlashdata('sukses')) ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('admin/login') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>

                <div>
                    <label for="username" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           required
                           autofocus
                           value="<?= esc(old('username', '')) ?>"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#3B1B0B]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#3B1B0B] mb-1">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-[#E8D7B6] bg-[#FFF9EC] text-sm text-[#3B1B0B] focus:outline-2 focus:outline-[#3B1B0B]">
                </div>

                <button type="submit"
                        class="w-full min-h-[48px] px-5 py-3 rounded-full bg-[#FFC21A] hover:bg-[#EAB308] text-[#3B1B0B] font-bold text-sm transition-colors">
                    Masuk ke Panel Admin
                </button>
            </form>
        </div>
    </main>
</body>
</html>