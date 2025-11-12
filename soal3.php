<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Upah Karyawan Honorer Berdasarkan Golongan</title>
</head>
<body>
    <h1>Hitung Upah Karyawan Honorer Berdasarkan Golongan</h1>
    <p>Upah normal berdasarkan golongan (maksimal 48 jam):<br>
    - A: Rp 4.000 per jam<br>
    - B: Rp 5.000 per jam<br>
    - C: Rp 6.000 per jam<br>
    - D: Rp 7.500 per jam<br>
    Upah lembur: Rp 3.000 per jam (untuk jam di atas 48, sama untuk semua golongan).</p>
    
    <form method="post" action="">
        <label for="jam_kerja">Masukkan jumlah jam kerja selama satu minggu:</label>
        <input type="number" id="jam_kerja" name="jam_kerja" required min="0" step="1">
        <br><br>
        <label for="golongan">Pilih golongan:</label>
        <select id="golongan" name="golongan" required>
            <option value="">--Pilih Golongan--</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select>
        <br><br>
        <button type="submit">Hitung Upah</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $jam_kerja = intval($_POST['jam_kerja']);
        $golongan = $_POST['golongan'];
        
        // Validasi input
        if ($jam_kerja < 0) {
            echo "<p>Masukkan jumlah jam kerja yang valid (bilangan positif atau nol).</p>";
        } elseif (!in_array($golongan, ['A', 'B', 'C', 'D'])) {
            echo "<p>Pilih golongan yang valid.</p>";
        } else {
            // Upah per jam berdasarkan golongan
            $upah_per_jam = [
                'A' => 4000,
                'B' => 5000,
                'C' => 6000,
                'D' => 7500
            ];
            
            $upah_lembur = 3000;
            $jam_normal_maks = 48;
            
            $upah_normal = $upah_per_jam[$golongan];
            
            if ($jam_kerja <= $jam_normal_maks) {
                $total_upah = $jam_kerja * $upah_normal;
            } else {
                $jam_lembur = $jam_kerja - $jam_normal_maks;
                $total_upah = ($jam_normal_maks * $upah_normal) + ($jam_lembur * $upah_lembur);
            }
            
            echo "<p>Golongan: $golongan</p>";
            echo "<p>Jumlah jam kerja: $jam_kerja jam</p>";
            echo "<p>Total upah: Rp " . number_format($total_upah, 0, ',', '.') . ",-</p>";
        }
    }
    ?>
</body>
</html>
