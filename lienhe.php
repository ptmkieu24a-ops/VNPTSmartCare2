<?php
require_once 'config/db_connection.php';

$success = $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $ho_ten = trim($_POST['fullname'] ?? '');
    $so_dien_thoai = trim($_POST['phone'] ?? '');
    $dich_vu = trim($_POST['service'] ?? '');
    $noi_dung = trim($_POST['message'] ?? '');

    if (empty($ho_ten) || empty($so_dien_thoai)) {
        $error = "Vui lòng nhập họ tên và số điện thoại.";
    } else {
        $stmt = $conn->prepare("INSERT INTO lien_he (ho_ten, so_dien_thoai, dich_vu_quan_tam, noi_dung) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $ho_ten, $so_dien_thoai, $dich_vu, $noi_dung);
        if ($stmt->execute()) {
            $success = "Cảm ơn quý khách! VNPT Bình Thủy sẽ liên hệ lại trong thời gian sớm nhất.";
        } else {
            $error = "Có lỗi xảy ra, vui lòng thử lại sau.";
        }
        $stmt->close();
    }
}

// Lấy danh sách dịch vụ cho dropdown
$sql = "SELECT ten_dich_vu FROM dich_vu WHERE trang_thai = 1 ORDER BY thu_tu";
$result = $conn->query($sql);
$services = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row['ten_dich_vu'];
    }
}

$selected_service = $_GET['service'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Liên hệ - VNPT Bình Thủy</title>
    <link rel="icon" type="images/png" href="assets/images/logoVNPT.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-header {
            background: var(--blue-600);
            padding: 5rem 0;
            color: white;
            text-align: center;
            margin-top: 76px;
        }

        .contact-header h1 {
            font-size: 2.25rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        @media (min-width: 768px) {
            .contact-header h1 {
                font-size: 3rem;
            }
        }

        .contact-header p {
            color: var(--blue-50);
            font-size: 1.125rem;
            max-width: 48rem;
            margin: 0 auto;
            font-weight: 500;
            line-height: 1.7;
        }

        .about-section {
            padding: 4rem 0;
            background: white;
            border-bottom: 1px solid var(--slate-50);
        }

        .about-badge {
            background: var(--blue-50);
            color: var(--blue-700);
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        .about-title {
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--slate-900);
            letter-spacing: -0.02em;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            .about-title {
                font-size: 1.875rem;
                text-wrap: pretty;
                margin: 20px 0;
            }
        }

        .about-text {
            color: var(--slate-600);
            line-height: 1.8;
            font-size: 1rem;
            text-align: justify;
            text-align-last: center;
            text-wrap: pretty;
        }

        .about-text .highlight {
            font-weight: 700;
            color: var(--blue-600);
        }

        .about-text .italic {
            font-weight: 600;
            font-style: italic;
        }

        .about-divider {
            width: 5rem;
            height: 0.375rem;
            background: var(--blue-600);
            margin: 1.5rem auto 0;
            border-radius: 999px;
        }

        .contact-main {
            padding: 5rem 0;
            background: var(--slate-50);
        }

        .info-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gray-50);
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
            background: var(--blue-50);
            color: var(--blue-600);
        }

        .icon-green {
            background: var(--green-100);
            color: var(--green-600);
        }

        .icon-purple {
            background: var(--purple-50);
            color: var(--purple-600);
        }

        .icon-red {
            background: var(--red-50);
            color: var(--red-600);
        }

        .icon-orange {
            background: var(--orange-50);
            color: var(--orange-600);
        }

        .info-card h3 {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .info-card p {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin: 0;
        }

        .form-card {
            background: white;
            padding: 2rem;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--gray-100);
            animation: fadeInUp 0.6s ease;
        }

        @media (min-width: 768px) {
            .form-card {
                padding: 3rem;
            }
        }

        .form-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 2rem;
        }

        .form-card .form-control,
        .form-card .form-select {
            padding: 0.8rem 1.2rem;
            border-radius: 0.75rem;
            border: 1px solid var(--slate-200);
            transition: all 0.3s ease;
            background-color: var(--slate-50);
        }

        .form-card .form-control:focus,
        .form-card .form-select:focus {
            border-color: var(--blue-400);
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.15);
            background-color: white;
        }

        .form-card .form-label {
            font-weight: 700;
            color: var(--slate-700);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .btn-submit {
            background: var(--blue-600);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 999px;
            font-weight: 800;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: var(--blue-700);
            transform: translateY(-3px);
            box-shadow: 0 15px 25px -5px rgba(37, 99, 235, 0.4);
        }

        .map-section {
            height: 400px;
            background: var(--gray-200);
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
            border: 1px solid var(--blue-100);
        }

        .map-card i {
            font-size: 2.5rem;
            color: var(--blue-600);
            margin-bottom: 1rem;
        }

        .map-card h3 {
            font-weight: 700;
            color: var(--gray-900);
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .map-card p {
            color: var(--gray-600);
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .map-link {
            color: var(--blue-600);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            text-decoration: none;
            margin-top: 1rem;
            display: inline-block;
        }

        .map-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("assets/pages/header.html"); ?>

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
                    Cần Thơ) – thành viên của Tập đoàn Bưu chính Viễn thông Việt&nbsp;Nam.
                    Chúng tôi là đơn vị chủ quản cung cấp hệ sinh thái dịch vụ Viễn thông và Công nghệ thông tin toàn diện,
                    đáp ứng nhu cầu của khách hàng cá nhân, hộ gia đình, chính quyền địa phương và cộng đồng doanh nghiệp
                    trên địa bàn quận Bình&nbsp;Thủy (bao gồm các phường: <span class="italic">Bình Thủy, Long Tuyền, Thới An Đông, Phước&nbsp;Thới</span>).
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
                        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
                        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                        <form method="POST">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><label class="form-label">Họ và tên *</label><input type="text" name="fullname" class="form-control" required></div>
                                <div class="col-md-6"><label class="form-label">Số điện thoại *</label><input type="tel" name="phone" class="form-control" required></div>
                            </div>
                            <div class="mb-3"><label class="form-label">Dịch vụ quan tâm</label><select name="service" class="form-select">
                                    <?php foreach ($services as $sv): ?>
                                        <option <?= $selected_service === $sv ? 'selected' : '' ?>><?= htmlspecialchars($sv) ?></option>
                                    <?php endforeach; ?>
                                    <option <?= $selected_service === 'Tư vấn tổng thể' ? 'selected' : '' ?>>Tư vấn tổng thể</option>
                                </select></div>
                            <div class="mb-4"><label class="form-label">Yêu cầu của bạn</label><textarea name="message" class="form-control" rows="4"></textarea></div>
                            <button type="submit" name="submit_contact" class="btn-submit">Gửi yêu cầu ngay</button>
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
    <?php include("assets/pages/footer.html"); ?>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>