# RENCANA PENGUJIAN (TEST PLAN) & TEST CASE
## Aplikasi Sistem Penjualan Toko Roti — Modern Bakery

**Versi Dokumen:** 2.0 (Post-Audit Tahap 1 — Cakupan Lengkap 16 Fitur)
**Tanggal Penyusunan:** 13 Desember 2026
**Acuan Standar QA:** `SKILL-VIBE-CODE/QA` (`application-discovery-qa-documentation` & `website-qa-automation-architect`)
**Status Dokumen:** Menunggu Persetujuan Eksekusi (Belum Diuji)
**Direktori Proyek:** `c:\laragon\www\Penjualan-Toko-Roti\myApp`

---

## 1. Tujuan Pengujian

1. Memverifikasi bahwa seluruh **16 fitur aktual** aplikasi **Modern Bakery** (baik alur pembeli online tanpa login, kasir offline, manajemen produk/stok, verifikasi/penolakan pesanan, maupun modul owner) berjalan sesuai spesifikasi kode dan kebutuhan bisnis toko roti.
2. Menemukan, mengonfirmasi, dan mendokumentasikan secara berbasis bukti (*evidence-based*) seluruh cacat (*bug*), ketidaksesuaian alur (*discrepancy*), serta potensi error 500/403 yang teridentifikasi pada **Audit Tahap 1**.
3. Memastikan kontrol akses berbasis peran (**Role-Based Access Control**) bekerja ketat pada seluruh role (`guest`, `owner`, `admin`, `kasir`, `admin_kasir`).
4. Memastikan integritas transaksi dan stok (pengurangan stok atomik saat transaksi kasir/checkout online dan pengembalian stok atomik saat penolakan pesanan online).
5. Menyediakan acuan test case yang terukur, dapat ditelusuri (*traceable*), dan siap dieksekusi pada tahap pengujian berikutnya (otomatis dan manual) tanpa memodifikasi atau merusak data operasional.

---

## 2. Ruang Lingkup Pengujian

### 2.1 Cakupan 16 Fitur (In-Scope)

| No | Modul / Fitur | Referensi Audit | Jumlah TC |
|---|---|---|---|
| 1 | Landing Page | F01 | 4 |
| 2 | Katalog Pembeli Online | F02 | 4 |
| 3 | Keranjang Belanja | F03 | 7 |
| 4 | Checkout dan Upload Bukti Transfer | F04 | 8 |
| 5 | Login dan Logout | F05 | 7 |
| 6 | Role-Based Access Control (RBAC) | F06 | 6 |
| 7 | Dashboard Admin | F07 | 4 |
| 8 | Profil Admin / Kasir | F08 | 3 |
| 9 | Manajemen Produk | F09 | 9 |
| 10 | Transaksi Kasir Offline | F10 | 8 |
| 11 | Riwayat, Detail, dan Struk Penjualan | F11 | 5 |
| 12 | Notifikasi Pesanan Online | F12 | 4 |
| 13 | Verifikasi dan Penolakan Pembayaran | F13 | 6 |
| 14 | Laporan Penjualan | F14 | 6 |
| 15 | Dashboard Owner | F15 | 3 |
| 16 | Profil Toko dan Manajemen Pengguna | F16 | 9 |
| | **Total Test Case Direncanakan** | **16 Fitur** | **93** |

### 2.2 Pemetaan Aktor dan Role Sistem (Wajib Diperhatikan)

