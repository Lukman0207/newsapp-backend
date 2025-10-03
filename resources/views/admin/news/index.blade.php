@extends('layouts.app')

@section('title', 'Kelola Berita - Admin')

@section('page-title', 'Kelola Berita')

@section('page-actions')
<a href="{{ route('admin.news.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>
    Tambah Berita
    </a>
@endsection

@section('content')
<!-- News Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Reporter</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="newsTableBody">
                    <tr>
                        <td colspan="6" class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadNews();
});

// Normalisasi URL gambar agar selalu valid
function resolveImageUrl(value) {
    if (!value || typeof value !== 'string') {
        return '/images/default-news.jpg';
    }
    // Jika sudah absolute URL
    if (value.startsWith('http://') || value.startsWith('https://')) {
        return value;
    }
    // Ambil hanya nama file terakhir
    const fileName = value.split('?')[0].split('#')[0].split('/').pop();
    if (!fileName) {
        return '/images/default-news.jpg';
    }
    return `/images/${fileName}`;
}

function loadNews() {
    const token = localStorage.getItem('auth_token');
    
    axios.get('/api/news', {
        headers: {
            'Authorization': 'Bearer ' + token
        },
        params: {
            _t: Date.now(), // Add timestamp to prevent caching
            _r: Math.random() // Add random number to prevent caching
        }
    })
    .then(response => {
        const news = response.data;
        const tbody = document.getElementById('newsTableBody');
        
        if (news.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Belum ada berita</td></tr>';
            return;
        }
        
        tbody.innerHTML = news.map(item => `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="news-thumbnail me-3">
                            <img src="${resolveImageUrl(item.image)}" 
                                 class="rounded news-image" 
                                 style="width: 120px; height: 120px; object-fit: cover; border: 2px solid #e2e8f0; background-color: #f8f9fa;"
                                 onerror="handleImageError(this)"
                                 alt="${item.title}"
                                 loading="lazy">
                        </div>
                        <div class="news-content">
                            <h6 class="mb-1 fw-bold text-dark">${item.title}</h6>
                            <small class="text-muted d-block">${item.content.substring(0, 60)}${item.content.length > 60 ? '...' : ''}</small>
                        </div>
                    </div>
                </td>
                <td><span class="badge bg-info">${item.category}</span></td>
                <td>
                    <span class="badge ${item.status === 'published' ? 'bg-success' : 'bg-warning'}">
                        ${item.status === 'published' ? 'Diterbitkan' : 'Draft'}
                    </span>
                </td>
                <td>${new Date(item.created_at || item.date).toLocaleDateString('id-ID')}</td>
                <td>${item.user ? item.user.name : 'Unknown'}</td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="/admin/news/${item.id}/edit" class="btn btn-sm btn-outline-primary" title="Edit Berita">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteNews(${item.id})" title="Hapus Berita">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    })
    .catch(error => {
        console.error('Error loading news:', error);
        document.getElementById('newsTableBody').innerHTML = 
            '<tr><td colspan="6" class="text-center text-danger">Gagal memuat data</td></tr>';
    });
}

function deleteNews(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
        return;
    }
    
    const token = localStorage.getItem('auth_token');
    
    axios.delete(`/api/news/${id}`, {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    })
    .then(response => {
        alert('Berita berhasil dihapus');
        loadNews();
    })
    .catch(error => {
        console.error('Error deleting news:', error);
        alert('Gagal menghapus berita');
    });
}

// Fungsi untuk menangani error gambar
function handleImageError(img) {
    // Cegah loop infinite dengan mengecek apakah sudah menggunakan default image
    if (!img.src.includes('default-news.jpg')) {
        img.src = '/images/default-news.jpg';
        img.style.border = '2px dashed #ef4444';
        img.style.backgroundColor = '#fef2f2';
    } else {
        // Jika default image juga gagal, tampilkan placeholder
        img.style.display = 'none';
        img.parentElement.innerHTML = `
            <div class="image-placeholder" style="width: 100px; height: 100px; background-color: #f3f4f6; border: 2px dashed #d1d5db; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6b7280; font-size: 12px;">
                <i class="fas fa-image"></i>
            </div>
        `;
    }
}
</script>

<style>
/* Styling khusus untuk gambar di tabel admin */
.news-thumbnail {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.news-thumbnail:hover {
    transform: scale(1.08);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.news-thumbnail img {
    transition: all 0.3s ease;
    background-color: #f8f9fa;
    border-radius: 12px;
}

.news-thumbnail img:hover {
    transform: scale(1.05);
}

.news-image {
    width: 120px !important;
    height: 120px !important;
    object-fit: cover !important;
    border-radius: 12px !important;
}

.image-placeholder {
    width: 120px !important;
    height: 120px !important;
    background-color: #f3f4f6 !important;
    border: 2px dashed #d1d5db !important;
    border-radius: 12px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #6b7280 !important;
    font-size: 24px !important;
    transition: all 0.3s ease;
}

.image-placeholder:hover {
    background-color: #e5e7eb !important;
    border-color: #9ca3af !important;
}

.news-content h6 {
    color: #1a202c !important;
    font-weight: 600 !important;
    line-height: 1.3;
}

.news-content small {
    color: #6b7280 !important;
    line-height: 1.4;
}

/* Hover effect untuk row */
.table tbody tr:hover {
    background-color: rgba(59, 130, 246, 0.05) !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Styling untuk badge */
.badge {
    font-weight: 500;
    padding: 0.5rem 0.75rem;
    border-radius: 6px;
}

/* Styling untuk tombol aksi */
.btn-group .btn {
    border-radius: 6px;
    margin: 0 2px;
    transition: all 0.2s ease;
}

.btn-group .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Loading state */
.table tbody tr.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Error state untuk gambar */
.news-thumbnail img[src*="default-news.jpg"] {
    border: 2px dashed #ef4444 !important;
    background-color: #fef2f2;
}

/* Responsive design */
@media (max-width: 768px) {
    .news-thumbnail img,
    .news-image {
        width: 80px !important;
        height: 80px !important;
    }
    
    .image-placeholder {
        width: 80px !important;
        height: 80px !important;
        font-size: 20px !important;
    }
    
    .news-content h6 {
        font-size: 0.9rem;
    }
    
    .news-content small {
        font-size: 0.75rem;
    }
}

@media (max-width: 576px) {
    .news-thumbnail img,
    .news-image {
        width: 60px !important;
        height: 60px !important;
    }
    
    .image-placeholder {
        width: 60px !important;
        height: 60px !important;
        font-size: 16px !important;
    }
}
</style>
@endsection

