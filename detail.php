<?php

include "data_kampus.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$data = null;

foreach ($kampus as $k) {
    if ($k['id'] == $id) {
        $data = $k;
        break;
    }
}

if ($data == null) {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($data['nama']); ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<header>
<div class="logo">Direktori Perguruan Tinggi Papua Barat Daya</div>
<nav>
<a href="index.php">&larr; Kembali</a>
<a href="index.php#tentang">ℹ️ Tentang</a>
</nav>
</header>

<section class="banner">

<img src="<?= htmlspecialchars($data['logo']); ?>" alt="<?= htmlspecialchars($data['nama']); ?>">

<h1><?= htmlspecialchars($data['nama']); ?></h1>

<p><?= htmlspecialchars($data['bentuk']); ?> | <?= htmlspecialchars($data['jenis']); ?></p>

</section>

<div class="detail-grid">

<div class="card-detail">

<h2>Informasi Kampus</h2>

<table>

<tr>
<td>Nama Kampus</td>
<td><?= htmlspecialchars($data['nama']); ?></td>
</tr>

<tr>
<td>Singkatan</td>
<td><?= htmlspecialchars($data['singkatan']); ?></td>
</tr>

<tr>
<td>Status</td>
<td><?= htmlspecialchars($data['jenis']); ?></td>
</tr>

<tr>
<td>Bentuk</td>
<td><?= htmlspecialchars($data['bentuk']); ?></td>
</tr>

<tr>
<td>Akreditasi</td>
<td><span class="badge"><?= htmlspecialchars($data['akreditasi']); ?></span></td>
</tr>

<tr>
<td>Tahun Berdiri</td>
<td><?= htmlspecialchars($data['berdiri']); ?></td>
</tr>

<tr>
<td>Mahasiswa</td>
<td><?= htmlspecialchars($data['mahasiswa']); ?> Orang</td>
</tr>

<tr>
<td>Fakultas</td>
<td><?= htmlspecialchars($data['fakultas']); ?></td>
</tr>

<tr>
<td>Program Studi</td>
<td><?= htmlspecialchars($data['prodi']); ?></td>
</tr>

<tr>
<td>Kabupaten/Kota</td>
<td><?= htmlspecialchars($data['kabupaten']); ?></td>
</tr>

<tr>
<td>Alamat</td>
<td><?= htmlspecialchars($data['alamat']); ?></td>
</tr>

</table>

<a href="<?= htmlspecialchars($data['maps']); ?>" target="_blank" class="btn">
Lihat Google Maps
</a>

<?php if($data['website']!=""){ ?>

<a href="<?= htmlspecialchars($data['website']); ?>" target="_blank" class="btn">
Website Resmi
</a>

<?php } ?>

</div>

<div class="card-detail">

<h2>Tentang Kampus</h2>

<p class="deskripsi">
<?= htmlspecialchars($data['deskripsi']); ?>
</p>

<hr style="margin:30px 0;border:none;border-top:1px solid #eee;">

<h2>Informasi Tambahan</h2>

<table>

<tr>
<td>ID Kampus</td>
<td><?= strtoupper(htmlspecialchars($data['id'])); ?></td>
</tr>

<tr>
<td>Jenis Perguruan Tinggi</td>
<td><?= htmlspecialchars($data['jenis']); ?></td>
</tr>

<tr>
<td>Bentuk Institusi</td>
<td><?= htmlspecialchars($data['bentuk']); ?></td>
</tr>

<tr>
<td>Akreditasi Institusi</td>
<td><span class="badge"><?= htmlspecialchars($data['akreditasi']); ?></span></td>
</tr>

<tr>
<td>Website</td>
<td>

<?php

if($data['website']==""){

echo "-";

}else{

?>

<a href="<?= htmlspecialchars($data['website']); ?>" target="_blank">
<?= htmlspecialchars($data['website']); ?>
</a>

<?php } ?>

</td>
</tr>

</table>

</div>

</div>

<footer>
&copy; <?= date("Y"); ?> Direktori Perguruan Tinggi Papua Barat Daya
</footer>

</body>
</html>
