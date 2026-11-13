# Tugas 5 Framework Laravel - REST API Genre & Author (Full CRUD: Show, Update, Destroy & Validation)

Proyek ini merupakan kelanjutan dari proyek Laravel REST API `booksales-api`. Pada tugas ke-5 ini, diimplementasikan fitur lengkap **Show (GET by ID)**, **Update (PUT by ID)**, dan **Destroy (DELETE by ID)** untuk entitas **Genre** dan **Author** menggunakan **Eloquent ORM**, **Request Validation**, **Route::apiResource()**, penanganan validasi ID tidak ditemukan (**HTTP 404 Not Found**), validasi data input tidak valid (**HTTP 422 Unprocessable Entity**), serta status code sukses (**HTTP 200 OK** dan **HTTP 201 Created**).

**Nama Mahasiswa:** Zulfaqih Ashar Hasan  
**Kampus:** Universitas Trisakti  
**Mata Kuliah / Program:** Studi Independen - Pemrograman PHP / Framework Laravel  
**Repository GitHub:** [https://github.com/zul-men16/tugas_5_fmrk_laravel_zulfaqih.git](https://github.com/zul-men16/tugas_5_fmrk_laravel_zulfaqih.git)  

---

## Ringkasan File yang Diubah dan Dibuat

1. `app/Http/Controllers/GenreController.php` : Menambahkan method `show($id)`, `update(Request $request, $id)`, dan `destroy($id)` serta validasi keberadaan record (404) dan input request (422) tanpa komentar kode.
2. `app/Http/Controllers/AuthorController.php` : Menambahkan method `show($id)`, `update(Request $request, $id)`, dan `destroy($id)` serta validasi keberadaan record (404) dan input request (422) tanpa komentar kode.
3. `routes/api.php` : Mengganti routing manual menjadi `Route::apiResource('genres', GenreController::class);` dan `Route::apiResource('authors', AuthorController::class);`.
4. `tests/Feature/GenreAuthorTest.php` : Menambahkan 14 skenario pengujian Feature Test otomatis (total 23 pengujian) untuk Show, Update, Destroy, pengecekan 404, dan pengecekan validasi 422.
5. `postman_collection.json` : Koleksi Postman lengkap berisi 20 request pengujian endpoint Genre dan Author (Read All, Create, Show ID valid, Show ID tidak ada, Update valid, Update invalid, Update ID tidak ada, Delete valid, Delete ID tidak ada).

---

## Struktur Database & Model

### 1. Tabel `genres`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BigIncrements (Primary Key) | ID unik genre |
| `name` | String (Unique) | Nama genre (Wajib diisi & Unik) |
| `description` | Text (Nullable) | Deskripsi genre (Opsional) |
| `created_at` & `updated_at` | Timestamps | Waktu pembuatan & pembaruan data |

### 2. Tabel `authors`
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BigIncrements (Primary Key) | ID unik author |
| `name` | String | Nama lengkap penulis (Wajib diisi) |
| `country` | String (Nullable) | Asal negara (default: 'Indonesia') |
| `bio` | Text (Nullable) | Profil / biografi singkat penulis |
| `created_at` & `updated_at` | Timestamps | Waktu pembuatan & pembaruan data |

---

## Routing API (`routes/api.php`)

Routing dikonfigurasi menggunakan `Route::apiResource()`:

```php
Route::apiResource('genres', GenreController::class);
Route::apiResource('authors', AuthorController::class);
```

Daftar route yang dihasilkan:
- `GET /api/genres` : `genres.index`
- `POST /api/genres` : `genres.store`
- `GET /api/genres/{genre}` : `genres.show`
- `PUT|PATCH /api/genres/{genre}` : `genres.update`
- `DELETE /api/genres/{genre}` : `genres.destroy`
- `GET /api/authors` : `authors.index`
- `POST /api/authors` : `authors.store`
- `GET /api/authors/{author}` : `authors.show`
- `PUT|PATCH /api/authors/{author}` : `authors.update`
- `DELETE /api/authors/{author}` : `authors.destroy`

---

## Panduan Pengujian Postman & Contoh Request/Response

Variabel Postman: `base_url` = `http://127.0.0.1:8000`  
Header wajib pada setiap request: `Accept: application/json`

### A. Endpoint Genre

#### 1. Read All Genre
- **Method:** `GET`
- **URL:** `{{base_url}}/api/genres`
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data genre berhasil diambil",
  "data": [
    {
      "id": 1,
      "name": "Fiksi",
      "description": "Karya sastra berupa cerita rekaan atau khayalan, tidak berdasarkan fakta nyata.",
      "created_at": "2026-11-14T01:53:10.000000Z",
      "updated_at": "2026-11-14T01:53:10.000000Z"
    }
  ]
}
```

#### 2. Create Genre
- **Method:** `POST`
- **URL:** `{{base_url}}/api/genres`
- **Header:** `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
  "name": "Misteri",
  "description": "Kisah penuh teka-teki, investigasi detektif, dan pengungkapan rahasia."
}
```
- **Status:** `201 Created`

#### 3. Show Genre by ID (Tersedia)
- **Method:** `GET`
- **URL:** `{{base_url}}/api/genres/1`
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data genre berhasil ditemukan",
  "data": {
    "id": 1,
    "name": "Fiksi",
    "description": "Karya sastra berupa cerita rekaan atau khayalan, tidak berdasarkan fakta nyata.",
    "created_at": "2026-11-14T01:53:10.000000Z",
    "updated_at": "2026-11-14T01:53:10.000000Z"
  }
}
```

