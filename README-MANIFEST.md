# Fase 2+3 GridVoice — Users + Entry + Profile asli

Paket file siap salin ke clone `C:\laragon\www\gridvoice-database`
(branch `fase1-data-layer`). Salin **satu per satu** ke path tujuan yang
sama; **jangan replace folder** (folder replace bisa membuang file lain,
mis. DashboardController/DatabaseController).

## Daftar file

| File | Status |
|---|---|
| `routes/web.php` | mengganti |
| `app/Http/Controllers/UserManagementController.php` | **baru** |
| `app/Http/Controllers/EntryController.php` | **baru** |
| `app/Http/Controllers/ProfileController.php` | **baru** |
| `resources/views/users/index.blade.php` | mengganti |
| `resources/views/entry/index.blade.php` | mengganti |
| `resources/views/profile/index.blade.php` | mengganti |
| `resources/views/layouts/gridvoice.blade.php` | mengganti (hanya tambah meta csrf-token) |
| `resources/views/components/gridvoice/navbar.blade.php` | mengganti (nama/role user login) |
| `public/assets/gridvoice/gridvoice-users.js` | mengganti |
| `public/assets/gridvoice/gridvoice-entry.js` | mengganti |
| `public/assets/gridvoice/gridvoice-profile.js` | mengganti |

Tidak ada model baru: fase 1 sudah punya User/Role/Permission; Entry
memakai query builder ke tabel platform agar tidak menduplikasi model.

## Patch keamanan ikut terbawa

`routes/web.php` baru sudah memasukkan penutupan rute publik:
`/register` menjadi redirect ke `/login` (nama route `register`
dipertahankan), `/frontend-test` dihapus, dan `users-preview` tanpa
bungkus `environment('local')`. Sesudah unggah, cek incognito:
`/register` harus mental ke login, `/frontend-test` 404.

## Urutan

1. Di clone: `git checkout fase1-data-layer`, `git pull`.
2. Salin 12 file di atas satu per satu ke path yang sama.
3. Uji lokal dulu bila bisa: `php artisan route:list` (di Laragon
   Terminal) — pastikan tidak error dan route `users.*`, `entry.*`,
   `profile.*` muncul.
4. Commit + push sendiri:
   `git add -A` lalu
   `git commit -m "Fase 2+3: Users, Entry, Profile asli + tutup register publik"`
   lalu `git push`.
5. Unggah ke server via FileZilla: 12 file yang sama, ke path yang sama
   di folder proyek server (timpa yang lama).
6. **Hapus compiled views di server**: semua file `.php` di
   `storage/framework/views/` (dibuat ulang otomatis). Tanpa ini
   halaman bisa tetap menampilkan versi mock lama.
7. Hard refresh browser: Ctrl+F5 (JS asset berubah; cache lama bisa
   membuat halaman tampak tidak berubah).

**Jangan** menjalankan `php artisan migrate` atau `db:seed` — database
berisi data KOL asli; skema tidak berubah di fase ini.

## Verifikasi per halaman

- **Users**: login superadmin → menu Users → daftar harus berisi user
  asli dari tabel `users`. Tambah user uji (role editor/viewer,
  password min 8) → cek di phpMyAdmin tabel `users` bertambah dengan
  `password_hash` diawali `$2y$`. Logout, login sebagai user uji →
  harus bisa masuk. Nonaktifkan user uji dari akun superadmin → login
  user uji harus ditolak.
- **Entry**: buat entry uji (nama + provinsi/kota) → tombol **+** →
  tambah platform Instagram (username, followers, ER, kategori) →
  cek halaman Database: talent uji muncul. Cek phpMyAdmin:
  `influencers`, `data_instagram`, `influencer_categories` bertambah.
  Coba username yang sama dengan talent lain di platform yang sama →
  harus ditolak. Sesudahnya nonaktifkan talent uji dari tab Entry
  (ikon tempat sampah) agar tidak ikut tampil di Database.
- **Profile**: nama/email/role harus akunmu sendiri, navbar juga.
  Ganti password (wajib password lama, baru min 8) → logout → login
  dengan password baru.

## Keputusan desain

- Users: role dipilih dari tabel `roles` (super_admin/admin/editor/
  viewer); field "Position" dan "Privileges" mock dibuang karena tidak
  ada kolomnya. Hapus = soft delete. Guard: tidak bisa nonaktifkan/
  hapus akun sendiri, tidak bisa nonaktifkan/hapus/menurunkan
  super_admin aktif terakhir, hanya super_admin bisa memberi role
  super_admin. RBAC `user.read/create/update/delete`.
- Entry: kategori dipilih di dialog **platform** (bukan data dasar)
  karena `influencer_categories` melekat per platform. Field mock
  tanpa kolom dibuang: talent type, CP email. Ditambah field link
  profil + ER (%) yang memang ada kolomnya. Username dinormalisasi
  (buang `@`, huruf kecil) dan duplikat per platform ditolak.
  `tier_id` dihitung dari followers. Cascade negara → provinsi →
  kota/kabupaten dari tabel `region` (kota via endpoint JSON);
  negara selain Indonesia langsung menunjuk region negara.
  Nonaktifkan talent = `is_active = 0` (butuh `influencer.delete`).
- Profile: username/role read-only (dikelola admin); nama lengkap +
  email bisa diubah lewat endpoint, ganti password wajib password lama.
- Overview tidak diubah: sudah membaca database sejak fase 1.
