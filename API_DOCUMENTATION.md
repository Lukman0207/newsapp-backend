# NewsApp Backend API Documentation

## Role Reporter Implementation

Aplikasi ini sudah mendukung role **reporter** dengan fitur-fitur berikut:

### Authentication

#### Register User dengan Role Reporter
```http
POST /api/register
Content-Type: application/json

{
    "name": "John Reporter",
    "email": "reporter@example.com",
    "password": "password123",
    "role": "reporter"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "reporter@example.com",
    "password": "password123"
}
```

Response:
```json
{
    "token": "1|abc123...",
    "role": "reporter"
}
```

### Routes yang Dapat Diakses Reporter

#### 1. Dashboard Reporter
```http
GET /api/reporter/dashboard
Authorization: Bearer {token}
```

#### 2. Profile User
```http
GET /api/profile
Authorization: Bearer {token}
```

#### 3. News Management (CRUD)

**Melihat semua berita:**
```http
GET /api/news
```

**Melihat berita tertentu:**
```http
GET /api/news/{id}
```

**Membuat berita baru:**
```http
POST /api/news
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Judul Berita",
    "content": "Konten berita...",
    "category": "Politik"
}
```

**Mengupdate berita (hanya berita sendiri):**
```http
PUT /api/news/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "title": "Judul Berita yang Diupdate",
    "content": "Konten berita yang diupdate...",
    "category": "Ekonomi"
}
```

**Menghapus berita (hanya berita sendiri):**
```http
DELETE /api/news/{id}
Authorization: Bearer {token}
```

### Fitur Role Reporter

1. **Reporter hanya dapat mengedit/menghapus berita yang mereka buat sendiri**
2. **Admin dapat mengedit/menghapus semua berita**
3. **Semua orang dapat melihat berita (tidak perlu authentication)**
4. **Reporter dapat membuat berita baru**

### Available Roles

- `admin` - Akses penuh ke semua fitur
- `reporter` - Dapat membuat dan mengelola berita sendiri

### Model User Helper Methods

```php
// Cek apakah user adalah admin
$user->isAdmin(); // returns boolean

// Cek apakah user adalah reporter
$user->isReporter(); // returns boolean

// Dapatkan semua role yang tersedia
User::getAvailableRoles(); // returns ['admin', 'reporter']
```

### Middleware

Aplikasi menggunakan middleware `role` untuk melindungi routes:

```php
// Hanya reporter yang bisa akses
Route::middleware('role:reporter')->group(function () {
    // routes here
});

// Hanya admin yang bisa akses
Route::middleware('role:admin')->group(function () {
    // routes here
});
```


