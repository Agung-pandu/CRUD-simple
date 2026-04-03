<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color:#f5f6fa;">

<div class="container mt-5">

    <h2 class="mb-4">📊 Dashboard Sistem Mahasiswa</h2>

    <a href="index.php" class="btn btn-secondary mb-4">⬅ Kembali ke Menu</a>

    <?php
    $mhs = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mahasiswa"));
    $nilai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM nilai"));
    $rata = mysqli_fetch_array(mysqli_query($koneksi, "SELECT AVG(nilai) as r FROM nilai"));
    ?>

    <div class="row">

        <!-- Mahasiswa -->
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-lg border-0 rounded-4">
                <div class="card-body">
                    <h5><i class="bi bi-people-fill"></i> Total Mahasiswa</h5>
                    <h1><?= $mhs ?></h1>
                </div>
            </div>
        </div>

        <!-- Nilai -->
        <div class="col-md-4">
            <div class="card text-white bg-success shadow-lg border-0 rounded-4">
                <div class="card-body">
                    <h5><i class="bi bi-journal-check"></i> Total Nilai</h5>
                    <h1><?= $nilai ?></h1>
                </div>
            </div>
        </div>

        <!-- Rata-rata -->
        <div class="col-md-4">
            <div class="card text-white bg-warning shadow-lg border-0 rounded-4">
                <div class="card-body">
                    <h5><i class="bi bi-bar-chart-fill"></i> Rata-rata Nilai</h5>
                    <h1>
                    <?php
                    
                    $nilai_rata = $rata['r'];

                    if ($nilai_rata !== null) {
                        echo round($nilai_rata, 2);
                    } else {
                        echo "0";
                    }
                    ?>
                </div>
            </div>
        </div>

    </div>

    <!-- Tambahan Info -->
    <div class="card mt-4 p-4 shadow rounded-4">
        <h5>📌 Informasi Sistem</h5>
        <p>
              Gatau mau bikin apa sebenernya,yang penting bikin aja sekalian ambil refrensi di google,hehe. <br>
              Semoga aku tidak dikategorikan gay dan hitam💀                 
        </p>
    </div>

</div>

</body>
</html>