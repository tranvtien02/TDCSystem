<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nộp Hồ Sơ Sinh Viên</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet" />
    <style>
        /* ---------- RESET ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ---------- WRAPPER ---------- */
        .app-wrapper {
            font-family: 'Inter', -apple-system, system-ui, sans-serif;
            background: linear-gradient(145deg, #f0f6fe 0%, #e3edf9 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .app-container {
            width: 100%;
            max-width: 820px;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 40px;
            box-shadow: 0 30px 80px rgba(26, 74, 122, 0.12);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* ---------- HEADER: 2 CỘT ---------- */
        .app-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 32px;
            background: linear-gradient(135deg, #0a2844 0%, #1a4a7a 100%);
            gap: 20px;
            flex-wrap: wrap;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #fff;
        }
        .header-left .icon-large {
            font-size: 30px;
            opacity: 0.9;
        }
        .header-left .title-group .title {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .header-left .title-group .sub {
            font-size: 13px;
            opacity: 0.75;
            font-weight: 400;
        }

        .header-right {
            flex: 1;
            min-width: 200px;
            max-width: 380px;
        }
        .header-right .input-group {
            display: flex;
            gap: 10px;
            background: rgba(255, 255, 255, 0.10);
            padding: 4px;
            border-radius: 16px;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .header-right .input-group .field {
            flex: 1;
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.92);
            outline: none;
            color: #0b1a2a;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            transition: box-shadow 0.2s;
            min-width: 120px;
        }
        .header-right .input-group .field:focus {
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }
        .header-right .input-group .field::placeholder {
            color: #8a9aa8;
            font-weight: 400;
        }
        .header-right .input-group .field.error {
            background: rgba(254, 242, 242, 0.95);
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.2);
        }
        .header-right .input-group .btn-check {
            padding: 12px 24px;
            background: #fff;
            color: #1a4a7a;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            font-family: 'Inter', sans-serif;
        }
        .header-right .input-group .btn-check:hover {
            background: #f0f7ff;
            transform: scale(1.02);
        }
        .header-right .input-group .btn-check:active {
            transform: scale(0.96);
        }

        /* Status lỗi */
        .status-msg {
            margin-top: 8px;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 10px;
            display: none;
            align-items: center;
            gap: 8px;
            background: rgba(254, 242, 242, 0.95);
            color: #b91c1c;
            border: 1px solid rgba(254, 202, 202, 0.6);
        }
        .status-msg.error {
            display: flex;
        }
        .status-msg i {
            font-size: 14px;
        }

        /* ---------- CONTENT ---------- */
        .app-content {
            padding: 28px 32px 32px;
        }

        /* ---------- STUDENT AREA ---------- */
        .student-area {
            display: none;
            animation: fadeIn 0.4s ease;
        }
        .student-area.visible {
            display: block;
        }
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* ---------- STUDENT INFO CARD (màu cũ) ---------- */
        .student-info-card {
            background: linear-gradient(145deg, #f0f7ff, #e3edf9);
            border-radius: 20px;
            padding: 20px 24px;
            border: 1px solid #d2e2f2;
            box-shadow: 0 4px 12px rgba(26, 74, 122, 0.06);
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 20px;
            transition: all 0.2s;
        }
        .student-info-card .info-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px 28px;
        }
        .student-info-card .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            color: #1e2a3a;
        }
        .student-info-card .info-item i {
            color: #1a4a7a;
            width: 20px;
            text-align: center;
            font-size: 16px;
        }
        .student-info-card .info-item .label {
            font-weight: 400;
            color: #5a6a7a;
            margin-right: 2px;
        }
        .student-info-card .info-item .value {
            font-weight: 600;
            color: #0b1a2a;
        }
        .student-info-card .badge-status {
            background: #1a4a7a;
            color: #fff;
            padding: 4px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(26, 74, 122, 0.15);
        }
        .student-info-card .badge-status i {
            font-size: 14px;
        }

        /* ---------- FORM ---------- */
        .form-area {
            border-top: 1px solid #eef3f8;
            padding-top: 20px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-group .label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #1e2a3a;
            margin-bottom: 6px;
        }
        .form-group .label i {
            color: #1a4a7a;
            font-size: 16px;
        }
        .form-group .label .optional {
            font-weight: 400;
            color: #8a9aa8;
            font-size: 13px;
        }
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #dce4ec;
            border-radius: 14px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            background: #fafcfe;
            transition: border-color 0.25s, box-shadow 0.25s;
            outline: none;
            color: #0b1a2a;
        }
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #1a4a7a;
            box-shadow: 0 0 0 4px rgba(26, 74, 122, 0.06);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 72px;
            line-height: 1.6;
        }
        .form-group textarea::placeholder {
            color: #a8b8c8;
        }

        .submit-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 6px;
        }
        .btn-submit {
            padding: 14px 44px;
            background: linear-gradient(135deg, #1a4a7a, #0f3a5f);
            color: #fff;
            border: none;
            border-radius: 40px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.25s;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 6px 20px rgba(26, 74, 122, 0.20);
            font-family: 'Inter', sans-serif;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(26, 74, 122, 0.30);
        }
        .btn-submit:active {
            transform: scale(0.97);
        }

        /* ---------- TOAST ---------- */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: rgba(11, 26, 42, 0.92);
            backdrop-filter: blur(8px);
            color: #fff;
            padding: 14px 32px;
            border-radius: 60px;
            font-weight: 500;
            font-size: 15px;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.20);
            display: flex;
            align-items: center;
            gap: 14px;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 999;
            pointer-events: none;
            font-family: 'Inter', sans-serif;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }
        .toast i {
            font-size: 20px;
        }
        .toast.success i {
            color: #5be0a8;
        }
        .toast.error i {
            color: #fca5a5;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 700px) {
            .app-header {
                flex-direction: column;
                align-items: stretch;
                padding: 20px 24px;
                gap: 16px;
            }
            .header-left .title-group .title {
                font-size: 20px;
            }
            .header-right {
                max-width: 100%;
            }
            .header-right .input-group .field {
                min-width: 100px;
                font-size: 14px;
                padding: 10px 14px;
            }
            .header-right .input-group .btn-check {
                padding: 10px 18px;
                font-size: 13px;
            }
            .app-content {
                padding: 20px 18px 24px;
            }
            .student-info-card {
                flex-direction: column;
                align-items: stretch;
                padding: 16px 18px;
                gap: 12px;
            }
            .student-info-card .info-group {
                flex-direction: column;
                gap: 6px;
            }
            .student-info-card .badge-status {
                align-self: flex-start;
            }
            .submit-wrap {
                justify-content: stretch;
            }
            .btn-submit {
                width: 100%;
                justify-content: center;
                padding: 14px 20px;
            }
            .toast {
                white-space: normal;
                max-width: 92%;
                padding: 12px 20px;
                border-radius: 28px;
                font-size: 14px;
            }
        }
        @media (max-width: 420px) {
            .header-left .title-group .title {
                font-size: 18px;
            }
            .header-right .input-group {
                flex-wrap: wrap;
            }
            .header-right .input-group .btn-check {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <div class="app-container">

            <!-- HEADER: trái = tiêu đề, phải = ô nhập -->
            <div class="app-header">
                <div class="header-left">
                    <div class="icon-large"><i class="fas fa-file-alt"></i></div>
                    <div class="title-group">
                        <div class="title">Nộp hồ sơ sinh viên</div>
                        <div class="sub">Hệ thống quản lý hồ sơ khoa</div>
                    </div>
                </div>
                <div class="header-right">
                    <div class="input-group">
                        <input type="text" class="field" id="studentId" placeholder="Nhập MSSV, ví dụ: 20231234" autocomplete="off" />
                        <button class="btn-check" id="checkBtn"><i class="fas fa-magnifying-glass"></i> Kiểm tra</button>
                    </div>
                    <div class="status-msg" id="statusMsg">
                        <i class="fas fa-circle-exclamation"></i>
                        <span id="statusText"></span>
                    </div>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="app-content">

                <!-- STUDENT AREA (hiển thị khi nhập đúng) -->
                <div class="student-area" id="studentArea">

                    <!-- THÔNG TIN SINH VIÊN – CARD MÀU CŨ -->
                    <div class="student-info-card">
                        <div class="info-group">
                            <div class="info-item">
                                <i class="fas fa-id-card"></i>
                                <span class="label">MSSV:</span>
                                <span class="value" id="studentIdDisplay">20231234</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-user-graduate"></i>
                                <span class="label">Họ tên:</span>
                                <span class="value" id="studentNameDisplay">Nguyễn Văn A</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-school"></i>
                                <span class="label">Lớp:</span>
                                <span class="value" id="studentClassDisplay">CNTT-K43</span>
                            </div>
                        </div>
                        <div class="badge-status">
                            <i class="fas fa-check-circle"></i> Đã xác thực
                        </div>
                    </div>

                    <!-- Form -->
                    <div class="form-area">
                        <div class="form-group">
                            <div class="label"><i class="fas fa-folder-open"></i> Loại hồ sơ</div>
                            <select id="docTypeSelect">
                                <option value="">-- Chọn loại hồ sơ --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <div class="label"><i class="fas fa-pen"></i> Lý do nộp <span class="optional">(không bắt buộc)</span></div>
                            <textarea id="reasonInput" placeholder="Nhập lý do nếu có..."></textarea>
                        </div>
                        <div class="submit-wrap">
                            <button class="btn-submit" id="submitBtn">
                                <i class="fas fa-paper-plane"></i> Gửi hồ sơ
                            </button>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /app-content -->

        </div>
        <!-- /app-container -->
    </div>
    <!-- /app-wrapper -->

    <!-- TOAST -->
    <div class="toast" id="toast">
        <i id="toastIcon" class="fas fa-check-circle"></i>
        <span id="toastMessage">Đã nộp thành công!</span>
    </div>

    <script>
        (function() {
            'use strict';

            // Dữ liệu mẫu
            const studentDB = {
                '20231234': {
                    name: 'Nguyễn Văn A',
                    class: 'CNTT-K43',
                    documents: [
                        'Đơn xin nhập học',
                        'Bảng điểm THPT',
                        'Giấy khai sinh',
                        'Ảnh thẻ 3x4',
                        'Sơ yếu lý lịch'
                    ]
                },
                '20235678': {
                    name: 'Trần Thị B',
                    class: 'KTPM-K44',
                    documents: [
                        'Đơn xin nhập học',
                        'Bảng điểm THPT',
                        'Giấy khai sinh',
                        'Ảnh thẻ 3x4',
                        'Sơ yếu lý lịch',
                        'Giấy chứng nhận tốt nghiệp'
                    ]
                },
                '20239999': {
                    name: 'Lê Văn C',
                    class: 'DTVT-K42',
                    documents: [
                        'Đơn xin nhập học',
                        'Bảng điểm THPT',
                        'Giấy khai sinh'
                    ]
                }
            };

            // DOM
            const studentIdInput = document.getElementById('studentId');
            const checkBtn = document.getElementById('checkBtn');
            const statusMsg = document.getElementById('statusMsg');
            const statusText = document.getElementById('statusText');
            const studentArea = document.getElementById('studentArea');
            const studentIdDisplay = document.getElementById('studentIdDisplay');
            const studentNameDisplay = document.getElementById('studentNameDisplay');
            const studentClassDisplay = document.getElementById('studentClassDisplay');
            const docTypeSelect = document.getElementById('docTypeSelect');
            const reasonInput = document.getElementById('reasonInput');
            const submitBtn = document.getElementById('submitBtn');
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            const toastIcon = document.getElementById('toastIcon');

            let currentStudentId = null;
            let currentDocList = [];

            // Kiểm tra định dạng MSSV (8 chữ số)
            function isValidStudentId(id) {
                return /^\d{8}$/.test(id);
            }

            // Hiển thị lỗi
            function showError(message) {
                statusMsg.className = 'status-msg error';
                statusText.textContent = message;
                statusMsg.style.display = 'flex';
                studentIdInput.classList.add('error');
            }

            function hideStatus() {
                statusMsg.className = 'status-msg';
                statusMsg.style.display = 'none';
                studentIdInput.classList.remove('error');
            }

            // Toast
            function showToast(message, type) {
                toast.className = 'toast ' + type;
                toastMessage.textContent = message;
                toastIcon.className = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
                void toast.offsetWidth;
                toast.classList.add('show');
                clearTimeout(toast._timer);
                toast._timer = setTimeout(() => toast.classList.remove('show'), 4000);
            }

            // Đổ dropdown
            function populateDropdown(docList) {
                docTypeSelect.innerHTML = '<option value="">-- Chọn loại hồ sơ --</option>';
                if (docList && docList.length > 0) {
                    docList.forEach(doc => {
                        const opt = document.createElement('option');
                        opt.value = doc;
                        opt.textContent = doc;
                        docTypeSelect.appendChild(opt);
                    });
                }
            }

            // Tải thông tin sinh viên
            function loadStudentData(studentId) {
                return studentDB[studentId] || null;
            }

            // Xử lý kiểm tra
            function handleCheck() {
                const raw = studentIdInput.value.trim();

                // Reset
                hideStatus();
                studentArea.classList.remove('visible');
                studentArea.style.display = 'none';
                currentStudentId = null;
                currentDocList = [];

                if (raw === '') {
                    showError('Vui lòng nhập mã số sinh viên.');
                    return;
                }

                if (!isValidStudentId(raw)) {
                    showError('Mã số sinh viên phải gồm 8 chữ số.');
                    return;
                }

                const record = loadStudentData(raw);
                if (!record) {
                    showError('Mã số sinh viên không tồn tại. Vui lòng thử lại.');
                    return;
                }

                // Thành công
                hideStatus();
                currentStudentId = raw;
                currentDocList = record.documents.slice();

                // Cập nhật thông tin
                studentNameDisplay.textContent = record.name;
                studentIdDisplay.textContent = raw;
                studentClassDisplay.textContent = record.class || 'Chưa cập nhật';

                populateDropdown(currentDocList);

                // Reset các trường
                reasonInput.value = '';
                docTypeSelect.value = '';

                // Hiển thị
                studentArea.style.display = 'block';
                void studentArea.offsetWidth;
                studentArea.classList.add('visible');
            }

            // Xử lý gửi
            function handleSubmit() {
                if (!currentStudentId) {
                    showToast('Vui lòng nhập mã số sinh viên hợp lệ trước khi gửi.', 'error');
                    return;
                }

                const selectedDoc = docTypeSelect.value;
                if (!selectedDoc) {
                    showToast('Vui lòng chọn loại hồ sơ.', 'error');
                    docTypeSelect.focus();
                    return;
                }

                const reason = reasonInput.value.trim();

                const studentName = studentNameDisplay.textContent;
                const studentClass = studentClassDisplay.textContent;
                const msg = `✅ Đã nộp hồ sơ "${selectedDoc}" cho sinh viên ${studentName} (${currentStudentId}) - Lớp ${studentClass}` +
                    (reason ? ` với lý do: "${reason}"` : '');

                showToast(msg, 'success');

                // Reset
                docTypeSelect.value = '';
                reasonInput.value = '';

                console.log(`[SUBMIT] Student: ${currentStudentId}, Doc: ${selectedDoc}, Reason: ${reason || '(trống)'}`);
            }

            // Events
            checkBtn.addEventListener('click', handleCheck);
            studentIdInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleCheck();
                }
            });
            submitBtn.addEventListener('click', handleSubmit);
            toast.addEventListener('click', () => toast.classList.remove('show'));

            // Focus
            studentIdInput.focus();

            // Debug
            window.__studentDB = studentDB;
            console.log('📘 Hệ thống sẵn sàng. Mã mẫu: 20231234, 20235678, 20239999');
        })();
    </script>

</body>
</html>