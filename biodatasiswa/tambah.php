<?php
/**
 * =============================================
 * FILE 6: tambah.php
 * FUNGSI: Form tambah siswa baru
 * =============================================
 */
?>
<?php
require_once 'koneksi.php';
require_once 'session.php';
requireLogin();

$error = '';

// Proses Form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn = escape($_POST['nisn']);
    $nama_siswa = escape($_POST['nama_siswa']);
    $kelas = escape($_POST['kelas']);
    $alamat = escape($_POST['alamat']);
    $no_telp = escape($_POST['no_telp']);
    $email = escape($_POST['email']);
    
    // Handle upload foto
    $foto = 'default.jpg';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = $nisn . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $new_filename)) {
                $foto = $new_filename;
            }
        }
    }
    
    // Cek NISN sudah ada atau belum
    $cek = query("SELECT nisn FROM siswa WHERE nisn = '$nisn'");
    if (countRows($cek) > 0) {
        $error = 'NISN sudah terdaftar!';
    } else {
        $sql = "INSERT INTO siswa (nisn, nama_siswa, kelas, alamat, no_telp, email, foto) 
                VALUES ('$nisn', '$nama_siswa', '$kelas', '$alamat', '$no_telp', '$email', '$foto')";
        
        if (query($sql)) {
            setFlash('success', 'Data siswa berhasil ditambahkan!');
            header("Location: dashboard.php");
            exit();
        } else {
            $error = 'Gagal menambahkan data!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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
        
        body {
            background: linear-gradient(135deg, var(--sky-pale) 0%, var(--sky-light) 100%);
            min-height: 100vh;
        }
        
        .container {
            padding-top: 20px;
            padding-bottom: 40px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(58, 123, 140, 0.2);
            overflow: hidden;
            background-color: white;
        }
        
        .card-header {
            background: linear-gradient(to right, var(--ocean-dark), var(--sky-deep));
            border-bottom: none;
            padding: 20px 30px;
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .card-header i {
            margin-right: 10px;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--ocean-dark);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid var(--sky-soft);
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s;
            background-color: var(--sky-mist);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--sky-deep);
            box-shadow: 0 0 0 0.25rem rgba(126, 200, 224, 0.25);
            background-color: white;
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--ocean-dark), var(--sky-deep));
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, var(--ocean-deep), var(--sky-medium));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(58, 123, 140, 0.3);
        }
        
        .btn-secondary {
            background-color: var(--sky-soft);
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 500;
            color: var(--ocean-dark);
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            background-color: var(--sky-deep);
            color: white;
            transform: translateY(-2px);
        }
        
        .alert-danger {
            background-color: #F8D7DA;
            border: 2px solid #F1B0B7;
            color: #721C24;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
        }
        
        .text-danger {
            color: #C75252 !important;
        }
        
        .text-muted {
            color: var(--ocean-dark) !important;
            opacity: 0.7;
        }
        
        small {
            font-size: 0.875em;
            margin-top: 5px;
            display: block;
        }
        
        h5 {
            color: var(--ocean-dark);
        }
        
        .row {
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 20px;
            }
            
            .card-header {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-user-plus"></i> Tambah Data Siswa</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NISN <span class="text-danger">*</span></label>
                            <input type="text" name="nisn" class="form-control" required maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama_siswa" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <select name="kelas" class="form-select" required>
                                <option value="" disabled selected hidden>-- Pilih Kelas --</option>
                                <option value="XII RPL ">X RPL </option>
                                <option value="XII MPLB ">XI RPL </option>
                                <option value="XII AKL">XII RPL</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telp</label>
                            <input type="tel" name="no_telp" class="form-control" maxlength="15">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto Siswa</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, JPEG, PNG (Maks. 2MB)</small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>