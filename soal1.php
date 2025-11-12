<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Tahun Kabisat</title>
</head>
<body>
    <h1>Cek Apakah Tahun Kabisat</h1>
    <form method="post" action="">
        <label for="tahun">Masukkan Tahun:</label>
        <input type="number" id="tahun" name="tahun" required min="1">
        <button type="submit">Cek</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tahun = intval($_POST['tahun']);
        
        if ($tahun <= 0) {
            echo "<p>Masukkan tahun yang valid (bilangan positif).</p>";
        } else {
            // Logika cek tahun kabisat
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
                echo "<p>Tahun $tahun adalah tahun kabisat.</p>";
            } else {
                echo "<p>Tahun $tahun bukan tahun kabisat.</p>";
            }
        }
    }
    ?>
</body>
</html>
