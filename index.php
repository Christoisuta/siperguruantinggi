<?php
include "data_kampus.php";

// Simpan salinan data lengkap (tidak terpengaruh pencarian) untuk statistik & tentang
$semuaKampus = $kampus;

$totalSemua = count($semuaKampus);

$totalPTN = 0;
$totalPTS = 0;
$totalMahasiswaAll = 0;
$totalProdiAll = 0;
$totalFakultasAll = 0;

$bentukCount = [];
$akreditasiCount = [];

foreach($semuaKampus as $k){

    if($k['jenis'] == "PTN"){
        $totalPTN++;
    }

    if($k['jenis'] == "PTS"){
        $totalPTS++;
    }

    $totalMahasiswaAll += (int)$k['mahasiswa'];
    $totalProdiAll += (int)$k['prodi'];
    $totalFakultasAll += (int)$k['fakultas'];

    $bentukCount[$k['bentuk']] = ($bentukCount[$k['bentuk']] ?? 0) + 1;
    $akreditasiCount[$k['akreditasi']] = ($akreditasiCount[$k['akreditasi']] ?? 0) + 1;

}

arsort($bentukCount);
arsort($akreditasiCount);

$barColors = ["var(--cyan)","var(--coral)","var(--navy-700)","var(--cyan-light)"];

// Data wilayah untuk bagian Tentang
$wilayahList = [
    ["nama" => "Kota Sorong", "deskripsi" => "Pusat pemerintahan sekaligus pusat pendidikan tinggi terbanyak di Papua Barat Daya."],
    ["nama" => "Kabupaten Sorong", "deskripsi" => "Kawasan berkembang dengan perguruan tinggi berbasis pendidikan dan sains."],
    ["nama" => "Kabupaten Sorong Selatan", "deskripsi" => "Rumah bagi perguruan tinggi vokasi dan ekonomi di wilayah selatan."],
];

foreach ($wilayahList as $i => $w) {
    $count = 0;
    foreach ($semuaKampus as $k) {
        if ($k['kabupaten'] === $w['nama']) {
            $count++;
        }
    }
    $wilayahList[$i]['jumlah'] = $count;
}

// Data tim pengembang untuk bagian Tentang
$tim = [
    [
        "nama" => "Chrismanlee Toisuta",
        "nim" => "202455202077",
        "peran" => "Web Developer & Backend",
        "icon" => "🖥️",
        "warna" => "teal"
    ],
    [
        "nama" => "Hayuning Diah Pratiwi",
        "nim" => "202455202017",
        "peran" => "UI/UX & Frontend Design",
        "icon" => "🎨",
        "warna" => "purple"
    ],
    [
        "nama" => "Irfin Rikharson Watem",
        "nim" => "202355220135",
        "peran" => "Data Kampus",
        "icon" => "📚",
        "warna" => "navy"
    ],
];

$keyword = strtolower(trim($_GET['search'] ?? ''));

if($keyword != ""){

    $kampus = array_filter($kampus,function($k) use($keyword){

        return
            strpos(strtolower($k['nama']),$keyword)!==false ||

            strpos(strtolower($k['singkatan']),$keyword)!==false ||

            strpos(strtolower($k['kabupaten']),$keyword)!==false ||

            strpos(strtolower($k['jenis']),$keyword)!==false ||

            strpos(strtolower($k['bentuk']),$keyword)!==false ||

            strpos(strtolower($k['akreditasi']),$keyword)!==false;

    });

}

$totalKampus = count($kampus);

$totalUniversitas = 0;
$totalPoliteknik = 0;
$totalSekolahTinggi = 0;
$totalInstitut = 0;

