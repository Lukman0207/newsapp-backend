@extends('layouts.app')

@section('title', 'Dashboard Reporter - SMKN 8 JEMBER')

@section('page-title', 'Dashboard Reporter')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Berita Saya
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="myNews">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Published
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="publishedNews">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Draft
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="draftNews">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-edit fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Berita Hari Ini
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="todayNews">0</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- My Recent News -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Berita Saya Terbaru</h6>
                <a href="/reporter/news/create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Tambah Berita
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="myNewsTable">
                            <tr>
                                <td colspan="5" class="text-center">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions removed as requested -->
        <!-- Profile Info -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profil Saya</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="avatar bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <h5 id="userName">Loading...</h5>
                    <p class="text-muted" id="userEmail">Loading...</p>
                    <span class="badge bg-primary">Reporter</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- All News (Read Only) -->
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Semua Berita</h6>
                <a href="/public/news" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i>Lihat Semua
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Author</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody id="allNewsTable">
                            <tr>
                                <td colspan="5" class="text-center">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.text-gray-300 {
    color: #dddfeb !important;
}
.text-gray-800 {
    color: #5a5c69 !important;
}
.font-weight-bold {
    font-weight: 700 !important;
}
.text-xs {
    font-size: 0.7rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
    loadUserProfile();
});

function loadDashboardData() {
    // Load statistics
    loadMyNewsStatistics();
    
    // Load my recent news
    loadMyRecentNews();
    
    // Load all news
    loadAllNews();
}

function loadUserProfile() {
    axios.get('/api/profile')
        .then(response => {
            const user = response.data.user;
            document.getElementById('userName').textContent = user.name;
            document.getElementById('userEmail').textContent = user.email;
        })
        .catch(error => {
            console.error('Error loading user profile:', error);
        });
}

function loadMyNewsStatistics() {
    axios.get('/api/news')
        .then(response => {
            const allNews = response.data;
            const userId = getCurrentUserId();
            
            // Filter news by current user
            const myNews = allNews.filter(item => item.user_id === userId);
            const published = myNews.filter(item => item.status === 'published').length;
            const draft = myNews.filter(item => item.status === 'draft').length;
            
            // Count today's news
            const today = new Date().toDateString();
            const todayNews = myNews.filter(item => 
                new Date(item.created_at).toDateString() === today
            ).length;
            
            document.getElementById('myNews').textContent = myNews.length;
            document.getElementById('publishedNews').textContent = published;
            document.getElementById('draftNews').textContent = draft;
            document.getElementById('todayNews').textContent = todayNews;
        })
        .catch(error => {
            console.error('Error loading news statistics:', error);
        });
}

function loadMyRecentNews() {
    axios.get('/api/news')
        .then(response => {
            const allNews = response.data;
            const userId = getCurrentUserId();
            
            // Filter and sort by current user
            const myNews = allNews
                .filter(item => item.user_id === userId)
                .sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
                .slice(0, 5);
                
            const tableBody = document.getElementById('myNewsTable');
            
            if (myNews.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada berita</td></tr>';
                return;
            }
            
            tableBody.innerHTML = myNews.map(item => `
                <tr>
                    <td>${item.title}</td>
                    <td>${item.category}</td>
                    <td>
                        <span class="badge ${item.status === 'published' ? 'bg-success' : 'bg-warning'}">
                            ${item.status === 'published' ? 'Published' : 'Draft'}
                        </span>
                    </td>
                    <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                    <td>
                        <a href="/reporter/news/${item.id}/edit" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="deleteNews(${item.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading my recent news:', error);
            document.getElementById('myNewsTable').innerHTML = 
                '<tr><td colspan="5" class="text-center text-danger">Error loading data</td></tr>';
        });
}

function loadAllNews() {
    axios.get('/api/news')
        .then(response => {
            const news = response.data.slice(0, 5); // Get latest 5 news
            const tableBody = document.getElementById('allNewsTable');
            
            if (news.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada berita</td></tr>';
                return;
            }
            
            tableBody.innerHTML = news.map(item => `
                <tr>
                    <td>${item.title}</td>
                    <td>${item.author ? item.author.name : 'Unknown'}</td>
                    <td>${item.category}</td>
                    <td>
                        <span class="badge ${item.status === 'published' ? 'bg-success' : 'bg-warning'}">
                            ${item.status === 'published' ? 'Published' : 'Draft'}
                        </span>
                    </td>
                    <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                </tr>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading all news:', error);
            document.getElementById('allNewsTable').innerHTML = 
                '<tr><td colspan="5" class="text-center text-danger">Error loading data</td></tr>';
        });
}

function getCurrentUserId() {
    // This should be stored when user logs in
    // For now, we'll get it from the profile API
    return localStorage.getItem('user_id') || null;
}

function deleteNews(id) {
    if (confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
        axios.delete(`/api/news/${id}`)
            .then(response => {
                showAlert('Berita berhasil dihapus!', 'success');
                loadDashboardData(); // Reload data
            })
            .catch(error => {
                handleApiError(error);
            });
    }
}

// Store user ID when profile is loaded
axios.get('/api/profile')
    .then(response => {
        localStorage.setItem('user_id', response.data.user.id);
    })
    .catch(error => {
        console.error('Error loading user profile:', error);
    });
</script>
@endsection
