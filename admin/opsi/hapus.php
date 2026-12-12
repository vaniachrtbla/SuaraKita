<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ../pertanyaan/index.php");
    exit;
}

$id_opsi = $_GET['id'];

// cari id_pertanyaan untuk redirect
$sql = "SELECT id_pertanyaan FROM opsi_jawaban WHERE id_opsi='$id_opsi'";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $id_pertanyaan = $row['id_pertanyaan'];

    // hapus opsi
    $sql_del = "DELETE FROM opsi_jawaban WHERE id_opsi='$id_opsi'";
    mysqli_query($conn, $sql_del);

    header("Location: index.php?id=".$id_pertanyaan);
    exit;
} else {
    // kalau data tidak ada, kembali ke daftar pertanyaan
    header("Location: ../pertanyaan/index.php");
    exit;
}
