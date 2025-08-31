
<?php
    $Nama = "Irvan Supriadi Situmorang";
    $Nim = 2415110114;
    $Jurusan = "Teknik Informatika";
    $Kelas = "D3-2A";
    $IPK = 4.0;
    echo "Halo Dunia <br>";
    echo "Halo Semua Perkenalkan Saya <br>";
    echo "Nama : ".$Nama ."<br>";
    echo "Nim : ".$Nim ."<br>";
    echo "Jurusan : ".$Jurusan ."<br>";
    echo "Kelas : ".$Kelas ."<br>" ;
    echo "IPK : " .$IPK ."<br>";

    if ($IPK > 3.5) {
        echo "Lulus Cumlaude";
        # code...
    }
    else if ($IPK >= 3.0 ) {
        echo "Lulus Memuaskan";
        # code...
    } 
    else {
        echo "Lulus";
        # code...
    }
?>