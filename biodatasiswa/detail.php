<?php
/**
 * detail.php
 */

require_once 'koneksi.php';
require_once 'session.php';
requireLogin();

// Cek parameter
if (!isset($_GET['nisn']) || empty($_GET['nisn'])) {
    setFlash('error', 'NISN tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$nisn = escape($_GET['nisn']);

// Ambil data siswa
$sql = "SELECT * FROM siswa WHERE nisn = '$nisn'";
$result = query($sql);

if (!$result || mysqli_num_rows($result) == 0) {
    setFlash('error', 'Data siswa tidak ditemukan!');
    header("Location: index.php");
    exit();
}

$siswa = fetch($result);
$admin = getAdminInfo();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa - <?= htmlspecialchars($siswa['nama_siswa']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky-deep: #7EC8E0;
            --sky-medium: #8FD4E8;
            --sky-soft: #B0E0F0;
            --sky-light: #C9E9F5;
            --sky-pale: #E0F2FA;
            --sky-mist: #F0F9FF;
            --ocean-dark: #3A7B8C;
            --ocean-deep: #2C5F6E;
            --sky-breeze: #D4F1F9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--sky-pale) 0%, var(--sky-light) 100%);
            min-height: 100vh;
            color: var(--ocean-dark);
        }

        .header {
            background: linear-gradient(135deg, var(--ocean-dark), var(--sky-deep));
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 20px rgba(58, 123, 140, 0.3);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo i {
            font-size: 28px;
            color: var(--sky-pale);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-logout {
            background: var(--sky-pale);
            color: var(--ocean-dark);
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(126, 200, 224, 0.3);
        }

        .container-simple {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card-simple {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(58, 123, 140, 0.12);
            margin-bottom: 20px;
            border: 1px solid rgba(126, 200, 224, 0.3);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--sky-soft);
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--sky-soft);
            margin-bottom: 20px;
        }

        .profile-name {
            font-size: 28px;
            font-weight: 700;
            color: var(--ocean-dark);
        }

        .profile-nisn {
            font-size: 16px;
            color: var(--ocean-deep);
        }

        .info-table {
            width: 100%;
            margin: 20px 0;
        }

        .info-table tr {
            border-bottom: 1px solid var(--sky-light);
        }

        .info-table td {
            padding: 15px 10px;
        }

        .info-label {
            width: 35%;
            font-weight: 600;
            color: var(--ocean-dark);
            background: var(--sky-mist);
            border-radius: 10px 0 0 10px;
        }

        .info-value {
            width: 65%;
            color: var(--ocean-deep);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--ocean-dark), var(--sky-deep));
            color: white;
            padding: 12px 28px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--ocean-deep), var(--sky-medium));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(58, 123, 140, 0.3);
        }

        .btn-secondary-custom {
            background: linear-gradient(135deg, #9E9E9E, #757575);
            color: white;
            padding: 12px 28px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-secondary-custom:hover {
            background: linear-gradient(135deg, #757575, #616161);
            transform: translateY(-2px);
        }

        .btn-warning-custom {
            background: linear-gradient(135deg, #FF9800, #F57C00);
            color: white;
            padding: 12px 28px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-warning-custom:hover {
            background: linear-gradient(135deg, #F57C00, #EF6C00);
            transform: translateY(-2px);
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding: 25px 0;
            color: var(--ocean-dark);
            border-top: 1px solid rgba(126, 200, 224, 0.4);
            font-size: 0.9rem;
        }

        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle at 15% 25%, rgba(58, 123, 140, 0.06) 1px, transparent 1px);
            background-size: 80px 80px;
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <div class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-users"></i> Biodata Siswa
            </div>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($admin['nama_lengkap']) ?></span>
                <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container-simple">
        <div class="card-simple">
            <div class="profile-header">
                <?php 
                $foto_path = 'uploads/' . $siswa['foto']; 
                if (!file_exists($foto_path) || empty($siswa['foto'])) { 
                    $foto_path = 'data:image/svg+xml;base64,' . base64_encode('<svg width="150" height="150" viewBox="0 0 150 150" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="75" cy="75" r="75" fill="#E0F2FA"/><path d="M75 55C66.5 55 59 63 59 72C59 81 66.5 89 75 89C83.5 89 91 81 91 72C91 63 83.5 55 75 55ZM50 110L50 101.25C66.5 92.5 93.5 92.5 110 101.25L110 110C93.5 118.75 66.5 118.75 50 110Z" fill="#3A7B8C"/></svg>');
                }
                ?>
                <img src="<?= $foto_path ?>" class="profile-img" alt="Foto">
                <h1 class="profile-name"><?= htmlspecialchars($siswa['nama_siswa']) ?></h1>
                <p class="profile-nisn">NISN: <?= htmlspecialchars($siswa['nisn']) ?></p>
            </div>

            <table class="info-table">
                <tr><td class="info-label"><i class="fas fa-id-card"></i> NISN</td><td class="info-value">: <?= htmlspecialchars($siswa['nisn']) ?></td></tr>
                <tr><td class="info-label"><i class="fas fa-user"></i> Nama Lengkap</td><td class="info-value">: <?= htmlspecialchars($siswa['nama_siswa']) ?></td></tr>
                <tr><td class="info-label"><i class="fas fa-graduation-cap"></i> Kelas</td><td class="info-value">: <?= htmlspecialchars($siswa['kelas']) ?></td></tr>
                <tr><td class="info-label"><i class="fas fa-phone"></i> Nomor Telepon</td><td class="info-value">: <?= htmlspecialchars($siswa['no_telp']) ?></td></tr>
                <tr><td class="info-label"><i class="fas fa-calendar-alt"></i> Tanggal Registrasi</td><td class="info-value">: <?= date('d F Y', strtotime($siswa['created_at'])) ?></td></tr>
            </table>

            <div class="action-buttons">
                <a href="edit.php?nisn=<?= $siswa['nisn'] ?>" class="btn-warning-custom">
                    <i class="fas fa-edit"></i> Edit Data
                </a>
                <a href="dashboard.php" class="btn-secondary-custom">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="footer">
            <small>&copy; <?= date('Y') ?> Biodata Siswa</small>
        </div>
    </div>
</body>
</html>