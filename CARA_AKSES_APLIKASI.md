# 🚀 Cara Mengakses Aplikasi NewsApp Backend

## 📋 **Status Migration: ✅ SEMUA SUDAH BENAR**

Semua migration files sudah sesuai dan tidak perlu diubah:
- ✅ Cache tables (untuk caching)
- ✅ Jobs tables (untuk queue)
- ✅ Users table (dengan role admin/reporter)
- ✅ News table (dengan semua field yang diperlukan)
- ✅ Personal access tokens (untuk API auth)
- ✅ Sessions table (untuk session management)

## 🌐 **Cara Mengakses Aplikasi:**

### **1. Jalankan Server Laravel**
```bash
cd C:\laragon\www\newsapp-backend
php artisan serve
```

**Server akan berjalan di:** `http://127.0.0.1:8000`

### **2. Base URL API**
```
http://127.0.0.1:8000/api
```

## 📱 **Testing API Endpoints:**

### **A. Test Endpoint Public (Tidak Perlu Auth)**
```bash
# Melihat semua berita
GET http://127.0.0.1:8000/api/news

# Melihat detail berita
GET http://127.0.0.1:8000/api/news/1
```

### **B. Test Authentication**
```bash
# Register Admin
POST http://127.0.0.1:8000/api/register
{
    "name": "Admin User",
    "email": "admin@test.com",
    "password": "password123",
    "role": "admin"
}

# Login
POST http://127.0.0.1:8000/api/login
{
    "email": "admin@test.com",
    "password": "password123"
}
```

### **C. Test dengan Token (Setelah Login)**
```bash
# Dashboard Admin
GET http://127.0.0.1:8000/api/admin/dashboard
Authorization: Bearer {token_dari_login}

# Tambah Berita
POST http://127.0.0.1:8000/api/news
Authorization: Bearer {token_dari_login}
{
    "title": "Judul Berita",
    "content": "Konten berita...",
    "image": "image.jpg",
    "category": "Teknologi",
    "date": "2024-01-15",
    "status": "published"
}
```

## 🛠️ **Troubleshooting 404 Error:**

### **1. Pastikan Server Berjalan**
```bash
php artisan serve
```
Pastikan output menunjukkan:
```
INFO  Server running on [http://127.0.0.1:8000].
```

### **2. Test Koneksi Database**
```bash
php artisan tinker
>>> DB::connection()->getPdo();
```
Harus mengembalikan objek PDO tanpa error.

### **3. Test Routes**
```bash
php artisan route:list --path=api
```
Pastikan semua routes terdaftar.

### **4. Test Endpoint Sederhana**
Buka browser dan akses:
- `http://127.0.0.1:8000/api/news` (harus mengembalikan array kosong `[]`)
- `http://127.0.0.1:8000/up` (health check)

## 🎯 **URL yang Benar untuk Testing:**

### **Via Browser:**
- `http://127.0.0.1:8000/api/news` ✅
- `http://127.0.0.1:8000/api/news/1` ✅ (jika ada data)

### **Via Postman/Insomnia:**
- Base URL: `http://127.0.0.1:8000/api`
- Semua endpoints dalam dokumentasi sebelumnya

### **Via cURL:**
```bash
curl http://127.0.0.1:8000/api/news
curl -X POST http://127.0.0.1:8000/api/login -H "Content-Type: application/json" -d '{"email":"admin@test.com","password":"password123"}'
```

## 📊 **Database Access:**

### **Via phpMyAdmin:**
1. Buka: `http://localhost/phpmyadmin`
2. Login: username `root`, password kosong
3. Pilih database: `newsapp`
4. Lihat tabel: `users`, `news`, `sessions`, dll.

## ✅ **Checklist Sebelum Testing:**

- [ ] Server Laravel berjalan (`php artisan serve`)
- [ ] Database MySQL terhubung
- [ ] Migration sudah dijalankan (`php artisan migrate`)
- [ ] Routes terdaftar (`php artisan route:list`)
- [ ] Menggunakan URL yang benar (`http://127.0.0.1:8000/api/...`)

## 🚨 **Jika Masih 404:**

1. **Restart server:**
   ```bash
   # Stop server (Ctrl+C)
   php artisan serve
   ```

2. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   ```

3. **Periksa file .env:**
   Pastikan `APP_URL=http://localhost` atau `APP_URL=http://127.0.0.1:8000`

Aplikasi sudah siap digunakan! 🎉
