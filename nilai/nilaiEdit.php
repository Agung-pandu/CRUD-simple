<?php 
include '../koneksi.php'; 

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

// Ambil data nilai
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM nilai WHERE mahasiswa_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Nilai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Nilai</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Nilai</label>
            <input type="number" name="nilai" class="form-control" 
                   value="<?= $data['nilai'] ?>" min="0" max="100" required>
        </div>

        <button class="btn btn-warning" name="update">Update</button>
        <a href="index.php?id=<?= $id ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
if (isset($_POST['update'])) {

    $nilai = $_POST['nilai'];

    mysqli_query($koneksi, "UPDATE nilai SET nilai='$nilai' WHERE mahasiswa_id=$id")
    or die(mysqli_error($koneksi));

    header("Location: index.php?id=$id");
}
?>

</body>
</html>