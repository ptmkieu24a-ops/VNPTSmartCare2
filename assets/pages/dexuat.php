<?php
require_once '../../config/db_connection.php';

// Lấy danh sách dịch vụ để truyền sang JavaScript
$sql = "SELECT id_dich_vu, ten_dich_vu, slug_dich_vu, mo_ta_ngan, tinh_nang_noi_bat FROM dich_vu WHERE trang_thai = 1";
$result = $conn->query($sql);
$services = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Giải mã JSON features nhưng không cần thiết cho JS, cứ để nguyên mảng
        $row['tinh_nang_noi_bat'] = json_decode($row['tinh_nang_noi_bat'], true) ?: [];
        $services[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Tư vấn Online - VNPT Bình Thủy</title>
    <link rel="icon" type="images/png" href="../images/logoVNPT.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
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
    <?php include("header.html"); ?>

    <main class="main-container">
        <div class="container" style="max-width: 900px;">
            <!-- Bắt đầu khảo sát (ẩn/hiện bằng JS) -->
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
                        <div class="progress-bar" id="progressBar" style="width: 0%;"></div>
                    </div>

                    <!-- Question & Options sẽ được render bằng JS -->
                    <div id="questionArea" class="fade-in"></div>

                    <!-- Nút hoàn thành (chỉ hiện ở bước cuối) -->
                    <div id="finishButtonContainer" class="mt-5 text-center" style="display: none;">
                        <button class="btn-finish" id="finishButton">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Xong - Xem kết quả
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kết quả (ẩn ban đầu) -->
            <div id="resultContainer" style="display: none;">
                <div class="text-center mb-5">
                    <span class="badge-complete">Hoàn thành khảo sát</span>
                    <h2 class="fw-bold text-gray-900 mb-2">Dịch vụ phù hợp cho doanh nghiệp</h2>
                    <p class="text-gray-600">Dựa trên nhu cầu của quý khách, VNPT Bình Thủy đề xuất các giải pháp sau:
                    </p>
                </div>

                <div class="row g-4" id="resultCards"></div>

                <div class="text-center mt-5">
                    <button class="reset-link" id="resetButton">
                        <i class="fa-solid fa-rotate-right"></i> Thực hiện lại khảo sát
                    </button>
                </div>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <?php include("footer.html"); ?>
    <script>
        window.SERVICES = <?= json_encode($services) ?>;
        (function() {
            // Định nghĩa các câu hỏi
            const QUESTIONS = {
                purpose: {
                    text: "Quý khách đang quan tâm đến dịch vụ nào?",
                    options: [{
                            label: "Chữ ký số (Khai thuế, hải quan, hợp đồng...)",
                            value: "signature"
                        },
                        {
                            label: "Hóa đơn điện tử (Xuất hóa đơn bán hàng)",
                            value: "invoice"
                        },
                        {
                            label: "Cần tích hợp cả Chữ ký số và Hóa đơn điện tử",
                            value: "both"
                        }
                    ]
                },
                sig_type: {
                    text: "Quý khách ưu tiên hình thức ký số nào?",
                    options: [{
                            label: "Sử dụng USB Token (Cắm vào máy tính, độ ổn định cao)",
                            value: "token"
                        },
                        {
                            label: "Ký từ xa SmartCA (Linh hoạt trên điện thoại, không cần mang theo thiết bị)",
                            value: "remote"
                        }
                    ]
                },
                sig_user: {
                    text: "Đối tượng sử dụng chữ ký số là ai?",
                    options: [{
                            label: "Cá nhân / Hộ kinh doanh",
                            value: "personal"
                        },
                        {
                            label: "Tổ chức / Doanh nghiệp",
                            value: "enterprise"
                        }
                    ]
                },
                invoice_amount: {
                    text: "Ước tính số lượng hóa đơn sử dụng trong 1 năm?",
                    options: [{
                            label: "Dưới 500 hóa đơn",
                            value: "tier1"
                        },
                        {
                            label: "Từ 500 đến 1.000 hóa đơn",
                            value: "tier2"
                        },
                        {
                            label: "Từ 1.000 đến 5.000 hóa đơn",
                            value: "tier3"
                        },
                        {
                            label: "Trên 5.000 hóa đơn",
                            value: "tier4"
                        }
                    ]
                }
            };

            const SERVICES = window.SERVICES || [];

            // State
            let answers = {};
            let questionHistory = ['purpose'];
            let isFinished = false;

            const surveyContainer = document.getElementById('surveyContainer');
            const resultContainer = document.getElementById('resultContainer');
            const questionArea = document.getElementById('questionArea');
            const progressBar = document.getElementById('progressBar');
            const finishButtonContainer = document.getElementById('finishButtonContainer');
            const finishButton = document.getElementById('finishButton');
            const resultCards = document.getElementById('resultCards');
            const resetButton = document.getElementById('resetButton');

            function getNextQuestionId() {
                const purpose = answers['purpose'];
                const sigType = answers['sig_type'];
                const sigUser = answers['sig_user'];
                const invoiceAmount = answers['invoice_amount'];

                if (!purpose) return 'purpose';

                if (purpose === 'signature') {
                    if (!sigType) return 'sig_type';
                    if (!sigUser) return 'sig_user';
                    return null;
                }

                if (purpose === 'invoice') {
                    if (!invoiceAmount) return 'invoice_amount';
                    return null;
                }

                if (purpose === 'both') {
                    if (!sigType) return 'sig_type';
                    if (!sigUser) return 'sig_user';
                    if (!invoiceAmount) return 'invoice_amount';
                    return null;
                }

                return null;
            }

            function getExpectedTotalSteps() {
                const purpose = answers['purpose'];
                if (!purpose) return 3;
                if (purpose === 'signature') return 3;
                if (purpose === 'invoice') return 2;
                if (purpose === 'both') return 4;
                return 3;
            }

            function renderQuestion(questionId) {
                const q = QUESTIONS[questionId];
                let html = `<h2 class="question-text">${q.text}</h2><div class="d-grid gap-3">`;
                q.options.forEach(opt => {
                    const isSelected = answers[questionId] === opt.value ? 'selected' : '';
                    html += `
            <button class="option-btn ${isSelected}" data-value="${opt.value}">
              <span>${opt.label}</span>
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          `;
                });
                html += '</div>';
                questionArea.innerHTML = html;
                questionArea.classList.add('fade-in');
                setTimeout(() => questionArea.classList.remove('fade-in'), 300);

                document.querySelectorAll('.option-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        handleSelect(questionId, this.dataset.value);
                    });
                });

                const expectedSteps = getExpectedTotalSteps();
                const answeredSteps = questionHistory.indexOf(questionId);
                const progressPercent = (answeredSteps / expectedSteps) * 100;
                progressBar.style.width = Math.max(0, Math.min(progressPercent, 95)) + '%';
                finishButtonContainer.style.display = 'none';
            }

            function handleSelect(questionId, value) {
                answers[questionId] = value;

                document.querySelectorAll('.option-btn').forEach(btn => {
                    if (btn.dataset.value === value) {
                        btn.classList.add('selected');
                    } else {
                        btn.classList.remove('selected');
                    }
                });

                // Nếu người dùng chọn lại mục đích ban đầu, reset lại toàn bộ state tiến trình
                if (questionId === 'purpose') {
                    answers = {
                        purpose: value
                    };
                    questionHistory = ['purpose'];
                }

                const nextId = getNextQuestionId();
                if (nextId) {
                    if (questionHistory[questionHistory.length - 1] !== nextId) {
                        questionHistory.push(nextId);
                    }
                    setTimeout(() => renderQuestion(nextId), 300);
                } else {
                    progressBar.style.width = '100%';
                    finishButtonContainer.style.display = 'block';
                }
            }

            function finishQuiz() {
                const purpose = answers['purpose'];
                const sigType = answers['sig_type'];
                const sigUser = answers['sig_user'];
                const invoiceAmount = answers['invoice_amount'];

                let recommendations = [];
                const getService = (slug) => SERVICES.find(s => s.slug_dich_vu === slug);

                if (purpose === 'signature' || purpose === 'both') {
                    if (sigType === 'token') {
                        const s = getService('vnpt-ca');
                        if (s) {
                            let note = sigUser === 'personal' ?
                                'Gợi ý: Gói VNPT-CA 1-3 năm dành cho Cá nhân (giá từ 810.000 VNĐ)' :
                                'Gợi ý: Gói VNPT-CA 1-3 năm dành cho Doanh nghiệp/Tổ chức (giá từ 1.792.000 VNĐ)';
                            recommendations.push({
                                ...s,
                                suggestion: note
                            });
                        }
                    } else if (sigType === 'remote') {
                        const s = getService('smartca');
                        if (s) {
                            let note = sigUser === 'personal' ?
                                'Gợi ý: Gói SmartCA Cá nhân cơ bản (giá từ 220.000 VNĐ/năm)' :
                                'Gợi ý: Gói SmartCA Doanh nghiệp cơ bản/nâng cao (giá từ 1.273.000 VNĐ/năm)';
                            recommendations.push({
                                ...s,
                                suggestion: note
                            });
                        }
                    }
                }

                if (purpose === 'invoice' || purpose === 'both') {
                    const s = getService('vnpt-invoice');
                    if (s) {
                        let note = '';
                        if (invoiceAmount === 'tier1') note = 'Gợi ý: Gói hóa đơn HD300 (421.000 VNĐ) hoặc HD500 (589.000 VNĐ)';
                        else if (invoiceAmount === 'tier2') note = 'Gợi ý: Gói hóa đơn HD1.000 (940.000 VNĐ)';
                        else if (invoiceAmount === 'tier3') note = 'Gợi ý: Gói hóa đơn HD2.000 (1.404.000 VNĐ) hoặc HD5.000 (3.018.000 VNĐ)';
                        else if (invoiceAmount === 'tier4') note = 'Gợi ý: Gói hóa đơn HD10.000 (5.054.000 VNĐ) hoặc liên hệ báo giá riêng';

                        if (purpose === 'both') {
                            note += ' - Dễ dàng kết nối với chữ ký số phía trên để xuất hóa đơn.';
                        }
                        recommendations.push({
                            ...s,
                            suggestion: note
                        });
                    }
                }

                // Fallback nếu không có kết quả hợp lệ nào (an toàn)
                if (recommendations.length === 0) {
                    recommendations = SERVICES.slice(0, 2).map(s => ({
                        ...s,
                        suggestion: 'Liên hệ với chúng tôi để được tư vấn gói cước phù hợp nhất'
                    }));
                }

                displayResult(recommendations);
            }

            function displayResult(services) {
                isFinished = true;
                surveyContainer.style.display = 'none';
                resultContainer.style.display = 'block';

                let cardsHtml = '';
                services.forEach(service => {
                    const features = service.tinh_nang_noi_bat.slice(0, 3);
                    const suggestionHtml = service.suggestion ? `<div class="mt-3 p-2 bg-light rounded border border-warning text-dark small fw-bold"><i class="fa-solid fa-lightbulb text-warning me-1"></i> ${service.suggestion}</div>` : '';

                    cardsHtml += `
            <div class="col-md-6">
              <div class="result-service-card">
                <div class="service-header">
                  <h3>${service.ten_dich_vu}</h3>
                </div>
                <div class="service-body">
                  <p>${service.mo_ta_ngan}</p>
                  <ul class="feature-list">
                    ${features.map(f => `<li><i class="fa-solid fa-circle-check"></i><span>${f}</span></li>`).join('')}
                  </ul>
                  ${suggestionHtml}
                  <div class="service-footer mt-auto">
                    <a href="chitiet.php?slug=${service.slug_dich_vu}" class="detail-link">Chi tiết <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    <a href="lienhe.php?service=${encodeURIComponent(service.ten_dich_vu)}" class="btn-register text-decoration-none d-inline-flex align-items-center justify-content-center">ĐĂNG KÝ</a>
                  </div>
                </div>
              </div>
            </div>
          `;
                });
                resultCards.innerHTML = cardsHtml;
            }

            function resetSurvey() {
                answers = {};
                questionHistory = ['purpose'];
                isFinished = false;
                surveyContainer.style.display = 'block';
                resultContainer.style.display = 'none';
                progressBar.style.width = '0%';
                finishButtonContainer.style.display = 'none';
                renderQuestion('purpose');
            }

            // Sự kiện nút hoàn thành
            finishButton.addEventListener('click', finishQuiz);

            // Sự kiện reset
            resetButton.addEventListener('click', resetSurvey);

            // Khởi tạo
            renderQuestion('purpose');
        })();
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>