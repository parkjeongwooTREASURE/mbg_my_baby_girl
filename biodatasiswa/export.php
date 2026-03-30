<?php
/**
 * =============================================
 * FILE 10: export.php
 * FUNGSI: Export data siswa ke CSV
 * =============================================
 */
?>
<?php
require_once 'koneksi.php';
require_once 'session.php';
requireLogin();

// Ambil semua data siswa
$sql = "SELECT * FROM siswa ORDER BY nama_siswa ASC";
$result = query($sql);
$daftar_siswa = fetchAll($result);

// Set header untuk download CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=biodata_siswa_' . date('Y-m-d') . '.csv');

// Buat output stream
$output = fopen('php://output', 'w');

// Header CSV
fputcsv($output, ['NISN', 'Nama Siswa', 'Kelas', 'Alamat', 'No. Telp', 'Email', 'Tanggal Daftar']);

// Data CSV
foreach ($daftar_siswa as $siswa) {
    fputcsv($output, [
        $siswa['nisn'],
        $siswa['nama_siswa'],
        $siswa['kelas'],
        $siswa['alamat'],
        $siswa['no_telp'],
        $siswa['email'],
        date('d-m-Y', strtotime($siswa['created_at']))
    ]);
}

fclose($output);
exit();
?>