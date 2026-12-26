
<?php
// =====================================
// SISTEM PENUNJANG KEPUTUSAN METODE WP
// TANPA DATABASE
// =====================================

$kriteria = [
    ["kode"=>"C1", "nama"=>"Harga", "bobot"=>3, "jenis"=>"cost"],
    ["kode"=>"C2", "nama"=>"RAM", "bobot"=>4, "jenis"=>"benefit"],
    ["kode"=>"C3", "nama"=>"Penyimpanan", "bobot"=>2, "jenis"=>"benefit"],
    ["kode"=>"C4", "nama"=>"Prosesor", "bobot"=>1, "jenis"=>"benefit"]
];

$alternatif = [
    ["kode"=>"A1", "nama"=>"Laptop A", "nilai"=>[80,85,5,90]],
    ["kode"=>"A2", "nama"=>"Laptop B", "nilai"=>[90,80,4,85]],
    ["kode"=>"A3", "nama"=>"Laptop C", "nilai"=>[75,90,6,80]],
    ["kode"=>"A4", "nama"=>"Laptop D", "nilai"=>[85,75,3,95]]
];

$hasil = [];
$pesan = "";

// =====================================
// MENGHITUNG METODE WP
// =====================================

if (isset($_POST['hitung'])) {

    $totalBobot = array_sum(array_column($kriteria, 'bobot'));
    $W = [];

    // Normalisasi bobot
    foreach ($kriteria as $i => $k) {
        $bobot = $k['bobot'] / $totalBobot;

        if ($k['jenis'] == 'cost') {
            $bobot = -$bobot;
        }

        $W[$i] = $bobot;
    }

    // Menghitung vektor S
    $S = [];

    foreach ($alternatif as $a) {
        $nilaiS = 1;

        foreach ($kriteria as $i => $k) {
            $nilai = $a['nilai'][$i];

            if ($nilai <= 0) {
                die("Nilai kriteria tidak boleh nol atau negatif.");
            }

            $nilaiS *= pow($nilai, $W[$i]);
        }

        $S[$a['kode']] = $nilaiS;
    }

    // Menghitung total S
    $totalS = array_sum($S);

    // Menghitung vektor V
    $V = [];

    foreach ($alternatif as $a) {
        $kode = $a['kode'];
        $V[$kode] = $S[$kode] / $totalS;
    }

    // Mengurutkan ranking
    arsort($V);

    $hasil = $V;
}

// =====================================
// MENAMPILKAN HALAMAN
// =====================================
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>SPK Metode WP</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 25px;
}

.container {
    max-width: 1100px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
}

h1, h2, h3 {
    color: #1e3a8a;
}

.header {
    text-align: center;
    background: #1e3a8a;
    color: white;
    padding: 20px;
    border-radius: 8px;
}

.header h1 {
    color: white;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
}

th {
    background: #1e3a8a;
    color: white;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

tr:nth-child(even) {
    background: #f8fafc;
}

.btn {
    background: #1e3a8a;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
}

.btn:hover {
    background: #2563eb;
}

.hasil {
    background: #dcfce7;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
}

.footer {
    text-align: center;
    margin-top: 30px;
    color: #64748b;
}
</style>
</head>

<body>

<div class="container">

<div class="header">
    <h1>SISTEM PENUNJANG KEPUTUSAN</h1>
    <h2>METODE WEIGHTED PRODUCT (WP)</h2>
    <p>Aplikasi Perhitungan dan Pemeringkatan Alternatif</p>
</div>

<h3>1. Data Kriteria</h3>

<table>
<tr>
    <th>Kode</th>
    <th>Nama Kriteria</th>
    <th>Bobot</th>
    <th>Jenis</th>
</tr>

<?php foreach ($kriteria as $k) { ?>
<tr>
    <td><?= htmlspecialchars($k['kode']) ?></td>
    <td><?= htmlspecialchars($k['nama']) ?></td>
    <td><?= $k['bobot'] ?></td>
    <td><?= strtoupper($k['jenis']) ?></td>
</tr>
<?php } ?>
</table>

<h3>2. Data Alternatif dan Nilai</h3>

<table>
<tr>
    <th>Kode</th>
    <th>Nama Alternatif</th>

    <?php foreach ($kriteria as $k) { ?>
        <th><?= htmlspecialchars($k['kode']) ?></th>
    <?php } ?>
</tr>

<?php foreach ($alternatif as $a) { ?>
<tr>
    <td><?= $a['kode'] ?></td>
    <td><?= htmlspecialchars($a['nama']) ?></td>

    <?php foreach ($a['nilai'] as $nilai) { ?>
        <td><?= $nilai ?></td>
    <?php } ?>
</tr>
<?php } ?>
</table>

<form method="POST">
    <button type="submit" name="hitung" class="btn">
        HITUNG METODE WP
    </button>
</form>

<?php if (!empty($hasil)) { ?>

<h3>3. Normalisasi Bobot</h3>

<table>
<tr>
    <th>Kriteria</th>
    <th>Bobot Awal</th>
    <th>Bobot Normalisasi</th>
</tr>

<?php foreach ($kriteria as $i => $k) { ?>
<tr>
    <td><?= $k['kode'] ?></td>
    <td><?= $k['bobot'] ?></td>
    <td><?= number_format($W[$i], 4) ?></td>
</tr>
<?php } ?>
</table>

<h3>4. Perhitungan Vektor S dan V</h3>

<table>
<tr>
    <th>Kode</th>
    <th>Alternatif</th>
    <th>Vektor S</th>
    <th>Vektor V</th>
</tr>

<?php foreach ($alternatif as $a) { ?>
<tr>
    <td><?= $a['kode'] ?></td>
    <td><?= htmlspecialchars($a['nama']) ?></td>
    <td><?= number_format($S[$a['kode']], 6) ?></td>
    <td><?= number_format($V[$a['kode']], 6) ?></td>
</tr>
<?php } ?>
</table>

<h3>5. Hasil Ranking</h3>

<table>
<tr>
    <th>Ranking</th>
    <th>Kode Alternatif</th>
    <th>Nama Alternatif</th>
    <th>Nilai Preferensi</th>
</tr>

<?php
$no = 1;
foreach ($hasil as $kode => $nilai) {
    $nama = "";
    foreach ($alternatif as $a) {
        if ($a['kode'] == $kode) {
            $nama = $a['nama'];
            break;
        }
    }
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $kode ?></td>
    <td><?= htmlspecialchars($nama) ?></td>
    <td><?= number_format($nilai, 6) ?></td>
</tr>
<?php } ?>
</table>

<div class="hasil">
    <h3>Alternatif Terbaik</h3>
    <h2>
        <?= htmlspecialchars($alternatif[
            array_search(array_key_first($hasil),
            array_column($alternatif, 'kode'))
        ]['nama']) ?>
    </h2>
    <p>Kode: <?= htmlspecialchars(array_key_first($hasil)) ?></p>
    <p>Nilai: <?= number_format(reset($hasil), 6) ?></p>
</div>

<?php } ?>

<div class="footer">
    <p>Sistem Penunjang Keputusan - Metode Weighted Product</p>
</div>

</div>

</body>
</html>
