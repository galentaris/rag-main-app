# Proyek RAG Knowledge Management (Main Application)

Repositori ini berisi aplikasi utama untuk proyek RAG Chatbot. Ini mencakup:
- **Backend API**: Dibangun dengan Laravel, bertanggung jawab atas manajemen user, knowledge, autentikasi, dan sebagai penghubung ke layanan AI.
- **Frontend SPA**: Dibangun dengan Vue.js, menyediakan antarmuka untuk admin panel dan chatbot.
- **Orkestrasi Docker**: Menggunakan Docker Compose untuk menjalankan semua layanan yang dibutuhkan, termasuk layanan AI dari repositori lain.

## Prasyarat
Sebelum memulai, pastikan perangkat Anda sudah terinstal:
1.  **Docker & Docker Compose**: Untuk menjalankan lingkungan pengembangan dalam kontainer.
2.  **Git**: Untuk meng-clone repositori.

## Struktur Proyek
Repositori ini harus di-clone bersama dengan repositori layanan AI (`RAG_Helpdesk_Backend`) dalam satu folder induk.


## 🚀 Panduan Setup Pertama Kali

Ikuti langkah-langkah ini dengan teliti untuk menjalankan proyek untuk pertama kalinya.

### Langkah 1: Clone Semua Repositori
Clone repositori ini dan repositori `RAG_Helpdesk_Backend` ke dalam satu folder induk yang sama.

```bash
git clone [URL_REPO_MAIN_APP_INI]
git clone [URL_REPO_FASTAPI]
```

### Langkah 2: Taruh .env
- Taruh .env di Root Folder
- Taruh .env di frontend-rag
- Taruh .env di backend-rag
- Taruh .env di RAG_Helpdesk_Backend (FASTAPI PYTHON)

### Langkah 3: Lakukan command di bawah ini
```bash
cd RAG_Helpdesk_Frontend
docker-compose up -d --build

# Membuat application key baru
docker-compose exec laravel_app php artisan key:generate

# Menjalankan migrasi database
docker-compose exec laravel_app php artisan migrate

# Menjalankan seeder jika ada
docker-compose exec laravel_app php artisan db:seed
```

### Langkah 4: Aplikasi dapat diakses pada
```bash
Aplikasi Frontend (Vue.js): http://localhost:5173
Backend API (Laravel): http://localhost:8000
Dokumentasi API FastAPI: http://localhost:8081/docs
API ChromaDB: http://localhost:8005/api/v2/heartbeat
```
*Akses Aplikasi melalui Aplikasi Frontend*