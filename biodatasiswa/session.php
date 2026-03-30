<?php
/**
 * =============================================
 * FILE: session.php
 * FUNGSI: Mengelola session user (login/logout)
 * DESKRIPSI: File helper untuk autentikasi
 * =============================================
 */

// Start session jika belum
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi: setSession()
 * Deskripsi: Set data session
 * Parameter: $key, $value
 */
function setSession($key, $value) {
    $_SESSION[$key] = $value;
}

/**
 * Fungsi: getSession()
 * Deskripsi: Get data session
 * Parameter: $key
 * Return: mixed|null
 */
function getSession($key) {
    return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
}

/**
 * Fungsi: isLoggedIn()
 * Deskripsi: Cek apakah user sudah login
 * Return: bool
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['username']);
}

/**
 * Fungsi: requireLogin()
 * Deskripsi: Paksa user untuk login
 * Redirect ke login.php jika belum login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

/**
 * Fungsi: logout()
 * Deskripsi: Logout dan destroy session
 */
function logout() {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

/**
 * Fungsi: setFlash()
 * Deskripsi: Set flash message (one-time message)
 * Parameter: $type (success, error, warning, info), $message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Fungsi: getFlash()
 * Deskripsi: Get dan hapus flash message
 * Return: array|null
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Fungsi: getAdminInfo()
 * Deskripsi: Get informasi admin yang login
 * Return: array
 */
function getAdminInfo() {
    return [
        'id' => getSession('admin_id'),
        'username' => getSession('username'),
        'nama_lengkap' => getSession('nama_lengkap'),
        'email' => getSession('email')
    ];
}
?>