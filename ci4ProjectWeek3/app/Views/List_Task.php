<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>List Task Mission 2 - Build a Simple Website</h1>
    <h3>Untuk tugas bagian CodeIgniter 4 (CI4) Framework - MVC</h3>
    <a href="<?= base_url('/cekdb')?>"> cek koneksi database</a>
    <p>menampilkan "koneksi berhasil" jika berhasil terkoneksi ke database </p>
    <br>

    <a href="<?= base_url('hello')?>"> Tampilkan HelloWorld</a>
    <br><br>
    <a href="<?= base_url('Table')?>"> Tampilkan Table</a>
    <br><br>
    <a href="<?= base_url('TableLoop')?>"> Tampilkan Table Loop</a>
    <br><br>
    <a href="<?= base_url('TampilData')?>"> Tampilkan Data Mahasiswa</a>
    <br><br>
    <h3>Task untuk bagian CRUD</h3>
    <a href="<?= base_url('Database')?>"> Tampilkan Data Mahasiswa(CRUD)</a>
    <br><br>


</body>
</html>