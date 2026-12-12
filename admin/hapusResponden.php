<?php
session_start();
include "../koneksi.php";

// cek login admin
if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

// harus ada id responden
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

// Hapus jawaban responden
$sql_jawaban = "DELETE FROM jawaban_responden WHERE id_responden='$id'";
mysqli_query($conn, $sql_jawaban);

// Hapus hasil survei
$sql_hasil = "DELETE FROM hasil_survei WHERE id_responden='$id'";
mysqli_query($conn, $sql_hasil);

// Hapus data responden utama
$sql_responden = "DELETE FROM responden WHERE id_responden='$id'";
mysqli_query($conn, $sql_responden);

// kembali ke dashboard
header("Location: dashboard.php");
exit;
