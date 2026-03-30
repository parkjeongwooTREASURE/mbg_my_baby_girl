<?php
/**
 * =============================================
 * FILE: dashboard.php - MILKY BROWN VERSION
 * TEMA: Cokelat Susu (Coffee Theme)
 * Layout: Minimalis & Clean
 * =============================================
 */

require_once 'koneksi.php';
require_once 'session.php';
requireLogin();

// Get data
$admin = getAdminInfo();
$search = isset($_GET['search']) ? escape($_GET['search']) : '';

if ($search) {
    $sql = "SELECT * FROM siswa WHERE nisn LIKE '%$search%' OR nama_siswa LIKE '%$search%' ORDER BY nama_siswa ASC";
} else {
    $sql = "SELECT * FROM siswa ORDER BY nama_siswa ASC";
}

$result = query($sql);
$daftar_siswa = fetchAll($result);

// Statistik
$total = query("SELECT COUNT(*) as total FROM siswa");
$total_siswa = fetch($total)['total'];

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Biodata Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ===== COLOR PALETTE - SKYBLUE THEME ===== */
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
            --white-cream: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--sky-pale) 0%, var(--sky-light) 100%);
            min-height: 100vh;
            color: var(--ocean-dark);
        }

        /* ===== HEADER SIMPLE ===== */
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
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: white;
            color: var(--ocean-deep);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(126, 200, 224, 0.3);
        }

        /* ===== CONTAINER SIMPLE ===== */
        .container-simple {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* ===== CARD SIMPLE ===== */
        .card-simple {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(58, 123, 140, 0.12);
            margin-bottom: 20px;
            border: 1px solid rgba(126, 200, 224, 0.3);
        }

        /* ===== STATS BOX ===== */
        .stats-box {
            background: linear-gradient(135deg, var(--ocean-dark) 0%, var(--sky-deep) 100%);
            color: white;
            padding: 35px 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(58, 123, 140, 0.25);
            position: relative;
            overflow: hidden;
        }

        .stats-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stats-box i {
            font-size: 48px;
            color: var(--sky-pale);
            margin-bottom: 15px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .stats-box h1 {
            font-size: 52px;
            margin: 10px 0;
            font-weight: 800;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .stats-box p {
            margin: 0;
            font-size: 18px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* ===== TOOLBAR ===== */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px 12px 50px;
            border: 2px solid var(--sky-soft);
            border-radius: 25px;
            outline: none;
            transition: all 0.3s;
            background: var(--sky-mist);
            color: var(--ocean-dark);
            font-size: 1rem;
            font-weight: 500;
        }

        .search-box input:focus {
            border-color: var(--sky-deep);
            background: white;
            box-shadow: 0 0 0 3px rgba(126, 200, 224, 0.25);
        }

        .search-box::before {
            content: '🔍';
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ocean-dark);
            font-size: 1.1rem;
            opacity: 0.7;
        }

        /* ===== BUTTONS ===== */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--ocean-dark), var(--sky-deep));
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(58, 123, 140, 0.25);
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, var(--ocean-deep), var(--sky-medium));
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(58, 123, 140, 0.35);
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.25);
        }

        .btn-success-custom:hover {
            background: linear-gradient(135deg, #388E3C, #1B5E20);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.35);
        }

        /* ===== TABLE SIMPLE ===== */
        .table-simple {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(58, 123, 140, 0.1);
        }

        .table-simple thead {
            background: linear-gradient(135deg, var(--sky-mist), var(--sky-light));
        }

        .table-simple th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 700;
            color: var(--ocean-dark);
            border-bottom: 2px solid var(--sky-soft);
            font-size: 1.05rem;
        }

        .table-simple td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--sky-light);
        }

        .table-simple tbody tr {
            transition: all 0.2s;
            background: white;
        }

        .table-simple tbody tr:hover {
            background: var(--sky-mist);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(58, 123, 140, 0.1);
        }

        /* ===== FOTO SISWA ===== */
        .foto-siswa {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid var(--sky-soft);
            box-shadow: 0 3px 10px rgba(58, 123, 140, 0.15);
            transition: all 0.3s ease;
        }

        .foto-siswa:hover {
            transform: scale(1.05);
            border-color: var(--sky-deep);
        }

        /* ===== BADGE ===== */
        .badge-kelas {
            background: linear-gradient(135deg, var(--sky-mist), var(--sky-light));
            color: var(--ocean-dark);
            padding: 6px 16px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            border: 1px solid var(--sky-soft);
        }

        /* ===== ACTION BUTTONS ===== */
        .btn-action {
            padding: 10px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin: 0 3px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .btn-info {
            background: rgba(33, 150, 243, 0.1);
            color: #2196F3;
            border: 1px solid rgba(33, 150, 243, 0.3);
        }

        .btn-warning {
            background: rgba(255, 152, 0, 0.1);
            color: #FF9800;
            border: 1px solid rgba(255, 152, 0, 0.3);
        }

        .btn-danger {
            background: rgba(244, 67, 54, 0.1);
            color: #F44336;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }

        .btn-action:hover {
            transform: translateY(-2px) scale(1.1);
        }

        .btn-info:hover {
            background: #2196F3;
            color: white;
            box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
        }

        .btn-warning:hover {
            background: #FF9800;
            color: white;
            box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);
        }

        .btn-danger:hover {
            background: #F44336;
            color: white;
            box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);
        }

        /* ===== ALERT ===== */
        .alert-simple {
            padding: 18px 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.4s ease-out;
            border-left: 5px solid transparent;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: #2E7D32;
            border-left-color: #4CAF50;
        }

        .alert-error {
            background: rgba(244, 67, 54, 0.1);
            color: #C62828;
            border-left-color: #F44336;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 70px 25px;
            color: var(--ocean-dark);
        }

        .empty-state i {
            font-size: 80px;
            margin-bottom: 25px;
            color: var(--sky-soft);
            opacity: 0.7;
        }

        .empty-state h4 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--ocean-dark);
            font-weight: 700;
        }

        /* ===== FOOTER ===== */
        .footer {
            text-align: center;
            margin-top: 40px;
            padding: 25px 0;
            color: var(--ocean-dark);
            font-size: 0.95rem;
            border-top: 1px solid rgba(126, 200, 224, 0.4);
        }

        .footer small {
            font-weight: 500;
            letter-spacing: 0.5px;
            opacity: 0.8;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .toolbar {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .search-box {
                width: 100%;
                min-width: auto;
            }

            .table-simple {
                font-size: 14px;
            }

            .table-simple th,
            .table-simple td {
                padding: 12px 8px;
            }

            .btn-action {
                padding: 8px 10px;
                margin: 0 2px;
            }

            .empty-state i {
                font-size: 60px;
            }
        }

        /* ===== BACKGROUND PATTERN ===== */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 15% 25%, rgba(58, 123, 140, 0.06) 1px, transparent 1px),
                radial-gradient(circle at 85% 75%, rgba(126, 200, 224, 0.06) 2px, transparent 2px);
            background-size: 80px 80px;
            pointer-events: none;
            z-index: -1;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <!-- Background pattern -->
    <div class="bg-pattern"></div>

    <!-- HEADER -->
    <div class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-users"></i>Biodata Siswa
            </div>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($admin['nama_lengkap']) ?></span>
                <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container-simple">
        <!-- ALERT -->
        <?php if ($flash): ?>
            <div class="alert-simple alert-<?= $flash['type'] == 'success' ? 'success' : 'error' ?>">
                <i class="fas fa-<?= $flash['type'] == 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
        <?php endif; ?>

        <!-- STATS -->
        <div class="stats-box">
            <i class="fas fa-users"></i>
            <h1><?= $total_siswa ?></h1>
            <p>Total Siswa Terdaftar</p>
        </div>

        <!-- TOOLBAR -->
        <div class="card-simple">
            <div class="toolbar">
                <div class="search-box">
                    <form method="GET" style="display: flex; gap: 12px;">
                        <input type="text" 
                               name="search" 
                               placeholder="Cari NISN, Nama, atau Kelas..." 
                               value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn-primary-custom">Cari</button>
                        <?php if ($search): ?>
                            <a href="dashboard.php" class="btn-primary-custom">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="tambah.php" class="btn-primary-custom">
                        <i class="fas fa-plus"></i> Tambah Siswa
                    </a>
                    <a href="export.php" class="btn-success-custom">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="card-simple">
            <?php if (count($daftar_siswa) > 0): ?>
                <table class="table-simple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>No. Telp</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($daftar_siswa as $siswa): 
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?php 
                                    $foto_path = 'uploads/' . $siswa['foto']; 
                                    if (!file_exists($foto_path) || empty($siswa['foto'])) { 
                                        $foto_path = 'data:image/svg+xml;base64,' . base64_encode('<svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="30" fill="#E0F2FA"/><path d="M30 22C26.5 22 23.5 25.5 23.5 30C23.5 34.5 26.5 38 30 38C33.5 38 36.5 34.5 36.5 30C36.5 25.5 33.5 22 30 22ZM20 44L20 40.5C26.75 37 37.25 37 44 40.5L44 44C37.25 47.5 26.75 47.5 20 44Z" fill="#3A7B8C"/></svg>');
                                    }
                                    ?>
                                    <img src="<?= $foto_path ?>" class="foto-siswa" alt="Foto <?= htmlspecialchars($siswa['nama_siswa']) ?>">
                                </td>
                                <td><strong><?= htmlspecialchars($siswa['nisn']) ?></strong></td>
                                <td><?= htmlspecialchars($siswa['nama_siswa']) ?></td>
                                <td><span class="badge-kelas"><?= htmlspecialchars($siswa['kelas']) ?></span></td>
                                <td><?= htmlspecialchars($siswa['no_telp']) ?></td>
                                <td style="white-space: nowrap;">
                                    <a href="detail.php?nisn=<?= $siswa['nisn'] ?>" 
                                       class="btn-action btn-info" 
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit.php?nisn=<?= $siswa['nisn'] ?>" 
                                       class="btn-action btn-warning" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="hapus.php?nisn=<?= $siswa['nisn'] ?>" 
                                       class="btn-action btn-danger" 
                                       title="Hapus"
                                       onclick="return confirm('Yakin hapus siswa ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <h4><?= $search ? 'Data tidak ditemukan' : 'Belum ada data siswa' ?></h4>
                    <p>
                        <?php if ($search): ?>
                            Tidak ada siswa yang cocok dengan pencarian "<?= htmlspecialchars($search) ?>"
                        <?php else: ?>
                            Mulai dengan menambahkan data siswa pertama Anda.
                        <?php endif; ?>
                    </p>
                    <?php if (!$search): ?>
                        <a href="tambah.php" class="btn-primary-custom" style="margin-top: 20px;">
                            <i class="fas fa-plus"></i> Tambah Siswa Pertama
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <small>&copy; <?= date('Y') ?> Biodata Siswa</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto hide alert
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert-simple');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                alert.style.transition = 'all 0.3s ease';
                setTimeout(() => alert.remove(), 300);
            });
        }, 4000);

        // Submit search on enter
        const searchInput = document.querySelector('.search-box input');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.closest('form').submit();
                }
            });
        }

        // Sky animation on logo hover
        const logoIcon = document.querySelector('.logo i');
        if (logoIcon) {
            logoIcon.addEventListener('mouseenter', function() {
                this.style.transform = 'rotate(5deg) scale(1.1)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            logoIcon.addEventListener('mouseleave', function() {
                this.style.transform = 'rotate(0deg) scale(1)';
            });
        }
    </script>
</body>
</html>