<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMKN 8 JEMBER')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/smknobg.png') }}" alt="SMKN 8 JEMBER" class="me-2" style="height: 35px; width: auto;">
                SMKN 8 JEMBER
            </a>
            
            @if(request()->is('admin*') || request()->is('reporter*'))
            <div class="d-flex align-items-center">
                <!-- Tombol Kembali ke Dashboard -->
                <a href="{{ request()->is('admin*') ? route('admin.dashboard') : route('reporter.dashboard') }}" 
                   class="btn btn-outline-light btn-sm me-3" 
                   title="Kembali ke Dashboard">
                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                </a>
                
                <span class="navbar-text me-3 text-light">
                    <i class="fas fa-user me-1"></i>
                    <span id="navbarUserName">User</span>
                    <span class="badge bg-primary ms-1" id="navbarUserRole">{{ request()->is('admin*') ? 'Admin' : 'Reporter' }}</span>
                </span>
                <a href="#" class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </a>
            </div>
            @else
            <!-- Public navigation -->
            <div class="d-flex align-items-center">
                @auth
                    <span class="navbar-text me-3 text-light">
                        <i class="fas fa-user me-1"></i>
                        Selamat datang, {{ auth()->user()->name }}
                    </span>
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard Admin
                        </a>
                    @elseif(auth()->user()->role === 'reporter')
                        <a href="{{ route('reporter.dashboard') }}" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard Reporter
                        </a>
                    @endif
                    <a href="#" class="btn btn-outline-light btn-sm" onclick="logout()">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                @endauth
            </div>
            @endif
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @if(request()->is('admin*') || request()->is('reporter*'))
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        @if(request()->is('admin*'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.users') }}">
                                <i class="fas fa-users me-2"></i>Manajemen Reporter
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.news') }}">
                                <i class="fas fa-newspaper me-2"></i>Manajemen Berita
                            </a>
                        </li>
                        @elseif(request()->is('reporter*'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reporter.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reporter.news') }}">
                                <i class="fas fa-newspaper me-2"></i>Berita Saya
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reporter.news.create') }}">
                                <i class="fas fa-plus me-2"></i>Tambah Berita
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('public.news') }}">
                                <i class="fas fa-globe me-2"></i>Lihat Berita
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('page-title', 'Dashboard')</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        @yield('page-actions')
                    </div>
                </div>
                
                <!-- Alert Messages -->
                <div id="alert-container"></div>
                
                @yield('content')
            </main>
            @else
            <!-- Public content (no sidebar) -->
            <main class="col-12">
                <!-- Page Header for Public Pages -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('page-title', 'Berita')</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        @yield('page-actions')
                    </div>
                </div>
                
                <div class="container-fluid px-0">
                    @yield('content')
                </div>
            </main>
            @endif
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <script>
        // Set CSRF token for Axios
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Set Authorization header if token exists
        const token = localStorage.getItem('auth_token');
        if (token) {
            axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;
        }
        
        // Add response interceptor to handle 401 errors globally
        axios.interceptors.response.use(
            response => response,
            error => {
                if (error.response && error.response.status === 401) {
                    // Token expired or invalid
                    localStorage.removeItem('auth_token');
                    
                    // Only redirect to login if not on public pages
                    const publicPages = ['/news', '/', '/login'];
                    const isPublicPage = publicPages.some(page => window.location.pathname === page);
                    
                    if (!isPublicPage && window.location.pathname !== '/login') {
                        alert('Sesi Anda telah berakhir. Silakan login ulang.');
                        window.location.href = '/login';
                    }
                }
                return Promise.reject(error);
            }
        );

        // Try load profile info for navbar display (non-blocking)
        try {
            axios.get('/api/profile')
                .then(resp => {
                    if (resp && resp.data && resp.data.user) {
                        const u = resp.data.user;
                        const nameEl = document.getElementById('navbarUserName');
                        const roleEl = document.getElementById('navbarUserRole');
                        if (nameEl) nameEl.textContent = u.name || nameEl.textContent;
                        if (roleEl) roleEl.textContent = (u.role ? u.role.charAt(0).toUpperCase() + u.role.slice(1) : roleEl.textContent);
                    }
                })
                .catch(() => {});
        } catch (e) {}
        
        // Show alert function
        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alert-container');
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            alertContainer.innerHTML = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                const alert = alertContainer.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
        
        // Show loading function
        function showLoading(element) {
            element.classList.add('loading');
            element.disabled = true;
        }
        
        // Hide loading function
        function hideLoading(element) {
            element.classList.remove('loading');
            element.disabled = false;
        }
        
        // Logout function
        function logout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                // Call logout API
                axios.post('/api/logout')
                    .then(response => {
                        // Clear local storage
                        localStorage.removeItem('auth_token');
                        localStorage.removeItem('user_role');
                        
                        // Clear cookies
                        document.cookie = 'auth_token=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
                        
                        // Clear axios header
                        delete axios.defaults.headers.common['Authorization'];
                        
                        // Show success message
                        showAlert('Logout berhasil', 'success');
                        
                        // Redirect to login page
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 1000);
                    })
                    .catch(error => {
                        console.error('Logout error:', error);
                        // Even if API call fails, still clear everything and redirect
                        localStorage.removeItem('auth_token');
                        localStorage.removeItem('user_role');
                        document.cookie = 'auth_token=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
                        delete axios.defaults.headers.common['Authorization'];
                        window.location.href = '/login';
                    });
            }
        }
        
        // Handle API errors
        function handleApiError(error) {
            console.error('API Error:', error);
            if (error.response) {
                const message = error.response.data.message || 'Terjadi kesalahan pada server';
                showAlert(message, 'error');
            } else {
                showAlert('Terjadi kesalahan jaringan', 'error');
            }
        }
    </script>
    
    @yield('scripts')
</body>
</html>
