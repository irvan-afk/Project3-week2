<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>Detail Mahasiswa </h1>
     <p> ID: <?= $mhs['ID']?></p>
     <p> NAMA: <?= $mhs['NAMA']?></p>
     <p> NIM: <?= $mhs['NIM']?></p>
     <p> UMUR: <?= $mhs['UMUR']?></p>

     <p><a href="<?= base_url('TampilData')?>"> kembali ke daftar mahasiswa</a></p>
</body>
</html>