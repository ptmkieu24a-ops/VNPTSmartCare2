<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Chi tiết dịch vụ - VNPT Bình Thủy</title>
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
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --green-400: #4ade80;
            --yellow-400: #facc15;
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

        .page-container {
            padding-top: 7rem;
            /* bù navbar */
            padding-bottom: 5rem;
            min-height: 100vh;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: #2563eb;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.75rem;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 2rem;
        }

        .back-link:hover {
            transform: translateX(-4px);
            color: #1d4ed8;
        }

        .back-link i {
            transition: transform 0.2s;
            margin-right: 0.5rem;
        }

        .back-link:hover i {
            transform: scale(1.2);
        }

        .badge-trust {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 1rem;
        }

        .service-title {
            font-size: 2rem;
            font-weight: 800;
            color: #111827;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .service-title {
                font-size: 3.25rem;
            }
        }

        .service-description {
            font-size: 1.1rem;
            color: #4b5563;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            background: white;
            padding: 1rem;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border: 1px solid #f9fafb;
        }

        .feature-item .check-badge {
            background: #dbeafe;
            color: #2563eb;
            padding: 0.25rem;
            border-radius: 0.5rem;
            flex-shrink: 0;
            display: flex;
        }

        .feature-item span {
            font-size: 0.875rem;
            font-weight: 500;
            color: #374151;
        }

        .commitment-card {
            background: #1e3a8a;
            border-radius: 1.5rem;
            padding: 2rem;
            color: white;
        }

        .commitment-card h3 {
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .commitment-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .commitment-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .commitment-list i:first-child {
            font-size: 1.2rem;
        }

        .pricing-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            border: 1px solid #f3f4f6;
        }

        .pricing-header {
            background: #f9fafb;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .pricing-header h3 {
            font-weight: 700;
            font-size: 1.25rem;
            color: #111827;
            text-align: center;
        }

        .pricing-body {
            padding: 2rem;
        }

        .pricing-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 1rem;
            border: 1px solid #f3f4f6;
            margin-bottom: 0.75rem;
            transition: all 0.2s;
        }

        .pricing-row:hover {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .pricing-row .duration {
            font-weight: 700;
        }

        .pricing-row .price {
            font-weight: 800;
            font-size: 1.1rem;
        }

        .pricing-row:hover .price,
        .pricing-row:hover .duration {
            color: white;
        }

        .register-box {
            margin-top: 2rem;
            background: #eff6ff;
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            border: 1px solid #bfdbfe;
        }

        .register-box p {
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 1rem;
        }

        .btn-register {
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
            gap: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
            transition: background 0.2s;
        }

        .btn-register:hover {
            background: #1d4ed8;
        }

        .note-text {
            font-size: 0.7rem;
            color: #2563eb;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 1rem;
        }

        /* Animation khi load nội dung */
        .content-left,
        .content-right {
            opacity: 0;
            animation: fadeSlideUp 0.6s ease forwards;
        }

        .content-right {
            animation-delay: 0.15s;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("header.html"); ?>

    <main class="page-container">
        <div class="container" style="max-width: 1200px;">
            <!-- Nút quay lại -->
            <a href="javascript:history.back()" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>

            <div class="row g-5">
                <!-- Cột trái: nội dung -->
                <div class="col-lg-7 content-left">
                    <div id="serviceContent">
                        <!-- Sẽ được đổ bằng JavaScript -->
                    </div>
                </div>

                <!-- Cột phải: bảng giá & đăng ký -->
                <div class="col-lg-5 content-right">
                    <div id="pricingContent">
                        <!-- Sẽ được đổ bằng JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <?php include("footer.html"); ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function() {
            // Dữ liệu dịch vụ (mô phỏng SERVICES từ React)
            const SERVICES = [{
                    id: 'vnpt-ca',
                    name: 'VNPT-CA',
                    description: 'Chữ ký số USB Token truyền thống, bảo mật cao, phù hợp với doanh nghiệp cần ký kết hồ sơ thuế, bảo hiểm.',
                    features: [
                        'Bảo mật tuyệt đối với USB Token',
                        'Tương thích mọi hệ thống thuế, BHXH',
                        'Hỗ trợ cài đặt tận nơi',
                        'Miễn phí đổi token khi hết hạn'
                    ],
                    pricing: [{
                            duration: '1 năm',
                            price: '1.200.000đ'
                        },
                        {
                            duration: '2 năm',
                            price: '2.000.000đ'
                        },
                        {
                            duration: '3 năm',
                            price: '2.800.000đ'
                        }
                    ]
                },
                {
                    id: 'smartca',
                    name: 'SmartCA',
                    description: 'Chữ ký số từ xa không cần USB, ký ngay trên điện thoại. Linh hoạt cho người hay di chuyển, tiết kiệm thời gian.',
                    features: [
                        'Ký mọi lúc mọi nơi qua app',
                        'Không cần thiết bị vật lý',
                        'Đáp ứng chuẩn eIDAS',
                        'Tích hợp sẵn với VNPT Invoice'
                    ],
                    pricing: [{
                            duration: '1 năm',
                            price: '900.000đ'
                        },
                        {
                            duration: '2 năm',
                            price: '1.600.000đ'
                        }
                    ]
                },
                {
                    id: 'vnpt-invoice',
                    name: 'VNPT Invoice',
                    description: 'Hóa đơn điện tử thông minh, chuẩn TT78, giúp doanh nghiệp tiết kiệm thời gian và chi phí, dễ dàng quản lý.',
                    features: [
                        'Phát hành hóa đơn chỉ 1 giây',
                        'Tra cứu và quản lý tập trung',
                        'Tự động gửi email cho khách',
                        'Kết nối trực tiếp với cơ quan thuế'
                    ],
                    pricing: [{
                            duration: 'Gói cơ bản',
                            price: '500.000đ/tháng'
                        },
                        {
                            duration: 'Gói cao cấp',
                            price: '1.200.000đ/tháng'
                        }
                    ]
                },
                {
                    id: 'vnpt-ibhxh',
                    name: 'VNPT iBHXH',
                    description: 'Kê khai bảo hiểm xã hội điện tử đơn giản, chính xác, giảm thiểu sai sót thủ tục hành chính cho doanh nghiệp.',
                    features: [
                        'Kê khai trực tuyến 24/7',
                        'Tự động đồng bộ dữ liệu lao động',
                        'Cảnh báo sai lệch hồ sơ',
                        'Bảo mật dữ liệu tuyệt đối'
                    ],
                    pricing: [{
                            duration: '1 năm',
                            price: '600.000đ'
                        },
                        {
                            duration: '2 năm',
                            price: '1.000.000đ'
                        }
                    ]
                }
            ];

            // Lấy id từ query string (ví dụ ?id=vnpt-ca)
            const params = new URLSearchParams(window.location.search);
            const serviceId = params.get('id');

            // Tìm dịch vụ
            const service = SERVICES.find(s => s.id === serviceId || (serviceId && s.id.includes(serviceId)));

            // Nếu không tìm thấy, điều hướng về trang chủ
            if (!service) {
                window.location.href = 'index.html';
                return;
            }

            // Render nội dung bên trái
            const serviceContent = document.getElementById('serviceContent');
            serviceContent.innerHTML = `
                <div>
                    <div class="badge-trust">
                        <i class="fa-solid fa-star" style="font-size: 0.7rem;"></i>
                        <span>DỊCH VỤ TIN DÙNG</span>
                    </div>
                    <h1 class="service-title">${service.name}</h1>
                </div>
                <p class="service-description">${service.description}</p>
                <div class="row g-3 mb-4">
                    ${service.features.map(f => `
                        <div class="col-sm-6">
                            <div class="feature-item">
                                <div class="check-badge">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                                <span>${f}</span>
                            </div>
                        </div>
                    `).join('')}
                </div>
                <div class="commitment-card">
                    <h3>
                        <i class="fa-solid fa-shield-halved" style="color: #60a5fa;"></i>
                        Cam kết dịch vụ
                    </h3>
                    <ul class="commitment-list">
                        <li>
                            <i class="fa-solid fa-bolt" style="color: #facc15;"></i>
                            <span>Kích hoạt nhanh chóng trong vòng 30 phút.</span>
                        </li>
                        <li>
                            <i class="fa-solid fa-shield-check" style="color: #4ade80;"></i>
                            <span>Hỗ trợ hồ sơ tận nơi, miễn phí công cài đặt.</span>
                        </li>
                    </ul>
                </div>
            `;

            // Render bảng giá và form đăng ký
            const pricingContent = document.getElementById('pricingContent');
            pricingContent.innerHTML = `
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Bảng giá tham khảo</h3>
                    </div>
                    <div class="pricing-body">
                        <div class="mb-3">
                            ${service.pricing.map(p => `
                                <div class="pricing-row">
                                    <span class="duration">${p.duration}</span>
                                    <span class="price">${p.price}</span>
                                </div>
                            `).join('')}
                        </div>
                        <div class="register-box">
                            <p>Quý khách cần báo giá chi tiết?</p>
                            <button class="btn-register" onclick="alert('Chức năng đăng ký sẽ được gửi đến VNPT. (Demo)')">
                                <i class="fa-solid fa-phone"></i>
                                <span>Đăng ký ngay</span>
                            </button>
                            <div class="note-text">VNPT sẽ liên hệ trong 5 phút</div>
                        </div>
                    </div>
                </div>
            `;
        })();
    </script>
</body>

</html>