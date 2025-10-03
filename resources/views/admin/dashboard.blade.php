@extends('layouts.app')

@section('title', 'Dashboard Admin - SMKN 8 JEMBER')

@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card primary fade-in">
            <div class="stats-icon">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="h4 mb-1" id="totalReporters">0</h3>
            <p class="text-muted mb-0">Total Reporter</p>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card success fade-in">
            <div class="stats-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="h4 mb-1" id="totalNews">0</h3>
            <p class="text-muted mb-0">Total Berita</p>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card info fade-in">
            <div class="stats-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="h4 mb-1" id="publishedNews">0</h3>
            <p class="text-muted mb-0">Berita Published</p>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card warning fade-in">
            <div class="stats-icon">
                <i class="fas fa-edit"></i>
            </div>
            <h3 class="h4 mb-1" id="draftNews">0</h3>
            <p class="text-muted mb-0">Berita Draft</p>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent News -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Berita Terbaru</h6>
                <a href="/admin/news" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Kelola Berita
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="recentNewsTable">
                            <tr>
                                <td colspan="5" class="text-center">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reporters -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Reporter Terbaru</h6>
                <a href="/admin/users" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Kelola Reporter
                </a>
            </div>
            <div class="card-body">
                <div id="recentReporters">
                    <div class="text-center">Loading...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions removed as requested -->


<script>
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
});

function loadDashboardData() {
    // Load statistics
    loadStatistics();
    
    // Load recent news
    loadRecentNews();
    
    // Load recent reporters
    loadRecentReporters();
}

function loadStatistics() {
    // Load total reporters
    axios.get('/api/reporters')
        .then(response => {
            document.getElementById('totalReporters').textContent = response.data.length;
        })
        .catch(error => {
            console.error('Error loading reporters:', error);
        });
    
    // Load news statistics
    axios.get('/api/news')
        .then(response => {
            const news = response.data;
            const published = news.filter(item => item.status === 'published').length;
            const draft = news.filter(item => item.status === 'draft').length;
            
            document.getElementById('totalNews').textContent = news.length;
            document.getElementById('publishedNews').textContent = published;
            document.getElementById('draftNews').textContent = draft;
        })
        .catch(error => {
            console.error('Error loading news:', error);
        });
}

function loadRecentNews() {
    axios.get('/api/news')
        .then(response => {
            const news = response.data.slice(0, 5); // Get latest 5 news
            const tableBody = document.getElementById('recentNewsTable');
            
            if (news.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada berita</td></tr>';
                return;
            }
            
            tableBody.innerHTML = news.map(item => `
                <tr>
                    <td>${item.title}</td>
                    <td>${item.author ? item.author.name : 'Unknown'}</td>
                    <td>
                        <span class="badge ${item.status === 'published' ? 'bg-success' : 'bg-warning'}">
                            ${item.status === 'published' ? 'Published' : 'Draft'}
                        </span>
                    </td>
                    <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                    <td>
                        <a href="/admin/news/${item.id}/edit" class="btn btn-sm btn-primary">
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
            console.error('Error loading recent news:', error);
            document.getElementById('recentNewsTable').innerHTML = 
                '<tr><td colspan="5" class="text-center text-danger">Error loading data</td></tr>';
        });
}

function loadRecentReporters() {
    axios.get('/api/reporters')
        .then(response => {
            const reporters = response.data.slice(0, 5); // Get latest 5 reporters
            const container = document.getElementById('recentReporters');
            
            if (reporters.length === 0) {
                container.innerHTML = '<div class="text-center">Belum ada reporter</div>';
                return;
            }
            
            container.innerHTML = reporters.map(reporter => `
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 40px; height: 40px;">
                        ${reporter.name.charAt(0).toUpperCase()}
                    </div>
                    <div>
                        <div class="fw-bold">${reporter.name}</div>
                        <small class="text-muted">${reporter.email}</small>
                    </div>
                </div>
            `).join('');
        })
        .catch(error => {
            console.error('Error loading recent reporters:', error);
            document.getElementById('recentReporters').innerHTML = 
                '<div class="text-center text-danger">Error loading data</div>';
        });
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
</script>
@endsection
