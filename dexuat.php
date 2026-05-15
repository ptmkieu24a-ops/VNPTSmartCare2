<?php
require_once 'config/db_connection.php';

// Lấy danh sách dịch vụ
$truy_van_sql = "SELECT id_dich_vu, ten_dich_vu, slug_dich_vu, mo_ta_ngan, tinh_nang_noi_bat FROM dich_vu WHERE trang_thai = 1";
$ket_qua_dich_vu = $conn->query($truy_van_sql);
$danh_sach_dich_vu = [];
if ($ket_qua_dich_vu && $ket_qua_dich_vu->num_rows > 0) {
    while ($dong_du_lieu = $ket_qua_dich_vu->fetch_assoc()) {
        $dong_du_lieu['tinh_nang_noi_bat'] = json_decode($dong_du_lieu['tinh_nang_noi_bat'], true) ?: [];
        $danh_sach_dich_vu[] = $dong_du_lieu;
    }
}

// ================= LÓGIC TƯ VẤN BẰNG PHP =================
$danh_sach_cau_hoi = [
    'purpose' => [
        'text' => 'Quý khách đang quan tâm đến dịch vụ nào?',
        'options' => [
            'signature' => 'Chữ ký số (Khai thuế, hải quan, hợp đồng...)',
            'invoice' => 'Hóa đơn điện tử (Xuất hóa đơn bán hàng)',
            'both' => 'Cần tích hợp cả Chữ ký số và Hóa đơn điện tử'
        ]
    ],
    'sig_type' => [
        'text' => 'Quý khách ưu tiên hình thức ký số nào?',
        'options' => [
            'token' => 'Sử dụng USB Token (Cắm vào máy tính, độ ổn định cao)',
            'remote' => 'Ký từ xa SmartCA (Linh hoạt trên điện thoại, không cần mang theo thiết bị)'
        ]
    ],
    'sig_user' => [
        'text' => 'Đối tượng sử dụng chữ ký số là ai?',
        'options' => [
            'personal' => 'Cá nhân / Hộ kinh doanh',
            'enterprise' => 'Tổ chức / Doanh nghiệp'
        ]
    ],
    'invoice_amount' => [
        'text' => 'Ước tính số lượng hóa đơn sử dụng trong 1 năm?',
        'options' => [
            'tier1' => 'Dưới 500 hóa đơn',
            'tier2' => 'Từ 500 đến 1.000 hóa đơn',
            'tier3' => 'Từ 1.000 đến 5.000 hóa đơn',
            'tier4' => 'Trên 5.000 hóa đơn'
        ]
    ]
];

$muc_dich = $_GET['purpose'] ?? null;
$loai_ky_so = $_GET['sig_type'] ?? null;
$doi_tuong_su_dung = $_GET['sig_user'] ?? null;
$so_luong_hoa_don = $_GET['invoice_amount'] ?? null;

$cau_hoi_hien_tai = null;

if (!$muc_dich) {
    $cau_hoi_hien_tai = 'purpose';
} else if ($muc_dich === 'signature') {
    if (!$loai_ky_so) $cau_hoi_hien_tai = 'sig_type';
    else if (!$doi_tuong_su_dung) $cau_hoi_hien_tai = 'sig_user';
} else if ($muc_dich === 'invoice') {
    if (!$so_luong_hoa_don) $cau_hoi_hien_tai = 'invoice_amount';
} else if ($muc_dich === 'both') {
    if (!$loai_ky_so) $cau_hoi_hien_tai = 'sig_type';
    else if (!$doi_tuong_su_dung) $cau_hoi_hien_tai = 'sig_user';
    else if (!$so_luong_hoa_don) $cau_hoi_hien_tai = 'invoice_amount';
}

$da_hoan_thanh = false;
$hien_thi_nut_xong = false;

if ($muc_dich && $cau_hoi_hien_tai === null) {
    if (!isset($_GET['finish'])) {
        $hien_thi_nut_xong = true;
    } else {
        $da_hoan_thanh = true;
    }
}

$so_buoc_du_kien = 3;
if ($muc_dich === 'signature') $so_buoc_du_kien = 3;
if ($muc_dich === 'invoice') $so_buoc_du_kien = 2;
if ($muc_dich === 'both') $so_buoc_du_kien = 4;

