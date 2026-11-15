# Dokumentasi REST API Dosen — SIAKAD

* **Author:** Rian Firmansyah (3202416045)
* **Base URL:** `http://127.0.0.1:8000/api/v1`

---

## 1. Header Wajib

Setiap permintaan ke endpoint API wajib menyertakan header berikut:

| Header | Nilai | Keterangan |
| :--- | :--- | :--- |
| `Accept` | `application/json` | Wajib agar server selalu merespons dalam format JSON (termasuk saat validasi gagal atau error). |
| `Content-Type` | `application/json` | Wajib untuk method `POST`, `PUT`, dan `PATCH` yang mengirimkan body JSON. |
| `Authorization` | `Bearer <TOKEN>` | Wajib untuk semua endpoint kecuali `/login`. Token diperoleh dari endpoint `/login`. |

---

## 2. Daftar Endpoint

| Method | Endpoint | Hak Akses / Ability | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/login` | Publik (`throttle:5,1`) | Autentikasi pengguna dan mendapatkan token Sanctum. |
| `GET` | `/me` | Terautentikasi (`auth:sanctum`) | Melihat profil pengguna yang sedang login. |
| `POST` | `/logout` | Terautentikasi (`auth:sanctum`) | Mencabut (menghapus) token yang sedang digunakan. |
| `GET` | `/dosen` | Terautentikasi (`auth:sanctum`) | Menampilkan daftar dosen dengan pencarian, pengurutan, dan paginasi. |
| `POST` | `/dosen` | Token dengan `abilities:dosen:write` | Menambahkan data dosen baru. |
| `GET` | `/dosen/{id}` | Terautentikasi (`auth:sanctum`) | Menampilkan detail satu data dosen berdasarkan ID. |
| `PUT` / `PATCH` | `/dosen/{id}` | Token dengan `abilities:dosen:write` | Memperbarui data dosen berdasarkan ID. |
| `DELETE` | `/dosen/{id}` | Token dengan `abilities:dosen:write` | Menghapus data dosen berdasarkan ID. |

---

## 3. Spesifikasi & Contoh Endpoint Dosen

### A. Daftar Dosen (`GET /dosen`)

**Parameter Query:**
* `q` *(string, max: 100)* — Kata kunci pencarian berdasarkan `nidn`, `nama`, atau `email`.
* `sort` *(string: `nidn`, `nama`, `email`)* — Kolom pengurutan (default: `nama`).
* `arah` *(string: `asc`, `desc`)* — Arah urutan (default: `asc`).
* `per_page` *(integer, 1–100)* — Jumlah data per halaman (default: `10`).

**Contoh Permintaan (`curl`):**
```bash
curl -X GET "[http://127.0.0.1:8000/api/v1/dosen?q=budi&sort=nama&arah=asc&per_page=5"\
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN>"
```

**Contoh Respons Sukses (`200 OK`):**
```json
{
  "data": [
    {
      "id": 1,
      "nidn": "0011223344",
      "nama": "Budi Santoso, M.Kom.",
      "email": "budi@siakad.test",
      "telepon": "081234567890",
      "alamat": "Jl. Ahmad Yani, Pontianak",
      "jabatan_fungsional": "Lektor"
    }
  ],
  "links": {
    "first": "[http://127.0.0.1:8000/api/v1/dosen?page=1](http://127.0.0.1:8000/api/v1/dosen?page=1)",
    "last": "[http://127.0.0.1:8000/api/v1/dosen?page=1](http://127.0.0.1:8000/api/v1/dosen?page=1)",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "per_page": 5,
    "to": 1,
    "total": 1
  }
}
```

**Contoh Respons Error (`401 Unauthenticated` — Tanpa token atau token tidak valid):**
```json
{
  "message": "Unauthenticated."
}
```

**Contoh Respons Error (`422 Unprocessable Content` — Parameter query tidak sah):**
```json
{
  "message": "The selected sort is invalid. (and 1 more error)",
  "errors": {
    "sort": [
      "The selected sort is invalid."
    ],
    "per_page": [
      "The per page field must not be greater than 100."
    ]
  }
}
```

---

### B. Tambah Dosen (`POST /dosen`)

**Parameter Body (JSON):**
* `nidn` *(string, wajib, max: 10, unik)* — Nomor Induk Dosen Nasional.
* `nama` *(string, wajib, max: 100)* — Nama lengkap beserta gelar.
* `email` *(email, wajib, max: 100, unik)* — Alamat email aktif dosen.
* `telepon` *(string, opsional, max: 20)* — Nomor telepon dosen.
* `alamat` *(string, opsional, max: 500)* — Alamat tempat tinggal dosen.
* `jabatan_fungsional` *(string, wajib, max: 100)* — Jabatan fungsional akademik.

**Contoh Permintaan (`curl`):**
```bash
curl -X POST "[http://127.0.0.1:8000/api/v1/dosen](http://127.0.0.1:8000/api/v1/dosen)" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN_ADMIN>" \
  -d '{
    "nidn": "0099887766",
    "nama": "Siti Aminah, M.T.",
    "email": "siti@siakad.test",
    "telepon": "089876543210",
    "alamat": "Jl. Tanjungpura, Pontianak",
    "jabatan_fungsional": "Asisten Ahli"
  }'
