<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Update Data Mahasiswa</h1>
    <form action="<?= site_url('DataMahasiswa/update/'.$mahasiswa['ID']) ?>" method="post">
    <input type="text" name="NAMA" value="<?= $mahasiswa['NAMA'] ?>" required>
    <input type="text" name="NIM" value="<?= $mahasiswa['NIM'] ?>" required>
    <input type="text" name="UMUR" value="<?= $mahasiswa['UMUR'] ?>" required>
    <button type="submit">Update</button>
</form>
</body>
</html>