Berdasarkan audit [RoleMiddleware.php](file:///c:/laragon/www/Penjualan-Toko-Roti/myApp/app/Http/Middleware/RoleMiddleware.php), [AuthController.php](file:///c:/laragon/www/Penjualan-Toko-Roti/myApp/app/Http/Controllers/AuthController.php), [UserManagementController.php](file:///c:/laragon/www/Penjualan-Toko-Roti/myApp/app/Http/Controllers/UserManagementController.php), dan [routes/web.php](file:///c:/laragon/www/Penjualan-Toko-Roti/myApp/routes/web.php), sistem memiliki **5 identitas aktor/role** dengan pemetaan berikut:

| No | Role / Aktor | Sumber Akun | Pemetaan Middleware & Redirect | Halaman/Fitur yang Dapat Diakses |
|---|---|---|---|---|
| 1 | `guest` (Pengunjung Publik / Pembeli Online) | Tidak login (sesi browser) | Route publik tanpa middleware `auth` | `/`, `/pesan`, `/keranjang*`, `/checkout`, `/login` |
| 2 | `owner` | `OwnerSeeder` / DB `users` | `role:owner` → redirect `/owner/dashboard` | `/owner/dashboard`, `/owner/profil-toko`, `/owner/users*`, `/owner/laporan-penjualan`, `/logout` |
| 3 | `admin` | Dibuat oleh Owner via `/owner/users` | Dianggap setara dengan grup `role:admin_kasir` → redirect `/admin/dashboard` | Seluruh route `/admin/*` + `/logout` |
| 4 | `kasir` | Dibuat oleh Owner via `/owner/users` | Dianggap setara dengan grup `role:admin_kasir` → redirect `/admin/dashboard` | Seluruh route `/admin/*` + `/logout` |
| 5 | `admin_kasir` | `UserSeeder` / akun eksisting | Grup utama `role:admin_kasir` → redirect `/admin/dashboard` | Seluruh route `/admin/*` + `/logout` |

> [!IMPORTANT]
> **Catatan Audit Pemetaan Role:**
> - Role `admin`, `kasir`, dan `admin_kasir` memiliki hak akses backend yang **identik** pada seluruh route `/admin/*` karena `RoleMiddleware` memetakan ketiganya ke `role:admin_kasir`.
> - Sebaliknya, pada fitur Manajemen Pengguna (`UserManagementController`), Owner hanya dapat melihat, membuat, mengedit, dan menghapus akun ber-role `admin` dan `kasir` (`MANAGED_ROLES = ['admin', 'kasir']`). Akun ber-role `owner` dan `admin_kasir` tidak dikelola di menu tersebut.
> - Pengujian RBAC harus memverifikasi **kelima** identitas di atas secara eksplisit, tidak disederhanakan.

### 2.3 Di Luar Ruang Lingkup (Out-of-Scope)

- Pengujian beban (*load/stress testing*) dan penetrasi keamanan agresif (*brute-force*, *SQL injection exploitation*).
- Integrasi payment gateway otomatis pihak ketiga (aplikasi hanya memakai upload bukti transfer manual).
- Pengujian tabel/model `sales_reports` dan `admin_profiles` serta `welcome.blade.php` karena tidak terhubung ke route mana pun (hanya dicatat sebagai artefak tidak terpakai).

---

## 3. Lingkungan Pengujian

| Komponen | Spesifikasi / Kondisi | Catatan Keamanan Data |
|---|---|---|
| Aplikasi | Modern Bakery (`myApp`) — Laravel `13.31.0` | Tidak mengubah kode sebelum persetujuan |
| Runtime PHP | PHP `8.3.16` (Laragon: `C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe`) | Perlu dipanggil eksplisit jika belum di PATH |
| Runtime Node.js | Node `v18` (Laragon: `C:\laragon\bin\nodejs\node-v18`) | Untuk rencana Playwright E2E |
| Database Operasional | MySQL (`modern_bakery_menganto` di `.env`) | **DILARANG** dipakai untuk test destruktif / `RefreshDatabase` / `db:wipe` / seeding |
| Database Uji Otomatis (PHPUnit) | Terkonfigurasi SQLite `:memory:` di `phpunit.xml` (**Saat ini terblokir migrasi `2026_12_09_035314`**) | Alternatif aman: database MySQL **terpisah khusus testing** (mis. `modern_bakery_testing`) atau perbaikan migrasi non-destruktif setelah disetujui |
| URL Uji Browser | `http://localhost:8000` (atau staging terisolasi) | Disarankan dijalankan terhubung ke DB testing terisolasi |
| Browser Automation | Playwright (Chromium — `1280x720` Desktop & `390x844` Mobile) | Belum terpasang di `myApp/QA/` |
| Storage File Uji | `Storage::fake('public')` (PHPUnit) / folder khusus saat uji browser | Jangan menghapus foto produk atau bukti transfer operasional |

---

## 4. Strategi Pengujian

Pengujian dipisahkan secara tegas antara **Pengujian Otomatis** dan **Pengujian Manual**, serta mencakup 8 jenis pengujian:

### 4.1 Pemisahan Otomatis vs Manual

| Jalur Pengujian | Cakupan Utama | Tool / Runner | Alasan Pemilihan |
|---|---|---|---|
| **Otomatis — Backend & HTTP (PHPUnit)** | Validasi form, status HTTP, RBAC semua role, transaksi DB (`lockForUpdate`), rollback & penghapusan file gagal, kalkulasi agregasi, proteksi hapus produk, regresi 500/403 | PHPUnit `^12.5.12` (`tests/Feature/`) | Cepat, deterministik, mendukung `Storage::fake('public')` dan isolasi database test |
| **Otomatis — Browser E2E (Playwright)** | Interaksi JS kasir (`sales/create`), live search produk, preview gambar JS, dialog `confirm()`, redirect & flash message di browser, responsivitas dasar, tangkapan screenshot bukti + log console/network | Playwright + Chromium (`QA/tests/*.spec.js`) | PHPUnit tidak mengeksekusi JavaScript DOM/CSS; Playwright memverifikasi perilaku browser nyata |
| **Manual / Exploratory** | Tampilan cetak struk (`@media print`), verifikasi gambar asli di tab baru (`admin.orders.proof`), tata letak responsif visual lintas breakpoint, kelayakan UX alur pembeli tanpa login | Browser Chrome + DevTools | Membutuhkan inspeksi visual manusia terhadap estetika cetak dan pengalaman pengguna |

### 4.2 Jenis Pengujian yang Diterapkan

- **Positive Testing:** Memastikan setiap fitur berjalan sukses dengan input dan hak akses yang valid.
- **Negative Testing:** Memastikan input kosong, format salah, nominal kurang, stok kurang, dan duplikasi ditolak dengan aman.
- **Boundary Testing:** Menguji nilai batas (`stok = 0`, `stok <= 5`, `jumlah = 0`, ukuran file tepat/melebihi `2048 KB`, panjang karakter `255` / `20`, tanggal awal = tanggal akhir).
- **Functional Testing:** Memverifikasi kesesuaian fungsi bisnis per halaman/endpoint.
- **Integration Testing:** Memverifikasi keterkaitan antar-modul (Pembeli Online → Admin Notifikasi → Stok Produk → Riwayat & Laporan Penjualan).
- **Security / RBAC Testing:** Memverifikasi autentikasi, pembatasan role (`guest`, `owner`, `admin`, `kasir`, `admin_kasir`), regenerasi session, dan proteksi CSRF.
- **Regression Testing:** Menguji ulang modul lama setelah penambahan fitur pesanan online serta mengonfirmasi seluruh bug temuan Audit Tahap 1.
- **UI Testing:** Memverifikasi komponen DOM, JavaScript client-side, error console/network, dan responsivitas layout.

---

## 5. Prioritas Pengujian

| Tingkat Prioritas | Kriteria Risiko | Modul yang Masuk Prioritas |
|---|---|---|
| **P0 — Critical** | Menghentikan alur inti transaksi, menyebabkan HTTP 500, merusak stok, atau membuka celah otorisasi | Autentikasi, RBAC, Checkout Online, Kasir Offline, Verifikasi/Penolakan Pembayaran, Regresi Crash Riwayat/Struk (`user_id = null`) |
| **P1 — High** | Fitur operasional penting gagal atau data laporan/navigasi salah | Manajemen Produk & Stok, Notifikasi Pesanan Online, Laporan Penjualan (filter admin & akurasi omzet), Manajemen Pengguna |
| **P2 — Medium** | Mengganggu alur sekunder/UX tetapi masih ada jalan lain atau sifatnya inkonsistensi informasi | Dashboard Admin/Owner, Profil Admin, Profil Toko, Konsistensi Kategori & Pesan Flash |
| **P3 — Low** | Masalah visual minor, tampilan cetak, atau responsivitas kosmetik | Landing Page responsif, CSS `@media print` struk, Empty state visual |

---

## 6. Kriteria Pass / Fail

Mengacu pada standar `SKILL-VIBE-CODE/QA`:

- **PASS:** Perilaku aktual aplikasi 100% sesuai dengan *Expected Result*, tidak ada error HTTP tak terduga (500), tidak ada error console JavaScript fatal, dan perubahan data/stok terverifikasi pada tampilan atau database testing.
- **FAIL:** Perilaku aktual menyimpang dari *Expected Result*, menghasilkan HTTP 500/403 yang tidak semestinya, kalkulasi salah, stok tidak konsisten, atau data gagal tersimpan/ditolak tidak sesuai validasi.
- **BLOCKED:** Pengujian tidak dapat dijalankan karena prasyarat lingkungan gagal (contoh saat ini: PHPUnit pada SQLite `:memory:` terblokir oleh sintaks `ALTER TABLE ... MODIFY` di migrasi `2026_12_09_035314`).
- **NOT TESTED (Belum Diuji):** Test case sudah direncanakan tetapi belum dieksekusi.
- **NEEDS REVIEW:** Perilaku aplikasi aktual perlu klarifikasi spesifikasi bisnis dari pemilik proyek (mis. apakah `Laporan Penjualan` seharusnya mengecualikan status `Dibatalkan`/`Menunggu`).

**Rumus Pass Rate (setelah eksekusi):**
$$\text{Pass Rate} = \frac{\text{PASS}}{\text{PASS} + \text{FAIL}} \times 100\%$$
*(Test case berstatus `BLOCKED` atau `NOT TESTED` tidak boleh dihitung sebagai `PASS`).*

---

## 7. Rencana Pengumpulan Bukti Screenshot

1. **Format & Direktori:** Format PNG resolusi aktual browser, disimpan di `myApp/QA/screenshots/` (dipisahkan per eksekusi).
2. **Konvensi Penamaan File:** `TC_ID_ROLE_FEATURE_STEPxx_STATUS.png`
   Contoh:
   - `TC-018_GUEST_CHECKOUT_STEP04_PASS.png`
   - `TC-062_ADMIN_SALES-HISTORY_STEP02_FAIL.png`
   - `TC-077_ADMIN_SALES-REPORT_STEP03_FAIL.png`
3. **Momen Pengambilan Bukti:** Kondisi awal halaman utama/form, langkah input penting, hasil sukses transaksi/verifikasi, validasi gagal/error 403/500, serta hasil penolakan pesanan.
4. **Keamanan Bukti:** Tidak menampilkan password asli, cookie/session token, atau kredensial `.env` pada screenshot maupun log.
5. **Catatan untuk Test PHPUnit:** Test backend murni ditandai `N/A — Bukti via Log Output PHPUnit` kecuali dipasangkan dengan uji browser Playwright.

---

## 8. Risiko dan Batasan Pengujian

1. **Blocker PHPUnit Saat Ini (Verified):** Eksekusi `php artisan test` menggunakan konfigurasi default `phpunit.xml` (`sqlite :memory:`) gagal pada **102 dari 104 test** akibat raw SQL MySQL `ALTER TABLE sales MODIFY` pada migrasi `2026_12_09_035314_add_online_order_fields_to_sales_table.php`. Pengujian otomatis PHPUnit tidak dapat dijalankan penuh sebelum migrasi atau konfigurasi DB testing terisolasi disesuaikan (dengan persetujuan pengguna).
2. **Perlindungan Database Operasional:** Database MySQL `modern_bakery_menganto` memuat data eksisting (termasuk 22 foto produk & 3 bukti transfer). Seluruh pengujian yang memodifikasi data wajib memakai database testing terisolasi (SQLite `:memory:` atau DB MySQL testing terpisah), bukan DB operasional.
3. **Playwright Belum Terpasang:** Di `myApp/QA/` belum tersedia `package.json`, `playwright.config.js`, maupun skrip `.spec.js`. Eksekusi E2E otomatis memerlukan instalasi Playwright terlebih dahulu atau dijalankan manual sampai Playwright disiapkan.
4. **Pengujian Tanpa Mengubah Kode:** Karena saat ini belum dilakukan perbaikan kode, sejumlah test case regresi (seperti `TC-051`, `TC-062`, `TC-077`, `TC-079`) diprediksi berpotensi menghasilkan **FAIL** saat dijalankan terhadap kode saat ini — status tetap harus dibuktikan saat eksekusi nanti, bukan diasumsikan sekarang.
5. **Perbedaan Dokumentasi QA Lama:** Dokumen lama `QA/reports/QA_Report.md` (24 November 2026) dibuat sebelum fitur pesanan online (`e8677ed`) dan tidak dapat dijadikan dasar klaim lulus untuk kondisi aplikasi saat ini.

---

## 9. Daftar Seluruh Test Case (93 Test Case — 16 Fitur)

> [!NOTE]
> Seluruh **Hasil Aktual** dikosongkan (`-`) dan **Status** ditetapkan sebagai **Belum Diuji** sesuai aturan Tahap Penyusunan Test Plan.

---

### Modul 1: Landing Page (4 Test Case)

#### `TC-001`
- **Nama fitur:** Landing Page
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, UI | P2 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan halaman utama `/` dapat diakses publik tanpa login dan menampilkan informasi utama Modern Bakery.
- **Kondisi awal (pre-condition):** Pengguna belum login (`guest`), server web berjalan.
- **Data pengujian:** URL `/`.
- **Langkah pengujian:**
  1. Buka URL `/` di browser/HTTP client tanpa cookie sesi.
  2. Periksa HTTP status code dan elemen utama (navbar, hero *Kelola Toko Roti Lebih Mudah*, tombol *Pesan Sekarang*, *Login Kasir*, seksi produk, fitur, tentang, footer).
  3. Periksa console browser dan network tab.
- **Hasil yang diharapkan:** Halaman tampil dengan HTTP 200 OK, seluruh seksi konten landing page tampil utuh, tidak ada JavaScript console error maupun failed resource.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-001_GUEST_LANDING_STEP02_STATUS.png` (Playwright); Log PHPUnit untuk HTTP test.

#### `TC-002`
- **Nama fitur:** Landing Page
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, UI | P1 | Otomatis (Playwright) | `guest`
- **Tujuan pengujian:** Memastikan tombol navigasi utama pada landing page mengarahkan pengguna ke halaman yang benar.
- **Kondisi awal (pre-condition):** Pengguna berada di halaman `/` sebagai `guest`.
- **Data pengujian:** Klik tombol *Pesan Sekarang* (`route('online.index')`) dan *Login Kasir* (`/login`).
- **Langkah pengujian:**
  1. Buka `/`.
  2. Klik tombol *Pesan Sekarang* dan verifikasi URL tujuan.
  3. Kembali ke `/`, lalu klik *Login Kasir* (navbar) dan *Masuk ke Sistem* / *Mulai Sekarang*, verifikasi URL tujuan.
- **Hasil yang diharapkan:** *Pesan Sekarang* mengarah ke `/pesan` (HTTP 200); *Login Kasir*, *Masuk ke Sistem*, dan *Mulai Sekarang* mengarah ke `/login` (HTTP 200).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-002_GUEST_LANDING-NAV_STEP02_STATUS.png`, `TC-002_GUEST_LANDING-NAV_STEP03_STATUS.png`.

#### `TC-003`
- **Nama fitur:** Landing Page
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, RBAC | P1 | Otomatis (PHPUnit) | `owner`, `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memastikan pengguna yang sudah login diarahkan otomatis dari `/` ke dashboard sesuai role-nya.
- **Kondisi awal (pre-condition):** Tersedia akun uji untuk masing-masing role `owner`, `admin`, `kasir`, dan `admin_kasir`.
- **Data pengujian:** Sesi terautentikasi untuk masing-masing dari 4 role.
- **Langkah pengujian:**
  1. Login / `actingAs` sebagai `owner`, kirim `GET /`.
  2. Ulangi untuk role `admin`, `kasir`, dan `admin_kasir`.
- **Hasil yang diharapkan:** `owner` di-redirect ke `/owner/dashboard`; sedangkan `admin`, `kasir`, dan `admin_kasir` di-redirect ke `/admin/dashboard`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test — bukti via output PHPUnit).

#### `TC-004`
- **Nama fitur:** Landing Page
- **Jenis / Prioritas / Mode / Aktor:** UI Testing | P3 | Manual (Browser DevTools) | `guest`
- **Tujuan pengujian:** Memastikan tata letak landing page tetap terbaca rapi tanpa horizontal overflow pada viewport desktop dan mobile.
- **Kondisi awal (pre-condition):** Halaman `/` dapat diakses.
- **Data pengujian:** Viewport `1280x720` (desktop), `768x1024` (tablet), `375x812` (mobile).
- **Langkah pengujian:**
  1. Buka `/` pada ketiga ukuran viewport menggunakan DevTools.
  2. Gulir dari atas ke footer dan cek keterbacaan teks, tombol *Pesan Sekarang*, serta akses menu login pada layar mobile (`<= 600px`, di mana `.nav-menu` tersembunyi).
- **Hasil yang diharapkan:** Tidak ada elemen terpotong atau overflow horizontal, dan tombol aksi utama (*Pesan Sekarang*, *Mulai Sekarang*) tetap dapat diakses di mobile.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-004_GUEST_LANDING-RESPONSIVE_STEP02_STATUS.png`.

---

### Modul 2: Katalog Pembeli Online (4 Test Case)

#### `TC-005`
- **Nama fitur:** Katalog Pembeli Online
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan pembeli dapat melihat katalog menu roti di `/pesan` tanpa harus login dan hanya produk berstok > 0 yang tampil.
- **Kondisi awal (pre-condition):** Terdapat minimal 1 produk dengan stok > 0 di database uji.
- **Data pengujian:** Produk `Roti Coklat` (harga `10000`, stok `15`).
- **Langkah pengujian:**
  1. Sebagai `guest`, akses `GET /pesan`.
  2. Periksa daftar produk yang tampil beserta nama, kategori, harga terformat, stok tersedia, dan form tombol *Tambah*.
- **Hasil yang diharapkan:** HTTP 200 OK tanpa redirect login; `Roti Coklat` tampil dengan harga `Rp10.000` dan stok `15`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-005_GUEST_CATALOG_STEP02_STATUS.png`.

#### `TC-006`
- **Nama fitur:** Katalog Pembeli Online
- **Jenis / Prioritas / Mode / Aktor:** Boundary, Functional | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan produk dengan stok `0` atau belum memiliki data stok tidak ditampilkan di katalog pembeli online.
- **Kondisi awal (pre-condition):** Database uji memiliki Produk A (stok `5`), Produk B (stok `0`), Produk C (tanpa record `stocks`).
- **Data pengujian:** Produk A, B, C.
- **Langkah pengujian:**
  1. Akses `GET /pesan` sebagai `guest`.
  2. Periksa isi response HTML.
- **Hasil yang diharapkan:** Hanya Produk A yang tampil; Produk B dan Produk C tidak muncul di halaman `/pesan`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test — bukti via output PHPUnit).

#### `TC-007`
- **Nama fitur:** Katalog Pembeli Online
- **Jenis / Prioritas / Mode / Aktor:** Boundary, UI Testing | P3 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan pesan empty state tampil dengan benar ketika tidak ada produk berstok > 0.
- **Kondisi awal (pre-condition):** Seluruh produk memiliki stok `0` atau tabel `products` kosong.
- **Data pengujian:** URL `/pesan`.
- **Langkah pengujian:**
  1. Akses `GET /pesan` sebagai `guest`.
- **Hasil yang diharapkan:** HTTP 200 OK dan tampil teks `"Belum Ada Produk Tersedia"`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (atau `TC-007_GUEST_CATALOG-EMPTY_STEP01_STATUS.png` jika diuji via browser).

#### `TC-008`
- **Nama fitur:** Katalog Pembeli Online
- **Jenis / Prioritas / Mode / Aktor:** Positive, UI Testing | P2 | Manual / Playwright | `guest`
- **Tujuan pengujian:** Memastikan foto produk dari `public/storage/products/` termuat dengan status 200 dan produk tanpa foto menampilkan ikon fallback `🥐`.
- **Kondisi awal (pre-condition):** Symlink `public/storage` aktif; tersedia 1 produk dengan foto valid dan 1 produk tanpa foto (`foto_produk = null`).
- **Data pengujian:** Halaman `/pesan`.
- **Langkah pengujian:**
  1. Buka `/pesan` di browser.
  2. Periksa tab Network untuk aset gambar dan tampilan visual kedua kartu produk.
- **Hasil yang diharapkan:** Gambar produk termuat (HTTP 200, `naturalWidth > 0`) dan produk tanpa foto menampilkan blok `.no-image` dengan ikon `🥐`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-008_GUEST_CATALOG-IMAGE_STEP02_STATUS.png`.

---

### Modul 3: Keranjang Belanja (7 Test Case)

#### `TC-009`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan pembeli dapat menambahkan produk berstok cukup ke keranjang session dan diarahkan ke `/keranjang`.
- **Kondisi awal (pre-condition):** Produk `Roti Keju` tersedia dengan stok `10` dan harga `12000`.
- **Data pengujian:** `product_id` = ID `Roti Keju`, `jumlah` = `2`.
- **Langkah pengujian:**
  1. Di `/pesan`, isi jumlah `2` pada `Roti Keju` dan submit ke `POST /keranjang/tambah`.
  2. Ikuti redirect ke `/keranjang`.
- **Hasil yang diharapkan:** Redirect ke `/keranjang` dengan flash sukses, item `Roti Keju × 2` tampil, subtotal `Rp24.000`, dan total `Rp24.000`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-009_GUEST_CART_STEP02_STATUS.png`.

#### `TC-010`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Positive, Boundary | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan penambahan ulang produk yang sama mengakumulasi jumlah di keranjang selama total tidak melebihi stok.
- **Kondisi awal (pre-condition):** Produk stok `5`; di session `online_cart` sudah ada produk tersebut sebanyak `2`.
- **Data pengujian:** `POST /keranjang/tambah` dengan `jumlah = 3`.
- **Langkah pengujian:**
  1. Tambahkan produk yang sama sebanyak `3` ke keranjang.
  2. Periksa session `online_cart` dan halaman `/keranjang`.
- **Hasil yang diharapkan:** Redirect ke `/keranjang`, jumlah item menjadi `5` (tepat batas maksimal stok).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-011`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan sistem menolak penambahan jika jumlah langsung atau akumulasi keranjang melebihi stok tersedia.
- **Kondisi awal (pre-condition):** Produk stok `5`; di session sudah ada `3` unit.
- **Data pengujian:** Kasus A: tambah `6` (kosongkan keranjang dulu); Kasus B: tambah `3` saat keranjang sudah berisi `3` (total `6 > 5`).
- **Langkah pengujian:**
  1. Kirim `POST /keranjang/tambah` untuk Kasus A.
  2. Kirim `POST /keranjang/tambah` untuk Kasus B.
- **Hasil yang diharapkan:** Keduanya ditolak dengan redirect back + session `error` (*melebihi stok tersedia*), dan jumlah keranjang tidak berubah melebihi stok.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-012`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Negative, Functional | P2 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan validasi input `POST /keranjang/tambah` menolak `product_id` tidak ada atau `jumlah <= 0` / non-integer.
- **Kondisi awal (pre-condition):** Produk valid tersedia.
- **Data pengujian:** `(product_id=99999, jumlah=1)`, `(product_id=valid, jumlah=0)`, `(product_id=valid, jumlah=-2)`.
- **Langkah pengujian:**
  1. Kirim masing-masing payload ke `POST /keranjang/tambah`.
- **Hasil yang diharapkan:** Validasi gagal dengan session error pada field `product_id` atau `jumlah`, session `online_cart` tetap bersih.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-013`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan pembeli dapat memperbarui jumlah produk di `/keranjang` dan total belanja dihitung ulang dengan benar.
- **Kondisi awal (pre-condition):** Di keranjang ada `Roti Keju` (`12000`, stok `10`) sebanyak `2`.
- **Data pengujian:** `PUT /keranjang/{id}` dengan `jumlah = 4`.
- **Langkah pengujian:**
  1. Buka `/keranjang`, ubah input jumlah menjadi `4`, klik *Perbarui*.
- **Hasil yang diharapkan:** Flash sukses `"Keranjang berhasil diperbarui."`, jumlah tampil `4`, subtotal & total menjadi `Rp48.000`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-013_GUEST_CART-UPDATE_STEP01_STATUS.png`.

#### `TC-014`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan update keranjang gagal jika jumlah melebihi stok atau produk tidak ada di keranjang.
- **Kondisi awal (pre-condition):** Produk A (stok `5`) ada di keranjang sejumlah `2`; Produk B (stok `5`) tidak ada di keranjang.
- **Data pengujian:** `PUT /keranjang/{A}` dengan `jumlah = 6`; `PUT /keranjang/{B}` dengan `jumlah = 1`.
- **Langkah pengujian:**
  1. Kirim kedua request `PUT`.
- **Hasil yang diharapkan:** Keduanya mengembalikan session `error` dan tidak mengubah isi `online_cart`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-015`
- **Nama fitur:** Keranjang Belanja
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, UI | P1 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan pembeli dapat menghapus produk dari keranjang dan melihat empty state saat seluruh item dihapus.
- **Kondisi awal (pre-condition):** Di keranjang terdapat 1 produk.
- **Data pengujian:** `DELETE /keranjang/{id}`.
- **Langkah pengujian:**
  1. Klik tombol *Hapus* pada item di `/keranjang`.
  2. Periksa tampilan halaman setelah redirect.
- **Hasil yang diharapkan:** Item terhapus dari session `online_cart`, flash `"Produk berhasil dihapus dari keranjang."` tampil, serta muncul empty state `"Keranjang Masih Kosong"` dengan tombol *Mulai Belanja*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-015_GUEST_CART-EMPTY_STEP02_STATUS.png`.

---

### Modul 4: Checkout dan Upload Bukti Transfer (8 Test Case)

#### `TC-016`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan halaman `/checkout` menampilkan ringkasan pesanan, total akurat, informasi rekening transfer, dan form data pelanggan.
- **Kondisi awal (pre-condition):** Keranjang session berisi minimal 1 produk valid (`Roti Coklat` × `2`).
- **Data pengujian:** `GET /checkout`.
- **Langkah pengujian:**
  1. Dari `/keranjang`, klik *Lanjut Checkout* menuju `/checkout`.
  2. Periksa ringkasan produk, total harga, detail rekening, dan input wajib form.
- **Hasil yang diharapkan:** HTTP 200 OK, ringkasan item dan total tampil sesuai keranjang, dan seluruh field form tersedia.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-016_GUEST_CHECKOUT-PAGE_STEP02_STATUS.png`.

#### `TC-017`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Negative, Functional | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan akses `GET /checkout` dan `POST /checkout` dengan keranjang kosong diarahkan kembali ke `/pesan` dengan pesan error.
- **Kondisi awal (pre-condition):** Session `online_cart` kosong.
- **Data pengujian:** `GET /checkout` dan `POST /checkout` dengan data pelanggan + gambar valid.
- **Langkah pengujian:**
  1. Akses `GET /checkout` tanpa isi keranjang.
  2. Kirim `POST /checkout` tanpa isi keranjang.
- **Hasil yang diharapkan:** Keduanya redirect ke `/pesan` (`online.index`) dengan session error `"Keranjang masih kosong."` dan tidak ada record baru di `sales`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-018`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration, Functional | P0 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan proses checkout lengkap menyimpan pesanan ke `sales` & `sale_details`, menyimpan file bukti transfer, mengurangi stok produk, dan mengosongkan keranjang.
- **Kondisi awal (pre-condition):** Produk `Roti Coklat` (`harga=10000`, `stok=10`) berada di `online_cart` dengan `jumlah=3`.
- **Data pengujian:** `nama_pelanggan="Budi Santoso"`, `no_telepon="081234567890"`, `alamat="Jl. Mawar No. 10"`, `catatan="Tanpa plastik"`, `bukti_transfer=bukti.jpg` (image valid < 2MB).
- **Langkah pengujian:**
  1. Isi form checkout dan unggah `bukti.jpg`.
  2. Submit ke `POST /checkout`.
  3. Periksa redirect, pesan sukses, tabel `sales`, `sale_details`, `stocks`, disk `public`, dan session `online_cart`.
- **Hasil yang diharapkan:** Redirect ke `/pesan` dengan pesan sukses; stok berkurang menjadi `7`; `sales` menyimpan `total=30000`; file bukti tersimpan di `storage/app/public/bukti-transfer/`; session `online_cart` kosong.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-018_GUEST_CHECKOUT_STEP02_STATUS.png`, `TC-018_GUEST_CHECKOUT_STEP03_STATUS.png`.

#### `TC-019`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan validasi menolak field wajib kosong serta batas maksimal panjang `nama_pelanggan` (>255) dan `no_telepon` (>20).
- **Kondisi awal (pre-condition):** Keranjang berisi 1 produk valid.
- **Data pengujian:** (a) Payload kosong `{}`; (b) `nama_pelanggan` 256 karakter; (c) `no_telepon` 21 digit.
- **Langkah pengujian:**
  1. Kirim `POST /checkout` untuk masing-masing data uji.
- **Hasil yang diharapkan:** Validasi gagal pada `nama_pelanggan`, `no_telepon`, `alamat`, dan `bukti_transfer` sesuai kasus; tidak ada transaksi tercipta dan stok tidak berubah.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-020`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary, Security | P1 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan upload bukti transfer menolak file non-gambar atau format terlarang serta ukuran melebihi 2MB (`2048 KB`).
- **Kondisi awal (pre-condition):** Keranjang berisi 1 produk valid.
- **Data pengujian:** (a) `bukti.pdf` (`application/pdf`); (b) `bukti.gif` (di luar `jpg,jpeg,png,webp`); (c) `bukti_besar.jpg` (`2049 KB`); (d) `bukti_batas.png` (`2048 KB` sebagai batas atas valid).
- **Langkah pengujian:**
  1. Kirim `POST /checkout` dengan masing-masing file uji.
- **Hasil yang diharapkan:** Kasus (a), (b), dan (c) ditolak dengan error pada `bukti_transfer` dan file tidak tersimpan; kasus (d) diterima.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-021`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Negative, Integration | P0 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan rollback DB transaction dan penghapusan file bukti transfer otomatis bila stok tiba-tiba kurang (atau produk dihapus) sebelum `POST /checkout`.
- **Kondisi awal (pre-condition):** Keranjang berisi Produk X sebanyak `5`; sebelum submit, stok Produk X diubah menjadi `2` (simulasi race condition dengan kasir/pembeli lain).
- **Data pengujian:** Data checkout valid + `bukti.png`.
- **Langkah pengujian:**
  1. Masukkan `5` unit ke keranjang.
  2. Turunkan stok di DB menjadi `2`.
  3. Kirim `POST /checkout`.
- **Hasil yang diharapkan:** Validasi gagal (`keranjang` error stok tidak mencukupi), tidak ada baris baru di `sales`/`sale_details`, stok tetap `2`, dan file `bukti.png` yang sempat terunggah otomatis terhapus dari storage `public`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-022`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** Integration, Functional | P0 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan seluruh kolom khusus pesanan online pada tabel `sales` terisi konsisten sesuai alur verifikasi admin.
- **Kondisi awal (pre-condition):** Checkout online berhasil dilakukan (`TC-018`).
- **Data pengujian:** Record `Sale` terbaru hasil `storeOrder()`.
- **Langkah pengujian:**
  1. Periksa record `sales` di database setelah checkout online.
- **Hasil yang diharapkan:** `user_id = null`, `metode_bayar = 'Transfer'`, `jenis_transaksi = 'online'`, `status = 'Menunggu'`, `status_pembayaran = 'Menunggu Verifikasi'`, serta kolom pelanggan & `bukti_transfer` terisi lengkap.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-023`
- **Nama fitur:** Checkout dan Upload Bukti Transfer
- **Jenis / Prioritas / Mode / Aktor:** UI Testing | P2 | Manual (Browser) | `guest`
- **Tujuan pengujian:** Memastikan tampilan form checkout, detail rekening manual, dan tombol submit tetap jelas serta responsif pada layar desktop dan mobile (serta memeriksa catatan temuan audit mengenai konfirmasi nomor pesanan).
- **Kondisi awal (pre-condition):** Keranjang berisi minimal 1 item; akses `/checkout`.
- **Data pengujian:** Viewport `1280x720` dan `390x844`.
- **Langkah pengujian:**
  1. Buka `/checkout` pada desktop dan mobile.
  2. Periksa informasi rekening (`SeaBank` / nomor rekening), keterbacaan ringkasan pesanan, dan respons tombol setelah submit.
- **Hasil yang diharapkan:** Tampilan rapi tanpa terpotong; catatan perilaku aktual pasca-submit (redirect ke `/pesan` tanpa nomor pesanan) terdokumentasi untuk evaluasi UX.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-023_GUEST_CHECKOUT-UI_STEP01_STATUS.png`.

---

### Modul 5: Login dan Logout (7 Test Case)

#### `TC-024`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `owner`, `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memastikan login dengan kredensial valid berhasil untuk seluruh 4 role yang diizinkan dan mengarahkan ke dashboard yang tepat.
- **Kondisi awal (pre-condition):** Akun valid tersedia untuk role `owner`, `admin`, `kasir`, dan `admin_kasir`.
- **Data pengujian:** `username` & `password` valid masing-masing role (menggunakan variabel env/fixture uji, tidak ditulis di laporan).
- **Langkah pengujian:**
  1. Buka `/login`.
  2. Masukkan kredensial masing-masing role dan klik *Masuk*.
  3. Verifikasi URL tujuan dan status autentikasi.
- **Hasil yang diharapkan:** `owner` masuk ke `/owner/dashboard`; `admin`, `kasir`, dan `admin_kasir` masuk ke `/admin/dashboard`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-024_OWNER_LOGIN_STEP03_STATUS.png`, `TC-024_ADMIN_LOGIN_STEP03_STATUS.png`.

#### `TC-025`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P2 | Otomatis (PHPUnit) | `owner`, `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memastikan pengguna yang sudah login tidak melihat form login saat mengakses `GET /login`, melainkan langsung dialihkan ke dashboard.
- **Kondisi awal (pre-condition):** Pengguna sudah terautentikasi.
- **Data pengujian:** `GET /login` oleh `owner` dan `kasir`.
- **Langkah pengujian:**
  1. Kirim `GET /login` dalam kondisi sudah login.
- **Hasil yang diharapkan:** Redirect ke `owner.dashboard` (`owner`) atau `admin.dashboard` (`admin`/`kasir`/`admin_kasir`).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-026`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Negative, Security | P0 | Otomatis (PHPUnit + Playwright) | `guest`
- **Tujuan pengujian:** Memastikan login dengan password salah atau username tidak terdaftar ditolak dengan pesan error umum tanpa membocorkan informasi akun.
- **Kondisi awal (pre-condition):** Pengguna berada di `/login`.
- **Data pengujian:** (a) username valid + password salah; (b) username tidak ada + password sembarang.
- **Langkah pengujian:**
  1. Submit form `/login` dengan data salah.
  2. Periksa pesan error dan status autentikasi.
- **Hasil yang diharapkan:** Tetap di `/login`, tampil pesan `"Username atau password salah."`, pengguna tetap `guest`, dan input `username` dipertahankan (`old('username')`) sedangkan password kosong.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-026_GUEST_LOGIN-FAIL_STEP02_STATUS.png`.

#### `TC-027`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Negative, Functional | P2 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan validasi backend menolak request login dengan field `username` atau `password` kosong.
- **Kondisi awal (pre-condition):** Pengguna tidak terautentikasi.
- **Data pengujian:** `{username: "", password: ""}`.
- **Langkah pengujian:**
  1. Kirim `POST /login` dengan payload kosong.
- **Hasil yang diharapkan:** Session memiliki error untuk `username` dan `password`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-028`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Negative, Security | P1 | Otomatis (PHPUnit) | User ber-role tidak dikenali
- **Tujuan pengujian:** Memastikan jika terdapat record user dengan `role` di luar `['owner', 'admin', 'kasir', 'admin_kasir']`, login ditolak dan sesi langsung di-logout serta di-invalidate.
- **Kondisi awal (pre-condition):** Akun uji dengan `role = 'guest_invalid'`.
- **Data pengujian:** Kredensial akun uji tersebut.
- **Langkah pengujian:**
  1. Kirim `POST /login` dengan akun ber-role tidak dikenali.
- **Hasil yang diharapkan:** Redirect ke `/login` dengan error `"Role akun tidak dikenali."` dan status user kembali `guest` (`assertGuest()`).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-029`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Security, Integration | P1 | Otomatis (PHPUnit) | `owner` / `admin`
- **Tujuan pengujian:** Memastikan session ID diregenerasi setelah login berhasil untuk mencegah *session fixation*.
- **Kondisi awal (pre-condition):** Sesi awal `guest` telah terbentuk.
- **Data pengujian:** Login valid pada `POST /login`.
- **Langkah pengujian:**
  1. Catat session ID sebelum login (`session()->getId()`).
  2. Lakukan `POST /login` valid.
  3. Bandingkan session ID sesudah login.
- **Hasil yang diharapkan:** Session ID setelah login berbeda dengan session ID sebelum login.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-030`
- **Nama fitur:** Login dan Logout
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, Security | P0 | Otomatis (PHPUnit + Playwright) | `owner`, `admin_kasir`
- **Tujuan pengujian:** Memastikan tombol *Keluar* (`POST /logout`) mengakhiri sesi, meregenerasi CSRF token, dan mencegah akses kembali ke halaman terproteksi.
- **Kondisi awal (pre-condition):** Pengguna login di dashboard.
- **Data pengujian:** Klik *Keluar* (`POST /logout`).
- **Langkah pengujian:**
  1. Klik tombol *Keluar*.
  2. Verifikasi redirect ke `/login`.
  3. Coba akses `/admin/dashboard` atau `/owner/dashboard` setelah logout.
- **Hasil yang diharapkan:** Pengguna diarahkan ke `/login`, status menjadi `guest`, dan akses ulang ke dashboard ditolak menuju `/login`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-030_ADMIN_LOGOUT_STEP02_STATUS.png`.

---

### Modul 6: Role-Based Access Control / RBAC (6 Test Case)

#### `TC-031`
- **Nama fitur:** Role-Based Access Control (RBAC)
- **Jenis / Prioritas / Mode / Aktor:** Security / RBAC, Negative | P0 | Otomatis (PHPUnit) | `guest`
- **Tujuan pengujian:** Memastikan `guest` tidak dapat mengakses seluruh route terproteksi `/admin/*`, `/owner/*`, maupun `POST /logout`.
- **Kondisi awal (pre-condition):** Status pengguna `guest` (belum login).
- **Data pengujian:** Seluruh endpoint GET/POST/PUT/DELETE di grup `admin.*` dan `owner.*`.
- **Langkah pengujian:**
  1. Kirim HTTP request tanpa autentikasi ke seluruh endpoint `/admin/*` (dashboard, profil, produk, kasir, penjualan, pesanan-online, laporan) dan `/owner/*` (dashboard, profil-toko, users, laporan).
- **Hasil yang diharapkan:** Seluruh permintaan diarahkan ke `/login` (`302 Redirect` ke `route('login')`).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-032`
- **Nama fitur:** Role-Based Access Control (RBAC)
- **Jenis / Prioritas / Mode / Aktor:** Security / RBAC, Negative | P0 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan role `owner` ditolak (`403 Forbidden`) saat mengakses seluruh route panel Admin/Kasir (`/admin/*`).
- **Kondisi awal (pre-condition):** Pengguna login sebagai `owner`.
- **Data pengujian:** `/admin/dashboard`, `/admin/profil`, `/admin/produk`, `/admin/kasir`, `/admin/penjualan`, `/admin/pesanan-online`, `POST /admin/pesanan-online/{id}/verifikasi`, `POST /admin/pesanan-online/{id}/tolak`, `/admin/laporan-penjualan`.
- **Langkah pengujian:**
  1. Sebagai `owner`, kirim request ke seluruh endpoint `/admin/*` di atas.
- **Hasil yang diharapkan:** Seluruh endpoint mengembalikan HTTP `403 Forbidden` tanpa mengubah data apa pun.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-033`
- **Nama fitur:** Role-Based Access Control (RBAC)
- **Jenis / Prioritas / Mode / Aktor:** Positive, Security / RBAC | P0 | Otomatis (PHPUnit) | `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memastikan ketiga varian role (`admin`, `kasir`, `admin_kasir`) sama-sama diizinkan mengakses endpoint grup `role:admin_kasir` sesuai implementasi `RoleMiddleware`.
- **Kondisi awal (pre-condition):** Tiga akun terpisah dengan role masing-masing `admin`, `kasir`, dan `admin_kasir`.
- **Data pengujian:** `/admin/dashboard`, `/admin/produk`, `/admin/kasir`, `/admin/penjualan`, `/admin/pesanan-online`, `/admin/laporan-penjualan`, `/admin/profil`.
- **Langkah pengujian:**
  1. Uji akses ke seluruh endpoint di atas untuk masing-masing akun (`admin`, `kasir`, `admin_kasir`).
- **Hasil yang diharapkan:** Ketiga role menerima HTTP `200 OK` pada seluruh halaman read endpoint tersebut.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-034`
- **Nama fitur:** Role-Based Access Control (RBAC)
- **Jenis / Prioritas / Mode / Aktor:** Security / RBAC, Negative | P0 | Otomatis (PHPUnit) | `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memastikan role `admin`, `kasir`, dan `admin_kasir` ditolak (`403 Forbidden`) saat mengakses seluruh route panel Owner (`/owner/*`).
- **Kondisi awal (pre-condition):** Akun dengan role `admin`, `kasir`, dan `admin_kasir`.
- **Data pengujian:** `/owner/dashboard`, `/owner/profil-toko`, `PUT /owner/profil-toko`, `/owner/users`, `POST /owner/users`, `/owner/laporan-penjualan`.
- **Langkah pengujian:**
  1. Untuk masing-masing role (`admin`, `kasir`, `admin_kasir`), kirim request ke seluruh endpoint `/owner/*`.
- **Hasil yang diharapkan:** Seluruh permintaan mengembalikan HTTP `403 Forbidden`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-035`
- **Nama fitur:** Role-Based Access Control (RBAC)
- **Jenis / Prioritas / Mode / Aktor:** Security, Negative | P1 | Otomatis (PHPUnit) | `guest`, `admin`, `owner`
- **Tujuan pengujian:** Memastikan proteksi CSRF aktif pada route mutasi (checkout online, tambah keranjang, kasir store, verifikasi/tolak pesanan, CRUD user).
- **Kondisi awal (pre-condition):** Middleware CSRF Laravel aktif (non-disabled).
- **Data pengujian:** Request `POST` tanpa `_token` menggunakan HTTP client tanpa `WithoutMiddleware`.
- **Langkah pengujian:**
  1. Kirim `POST /keranjang/tambah` dan `POST /login` tanpa token CSRF yang valid.
- **Hasil yang diharapkan:** Server menolak dengan HTTP `419 Page Expired`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-036`
- **Nama fitur:** Role-Based Access Control (RBAC)
- **Jenis / Prioritas / Mode / Aktor:** Security, UI Testing, Regression | P1 | Otomatis (Playwright) / Manual | `admin`, `kasir`, `owner`
- **Tujuan pengujian:** Memastikan visibilitas menu UI konsisten dengan otorisasi backend (secara khusus memverifikasi temuan audit pada `products/create.blade.php` yang menampilkan tautan `owner.*` di sidebar admin).
- **Kondisi awal (pre-condition):** Login sebagai `admin` atau `kasir`.
- **Data pengujian:** Halaman `/admin/dashboard`, `/admin/produk`, `/admin/produk/create`.
- **Langkah pengujian:**
  1. Periksa seluruh tautan di sidebar pada setiap halaman admin.
  2. Klik tautan menu yang tersedia.
- **Hasil yang diharapkan:** Seluruh menu pada sidebar admin seharusnya hanya mengarah ke route `/admin/*` yang diizinkan dan tidak menghasilkan `403 Forbidden` (catatan: pada kode sebelum perbaikan, sidebar `/admin/produk/create` mengarah ke `owner.*` → berpotensi FAIL).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-036_ADMIN_RBAC-SIDEBAR_STEP02_STATUS.png`.

---

### Modul 7: Dashboard Admin (4 Test Case)

#### `TC-037`
- **Nama fitur:** Dashboard Admin
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration, Functional | P1 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan 4 kartu statistik di `/admin/dashboard` menampilkan angka yang akurat dari database (Pendapatan Hari Ini hanya `status='Selesai'`, Transaksi Hari Ini, Jumlah Produk, Stok Menipis `<= 5`).
- **Kondisi awal (pre-condition):** Data uji memiliki 1 transaksi `Selesai` hari ini (`50000`), 1 transaksi `Menunggu` hari ini (`20000`), 1 produk stok `3`, 1 produk stok `20`.
- **Data pengujian:** Halaman `/admin/dashboard`.
- **Langkah pengujian:**
  1. Login sebagai admin/kasir dan buka `/admin/dashboard`.
  2. Periksa angka pada 4 kartu statistik.
- **Hasil yang diharapkan:** Pendapatan Hari Ini `Rp 50.000`, Jumlah Produk `2`, Stok Menipis `1`. *(Catatan temuan audit: card "Transaksi Hari Ini" akan menampilkan `2` karena menghitung semua status — perlu dicatat apakah sesuai ekspektasi atau discrepancy).*
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-037_ADMIN_DASHBOARD_STEP02_STATUS.png`.

#### `TC-038`
- **Nama fitur:** Dashboard Admin
- **Jenis / Prioritas / Mode / Aktor:** Regression, Integration | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan tabel *Riwayat Penjualan Terbaru* (maksimal 5 transaksi) dan panel *Produk Bakery* (maksimal 4 produk) tidak error saat ada transaksi pesanan online (`user_id = null`) atau produk tanpa stok/foto.
- **Kondisi awal (pre-condition):** Terdapat 6 transaksi (termasuk pesanan online dengan `user_id = null`) dan 5 produk (termasuk tanpa foto).
- **Data pengujian:** `GET /admin/dashboard`.
- **Langkah pengujian:**
  1. Buka `/admin/dashboard` sebagai admin/kasir.
  2. Periksa jumlah baris tabel riwayat, label status (`Selesai`, `Menunggu`, `Dibatalkan`), serta label kolom Kasir.
- **Hasil yang diharapkan:** HTTP 200 OK tanpa error null; tampil tepat 5 transaksi terbaru & 4 produk. *(Catatan audit: kolom Kasir saat `user_id = null` saat ini tampil `'Kasir'`, bukan `'Pelanggan Online'` — dicatat sebagai observasi).*
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (atau `TC-038_ADMIN_DASHBOARD-TABLE_STEP02_STATUS.png` jika via browser).

#### `TC-039`
- **Nama fitur:** Dashboard Admin
- **Jenis / Prioritas / Mode / Aktor:** Positive, UI Testing | P2 | Otomatis (Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan seluruh 7 menu sidebar dan tautan *Lihat Semua Produk* / *Lihat Semua Transaksi* di Dashboard Admin aktif dan mengarah ke halaman tanpa error.
- **Kondisi awal (pre-condition):** Login sebagai admin/kasir di `/admin/dashboard`.
- **Data pengujian:** Semua link di sidebar (`Dashboard`, `Data Produk`, `Kasir Offline`, `Riwayat Penjualan`, `Notifikasi Pesanan Online`, `Laporan Penjualan`, `Profil Saya`).
- **Langkah pengujian:**
  1. Klik setiap link sidebar secara berurutan dari Dashboard Admin dan pastikan halaman terbuka dengan HTTP 200.
- **Hasil yang diharapkan:** Seluruh 7 halaman tujuan terbuka dengan HTTP 200 tanpa 404/403/500.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-039_ADMIN_SIDEBAR-NAV_STEP01_STATUS.png`.

#### `TC-040`
- **Nama fitur:** Dashboard Admin
- **Jenis / Prioritas / Mode / Aktor:** UI Testing | P3 | Manual (Browser DevTools) | `admin_kasir`
- **Tujuan pengujian:** Memastikan sidebar berubah menjadi horizontal scroll yang dapat diklik dan grid statistik menjadi 2 atau 1 kolom di layar tablet/mobile (`650px` dan `375px`).
- **Kondisi awal (pre-condition):** Login sebagai admin/kasir di `/admin/dashboard`.
- **Data pengujian:** Viewport `650x900` dan `375x812`.
- **Langkah pengujian:**
  1. Ubah viewport ke `650x900` dan `375x812`.
  2. Uji scroll menu sidebar, keterbacaan angka pendapatan, dan scroll horizontal tabel riwayat.
- **Hasil yang diharapkan:** Tidak ada teks kartu menabrak batas kartu dan seluruh menu tetap dapat diklik.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-040_ADMIN_DASHBOARD-MOBILE_STEP02_STATUS.png`.

---

### Modul 8: Profil Admin / Kasir (3 Test Case)

#### `TC-041`
- **Nama fitur:** Profil Admin / Kasir
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P2 | Otomatis (PHPUnit + Playwright) | `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman `/admin/profil` menampilkan `nama`, `username`, dan `role` sesuai akun yang sedang login.
- **Kondisi awal (pre-condition):** Login sebagai akun `kasir` atau `admin_kasir`.
- **Data pengujian:** `GET /admin/profil`.
- **Langkah pengujian:**
  1. Klik menu *Profil Saya* atau akses `/admin/profil`.
  2. Cocokkan teks `Nama`, `Username`, dan `Role` dengan data akun login.
- **Hasil yang diharapkan:** HTTP 200 OK, informasi nama, username, dan role tampil akurat.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-041_KASIR_PROFILE_STEP02_STATUS.png`.

#### `TC-042`
- **Nama fitur:** Profil Admin / Kasir
- **Jenis / Prioritas / Mode / Aktor:** Positive, UI Testing | P3 | Otomatis (Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan tombol *Kembali ke Dashboard* pada `/admin/profil` mengarahkan pengguna kembali ke `/admin/dashboard`.
- **Kondisi awal (pre-condition):** Pengguna berada di `/admin/profil`.
- **Data pengujian:** Klik tautan *Kembali ke Dashboard*.
- **Langkah pengujian:**
  1. Klik tombol *Kembali ke Dashboard*.
- **Hasil yang diharapkan:** Browser berpindah ke `/admin/dashboard` dengan status 200 OK.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-042_ADMIN_PROFILE-BACK_STEP01_STATUS.png`.

#### `TC-043`
- **Nama fitur:** Profil Admin / Kasir
- **Jenis / Prioritas / Mode / Aktor:** Security / RBAC, Negative | P1 | Otomatis (PHPUnit) | `guest`, `owner`
- **Tujuan pengujian:** Memastikan `guest` diarahkan ke login dan `owner` ditolak (403) saat mengakses `/admin/profil`.
- **Kondisi awal (pre-condition):** Sesi `guest` dan sesi `owner`.
- **Data pengujian:** `GET /admin/profil`.
- **Langkah pengujian:**
  1. Akses `/admin/profil` sebagai `guest`.
  2. Akses `/admin/profil` sebagai `owner`.
- **Hasil yang diharapkan:** `guest` redirect ke `/login`; `owner` mendapat HTTP `403 Forbidden`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

---

### Modul 9: Manajemen Produk (9 Test Case)

#### `TC-044`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman `/admin/produk` menampilkan daftar produk, foto, harga, kategori, badge stok (Normal/Menipis/Habis), dan 3 kartu statistik yang akurat.
- **Kondisi awal (pre-condition):** Login sebagai admin/kasir; ada minimal 3 produk (stok > 5, stok `<= 5`, stok `0`).
- **Data pengujian:** `GET /admin/produk`.
- **Langkah pengujian:**
  1. Buka `/admin/produk`.
  2. Cocokkan jumlah total produk, total unit stok, dan jumlah stok habis pada statistik dengan isi tabel.
- **Hasil yang diharapkan:** HTTP 200 OK; seluruh angka statistik, badge warna stok, dan tombol aksi (*Detail*, *Edit*, *Hapus*) tampil akurat.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-044_ADMIN_PRODUCTS-LIST_STEP02_STATUS.png`.

#### `TC-045`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration, Functional | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan admin berhasil menambah produk baru dengan foto valid dan stok awal sehingga data `products`, `stocks`, dan file foto tersimpan atomik.
- **Kondisi awal (pre-condition):** Login sebagai admin/kasir.
- **Data pengujian:** `nama_produk="Baguette"`, `kategori="Roti"`, `harga=22000`, `deskripsi="Roti Prancis"`, `foto_produk=baguette.jpg`, `jumlah_stok=15`, `satuan="pcs"`, `keterangan_stok="Batch pagi"`.
- **Langkah pengujian:**
  1. Buka `/admin/produk/create`, isi seluruh form dan unggah `baguette.jpg`.
  2. Klik *Simpan Produk* (`POST /admin/produk`).
  3. Verifikasi database dan storage `public/products/`.
- **Hasil yang diharapkan:** Redirect ke `/admin/produk` dengan pesan sukses; baris di `products` dan `stocks` terbentuk sesuai input; file foto tersimpan.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-045_ADMIN_PRODUCTS-CREATE_STEP02_STATUS.png`, `TC-045_ADMIN_PRODUCTS-CREATE_STEP03_STATUS.png`.

#### `TC-046`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan validasi tambah/edit produk menolak input tidak valid dan tidak meninggalkan file foto yatim di storage jika transaksi gagal.
- **Kondisi awal (pre-condition):** Login sebagai admin/kasir.
- **Data pengujian:** (a) `nama_produk` kosong; (b) `kategori` kosong; (c) `harga = -1`; (d) `jumlah_stok = -1`; (e) `satuan` kosong; (f) `foto_produk = file.pdf` atau gambar `2049 KB`.
- **Langkah pengujian:**
  1. Kirim `POST /admin/produk` untuk setiap skenario invalid.
- **Hasil yang diharapkan:** Masing-masing mengembalikan error validasi pada field terkait; tidak ada data produk/stok atau file foto tersimpan.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-047`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Positive, Boundary, Regression | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman detail `/admin/produk/{id}` menampilkan data lengkap, status stok (`Tersedia`, `Stok Menipis`, `Habis`), menyembunyikan tombol hapus jika sudah ada transaksi, dan mengembalikan 404 untuk ID tidak ada.
- **Kondisi awal (pre-condition):** Tersedia produk belum terjual, produk sudah ada di `sale_details`, produk stok `3`, dan produk stok `0`.
- **Data pengujian:** `GET /admin/produk/{id}` dan `/admin/produk/99999`.
- **Langkah pengujian:**
  1. Akses halaman detail untuk keempat kondisi produk di atas.
  2. Akses `/admin/produk/99999`.
- **Hasil yang diharapkan:** Semua kondisi produk tampil dengan label/tombol yang tepat (tombol *Hapus Produk* hilang bila ada di `sale_details`), dan ID tidak ada mengembalikan `404`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-048`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan edit produk memperbarui info produk & stok (`updateOrCreate`), mengganti foto dengan yang baru, serta menghapus foto lama dari storage.
- **Kondisi awal (pre-condition):** Produk memiliki `foto_produk = products/lama.jpg` dan stok `10`.
- **Data pengujian:** `PUT /admin/produk/{id}` dengan nama baru, `harga=25000`, `jumlah_stok=40`, `satuan="box"`, dan `foto_produk=baru.png`.
- **Langkah pengujian:**
  1. Buka `/admin/produk/{id}/edit`, ubah data dan pilih `baru.png`, klik *Simpan Perubahan*.
  2. Cek database dan disk `public`.
- **Hasil yang diharapkan:** Data produk dan stok terupdate; `products/baru.png` tersimpan; `products/lama.jpg` terhapus dari storage `public`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-048_ADMIN_PRODUCTS-EDIT_STEP02_STATUS.png`.

#### `TC-049`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan produk yang belum pernah dipakai dalam transaksi dapat dihapus beserta data stok dan file fotonya.
- **Kondisi awal (pre-condition):** Produk tidak memiliki relasi di `sale_details`, memiliki record `stocks` dan file foto.
- **Data pengujian:** `DELETE /admin/produk/{id}`.
- **Langkah pengujian:**
  1. Kirim `DELETE /admin/produk/{id}`.
- **Hasil yang diharapkan:** Redirect ke `/admin/produk` dengan flash sukses; record `products` & `stocks` terhapus; file foto di storage terhapus.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-050`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Negative, Integration | P0 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan produk yang sudah pernah tercatat dalam `sale_details` (baik transaksi offline maupun online) ditolak penghapusannya demi menjaga integritas riwayat penjualan.
- **Kondisi awal (pre-condition):** Produk memiliki minimal 1 record di `sale_details`.
- **Data pengujian:** `DELETE /admin/produk/{id}`.
- **Langkah pengujian:**
  1. Kirim `DELETE /admin/produk/{id}`.
- **Hasil yang diharapkan:** Redirect ke `/admin/produk` dengan flash error `"Produk tidak dapat dihapus karena sudah pernah digunakan dalam transaksi."`, dan data produk serta stok tetap utuh.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-051`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Regression, UI Testing | P1 | Otomatis (Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memverifikasi regresi bug Audit Tahap 1 pada halaman `/admin/produk/create` di mana sidebar memuat tautan ke `owner.reports`, `owner.profile`, `owner.users` dan tidak memiliki tautan `Notifikasi Pesanan Online`.
- **Kondisi awal (pre-condition):** Login sebagai `admin` atau `kasir`.
- **Data pengujian:** Halaman `/admin/produk/create`.
- **Langkah pengujian:**
  1. Buka `/admin/produk/create`.
  2. Periksa seluruh link sidebar (`href`) dan klik link *Laporan Penjualan*, *Profil Toko*, atau *Manajemen Pengguna* di sidebar.
- **Hasil yang diharapkan:** Sidebar pada halaman admin harus mengarah ke route `/admin/*` yang valid dan tidak memicu `403 Forbidden` *(pada kode saat ini diprediksi FAIL sampai bug diperbaiki)*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-051_ADMIN_PRODUCTS-CREATE-SIDEBAR_STEP02_STATUS.png`.

#### `TC-052`
- **Nama fitur:** Manajemen Produk
- **Jenis / Prioritas / Mode / Aktor:** Regression, UI Testing | P2 | Otomatis (Playwright) / Manual | `admin_kasir`
- **Tujuan pengujian:** Memverifikasi konsistensi dropdown kategori pada form edit produk (khususnya produk berkategori `Lainnya`) serta fungsi JS pratinjau gambar pada form tambah/edit produk.
- **Kondisi awal (pre-condition):** Terdapat produk berkategori `Lainnya`.
- **Data pengujian:** Buka `/admin/produk/{id}/edit` dan pilih file gambar pada input file.
- **Langkah pengujian:**
  1. Buka halaman edit produk berkategori `Lainnya`, periksa nilai terpilih pada `<select id="kategori">`.
  2. Pilih file gambar baru dan amati elemen `#previewFoto` / `#photoPreview`.
  3. Di `/admin/produk/create`, coba pilih file non-gambar untuk menguji alert JS.
- **Hasil yang diharapkan:** Pratinjau gambar muncul seketika dan file non-gambar ditolak di UI; dropdown kategori pada halaman edit seharusnya mendukung kategori `Lainnya` *(catatan audit: opsi `Lainnya` saat ini tidak ada di `edit.blade.php` — diprediksi FAIL untuk kategori `Lainnya`)*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-052_ADMIN_PRODUCTS-EDIT-CATEGORY_STEP01_STATUS.png`.

---

### Modul 10: Transaksi Kasir Offline (8 Test Case)

#### `TC-053`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Positive, UI Testing | P1 | Otomatis (Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman `/admin/kasir` menampilkan katalog produk, fitur pencarian real-time JS bekerja, dan produk berstok `0` tombolnya nonaktif (`Stok Habis`).
- **Kondisi awal (pre-condition):** Tersedia minimal 2 produk dengan stok > 0 dan 1 produk stok `0`.
- **Data pengujian:** Kata kunci pencarian nama produk & kategori.
- **Langkah pengujian:**
  1. Buka `/admin/kasir`.
  2. Ketik nama produk pada `#productSearch`, lalu ketik kata acak yang tidak cocok.
  3. Periksa tombol pada produk berstok `0`.
- **Hasil yang diharapkan:** Filter menampilkan kartu yang cocok, menampilkan `#noProducts` jika tidak ada kecocokan, dan tombol produk stok `0` berstatus `disabled`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-053_KASIR_POS-SEARCH_STEP02_STATUS.png`.

#### `TC-054`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration, Functional | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan transaksi kasir dengan metode `Cash` menghitung total & kembalian dengan benar, mengurangi stok, menyimpan `Sale` + `SaleDetail`, dan redirect ke halaman struk.
- **Kondisi awal (pre-condition):** Login sebagai kasir/admin; Produk A (`harga=15000`, `stok=20`).
- **Data pengujian:** `product_id=[A]`, `jumlah=[3]`, `metode_bayar="Cash"`, `jumlah_bayar=50000`.
- **Langkah pengujian:**
  1. Tambahkan Produk A 3x ke keranjang kasir.
  2. Pilih `Cash`, masukkan `50000`, klik *PROSES PEMBAYARAN*.
  3. Periksa halaman struk, database `sales`, `sale_details`, dan `stocks`.
- **Hasil yang diharapkan:** Redirect ke `/admin/penjualan/{id}/struk` menampilkan Total `Rp 45.000`, Bayar `Rp 50.000`, Kembalian `Rp 5.000`; stok Produk A menjadi `17`; `status='Selesai'`, `jenis_transaksi='offline'`, `status_pembayaran='Terverifikasi'`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-054_KASIR_POS-CASH_STEP03_STATUS.png`.

#### `TC-055`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan transaksi dengan metode `QRIS` dan `Transfer` mengunci input `jumlah_bayar` (read-only di UI) dan mencatat nominal sama dengan total tanpa kembalian.
- **Kondisi awal (pre-condition):** Login sebagai kasir/admin; Produk A (`harga=15000`, `stok=10`).
- **Data pengujian:** Kasus A: `metode_bayar="QRIS"`, `jumlah=[2]`; Kasus B: `metode_bayar="Transfer"`, `jumlah=[1]`.
- **Langkah pengujian:**
  1. Pilih produk, ubah metode bayar ke `QRIS`, periksa state `readOnly` pada `#jumlah_bayar` dan kembalian `Rp 0`.
  2. Proses pembayaran dan ulangi untuk `Transfer`.
- **Hasil yang diharapkan:** Kedua transaksi tersimpan dengan `status='Selesai'`, stok berkurang sesuai jumlah, dan di struk nominal Bayar = Total dan Kembalian = `Rp 0`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-055_KASIR_POS-QRIS_STEP01_STATUS.png`.

#### `TC-056`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Boundary, Functional | P2 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan item dengan `jumlah = 0` dalam payload array `POST /admin/kasir` diabaikan tanpa error dan tanpa mengurangi stok item tersebut.
- **Kondisi awal (pre-condition):** Produk 1 (`harga=15000`, `stok=10`) dan Produk 2 (`harga=8000`, `stok=10`).
- **Data pengujian:** `product_id=[1, 2]`, `jumlah=[2, 0]`, `metode_bayar="Cash"`, `jumlah_bayar=50000`.
- **Langkah pengujian:**
  1. Kirim `POST /admin/kasir` dengan payload di atas.
- **Hasil yang diharapkan:** Transaksi berhasil, `total = 30000`, hanya Produk 1 yang tercatat di `sale_details`, stok Produk 2 tetap `10`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-057`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Negative, Functional | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan transaksi ditolak jika keranjang kosong, `product_id` tidak ada, semua item berjumlah `0`, `metode_bayar` tidak valid, atau `jumlah_bayar` kosong.
- **Kondisi awal (pre-condition):** Login sebagai kasir/admin.
- **Data pengujian:** (a) `product_id=[]`; (b) `product_id=[99999]`; (c) `jumlah=[0]`; (d) `metode_bayar="Debit"`; (e) tanpa `jumlah_bayar`.
- **Langkah pengujian:**
  1. Kirim `POST /admin/kasir` untuk kelima payload invalid.
- **Hasil yang diharapkan:** Seluruhnya gagal validasi / mengembalikan error dan tidak membuat baris di `sales`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-058`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan transaksi metode `Cash` ditolak baik di sisi client (alert JS) maupun sisi server (`errors('transaksi')`) jika `jumlah_bayar < total` (mis. kurang Rp1).
- **Kondisi awal (pre-condition):** Produk harga `15000`, qty `2` (total `30000`).
- **Data pengujian:** `metode_bayar="Cash"`, `jumlah_bayar=29999`.
- **Langkah pengujian:**
  1. Di browser: coba submit form dengan uang `29999`.
  2. Via HTTP test: bypass JS dan kirim langsung `POST /admin/kasir` dengan `jumlah_bayar=29999`.
- **Hasil yang diharapkan:** Di browser muncul alert `"Uang pembayaran masih kurang."`; di backend mengembalikan error `'transaksi'` = `"Uang pembayaran kurang."` dan stok tidak berubah.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-058_KASIR_POS-UNDERPAY_STEP01_STATUS.png`.

#### `TC-059`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary, Integration | P0 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan transaksi gagal dan DB rollback penuh apabila stok salah satu produk tidak mencukupi (termasuk transaksi multi-item di mana item pertama cukup dan item kedua kurang).
- **Kondisi awal (pre-condition):** Produk 1 stok `10`, Produk 2 stok `2`.
- **Data pengujian:** `product_id=[1, 2]`, `jumlah=[2, 5]`, `metode_bayar="Cash"`, `jumlah_bayar=200000`.
- **Langkah pengujian:**
  1. Kirim `POST /admin/kasir`.
- **Hasil yang diharapkan:** Error `'transaksi'` tampil, tidak ada `Sale` tersimpan, dan stok Produk 1 tetap `10` (ikut di-rollback).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-060`
- **Nama fitur:** Transaksi Kasir Offline
- **Jenis / Prioritas / Mode / Aktor:** UI Testing | P2 | Otomatis (Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan seluruh tombol kendali keranjang JS (`+ Tambah`, `−`, `+` hingga batas stok, `Hapus`) berfungsi dan memperbarui subtotal, total, serta kembalian secara sinkron.
- **Kondisi awal (pre-condition):** Login di `/admin/kasir`; Produk stok `2`.
- **Data pengujian:** Interaksi klik UI keranjang.
- **Langkah pengujian:**
  1. Klik `+ Tambah ke Keranjang` pada produk stok `2`.
  2. Klik `+` satu kali (qty jadi `2`), lalu klik `+` sekali lagi (melebihi stok).
  3. Klik `−` hingga qty `0` / hilang, lalu tambah lagi dan klik *Hapus*.
- **Hasil yang diharapkan:** Alert `"Jumlah melebihi stok yang tersedia."` muncul saat melebihi stok `2`; menghapus item mengembalikan baris `"Belum ada produk yang dipilih."` dan total `Rp 0`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-060_KASIR_POS-CART-UI_STEP02_STATUS.png`.

---

### Modul 11: Riwayat, Detail, dan Struk Penjualan (5 Test Case)

#### `TC-061`
- **Nama fitur:** Riwayat, Detail, dan Struk Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman `/admin/penjualan` menampilkan daftar transaksi kasir offline beserta nomor `TRX-000X`, tanggal, nama kasir, total, metode bayar, status, dan tautan Detail/Struk.
- **Kondisi awal (pre-condition):** Minimal 1 transaksi offline kasir (`user_id` terisi) ada di database.
- **Data pengujian:** `GET /admin/penjualan`.
- **Langkah pengujian:**
  1. Buka `/admin/penjualan` sebagai admin/kasir.
- **Hasil yang diharapkan:** HTTP 200 OK; data transaksi tampil lengkap dan terurut terbaru.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-061_ADMIN_SALES-HISTORY_STEP01_STATUS.png`.

#### `TC-062`
- **Nama fitur:** Riwayat, Detail, dan Struk Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Regression, Integration | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memverifikasi temuan kritis Audit Tahap 1 — apakah `/admin/penjualan`, `/admin/penjualan/{sale}`, dan `/admin/penjualan/{sale}/struk` crash HTTP 500 (`Attempt to read property "nama" on null`) ketika terdapat transaksi pesanan online (`user_id = null`) atau transaksi dari kasir yang akunnya sudah dihapus (`nullOnDelete`).
- **Kondisi awal (pre-condition):** Terdapat minimal 1 `Sale` dengan `user_id = null` (mis. hasil checkout online).
- **Data pengujian:** `GET /admin/penjualan`, `GET /admin/penjualan/{onlineSaleId}`, `GET /admin/penjualan/{onlineSaleId}/struk`.
- **Langkah pengujian:**
  1. Login sebagai admin/kasir.
  2. Akses ketiga URL di atas.
- **Hasil yang diharapkan:** Seharusnya mengembalikan HTTP 200 OK (atau menampilkan label pengganti seperti `Pelanggan Online` / `-`) tanpa HTTP 500 *(pada kode sebelum perbaikan diprediksi FAIL dengan 500 Internal Server Error)*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-062_ADMIN_SALES-NULL-USER_STEP02_STATUS.png`.

#### `TC-063`
- **Nama fitur:** Riwayat, Detail, dan Struk Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman detail `/admin/penjualan/{sale}` menampilkan item produk, harga satuan, jumlah, subtotal, total, serta link ke Struk dan Kembali.
- **Kondisi awal (pre-condition):** Transaksi offline valid beserta `sale_details`.
- **Data pengujian:** `GET /admin/penjualan/{sale}`.
- **Langkah pengujian:**
  1. Buka `/admin/penjualan/{sale}` dan periksa rincian item dan total.
- **Hasil yang diharapkan:** HTTP 200 OK; seluruh item dan kalkulasi cocok; ID transaksi tidak ada menghasilkan `404`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-064`
- **Nama fitur:** Riwayat, Detail, dan Struk Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Positive, Regression | P2 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memeriksa perilaku halaman struk `/admin/penjualan/{sale}/struk` saat diakses langsung setelah transaksi kasir (memiliki flash session `jumlah_bayar` & `kembalian`) dibandingkan saat dibuka ulang dari riwayat (tanpa flash session).
- **Kondisi awal (pre-condition):** Transaksi kasir `Cash` baru selesai dilakukan.
- **Data pengujian:** Kunjungan ke-1 (redirect dari `store`) dan kunjungan ke-2 (`GET /admin/penjualan/{sale}/struk` tanpa flash session).
- **Langkah pengujian:**
  1. Periksa teks `Bayar` dan `Kembalian` saat redirect langsung.
  2. Muat ulang halaman struk dan periksa apakah baris `Bayar` & `Kembalian` masih ada.
- **Hasil yang diharapkan:** Kunjungan ke-1 menampilkan `Bayar` & `Kembalian`; pada implementasi saat ini kunjungan ke-2 tidak menampilkan kedua baris tersebut karena hanya disimpan di flash session (perlu dikonfirmasi apakah menjadi catatan discrepancy).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-065`
- **Nama fitur:** Riwayat, Detail, dan Struk Penjualan
- **Jenis / Prioritas / Mode / Aktor:** UI Testing | P3 | Manual (Browser Print Preview) | `admin_kasir`
- **Tujuan pengujian:** Memastikan layout cetak struk (`@media print`) rapi dengan lebar kertas struk dan tombol *Cetak Struk* serta link *Kembali ke Kasir* tersembunyi saat dicetak.
- **Kondisi awal (pre-condition):** Berada di halaman `/admin/penjualan/{sale}/struk` pada transaksi offline.
- **Data pengujian:** Aksi Print Preview browser (`Ctrl+P` / klik *Cetak Struk*).
- **Langkah pengujian:**
  1. Klik tombol *🖨️ Cetak Struk*.
  2. Amati preview cetak di dialog print browser.
- **Hasil yang diharapkan:** Struk tampil bersih tanpa tombol `.button` dan `.back`, tidak ada baris item terpotong.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-065_ADMIN_RECEIPT-PRINT_STEP02_STATUS.png`.

---

### Modul 12: Notifikasi Pesanan Online (4 Test Case)

#### `TC-066`
- **Nama fitur:** Notifikasi Pesanan Online
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan halaman `/admin/pesanan-online` hanya menampilkan transaksi berjenis `online` (terurut terbaru) beserta data pelanggan, produk pesanan, total, dan status pembayaran.
- **Kondisi awal (pre-condition):** Terdapat minimal 1 pesanan `online` dan 1 transaksi `offline`.
- **Data pengujian:** `GET /admin/pesanan-online`.
- **Langkah pengujian:**
  1. Login sebagai admin/kasir dan buka `/admin/pesanan-online`.
  2. Periksa kartu pesanan yang tampil.
- **Hasil yang diharapkan:** HTTP 200 OK; hanya pesanan `online` yang muncul (transaksi `offline` tidak ikut tampil), lengkap dengan nama pelanggan, WhatsApp, alamat, catatan, item produk, dan total.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-066_ADMIN_ONLINE-ORDERS_STEP02_STATUS.png`.

#### `TC-067`
- **Nama fitur:** Notifikasi Pesanan Online
- **Jenis / Prioritas / Mode / Aktor:** Boundary, UI Testing | P3 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan tampilan empty state muncul saat belum ada pesanan online di sistem.
- **Kondisi awal (pre-condition):** Tidak ada record `sales` dengan `jenis_transaksi = 'online'`.
- **Data pengujian:** `GET /admin/pesanan-online`.
- **Langkah pengujian:**
  1. Buka `/admin/pesanan-online`.
- **Hasil yang diharapkan:** HTTP 200 OK dan tampil teks `"Belum Ada Pesanan Online"`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-068`
- **Nama fitur:** Notifikasi Pesanan Online
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, Integration | P0 | Otomatis (PHPUnit) + Manual | `admin_kasir`
- **Tujuan pengujian:** Memastikan admin dapat membuka bukti transfer melalui `/admin/pesanan-online/{sale}/bukti` dan file gambar dikembalikan dengan `Content-Type` yang benar serta header `Cache-Control: private, no-store`.
- **Kondisi awal (pre-condition):** Pesanan online memiliki file `bukti_transfer` yang benar-benar ada di disk `public`.
- **Data pengujian:** `GET /admin/pesanan-online/{sale}/bukti`.
- **Langkah pengujian:**
  1. Klik tautan *Lihat Bukti Transfer* atau kirim request ke endpoint bukti.
- **Hasil yang diharapkan:** HTTP 200 OK dengan response file gambar yang dapat dirender browser (tidak rusak/corrupt akibat output buffer) dan header `Cache-Control: private, no-store`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-068_ADMIN_ORDER-PROOF_STEP01_STATUS.png`.

#### `TC-069`
- **Nama fitur:** Notifikasi Pesanan Online
- **Jenis / Prioritas / Mode / Aktor:** Negative, Security | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan endpoint bukti transfer mengembalikan `404` bila ID transaksi bertipe `offline`, `bukti_transfer` bernilai `null`, atau file fisik tidak ditemukan di disk `public`.
- **Kondisi awal (pre-condition):** (a) Transaksi `offline`; (b) Pesanan `online` tanpa `bukti_transfer`; (c) Pesanan `online` dengan path bukti fiktif.
- **Data pengujian:** `GET /admin/pesanan-online/{id}/bukti` untuk ketiga kondisi.
- **Langkah pengujian:**
  1. Kirim request ke masing-masing ID transaksi.
- **Hasil yang diharapkan:** Ketiganya mengembalikan HTTP `404 Not Found`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

---

### Modul 13: Verifikasi dan Penolakan Pembayaran (6 Test Case)

#### `TC-070`
- **Nama fitur:** Verifikasi dan Penolakan Pembayaran
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration, Functional | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan admin dapat memverifikasi pembayaran pesanan berstatus `Menunggu Verifikasi` sehingga status berubah menjadi `Terverifikasi` & `Selesai` tanpa mengurangi stok dua kali.
- **Kondisi awal (pre-condition):** Pesanan online berstatus `Menunggu` / `Menunggu Verifikasi` dengan stok produk sisa `7` (sudah berkurang `3` saat checkout).
- **Data pengujian:** `POST /admin/pesanan-online/{sale}/verifikasi`.
- **Langkah pengujian:**
  1. Di `/admin/pesanan-online`, klik *Verifikasi Pembayaran* dan setujui dialog konfirmasi.
  2. Periksa tabel `sales` dan `stocks` serta tampilan kartu pesanan.
- **Hasil yang diharapkan:** `status_pembayaran` menjadi `'Terverifikasi'`, `status` menjadi `'Selesai'`, stok tetap `7`, dan tombol Verifikasi/Tolak tergantikan teks `"Pesanan sudah diproses: Terverifikasi"`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-070_ADMIN_ORDER-VERIFY_STEP02_STATUS.png`.

#### `TC-071`
- **Nama fitur:** Verifikasi dan Penolakan Pembayaran
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration, Functional | P0 | Otomatis (PHPUnit + Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memastikan penolakan pesanan berstatus `Menunggu Verifikasi` mengubah status menjadi `Ditolak` & `Dibatalkan` dan mengembalikan seluruh stok produk sesuai item pesanan.
- **Kondisi awal (pre-condition):** Pesanan online berisi Produk A (`qty=3`, stok saat ini `7`) dan Produk B (`qty=2`, stok saat ini `8`), berstatus `Menunggu Verifikasi`.
- **Data pengujian:** `POST /admin/pesanan-online/{sale}/tolak`.
- **Langkah pengujian:**
  1. Klik *Tolak Pesanan* dan konfirmasi dialog.
  2. Periksa status order di `sales` dan stok Produk A & B di `stocks`.
- **Hasil yang diharapkan:** `status_pembayaran='Ditolak'`, `status='Dibatalkan'`; stok Produk A kembali ke `10` dan Produk B kembali ke `10`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-071_ADMIN_ORDER-REJECT_STEP02_STATUS.png`.

#### `TC-072`
- **Nama fitur:** Verifikasi dan Penolakan Pembayaran
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary, Integration | P0 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan proteksi idempotensi menolak verifikasi/penolakan ulang pada pesanan yang sudah diproses (`Terverifikasi` atau `Ditolak`) sehingga stok tidak pernah dikembalikan dua kali.
- **Kondisi awal (pre-condition):** Pesanan 1 sudah `Terverifikasi`; Pesanan 2 sudah `Ditolak` (stok sudah kembali `10`).
- **Data pengujian:** `POST .../tolak` pada Pesanan 1 & Pesanan 2; `POST .../verifikasi` pada Pesanan 1 & Pesanan 2.
- **Langkah pengujian:**
  1. Kirim request POST langsung ke endpoint verifikasi/tolak untuk kedua pesanan.
  2. Periksa database `sales` dan `stocks`.
- **Hasil yang diharapkan:** Redirect back dengan session `error` `"Pesanan ini sudah diproses sebelumnya."`, status dan stok tidak berubah.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-073`
- **Nama fitur:** Verifikasi dan Penolakan Pembayaran
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P1 | Otomatis (PHPUnit) | `admin_kasir`
- **Tujuan pengujian:** Memastikan verifikasi/tolak pada transaksi `offline` mengembalikan `404`, serta menguji kondisi bila record stok produk terkait hilang saat penolakan (`409` dengan rollback).
- **Kondisi awal (pre-condition):** (a) Transaksi `offline`; (b) Pesanan `online` yang salah satu itemnya tidak memiliki record di `stocks` (skenario edge case DB).
- **Data pengujian:** `POST /admin/pesanan-online/{id}/verifikasi` dan `.../tolak`.
- **Langkah pengujian:**
  1. Kirim request ke ID transaksi `offline`.
  2. Kirim request `tolak` untuk kasus stok hilang.
- **Hasil yang diharapkan:** Transaksi `offline` mengembalikan `404`; kasus stok hilang mengembalikan `409` tanpa mengubah `status_pembayaran` ataupun mengembalikan stok secara parsial.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-074`
- **Nama fitur:** Verifikasi dan Penolakan Pembayaran
- **Jenis / Prioritas / Mode / Aktor:** Regression, UI Testing | P2 | Otomatis (Playwright) | `admin_kasir`
- **Tujuan pengujian:** Memverifikasi temuan Audit Tahap 1 mengenai tidak adanya tampilan flash banner (`session('success')` / `session('error')`) pada `admin/online-orders/index.blade.php` setelah proses verifikasi/penolakan.
- **Kondisi awal (pre-condition):** Pesanan online berstatus `Menunggu Verifikasi`.
- **Data pengujian:** Aksi klik *Verifikasi Pembayaran* di browser.
- **Langkah pengujian:**
  1. Verifikasi pesanan di `/admin/pesanan-online`.
  2. Periksa apakah banner notifikasi sukses `"Pembayaran pesanan berhasil diverifikasi."` tampil di halaman.
- **Hasil yang diharapkan:** Pesan sukses dari controller seharusnya tampil terlihat di halaman *(pada kode saat ini diprediksi FAIL karena view belum merender `session('success')`/`session('error')`)*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-074_ADMIN_ORDER-FLASH_STEP02_STATUS.png`.

#### `TC-075`
- **Nama fitur:** Verifikasi dan Penolakan Pembayaran
- **Jenis / Prioritas / Mode / Aktor:** Integration E2E, Positive | P0 | Otomatis (Playwright) | `guest` + `admin_kasir`
- **Tujuan pengujian:** Memverifikasi integrasi penuh lintas aktor: Pembeli online checkout 2 item (stok sisa 0 untuk 1 item) → Admin tolak pesanan → item muncul kembali di katalog publik `/pesan` dan stok pulih.
- **Kondisi awal (pre-condition):** Produk A berstok tepat `2`.
- **Data pengujian:** Checkout `guest` beli `2` Produk A → Admin tolak pesanan di `/admin/pesanan-online`.
- **Langkah pengujian:**
  1. `guest` checkout `2` Produk A; cek `/pesan` (Produk A hilang karena stok 0).
  2. Admin login, cek `/admin/pesanan-online`, klik *Tolak Pesanan*.
  3. `guest` akses ulang `/pesan`.
- **Hasil yang diharapkan:** Produk A kembali tampil di `/pesan` dengan stok `2` setelah pesanan ditolak admin.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-075_E2E_ONLINE-CYCLE_STEP01_STATUS.png`, `TC-075_E2E_ONLINE-CYCLE_STEP03_STATUS.png`.

---

### Modul 14: Laporan Penjualan (6 Test Case)

#### `TC-076`
- **Nama fitur:** Laporan Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `owner`
- **Tujuan pengujian:** Memastikan Owner dapat mengakses `/owner/laporan-penjualan`, melihat ringkasan & tabel ber-pagination (10 baris/halaman), serta memfilter rentang tanggal valid (`tanggal_mulai` s.d. `tanggal_akhir`) termasuk batas tanggal sama (`tanggal_mulai == tanggal_akhir`).
- **Kondisi awal (pre-condition):** Terdapat 12 transaksi pada rentang tanggal berbeda (`2026-12-01` dan `2026-12-10`).
- **Data pengujian:** Filter `tanggal_mulai="2026-12-10"`, `tanggal_akhir="2026-12-10"`.
- **Langkah pengujian:**
  1. Login sebagai `owner`, buka `/owner/laporan-penjualan`, cek pagination halaman 1 & 2.
  2. Terapkan filter tanggal dan klik *Terapkan Filter*.
  3. Klik *Reset*.
- **Hasil yang diharapkan:** HTTP 200 OK; pagination berjalan dengan query string tetap terbawa; filter hanya menghitung transaksi tanggal `2026-12-10`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-076_OWNER_REPORTS_STEP02_STATUS.png`.

#### `TC-077`
- **Nama fitur:** Laporan Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Regression, Integration, UI | P0 | Otomatis (PHPUnit + Playwright) | `admin`, `kasir`, `admin_kasir`
- **Tujuan pengujian:** Memverifikasi temuan Audit Tahap 1 — ketika Admin/Kasir membuka `/admin/laporan-penjualan` lalu menekan *Terapkan Filter* atau *Reset* di UI, form di `owner/reports/index.blade.php` mengarah ke `route('owner.reports')` sehingga memicu `403 Forbidden`.
- **Kondisi awal (pre-condition):** Login sebagai `admin` atau `kasir`.
- **Data pengujian:** Filter `tanggal_mulai="2026-12-01"`, `tanggal_akhir="2026-12-13"` via form UI di `/admin/laporan-penjualan`.
- **Langkah pengujian:**
  1. Buka `/admin/laporan-penjualan`.
  2. Isi filter tanggal lalu klik *Terapkan Filter*.
  3. Periksa `action` form dan URL tujuan / status HTTP.
- **Hasil yang diharapkan:** Admin/Kasir seharusnya tetap berada di `/admin/laporan-penjualan` dengan hasil terfilter (HTTP 200 OK) *(pada kode sebelum perbaikan diprediksi FAIL dengan 403 Forbidden pada `/owner/laporan-penjualan`)*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-077_ADMIN_REPORTS-FILTER_STEP03_STATUS.png`.

#### `TC-078`
- **Nama fitur:** Laporan Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary | P1 | Otomatis (PHPUnit) | `owner`, `admin_kasir`
- **Tujuan pengujian:** Memastikan filter laporan menolak `tanggal_akhir < tanggal_mulai` serta format tanggal tidak valid.
- **Kondisi awal (pre-condition):** Login sebagai `owner` atau `admin_kasir`.
- **Data pengujian:** (a) `tanggal_mulai="2026-12-31"`, `tanggal_akhir="2026-12-01"`; (b) `tanggal_mulai="bukan-tanggal"`.
- **Langkah pengujian:**
  1. Kirim `GET /owner/laporan-penjualan` dan `GET /admin/laporan-penjualan` dengan parameter di atas.
- **Hasil yang diharapkan:** Validasi gagal dengan error pada `tanggal_akhir` (kasus a) dan `tanggal_mulai` (kasus b).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-079`
- **Nama fitur:** Laporan Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Regression, Integration | P0 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memverifikasi temuan Audit Tahap 1 mengenai akurasi perhitungan `totalOmzet`, `jumlahTransaksi`, dan `jumlahProdukTerjual` ketika terdapat pesanan online berstatus `Menunggu` dan `Dibatalkan` (Ditolak).
- **Kondisi awal (pre-condition):** Database uji memiliki 1 transaksi `Selesai` (`total=50000`, `2` item), 1 pesanan online `Menunggu` (`total=30000`, `1` item), dan 1 pesanan online `Dibatalkan` (`total=40000`, `3` item).
- **Data pengujian:** `GET /owner/laporan-penjualan`.
- **Langkah pengujian:**
  1. Buka `/owner/laporan-penjualan` dan periksa angka `Total Omzet`, `Jumlah Transaksi`, dan `Jumlah Produk Terjual`.
- **Hasil yang diharapkan:** Berdasarkan aturan bisnis akuntansi penjualan (konsisten dengan Dashboard Admin `status = 'Selesai'`), total omzet seharusnya hanya menghitung transaksi `Selesai` (`Rp 50.000`, `1` transaksi, `2` produk). *(Pada kode saat ini `SalesReportController` tidak memfilter status sehingga akan menjumlahkan `Rp 120.000` — diprediksi FAIL/NEEDS REVIEW)*.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (atau `TC-079_OWNER_REPORTS-OMZET_STEP01_STATUS.png`).

#### `TC-080`
- **Nama fitur:** Laporan Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Positive, Regression | P1 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan tabel laporan penjualan tidak error saat merender baris pesanan online (`user_id = null`) dan menampilkan rincian produk secara benar.
- **Kondisi awal (pre-condition):** Terdapat transaksi dengan `user_id = null` dan transaksi dengan kasir aktif.
- **Data pengujian:** `GET /owner/laporan-penjualan`.
- **Langkah pengujian:**
  1. Buka `/owner/laporan-penjualan` dan periksa kolom `Kasir` serta `Detail Produk` untuk baris pesanan online.
- **Hasil yang diharapkan:** HTTP 200 OK tanpa error; kolom `Kasir` menampilkan `-` (fallback null) dan daftar produk beserta qty tampil benar.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-081`
- **Nama fitur:** Laporan Penjualan
- **Jenis / Prioritas / Mode / Aktor:** Positive, UI Testing | P2 | Otomatis (PHPUnit) | `owner`, `admin_kasir`
- **Tujuan pengujian:** Memastikan tombol *Kembali ke Dashboard* pada view `owner/reports/index.blade.php` mengarah dinamis sesuai role (`owner.dashboard` vs `admin.dashboard`).
- **Kondisi awal (pre-condition):** Login sebagai `owner` dan sebagai `admin_kasir`.
- **Data pengujian:** `GET /owner/laporan-penjualan` (Owner) dan `GET /admin/laporan-penjualan` (Admin).
- **Langkah pengujian:**
  1. Periksa atribut `href` tombol *Kembali ke Dashboard* untuk masing-masing role.
- **Hasil yang diharapkan:** Untuk `owner` berisi `route('owner.dashboard')`; untuk `admin`/`kasir`/`admin_kasir` berisi `route('admin.dashboard')`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

---

### Modul 15: Dashboard Owner (3 Test Case)

#### `TC-082`
- **Nama fitur:** Dashboard Owner
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional, UI | P1 | Otomatis (PHPUnit + Playwright) | `owner`
- **Tujuan pengujian:** Memastikan `/owner/dashboard` menampilkan nama owner, badge `Owner`, dan 3 kartu menu utama (*Laporan Penjualan*, *Kelola Pengguna*, *Profil Toko*).
- **Kondisi awal (pre-condition):** Login sebagai `owner`.
- **Data pengujian:** `GET /owner/dashboard`.
- **Langkah pengujian:**
  1. Buka `/owner/dashboard` dan verifikasi elemen UI.
- **Hasil yang diharapkan:** HTTP 200 OK; nama user, badge `Owner`, dan ketiga kartu menu beserta tombolnya tampil lengkap.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-082_OWNER_DASHBOARD_STEP01_STATUS.png`.

#### `TC-083`
- **Nama fitur:** Dashboard Owner
- **Jenis / Prioritas / Mode / Aktor:** Positive, UI Testing | P2 | Otomatis (Playwright) | `owner`
- **Tujuan pengujian:** Memastikan seluruh tombol kartu navigasi (*Lihat Laporan →*, *Kelola Pengguna →*, *Profil Toko →*), tautan brand *Modern Bakery*, dan tombol *Keluar* di Dashboard Owner berfungsi normal.
- **Kondisi awal (pre-condition):** Login sebagai `owner` di `/owner/dashboard`.
- **Data pengujian:** Klik setiap tombol navigasi pada Dashboard Owner.
- **Langkah pengujian:**
  1. Klik *Lihat Laporan →*, kembali, klik *Kelola Pengguna →*, kembali, klik *Profil Toko →*.
- **Hasil yang diharapkan:** Masing-masing mengarah ke `/owner/laporan-penjualan`, `/owner/users`, dan `/owner/profil-toko` dengan status HTTP 200.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-083_OWNER_DASHBOARD-NAV_STEP01_STATUS.png`.

#### `TC-084`
- **Nama fitur:** Dashboard Owner
- **Jenis / Prioritas / Mode / Aktor:** UI Testing | P3 | Manual (Browser DevTools) | `owner`
- **Tujuan pengujian:** Memastikan `.menu-grid` pada Dashboard Owner beradaptasi dari 3 kolom menjadi 2 kolom (`<= 950px`) dan 1 kolom (`<= 650px`) tanpa overflow.
- **Kondisi awal (pre-condition):** Login di `/owner/dashboard`.
- **Data pengujian:** Viewport `900x800` dan `375x812`.
- **Langkah pengujian:**
  1. Periksa tampilan navbar, greeting, 3 kartu menu, dan info box di kedua viewport.
- **Hasil yang diharapkan:** Grid rapi bertumpuk tanpa overlap atau horizontal scroll.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-084_OWNER_DASHBOARD-MOBILE_STEP01_STATUS.png`.

---

### Modul 16: Profil Toko dan Manajemen Pengguna (9 Test Case)

#### `TC-085`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit + Playwright) | `owner`
- **Tujuan pengujian:** Memastikan Owner dapat mengakses `/owner/profil-toko` dan menyimpan data baru (jika tabel `store_profiles` kosong) maupun memperbarui data yang sudah ada.
- **Kondisi awal (pre-condition):** Login sebagai `owner`.
- **Data pengujian:** `nama_toko="Modern Bakery Gresik"`, `alamat="Jl. Raya Menganti No. 12"`, `no_telepon="081234567890"`.
- **Langkah pengujian:**
  1. Buka `/owner/profil-toko`, isi form dan klik *Simpan Perubahan* (`PUT /owner/profil-toko`).
  2. Ubah kembali nilai dan simpan ulang untuk menguji mode update.
- **Hasil yang diharapkan:** Redirect ke `/owner/profil-toko` dengan flash sukses `"Profil toko berhasil diperbarui!"`; hanya ada 1 record di `store_profiles` dengan data terbaru.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-085_OWNER_STORE-PROFILE_STEP01_STATUS.png`.

#### `TC-086`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Negative, Functional | P2 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan update profil toko ditolak jika `nama_toko`, `alamat`, atau `no_telepon` dikosongkan.
- **Kondisi awal (pre-condition):** Login sebagai `owner`.
- **Data pengujian:** Payload dengan masing-masing 1 field kosong.
- **Langkah pengujian:**
  1. Kirim `PUT /owner/profil-toko` untuk ketiga kasus kosong.
- **Hasil yang diharapkan:** Validasi gagal dengan session error pada field terkait.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-087`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Positive, Boundary | P1 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan halaman `/owner/users` menampilkan daftar akun ber-role `admin` dan `kasir` terurut berdasarkan `nama` (10 per halaman), serta tidak menampilkan akun `owner` maupun `admin_kasir`.
- **Kondisi awal (pre-condition):** Database uji memiliki akun `owner`, `admin`, `kasir`, dan `admin_kasir`.
- **Data pengujian:** `GET /owner/users`.
- **Langkah pengujian:**
  1. Buka `/owner/users` sebagai `owner`.
- **Hasil yang diharapkan:** HTTP 200 OK; hanya akun `admin` dan `kasir` tampil di tabel.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-088`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P0 | Otomatis (PHPUnit + Playwright) | `owner`
- **Tujuan pengujian:** Memastikan Owner dapat menambahkan akun baru ber-role `admin` dan `kasir` dan akun baru tersebut langsung dapat digunakan untuk login.
- **Kondisi awal (pre-condition):** Login sebagai `owner`.
- **Data pengujian:** `nama="Kasir Sore"`, `username="kasir_sore"`, `role="kasir"`, `password="pass12345"`, `password_confirmation="pass12345"` (dan variasi `role="admin"`).
- **Langkah pengujian:**
  1. Buka `/owner/users/create`, isi form dan klik *Buat akun*.
  2. Logout dari owner, lalu coba login memakai akun baru tersebut.
- **Hasil yang diharapkan:** Akun tersimpan dengan password ter-hash di `users`, muncul di daftar `/owner/users`, dan berhasil login menuju `/admin/dashboard`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-088_OWNER_USERS-CREATE_STEP01_STATUS.png`.

#### `TC-089`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Negative, Boundary, Security | P1 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan pembuatan akun ditolak jika `username` duplikat, `password < 8` karakter (uji batas `7` karakter vs `8`), konfirmasi password tidak cocok, atau mencoba menyisipkan `role = 'owner'` / `'admin_kasir'`.
- **Kondisi awal (pre-condition):** Login sebagai `owner`; sudah ada user `username="existing"`.
- **Data pengujian:** (a) `username="existing"`; (b) `password="1234567"`; (c) `password="password123"` & `confirmation="berbeda12"`; (d) `role="owner"`; (e) `role="admin_kasir"`.
- **Langkah pengujian:**
  1. Kirim `POST /owner/users` untuk kelima skenario invalid.
- **Hasil yang diharapkan:** Seluruhnya gagal validasi pada field masing-masing dan tidak membuat user baru.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-090`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Positive, Functional | P1 | Otomatis (PHPUnit + Playwright) | `owner`
- **Tujuan pengujian:** Memastikan Owner dapat mengubah `nama`, `username` (termasuk mempertahankan username sendiri tanpa error unique), dan `role` akun `admin`/`kasir` baik tanpa mengubah password maupun dengan password baru.
- **Kondisi awal (pre-condition):** Tersedia akun `kasir` uji.
- **Data pengujian:** (a) Update nama & role tanpa password; (b) Update password baru min 8 karakter + konfirmasi.
- **Langkah pengujian:**
  1. Buka `/owner/users/{id}/edit`, lakukan update (a) lalu update (b).
- **Hasil yang diharapkan:** Redirect ke `/owner/users` dengan flash sukses; password lama tetap valid pada kasus (a) dan password baru berlaku pada kasus (b).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-090_OWNER_USERS-EDIT_STEP01_STATUS.png`.

#### `TC-091`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Positive, Integration | P0 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan Owner dapat menghapus akun `admin`/`kasir` dan jika akun tersebut pernah mencatat transaksi di `sales`, riwayat transaksi tidak ikut terhapus (`user_id` berubah menjadi `null` via `nullOnDelete()`).
- **Kondisi awal (pre-condition):** Akun `kasir` memiliki 1 transaksi di tabel `sales`.
- **Data pengujian:** `DELETE /owner/users/{kasir}`.
- **Langkah pengujian:**
  1. Kirim `DELETE /owner/users/{kasir}`.
  2. Periksa tabel `users` dan `sales`.
- **Hasil yang diharapkan:** Akun `kasir` terhapus dari `users`, tetapi baris transaksi di `sales` tetap ada dengan `user_id = null`.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-092`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Negative, Security / RBAC | P0 | Otomatis (PHPUnit) | `owner`
- **Tujuan pengujian:** Memastikan Owner tidak dapat melihat form edit, memperbarui, maupun menghapus akun ber-role `owner` (maupun `admin_kasir`) melalui endpoint `/owner/users/{user}`.
- **Kondisi awal (pre-condition):** Terdapat 2 akun `owner` dan 1 akun `admin_kasir`.
- **Data pengujian:** `GET /owner/users/{owner2}/edit`, `PUT /owner/users/{owner2}`, `DELETE /owner/users/{owner2}`, dan `GET /owner/users/{admin_kasir}/edit`.
- **Langkah pengujian:**
  1. Kirim request ke keempat endpoint di atas sebagai `owner`.
- **Hasil yang diharapkan:** Seluruhnya mengembalikan `404 Not Found` dan data akun tidak berubah/terhapus.
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `N/A` (Backend HTTP Test).

#### `TC-093`
- **Nama fitur:** Profil Toko dan Manajemen Pengguna
- **Jenis / Prioritas / Mode / Aktor:** Integration, Discrepancy Verification | P3 | Manual (Inspeksi / Browser) | `owner` + `guest`/`admin`
- **Tujuan pengujian:** Memverifikasi keterhubungan data `store_profiles` setelah diubah oleh Owner terhadap tampilan aplikasi (landing page, struk kasir, halaman checkout).
- **Kondisi awal (pre-condition):** Profil toko baru saja diubah melalui `/owner/profil-toko`.
- **Data pengujian:** Buka `/`, `/checkout`, dan `/admin/penjualan/{sale}/struk`.
- **Langkah pengujian:**
  1. Bandingkan nama toko, alamat, dan nomor telepon pada halaman tersebut dengan data di `store_profiles`.
- **Hasil yang diharapkan:** Catat apakah perubahan di `store_profiles` terefleksi atau masih ter-hardcode di Blade view (mengonfirmasi temuan Audit Tahap 1 untuk keputusan pemilik proyek).
- **Hasil aktual:** `-`
- **Status:** Belum Diuji
- **Kebutuhan bukti screenshot:** `TC-093_ALL_STORE-PROFILE-SYNC_STEP01_STATUS.png`.

---

**Dokumen Test Plan & 93 Test Case selesai disusun dan menunggu persetujuan Anda sebelum eksekusi pengujian dilakukan.**
