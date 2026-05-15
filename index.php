<?php
require_once 'config/db_connection.php';
// require_once: File bắt buộc phải tồn tại
// Nếu lỗi, dừng chương trình luôn
// Chỉ nạp 1 lần duy nhất

$sql = "SELECT dv.* FROM dich_vu dv WHERE dv.trang_thai = 1 ORDER BY dv.thu_tu ASC";
$result = $conn->query($sql);
$services = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Chữ ký số & Hóa đơn điện tử VNPT</title>
    <link rel="icon" type="images/png" href="assets/images/logoVNPT.png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 (thay thế lucide-react) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            position: relative;
            height: 480px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background-color: var(--blue-700);
        }

        @media (min-width: 768px) {
            .hero-section {
                height: 600px;
            }
        }

        .hero-bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.2;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, #001a4d 10%, var(--blue-700) 60%, transparent 100%);
            z-index: 10;
        }

        .hero-decorative-blob {
            position: absolute;
            right: -10%;
            top: -20%;
            width: 500px;
            height: 500px;
            background: var(--blue-500);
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

        .hero-badge {
            color: var(--blue-200);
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
            color: var(--blue-300);
        }

        .hero-desc {
            font-size: 1.125rem;
            color: var(--blue-50);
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
            color: var(--blue-700);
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
            text-decoration: none;
        }

        .btn-hero-primary:hover {
            background: var(--blue-50);
            color: var(--blue-800);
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

        .services-section {
            background: var(--gray-50);
            padding: 5rem 0;
        }

        .section-subtitle {
            color: var(--blue-600);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            font-size: 0.85rem;
            margin-bottom: 0.75rem;
            display: block;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-divider {
            width: 5rem;
            height: 4px;
            background: var(--blue-600);
            margin: 0 auto;
            border-radius: 2px;
        }

        .section-desc {
            color: var(--gray-600);
            font-size: 1.1rem;
            max-width: 42rem;
            margin: 1.5rem auto 0;
            line-height: 1.7;
        }

        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--slate-100);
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
            border-color: var(--blue-200);
        }

        .service-icon {
            width: 4rem;
            height: 4rem;
            background: var(--blue-50);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-600);
            margin-bottom: 1.5rem;
            transition: all 0.3s;
            font-size: 1.8rem;
        }

        .service-card:hover .service-icon {
            background: var(--blue-600);
            color: white;
        }

        .service-card h3 {
            font-size: 1.25rem;
            font-weight: 900;
            color: var(--blue-800);
            letter-spacing: -0.02em;
            margin-bottom: 0.75rem;
        }

        .service-card p {
            color: var(--slate-500);
            font-size: 0.8rem;
            font-weight: 500;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .service-link {
            color: var(--blue-600);
            font-weight: 700;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            text-decoration: none;
            margin-top: auto;
        }

        .service-link:hover {
            text-decoration: underline;
        }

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
            color: var(--gray-900);
            line-height: 1.3;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .why-heading {
                font-size: 2.5rem;
            }
        }

        .why-heading span {
            color: var(--blue-600);
        }

        .why-text {
            color: var(--gray-600);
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
            color: var(--gray-800);
            font-weight: 500;
        }

        .why-list .check-icon {
            background: var(--green-100);
            color: var(--green-600);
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
            background: var(--gray-900);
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
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("assets/pages/header.html"); ?>

    <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px;"> <!-- bù navbar fixed -->
        <img src="assets/images/banner.jpg"
            alt="Business background" class="hero-bg-img">
        <div class="hero-overlay"></div>
        <div class="hero-decorative-blob"></div>

        <div class="container hero-content">
            <div class="row px-content">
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
        <div class="container px-content">
            <div class="text-center mb-5 pb-3">
                <span class="section-subtitle">Dịch Vụ Cốt Lõi</span>
                <h2 class="section-title">Sản Phẩm Trọng Tâm</h2>
                <div class="section-divider"></div>
                <p class="section-desc">
                    Khám phá các giải pháp công nghệ tiên tiến từ VNPT giúp tối ưu hóa quy trình làm việc và nâng cao hiệu suất cho doanh nghiệp của bạn.
                </p>
            </div>

            <div class="row justify-content-center g-4">
                <!-- <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-regular fa-file-lines"></i></div>
                        <h3>VNPT-CA</h3>
                        <p>Chữ ký số dạng USB Token truyền thống, đáp ứng yêu cầu về tính pháp lý và bảo mật cho doanh nghiệp.</p>
                        <a href="chitiet.php?id=vnpt-ca" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-solid fa-laptop"></i></div>
                        <h3>SmartCA</h3>
                        <p>Chữ ký số từ xa linh hoạt, cho phép thực hiện ký kết số mọi lúc, mọi nơi ngay trên thiết bị di động.</p>
                        <a href="chitiet.php?id=smartca" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card">
                        <div class="service-icon"><i class="fa-solid fa-shield-check"></i></div>
                        <h3>VNPT Invoice</h3>
                        <p>Hóa đơn điện tử thông minh, tuân thủ chuẩn TT78, giúp tiết kiệm chi phí in ấn và dễ dàng quản lý.</p>
                        <a href="chitiet.php?id=vnpt-ibhxh" class="service-link">Xem chi tiết <i
                                class="fa-solid fa-chevron-right ms-1"></i></a>
                    </div>
                </div> -->
                <?php foreach ($services as $sv):
                    $icon_css = $sv['icon_css'];
                    // Thay thế icon cho VNPT Invoice (do "fa-shield-check" trong DB thuộc bản Pro, không hiển thị trên Free CDN)
                    if ($sv['slug_dich_vu'] === 'vnpt-invoice' && strpos($icon_css, 'fa-shield-check') !== false) {
                        $icon_css = 'fa-solid fa-file-invoice-dollar';
                    }
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card">
                            <div class="service-icon"><i class="<?= htmlspecialchars($icon_css) ?>"></i></div>
                            <h3><?= htmlspecialchars($sv['ten_dich_vu']) ?></h3>
                            <p><?= htmlspecialchars($sv['mo_ta_ngan']) ?></p>
                            <a href="chitiet.php?slug=<?= $sv['slug_dich_vu'] ?>" class="service-link">Xem chi tiết <i class="fa-solid fa-chevron-right ms-1"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-section">
        <div class="container px-content">
            <!-- <div class="row align-items-center g-5"> -->
            <!-- <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1600880212319-78d7e52b212e?auto=format&fit=crop&q=80&w=1000"
                        alt="Professional team" class="why-image">
                </div> -->
            <!-- <div class="col-lg-6"> -->
            <div>
                <h2 class="why-heading">
                    Vì sao nên chọn dịch vụ <span>VNPT</span>?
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
                <a href="lienhe.php" class="btn-dark">
                    Đặt lịch gặp tư vấn <i class="fa-solid fa-calendar-check ms-2"></i>
                </a>
            </div>
            <!-- </div> -->
        </div>
    </section>

    <!-- Footer -->
    <?php include("assets/pages/footer.html"); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>