@extends('layouts.app')

@section('title', 'Manajemen Reporter - SMKN 8 JEMBER')

@section('page-title', 'Manajemen Reporter')

@section('page-actions')
<a href="/admin/users/create" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Tambah Reporter
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Daftar Reporter
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Tanggal Daftar</th>
                                <th>Jumlah Berita</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="reportersTable">
                            <tr>
                                <td colspan="6" class="text-center">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadReporters();
});

function loadReporters() {
    axios.get('/api/reporters')
        .then(response => {
            const reporters = response.data;
            const tableBody = document.getElementById('reportersTable');
            
            if (reporters.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada reporter</td></tr>';
                return;
            }
            
            tableBody.innerHTML = reporters.map((reporter, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${reporter.name}</td>
                    <td>${reporter.email}</td>
                    <td>${new Date(reporter.created_at).toLocaleDateString('id-ID')}</td>
                    <td>
                        <span class="badge bg-info" id="newsCount-${reporter.id}">Loading...</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editReporter(${reporter.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteReporter(${reporter.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
            
            // Load news count for each reporter
            reporters.forEach(reporter => {
                loadNewsCount(reporter.id);
            });
        })
        .catch(error => {
            console.error('Error loading reporters:', error);
            document.getElementById('reportersTable').innerHTML = 
                '<tr><td colspan="6" class="text-center text-danger">Error loading data</td></tr>';
        });
}

function loadNewsCount(reporterId) {
    axios.get('/api/news')
        .then(response => {
            const news = response.data;
            const count = news.filter(item => item.user_id === reporterId).length;
            document.getElementById(`newsCount-${reporterId}`).textContent = count;
        })
        .catch(error => {
            console.error('Error loading news count:', error);
        });
}

function editReporter(id) {
    // Simple edit functionality - you can enhance this
    const newName = prompt('Masukkan nama baru:');
    if (newName && newName.trim()) {
        axios.put(`/api/reporters/${id}`, {
            name: newName.trim()
        })
        .then(response => {
            showAlert('Reporter berhasil diperbarui!', 'success');
            loadReporters();
        })
        .catch(error => {
            handleApiError(error);
        });
    }
}

function deleteReporter(id) {
    if (confirm('Apakah Anda yakin ingin menghapus reporter ini? Semua berita yang dibuatnya juga akan dihapus.')) {
        axios.delete(`/api/reporters/${id}`)
            .then(response => {
                showAlert('Reporter berhasil dihapus!', 'success');
                loadReporters();
            })
            .catch(error => {
                handleApiError(error);
            });
    }
}
</script>
@endsection
