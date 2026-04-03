<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Tambah Mahasiswa</h2>

    <form method="POST">
        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jurusan</label>
            <select name="jurusan" class="form-control" required>
                <option value="">-- Pilih Jurusan --</option>
                <option value="Informatika">Informatika</option>
                <option value="Sistem My Bini">Sistem My Bini</option>
                <option value="Teknik Komputer">Teknik Komputer</option>
                <option value="Penghamilan Anime">Penghamilan Anime</option>
                <option value="Rekayasa Agama">Rekayasa Agama</option>
            </select>
        </div>

        <button class="btn btn-success" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
if (isset($_POST['simpan'])) {

    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $query = "INSERT INTO mahasiswa (nim, nama, jurusan) 
              VALUES ('$nim', '$nama', '$jurusan')";

    mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

    header("Location: index.php");
}
?>

</body>
</html>