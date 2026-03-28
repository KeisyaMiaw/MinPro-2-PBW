<?php
include 'config.php';

// ambil data profil
$queryProfil = mysqli_query($conn, "SELECT * FROM profil LIMIT 1");
$data = mysqli_fetch_assoc($queryProfil);

// ambil data sertifikat
$querySertifikat = mysqli_query($conn, "SELECT * FROM sertifikat");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta nama="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['nama']; ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold"><?= $data['nama']; ?></a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container text-white">
        <div class="row align-items-center">

            <div class="col-md-5 text-center">
                <img src="gue.jpeg" class="profile-img">
            </div>

            <div class="col-md-7">
                <h1><?= $data['nama']; ?></h1>

                <p class="lead mt-3">
                    Mahasiswa Sistem Informasi <br>
                    Universitas Mulawarman <br>
                    Samarinda, Kalimantan Timur
                </p>

                <ul class="list-unstyled mt-3">
                    <li><strong>Tanggal Lahir:</strong> <?= $data['tanggal_lahir']; ?></li>
                    <li><strong>Status:</strong> <?= $data['status']; ?></li>
                    <li><strong>Program Studi:</strong> <?= $data['prodi']; ?></li>
                    <li><strong>Usia:</strong> <?= $data['usia']; ?> Tahun</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">About Me</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <p>
                    Aku Mahasiswa Sistem Informasi di Universitas Mulawarman yang berlokasi di Samarinda, Kalimantan Timur.
                    Aku memiliki hobi mendengarkan musik di Spotify, YouTube, dan platform musik lainnya. Selain itu juga, aku memiliki latar belakang SMK dengan jurusan Multimedia.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SERTIFIKAT -->
<section id="certificates" class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Sertifikat</h2>

        <div class="row">

        <?php while($cert = mysqli_fetch_assoc($querySertifikat)) { ?>

            <div class="col-md-4 mb-5">
                <div class="polaroid">

                    <?php if($cert['tipe'] == 'image') { ?>
                        <img src="<?= $cert['file']; ?>" class="polaroid-img">
                    <?php } ?>

                    <div class="polaroid-body">
                        <h5><?= $cert['judul']; ?></h5>
                        <p><?= $cert['penerbit']; ?></p>
                        <small><?= $cert['tahun']; ?></small>

                        <?php if($cert['tipe'] == 'pdf') { ?>
                            <div class="mt-2">
                                <a href="<?= $cert['file']; ?>" target="_blank" class="btn btn-sm btn-dark">
                                    Lihat Sertifikat
                                </a>
                            </div>
                        <?php } ?>

                    </div>

                </div>
            </div>

        <?php } ?>

        </div>
    </div>
</section>

</body>
</html>