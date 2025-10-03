# 📰 Project Backend NewsApp XII RPL

## ✅ Requirements yang Sudah Diimplementasikan

### 1. **Authentication (Login & Register)**
- ✅ Admin & reporter dapat login dan register
- ✅ Menggunakan role system (admin, reporter)
- ✅ Token-based authentication dengan Laravel Sanctum

### 2. **Manajemen User (khusus Admin)**
- ✅ Admin dapat menambah reporter
- ✅ Admin dapat mengedit reporter
- ✅ Admin dapat menghapus reporter
- ✅ Admin dapat melihat daftar reporter

### 3. **Manajemen Berita (Admin & Reporter)**
- ✅ Tambah berita (title, content, image, category, date, author, status)
- ✅ Edit berita
- ✅ Hapus berita
- ✅ Status berita (draft / published)
- ✅ Reporter hanya bisa edit/hapus berita sendiri
- ✅ Admin bisa edit/hapus semua berita

### 4. **API untuk Front-End**
- ✅ `GET /api/news` → daftar berita
- ✅ `GET /api/news/{id}` → detail berita

## 🚀 Cara Menjalankan Aplikasi

### 1. Setup Database
```bash
cd C:\laragon\www\newsapp-backend
php artisan migrate:fresh
```

### 2. Jalankan Server
```bash
php artisan serve
```
Server berjalan di: **http://localhost:8000**

## 📋 API Endpoints Lengkap

### **Authentication**
```http
POST /api/register
{
    "name": "John Doe",
    "email": "admin@example.com",
    "password": "password123",
    "role": "admin" // atau "reporter"
}

POST /api/login
{
    "email": "admin@example.com",
    "password": "password123"
}
```

### **Public API (Front-End)**
```http
GET /api/news                    # Daftar semua berita
GET /api/news/{id}               # Detail berita
```

### **Admin Only**
```http
GET /api/admin/dashboard         # Dashboard admin
GET /api/reporters               # Daftar reporter
POST /api/reporters              # Tambah reporter
GET /api/reporters/{id}          # Detail reporter
PUT /api/reporters/{id}          # Edit reporter
DELETE /api/reporters/{id}       # Hapus reporter
```

### **Reporter & Admin**
```http
GET /api/reporter/dashboard      # Dashboard reporter
GET /api/profile                 # Profile user

# News Management
POST /api/news                   # Tambah berita
PUT /api/news/{id}               # Edit berita
DELETE /api/news/{id}            # Hapus berita
```

## 📊 Database Schema

### **Users Table**
```sql
- id (primary key)
- name (string)
- email (string, unique)
- password (string)
- role (enum: admin, reporter)
- timestamps
```

### **News Table**
```sql
- id (primary key)
- title (string)
- content (text)
- image (string, nullable)
- category (string)
- date (date)
- user_id (foreign key ke users)
- status (enum: draft, published)
- timestamps
```

## 🧪 Testing API

### 1. Register Admin
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Admin User",
    "email": "admin@example.com",
    "password": "password123",
    "role": "admin"
  }'
```

### 2. Login Admin
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123"
  }'
```

### 3. Tambah Reporter (Admin)
```bash
curl -X POST http://localhost:8000/api/reporters \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "name": "John Reporter",
    "email": "reporter@example.com",
    "password": "password123"
  }'
```

### 4. Tambah Berita
```bash
curl -X POST http://localhost:8000/api/news \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {token}" \
  -d '{
    "title": "Judul Berita",
    "content": "Konten berita lengkap...",
    "image": "image.jpg",
    "category": "Teknologi",
    "date": "2024-01-15",
    "status": "published"
  }'
```

### 5. Lihat Berita (Public)
```bash
curl http://localhost:8000/api/news
curl http://localhost:8000/api/news/1
```

## 🔐 Role Permissions

### **Admin**
- ✅ Login/Register
- ✅ Manage semua reporter (CRUD)
- ✅ Manage semua berita (CRUD)
- ✅ Akses admin dashboard

### **Reporter**
- ✅ Login/Register
- ✅ Manage berita sendiri (CRUD)
- ✅ Akses reporter dashboard
- ❌ Tidak bisa manage reporter lain
- ❌ Tidak bisa akses admin dashboard

## 📁 File Structure

```
app/
├── Http/Controllers/
│   ├── AuthController.php              # Authentication
│   ├── NewsController.php              # News management
│   └── UserManagementController.php    # User management (admin)
├── Models/
│   ├── User.php                        # User model dengan role
│   └── News.php                        # News model
└── Http/Middleware/
    └── CheckRole.php                   # Role-based middleware

database/migrations/
├── create_users_table.php              # Users table
└── create_news_table.php               # News table

routes/
└── api.php                             # API routes
```

## 🎯 Fitur Sesuai Requirements

| Requirement | Status | Implementasi |
|-------------|--------|--------------|
| Admin & reporter login | ✅ | AuthController dengan role |
| Admin manage reporters | ✅ | UserManagementController |
| Reporter add/edit news | ✅ | NewsController dengan permission |
| News API untuk frontend | ✅ | Public routes GET /api/news |
| Role system | ✅ | Middleware CheckRole |
| Draft/Published status | ✅ | Enum status di News model |

## 🚀 Cara Akses

1. **Jalankan server**: `php artisan serve`
2. **Base URL**: `http://localhost:8000/api`
3. **Test dengan Postman/Insomnia**
4. **Atau gunakan curl commands di atas**

Aplikasi sudah siap digunakan sesuai requirements tugas! 🎉
