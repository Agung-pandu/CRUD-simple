<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">✏️ Edit Mahasiswa</h2>

    <div class="card p-4 shadow-sm">
        <form method="POST">

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" 
                       value="<?= $data['nim'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" 
                       value="<?= $data['nama'] ?>" required>
            </div>

            <div class="mb-3">
                <select name="jurusan" class="form-control" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Informatika" <?= $data['jurusan']=="Informatika" ? "selected" : "" ?>>Informatika</option>
                    <option value="Sistem My Bini" <?= $data['jurusan']=="Sistem My Bini" ? "selected" : "" ?>>Sistem My Bini</option>
                    <option value="Teknik Komputer" <?= $data['jurusan']=="Teknik Komputer" ? "selected" : "" ?>>Teknik Komputer</option>
                    <option value="Penghamilan Anime" <?= $data['jurusan']=="Penghamilan Anime" ? "selected" : "" ?>>Penghamilan Anime</option>
                    <option value="Rekayasa Agama" <?= $data['jurusan']=="Rekayasa Agama" ? "selected" : "" ?>>Rekayasa Agama</option>
                </select>
            </div>

            <button type="submit" name="update" class="btn btn-warning">
                💾 Update
            </button>
            <a href="index.php" class="btn btn-secondary">
                ⬅ Kembali
            </a>

        </form>
    </div>
</div>

<?php
if (isset($_POST['update'])) {

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($koneksi, "UPDATE mahasiswa SET 
        nim='$nim',
        nama='$nama',
        jurusan='$jurusan'
        WHERE id=$id
    ") or die(mysqli_error($koneksi));

    header("Location: index.php");
}
?>

</body>
</html>