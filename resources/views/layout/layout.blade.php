<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>สาขาวิชาวิศวกรรมซอฟต์แวร์ - มหาวิทยาลัยราชภัฏนครปฐม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #0066cc;
            --secondary-color: #66b2ff;
            --accent-color: #ff6600;
            --light-bg: #f8f9fa;
            --dark-bg: #333;
            --text-light: #fff;
            --text-dark: #333;
            --text-muted: #6c757d;
        }

        .bg-blue {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://sc.npru.ac.th/sc_major/./assets/images/major_cover/1693382011_2c0ee9d91d20a0202d5f.jpg') center/cover no-repeat;
        }

        .text-light-blue {
            color: #66b2ff;
        }

        .text-accent {
            color: #ff6600;
        }

        .text-white {
            color: #fff;
        }

        .main-hero {
            padding: 8rem 1rem;
            position: relative;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .main-hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, rgba(255, 255, 255, 0.1) 0%, rgba(0, 0, 0, 0.2) 100%);
            z-index: 1;
        }

        .main-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .section-title {
            font-weight: 700;
            border-bottom: 3px solid var(--primary-color);
            padding-bottom: 0.75rem;
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .section-title::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: var(--accent-color);
        }

        .card-custom {
            background-color: #fff;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .teacher-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--secondary-color);
            margin: 0 auto 1rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            padding: 1rem 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
        }

        .nav-link {
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: var(--secondary-color) !important;
        }

        @media (min-width: 1200px) {
            .navbar {
                padding: 1rem 280px;
            }
        }

        /* Sticky footer implementation */
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            font-family: 'Prompt', sans-serif;
        }

        .main-content {
            flex: 1 0 auto;
        }

        .footer {
            flex-shrink: 0;
            background: linear-gradient(135deg, #333 0%, #111 100%);
            color: #fff;
            margin-top: auto;
            padding: 3rem 0 1rem;
        }

        /* Custom column class for 5 items per row */
        .col-lg-2-4 {
            flex: 0 0 auto;
            width: 20%;
        }

        @media (max-width: 991.98px) {
            .col-lg-2-4 {
                width: 50%;
            }
        }

        @media (max-width: 575.98px) {
            .col-lg-2-4 {
                width: 100%;
            }
        }

        /* Image upload and display styles */
        .post-image {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Additional footer improvements */
        .footer .contact-info i {
            color: var(--secondary-color);
            width: 20px;
        }

        .footer a {
            color: #ccc;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: #ffffff !important;
            text-decoration: underline;
        }

        .footer hr {
            opacity: 0.2;
            background-color: #666;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1rem;
            }

            .main-hero {
                padding: 4rem 1rem;
            }

            .main-hero h1 {
                font-size: 2rem;
            }

            .main-hero h2 {
                font-size: 1.5rem;
            }

            .footer {
                text-align: center;
                padding: 2rem 0 1rem;
            }

            .footer .contact-info {
                margin-top: 2rem;
            }
        }

        @media (max-width: 576px) {
            .footer h3 {
                font-size: 1.2rem;
            }

            .footer p {
                font-size: 0.9rem;
            }

            .main-hero {
                padding: 3rem 1rem;
            }
        }

        /* Additional enhancements for course information display */
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #0052a3;
            border-color: #0052a3;
        }

        .btn-accent {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: white;
        }

        .btn-accent:hover {
            background-color: #e65c00;
            border-color: #e65c00;
            color: white;
        }

        .badge-category {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 30px;
        }

        .section-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 3rem;
        }

        .section-intro p {
            font-size: 1.1rem;
            color: var(--text-muted);
        }

        .career-option {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .career-option i {
            color: var(--primary-color);
            margin-right: 10px;
        }

        /* Banner section */
        .banner-section {
            margin: 2rem 0;
        }

        .banner-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <i class="fas fa-graduation-cap me-2"></i>
                    สาขาวิชาวิศวกรรมซอฟต์แวร์
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                                <i class="fas fa-home me-1"></i> หน้าหลัก
                            </a>
                        </li>
                        @auth('web')
                        <li class="nav-item">
                            <a href="{{ route('user.dashboard') }}" class="nav-link">
                                <i class="fas fa-tachometer-alt me-1"></i> แดชบอร์ด
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('user.logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-1"></i> ออกจากระบบ
                            </a>
                            <form id="logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                        @else
                        <li class="nav-item">
                            <a href="{{ route('user.login') }}" class="nav-link">
                                <i class="fas fa-user me-1"></i> เข้าสู่ระบบ
                            </a>
                        </li>
                        @endauth
                        @auth('admin')
                        <li class="nav-item">
                            <a href="{{ route('admin.posts.index') }}" class="nav-link">
                                <i class="fas fa-cog me-1"></i> ระบบจัดการ
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-1"></i> ออกจากระบบผู้ดูแล
                            </a>
                            <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                        @else
                        <li class="nav-item">
                            <a href="{{ route('admin.login') }}" class="nav-link">
                                <i class="fas fa-lock me-1"></i> ผู้ดูแลระบบ
                            </a>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <section class="main-hero bg-blue text-white">
            <div class="container main-hero-content">
                <h1 class="display-4 fw-bold">สาขาวิชาวิศวกรรมซอฟต์แวร์</h1>
                <h2 class="display-6">Bachelor of Science Program in Software Engineering</h2>
                <p class="lead">คณะวิทยาศาสตร์และเทคโนโลยี มหาวิทยาลัยราชภัฏนครปฐม</p>
                <div class="mt-4">
                    <a href="#" class="btn btn-accent btn-lg rounded-pill px-4 py-2 me-3">
                        <i class="fas fa-book me-2"></i> คู่มือหลักสูตร
                    </a>
                    <a href="#courses" class="btn btn-outline-light btn-lg rounded-pill px-4 py-2">
                        <i class="fas fa-arrow-down me-2"></i> ดูรายละเอียด
                    </a>
                </div>
            </div>
        </section>

        <!-- Banner Section -->
        <div class="banner-section">
            <div class="container">
                <div class="row g-3">
                    <div class="col-md-4">
                        <img src="https://sc.npru.ac.th/sc_major/./assets/images/major_banner/1706669700_7778ac4e41f62ef3b31c.jpg" alt="Banner 1" class="banner-img">
                    </div>
                    <div class="col-md-4">
                        <img src="https://sc.npru.ac.th/sc_major/./assets/images/major_banner/1706695485_b727e1eb5ce5b9663f9d.jpg" alt="Banner 2" class="banner-img">
                    </div>
                    <div class="col-md-4">
                        <img src="https://sc.npru.ac.th/sc_major/./assets/images/major_banner/1716485181_0bfa33ce1d136a430a0a.png" alt="Banner 3" class="banner-img">
                    </div>
                </div>
            </div>
        </div>

        <main class="container my-5">
            @yield('content')
        </main>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 col-md-6 mb-4 mb-md-0">
                    <h3 class="text-light-blue mb-3">
                        <i class="fas fa-chart-line me-2"></i> ระบบประเมินผลสัมฤทธิ์หลักสูตรวิศวกรรมซอฟต์แวร์
                    </h3>
                    <p class="mb-3">ข้อมูลหลักสูตร ข่าวสาร และกิจกรรมที่เกี่ยวข้องกับหลักสูตรวิศวกรรมซอฟต์แวร์</p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <small class="text-white">&copy; 2025 มหาวิทยาลัยราชภัฏนครปฐม</small>
                    </div>
                    @auth('admin')
                    <a href="{{ route('admin.logout') }}" class="d-block mt-3 text-light" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-1"></i> ออกจากระบบผู้ดูแล
                    </a>
                    <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    @else
                    <a href="{{ route('admin.login') }}" class="d-block mt-3 text-light">
                        <i class="fas fa-lock me-1"></i> หน้าจัดการระบบ
                    </a>
                    @endauth
                </div>
                <div class="col-lg-6 col-md-6">
                    <h3 class="text-light-blue mb-3">
                        <i class="fas fa-address-book me-2"></i> ติดต่อเรา
                    </h3>
                    <div class="contact-info">
                        <p class="mb-2">
                            <i class="fas fa-building me-2"></i>
                            <strong>ภาควิชาวิศวกรรมซอฟต์แวร์</strong>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            โทรศัพท์ 034-234567 ต่อ 1234
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            <a href="mailto:software@npru.ac.th" class="text-light text-decoration-none">software@npru.ac.th</a>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            มหาวิทยาลัยราชภัฏนครปฐม
                        </p>
                    </div>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="row">
                <div class="col-12 text-center">
                    <small class="text-white">พัฒนาโดย หลักสูตรวิศวกรรมซอฟต์แวร์ | คณะวิทยาศาสตร์และเทคโนโลยี</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>