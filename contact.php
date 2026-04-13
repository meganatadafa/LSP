<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - SMK Negeri 1 Dlanggu</title>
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

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
            box-shadow: 0 2px 10px rgba(107, 70, 193, 0.3);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .navbar-brand img {
            height: 45px;
            margin-right: 10px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
            border-radius: 5px;
            padding: 8px 16px !important;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white !important;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 50%, var(--dark-gray) 100%);
            color: white;
            padding: 80px 0 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .hero p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Contact Cards */
        .contact-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            padding: 2rem;
            height: 100%;
            margin-bottom: 2rem;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(107, 70, 193, 0.2);
        }

        .contact-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.8rem;
        }

        .contact-card h4 {
            color: var(--dark-purple);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .contact-card p {
            color: var(--dark-gray);
            margin: 0;
            line-height: 1.8;
        }

        .contact-card a {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .contact-card a:hover {
            color: var(--dark-purple);
        }

        /* Developer Section */
        .developer-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin-top: 2rem;
        }

        .developer-section h3 {
            color: var(--dark-purple);
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .developer-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .developer-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 600;
        }

        .developer-details h4 {
            color: var(--dark-gray);
            font-weight: 600;
            margin: 0 0 0.5rem 0;
        }

        .developer-details p {
            color: var(--light-purple);
            font-weight: 500;
            margin: 0;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--dark-gray) 0%, #1a202c 100%);
            color: white;
            padding: 2rem 0;
            margin-top: 4rem;
        }

        footer p {
            margin: 0;
            opacity: 0.8;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .developer-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/logo.jpeg" alt="SMK Negeri 1 Dlanggu" onerror="this.style.display='none'">
                SMK Negeri 1 Dlanggu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php"><i class="bi bi-telephone"></i> Hubungi Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Kami siap melayani dan menjawab pertanyaan Anda</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Address Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4>Alamat</h4>
                        <p>Jalan Jendral Ahmad Yani No.17<br>
                            Kedunglengkong, Jabaran,<br>
                            Pohkecik, Kec. Dlanggu,<br>
                            Kabupaten Mojokerto,<br>
                            Jawa Timur 61371</p>
                    </div>
                </div>

                <!-- Phone Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h4>Call Center</h4>
                        <p>Untuk informasi lebih lanjut,<br>hubungi kami di:</p>
                        <p><a href="tel:+62321513093"><i class="bi bi-telephone"></i> (0321) 513093</a></p>
                    </div>
                </div>

                <!-- Email Card -->
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <h4>Email</h4>
                        <p>Kami dapat dihubungi melalui email untuk pertanyaan dan informasi:</p>
                        <p><a href="mailto:info@smkn1dlanggu.sch.id"><i class="bi bi-envelope"></i> info@smkn1dlanggu.sch.id</a></p>
                    </div>
                </div>
            </div>

            <!-- Developer Section -->
            <div class="developer-section">
                <h3><i class="bi bi-code-slash"></i> Web Developer</h3>
                <div class="developer-info">
                    <div class="developer-avatar">
                        MD
                    </div>
                    <div class="developer-details">
                        <h4>Muhammad Meganata Dafa Wardana</h4>
                        <p>Web Programmer Fullstack</p>
                        <small class="text-muted">Mengembangkan sistem informasi kegiatan SMK Negeri 1 Dlanggu</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p>&copy; <?php echo date('Y'); ?> SMK Negeri 1 Dlanggu. All rights reserved.</p>
            <p class="mt-2"><small>Mencetak Generasi Unggul dan Berkarakter</small></p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>