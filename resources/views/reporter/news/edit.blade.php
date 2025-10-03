@extends('layouts.app')

@section('title', 'Edit Berita - Reporter')

@section('page-title', 'Edit Berita')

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
                        
                        <!-- Current Image Preview -->
                        <div id="currentImagePreview" class="mt-3" style="display: none;">
                            <label class="form-label">Gambar Saat Ini:</label>
                            <div class="current-image-container">
                                <img id="currentImage" src="" alt="Current Image" class="img-fluid rounded" style="max-height: 200px; display: none;">
                                <div id="noImageMessage" class="text-muted text-center py-3" style="display: none;">
                                    <i class="fas fa-image fa-2x mb-2"></i>
                                    <p>Gambar tidak tersedia</p>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Kosongkan field di atas jika tidak ingin mengubah gambar</small>
                                </div>
                            </div>
                        </div>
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
                            Update Berita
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
    loadNews();
    
    // Form submission
    document.getElementById('newsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        updateNews();
    });
    
    // Image preview
    document.getElementById('image').addEventListener('change', function() {
        previewImage(this);
    });
});

function loadNews() {
    const newsId = {{ $id }};
    const token = localStorage.getItem('auth_token');
    
    console.log('Loading news with ID:', newsId);
    
    axios.get(`/api/news/${newsId}`, {
        headers: {
            'Authorization': 'Bearer ' + token
        }
    })
    .then(response => {
        const news = response.data;
        console.log('News data:', news);
        
        // Check if this news belongs to current user
        getCurrentUserId().then(currentUserId => {
            if (news.user_id !== currentUserId) {
                alert('Anda tidak memiliki akses untuk mengedit berita ini');
                window.location.href = '/reporter/news';
                return;
            }
            
            // Fill form with existing data
            document.getElementById('title').value = news.title;
            document.getElementById('content').value = news.content;
            document.getElementById('category').value = news.category;
            
            // Fix date format for HTML date input
            if (news.date) {
                const date = new Date(news.date);
                const formattedDate = date.toISOString().split('T')[0];
                document.getElementById('date').value = formattedDate;
            }
            
            document.getElementById('status').value = news.status;
            
            // Show current image
            const currentImagePreview = document.getElementById('currentImagePreview');
            const currentImage = document.getElementById('currentImage');
            const noImageMessage = document.getElementById('noImageMessage');
            
            if (news.image && news.image.trim() !== '') {
                console.log('Image path:', news.image);
                
                // Ensure the image path is complete
                let imagePath = news.image;
                if (!imagePath.startsWith('http') && !imagePath.startsWith('/')) {
                    imagePath = '/' + imagePath;
                }
                
                // Show the preview container
                currentImagePreview.style.display = 'block';
                
                // Add error handling for image load
                currentImage.onerror = function() {
                    console.log('Image failed to load:', imagePath);
                    this.style.display = 'none';
                    noImageMessage.style.display = 'block';
                };
                
                // Add success handler
                currentImage.onload = function() {
                    console.log('Image loaded successfully:', imagePath);
                    this.style.display = 'block';
                    noImageMessage.style.display = 'none';
                };
                
                // Set the image source
                currentImage.src = imagePath;
            } else {
                console.log('No image found for this news');
                currentImagePreview.style.display = 'block';
                currentImage.style.display = 'none';
                noImageMessage.style.display = 'block';
            }
        });
    })
    .catch(error => {
        console.error('Error loading news:', error);
        alert('Gagal memuat data berita');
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

function previewImage(input) {
    const file = input.files[0];
    
    // Create preview container if it doesn't exist
    let preview = document.getElementById('newImagePreview');
    if (!preview) {
        preview = document.createElement('div');
        preview.id = 'newImagePreview';
        preview.className = 'mt-3';
        preview.style.display = 'none';
        
        const previewLabel = document.createElement('label');
        previewLabel.className = 'form-label';
        previewLabel.textContent = 'Preview Gambar Baru:';
        
        const previewImg = document.createElement('img');
        previewImg.id = 'previewImage';
        previewImg.className = 'img-fluid rounded';
        previewImg.style.maxHeight = '200px';
        previewImg.alt = 'Preview';
        
        preview.appendChild(previewLabel);
        preview.appendChild(previewImg);
        
        // Insert after the image input field
        const imageField = document.getElementById('image');
        imageField.parentNode.insertBefore(preview, document.getElementById('currentImagePreview'));
    }
    
    const previewImg = document.getElementById('previewImage');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}

function resetForm() {
    // Reload the current news data to reset form
    loadNews();
    
    // Clear image preview if exists
    const newImagePreview = document.getElementById('newImagePreview');
    if (newImagePreview) {
        newImagePreview.style.display = 'none';
    }
    
    // Reset file input
    document.getElementById('image').value = '';
}

function updateNews() {
    const newsId = {{ $id }};
    const form = document.getElementById('newsForm');
    
    // Prepare data
    const updateData = {
        title: document.getElementById('title').value,
        content: document.getElementById('content').value,
        category: document.getElementById('category').value,
        date: document.getElementById('date').value,
        status: document.getElementById('status').value
    };
    
    // Handle image upload
    const imageFile = document.getElementById('image').files[0];
    const formData = new FormData();
    
    // Add all fields to FormData
    Object.keys(updateData).forEach(key => {
        formData.append(key, updateData[key]);
    });
    
    // Add image if selected
    if (imageFile) {
        formData.append('image', imageFile);
    }
    
    // Debug: Log form data (can be removed in production)
    console.log('Update data being sent:', updateData);
    console.log('Status value:', updateData.status);
    
    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
    submitBtn.disabled = true;
    
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
        alert('Token autentikasi tidak ditemukan. Silakan login ulang.');
        window.location.href = '/login';
        return;
    }
    
    axios.put(`/api/news/${newsId}`, formData, {
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'multipart/form-data'
        }
    })
    .then(response => {
        console.log('Update response:', response.data);
        console.log('Updated status:', response.data.status);
        
        // Verifikasi perubahan dengan mengambil data terbaru
        return axios.get(`/api/news/${newsId}`, {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        }).then(verifyResponse => {
            // Bandingkan data yang dikirim dengan data yang tersimpan
            const savedData = verifyResponse.data;
            console.log('Saved data after update:', savedData);
            
            // Periksa apakah data utama telah berubah
            const isUpdated = 
                savedData.title === updateData.title &&
                savedData.content === updateData.content &&
                savedData.category === updateData.category &&
                savedData.status === updateData.status;
                
            if (!isUpdated) {
                console.warn('Data tidak tersimpan dengan benar!');
                return Promise.reject({
                    message: 'Perubahan tidak tersimpan dengan benar. Silakan coba lagi.'
                });
            }
            
            // Show success message with updated status
            const statusText = savedData.status === 'published' ? 'Diterbitkan' : 'Draft';
            alert(`Berita berhasil diupdate! Status: ${statusText}`);
            
            // Redirect to news list
            window.location.href = '/reporter/news';
        });
    })
    .catch(error => {
        console.error('Error updating news:', error);
        
        // Handle 401 Unauthorized
        if (error.response && error.response.status === 401) {
            alert('Sesi Anda telah berakhir. Silakan login ulang.');
            localStorage.removeItem('auth_token');
            window.location.href = '/login';
            return;
        }
        
        // Jika error berasal dari verifikasi kita sendiri
        if (error.message) {
            alert(error.message);
            return;
        }
        
        // Coba dapatkan detail error dari respons API
        let errorMessage = 'Gagal mengupdate berita. Silakan periksa koneksi internet Anda dan coba lagi.';
        let errorDetails = '';
        
        if (error.response) {
            console.log('Error response:', error.response);
            
            // Log status code untuk debugging
            errorDetails += `Status: ${error.response.status}. `;
            
            if (error.response.data) {
                console.log('Error data:', error.response.data);
                
                if (error.response.data.message) {
                    errorMessage = error.response.data.message;
                } else if (error.response.data.errors) {
                    const errors = error.response.data.errors;
                    errorMessage = Object.values(errors).flat().join(', ');
                }
            }
        }
        
        // Tampilkan pesan error yang lebih informatif
        alert(errorMessage + '\n\nDetail: ' + errorDetails + '\n\nSilakan coba lagi atau hubungi administrator.');
        
        // Aktifkan kembali tombol submit
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}
</script>
@endsection