$so_buoc_da_tra_loi = 0;
if ($muc_dich) $so_buoc_da_tra_loi++;
if ($loai_ky_so) $so_buoc_da_tra_loi++;
if ($doi_tuong_su_dung) $so_buoc_da_tra_loi++;
if ($so_luong_hoa_don) $so_buoc_da_tra_loi++;

$phan_tram_tien_do = ($so_buoc_da_tra_loi / $so_buoc_du_kien) * 100;
if ($hien_thi_nut_xong || $da_hoan_thanh) {
    $phan_tram_tien_do = 100;
} else {
    $phan_tram_tien_do = max(0, min($phan_tram_tien_do, 95));
}

$danh_sach_de_xuat = [];
if ($da_hoan_thanh) {
    $lay_dich_vu_theo_slug = function ($slug) use ($danh_sach_dich_vu) {
        foreach ($danh_sach_dich_vu as $dich_vu_hien_tai) {
            if ($dich_vu_hien_tai['slug_dich_vu'] === $slug) return $dich_vu_hien_tai;
        }
        return null;
    };

    if ($muc_dich === 'signature' || $muc_dich === 'both') {
        if ($loai_ky_so === 'token') {
            $dich_vu_hien_tai = $lay_dich_vu_theo_slug('vnpt-ca');
            if ($dich_vu_hien_tai) {
                $ghi_chu_goi_y = ($doi_tuong_su_dung === 'personal')
                    ? 'Gợi ý: Gói VNPT-CA 1-3 năm dành cho Cá nhân (giá từ 810.000 VNĐ)'
                    : 'Gợi ý: Gói VNPT-CA 1-3 năm dành cho Doanh nghiệp/Tổ chức (giá từ 1.792.000 VNĐ)';
                $dich_vu_hien_tai['goi_y'] = $ghi_chu_goi_y;
                $danh_sach_de_xuat[] = $dich_vu_hien_tai;
            }
        } else if ($loai_ky_so === 'remote') {
            $dich_vu_hien_tai = $lay_dich_vu_theo_slug('smartca');
            if ($dich_vu_hien_tai) {
                $ghi_chu_goi_y = ($doi_tuong_su_dung === 'personal')
                    ? 'Gợi ý: Gói SmartCA Cá nhân cơ bản (giá từ 220.000 VNĐ/năm)'
                    : 'Gợi ý: Gói SmartCA Doanh nghiệp cơ bản/nâng cao (giá từ 1.273.000 VNĐ/năm)';
                $dich_vu_hien_tai['goi_y'] = $ghi_chu_goi_y;
                $danh_sach_de_xuat[] = $dich_vu_hien_tai;
            }
        }
    }

    if ($muc_dich === 'invoice' || $muc_dich === 'both') {
        $dich_vu_hien_tai = $lay_dich_vu_theo_slug('vnpt-invoice');
        if ($dich_vu_hien_tai) {
            $ghi_chu_goi_y = '';
            if ($so_luong_hoa_don === 'tier1') $ghi_chu_goi_y = 'Gợi ý: Gói hóa đơn HD300 (421.000 VNĐ) hoặc HD500 (589.000 VNĐ)';
            else if ($so_luong_hoa_don === 'tier2') $ghi_chu_goi_y = 'Gợi ý: Gói hóa đơn HD1.000 (940.000 VNĐ)';
            else if ($so_luong_hoa_don === 'tier3') $ghi_chu_goi_y = 'Gợi ý: Gói hóa đơn HD2.000 (1.404.000 VNĐ) hoặc HD5.000 (3.018.000 VNĐ)';
            else if ($so_luong_hoa_don === 'tier4') $ghi_chu_goi_y = 'Gợi ý: Gói hóa đơn HD10.000 (5.054.000 VNĐ) hoặc liên hệ báo giá riêng';

            if ($muc_dich === 'both') {
                $ghi_chu_goi_y .= ' - Dễ dàng kết nối với chữ ký số phía trên để xuất hóa đơn.';
            }
            $dich_vu_hien_tai['goi_y'] = $ghi_chu_goi_y;
            $danh_sach_de_xuat[] = $dich_vu_hien_tai;
        }
    }

    if (empty($danh_sach_de_xuat)) {
        $danh_sach_de_xuat = array_slice($danh_sach_dich_vu, 0, 2);
        foreach ($danh_sach_de_xuat as &$dich_vu_hien_tai) {
            $dich_vu_hien_tai['goi_y'] = 'Liên hệ với chúng tôi để được tư vấn gói cước phù hợp nhất';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Tư vấn Online - VNPT Bình Thủy</title>
    <link rel="icon" type="images/png" href="assets/images/logoVNPT.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ========== Tư vấn Online ========== */
        .main-container {
            padding-top: 7rem;
            /* bù thêm cho khoảng cách từ hero */
            padding-bottom: 4rem;
            min-height: 100vh;
            background: var(--gray-50);
        }

        .survey-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            padding: 2.5rem 2rem;
            border: 1px solid var(--blue-100);
        }

        @media (min-width: 768px) {
            .survey-card {
                padding: 3rem;
            }
        }

        .header-icon {
            background: var(--blue-600);
            color: white;
            padding: 0.5rem;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
        }

        .progress {
            height: 0.5rem;
            background: var(--gray-100);
            border-radius: 999px;
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .progress-bar {
            background: var(--blue-600);
            transition: width 0.4s ease;
        }

        .question-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.4;
            margin-bottom: 2rem;
        }

        .option-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-radius: 1rem;
            border: 2px solid var(--slate-100);
            background: white;
            transition: all 0.2s;
            text-align: left;
            font-weight: 600;
            color: var(--gray-700);
            width: 100%;
            margin-bottom: 1rem;
            cursor: pointer;
        }

        .option-btn:hover,
        .option-btn.selected {
            border-color: var(--blue-600);
            background: var(--blue-50);
            color: var(--blue-900);
        }

        .option-btn i {
            color: var(--gray-400);
            transition: color 0.2s;
        }

        .option-btn:hover i,
        .option-btn.selected i {
            color: var(--blue-600);
        }

        .btn-finish {
            background: var(--blue-600);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 1rem;
            font-weight: 700;
            border: none;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
        }

        .btn-finish:hover {
            background: var(--blue-700);
            transform: translateY(-1px);
        }

        .badge-complete {
            background: var(--green-100);
            color: #15803d;
            padding: 0.5rem 1.5rem;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .result-service-card {
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--slate-100);
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .result-service-card:hover {
            transform: translateY(-8px);
            border-color: var(--blue-200);
            box-shadow: 0 25px 30px -12px rgba(0, 0, 0, 0.15);
        }

        .service-header {
            background: var(--blue-600);
            color: white;
            padding: 2rem 1.5rem;
            text-align: center;
        }

        .service-header h3 {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -0.02em;
            font-style: italic;
            font-size: 1.25rem;
            margin: 0;
        }

        .service-body {
            padding: 2rem 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .service-body p {
            color: var(--slate-500);
            font-size: 0.8rem;
            font-weight: 500;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
            flex: 1;
        }

        .feature-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 1rem;
        }

        .feature-list li i {
            color: var(--blue-600);
            margin-top: 0.2rem;
            flex-shrink: 0;
        }

        .service-footer {
            border-top: 1px solid var(--slate-100);
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-link {
            color: var(--blue-600);
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-decoration: none;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .btn-register {
            background: var(--blue-600);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.15);
            transition: 0.2s;
        }

        .btn-register:hover {
            background: var(--blue-700);
        }

        .reset-link {
            color: var(--gray-500);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
            cursor: pointer;
        }

        .reset-link:hover {
            color: var(--blue-600);
        }
    </style>
</head>

<body>
    <!-- Header -->
    <?php include("assets/pages/header.html"); ?>

    <main class="main-container">
        <div class="container" style="max-width: 900px;">
            <?php if (!$da_hoan_thanh): ?>
                <!-- Bắt đầu khảo sát -->
                <div id="surveyContainer">
                    <div class="survey-card">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="header-icon">
                                <i class="fa-solid fa-circle-question fa-xl"></i>
                            </div>
                            <div>
                                <h1 class="h2 fw-bold text-gray-900 mb-1">Tư vấn Online</h1>
                                <p class="text-gray-500 small mb-0">Trả lời vài câu hỏi để tìm dịch vụ phù hợp nhất</p>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="progress" id="progressContainer">
                            <div class="progress-bar" id="progressBar" style="width: <?= $phan_tram_tien_do ?>%;"></div>
                        </div>

                        <!-- Question & Options -->
                        <div id="questionArea" class="fade-in">
                            <?php if ($hien_thi_nut_xong): ?>
                                <div class="text-center">
                                    <h2 class="question-text mb-4">Bạn đã hoàn thành các câu hỏi!</h2>
                                    <p class="text-muted mb-4">Nhấn nút bên dưới để xem kết quả đề xuất dịch vụ từ VNPT.</p>
                                </div>
                            <?php else: ?>
                                <h2 class="question-text"><?= htmlspecialchars($danh_sach_cau_hoi[$cau_hoi_hien_tai]['text']) ?></h2>
                                <div class="d-grid gap-3">
                                    <?php foreach ($danh_sach_cau_hoi[$cau_hoi_hien_tai]['options'] as $gia_tri => $nhan_hien_thi):
                                        $tham_so_url = $_GET;
                                        if ($cau_hoi_hien_tai === 'purpose') {
                                            $tham_so_url = [];
                                        }
                                        $tham_so_url[$cau_hoi_hien_tai] = $gia_tri;
                                        $duong_dan_cau_hoi = '?' . http_build_query($tham_so_url);

                                        $trang_thai_chon = (isset($_GET[$cau_hoi_hien_tai]) && $_GET[$cau_hoi_hien_tai] === $gia_tri) ? 'selected' : '';
                                    ?>
                                        <a href="<?= htmlspecialchars($duong_dan_cau_hoi) ?>" class="option-btn text-decoration-none <?= $trang_thai_chon ?>">
                                            <span><?= htmlspecialchars($nhan_hien_thi) ?></span>
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($hien_thi_nut_xong): ?>
                            <div id="finishButtonContainer" class="mt-5 text-center">
                                <?php
                                $tham_so_url = $_GET;
                                $tham_so_url['finish'] = 1;
                                $duong_dan_ket_qua = '?' . http_build_query($tham_so_url);
                                ?>
                                <a href="<?= htmlspecialchars($duong_dan_ket_qua) ?>" class="btn-finish text-decoration-none">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i> Xong - Xem kết quả
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            <?php else: ?>
                <!-- Kết quả -->
                <div id="resultContainer">
                    <div class="text-center mb-5">
                        <span class="badge-complete">Hoàn thành khảo sát</span>
                        <h2 class="fw-bold text-gray-900 mb-2">Dịch vụ phù hợp cho doanh nghiệp</h2>
                        <p class="text-gray-600">Dựa trên nhu cầu của quý khách, VNPT Bình Thủy đề xuất các giải pháp sau:
                        </p>
                    </div>

                    <div class="row g-4" id="resultCards">
                        <?php foreach ($danh_sach_de_xuat as $dich_vu_de_xuat): ?>
                            <div class="col-md-6">
                                <div class="result-service-card">
                                    <div class="service-header">
                                        <h3><?= htmlspecialchars($dich_vu_de_xuat['ten_dich_vu']) ?></h3>
                                    </div>
                                    <div class="service-body">
                                        <p><?= htmlspecialchars($dich_vu_de_xuat['mo_ta_ngan']) ?></p>
                                        <ul class="feature-list">
                                            <?php foreach (array_slice($dich_vu_de_xuat['tinh_nang_noi_bat'], 0, 3) as $tinh_nang): ?>
                                                <li><i class="fa-solid fa-circle-check"></i><span><?= htmlspecialchars($tinh_nang) ?></span></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php if (!empty($dich_vu_de_xuat['goi_y'])): ?>
                                            <div class="mt-3 p-2 bg-light rounded border border-warning text-dark small fw-bold">
                                                <i class="fa-solid fa-lightbulb text-warning me-1"></i> <?= htmlspecialchars($dich_vu_de_xuat['goi_y']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="service-footer mt-auto">
                                            <a href="chitiet.php?slug=<?= urlencode($dich_vu_de_xuat['slug_dich_vu']) ?>" class="detail-link">Chi tiết <i class="fa-solid fa-arrow-right ms-1"></i></a>
                                            <a href="lienhe.php?service=<?= urlencode($dich_vu_de_xuat['ten_dich_vu']) ?>" class="btn-register text-decoration-none d-inline-flex align-items-center justify-content-center">ĐĂNG KÝ</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="text-center mt-5">
                        <a href="dexuat.php" class="reset-link">
                            <i class="fa-solid fa-rotate-right"></i> Thực hiện lại khảo sát
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <!-- Footer -->
    <?php include("assets/pages/footer.html"); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>