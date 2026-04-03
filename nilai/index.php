<?php 
include '../koneksi.php'; 

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM nilai WHERE mahasiswa_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Nilai Mahasiswa</h3>

    <?php if ($data) { ?>

        <?php
        $nilai = $data['nilai'];

        if ($nilai >= 85) $grade = "A";
        elseif ($nilai >= 75) $grade = "B";
        elseif ($nilai >= 65) $grade = "C";
        else $grade = "D";
        ?>

        <div class="card p-3">
            <h5>Nilai: <?= $nilai ?></h5>
            <h5>Grade: 
                <span class="badge bg-success"><?= $grade ?></span>
            </h5>

            <a href="nilaiEdit.php?id=<?= $id ?>" class="btn btn-warning mt-3">Edit Nilai</a>
        </div>

    <?php } else { ?>
        <div class="alert alert-warning">
            Belum ada nilai
        </div>

        <a href="nilaiTambah.php?id=<?= $id ?>" class="btn btn-success">Tambah Nilai</a>
    <?php } ?>

    <br><br>
    <a href="../mahasiswa/index.php" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>