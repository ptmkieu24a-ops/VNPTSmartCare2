<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Tư vấn Online - VNPT Bình Thủy</title>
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
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --blue-900: #1e3a8a;
            --slate-100: #f1f5f9;
            --slate-500: #64748b;
            --slate-700: #334155;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-900: #111827;
            --green-100: #dcfce7;
            --green-700: #15803d;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #f9fafb;
            color: #1f2937;
            padding-top: 0;
        }

        /* Navbar (đồng bộ với trang Home) */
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

        .main-container {
            padding-top: 7rem;
            /* bù navbar fixed */
            padding-bottom: 4rem;
            min-height: 100vh;
        }

        /* Card container */
        .survey-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 2.5rem 2rem;
            border: 1px solid #dbeafe;
        }

        @media (min-width: 768px) {
            .survey-card {
                padding: 3rem;
            }
        }

        .header-icon {
            background: #2563eb;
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
            background: #f3f4f6;
            border-radius: 999px;
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .progress-bar {
            background: #2563eb;
            transition: width 0.4s ease;
        }

        .question-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e3a8a;
            line-height: 1.4;
            margin-bottom: 2rem;
        }

        .option-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.5rem;
            border-radius: 1rem;
            border: 2px solid #f1f5f9;
            background: white;
            transition: all 0.2s;
            text-align: left;
            font-weight: 600;
            color: #374151;
            width: 100%;
            margin-bottom: 1rem;
            cursor: pointer;
        }

        .option-btn:hover {
            border-color: #2563eb;
            background: #eff6ff;
            color: #1e3a8a;
        }

        .option-btn i {
            color: #9ca3af;
            transition: color 0.2s;
        }

        .option-btn:hover i {
            color: #2563eb;
        }

        .btn-finish {
            background: #2563eb;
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
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Kết quả */
        .badge-complete {
            background: #dcfce7;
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
            border: 1px solid #f1f5f9;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .result-service-card:hover {
            transform: translateY(-8px);
            border-color: #bfdbfe;
            box-shadow: 0 25px 30px -12px rgba(0, 0, 0, 0.15);
        }

        .service-header {
            background: #2563eb;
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
            color: #64748b;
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
            color: #334155;
            margin-bottom: 1rem;
        }

        .feature-list li i {
            color: #2563eb;
            margin-top: 0.2rem;
            flex-shrink: 0;
        }

        .service-footer {
            border-top: 1px solid #f1f5f9;
            padding-top: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .service-footer .detail-link {
            color: #2563eb;
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-decoration: none;
        }

        .service-footer .detail-link:hover {
            text-decoration: underline;
        }

        .btn-register {
            background: #2563eb;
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
            background: #1d4ed8;
        }

        .reset-link {
            color: #6b7280;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
            cursor: pointer;
        }

        .reset-link:hover {
            color: #2563eb;
        }

        /* Fade animation for step transition */
        .fade-in {
            animation: fadeSlideIn 0.3s ease;
        }

        @keyframes fadeSlideIn {
            from {
                opacity: 0;
                transform: translateX(15px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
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
        (function() {
            // Dữ liệu câu hỏi
            const QUESTIONS = [{
                    id: 1,
                    text: "Mục đích chính của quý khách khi tìm kiếm dịch vụ là gì?",
                    options: [{
                            label: "Khai thuế, bảo hiểm, hải quan",
                            value: "tax",
                            type: "ca"
                        },
                        {
                            label: "Xuất hóa đơn bán hàng cho khách",
                            value: "selling",
                            type: "invoice"
                        },
                        {
                            label: "Ký kết hợp đồng điện tử linh hoạt",
                            value: "contract",
                            type: "smartca"
                        },
                        {
                            label: "Cần tích hợp đầy đủ hệ sinh thái số",
                            value: "full",
                            type: "all"
                        }
                    ]
                },
                {
                    id: 2,
                    text: "Quý khách có thường xuyên phải di chuyển khi làm việc không?",
                    options: [{
                            label: "Có, thường xuyên ký hồ sơ ngoài văn phòng",
                            value: "yes",
                            type: "smartca"
                        },
                        {
                            label: "Ít, chủ yếu làm việc tại máy tính văn phòng",
                            value: "no",
                            type: "ca"
                        }
                    ]
                },
                {
                    id: 3,
                    text: "Lĩnh vực hoạt động chính của doanh nghiệp quý khách?",
                    options: [{
                            label: "Sản xuất, thương mại dịch vụ",
                            value: "trade",
                            type: "invoice"
                        },
                        {
                            label: "Hộ kinh doanh cá thể",
                            value: "household",
                            type: "ca"
                        },
                        {
                            label: "Tổ chức hành chính sự nghiệp",
                            value: "state",
                            type: "all"
                        }
                    ]
                }
            ];

            // Dữ liệu dịch vụ mẫu (mô phỏng SERVICES từ React)
            const SERVICES = [{
                    id: 'vnpt-ca',
                    name: 'VNPT-CA',
                    description: 'Chữ ký số USB Token truyền thống, bảo mật cao, phù hợp với doanh nghiệp cần ký kết hồ sơ thuế, bảo hiểm.',
                    features: ['Bảo mật tuyệt đối với USB Token', 'Tương thích mọi hệ thống thuế, BHXH', 'Hỗ trợ cài đặt tận nơi', 'Miễn phí đổi token khi hết hạn']
                },
                {
                    id: 'smartca',
                    name: 'SmartCA',
                    description: 'Chữ ký số từ xa không cần USB, ký ngay trên điện thoại. Linh hoạt cho người hay di chuyển.',
                    features: ['Ký mọi lúc mọi nơi qua app', 'Không cần thiết bị vật lý', 'Đáp ứng chuẩn eIDAS', 'Tích hợp sẵn với VNPT Invoice']
                },
                {
                    id: 'vnpt-invoice',
                    name: 'VNPT Invoice',
                    description: 'Hóa đơn điện tử thông minh, chuẩn TT78, giúp doanh nghiệp tiết kiệm thời gian và chi phí.',
                    features: ['Phát hành hóa đơn chỉ 1 giây', 'Tra cứu và quản lý tập trung', 'Tự động gửi email cho khách', 'Kết nối trực tiếp với cơ quan thuế']
                },
                {
                    id: 'vnpt-ibhxh',
                    name: 'VNPT iBHXH',
                    description: 'Kê khai bảo hiểm xã hội điện tử đơn giản, chính xác, giảm thiểu sai sót thủ tục hành chính.',
                    features: ['Kê khai trực tuyến 24/7', 'Tự động đồng bộ dữ liệu lao động', 'Cảnh báo sai lệch hồ sơ', 'Bảo mật dữ liệu tuyệt đối']
                }
            ];

            // State
            let currentStep = 0;
            let answers = [];
            let isFinished = false;

            const surveyContainer = document.getElementById('surveyContainer');
            const resultContainer = document.getElementById('resultContainer');
            const questionArea = document.getElementById('questionArea');
            const progressBar = document.getElementById('progressBar');
            const finishButtonContainer = document.getElementById('finishButtonContainer');
            const finishButton = document.getElementById('finishButton');
            const resultCards = document.getElementById('resultCards');
            const resetButton = document.getElementById('resetButton');

            // Render câu hỏi hiện tại
            function renderQuestion() {
                if (currentStep >= QUESTIONS.length) return;
                const q = QUESTIONS[currentStep];
                let html = `<h2 class="question-text">${q.text}</h2><div class="d-grid gap-3">`;
                q.options.forEach((opt, idx) => {
                    html += `
            <button class="option-btn" data-value="${opt.value}" data-type="${opt.type}">
              <span>${opt.label}</span>
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          `;
                });
                html += '</div>';
                questionArea.innerHTML = html;
                // Thêm class animation
                questionArea.classList.add('fade-in');
                setTimeout(() => questionArea.classList.remove('fade-in'), 300);

                // Gắn sự kiện cho các nút option
                document.querySelectorAll('.option-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const value = this.dataset.value;
                        const type = this.dataset.type;
                        handleSelect(value, type);
                    });
                });

                // Cập nhật progress bar
                const progressPercent = ((currentStep + 1) / QUESTIONS.length) * 100;
                progressBar.style.width = progressPercent + '%';

                // Hiển thị nút "Xong" nếu là bước cuối và đã trả lời đủ
                if (currentStep === QUESTIONS.length - 1 && answers.length === QUESTIONS.length) {
                    finishButtonContainer.style.display = 'block';
                } else {
                    finishButtonContainer.style.display = 'none';
                }
            }

            function handleSelect(value, type) {
                // Cập nhật câu trả lời cho bước hiện tại (nếu chưa có thì thêm, nếu có thì ghi đè)
                if (answers.length <= currentStep) {
                    answers.push(value);
                } else {
                    answers[currentStep] = value;
                }

                // Nếu chưa phải bước cuối, tự động chuyển
                if (currentStep < QUESTIONS.length - 1) {
                    currentStep++;
                    renderQuestion();
                } else {
                    // Ở bước cuối, cần bấm nút để kết thúc
                    renderQuestion(); // render lại để hiện nút
                }
            }

            function finishQuiz() {
                // Chọn ngẫu nhiên 2 dịch vụ để đề xuất (mô phỏng logic)
                const shuffled = [...SERVICES].sort(() => 0.5 - Math.random());
                const recommended = shuffled.slice(0, 2);
                displayResult(recommended);
            }

            function displayResult(services) {
                isFinished = true;
                surveyContainer.style.display = 'none';
                resultContainer.style.display = 'block';

                let cardsHtml = '';
                services.forEach(service => {
                    const features = service.features.slice(0, 3);
                    cardsHtml += `
            <div class="col-md-6">
              <div class="result-service-card">
                <div class="service-header">
                  <h3>${service.name}</h3>
                </div>
                <div class="service-body">
                  <p>${service.description}</p>
                  <ul class="feature-list">
                    ${features.map(f => `<li><i class="fa-solid fa-circle-check"></i><span>${f}</span></li>`).join('')}
                  </ul>
                  <div class="service-footer">
                    <a href="/chitiet-dv/${service.id}" class="detail-link">Chi tiết <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    <button class="btn-register">ĐĂNG KÝ</button>
                  </div>
                </div>
              </div>
            </div>
          `;
                });
                resultCards.innerHTML = cardsHtml;
            }

            function resetSurvey() {
                currentStep = 0;
                answers = [];
                isFinished = false;
                surveyContainer.style.display = 'block';
                resultContainer.style.display = 'none';
                progressBar.style.width = '0%';
                finishButtonContainer.style.display = 'none';
                renderQuestion();
            }

            // Sự kiện nút hoàn thành
            finishButton.addEventListener('click', finishQuiz);

            // Sự kiện reset
            resetButton.addEventListener('click', resetSurvey);

            // Khởi tạo
            renderQuestion();
        })();
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>