#### 4. Show Genre by ID (Tidak Ditemukan)
- **Method:** `GET`
- **URL:** `{{base_url}}/api/genres/99999`
- **Status:** `404 Not Found`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Genre tidak ditemukan"
}
```

#### 5. Update Genre (Valid)
- **Method:** `PUT`
- **URL:** `{{base_url}}/api/genres/1`
- **Header:** `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
  "name": "Fiksi Ilmiah Modern",
  "description": "Karya sastra imajinatif berfokus pada teknologi masa depan yang diperbarui."
}
```
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data genre berhasil diperbarui",
  "data": {
    "id": 1,
    "name": "Fiksi Ilmiah Modern",
    "description": "Karya sastra imajinatif berfokus pada teknologi masa depan yang diperbarui.",
    "created_at": "2026-11-14T01:53:10.000000Z",
    "updated_at": "2026-11-14T01:53:10.000000Z"
  }
}
```

#### 6. Update Genre (Data Tidak Valid)
- **Method:** `PUT`
- **URL:** `{{base_url}}/api/genres/1`
- **Body (raw JSON):**
```json
{
  "name": "",
  "description": "Nama dikosongkan"
}
```
- **Status:** `422 Unprocessable Content`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Validasi gagal. Periksa kembali data yang dikirim.",
  "errors": {
    "name": [
      "The name field is required."
    ]
  }
}
```

#### 7. Update Genre (ID Tidak Ditemukan)
- **Method:** `PUT`
- **URL:** `{{base_url}}/api/genres/99999`
- **Body (raw JSON):**
```json
{
  "name": "Genre Baru",
  "description": "Deskripsi baru"
}
```
- **Status:** `404 Not Found`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Genre tidak ditemukan"
}
```

#### 8. Destroy Genre (Tersedia)
- **Method:** `DELETE`
- **URL:** `{{base_url}}/api/genres/1`
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data genre berhasil dihapus"
}
```

#### 9. Destroy Genre (ID Tidak Ditemukan)
- **Method:** `DELETE`
- **URL:** `{{base_url}}/api/genres/99999`
- **Status:** `404 Not Found`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Genre tidak ditemukan"
}
```

---

### B. Endpoint Author

#### 1. Read All Author
- **Method:** `GET`
- **URL:** `{{base_url}}/api/authors`
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data author berhasil diambil",
  "data": [
    {
      "id": 1,
      "name": "Pramoedya Ananta Toer",
      "country": "Indonesia",
      "bio": "Sastrawan legendaris Indonesia penulis Tetralogi Buru yang telah diterjemahkan ke lebih dari 40 bahasa dunia.",
      "created_at": "2026-11-14T01:53:10.000000Z",
      "updated_at": "2026-11-14T01:53:10.000000Z"
    }
  ]
}
```

#### 2. Create Author
- **Method:** `POST`
- **URL:** `{{base_url}}/api/authors`
- **Header:** `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
  "name": "Habiburrahman El Shirazy",
  "country": "Indonesia",
  "bio": "Novelis Indonesia nomor 1, sarjana Al-Azhar Mesir."
}
```
- **Status:** `201 Created`

#### 3. Show Author by ID (Tersedia)
- **Method:** `GET`
- **URL:** `{{base_url}}/api/authors/1`
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data author berhasil ditemukan",
  "data": {
    "id": 1,
    "name": "Pramoedya Ananta Toer",
    "country": "Indonesia",
    "bio": "Sastrawan legendaris Indonesia penulis Tetralogi Buru yang telah diterjemahkan ke lebih dari 40 bahasa dunia.",
    "created_at": "2026-11-14T01:53:10.000000Z",
    "updated_at": "2026-11-14T01:53:10.000000Z"
  }
}
```

