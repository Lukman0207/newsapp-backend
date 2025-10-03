@extends('layouts.app')

@section('title', 'Login - SMKN 8 JEMBER')

@section('content')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
        <div class="col-md-6 col-lg-5 col-xl-4">
            <div class="card glass-effect shadow-xl border-0 fade-in">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="avatar mx-auto mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <img src="{{ asset('images/smknobg.png') }}" alt="SMKN 8 JEMBER" style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <h2 class="card-title text-gradient">SMKN 8 JEMBER</h2>
                        <p class="text-muted">Masuk ke akun Anda</p>
                    </div>
                    
                    <div id="alert-container" class="mb-3"></div>
                    <form id="loginForm" autocomplete="on">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required autocomplete="email">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="loginBtn">
                                <span class="spinner-border spinner-border-sm me-2 loading" role="status"></span>
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="text-muted">Belum punya akun? 
                            <a href="#" onclick="showRegisterModal()">Daftar di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus me-2"></i>Daftar Akun Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="registerForm" autocomplete="on">
                    <div class="mb-3">
                        <label for="registerName" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="registerName" name="name" required autocomplete="name">
                    </div>
                    
                    <div class="mb-3">
                        <label for="registerEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="registerEmail" name="email" required autocomplete="email">
                    </div>
                    
                    <div class="mb-3">
                        <label for="registerPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="registerPassword" name="password" required autocomplete="new-password">
                    </div>
                    
                    <div class="mb-3">
                        <label for="registerRole" class="form-label">Role</label>
                        <select class="form-select" id="registerRole" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="reporter">Reporter</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="registerBtn" onclick="register()">
                    <span class="spinner-border spinner-border-sm me-2 loading" role="status"></span>
                    <i class="fas fa-user-plus me-2"></i>Daftar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
    
    // Login form submission
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        login();
    });
});

function showRegisterModal() {
    const modal = new bootstrap.Modal(document.getElementById('registerModal'));
    modal.show();
}

function login() {
    const form = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const formData = new FormData(form);
    
    console.log('Submitting login...');
    showLoading(loginBtn);
    
    axios.post('/api/login', {
        email: formData.get('email'),
        password: formData.get('password')
    })
    .then(response => {
        console.log('Login OK:', response?.data);
        const { token, role } = response.data || {};
        
        // Store token and role
        localStorage.setItem('auth_token', token);
        localStorage.setItem('user_role', role);
        // Set auth cookie for server-rendered pages (so middleware dapat mengenali user)
        try {
            document.cookie = `auth_token=${token}; path=/; max-age=${60 * 60 * 24 * 30}`; // 30 hari
        } catch (e) {
            console.warn('Gagal set auth cookie:', e);
        }
        
        // Set axios default header
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
        
        // Redirect dengan verifikasi role via /api/profile sebagai fallback
        setTimeout(() => navigateAfterLogin(role, token), 150);
        
        showAlert('Login berhasil!', 'success');
    })
    .catch(error => {
        console.error('Login error:', error?.response?.status, error?.response?.data);
        handleApiError(error);
    })
    .finally(() => {
        hideLoading(loginBtn);
    });
}

function navigateAfterLogin(initialRole, token) {
    const go = (r) => {
        if (r === 'admin') {
            console.log('Redirecting -> /admin/dashboard');
            window.location.replace('/admin/dashboard');
            return;
        }
        if (r === 'reporter') {
            console.log('Redirecting -> /reporter/dashboard');
            window.location.replace('/reporter/dashboard');
            return;
        }
        console.log('Redirecting -> /news (fallback)');
        window.location.replace('/news');
    };

    if (initialRole === 'admin' || initialRole === 'reporter') {
        go(initialRole);
        // Hard fallback jika browser tidak pindah dalam 1.5s
        setTimeout(() => go(initialRole), 1500);
        return;
    }

    if (!token) {
        go(null);
        return;
    }

    axios.get('/api/profile', { headers: { Authorization: 'Bearer ' + token } })
        .then(res => {
            const r = (res.data && (res.data.role || (res.data.user && res.data.user.role))) || null;
            go(r);
            setTimeout(() => go(r), 1500);
        })
        .catch(() => {
            go(null);
            setTimeout(() => go(null), 1500);
        });
}

function register() {
    const form = document.getElementById('registerForm');
    const registerBtn = document.getElementById('registerBtn');
    const formData = new FormData(form);
    
    showLoading(registerBtn);
    
    axios.post('/api/register', {
        name: formData.get('name'),
        email: formData.get('email'),
        password: formData.get('password'),
        role: formData.get('role')
    })
    .then(response => {
        showAlert('Pendaftaran berhasil! Silakan login.', 'success');
        
        // Close modal and clear form
        const modal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
        modal.hide();
        form.reset();
        
        // Fill login form with registered email
        document.getElementById('email').value = formData.get('email');
    })
    .catch(error => {
        handleApiError(error);
    })
    .finally(() => {
        hideLoading(registerBtn);
    });
}
</script>
@endsection

