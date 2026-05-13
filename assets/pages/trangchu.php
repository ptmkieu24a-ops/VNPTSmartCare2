<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Chữ ký số & Hóa đơn điện tử VNPT Bình Thủy</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 (thay thế lucide-react) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-300: #93c5fd;
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-800: #1e40af;
            --blue-900: #1e3a8a;
            --slate-100: #f1f5f9;
            --slate-500: #64748b;
            --gray-50: #f9fafb;
            --gray-600: #4b5563;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --green-100: #dcfce7;
            --green-600: #16a34a;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            padding-top: 0;
            background: #fff;
            color: #1f2937;
            overflow-x: hidden;
        }

        /* Navbar (thêm để hoàn chỉnh trang, giống pt-16 để bù navbar fixed) */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-style: italic;
            letter-spacing: -0.5px;
            color: #1e3a8a;
        }

        .nav-link {
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.02em;
            color: #1f2937;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        /* Hero section */
        .hero-section {
            position: relative;
            height: 480px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background-color: #1d4ed8;
            margin-top: 0;
        }

        @media (min-width: 768px) {
            .hero-section {
                height: 600px;
            }
        }

        .hero-bg-img {
            position: absolute;
            inset: 0;
            z-index: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.2;
            pointer-events: none;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, #1e3a8a 0%, #1d4ed8 60%, transparent 100%);
            z-index: 10;
        }

        .hero-decorative-blob {
            position: absolute;
            right: -10%;
            top: -20%;
            width: 500px;
            height: 500px;
            background: #3b82f6;
            border-radius: 50%;
            opacity: 0.2;
            filter: blur(60px);
            z-index: 5;
        }

        .hero-content {
            position: relative;
            z-index: 20;
            width: 100%;
            padding: 2rem 0;
        }

        @media (min-width: 768px) {
            .hero-content {
                padding-top: 2.5rem;
            }
        }

        .hero-badge {
            color: #bfdbfe;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            font-size: 0.7rem;
            margin-bottom: 1rem;
            display: block;
            animation: fadeInLeft 0.8s ease-out;
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 900;
            font-style: italic;
            color: white;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
            animation: fadeInLeft 0.8s ease-out;
        }

        @media (min-width: 768px) {
            .hero-title {
                font-size: 4.5rem;
            }
        }

        .hero-title span {
            color: #93c5fd;
        }

        .hero-desc {
            font-size: 1.1rem;
            color: #eff6ff;
            font-weight: 500;
            max-width: 42rem;
            margin-bottom: 2.5rem;
            line-height: 1.7;
            animation: fadeInLeft 0.8s ease-out 0.15s both;
        }

        @media (min-width: 768px) {
            .hero-desc {
                font-size: 1.25rem;
            }
        }

        .btn-hero-primary {
            background: white;
            color: #1d4ed8;
            padding: 0.9rem 2.2rem;
            border-radius: 9999px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.75rem;
            transition: all 0.2s;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            text-decoration: none;
        }

        .btn-hero-primary:hover {
            background: #eff6ff;
            color: #1e40af;
            transform: translateY(-1px);
        }

        .btn-hero-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 0.9rem 2.2rem;
            border-radius: 9999px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.75rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Services section */
        .services-section {
            background: #f9fafb;
            padding: 5rem 0;
        }

        .section-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
        }

        .section-divider {
            width: 5rem;
            height: 4px;
            background: #2563eb;
            margin: 0 auto;
        }

        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            height: 100%;
            cursor: pointer;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            border-color: #bfdbfe;
        }

        .service-icon {
            width: 4rem;
            height: 4rem;
            background: #eff6ff;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            font-size: 1.8rem;
        }

        .service-card:hover .service-icon {
            background: #2563eb;
            color: white;
        }

        .service-card h3 {
            font-size: 1.25rem;
            font-weight: 900;
            color: #1e40af;
            letter-spacing: -0.02em;
            margin-bottom: 0.75rem;
        }

        .service-card p {
            color: #64748b;
            font-size: 0.8rem;
            font-weight: 500;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .service-link {
            color: #2563eb;
            font-weight: 700;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            text-decoration: none;
            margin-top: auto;
            transition: 0.2s;
        }

        .service-link:hover {
            text-decoration: underline;
            color: #1d4ed8;
        }

        /* Why choose us */
        .why-section {
            padding: 5rem 0;
        }

        .why-image {
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .why-heading {
            font-size: 2rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.3;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .why-heading {
                font-size: 2.5rem;
            }
        }

        .why-heading span {
            color: #2563eb;
        }

        .why-text {
            color: #4b5563;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .why-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }

        .why-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            color: #1f2937;
            font-weight: 500;
        }

        .why-list .check-icon {
            background: #dcfce7;
            color: #16a34a;
            padding: 0.25rem;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 1.8rem;
            height: 1.8rem;
            font-size: 0.9rem;
        }

        .btn-dark {
            background: #111827;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .btn-dark:hover {
            background: black;
            color: white;
            transform: translateY(-1px);
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }

            .btn-hero-primary,
            .btn-hero-outline {
                padding: 0.75rem 1.5rem;
                font-size: 0.7rem;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("header.html"); ?>

    <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px;"> <!-- bù navbar fixed -->
        <img src="../images/banner.jpg"
            alt="Business background" class="hero-bg-img">
        <div class="hero-overlay"></div>
        <div class="hero-decorative-blob"></div>

        <div class="container hero-content">
            <div class="row">
                <div class="col-lg-8 col-md-10">
                    <span class="hero-badge">Giải pháp chuyển đổi số 4.0</span>
                    <h1 class="hero-title">
                        Chữ ký số & Hóa đơn điện tử <span>VNPT</span>
                    </h1>
                    <p class="hero-desc">
                        Nâng tầm doanh nghiệp với hệ sinh thái dịch vụ số chuyên nghiệp, bảo mật và tiết kiệm chi phí
                        nhất hiện nay tại Bình Thủy.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="dexuat.php" class="btn-hero-primary">
                            Tư vấn dịch vụ phù hợp <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a href="lienhe.php" class="btn-hero-outline">
                            Liên hệ ngay
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Highlight -->
    <section class="services-section">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <h2 class="section-title">Sản Phẩm Trọng Tâm</h2>
                <div class="section-divider"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-regular fa-file-lines"></i></div>
                        <h3>VNPT-CA</h3>
                        <p>Chữ ký số USB Token truyền thống.</p>
                        <a href="chitiet.php?id=1" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-solid fa-laptop"></i></div>
                        <h3>SmartCA</h3>
                        <p>Chữ ký số từ xa ký trên thiết bị di động.</p>
                        <a href="chitiet.php?id=2" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-solid fa-shield-check"></i></div>
                        <h3>VNPT Invoice</h3>
                        <p>Hóa đơn điện tử thông minh, chuẩn TT78.</p>
                        <a href="chitiet.php?id=3" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-regular fa-circle-check"></i></div>
                        <h3>VNPT iBHXH</h3>
                        <p>Kê khai bảo hiểm xã hội qua mạng.</p>
                        <a href="chitiet.php?id=4" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1600880212319-78d7e52b212e?auto=format&fit=crop&q=80&w=1000"
                        alt="Professional team" class="why-image">
                </div>
                <div class="col-lg-6">
                    <h2 class="why-heading">
                        Vì sao nên chọn dịch vụ <span>VNPT Bình Thủy</span>?
                    </h2>
                    <p class="why-text">
                        Chúng tôi không chỉ cung cấp dịch vụ, chúng tôi cung cấp sự tin cậy và giải pháp tối ưu cho hàng
                        ngàn doanh nghiệp tại Cần Thơ.
                    </p>
                    <ul class="why-list">
                        <li>
                            <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                            Đơn vị chứng thực chữ ký số đầu tiên được cấp phép tại Việt Nam.
                        </li>
                        <li>
                            <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                            Hệ thống hạ tầng mạng lưới rộng khắp, hỗ trợ trực tiếp tại địa bàn.
                        </li>
                        <li>
                            <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                            Tổng đài hỗ trợ 24/7 miễn phí giải đáp mọi thắc mắc.
                        </li>
                        <li>
                            <span class="check-icon"><i class="fa-solid fa-check"></i></span>
                            Công nghệ bảo mật hàng đầu, đạt chuẩn quốc tế.
                        </li>
                    </ul>
                    <a href="/lienhe" class="btn-dark">
                        Đặt lịch gặp tư vấn <i class="fa-solid fa-calendar-check ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include("footer.html"); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>