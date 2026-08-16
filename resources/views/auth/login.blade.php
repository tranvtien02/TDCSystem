   
   
   
   

    @extends('layouts.app')

@section('title', 'Login')

@section('content')

   <!-- ===== TOÀN BỘ LOGIN NẰM TRONG CLASS .login-page ===== -->
    <div class="login-page">
        <div class="login-container">
            <!-- LEFT: CHỈ CÒN ẢNH, KHÔNG CÓ CHỮ -->
            <div class="login-image">
                <img src="../images/banner-login.jpg" alt="Login" />
            </div>

            <!-- RIGHT: LOGIN FORM -->
            <div class="login-form">
                <div class="form-header">
                    <div class="logo-small">
                        <img src="../images/logo.png" alt="Logo" />
                        <span>Fit-TDC</span>
                    </div>
                    <h3>Đăng nhập</h3>
                    <p>Nhập thông tin tài khoản để tiếp tục</p>
                </div>

                <form>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Tên đăng nhập</label>
                        <div class="input-wrap">
                            <input type="text" placeholder="Nhập tên đăng nhập hoặc email" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Mật khẩu</label>
                        <div class="input-wrap">
                            <input type="password" id="password" placeholder="Nhập mật khẩu" />
                            <button type="button" class="toggle-pass" id="togglePass">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" checked />
                            Ghi nhớ tôi
                        </label>
                        <a href="#" class="forgot-link">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="btn-login-submit">
                        Đăng nhập <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="form-footer">
                    <a href="{{ route('home') }}" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
                </div>
            </div>
        </div>
    </div>

    

@endsection
