<?php
// Memulai session PHP
session_start();

// Mengambil parameter 'index' dari URL
$index = isset($_GET['index']) ? (int) $_GET['index'] : null;

// Jika index tidak valid atau data tidak ditemukan, kembali ke index.php
if ($index === null || !isset($_SESSION['siswa'][$index])) {
    header("Location: index.php");
    exit;
}

// Mengambil data siswa berdasarkan index
$siswa = $_SESSION['siswa'][$index];

// Menghitung total dan rata-rata nilai
$total = $siswa['matematika'] + $siswa['bahasa'] + $siswa['ipa'];
$rataRata = $total / 3;

// Menentukan status kelulusan (>= 70 lulus)
$keterangan = ($rataRata >= 70) ? 'Lulus' : 'Tidak Lulus';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Nilai - <?= htmlspecialchars($siswa['nama']); ?></title>
    <!-- CSS Sederhana untuk Halaman Detail -->
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        h2 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #007bff; color: white; width: 35%; }
        .lulus { color: green; font-weight: bold; }
        .tidak-lulus { color: red; font-weight: bold; }
        .btn-back { display: inline-block; margin-top: 15px; padding: 6px 12px; background: #6c757d; color: white; text-decoration: none; border-radius: 3px; }
        .btn-back:hover { background: #5a6268; }
    </style>
</head>
<body>

<div class="container">
    <h2>Detail Nilai Siswa</h2>
    
    <!-- Tabel Rincian Nilai -->
    <table>
        <tr>
            <th>Nama Siswa</th>
            <td><?= htmlspecialchars($siswa['nama']); ?></td>
        </tr>
        <tr>
            <th>Nilai Matematika</th>
            <td><?= $siswa['matematika']; ?></td>
        </tr>
        <tr>
            <th>Nilai Bahasa</th>
            <td><?= $siswa['bahasa']; ?></td>
        </tr>
        <tr>
            <th>Nilai IPA</th>
            <td><?= $siswa['ipa']; ?></td>
        </tr>
        <tr>
            <th>Total Nilai</th>
            <td><?= $total; ?></td>
        </tr>
        <tr>
            <th>Rata-rata</th>
            <td><?= number_format($rataRata, 2); ?></td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>
                <span class="<?= ($keterangan === 'Lulus') ? 'lulus' : 'tidak-lulus'; ?>">
                    <?= $keterangan; ?>
                </span>
            </td>
        </tr>
    </table>

    <!-- Tombol kembali ke halaman utama -->
    <a href="index.php" class="btn-back">&laquo; Kembali ke Daftar</a>
</div>

</body>
</html>