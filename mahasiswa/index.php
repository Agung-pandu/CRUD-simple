<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Data Mahasiswa</h2>

    <a href="tambahData.php" class="btn btn-success mb-3">+ Tambah</a>
    <a href="../index.php" class="btn btn-secondary mb-3">
    ⬅ Kembali ke Menu
</a>
    <table class="table table-bordered table-striped">
        <tr class="table-dark">
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Rata-rata Nilai</th>
            <th>Grade</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        $data = mysqli_query($koneksi, "
            SELECT mahasiswa.*, AVG(nilai.nilai) as rata_nilai
            FROM mahasiswa
            LEFT JOIN nilai ON mahasiswa.id = nilai.mahasiswa_id
            GROUP BY mahasiswa.id
        ");

        while ($d = mysqli_fetch_array($data)) {

            $nilai = $d['rata_nilai'];

            if ($nilai >= 85) $grade = "A";
            elseif ($nilai >= 75) $grade = "B";
            elseif ($nilai >= 65) $grade = "C";
            elseif ($nilai > 0) $grade = "D";
            else $grade = "-";
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nim'] ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['jurusan'] ?></td>

            <td>
                <?= $nilai ? round($nilai,2) : '-' ?>
            </td>

            <td>
                <?php if ($grade == "A") { ?>
                    <span class="badge bg-success">A</span>
                <?php } elseif ($grade == "B") { ?>
                    <span class="badge bg-primary">B</span>
                <?php } elseif ($grade == "C") { ?>
                    <span class="badge bg-warning">C</span>
                <?php } elseif ($grade == "D") { ?>
                    <span class="badge bg-danger">D</span>
                <?php } else { ?>
                    <span class="badge bg-secondary">-</span>
                <?php } ?>
            </td>

            <td>
                <a href="editData.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapusData.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                <a href="../nilai/index.php?id=<?= $d['id'] ?>" class="btn btn-info btn-sm">Nilai</a>
            </td>
        </tr>

        <?php } ?>
    </table>
</div>

</body>
</html>