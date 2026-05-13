<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Liên hệ - VNPT Bình Thủy</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        :root {
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-400: #60a5fa;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-900: #1e3a8a;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --green-50: #f0fdf4;
            --green-600: #16a34a;
            --purple-50: #faf5ff;
            --purple-600: #9333ea;
            --red-50: #fef2f2;
            --red-600: #dc2626;
            --orange-50: #fff7ed;
            --orange-600: #ea580c;
            --slate-50: #f8fafc;
            --slate-600: #475569;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #fff;
            color: #1f2937;
            padding-top: 0;
        }

        /* Navbar đồng bộ */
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

        /* Contact Header */
        .contact-header {
            background: #2563eb;
            padding: 5rem 0;
            color: white;
            text-align: center;
            margin-top: 76px;
            /* bù navbar */
        }

        .contact-header h1 {
            font-size: 2.25rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .contact-header h1 {
                font-size: 3rem;
            }
        }

        .contact-header p {
            color: #eff6ff;
            font-size: 1.1rem;
            max-width: 48rem;
            margin: 0 auto;
            font-weight: 500;
            line-height: 1.7;
        }

        /* About Section */
        .about-section {
            padding: 4rem 0;
            background: white;
            border-bottom: 1px solid #f8fafc;
        }

        .about-badge {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .about-title {
            font-size: 1.5rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .about-title {
                font-size: 1.875rem;
            }
        }

        .about-text {
            color: #475569;
            line-height: 1.7;
            font-size: 1rem;
        }

        .about-text .highlight {
            font-weight: 700;
            color: #2563eb;
        }

        .about-text .italic {
            font-weight: 600;
            font-style: italic;
        }

        .about-divider {
            width: 5rem;
            height: 0.25rem;
            background: #2563eb;
            margin: 1.5rem auto 0;
            border-radius: 999px;
        }

        /* Contact Info & Form Section */
        .contact-main {
            padding: 5rem 0;
            background: #f8fafc;
        }

        /* Contact cards */
        .info-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            border: 1px solid #f9fafb;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
            animation: fadeInLeft 0.5s ease both;
        }

        .info-card:nth-child(1) {
            animation-delay: 0s;
        }

        .info-card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .info-card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .info-card:nth-child(4) {
            animation-delay: 0.3s;
        }

        .info-card:nth-child(5) {
            animation-delay: 0.4s;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .icon-circle {
            width: 3rem;
            height: 3rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.2rem;
        }

        .icon-blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .icon-green {
            background: #f0fdf4;
            color: #16a34a;
        }

        .icon-purple {
            background: #faf5ff;
            color: #9333ea;
        }

        .icon-red {
            background: #fef2f2;
            color: #dc2626;
        }

        .icon-orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .info-card h3 {
            font-weight: 700;
            color: #111827;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .info-card p {
            color: #4b5563;
            font-size: 0.85rem;
            margin: 0;
        }

        /* Form card */
        .form-card {
            background: white;
            padding: 2rem;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border: 1px solid #f3f4f6;
            animation: fadeInUp 0.6s ease;
        }

        @media (min-width: 768px) {
            .form-card {
                padding: 3rem;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.875rem;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        .btn-submit {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        /* Map Section */
        .map-section {
            height: 400px;
            background: #e5e7eb;
            position: relative;
            overflow: hidden;
            filter: grayscale(1);
            transition: filter 0.5s;
        }

        .map-section:hover {
            filter: grayscale(0);
        }

        .map-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.5;
        }

        .map-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .map-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            text-align: center;
            max-width: 28rem;
            margin: 0 1rem;
            border: 1px solid #dbeafe;
        }

        .map-card i {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 1rem;
        }

        .map-card h3 {
            font-weight: 700;
            color: #111827;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .map-card p {
            color: #4b5563;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .map-card .map-link {
            color: #2563eb;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            margin-top: 1rem;
            display: inline-block;
        }

        .map-card .map-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("header.html"); ?>

    <!-- Contact Header -->
    <section class="contact-header">
        <div class="container">
            <h1>Liên Hệ Với Chúng Tôi</h1>
            <p>
                Đội ngũ chuyên gia tại VNPT Bình Thủy luôn sẵn sàng đồng hành và hỗ trợ giải đáp mọi thắc mắc của quý
                khách hàng.
            </p>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container" style="max-width: 900px;">
            <div class="text-center">
                <span class="about-badge">Về chúng tôi</span>
                <h2 class="about-title">Đơn vị cung cấp giải pháp số hàng đầu tại Bình Thủy</h2>
                <p class="about-text">
                    <span class="highlight">VNPT Bình Thủy</span> tự hào là đơn vị trực thuộc Viễn thông Cần Thơ (VNPT
                    Cần Thơ) – thành viên của Tập đoàn Bưu chính Viễn thông Việt Nam.
                    Chúng tôi là đơn vị chủ quản cung cấp hệ sinh thái dịch vụ Viễn thông và Công nghệ thông tin toàn
                    diện,
                    đáp ứng nhu cầu của khách hàng cá nhân, hộ gia đình, chính quyền địa phương và cộng đồng doanh
                    nghiệp trên địa bàn quận Bình Thủy
                    (bao gồm các phường: <span class="italic">Bình Thủy, Long Tuyền, Thới An Đông, Phước Thới</span>).
                </p>
                <div class="about-divider"></div>
            </div>
        </div>
    </section>

    <!-- Contact Info & Form -->
    <section class="contact-main">
        <div class="container">
            <div class="row g-4">
                <!-- Cột trái: Thông tin liên hệ -->
                <div class="col-lg-4">
                    <div class="info-card">
                        <div class="icon-circle icon-blue">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h3>Địa chỉ</h3>
                            <p>45/9 Lê Hồng Phong, phường Bình Thủy, thành phố Cần Thơ</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="icon-circle icon-green">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h3>Điện thoại</h3>
                            <p>0292 3815888</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="icon-circle icon-purple">
                            <i class="fa-solid fa-message"></i>
                        </div>
                        <div>
                            <h3>Tổng đài 24/7</h3>
                            <p>18001166</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="icon-circle icon-red">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h3>Email</h3>
                            <p>vnptcantho@vnpt.vn</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="icon-circle icon-orange">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h3>Làm việc</h3>
                            <p>Thứ 2 - Thứ 7: 7:30 - 17:00</p>
                        </div>
                    </div>
                </div>

                <!-- Cột phải: Form liên hệ -->
                <div class="col-lg-8">
                    <div class="form-card">
                        <h2>Gửi yêu cầu tư vấn</h2>
                        <form action="#" method="POST">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fullname" class="form-label">Họ và tên *</label>
                                    <input type="text" id="fullname" name="fullname" class="form-control"
                                        placeholder="Nguyễn Văn A" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Số điện thoại *</label>
                                    <input type="tel" id="phone" name="phone" class="form-control"
                                        placeholder="09xxxxxxxx" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="service" class="form-label">Dịch vụ quan tâm</label>
                                <select id="service" name="service" class="form-select">
                                    <option>VNPT-CA (Chữ ký số)</option>
                                    <option>VNPT Invoice (Hóa đơn điện tử)</option>
                                    <option>VNPT iBHXH</option>
                                    <option>Tư vấn tổng thể</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label">Yêu cầu của bạn</label>
                                <textarea id="message" name="message" class="form-control" rows="4"
                                    placeholder="Nội dung chi tiết..."></textarea>
                            </div>
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Gửi yêu cầu ngay</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <img src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&q=80&w=2000"
            alt="Map placeholder">
        <div class="map-overlay">
            <div class="map-card">
                <i class="fa-solid fa-location-dot"></i>
                <h3>Bản đồ VNPT Bình Thủy</h3>
                <p>45/9 Lê Hồng Phong, phường Bình Thủy, thành phố Cần Thơ</p>
                <a href="https://maps.google.com/?q=45/9+Lê+Hồng+Phong+Bình+Thủy+Cần+Thơ" target="_blank" rel="noopener"
                    class="map-link">
                    Mở trong Google Maps <i class="fa-solid fa-arrow-up-right-from-square ms-1"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <?php include("footer.html"); ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>