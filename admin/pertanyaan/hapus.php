<?php
session_start();
include "../../koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// hapus jawaban responden yang memakai pertanyaan ini
$sql_jawaban = "DELETE FROM jawaban_responden WHERE id_pertanyaan='$id'";
mysqli_query($conn, $sql_jawaban);

// hapus opsi jawaban yang terkait dengan pertanyaan ini
$sql_opsi = "DELETE FROM opsi_jawaban WHERE id_pertanyaan='$id'";
mysqli_query($conn, $sql_opsi);

// hapus data pertanyaan utama
$sql_pert = "DELETE FROM pertanyaan WHERE id_pertanyaan='$id'";
mysqli_query($conn, $sql_pert);

header("Location: index.php");
exit;
