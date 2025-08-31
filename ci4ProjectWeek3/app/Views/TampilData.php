<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1> Data Mahasiswa </h1>
    <!-- tampilkan data mahasiswa -->
    <table border = 1 cellpadding = 5>
        <tr>
            <td> ID</td>
            <td> NAMA</td>
            <td> NIM</td>
            <td> UMUR</td>
            <td> DETAIL </td>
        </tr>
        <?php foreach ($mahasiswa as $data) { ?>
        <tr>
            <td> <?= $data['ID'] ?></td>
            <td> <?= $data['NAMA'] ?></td>
            <td> <?= $data['NIM'] ?></td>
            <td> <?= $data['UMUR'] ?></td>
            <td><a href="<?= base_url('DataMahasiswa/detail/' .$data['ID'])?>"> LIHAT_DETAIL </a></td>
        </tr>
        <?php } ?>
        
    </table>
</body>
</html>