@extends('layouts.app')

@section('title', 'Tambah Reporter - SMKN 8 JEMBER')

@section('page-title', 'Tambah Reporter Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-plus me-2"></i>Form Tambah Reporter
                </h5>
            </div>
            <div class="card-body">
                <form id="reporterForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        <div class="form-text">Password minimal 6 karakter</div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/admin/users" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <span class="spinner-border spinner-border-sm me-2 loading" role="status"></span>
                            <i class="fas fa-save me-2"></i>Simpan Reporter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form submission
    document.getElementById('reporterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        submitReporter();
    });
});

function submitReporter() {
    const form = document.getElementById('reporterForm');
    const submitBtn = document.getElementById('submitBtn');
    const formData = new FormData(form);
    
    showLoading(submitBtn);
    
    axios.post('/api/reporters', {
        name: formData.get('name'),
        email: formData.get('email'),
        password: formData.get('password')
    })
    .then(response => {
        showAlert('Reporter berhasil ditambahkan!', 'success');
        window.location.href = '/admin/users';
    })
    .catch(error => {
        handleApiError(error);
    })
    .finally(() => {
        hideLoading(submitBtn);
    });
}
</script>
@endsection
