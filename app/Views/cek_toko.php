<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Jam Buka - <?= esc($namaToko) ?></title>
</head>
<body>
    <h1><?= esc($namaToko) ?></h1>
    <p>Jam Buka: <?= esc($status['jam_operasional']) ?></p>
    <p>Waktu Server Sekarang: <?= esc($status['waktu_wib']) ?></p>
    <p>
        Status Pemesanan:
        <strong><?= $status['buka'] ? 'BUKA (Bisa Pesan)' : 'TUTUP (Di Luar Jam Operasional)' ?></strong>
    </p>
</body>
</html>