foreach($kampus as $k){

    if($k['bentuk']=="Universitas"){
        $totalUniversitas++;
    }

    if($k['bentuk']=="Politeknik"){
        $totalPoliteknik++;
    }

    if($k['bentuk']=="Sekolah Tinggi"){
        $totalSekolahTinggi++;
    }

    if($k['bentuk']=="Institut"){
        $totalInstitut++;
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Direktori Perguruan Tinggi Papua Barat Daya</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<header>

<div class="logo">
🏛️ Direktori PT Papua Barat Daya
</div>

<nav>
<a href="index.php">🏠 Beranda</a>
<a href="#kampus">🎓 Daftar Perguruan Tinggi</a>
<a href="#tentang">ℹ️ Tentang</a>
</nav>

</header>

<section class="hero">

<div class="hero-content">

<h1>Direktori Perguruan Tinggi Papua Barat Daya</h1>

<p>
Temukan informasi lengkap mengenai seluruh perguruan tinggi negeri maupun swasta yang berada di Provinsi Papua Barat Daya.
</p>

<form method="GET" class="search">

<input
type="text"
name="search"
placeholder=""
value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

<button type="submit">
Cari
</button>

</form>

</div>

</section>

<section class="stat-section" id="statistik">

<div class="judul">
<p class="eyebrow">STATISTIK</p>
<h2>Pendidikan Tinggi Papua Barat Daya dalam Angka</h2>
</div>

<div class="stat-grid">

<div class="stat-card">
<div class="stat-icon-box">🏛️</div>
<div class="stat-info">
<h2><?= $totalSemua ?></h2>
<p class="stat-label">Total Perguruan Tinggi</p>
<span class="stat-sub">🏫 <?= $totalPTN ?> Negeri, <?= $totalPTS ?> Swasta</span>
</div>
</div>

<div class="stat-card">
<div class="stat-icon-box">👥</div>
<div class="stat-info">
<h2><?= number_format($totalMahasiswaAll,0,',','.') ?></h2>
<p class="stat-label">Mahasiswa Aktif</p>
<span class="stat-sub">🎓 Seluruh kampus terdata</span>
</div>
</div>

<div class="stat-card">
<div class="stat-icon-box">📚</div>
<div class="stat-info">
<h2><?= $totalProdiAll ?></h2>
<p class="stat-label">Program Studi</p>
<span class="stat-sub">🎯 Tersebar di <?= $totalSemua ?> kampus</span>
</div>
</div>

<div class="stat-card">
<div class="stat-icon-box">🏢</div>
<div class="stat-info">
<h2><?= $totalFakultasAll ?></h2>
<p class="stat-label">Total Fakultas</p>
<span class="stat-sub">📖 Naungan program studi</span>
</div>
</div>

</div>

<div class="dist-grid">

<div class="dist-panel">
<h3>🏅 Distribusi Akreditasi Institusi</h3>

<?php $i=0; foreach($akreditasiCount as $label => $count){
$pct = $totalSemua > 0 ? round($count / $totalSemua * 100) : 0;
$color = $barColors[$i % count($barColors)];
?>
<div class="dist-row">
<div class="dist-row-top">
<span><?= htmlspecialchars($label) ?></span>
<span class="count"><?= $count ?> Kampus</span>
</div>
<div class="dist-track">
<div class="dist-fill" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div>
</div>
</div>
<?php $i++; } ?>

</div>

<div class="dist-panel">
<h3>🎓 Distribusi Bentuk Institusi</h3>

<?php $i=0; foreach($bentukCount as $label => $count){
$pct = $totalSemua > 0 ? round($count / $totalSemua * 100) : 0;
$color = $barColors[$i % count($barColors)];
?>
<div class="dist-row">
<div class="dist-row-top">
<span><?= htmlspecialchars($label) ?></span>
<span class="count"><?= $count ?> Kampus</span>
</div>
<div class="dist-track">
<div class="dist-fill" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div>
</div>
</div>
<?php $i++; } ?>

</div>

</div>

</section>

<section class="container" id="kampus">

<div class="judul">
<h2>Daftar Perguruan Tinggi</h2>
<p>Pilih salah satu kampus untuk melihat informasi lengkap.</p>
</div>

<div class="grid">

<?php if($totalKampus === 0){ ?>

<div class="empty-state">
<h3>Tidak ada hasil ditemukan</h3>
<p>Coba gunakan kata kunci lain seperti nama kampus, kabupaten, atau bentuk institusi.</p>
</div>

<?php } else { foreach($kampus as $k){ ?>

<div class="card">

<img src="<?= htmlspecialchars($k['logo']); ?>" alt="<?= htmlspecialchars($k['nama']); ?>">

<div class="card-body">

<h3><?= htmlspecialchars($k['nama']); ?></h3>

<div class="info">
<b>Jenis :</b> <?= htmlspecialchars($k['jenis']); ?>
</div>

<div class="info">
<b>Bentuk :</b> <?= htmlspecialchars($k['bentuk']); ?>
</div>

<div class="info">
<b>Akreditasi :</b> <span class="badge"><?= htmlspecialchars($k['akreditasi']); ?></span>
</div>

<div class="info">
<b>Lokasi :</b> <?= htmlspecialchars($k['kabupaten']); ?>
</div>

<a href="detail.php?id=<?= urlencode($k['id']); ?>" class="detail">
Lihat Detail
</a>

</div>

</div>

<?php } } ?>

</div>

</section>

<section class="page-banner" id="tentang">
<div class="page-banner-content">
<h1>Tentang Direktori Perguruan Tinggi</h1>
<p>Mengenal lebih dekat sistem, provinsi Papua Barat Daya, dan tim di balik pengembangan platform ini.</p>
</div>
</section>

<section class="about-container">

<div class="info-grid">

<div class="info-card accent-teal">
<div class="info-card-head">
<span class="info-icon">🖥️</span>
<h2>Tentang Sistem</h2>
</div>
<p><strong>Direktori Perguruan Tinggi Papua Barat Daya Berbasis Web</strong> adalah platform digital yang menyajikan katalog lengkap perguruan tinggi negeri maupun swasta di Provinsi Papua Barat Daya. Pengguna dapat mencari dan menemukan kampus berdasarkan nama, kabupaten, bentuk institusi, maupun akreditasi, lalu melihat informasi lengkap seperti jumlah mahasiswa, fakultas, program studi, alamat, dan tautan resmi hanya dengan satu klik.</p>
<p>Saat ini sistem telah mendata <strong><?= $totalSemua ?> perguruan tinggi</strong> yang tersebar di berbagai wilayah Papua Barat Daya.</p>
<div class="tech-badges">
<span class="tech-badge">PHP</span>
<span class="tech-badge">HTML5</span>
<span class="tech-badge">CSS3</span>
<span class="tech-badge">Responsive Design</span>
</div>
</div>

<div class="info-card accent-orange">
<div class="info-card-head">
<span class="info-icon">🗺️</span>
<h2>Papua Barat Daya</h2>
</div>
<p>Papua Barat Daya merupakan salah satu provinsi termuda di Indonesia yang diresmikan melalui <strong>Undang-Undang Nomor 29 Tahun 2022</strong>.</p>
<p>Sebagai provinsi baru, Papua Barat Daya terus berupaya mempercepat pembangunan di berbagai sektor, termasuk pendidikan, ekonomi, infrastruktur, dan pariwisata untuk meningkatkan kualitas hidup masyarakat.</p>
</div>

</div>

<div class="section-title">
<h2>📍 3 Wilayah Papua Barat Daya</h2>
<p>Sebaran perguruan tinggi yang tercatat dalam sistem berdasarkan wilayah.</p>
</div>

<div class="wilayah-grid">

<?php foreach ($wilayahList as $w) { ?>
<div class="wilayah-card">
<h3><?= htmlspecialchars($w['nama']) ?></h3>
<p><?= htmlspecialchars($w['deskripsi']) ?></p>
<span class="wilayah-count">
<?= $w['jumlah'] > 0 ? "🎓 {$w['jumlah']} Perguruan Tinggi" : "Belum ada data terdaftar" ?>
</span>
</div>
<?php } ?>

</div>

<div class="section-title">
<h2>👥 Tim Pengembang</h2>
<p>Mahasiswa yang merancang dan membangun sistem ini.</p>
</div>

<div class="team-grid">

<?php foreach ($tim as $t) { ?>
<div class="team-card">
<div class="team-avatar <?= $t['warna'] ?>"><?= $t['icon'] ?></div>
<h3><?= htmlspecialchars($t['nama']) ?></h3>
<p class="team-nim">NIM: <?= htmlspecialchars($t['nim']) ?></p>
<span class="team-role <?= $t['warna'] ?>"><?= htmlspecialchars($t['peran']) ?></span>
</div>
<?php } ?>

</div>

</section>

<section class="cta-section">

<div class="cta-content">

<h2>Temukan Kampus Impian Anda di Papua Barat Daya</h2>

<p>Gunakan fitur pencarian kami untuk menemukan kampus yang sesuai dengan minat, kemampuan, dan tujuan karier Anda.</p>

<div class="cta-buttons">
<a href="#kampus" class="cta-btn primary">🔍 Mulai Pencarian</a>
<a href="#statistik" class="cta-btn outline">📊 Lihat Statistik</a>
</div>

</div>

</section>

<footer class="site-footer">

<div class="footer-main">

<div class="footer-col footer-brand">

<div class="footer-logo">
<span class="footer-logo-icon">🏛️</span>
<div>
<h4>Direktori PT Papua Barat Daya</h4>
<p class="footer-tagline">Sistem Informasi Perguruan Tinggi</p>
</div>
</div>

<p class="footer-desc">Platform informasi perguruan tinggi di Provinsi Papua Barat Daya. Memberikan akses data akademik yang transparan dan akurat bagi masyarakat.</p>

<div class="footer-social">
<a href="#" aria-label="Website">🌐</a>
<a href="#" aria-label="Instagram">📷</a>
<a href="#" aria-label="Lainnya">🔗</a>
</div>

</div>

<div class="footer-col">
<h4>Navigasi</h4>
<a href="index.php">Beranda</a>
<a href="#kampus">Cari Kampus</a>
<a href="#statistik">Statistik</a>
<a href="#tentang">Tentang</a>
</div>

<div class="footer-col">
<h4>Kontak</h4>
<p>📍 Sorong, Papua Barat Daya</p>
<p>📞 (0951) 300-0000</p>
<p>✉️ info@direktoript-pbd.id</p>
</div>

</div>

<div class="footer-bottom">
Copyright &copy; <?= date("Y") ?> Direktori Perguruan Tinggi Papua Barat Daya
</div>

</footer>

</body>
</html>
