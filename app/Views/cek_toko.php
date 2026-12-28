<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="bg-[#FFF9EC] py-12 px-4 sm:px-6">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl sm:text-4xl font-bold leading-tight">
            <?= esc($namaToko) ?>
        </h1>
        <p class="mt-3 text-[#6B3F1D]">
            Jam Operasional: <?= esc($status['jam_operasional']) ?> | Waktu Server: <?= esc($status['waktu_wib']) ?>
        </p>
        <p class="mt-4 inline-flex items-center px-4 py-2 rounded-xl font-semibold <?= $status['buka'] ? 'bg-[#FACC15] text-[#3B1D0A]' : 'bg-[#881313] text-white border border-[#881313]' ?>">
            <?= $status['buka'] ? 'BUKA (Bisa Pesan)' : 'TUTUP (Di Luar Jam Operasional)' ?>
        </p>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 max-w-6xl mx-auto space-y-6">
    <h2 data-animate="words" class="text-2xl sm:text-3xl font-bold">
        Judul Ini Muncul Per Kata Saat Discroll
    </h2>
    <div class="grid gap-4 sm:grid-cols-2">
        <div data-animate="card" class="bg-white border border-[#E9D9B8] rounded-2xl p-5">
            <p class="font-semibold">Uji Card Motion 1</p>
            <p class="mt-1 text-sm text-[#6B3F1D]">Arahkan kursor untuk uji efek hover dari Motion.</p>
        </div>
        <div data-animate="card" class="bg-white border border-[#E9D9B8] rounded-2xl p-5">
            <p class="font-semibold">Uji Card Motion 2</p>
            <p class="mt-1 text-sm text-[#6B3F1D]">Scroll halaman atas-bawah untuk merasakan smooth scroll Lenis.</p>
        </div>
    </div>
</section>
<?= $this->endSection() ?>