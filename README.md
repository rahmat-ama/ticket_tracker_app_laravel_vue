# 🎫 TickTrack — Ticketing App (Laravel API + Vue Frontend)

Aplikasi ticket tracker yang digunakan untuk menerima keluhan dari pelanggan contohnya untuk ISP (Internet Service Provider). Aplikasi ini menyediakan autentikasi berbasis token (Sanctum), manajemen ticket, balasan ticket, pencarian & filter, serta statistik dashboard.

---

## 🧰 Tech Stack
- 🧱 Backend: Laravel + Sanctum, Eloquent
- 🗄️ Database: PostgreSQL
- 🧩 Frontend: Vue 3, Vite, Vue Router, Pinia, Axios
- 🔐 Auth: Bearer Token via Laravel Sanctum

---

## 🗺️ Struktur Proyek
```
api_tick_tack/
├─ be_ticktrack/     # Laravel API (backend)
└─ fe-ticktrack/     # Vue 3 + Vite (frontend)
```

Backend (ringkas):
```
app/
  Http/
    Controllers/      # Auth, Ticket, Dashboard
    Requests/         # Validasi request
    Resources/        # API Resources (User, Ticket, TicketReply, dsb)
  Models/             # User, Ticket, TicketReply
routes/
  api.php             # Endpoint REST API
```

Frontend (ringkas):
```
src/
  plugins/axios.js    # Base URL API & interceptor token
  stores/             # auth.js, dashboard.js, ticket.js
  views/              # Halaman Admin & App (User)
  router/             # Konfigurasi route
```

---

## 🔑 Fitur Utama
- 👤 Login, Register, Logout, Profile (Sanctum token)
- 👥 Role: `admin` dan `user`
- 🎫 Ticket: buat, daftar (pagination), detail (beserta balasan)
- 💬 Ticket Reply: balasan ticket; admin dapat mengubah status
- 🔍 Pencarian & filter: `search`, `status` (`open|onprogress|resolved|rejected`), `priority` (`low|medium|high`)
- 📊 Dashboard statistik bulanan: total, aktif, resolved, rata-rata jam penyelesaian, distribusi status

---

## ⚙️ Persiapan (Prerequisites)
- PHP 8.2+ dan Composer
- Node.js 18+ dan npm
- PostgreSQL

---

## 🚀 Menjalankan Backend (Laravel API)
1) Masuk ke folder backend
```powershell
cd "c:\belajar_laravel\api_tick_tack\be_ticktrack"
```

2) Instal dependensi & siapkan environment
```powershell
composer install
cp .env.example .env
php artisan key:generate
```

3) Konfigurasi database pada `.env` (bebas)
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ticktrack
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

4) Migrasi & seeding data contoh
```powershell
php artisan migrate --seed
```
Seeder default akan menambahkan user berikut:
- Admin: `admin@example.com` / `admin123`
- User: `udin@example.com` / `udin123`
- User: `budi@example.com` / `budi123`
- Test User: `test@example.com` / `password`

5) Jalankan server pengembangan
```powershell
php artisan serve
```
Default: API tersedia di `http://127.0.0.1:8000` (endpoint berada di `/api/...`).

---

## 🗣️ Menjalankan Frontend (Vue 3 + Vite)
1) Masuk ke folder frontend dan instal dependensi
```powershell
cd "c:\belajar_laravel\api_tick_tack\fe-ticktrack"
npm install
```

2) Konfigurasi base URL API
- File: `src/plugins/axios.js`
- Default : `http://be_ticktrack.test/api` (Laravel Herd)

Jika tidak setup domain lokal `be_ticktrack.test`, ubah menjadi server Laravel lokal:
```js
axios.defaults.baseURL = 'http://127.0.0.1:8000/api'
```

1) Jalankan dev server
```powershell
npm run dev
```
Akses frontend `http://127.0.0.1:5173`.

---

## 🔐 Alur Autentikasi
- Login `POST /api/login` mengembalikan token (Sanctum). Frontend menyimpan token di cookie `token` dan mengirim header `Authorization: Bearer <token>` otomatis via interceptor Axios.
---

## 📡 API Ringkasan Endpoint
Semua endpoint di bawah ini memiliki prefix `/api`.

Auth
- `POST /login` — login, mendapatkan token
- `POST /register` — registrasi (langsung mengembalikan token)
- `POST /logout` — logout (auth)
- `GET /profile` — profil user saat ini (auth)

Ticket
- `GET /ticket` — daftar ticket (auth, pagination 5/item)
  - Query: `search`, `status` (`open|onprogress|resolved|rejected`), `priority` (`low|medium|high`)
- `POST /ticket` — membuat ticket (auth)
- `GET /ticket/{code}` — detail ticket beserta balasan (auth)
- `POST /ticket-reply/{code}` — membuat balasan (auth)
  - Body: `content` (wajib)
  - Role `admin`, bisa mengubah `status` untuk mengubah status ticket. Jika `resolved`, field `completed_at` otomatis terisi.

Dashboard
- `GET /dashboard/stats` — statistik per bulan (auth)

---

## 🧾 Contoh Respons
Detail Ticket (`GET /api/ticket/{code}`):
```json
{
  "message": "Ticket Berhasil Dimuat",
  "data": {
    "id": 1,
    "user": {
      "id": 2,
      "name": "Admin",
      "email": "admin@example.com",
      "role": "admin"
    },
    "code": "TCKT-001",
    "title": "Sample Ticket Title",
    "description": "This is a sample description for the ticket.",
    "status": "open",
    "priority": "medium",
    "created_at": "2025-10-30T08:00:00.000000Z",
    "updated_at": "2025-10-30T08:00:00.000000Z",
    "completed_at": null,
    "ticket_replies": [
      {
        "id": 10,
        "user": {
          "id": 3,
          "name": "User A",
          "email": "udin@example.com",
          "role": "user"
        },
        "content": "Terima kasih, sedang dicek.",
        "created_at": "2025-10-31T02:10:00.000000Z"
      }
    ]
  }
}
```
---

## 🧭 Alur Penggunaan Cepat
1) Register atau login via frontend atau API.
2) Sebagai `user`: buat ticket, lihat daftar dan detail, tambahkan balasan.
3) Sebagai `admin`: balas ticket dan dapat mengubah `status` (open/onprogress/resolved/rejected). Saat `resolved`, `completed_at` otomatis terisi.

---

## 🏗️ Build & Deploy
Frontend production build:
```powershell
cd "c:\belajar_laravel\api_tick_tack\fe-ticktrack"; npm run build
```

Backend deploy standar Laravel:
- Set `.env` production (APP_ENV, APP_KEY, DB_*, dsb.)
- `php artisan migrate --force`
- `php artisan config:cache` ; `php artisan route:cache`

---