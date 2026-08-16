<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Darkbor - Trang chủ</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 270px;
            background: #0f172a;
            color: #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 24px 18px;
            flex-shrink: 0;
            transition: width 0.3s;
            overflow-y: auto;
        }

        .sidebar .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 700;
            padding-bottom: 24px;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 24px;
            cursor: pointer;
        }

        .sidebar .logo i {
            font-size: 28px;
            color: #38bdf8;
        }

        .sidebar .logo span {
            color: #f8fafc;
            letter-spacing: -0.5px;
        }

        .sidebar .logo small {
            font-size: 12px;
            font-weight: 400;
            color: #94a3b8;
            margin-left: 4px;
        }

        .sidebar .menu {
            list-style: none;
            flex: 1;
        }

        .sidebar .menu li {
            margin-bottom: 6px;
        }

        .sidebar .menu li a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 15px;
        }

        .sidebar .menu li a i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar .menu li a:hover {
            background: #1e293b;
            color: #fff;
        }

        .sidebar .menu li a.active {
            background: #2563eb;
            color: #fff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .sidebar .menu li a .badge {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 10px;
            border-radius: 20px;
        }

        .sidebar .logout-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            margin-top: 12px;
            border-radius: 10px;
            color: #fca5a5;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            background: transparent;
            width: 100%;
            font-size: 15px;
            cursor: pointer;
            border-top: 1px solid #1e293b;
            padding-top: 20px;
        }

        .sidebar .logout-btn i {
            width: 20px;
            text-align: center;
        }

        .sidebar .logout-btn:hover {
            background: #1e293b;
            color: #fecaca;
        }

        /* ===== MAIN ===== */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* ===== HEADER ===== */
        .header {
            background: #ffffff;
            padding: 14px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
        }

        .header .left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header .left .page-title {
            font-size: 20px;
            font-weight: 600;
            color: #0f172a;
        }

        .header .left .page-title i {
            color: #2563eb;
            margin-right: 10px;
        }

        .header .right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header .right .user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header .right .user .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
        }

        .header .right .user .info {
            text-align: right;
        }

        .header .right .user .info .name {
            font-weight: 600;
            color: #0f172a;
            font-size: 14px;
        }

        .header .right .user .info .role {
            font-size: 12px;
            color: #64748b;
        }

        .header .right .actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header .right .actions .btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: transparent;
            color: #475569;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .header .right .actions .btn:hover {
            background: #f1f5f9;
        }

        .header .right .actions .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }

        .header .right .actions .btn-primary:hover {
            background: #1d4ed8;
        }

        .header .right .actions .btn-danger {
            color: #ef4444;
            border-color: #fca5a5;
        }

        .header .right .actions .btn-danger:hover {
            background: #fef2f2;
        }

        /* ===== CONTENT ===== */
        .content {
            flex: 1;
            padding: 28px 32px;
            overflow-y: auto;
            background: #f8fafc;
        }

        /* Stat cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stats .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 20px 22px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }

        .stats .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .stats .stat-card .label {
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stats .stat-card .value {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        .stats .stat-card .change {
            font-size: 12px;
            font-weight: 500;
            margin-top: 4px;
        }

        .stats .stat-card .change.up {
            color: #22c55e;
        }

        .stats .stat-card .change.down {
            color: #ef4444;
        }

        .stat-card .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
        }

        .stat-card .top-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bg-blue {
            background: #2563eb;
        }
        .bg-green {
            background: #22c55e;
        }
        .bg-yellow {
            background: #eab308;
        }
        .bg-red {
            background: #ef4444;
        }
        .bg-purple {
            background: #8b5cf6;
        }

        /* Bảng danh sách hồ sơ */
        .section-title {
            font-size: 17px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #2563eb;
        }

        .table-wrapper {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        }

        .table-wrapper table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .table-wrapper thead {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-wrapper thead th {
            text-align: left;
            padding: 14px 20px;
            font-weight: 600;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table-wrapper tbody td {
            padding: 14px 20px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }

        .table-wrapper tbody tr:last-child td {
            border-bottom: none;
        }

        .table-wrapper tbody tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        .status.pending {
            background: #fef9c3;
            color: #854d0e;
        }
        .status.pending .dot {
            background: #eab308;
        }

        .status.processing {
            background: #dbeafe;
            color: #1e40af;
        }
        .status.processing .dot {
            background: #2563eb;
        }

        .status.approved {
            background: #dcfce7;
            color: #166534;
        }
        .status.approved .dot {
            background: #22c55e;
        }

        .status.rejected {
            background: #fee2e2;
            color: #991b1b;
        }
        .status.rejected .dot {
            background: #ef4444;
        }

        .status.done {
            background: #e0e7ff;
            color: #3730a3;
        }
        .status.done .dot {
            background: #6366f1;
        }

        .badge-count {
            background: #e2e8f0;
            color: #475569;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 72px;
                padding: 16px 10px;
            }
            .sidebar .logo span,
            .sidebar .logo small,
            .sidebar .menu li a span,
            .sidebar .menu li a .badge,
            .sidebar .logout-btn span {
                display: none;
            }
            .sidebar .logo {
                justify-content: center;
                padding-bottom: 16px;
                margin-bottom: 16px;
            }
            .sidebar .menu li a,
            .sidebar .logout-btn {
                justify-content: center;
                padding: 12px;
            }
            .header {
                padding: 12px 16px;
                flex-wrap: wrap;
                gap: 8px;
            }
            .header .right .user .info {
                display: none;
            }
            .content {
                padding: 16px;
            }
            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .stats .stat-card .value {
                font-size: 20px;
            }
            .table-wrapper {
                overflow-x: auto;
            }
            .table-wrapper table {
                font-size: 12px;
            }
            .table-wrapper thead th,
            .table-wrapper tbody td {
                padding: 10px 12px;
            }
        }

        @media (max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }
            .header .right .actions .btn span {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="logo" onclick="location.href='/'">
            <i class="fas fa-layer-group"></i>
            <span>Darkbor <small>v2</small></span>
        </div>

        <ul class="menu">
            <li><a href="#" class="active"><i class="fas fa-home"></i> <span>Trang chủ</span></a></li>
            <li><a href="#"><i class="fas fa-folder-open"></i> <span>Hồ sơ</span> <span class="badge">12</span></a></li>
            <li><a href="#"><i class="fas fa-clock"></i> <span>Đang xử lý</span> <span class="badge">5</span></a></li>
            <li><a href="#"><i class="fas fa-check-circle"></i> <span>Đã hoàn thành</span></a></li>
            <li><a href="#"><i class="fas fa-chart-bar"></i> <span>Thống kê</span></a></li>
            <li><a href="#"><i class="fas fa-cog"></i> <span>Cài đặt</span></a></li>
        </ul>

        <button class="logout-btn" onclick="handleLogout()">
            <i class="fas fa-sign-out-alt"></i>
            <span>Đăng xuất</span>
        </button>
    </aside>

    <!-- ===== MAIN ===== -->
    <div class="main">

        <!-- ===== HEADER ===== -->
        <header class="header">
            <div class="left">
                <div class="page-title">
                    <i class="fas fa-tachometer-alt"></i> Tổng quan
                </div>
            </div>
            <div class="right">
                <div class="user">
                    <div class="avatar">TA</div>
                    <div class="info">
                        <div class="name">Trần Văn A</div>
                        <div class="role"><i class="fas fa-user-shield" style="margin-right: 4px;"></i>Quản trị viên</div>
                    </div>
                </div>
                <div class="actions">
                    <a href="/" class="btn" title="Về trang chủ">
                        <i class="fas fa-home"></i> <span>Trang chủ</span>
                    </a>
                    <button class="btn btn-danger" onclick="handleLogout()">
                        <i class="fas fa-sign-out-alt"></i> <span>Đăng xuất</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- ===== CONTENT ===== -->
        <section class="content">

            <!-- Thống kê trạng thái hồ sơ -->
            <div class="stats">
                <div class="stat-card">
                    <div class="top-row">
                        <div class="label"><i class="fas fa-file-alt" style="color:#2563eb;"></i> Tổng hồ sơ</div>
                        <div class="icon-circle bg-blue"><i class="fas fa-folder"></i></div>
                    </div>
                    <div class="value">248</div>
                    <div class="change up"><i class="fas fa-arrow-up"></i> +12% so với tháng trước</div>
                </div>
                <div class="stat-card">
                    <div class="top-row">
                        <div class="label"><i class="fas fa-clock" style="color:#eab308;"></i> Đang chờ</div>
                        <div class="icon-circle bg-yellow"><i class="fas fa-hourglass-half"></i></div>
                    </div>
                    <div class="value">34</div>
                    <div class="change down"><i class="fas fa-arrow-down"></i> -3% so với tháng trước</div>
                </div>
                <div class="stat-card">
                    <div class="top-row">
                        <div class="label"><i class="fas fa-spinner" style="color:#2563eb;"></i> Đang xử lý</div>
                        <div class="icon-circle bg-blue"><i class="fas fa-sync-alt"></i></div>
                    </div>
                    <div class="value">18</div>
                    <div class="change up"><i class="fas fa-arrow-up"></i> +5% so với tháng trước</div>
                </div>
                <div class="stat-card">
                    <div class="top-row">
                        <div class="label"><i class="fas fa-check-circle" style="color:#22c55e;"></i> Đã hoàn thành</div>
                        <div class="icon-circle bg-green"><i class="fas fa-check"></i></div>
                    </div>
                    <div class="value">196</div>
                    <div class="change up"><i class="fas fa-arrow-up"></i> +8% so với tháng trước</div>
                </div>
            </div>

            <!-- Danh sách hồ sơ gần đây -->
            <div class="section-title">
                <i class="fas fa-list-ul"></i> Hồ sơ gần đây
                <span class="badge-count">12 hồ sơ mới</span>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Mã hồ sơ</th>
                            <th>Tên hồ sơ</th>
                            <th>Người nộp</th>
                            <th>Ngày nộp</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>#HS-2026-001</strong></td>
                            <td>Đăng ký kinh doanh hộ cá thể</td>
                            <td>Nguyễn Thị B</td>
                            <td>12/08/2026</td>
                            <td><span class="status pending"><span class="dot"></span> Chờ duyệt</span></td>
                        </tr>
                        <tr>
                            <td><strong>#HS-2026-002</strong></td>
                            <td>Xin cấp giấy phép xây dựng</td>
                            <td>Lê Văn C</td>
                            <td>11/08/2026</td>
                            <td><span class="status processing"><span class="dot"></span> Đang xử lý</span></td>
                        </tr>
                        <tr>
                            <td><strong>#HS-2026-003</strong></td>
                            <td>Đăng ký bảo hộ nhãn hiệu</td>
                            <td>Phạm Thị D</td>
                            <td>10/08/2026</td>
                            <td><span class="status approved"><span class="dot"></span> Đã duyệt</span></td>
                        </tr>
                        <tr>
                            <td><strong>#HS-2026-004</strong></td>
                            <td>Xin cấp lại giấy chứng nhận</td>
                            <td>Hoàng Văn E</td>
                            <td>09/08/2026</td>
                            <td><span class="status rejected"><span class="dot"></span> Từ chối</span></td>
                        </tr>
                        <tr>
                            <td><strong>#HS-2026-005</strong></td>
                            <td>Đăng ký tham gia đấu thầu</td>
                            <td>Trần Thị F</td>
                            <td>08/08/2026</td>
                            <td><span class="status done"><span class="dot"></span> Hoàn thành</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

    </div>

    <script>
        function handleLogout() {
            if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
                alert('Đã đăng xuất! (Chức năng giả lập)');
                // window.location.href = '/login.html';
            }
        }
    </script>

</body>
</html>