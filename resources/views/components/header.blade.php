    <!-- ===== HEADER ===== -->
    <header>
        <div class="header-inner">
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" />
                <div class="brand-text">
                    <h1>Trường Cao Đẳng Công Nghệ Thủ Đức</h1>
                    <p>Khoa Công nghệ Thông tin</p>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> Trang chủ</a></li>
                    <li><a href="{{ route('nopdon') }}"><i class="fas fa-file-upload"></i> Nộp đơn</a></li>
                    <li><a href="#"><i class="fas fa-search"></i> Tra cứu đơn</a></li>
                    <li><a href="{{ route('login') }}" class="btn-login"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                </ul>
            </nav>
        </div>
    </header>