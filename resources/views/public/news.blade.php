@extends('layouts.app')

@section('title', 'Berita - SMKN 8 JEMBER')

@section('page-title', 'Berita Terkini')

@section('page-actions')
@auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-tachometer-alt me-2"></i>
            Kembali ke Dashboard
        </a>
    @elseif(auth()->user()->role === 'reporter')
        <a href="{{ route('reporter.dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-tachometer-alt me-2"></i>
            Kembali ke Dashboard
        </a>
    @endif
@endauth
@endsection

@section('content')
<!-- Search and Filter -->
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari berita...">
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" id="categoryFilter">
                    <option value="">Semua Kategori</option>
                    <option value="Prestasi">Prestasi</option>
                    <option value="Kegiatan">Kegiatan</option>
                    <option value="Pembelajaran">Pembelajaran</option>
                    <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                    <option value="Olahraga">Olahraga</option>
                    <option value="Teknologi">Teknologi</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Pengumuman">Pengumuman</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="filterNews()">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- News Grid -->
<div id="newsContainer">
    <div class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Memuat berita...</p>
    </div>
</div>

<!-- News Detail Modal -->
<div class="modal fade" id="newsDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newsModalTitle">Judul Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <img id="newsModalImage" src="" class="img-fluid rounded" alt="News Image">
                    </div>
                    <div class="col-md-8">
                        <p class="text-muted mb-2">
                            <i class="fas fa-user me-1"></i>
                            <span id="newsModalAuthor">Author</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-calendar me-1"></i>
                            <span id="newsModalDate">Date</span>
                        </p>
                        <p class="text-muted mb-3">
                            <i class="fas fa-tag me-1"></i>
                            <span id="newsModalCategory">Category</span>
                        </p>
                    </div>
                </div>
                <hr>
                <div id="newsModalContent">
                    <!-- News content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
.news-card {
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: pointer;
}

.news-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.news-image {
    height: 200px;
    object-fit: cover;
}

.category-badge {
    font-size: 0.8rem;
}


/* Fix untuk konten berita di modal - Warna teks yang mudah dibaca */
#newsModalContent {
    color: #333 !important;
    line-height: 1.6;
    font-size: 1rem;
}

#newsModalContent p {
    color: #333 !important;
    margin-bottom: 1rem;
}

#newsModalContent h1,
#newsModalContent h2,
#newsModalContent h3,
#newsModalContent h4,
#newsModalContent h5,
#newsModalContent h6 {
    color: #333 !important;
    margin-bottom: 0.5rem;
    margin-top: 1rem;
}

#newsModalContent strong,
#newsModalContent b {
    color: #333 !important;
    font-weight: bold;
}

#newsModalContent em,
#newsModalContent i {
    color: #333 !important;
    font-style: italic;
}

/* Pastikan modal body memiliki warna teks yang tepat */
.modal-body {
    color: #333 !important;
}

/* Pastikan modal title juga mudah dibaca */
.modal-title {
    color: #333 !important;
}
</style>

<script>
let allNews = [];
let filteredNews = [];

document.addEventListener('DOMContentLoaded', function() {
    loadNews();
    
    // Setup search
    document.getElementById('searchInput').addEventListener('input', function() {
        filterNews();
    });
    
    // Setup category filter
    document.getElementById('categoryFilter').addEventListener('change', function() {
        filterNews();
    });
});

function loadNews() {
    axios.get('/api/news')
        .then(response => {
            // Only show published news
            allNews = response.data.filter(news => news.status === 'published');
            filteredNews = [...allNews];
            displayNews();
        })
        .catch(error => {
            console.error('Error loading news:', error);
            document.getElementById('newsContainer').innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Gagal memuat berita. Silakan coba lagi.
                </div>
            `;
        });
}

function displayNews() {
    const container = document.getElementById('newsContainer');
    
    if (filteredNews.length === 0) {
        container.innerHTML = `
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                Tidak ada berita yang ditemukan.
            </div>
        `;
        return;
    }
    
    container.innerHTML = filteredNews.map(news => `
        <div class="card news-card mb-4" onclick="showNewsDetail(${news.id})">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="${news.image || '/images/default-news.jpg'}" 
                         class="img-fluid rounded-start news-image" 
                         alt="${news.title}"
                         onerror="this.src='/images/default-news.jpg'">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">${news.title}</h5>
                        <p class="card-text text-muted">
                            ${news.content.substring(0, 150)}${news.content.length > 150 ? '...' : ''}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge bg-primary category-badge">${news.category}</span>
                                <small class="text-muted ms-2">
                                    <i class="fas fa-user me-1"></i>${news.author ? news.author.name : 'Unknown'}
                                </small>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                ${new Date(news.created_at).toLocaleDateString('id-ID')}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}


function filterNews() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoryFilter = document.getElementById('categoryFilter').value;
    
    filteredNews = allNews.filter(news => {
        const matchesSearch = news.title.toLowerCase().includes(searchTerm) || 
                            news.content.toLowerCase().includes(searchTerm);
        const matchesCategory = !categoryFilter || news.category === categoryFilter;
        
        return matchesSearch && matchesCategory;
    });
    
    displayNews();
}


function showNewsDetail(newsId) {
    const news = allNews.find(n => n.id === newsId);
    if (!news) return;
    
    document.getElementById('newsModalTitle').textContent = news.title;
    document.getElementById('newsModalAuthor').textContent = news.author ? news.author.name : 'Unknown';
    document.getElementById('newsModalDate').textContent = new Date(news.created_at).toLocaleDateString('id-ID');
    document.getElementById('newsModalCategory').textContent = news.category;
    document.getElementById('newsModalContent').innerHTML = news.content;
    
    const imageElement = document.getElementById('newsModalImage');
    imageElement.src = news.image || '/images/default-news.jpg';
    imageElement.alt = news.title;
    
    const modal = new bootstrap.Modal(document.getElementById('newsDetailModal'));
    modal.show();
}
</script>
@endsection
