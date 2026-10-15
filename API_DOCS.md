# Dokumentasi API CRITIX

Backend untuk aplikasi **CRITIX** (Flutter, rating film). Dibuat dengan Laravel + Laravel Sanctum, database PostgreSQL.

- **Base URL (`php artisan serve`)**: `http://127.0.0.1:8000/api`
- **Base URL (Android emulator)**: `http://10.0.2.2:8000/api`
- **Format**: JSON. Kirim header `Accept: application/json` dan `Content-Type: application/json`.
- **Autentikasi**: endpoint bertanda 🔒 butuh header `Authorization: Bearer <token>` (token didapat dari `/login`).
- **Error validasi** (422): `{"message": "...", "errors": {"field": ["pesan"]}}`

## Database

| Tabel | Isi | Dipakai di halaman |
|---|---|---|
| `users` | name, username, email, password, private_profile, show_reviews, show_activity, is_admin | Login, Register, Profile, Settings, Privacy |
| `genres` | name | Genres |
| `movies` | title, year, duration_minutes, synopsis, poster_url | Home, Search, Movie Detail |
| `genre_movie` | relasi film ↔ genre (many-to-many) | Genre Movies |
| `reviews` | user_id, movie_id, rating (0.5-5), comment, tags (JSON) | Home, Movie Detail, Write Review, Profile |
| `articles` | title, category, description, read_time, image_url, content (JSON paragraf) | Journal, Article Detail |
| `app_notifications` | title, message | Notifications |
| `personal_access_tokens` | token login (Sanctum) | - |

`rating` dan `review_count` pada film **dihitung otomatis** dari tabel `reviews` (rata-rata dan jumlah).

## Daftar Endpoint

| Method | URL | Auth | Halaman / Fungsi |
|---|---|---|---|
| POST | `/register` | - | Register |
| POST | `/login` | - | Login |
| POST | `/logout` | 🔒 | Logout |
| GET | `/user` | 🔒 | Profile / Settings (data akun) |
| PUT | `/user` | 🔒 | Ubah nama lengkap |
| GET | `/user/privacy` | 🔒 | Privacy Settings (baca) |
| PUT | `/user/privacy` | 🔒 | Privacy Settings (simpan) |
| GET | `/user/reviews` | 🔒 | Profile (review saya) |
| DELETE | `/user/reviews` | 🔒 | Data & Privacy (hapus semua review saya) |
| GET | `/user/export` | 🔒 | Data & Privacy (unduh data saya) |
| GET | `/movies` | - | Home / Search (`?q=`, `?genre=`, `?sort=top\|latest\|title`, `?limit=`) |
| GET | `/movies/{id}` | - | Movie Detail |
| GET | `/movies/{id}/reviews` | - | Movie Detail (daftar review film) |
| POST | `/movies/{id}/reviews` | 🔒 | Write Review (buat / ganti review) |
| POST | `/movies` | 🔒 admin | Tambah film |
| PUT | `/movies/{id}` | 🔒 admin | Ubah film |
| DELETE | `/movies/{id}` | 🔒 admin | Hapus film |
| GET | `/genres` | - | Genres |
| GET | `/genres/{id}/movies` | - | Genre Movies |
| GET | `/reviews` | - | Home (review terbaru, `?limit=`) |
| PUT | `/reviews/{id}` | 🔒 | Ubah review sendiri |
| DELETE | `/reviews/{id}` | 🔒 | Hapus review sendiri |
| GET | `/articles` | - | Journal / Home |
| GET | `/articles/{id}` | - | Article Detail |
| GET | `/notifications` | - | Notifications |

## Contoh Request & Response

### POST /register
```json
// request
{ "name": "Budi", "username": "budi99", "email": "budi@mail.com", "password": "rahasia123" }
// response 201
{ "message": "Registration successful. Please log in.",
  "user": { "id": 5, "name": "Budi", "username": "budi99", "email": "budi@mail.com", "is_admin": false,
            "privacy": { "private_profile": false, "show_reviews": true, "show_activity": true } } }
```

### POST /login
`identifier` boleh username atau email.
```json
// request
{ "identifier": "cello_movies", "password": "password123" }
// response 200
{ "token": "1|AbCdEf...", "user": { "id": 1, "name": "Cello", "username": "cello_movies", "email": "cello@critix.app", "is_admin": false, "privacy": { ... } } }
// response 401
{ "message": "Username/email or password is incorrect." }
```

### GET /movies?q=sci&sort=top
```json
[ { "id": 1, "title": "Interstellar", "year": 2014, "genres": ["Sci-Fi", "Drama"],
    "duration_minutes": 169, "rating": 5, "review_count": 1,
    "synopsis": "A team of explorers ...", "poster_url": "https://image.tmdb.org/..." } ]
```

### POST /movies/1/reviews 🔒
Satu user hanya punya satu review per film; kalau dikirim lagi, review lama diganti (status 200, bukan 201).
```json
// request
{ "rating": 4.5, "comment": "Keren banget!", "tags": ["Amazing", "Must Watch"] }
// response 201
{ "id": 4, "username": "@budi99", "movie_id": 1, "movie_title": "Interstellar", "rating": 4.5,
  "comment": "Keren banget!", "tags": ["Amazing", "Must Watch"], "is_own": true, "created_at": "2026-10-07T10:00:00+00:00" }
```
Nilai `username` menjadi `"Private user"` (atau `"Private user (you)"` untuk review sendiri) bila pemiliknya mengaktifkan *Private profile*. Review pengguna yang mematikan *Show my reviews* tidak muncul di `/reviews` dan `/movies/{id}/reviews`, tetapi tetap muncul di `/user/reviews`. Untuk mendapat `is_own`, kirim token bearer pada endpoint publik.

### PUT /user/privacy 🔒
Semua field opsional.
```json
{ "private_profile": true, "show_reviews": false, "show_activity": true }
```

### POST /movies 🔒 admin
```json
{ "title": "Tenet", "year": 2020, "duration_minutes": 150, "synopsis": "...",
  "poster_url": "https://...", "genres": ["Action", "Sci-Fi"] }
```

### GET /articles/1
```json
{ "id": 1, "title": "5 Reasons You Should Watch Interstellar", "category": "Recommendation",
  "description": "...", "read_time": "4 min read", "image_url": "https://...", "content": ["paragraf 1", "paragraf 2"] }
```

## Akun contoh (dari seeder)

| Username | Password | Peran |
|---|---|---|
| cello_movies | password123 | user |
| filmbuff21 | password123 | user |
| nightowl | password123 | user |
| admin | admin123 | admin |