```

**Contoh Respons Sukses (`201 Created`):**
```json
{
  "data": {
    "id": 2,
    "nidn": "0099887766",
    "nama": "Siti Aminah, M.T.",
    "email": "siti@siakad.test",
    "telepon": "089876543210",
    "alamat": "Jl. Tanjungpura, Pontianak",
    "jabatan_fungsional": "Asisten Ahli"
  },
  "message": "Data dosen berhasil ditambahkan."
}
```

**Contoh Respons Error (`422 Unprocessable Content` — Validasi gagal / data duplikat):**
```json
{
  "message": "NIDN wajib diisi. (and 1 more error)",
  "errors": {
    "nidn": [
      "NIDN wajib diisi."
    ],
    "email": [
      "Format email tidak valid."
    ]
  }
}
```

**Contoh Respons Error (`403 Forbidden` — Token tidak memiliki ability `dosen:write`):**
```json
{
  "message": "Invalid ability provided."
}
```

---

### C. Detail Dosen (`GET /dosen/{id}`)

**Parameter Path:**
* `id` *(integer, wajib)* — ID unik data dosen.

**Contoh Permintaan (`curl`):**
```bash
curl -X GET "[http://127.0.0.1:8000/api/v1/dosen/1](http://127.0.0.1:8000/api/v1/dosen/1)" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN>"
```

**Contoh Respons Sukses (`200 OK`):**
```json
{
  "data": {
    "id": 1,
    "nidn": "0011223344",
    "nama": "Budi Santoso, M.Kom.",
    "email": "budi@siakad.test",
    "telepon": "081234567890",
    "alamat": "Jl. Ahmad Yani, Pontianak",
    "jabatan_fungsional": "Lektor"
  }
}
```

**Contoh Respons Error (`404 Not Found` — ID dosen tidak ditemukan):**
```json
{
  "message": "Data atau alamat tidak ditemukan."
}
```

**Contoh Respons Error (`401 Unauthenticated` — Tanpa token):**
```json
{
  "message": "Unauthenticated."
}
```

---

### D. Ubah Dosen (`PUT /dosen/{id}` atau `PATCH /dosen/{id}`)

**Parameter Path:**
* `id` *(integer, wajib)* — ID unik data dosen.

**Parameter Body (JSON):**
* `PUT`: Wajib mengirimkan seluruh atribut wajib (`nidn`, `nama`, `email`, `jabatan_fungsional`, serta opsional `telepon`, `alamat`).
* `PATCH`: Cukup mengirimkan atribut yang ingin diubah saja.

**Contoh Permintaan `PUT` (`curl`):**
```bash
curl -X PUT "[http://127.0.0.1:8000/api/v1/dosen/1](http://127.0.0.1:8000/api/v1/dosen/1)" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN_ADMIN>" \
  -d '{
    "nidn": "0011223344",
    "nama": "Dr. Budi Santoso, M.Kom.",
    "email": "budi@siakad.test",
    "telepon": "081234567890",
    "alamat": "Jl. Ahmad Yani, Pontianak",
    "jabatan_fungsional": "Lektor Kepala"
  }'
```

**Contoh Permintaan `PATCH` (`curl`):**
```bash
curl -X PATCH "[http://127.0.0.1:8000/api/v1/dosen/1](http://127.0.0.1:8000/api/v1/dosen/1)" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN_ADMIN>" \
  -d '{
    "nama": "Dr. Budi Santoso, M.Kom."
  }'
```

**Contoh Respons Sukses (`200 OK`):**
```json
{
  "data": {
    "id": 1,
    "nidn": "0011223344",
    "nama": "Dr. Budi Santoso, M.Kom.",
    "email": "budi@siakad.test",
    "telepon": "081234567890",
    "alamat": "Jl. Ahmad Yani, Pontianak",
    "jabatan_fungsional": "Lektor Kepala"
  },
  "message": "Data dosen berhasil diperbarui."
}
```

**Contoh Respons Error (`422 Unprocessable Content` — NIDN/Email sudah dipakai dosen lain):**
```json
{
  "message": "NIDN sudah dipakai dosen lain.",
  "errors": {
    "nidn": [
      "NIDN sudah dipakai dosen lain."
    ]
  }
}
```

**Contoh Respons Error (`403 Forbidden` — Token tidak memiliki ability `dosen:write`):**
```json
{
  "message": "Invalid ability provided."
}
```

**Contoh Respons Error (`404 Not Found` — ID dosen tidak ditemukan):**
```json
{
  "message": "Data atau alamat tidak ditemukan."
}
```

---

### E. Hapus Dosen (`DELETE /dosen/{id}`)

**Parameter Path:**
* `id` *(integer, wajib)* — ID unik data dosen.

**Contoh Permintaan (`curl`):**
```bash
curl -X DELETE "[http://127.0.0.1:8000/api/v1/dosen/2](http://127.0.0.1:8000/api/v1/dosen/2)" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN_ADMIN>"
```

**Contoh Respons Sukses (`204 No Content`):**
*(Body respons kosong)*

**Contoh Respons Error (`409 Conflict` — Data dosen masih dipakai oleh tabel/relasi lain):**
```json
{
  "message": "Data dosen tidak dapat dihapus: masih dipakai data lain."
}
```

**Contoh Respons Error (`403 Forbidden` — Token tidak memiliki ability `dosen:write`):**
```json
{
  "message": "Invalid ability provided."
}
```

**Contoh Respons Error (`404 Not Found` — ID dosen tidak ditemukan):**
```json
{
  "message": "Data atau alamat tidak ditemukan."
}
```