<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas PHP P8 Rafi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        h1 { color: #333; text-align: center; }
        h2 { color: #555; border-bottom: 2px solid #007bff; padding-bottom: 5px; }
        p { margin: 10px 0; line-height: 1.5; }
        .section { margin-bottom: 30px; background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        ul { margin: 10px 0; padding-left: 20px; }
        form { margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px; }
        input[type="number"] { padding: 5px; margin-left: 10px; }
        button { padding: 5px 10px; background-color: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <h1>Tugas PHP - Variabel, Operator, dan Struktur Kontrol</h1>
<div class="section">
<h2>Bagian Variabel</h2>
        <?php
        // Bagian Variabel
        // Deklarasi variabel dengan tipe data berbeda
        $nama = "Rafi Miftahul Fauzi"; // string
        $umur = 20; // integer
        $tinggi = 167.5; // float
        $mahasiswa = true; // boolean
        $hobi = array("Membaca", "Olahraga", "Pemrograman"); // array

        // Menampilkan isi variabel
        echo "<p>Nama: $nama</p>";
        echo "<p>Umur: $umur</p>";
        echo "<p>Tinggi: $tinggi cm</p>";
        echo "<p>Mahasiswa: " . ($mahasiswa ? "Ya" : "Tidak") . "</p>";
        echo "<p>Hobi: " . implode(", ", $hobi) . "</p>";
        ?>
    </div>

    <div class="section">
        <h2>Bagian Operator</h2>
        <?php
        // Operator aritmatika: Luas persegi panjang
        $panjang = 10;
        $lebar = 5;
        $luas = $panjang * $lebar;
        echo "<p>Luas persegi panjang: $luas</p>";

        // Operator perbandingan
        echo "<p>Perbandingan: " . (85 > 90 ? "Benar" : "Salah") . "</p>";

        // Operator logika
        if ($umur >= 18 && true) {
            echo "<p>Kondisi logika: Boleh memilih</p>";
        } else {
            echo "<p>Kondisi logika: Tidak boleh memilih</p>";
        }
        ?>
    </div>

    <div class="section">
        <h2>Bagian Struktur Kontrol</h2>
        <?php
        // Bagian Struktur Kontrol
        // Input nilai ujian (contoh hardcoded, bisa diganti dengan form)
        $nilaiUjian = 85; // Ganti nilai ini untuk testing

        // Menggunakan if-else
        echo "<p>Nilai ujian: $nilaiUjian</p>";
        if ($nilaiUjian >= 80) {
            echo "<p>Kategori: A</p>";
        } elseif ($nilaiUjian >= 70) {
            echo "<p>Kategori: B</p>";
        } elseif ($nilaiUjian >= 60) {
            echo "<p>Kategori: C</p>";
        } else {
            echo "<p>Kategori: D</p>";
        }

        // Menggunakan switch-case
        switch (true) {
            case ($nilaiUjian >= 80):
                echo "<p>Kategori: A</p>";
                break;
            case ($nilaiUjian >= 70):
                echo "<p>Kategori: B</p>";
                break;
            case ($nilaiUjian >= 60):
                echo "<p>Kategori: C</p>";
                break;
            default:
                echo "<p>Kategori: D</p>";
        }

        // Loop untuk menampilkan daftar nilai 1 sampai 10
        echo "<p>Daftar nilai 1 sampai 10: ";
        for ($i = 1; $i <= 10; $i++) {
            echo "$i ";
        }
        echo "</p>";
        ?>
    </div>

    <form method="get" action="">
        <label for="nilai">Masukkan nilai ujian (0-100):</label>
        <input type="number" id="nilai" name="nilai" min="0" max="100" value="<?php echo isset($_GET['nilai']) ? $_GET['nilai'] : 85; ?>">
        <button type="submit">Submit</button>
    </form>
    <?php
    if (isset($_GET['nilai'])) {
        $nilaiUjian = (int)$_GET['nilai'];
        echo "<p>Nilai dari form: $nilaiUjian</p>";
        // Ulangi kategori dengan nilai dari form
        echo "<p>Kategori: ";
        if ($nilaiUjian >= 80) {
            echo "A";
        } elseif ($nilaiUjian >= 70) {
            echo "B";
        } elseif ($nilaiUjian >= 60) {
            echo "C";
        } else {
            echo "D";
        }
        echo "</p>";
    }
    ?>
</body>
</html>