#### 4. Show Author by ID (Tidak Ditemukan)
- **Method:** `GET`
- **URL:** `{{base_url}}/api/authors/99999`
- **Status:** `404 Not Found`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Author tidak ditemukan"
}
```

#### 5. Update Author (Valid)
- **Method:** `PUT`
- **URL:** `{{base_url}}/api/authors/1`
- **Header:** `Content-Type: application/json`
- **Body (raw JSON):**
```json
{
  "name": "Pramoedya Ananta Toer (Updated)",
  "country": "Indonesia",
  "bio": "Sastrawan legendaris Indonesia penerima Ramon Magsaysay Award."
}
```
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data author berhasil diperbarui",
  "data": {
    "id": 1,
    "name": "Pramoedya Ananta Toer (Updated)",
    "country": "Indonesia",
    "bio": "Sastrawan legendaris Indonesia penerima Ramon Magsaysay Award.",
    "created_at": "2026-11-14T01:53:10.000000Z",
    "updated_at": "2026-11-14T01:53:10.000000Z"
  }
}
```

#### 6. Update Author (Data Tidak Valid)
- **Method:** `PUT`
- **URL:** `{{base_url}}/api/authors/1`
- **Body (raw JSON):**
```json
{
  "name": "",
  "country": "Indonesia",
  "bio": "Nama kosong"
}
```
- **Status:** `422 Unprocessable Content`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Validasi gagal. Periksa kembali data yang dikirim.",
  "errors": {
    "name": [
      "The name field is required."
    ]
  }
}
```

#### 7. Update Author (ID Tidak Ditemukan)
- **Method:** `PUT`
- **URL:** `{{base_url}}/api/authors/99999`
- **Body (raw JSON):**
```json
{
  "name": "Penulis Baru",
  "country": "Indonesia",
  "bio": "Biografi baru"
}
```
- **Status:** `404 Not Found`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Author tidak ditemukan"
}
```

#### 8. Destroy Author (Tersedia)
- **Method:** `DELETE`
- **URL:** `{{base_url}}/api/authors/1`
- **Status:** `200 OK`
- **Contoh Respons:**
```json
{
  "success": true,
  "message": "Data author berhasil dihapus"
}
```

#### 9. Destroy Author (ID Tidak Ditemukan)
- **Method:** `DELETE`
- **URL:** `{{base_url}}/api/authors/99999`
- **Status:** `404 Not Found`
- **Contoh Respons:**
```json
{
  "success": false,
  "message": "Author tidak ditemukan"
}
```

---

## Menjalankan Pengujian Otomatis

Jalankan perintah berikut di terminal:

```bash
php artisan test
```

Hasil pengujian otomatis:
```
PASS Tests\Unit\ExampleTest
✓ that true is true

PASS Tests\Feature\ExampleTest
✓ genres endpoint returns success

PASS Tests\Feature\GenreAuthorTest
✓ can read all genres
✓ can create genre with valid data
✓ create genre fails when name is missing
✓ create genre fails when name is duplicate
✓ can show existing genre
✓ show genre returns 404 when not found
✓ can update genre with valid data
✓ update genre fails when input is invalid
✓ update genre returns 404 when not found
✓ can delete existing genre
✓ delete genre returns 404 when not found
✓ can read all authors
✓ can create author with valid data
✓ create author fails when name is missing
✓ can show existing author
✓ show author returns 404 when not found
✓ can update author with valid data
✓ update author fails when input is invalid
✓ update author returns 404 when not found
✓ can delete existing author
✓ delete author returns 404 when not found

Tests:    23 passed (118 assertions)
```
