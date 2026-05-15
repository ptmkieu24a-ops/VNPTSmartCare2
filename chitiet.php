<?php
require_once 'config/db_connection.php';

// Lấy thông tin dịch vụ
$slug = $_GET['slug'] ?? '';
$stmt = $conn->prepare("SELECT * FROM dich_vu WHERE slug_dich_vu = ? AND trang_thai = 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    header('Location: index.php');
    exit;
}

// Lấy gói cước
$stmtPrice = $conn->prepare("SELECT * FROM goi_cuoc WHERE id_dich_vu = ? AND trang_thai = 1 ORDER BY thu_tu ASC");
$stmtPrice->bind_param("i", $service['id_dich_vu']);
$stmtPrice->execute();
$priceResult = $stmtPrice->get_result();
$pricing = [];
while ($row = $priceResult->fetch_assoc()) {
    $pricing[] = $row;
}

$features = json_decode($service['tinh_nang_noi_bat'], true) ?: [];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Chi tiết dịch vụ - VNPT Bình Thủy</title>
    <link rel="icon" type="images/png" href="assets/images/logoVNPT.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ========== Chi tiết dịch vụ ========== */
        .page-container {
            padding-top: 7rem;
            padding-bottom: 5rem;
            min-height: 100vh;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--blue-600);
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
            color: var(--blue-700);
        }

        .back-link i {
            margin-right: 0.5rem;
            transition: transform 0.2s;
        }

        .back-link:hover i {
            transform: scale(1.2);
        }

        .badge-trust {
            background: var(--blue-50);
            color: var(--blue-700);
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
            color: var(--gray-900);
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
            color: var(--gray-600);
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
            border: 1px solid var(--gray-50);
        }

        .feature-item .check-badge {
            background: var(--blue-100);
            color: var(--blue-600);
            padding: 0.25rem;
            border-radius: 0.5rem;
            flex-shrink: 0;
            display: flex;
        }

        .feature-item span {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--gray-700);
        }

        .commitment-card {
            background: var(--blue-900);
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
            border: 1px solid var(--gray-100);
        }

        .pricing-header {
            background: var(--gray-50);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .pricing-header h3 {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--gray-900);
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
            background: var(--gray-50);
            border-radius: 1rem;
            border: 1px solid var(--gray-100);
            margin-bottom: 0.75rem;
            transition: all 0.2s;
        }

        .pricing-row:hover {
            background: var(--blue-600);
            color: white;
            border-color: var(--blue-600);
        }

        .pricing-row .duration {
            font-weight: 700;
        }

        .pricing-row .price {
            font-weight: 800;
            font-size: 1.1rem;
        }

        .register-box {
            margin-top: 2rem;
            background: var(--blue-50);
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            border: 1px solid var(--blue-100);
        }

        .register-box p {
            font-weight: 700;
            color: var(--blue-900);
            margin-bottom: 1rem;
        }

        .btn-register-now {
            width: 100%;
            background: var(--blue-600);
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

        .btn-register-now:hover {
            background: var(--blue-700);
        }

        .note-text {
            font-size: 0.7rem;
            color: var(--blue-600);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 1rem;
        }

        .content-left,
        .content-right {
            opacity: 0;
            animation: fadeInUp 0.6s ease forwards;
        }

        .content-right {
            animation-delay: 0.15s;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("assets/pages/header.html"); ?>

    <main class="page-container">
        <div class="container px-content">
            <!-- Nút quay lại -->
            <a href="javascript:history.back()" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>

            <div class="row g-5">
                <!-- Cột trái: nội dung -->
                <div class="col-lg-7 content-left">
                    <div id="serviceContent">
                        <div class="badge-trust">
                            <i class="fa-solid fa-shield-check"></i> Dịch vụ VNPT chính hãng
                        </div>
                        <h1 class="service-title"><?= htmlspecialchars($service['ten_dich_vu']) ?></h1>
                        <div class="service-description">
                            <?= nl2br(htmlspecialchars($service['mo_ta_chi_tiet'])) ?>
                        </div>

                        <h3 class="h5 fw-bold mb-4">Tính năng nổi bật</h3>
                        <div class="d-flex flex-column gap-3 mb-5">
                            <?php foreach ($features as $feature): ?>
                                <div class="feature-item">
                                    <div class="check-badge"><i class="fa-solid fa-check"></i></div>
                                    <span><?= htmlspecialchars($feature) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="commitment-card">
                            <h3><i class="fa-solid fa-handshake-angle"></i> Cam kết từ VNPT</h3>
                            <ul class="commitment-list">
                                <li><i class="fa-regular fa-circle-check text-success"></i> Hỗ trợ kỹ thuật 24/7</li>
                                <li><i class="fa-regular fa-circle-check text-success"></i> Triển khai nhanh chóng</li>
                                <li><i class="fa-regular fa-circle-check text-success"></i> Bảo mật dữ liệu tuyệt đối</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Cột phải: bảng giá & đăng ký -->
                <div class="col-lg-5 content-right">
                    <div id="pricingContent">
                        <div class="pricing-card">
                            <div class="pricing-header">
                                <h3>Bảng giá dịch vụ</h3>
                            </div>
                            <div class="pricing-body">
                                <?php if (empty($pricing)): ?>
                                    <p class="text-center text-muted">Vui lòng liên hệ để nhận báo giá.</p>
                                <?php else: ?>
                                    <?php foreach ($pricing as $price): ?>
                                        <div class="pricing-row">
                                            <div>
                                                <div class="duration"><?= htmlspecialchars($price['ten_goi']) ?></div>
                                                <div class="small opacity-75"><?= htmlspecialchars($price['thoi_han']) ?></div>
                                            </div>
                                            <div class="price">
                                                <?= $price['gia_niem_yet'] ? number_format($price['gia_niem_yet'], 0, ',', '.') . ' ' . htmlspecialchars($price['don_vi_tinh']) : 'Liên hệ' ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="register-box">
                            <p>Cần tư vấn gói cước phù hợp?</p>
                            <a href="lienhe.php?service=<?= urlencode($service['ten_dich_vu']) ?>" class="btn-register-now text-decoration-none">
                                Đăng ký tư vấn ngay <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <div class="note-text">Hoàn toàn miễn phí</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <?php include("assets/pages/footer.html"); ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>