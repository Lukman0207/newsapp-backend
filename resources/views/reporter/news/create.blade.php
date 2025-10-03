@extends('layouts.app')

@section('title', 'Tambah Berita - Reporter')

@section('page-title', 'Tambah Berita')

@section('page-actions')
<a href="{{ route('reporter.news') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-left me-2"></i>
    Kembali
    </a>
@endsection

@section('content')
<!-- News Form -->
<div class="card">
    <div class="card-body">
        <form id="newsForm">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Berita *</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Konten Berita *</label>
                        <textarea class="form-control" id="content" name="content" rows="10" required></textarea>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori *</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Pilih Kategori</option>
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

                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Tanggal *</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="draft">Draft</option>
                            <option value="published">Diterbitkan</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Simpan Berita
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                            <i class="fas fa-undo me-2"></i>
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default date to today
    document.getElementById('date').value = new Date().toISOString().split('T')[0];
    
    // Form submission
    document.getElementById('newsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveNews();
    });
});

function saveNews() {
    const form = document.getElementById('newsForm');
    const formData = new FormData(form);
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
    submitBtn.disabled = true;
    
    const token = localStorage.getItem('auth_token');
    
    axios.post('/api/news', formData, {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'multipart/form-data'
        }
    })
    .then(response => {
        alert('Berita berhasil disimpan!');
        window.location.href = '/reporter/news';
    })
    .catch(error => {
        console.error('Error saving news:', error);
        
        let errorMessage = 'Gagal menyimpan berita';
        if (error.response && error.response.data) {
            if (error.response.data.message) {
                errorMessage = error.response.data.message;
            } else if (error.response.data.errors) {
                const errors = error.response.data.errors;
                errorMessage = Object.values(errors).flat().join(', ');
            }
        }
        
        alert(errorMessage);
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

function resetForm() {
    document.getElementById('newsForm').reset();
    document.getElementById('date').value = new Date().toISOString().split('T')[0];
}
</script>
@endsection
