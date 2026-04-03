<?php
include '../koneksi.php';

$id = $_GET['id'];
$mhs = $_GET['mhs'];

mysqli_query($conn, "DELETE FROM nilai WHERE id=$id");

header("Location: index.php?id=$mhs");
?>