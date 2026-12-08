<?php
// Memulai session PHP
session_start();

// Proses hapus data berdasarkan index di URL
if (isset($_GET['hapus'])) {
    $indexHapus = (int) $_GET['hapus'];
    if (isset($_SESSION['siswa'][$indexHapus])) {
        unset($_SESSION['siswa'][$indexHapus]);
        // Mereset urutan index array setelah dihapus
        $_SESSION['siswa'] = array_values($_SESSION['siswa']);
    }
    header("Location: index.php");
    exit;
}

// Data awal (dummy) jika session kosong / baru
if (!isset($_SESSION['siswa']) || empty($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['nama' => 'Onaa', 'matematika' => 75, 'bahasa' => 89, 'ipa' => 90],
        ['nama' => 'Kohiroo', 'matematika' => 60, 'bahasa' => 65, 'ipa' => 68]
    ];
}

// Proses tambah data jika form dikirim dengan metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $matematika = (float) $_POST['matematika'];
    $bahasa = (float) $_POST['bahasa'];
    $ipa = (float) $_POST['ipa'];

    // Masukkan data baru ke session array
    $_SESSION['siswa'][] = [
        'nama' => $nama,
        'matematika' => $matematika,
        'bahasa' => $bahasa,
        'ipa' => $ipa
    ];

    header("Location: index.php");
    exit;
}

// Fungsi untuk menghitung nilai rata-rata
function hitungRataRata($mtk, $bhs, $ipa) {
    return ($mtk + $bhs + $ipa) / 3;
}

// Fungsi untuk menghitung total nilai
function hitungTotal($mtk, $bhs, $ipa) {
    return $mtk + $bhs + $ipa;
}

// Fungsi untuk menentukan status kelulusan (>= 70 lulus)
function cekKelulusan($rataRata) {
    return ($rataRata >= 70) ? 'Lulus' : 'Tidak Lulus';
}

// Menghitung nilai rata-rata tertinggi dan terendah dari seluruh siswa
$semuaRataRata = [];
foreach ($_SESSION['siswa'] as $data) {
    $semuaRataRata[] = hitungRataRata($data['matematika'], $data['bahasa'], $data['ipa']);
}

// Mengambil nilai max dan min dari array rata-rata
$nilaiTertinggi = !empty($semuaRataRata) ? max($semuaRataRata) : 0;
$nilaiTerendah = !empty($semuaRataRata) ? min($semuaRataRata) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pengolahan Nilai</title>
    <!-- CSS sederhana -->
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        
        /* Styling bagian Header & Logo */
        .header-logo { text-align: center; margin-bottom: 20px; }
        .header-logo img { width: 70px; height: auto; margin-bottom: 5px; }
        .header-logo h1 { margin: 0; font-size: 22px; color: #333; }
        .header-logo h2 { margin: 5px 0 0; font-size: 16px; color: #666; }

        .form-group { margin-bottom: 10px; }
        .form-group label { display: block; font-weight: bold; }
        .form-group input { width: 100%; padding: 6px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #007bff; color: white; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; color: white; border: none; cursor: pointer; }
        .btn-primary { background: #007bff; }
        .btn-detail { background: #17a2b8; }
        .btn-hapus { background: #dc3545; }
        .lulus { color: green; font-weight: bold; }
        .tidak-lulus { color: red; font-weight: bold; }
        
        /* Styling kotak statistik */
        .statistik { margin-top: 15px; padding: 10px; background: #e9ecef; border-left: 4px solid #007bff; }
        .statistik p { margin: 5px 0; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <!-- Header Aplikasi dengan Logo -->
    <div class="header-logo">
        <img src="logo.png" alt="Logo Sekolah">
        <h1>Aplikasi Pengolahan Nilai Ujian</h1>
        <h2>SMK Negeri 1 Tengaran</h2>
    </div>
    <hr>

    <!-- Form Input Data Siswa -->
    <h3>Input Data Siswa</h3>
    <form method="POST" action="index.php">
        <div class="form-group">
            <label>Nama Siswa:</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Nilai Matematika:</label>
            <input type="number" name="matematika" min="0" max="100" required>
        </div>
        <div class="form-group">
            <label>Nilai Bahasa:</label>
            <input type="number" name="bahasa" min="0" max="100" required>
        </div>
        <div class="form-group">
            <label>Nilai IPA:</label>
            <input type="number" name="ipa" min="0" max="100" required>
        </div>
        <button type="submit" name="tambah" class="btn btn-primary">Tambah Data</button>
    </form>

    <br>

    <!-- Tabel Daftar Nilai Siswa -->
    <h3>Daftar Nilai Siswa</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Matematika</th>
                <th>Bahasa</th>
                <th>IPA</th>
                <th>Total</th>
                <th>Rata-rata</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Perulangan menampilkan data siswa dari session -->
            <?php foreach ($_SESSION['siswa'] as $index => $siswa): ?>
                <?php
                    $total = hitungTotal($siswa['matematika'], $siswa['bahasa'], $siswa['ipa']);
                    $rataRata = hitungRataRata($siswa['matematika'], $siswa['bahasa'], $siswa['ipa']);
                    $status = cekKelulusan($rataRata);
                    $statusClass = ($status === 'Lulus') ? 'lulus' : 'tidak-lulus';
                ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= htmlspecialchars($siswa['nama']); ?></td>
                    <td><?= $siswa['matematika']; ?></td>
                    <td><?= $siswa['bahasa']; ?></td>
                    <td><?= $siswa['ipa']; ?></td>
                    <td><?= $total; ?></td>
                    <td><?= number_format($rataRata, 2); ?></td>
                    <td><span class="<?= $statusClass; ?>"><?= $status; ?></span></td>
                    <td>
                        <!-- Tombol Detail -->
                        <a href="detail.php?index=<?= $index; ?>" class="btn btn-detail">Detail</a>
                        <!-- Tombol Hapus dengan konfirmasi -->
                        <a href="index.php?hapus=<?= $index; ?>" class="btn btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Bagian Nilai Rata-rata Tertinggi dan Terendah -->
    <div class="statistik">
        <p>Nilai Rata-Rata Tertinggi: <?= number_format($nilaiTertinggi, 2); ?></p>
        <p>Nilai Rata-Rata Terendah: <?= number_format($nilaiTerendah, 2); ?></p>
    </div>
</div>

</body>
</html>