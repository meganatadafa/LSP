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

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $delete_query = "DELETE FROM kegiatan WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
        $success = 'Data kegiatan berhasil dihapus!';
    } else {
        $error = 'Gagal menghapus data kegiatan!';
    }
}

// Fetch all activities ordered by date (newest first)
$query = "SELECT * FROM kegiatan ORDER BY tanggal DESC, created_at DESC";
$result = mysqli_query($conn, $query);
$total_activities = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrator - SMK Negeri 1 Dlanggu</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 {
            color: var(--dark-purple);
            font-weight: 600;
            margin: 0;
        }

        .btn-logout {
            background: linear-gradient(135deg, #DC2626, #991B1B);
            border: none;
            border-radius: 10px;
            padding: 0.625rem 1.5rem;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 38, 38, 0.4);
            color: white;
        }

        /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(107, 70, 193, 0.15);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-purple);
            margin: 0;
        }

        .stats-label {
            color: var(--dark-gray);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .table-header h3 {
            color: var(--dark-purple);
            font-weight: 600;
            margin: 0;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
            border: none;
            border-radius: 10px;
            padding: 0.625rem 1.5rem;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(107, 70, 193, 0.4);
            color: white;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--gray-bg);
            color: var(--dark-gray);
            font-weight: 600;
            border: none;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--light-gray);
        }

        .table tbody tr:hover {
            background: var(--gray-bg);
        }

        .table img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn-action {
            padding: 0.375rem 0.75rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #FEF3C7;
            color: #92400E;
            border: none;
        }

        .btn-edit:hover {
            background: #FDE68A;
        }

        .btn-delete {
            background: #FEE2E2;
            color: #991B1B;
            border: none;
        }

        .btn-delete:hover {
            background: #FECACA;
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

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--dark-gray);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--light-purple);
            margin-bottom: 1rem;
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

            .table-responsive {
                font-size: 0.875rem;
            }

            .table img {
                width: 60px;
                height: 45px;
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
            <a href="dashboard.php" class="nav-link active">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
            <a href="tambah_kegiatan.php" class="nav-link">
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
            <div>
                <h2>Dashboard Administrator</h2>
                <p class="mb-0 text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
            </div>
            <a href="logout.php" class="btn btn-logout">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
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

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <h3 class="stats-number"><?php echo $total_activities; ?></h3>
                    <p class="stats-label">Total Kegiatan</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #10B981, #059669);">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <h3 class="stats-number"><?php echo $total_activities; ?></h3>
                    <p class="stats-label">Kegiatan Aktif</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card">
                    <div class="stats-icon" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3 class="stats-number">24/7</h3>
                    <p class="stats-label">Sistem Online</p>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <div class="table-header">
                <h3>Daftar Kegiatan</h3>
                <a href="tambah_kegiatan.php" class="btn btn-add">
                    <i class="bi bi-plus-lg"></i> Tambah Kegiatan
                </a>
            </div>

            <?php if ($total_activities > 0): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <?php if ($row['gambar']): ?>
                                            <img src="../assets/<?php echo htmlspecialchars($row['gambar']); ?>"
                                                alt="<?php echo htmlspecialchars($row['judul']); ?>"
                                                onerror="this.src='https://via.placeholder.com/80x60?text=No+Image'">
                                        <?php else: ?>
                                            <img src="https://via.placeholder.com/80x60?text=No+Image" alt="No Image">
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['judul']); ?></strong><br>
                                        <small class="text-muted"><?php echo substr(htmlspecialchars($row['deskripsi']), 0, 100); ?>...</small>
                                    </td>
                                    <td><?php echo date('d F Y', strtotime($row['tanggal'])); ?></td>
                                    <td>
                                        <a href="edit_kegiatan.php?id=<?php echo $row['id']; ?>" class="btn btn-action btn-edit">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="dashboard.php?action=delete&id=<?php echo $row['id']; ?>"
                                            class="btn btn-action btn-delete"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Belum ada data kegiatan</h4>
                    <p>Silakan tambahkan kegiatan baru melalui tombol "Tambah Kegiatan"</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>