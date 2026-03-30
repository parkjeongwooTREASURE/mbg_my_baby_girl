<?php
/**
 * =============================================
 * FILE 7: edit.php
 * FUNGSI: Form edit data siswa
 * =============================================
 */
?>
<?php
require_once 'koneksi.php';
require_once 'session.php';
requireLogin();

// Cek parameter NISN
if (!isset($_GET['nisn'])) {
    header("Location: dashboard.php");
    exit();
}

$nisn = escape($_GET['nisn']);

// Ambil data siswa
$sql = "SELECT * FROM siswa WHERE nisn = '$nisn'";
$result = query($sql);

if (countRows($result) == 0) {
    setFlash('error', 'Data siswa tidak ditemukan!');
    header("Location: dashboard.php");
    exit();
}

$siswa = fetch($result);
$error = '';

// Proses Update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_siswa = escape($_POST['nama_siswa']);
    $kelas = escape($_POST['kelas']);
    $alamat = escape($_POST['alamat']);
    $no_telp = escape($_POST['no_telp']);
    $email = escape($_POST['email']);
    $foto = $siswa['foto']; // Default foto lama
    
    // Handle upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = $nisn . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $new_filename)) {
                // Hapus foto lama jika bukan default
                if ($siswa['foto'] != 'default.jpg' && file_exists('uploads/' . $siswa['foto'])) {
                    unlink('uploads/' . $siswa['foto']);
                }
                $foto = $new_filename;
            }
        }
    }
    
    $sql_update = "UPDATE siswa SET 
                   nama_siswa = '$nama_siswa',
                   kelas = '$kelas',
                   alamat = '$alamat',
                   no_telp = '$no_telp',
                   email = '$email',
                   foto = '$foto'
                   WHERE nisn = '$nisn'";
    
    if (query($sql_update)) {
        setFlash('success', 'Data siswa berhasil diupdate!');
        header("Location: dashboard.php");
        exit();
    } else {
        $error = 'Gagal mengupdate data!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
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
            padding: 20px 0;
        }
        
        .container {
            max-width: 900px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(58, 123, 140, 0.2);
            overflow: hidden;
            background-color: white;
            margin-top: 30px;
        }
        
        .card-header {
            background: linear-gradient(to right, var(--ocean-dark), var(--sky-deep));
            border-bottom: none;
            padding: 25px 30px;
            position: relative;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, var(--sky-soft), var(--ocean-deep));
        }
        
        .card-header h5 {
            margin: 0;
            font-weight: 700;
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            letter-spacing: 0.5px;
        }
        
        .card-header i {
            margin-right: 12px;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .card-body {
            padding: 35px 30px;
            background-color: #FFFEFB;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--ocean-dark);
            margin-bottom: 10px;
            font-size: 15px;
        }
        
        .form-control, .form-select {
            border: 2px solid var(--sky-soft);
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            background-color: white;
            font-size: 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--sky-deep);
            box-shadow: 0 0 0 0.3rem rgba(126, 200, 224, 0.2);
            background-color: #FFFDF8;
        }
        
        .form-control[readonly] {
            background-color: var(--sky-mist);
            color: var(--ocean-dark);
            border-color: var(--sky-soft);
            cursor: not-allowed;
        }
        
        .btn-warning {
            background: linear-gradient(to right, var(--ocean-dark), var(--sky-deep));
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .btn-warning:hover {
            background: linear-gradient(to right, var(--ocean-deep), var(--sky-medium));
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(58, 123, 140, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(to right, #9E9E9E, #757575);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(to right, #757575, #616161);
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(117, 117, 117, 0.2);
        }
        
        .alert-danger {
            background: linear-gradient(to right, #F8D7DA, #F5C6CB);
            border: 2px solid #F1B0B7;
            color: #721C24;
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 30px;
            border-left: 6px solid #DC3545;
        }
        
        .text-danger {
            color: #C75252 !important;
            font-weight: 600;
        }
        
        .text-muted {
            color: var(--ocean-dark) !important;
            font-size: 13px;
            margin-top: 6px;
            display: block;
            font-style: italic;
            opacity: 0.7;
        }
        
        .photo-info {
            background-color: var(--sky-mist);
            border: 2px dashed var(--sky-soft);
            border-radius: 8px;
            padding: 12px 15px;
            margin-top: 8px;
            color: var(--ocean-dark);
            font-size: 14px;
        }
        
        .photo-info i {
            color: var(--sky-deep);
            margin-right: 8px;
        }
        
        .row {
            margin-bottom: 25px;
        }
        
        .mb-3 {
            margin-bottom: 1.8rem !important;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        select.form-select {
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 25px 20px;
            }
            
            .card-header {
                padding: 20px 25px;
            }
            
            .card-header i {
                padding: 8px;
                width: 36px;
                height: 36px;
            }
            
            .btn-warning, .btn-secondary {
                width: 100%;
                margin-bottom: 15px;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column;
            }
            
            .row {
                margin-bottom: 20px;
            }
        }
        
        .form-select option:checked {
            background-color: var(--sky-pale);
            color: var(--ocean-dark);
            font-weight: 500;
        }
        
        .form-select option:hover {
            background-color: var(--sky-light) !important;
        }
        
        /* Animation for page load */
        .card {
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Required field styling */
        .required-star {
            color: #FF5252;
            font-weight: bold;
            margin-left: 3px;
        }
        
        /* Photo preview styling */
        .photo-preview-container {
            display: none;
            margin-top: 15px;
            text-align: center;
        }
        
        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            border: 3px solid var(--sky-soft);
            object-fit: cover;
            margin-bottom: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .preview-label {
            color: var(--ocean-dark);
            font-size: 13px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-edit"></i> Edit Data Siswa</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" id="editForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NISN</label>
                            <input type="text" class="form-control" value="<?= $siswa['nisn'] ?>" readonly>
                            <small class="text-muted">Nomor Induk Siswa Nasional tidak dapat diubah</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Siswa <span class="required-star">*</span></label>
                            <input type="text" name="nama_siswa" class="form-control" 
                                   value="<?= htmlspecialchars($siswa['nama_siswa']) ?>" required
                                   placeholder="Masukkan nama lengkap siswa">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kelas <span class="required-star">*</span></label>
                            <select name="kelas" class="form-select" required>
                                <option value="" disabled selected hidden>-- Pilih Kelas --</option>
                                <option value="XII RPL " <?= $siswa['kelas'] == 'X RPL ' ? 'selected' : '' ?>>X RPL </option>
                                <option value="XII MPLB" <?= $siswa['kelas'] == 'XI RPL' ? 'selected' : '' ?>>XI RPL</option>
                                <option value="XII AKL" <?= $siswa['kelas'] == 'XII RPL' ? 'selected' : '' ?>>XII RPL</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="tel" name="no_telp" class="form-control" 
                                   value="<?= $siswa['no_telp'] ?>" 
                                   placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" 
                                  placeholder="Masukkan alamat lengkap siswa"><?= htmlspecialchars($siswa['alamat']) ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= $siswa['email'] ?>" 
                                   placeholder="contoh@email.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Foto Baru (Opsional)</label>
                            <input type="file" name="foto" class="form-control" 
                                   accept="image/*" id="photoInput">
                            <div class="photo-info">
                                <i class="fas fa-image"></i>
                                Foto saat ini: <strong><?= $siswa['foto'] ?></strong>
                            </div>
                            <div class="photo-preview-container" id="photoPreview">
                                <img src="" alt="Preview Foto Baru" class="photo-preview" id="previewImage">
                                <div class="preview-label">Preview Foto Baru</div>
                            </div>
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Format: JPG, JPEG, PNG (Maks. 2MB)</small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Photo preview functionality
        document.getElementById('photoInput').addEventListener('change', function(e) {
            const previewContainer = document.getElementById('photoPreview');
            const previewImage = document.getElementById('previewImage');
            
            if (this.files && this.files[0]) {
                // Validasi ukuran file (maks 2MB)
                if (this.files[0].size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2MB!');
                    this.value = '';
                    previewContainer.style.display = 'none';
                    return;
                }
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                
                reader.onloadend = function() {
                    previewImage.style.opacity = '1';
                }
                
                previewImage.style.opacity = '0.5';
                reader.readAsDataURL(this.files[0]);
            } else {
                previewContainer.style.display = 'none';
            }
        });
        
        // Form validation
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#DC3545';
                    field.style.boxShadow = '0 0 0 0.25rem rgba(220, 53, 69, 0.25)';
                    isValid = false;
                    
                    // Scroll ke field yang error
                    if (!field.scrolledIntoView) {
                        field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        field.scrolledIntoView = true;
                    }
                } else {
                    field.style.borderColor = '';
                    field.style.boxShadow = '';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                const errorAlert = document.createElement('div');
                errorAlert.className = 'alert alert-danger mt-3';
                errorAlert.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Harap isi semua field yang wajib diisi!';
                
                // Hapus alert sebelumnya jika ada
                const existingAlert = this.querySelector('.alert-danger:not(.permanent)');
                if (existingAlert) {
                    existingAlert.remove();
                }
                
                // Tambahkan alert di atas form
                const firstElement = this.firstElementChild;
                this.insertBefore(errorAlert, firstElement);
                
                // Scroll ke atas form
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
        
        // Reset validation on input
        document.querySelectorAll('[required]').forEach(field => {
            field.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.style.borderColor = '';
                    this.style.boxShadow = '';
                }
            });
        });
    </script>
</body>
</html>