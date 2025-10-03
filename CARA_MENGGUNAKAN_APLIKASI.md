# 🚀 Panduan Menggunakan NewsApp Backend

## 📋 Prerequisites
- PHP 8.1+ 
- Composer
- Laravel sudah terinstall
- Database SQLite (sudah ada di project)

## 🏃‍♂️ Langkah-langkah Menjalankan Aplikasi

### 1. Jalankan Server Laravel
```bash
cd C:\laragon\www\newsapp-backend
php artisan serve
```

Server akan berjalan di: **http://localhost:8000**

### 2. Pastikan Database Sudah Migrate
```bash
php artisan migrate
```

## 🌐 Cara Mengakses API

### Base URL
```
http://localhost:8000/api
```

## 📱 Testing dengan Postman/Insomnia

### 1. Register User Reporter
```http
POST http://localhost:8000/api/register
Content-Type: application/json

{
    "name": "John Reporter",
    "email": "reporter@example.com",
    "password": "password123",
    "role": "reporter"
}
```

### 2. Login
```http
POST http://localhost:8000/api/login
Content-Type: application/json

{
    "email": "reporter@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "token": "1|abc123...",
    "role": "reporter"
}
```

### 3. Akses Dashboard Reporter
```http
GET http://localhost:8000/api/reporter/dashboard
Authorization: Bearer {token_yang_didapat}
```

### 4. Lihat Profile
```http
GET http://localhost:8000/api/profile
Authorization: Bearer {token_yang_didapat}
```

### 5. Membuat Berita
```http
POST http://localhost:8000/api/news
Authorization: Bearer {token_yang_didapat}
Content-Type: application/json

{
    "title": "Judul Berita",
    "content": "Konten berita lengkap...",
    "category": "Teknologi"
}
```

### 6. Melihat Semua Berita
```http
GET http://localhost:8000/api/news
```

## 🧪 Testing dengan Browser

### 1. Test Endpoint Public
Buka browser dan akses:
- `http://localhost:8000/api/news` - Melihat semua berita

### 2. Test Server Status
- `http://localhost:8000/up` - Health check

## 🐛 Testing dengan Script PHP

Jalankan script test yang sudah saya buat:

```bash
php test_reporter_role.php
```

## 📊 Daftar Endpoints Lengkap

| Method | Endpoint | Deskripsi | Auth Required | Role |
|--------|----------|-----------|---------------|------|
| POST | `/api/register` | Register user | ❌ | - |
| POST | `/api/login` | Login user | ❌ | - |
| GET | `/api/profile` | Lihat profile | ✅ | All |
| GET | `/api/reporter/dashboard` | Dashboard reporter | ✅ | reporter |
| GET | `/api/admin/dashboard` | Dashboard admin | ✅ | admin |
| GET | `/api/news` | Lihat semua berita | ❌ | - |
| GET | `/api/news/{id}` | Lihat berita tertentu | ❌ | - |
| POST | `/api/news` | Buat berita baru | ✅ | reporter/admin |
| PUT | `/api/news/{id}` | Update berita | ✅ | reporter/admin* |
| DELETE | `/api/news/{id}` | Hapus berita | ✅ | reporter/admin* |

*Reporter hanya bisa edit/hapus berita sendiri

## 🔧 Troubleshooting

### Server Tidak Bisa Start
```bash
# Cek port 8000 apakah sudah digunakan
netstat -an | findstr :8000

# Gunakan port lain
php artisan serve --port=8080
```

### Database Error
```bash
# Reset database
php artisan migrate:fresh
```

### Permission Error
```bash
# Set permission storage
php artisan storage:link
```

## 📱 Contoh Response API

### Login Success
```json
{
    "token": "1|eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "role": "reporter"
}
```

### Create News Success
```json
{
    "id": 1,
    "title": "Judul Berita",
    "content": "Konten berita...",
    "category": "Teknologi",
    "author_id": 1,
    "created_at": "2024-01-15T10:30:00.000000Z",
    "updated_at": "2024-01-15T10:30:00.000000Z"
}
```

### Error Response
```json
{
    "message": "Unauthorized. Required role: admin"
}
```

## 🎯 Testing Flow Lengkap

1. **Start server** → `php artisan serve`
2. **Register reporter** → POST `/api/register`
3. **Login** → POST `/api/login` 
4. **Copy token** dari response login
5. **Test dashboard** → GET `/api/reporter/dashboard` dengan token
6. **Create news** → POST `/api/news` dengan token
7. **View news** → GET `/api/news`
8. **Test unauthorized** → GET `/api/admin/dashboard` (harus error)

## 📞 Support

Jika ada masalah, cek:
- Server Laravel sudah running
- Database sudah migrate
- Token authentication sudah benar
- Role user sudah sesuai


