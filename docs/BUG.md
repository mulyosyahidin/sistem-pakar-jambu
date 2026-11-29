# Catatan Bug & Perbaikan

Hasil pemindaian kode pada 29 November 2026. Setiap bug dicatat bersama penyebab, dampak, dan perbaikannya.

> **Catatan deploy production**
> 1. Jalankan `php artisan migrate` (ada 2 migration baru, lihat bug #3, #4, dan #9).
> 2. Restart container nginx supaya konfigurasi baru di `docker/production/nginx/default.conf` terpakai (bug #2).

## Ringkasan

| # | Tingkat | Bug | Status |
|---|---|---|---|
| 1 | Tinggi | User bisa melihat & menghapus diagnosa milik user lain | Diperbaiki |
| 2 | Tinggi | Upload foto profil tanpa validasi (bisa unggah file `.php`) | Diperbaiki |
| 3 | Tinggi | Menghapus kategori gejala ikut menghapus semua gejalanya | Diperbaiki |
| 4 | Tinggi | Menghapus user yang punya diagnosa menyebabkan error 500 | Diperbaiki |
| 5 | Sedang | Halaman error jika hama hasil diagnosa sudah dihapus | Diperbaiki |
| 6 | Sedang | Hama dengan 1 gejala selalu bernilai 0% | Diperbaiki |
| 7 | Sedang | Diagnosa tetap memberi hasil hama walau 0% / data hama kosong | Diperbaiki |
| 8 | Sedang | Bobot gejala tidak dibatasi 0–1 | Diperbaiki |
| 9 | Sedang | Riwayat diagnosa berubah saat data pakar diubah | Diperbaiki |
| 10 | Rendah | Urutan kode 3 digit salah (G100 sebelum G11) | Diperbaiki |
| 11 | Rendah | ID gejala/solusi di form relasi tidak divalidasi | Diperbaiki |
| 12 | Rendah | Foto profil lama tidak dihapus saat diganti | Diperbaiki |
| 13 | Rendah | Typo nama fungsi helper YouTube | Diperbaiki |
| 14 | Rendah | Admin bisa menghapus akun admin (termasuk dirinya sendiri) | Diperbaiki |
| 15 | Sedang | Field password di halaman Edit Profil tidak pernah disimpan | Diperbaiki |
| 16 | — | Rumus NUR/RUR berbeda dengan komentar kode | Perlu konfirmasi, tidak diubah |

---

## Tinggi

### 1. User bisa melihat & menghapus diagnosa milik user lain
- **Lokasi:** `app/Http/Controllers/User/DiagnosaController.php` (`show`, `destroy`)
- **Penyebab:** Tidak ada pengecekan pemilik diagnosa. Diagnosa diambil hanya dari ID di URL.
- **Dampak:** User mana pun bisa membuka atau menghapus diagnosa user lain dengan mengganti ID di `/user/diagnosa/{id}`.
- **Perbaikan:** Ditambahkan `pastikanMilikUser()` yang mengembalikan 404 jika diagnosa bukan milik user yang login.

### 2. Upload foto profil tanpa validasi
- **Lokasi:** `app/Http/Requests/ProfileUpdateRequest.php`, `app/Services/FileService.php`, `docker/production/nginx/default.conf`
- **Penyebab:** Field `file` tidak punya aturan validasi, dan `FileService` menyimpan file dengan nama asli dari user.
- **Dampak:** File apa pun (termasuk `.php`) bisa diunggah ke `public/storage`. Di production, nginx meneruskan semua `*.php` ke PHP-FPM sehingga file tersebut berpotensi dieksekusi.
- **Perbaikan:**
  - Validasi `file`: gambar JPG/JPEG/PNG/WEBP, maksimal 2 MB, dengan pesan error bahasa Indonesia (ditampilkan di halaman Edit Profil).
  - `FileService` membersihkan nama file (slug) dan mengambil ekstensi dari isi file, bukan dari nama asli. Contoh: `Lalat Buah.jpg` → `1780416995_lalat-buah.jpg`. Berlaku juga untuk upload foto hama & gejala.
  - Nginx production menolak semua request `*.php` di bawah `/storage/`.

### 3. Menghapus kategori gejala ikut menghapus semua gejalanya
- **Lokasi:** foreign key `gejala.id_kategori`
- **Penyebab:** Foreign key diatur `ON DELETE CASCADE`.
- **Dampak:** Menghapus satu kategori diam-diam menghapus semua gejala di kategori itu, beserta basis pengetahuan dan gejala pada riwayat diagnosa.
- **Perbaikan:** Migration `2026_11_29_000001_ubah_foreign_key_kategori_gejala_dan_user_diagnosa` mengubahnya menjadi `ON DELETE SET NULL`. Gejala tanpa kategori masuk kelompok "Lainnya" di halaman diagnosa. Teks konfirmasi hapus kategori diperbarui.

### 4. Menghapus user yang punya diagnosa menyebabkan error 500
- **Lokasi:** foreign key `diagnosa.user_id`, `app/Http/Controllers/Admin/UserController.php`
- **Penyebab:** Foreign key diatur `ON DELETE NO ACTION`, sehingga database menolak penghapusan user yang masih punya diagnosa.
- **Perbaikan:** Migration yang sama (lihat #3) mengubahnya menjadi `ON DELETE CASCADE`, jadi riwayat diagnosa user ikut terhapus. Teks konfirmasi hapus user diperbarui.

## Sedang

### 5. Halaman error jika hama hasil diagnosa sudah dihapus
- **Lokasi:** `User/DashboardController.php`, view dashboard admin & user, daftar & detail diagnosa admin/user, detail user (admin)
- **Penyebab:** `diagnosa.id_hama` menjadi `NULL` saat hama dihapus (`SET NULL`), tetapi kode langsung memanggil `->hama->nama` / `->hama->foto`.
- **Dampak:** Dashboard dan halaman diagnosa bisa tidak bisa dibuka sama sekali.
- **Perbaikan:**
  - Accessor baru `Diagnosa::nama_hama`: memakai nama hama, atau nama dari snapshot hasil (#9) jika hama sudah dihapus, atau "Tidak teridentifikasi".
  - Semua view memakai `nama_hama` dan `hama?->foto`.
  - Dashboard user menghitung jumlah penyakit dari `id_hama` yang tidak kosong.

### 6. Hama dengan 1 gejala selalu bernilai 0%
- **Lokasi:** `app/Services/DiagnosaService.php` (CFR terkombinasi)
- **Penyebab:** Penggabungan CF hanya berjalan mulai pasangan gejala ke-1 & ke-2. Jika hama hanya punya 1 gejala, hasilnya `end([])` = `false` → 0%.
- **Perbaikan:** Penggabungan dimulai dari CFR gejala pertama lalu digabung dengan gejala berikutnya. Hama dengan 1 gejala bernilai CFR gejala itu; hama tanpa gejala bernilai 0. Hasil untuk hama dengan ≥ 2 gejala tidak berubah.

### 7. Diagnosa tetap memberi hasil hama walau 0% / data hama kosong
- **Lokasi:** `DiagnosaService::hamaTertinggi()`, `User/DiagnosaController::store()`
- **Penyebab:** Hama urutan pertama selalu diambil sebagai hasil, termasuk saat semua nilai 0. Jika data hama kosong, hasilnya `null` dan `store()` error.
- **Perbaikan:**
  - Hanya hama dengan nilai > 0 yang dianggap hasil. Jika tidak ada, diagnosa disimpan dengan `id_hama = NULL` dan persentase 0, dan tampil "Tidak teridentifikasi".
  - Halaman detail diagnosa user menampilkan "Tidak ada hama yang teridentifikasi dari gejala yang dipilih."
  - Penyimpanan diagnosa dibungkus `DB::transaction` supaya tidak tersisa data setengah jadi jika terjadi error.

### 8. Bobot gejala tidak dibatasi 0–1
- **Lokasi:** `app/Http/Controllers/Admin/GejalaController.php`
- **Penyebab:** Validasi hanya `nullable|numeric`.
- **Dampak:** Bobot > 1 membuat CF dan persentase lebih dari 100%. Bobot negatif dan kosong juga diterima di server.
- **Perbaikan:** Validasi menjadi `required|numeric|between:0,1` dengan pesan error bahasa Indonesia.

### 9. Riwayat diagnosa berubah saat data pakar diubah
- **Lokasi:** `User/DiagnosaController::show()`, `app/Models/Diagnosa.php`
- **Penyebab:** `id_hama` dan `persentase` disimpan saat diagnosa dibuat, tetapi daftar hama di halaman detail dihitung ulang dengan data terbaru.
- **Dampak:** Setelah bobot gejala atau basis pengetahuan diubah, hasil di daftar riwayat bisa berbeda dengan halaman detail diagnosa yang sama.
- **Perbaikan:**
  - Migration `2026_11_29_000002_tambah_kolom_hasil_di_tabel_diagnosa` menambah kolom `hasil` (JSON), berisi snapshot daftar hama (`id_hama`, `kode`, `nama`, `persentase`) saat diagnosa dibuat.
  - Halaman detail diagnosa user membaca dari snapshot lewat `Diagnosa::hasilHama()`. Diagnosa lama yang belum punya snapshot tetap dihitung ulang seperti sebelumnya.
  - Halaman detail diagnosa admin menampilkan keterangan bahwa detail perhitungan (VUR, NUR, RUR, CF) dihitung ulang dengan data pakar saat ini.

### 15. Field password di halaman Edit Profil tidak pernah disimpan
- **Lokasi:** `app/Http/Requests/ProfileUpdateRequest.php`, `app/Http/Controllers/ProfileController.php`
- **Penyebab:** Tidak ada aturan validasi untuk `password`, dan controller hanya menyimpan data yang lolos validasi. Password yang diketik diabaikan tanpa pesan.
- **Perbaikan:** Password divalidasi (`nullable|string|min:8`) dan hanya diganti jika diisi. Hash dilakukan otomatis oleh cast `hashed` di model `User`.

## Rendah

### 10. Urutan kode 3 digit salah
- **Lokasi:** `DiagnosaService`, `BasisPengetahuanController`, `SolusiHamaController`, `Admin/DiagnosaController`, `User/DiagnosaController`, view basis pengetahuan
- **Penyebab:** `orderBy('kode')` mengurutkan sebagai teks, sehingga `G100` muncul sebelum `G11`.
- **Perbaikan:** Scope baru `urutKode()` di trait `HasKode` (`ORDER BY LENGTH(kode), kode`) dipakai di semua query. Pengurutan collection memakai `SORT_NATURAL`.

### 11. ID gejala/solusi di form relasi tidak divalidasi
- **Lokasi:** `BasisPengetahuanController::update()`, `SolusiHamaController::update()`
- **Penyebab:** Isi array hanya dicek sebagai `array`.
- **Dampak:** ID yang tidak ada menyebabkan error 500 (foreign key), bukan pesan validasi.
- **Perbaikan:** Ditambahkan `gejala.*` / `solusi.*` → `integer|exists:...,id`.

### 12. Foto profil lama tidak dihapus saat diganti
- **Lokasi:** `ProfileController::update()`
- **Perbaikan:** Setelah foto baru tersimpan, file foto lama dihapus. Foto profil juga dihapus saat admin menghapus user.

### 13. Typo nama fungsi helper YouTube
- **Lokasi:** `app/Helpers/Helper.php`
- **Penyebab:** Pengecekan `function_exists('getYoutubeVideoId')` tidak cocok dengan nama fungsi `getYoutubeVideId`.
- **Perbaikan:** Nama fungsi diperbaiki menjadi `getYoutubeVideoId`, dan pemakaiannya di view diagnosa diperbarui.

### 14. Admin bisa menghapus akun admin
- **Lokasi:** `app/Http/Controllers/Admin/UserController.php`
- **Penyebab:** Route `show`/`destroy` menerima ID user mana pun.
- **Perbaikan:** Hanya akun dengan role `user` yang bisa dilihat dan dihapus dari menu Users. Selain itu 404.

## Perlu Konfirmasi

### 16. Rumus NUR/RUR berbeda dengan komentar kode
- **Lokasi:** `app/Services/DiagnosaService.php`
- **Temuan:** Komentar menyebut `NUR = VUR / Jumlah VUR`, tetapi kode menghitung rata-rata VUR (jumlah VUR ÷ banyak gejala). RUR juga dibagi banyak gejala lagi.
- **Status:** Tidak diubah. Perlu dicocokkan dengan rumus VCIRS di skripsi terlebih dahulu karena memengaruhi seluruh hasil diagnosa.
