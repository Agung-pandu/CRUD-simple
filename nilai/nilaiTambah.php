<?php 
include '../koneksi.php'; 

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

// Ambil data mahasiswa
$mhs = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id=$id"));

// Cek apakah sudah ada nilai
$cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM nilai WHERE mahasiswa_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Tambah Nilai</h3>

    <div class="mb-3">
        <label>Nama Mahasiswa</label>
        <input type="text" class="form-control" value="<?= $mhs['nama'] ?>" readonly>
    </div>

    <?php if ($cek > 0) { ?>
        <div class="alert alert-danger">
            ⚠️ Mahasiswa ini sudah memiliki nilai!
        </div>
        <a href="index.php?id=<?= $id ?>" class="btn btn-secondary">Kembali</a>
    <?php } else { ?>

    <form method="POST">
        <div class="mb-3">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" min="0" max="100" required>
        </div>

        <button class="btn btn-success" name="simpan">Simpan</button>
        <a href="index.php?id=<?= $id ?>" class="btn btn-secondary">Kembali</a>
    </form>

    <?php } ?>
</div>

<?php
if (isset($_POST['simpan'])) {

    $nilai = $_POST['nilai'];

    mysqli_query($koneksi, "INSERT INTO nilai (mahasiswa_id, mata_kuliah, nilai) 
    VALUES ('$id', 'Umum', '$nilai')")
    or die(mysqli_error($koneksi));

    header("Location: ../mahasiswa/index.php");
}
?>

</body>
</html>