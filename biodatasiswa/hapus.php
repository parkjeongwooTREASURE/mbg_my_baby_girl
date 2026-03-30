<?php
/**
 * hapus.php
 */

require_once 'koneksi.php';
require_once 'session.php';
requireLogin();

if (!isset($_GET['nisn']) || empty($_GET['nisn'])) {
    setFlash('error', 'NISN tidak ditemukan!');
    header("Location: dashboard.php");
    exit();
}

$nisn = escape($_GET['nisn']);

// Ambil data foto
$sql = "SELECT foto FROM siswa WHERE nisn = '$nisn'";
$result = query($sql);

if ($result && mysqli_num_rows($result) > 0) {
    $siswa = fetch($result);
    
    // Hapus data
    $sql_delete = "DELETE FROM siswa WHERE nisn = '$nisn'";
    
    if (query($sql_delete)) {
        // Hapus file foto
        if (!empty($siswa['foto'])) {
            $foto_path = 'uploads/' . $siswa['foto'];
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
        }
        setFlash('success', 'Data siswa berhasil dihapus!');
    } else {
        setFlash('error', 'Gagal menghapus data!');
    }
} else {
    setFlash('error', 'Data tidak ditemukan!');
}

header("Location: dashboard.php");
exit();
?>