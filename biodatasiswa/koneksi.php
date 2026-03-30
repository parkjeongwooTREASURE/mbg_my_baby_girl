<?php
/**
 * =============================================
 * FILE: koneksi.php
 * FUNGSI: Koneksi ke database MySQL
 * DESKRIPSI: File ini berisi konfigurasi dan fungsi helper database
 * PT ACB Komputino - BIODATA DIRI
 * =============================================
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ujicoba');

// Membuat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8mb4");

/**
 * Fungsi: escape()
 * Deskripsi: Mencegah SQL Injection
 * Parameter: $data (string)
 * Return: string (escaped)
 */
function escape($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Fungsi: query()
 * Deskripsi: Execute query SQL
 * Parameter: $sql (string)
 * Return: mysqli_result|bool
 */
function query($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        // Log error (untuk debugging)
        error_log("Query Error: " . mysqli_error($conn));
        return false;
    }
    
    return $result;
}

/**
 * Fungsi: fetch()
 * Deskripsi: Fetch data dari result
 * Parameter: $result (mysqli_result)
 * Return: array|null
 */
function fetch($result) {
    return mysqli_fetch_assoc($result);
}

/**
 * Fungsi: fetchAll()
 * Deskripsi: Fetch semua data dari result
 * Parameter: $result (mysqli_result)
 * Return: array
 */
function fetchAll($result) {
    $data = [];
    while ($row = fetch($result)) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Fungsi: countRows()
 * Deskripsi: Hitung jumlah rows
 * Parameter: $result (mysqli_result)
 * Return: int
 */
function countRows($result) {
    return mysqli_num_rows($result);
}

/**
 * Fungsi: getLastInsertId()
 * Deskripsi: Mendapatkan ID terakhir yang di-insert
 * Return: int
 */
function getLastInsertId() {
    global $conn;
    return mysqli_insert_id($conn);
}

/**
 * Fungsi: closeConnection()
 * Deskripsi: Menutup koneksi database
 */
function closeConnection() {
    global $conn;
    mysqli_close($conn);
}

// Set error reporting untuk debugging (matikan di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>