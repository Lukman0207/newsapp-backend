@extends('layouts.app')

@section('title', 'Berita Saya - Reporter')

@section('page-title', 'Berita Saya')

@section('page-actions')
<a href="{{ route('reporter.news.create') }}" class="btn btn-primary">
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="newsTableBody">
                    <tr>
                        <td colspan="5" class="text-center">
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
    loadMyNews();
});

function loadMyNews() {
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
        const allNews = response.data;
        
        // Get current user ID first
        getCurrentUserId().then(currentUserId => {
            // Filter only news created by current user
            const myNews = allNews.filter(news => news.user_id === currentUserId);
            
            const tbody = document.getElementById('newsTableBody');
            
            if (myNews.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada berita</td></tr>';
                return;
            }
            
            tbody.innerHTML = myNews.map(item => `
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="${item.image || '/images/default-news.jpg'}" 
                                 class="rounded me-3" 
                                 style="width: 50px; height: 50px; object-fit: cover;"
                                 onerror="this.src='/images/default-news.jpg'">
                            <div>
                                <h6 class="mb-0">${item.title}</h6>
                                <small class="text-muted">${item.content.substring(0, 50)}...</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-info">${item.category}</span></td>
                    <td>
                        <span class="badge ${item.status === 'published' ? 'bg-success' : 'bg-warning'}">
                            ${item.status === 'published' ? 'Diterbitkan' : 'Draft'}
                        </span>
                    </td>
                    <td>${new Date(item.date).toLocaleDateString('id-ID')}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="/reporter/news/${item.id}/edit" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteNews(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        });
    })
    .catch(error => {
        console.error('Error loading news:', error);
        document.getElementById('newsTableBody').innerHTML = 
            '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data</td></tr>';
    });
}

function getCurrentUserId() {
    const token = localStorage.getItem('auth_token');
    return axios.get('/api/profile', {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    })
    .then(response => {
        return response.data.id;
    })
    .catch(() => {
        return null;
    });
}

async function deleteNews(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
        return;
    }
    
    const token = localStorage.getItem('auth_token');
    
    try {
        await axios.delete(`/api/news/${id}`, {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        });
        alert('Berita berhasil dihapus');
        loadMyNews();
    } catch (error) {
        console.error('Error deleting news:', error);
        alert('Gagal menghapus berita');
    }
}
</script>
@endsection
