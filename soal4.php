<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jumlah Hari dalam Bulan Saat Ini</title>
</head>
<body>
    <h1>Jumlah Hari dalam Bulan Saat Ini</h1>
    
    <?php
    $bulan = date("n"); // Angka bulan (1-12)
    $tahun = date("Y"); // Tahun saat ini
    
    $namaBulan = "";
    $jumlahHari = 0;
    
    switch($bulan) {
        case 1:
            $namaBulan = "Januari";
            $jumlahHari = 31;
            break;
        case 2:
            $namaBulan = "Februari";
            // Cek tahun kabisat
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
                $jumlahHari = 29;
            } else {
                $jumlahHari = 28;
            }
            break;
        case 3:
            $namaBulan = "Maret";
            $jumlahHari = 31;
            break;
        case 4:
            $namaBulan = "April";
            $jumlahHari = 30;
            break;
        case 5:
            $namaBulan = "Mei";
            $jumlahHari = 31;
            break;
        case 6:
            $namaBulan = "Juni";
            $jumlahHari = 30;
            break;
        case 7:
            $namaBulan = "Juli";
            $jumlahHari = 31;
            break;
        case 8:
            $namaBulan = "Agustus";
            $jumlahHari = 31;
            break;
        case 9:
            $namaBulan = "September";
            $jumlahHari = 30;
            break;
        case 10:
            $namaBulan = "Oktober";
            $jumlahHari = 31;
            break;
        case 11:
            $namaBulan = "November";
            $jumlahHari = 30;
            break;
        case 12:
            $namaBulan = "Desember";
            $jumlahHari = 31;
            break;
        default:
            $namaBulan = "Bulan tidak valid";
            $jumlahHari = 0;
            break;
    }
    
    echo "<p>Bulan ini adalah $namaBulan $tahun dengan $jumlahHari hari.</p>";
    ?>
</body>
</html>
