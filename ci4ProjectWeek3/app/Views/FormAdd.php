<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Form Tambah Mahasiswa</h2>
    <form action="<?= base_url('DataMahasiswa/create') ?>" method="post">
        NAMA: <input type="text" name="NAMA" required><br><br>
        NIM: <input type="text" name="NIM" required><br><br>
        UMUR: <input type="number" name="UMUR" required><br><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>