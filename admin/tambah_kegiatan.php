<?php
session_start();
include '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $gambar = '';

    // Handle image upload
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = '../assets/';
        $filename = basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Allow certain file formats
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'webp');

        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                $gambar = $filename;
            } else {
                $error = 'Gagal mengupload gambar!';
            }
        } else {
            $error = 'Format file tidak didukung! Hanya JPG, JPEG, PNG, GIF, dan WEBP yang diperbolehkan.';
        }
    }

    if (empty($error)) {
        $query = "INSERT INTO kegiatan (judul, deskripsi, gambar, tanggal) VALUES ('$judul', '$deskripsi', '$gambar', '$tanggal')";

        if (mysqli_query($conn, $query)) {
            $success = 'Data kegiatan berhasil ditambahkan!';
        } else {
            $error = 'Gagal menambahkan data kegiatan: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kegiatan - SMK Negeri 1 Dlanggu</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-purple: #6B46C1;
            --dark-purple: #553C9A;
            --light-purple: #9F7AEA;
            --gray-bg: #F7FAFC;
            --dark-gray: #2D3748;
            --light-gray: #E2E8F0;
        }

        body {
            background-color: var(--gray-bg);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
            min-height: 100vh;
            padding: 1.5rem 0;
            color: white;
            position: fixed;
            width: 280px;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .sidebar-brand img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: white;
            border-radius: 10px;
            padding: 8px;
            margin-bottom: 1rem;
        }

        .sidebar-brand h4 {
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0;
        }

        .sidebar-brand small {
            opacity: 0.8;
            font-size: 0.8rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.875rem 1.5rem;
            margin: 0.25rem 1rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .nav-link i {
            font-size: 1.1rem;
        }

        .admin-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.5rem;
            background: rgba(0, 0, 0, 0.2);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
        }

        /* Header */
        .header {
            background: white;
            border-radius: 15px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .header h2 {
            color: var(--dark-purple);
            font-weight: 600;
            margin: 0;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .form-card h3 {
            color: var(--dark-purple);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .form-label {
            color: var(--dark-gray);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid var(--light-gray);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.2rem rgba(107, 70, 193, 0.25);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(107, 70, 193, 0.4);
            color: white;
        }

        .btn-back {
            background: var(--light-gray);
            border: none;
            border-radius: 10px;
            padding: 0.875rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-gray);
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: var(--gray-bg);
            color: var(--dark-gray);
        }

        /* Alert */
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .alert-danger {
            background-color: #FEE2E2;
            color: #991B1B;
        }

        /* Preview Image */
        .image-preview {
            width: 100%;
            max-width: 300px;
            height: 200px;
            border: 2px dashed var(--light-gray);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 1rem;
            overflow: hidden;
            background: var(--gray-bg);
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .image-preview.show img {
            display: block;
        }

        .image-preview span {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="../assets/logo.jpeg" alt="SMK Negeri 1 Dlanggu" onerror="this.style.display='none'">
            <h4>Admin Panel</h4>
            <small>SMK Negeri 1 Dlanggu</small>
        </div>
        <div class="nav flex-column">
            <a href="dashboard.php" class="nav-link">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
            <a href="tambah_kegiatan.php" class="nav-link active">
                <i class="bi bi-plus-circle"></i>
                Tambah Kegiatan
            </a>
            <a href="../index.php" class="nav-link" target="_blank">
                <i class="bi bi-eye"></i>
                Lihat Website
            </a>
        </div>
        <div class="admin-info">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle"></i>
                <div>
                    <div style="font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
                    <div style="font-size: 0.75rem; opacity: 0.8;">Administrator</div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h2>Tambah Kegiatan Baru</h2>
        </div>

        <!-- Alerts -->
        <?php if ($success): ?>
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <div class="form-card">
            <h3><i class="bi bi-plus-circle me-2"></i>Form Tambah Kegiatan</h3>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="judul" class="form-label">
                            <i class="bi bi-title me-2"></i>Judul Kegiatan
                        </label>
                        <input type="text" class="form-control" id="judul" name="judul" required placeholder="Masukkan judul kegiatan">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="bi bi-text-paragraph me-2"></i>Deskripsi Kegiatan
                        </label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required placeholder="Masukkan deskripsi kegiatan"></textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal" class="form-label">
                            <i class="bi bi-calendar me-2"></i>Tanggal Kegiatan
                        </label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="gambar" class="form-label">
                            <i class="bi bi-image me-2"></i>Gambar Kegiatan
                        </label>
                        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        <div class="image-preview" id="imagePreview">
                            <span>Preview gambar akan muncul di sini</span>
                            <img id="previewImg" alt="Preview">
                        </div>
                        <small class="text-muted mt-1 d-block">Format yang didukung: JPG, JPEG, PNG, GIF, WEBP</small>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-plus-lg me-2"></i>Simpan Kegiatan
                        </button>
                        <a href="dashboard.php" class="btn btn-back">
                            <i class="bi bi-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview
        document.getElementById('gambar').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.add('show');
                }
                reader.readAsDataURL(file);
            } else {
                preview.classList.remove('show');
            }
        });
    </script>
</body>

</html>