# Pembaruan User-Facing Flow & Test Scenarios — Sellon (Web Cypress)

Dokumen ini memuat pembaruan menyeluruh atas **8 User-Facing Flow** dan rincian **Test Scenarios** untuk proyek **Sellon** (`http://127.0.0.1:8000/`) menggunakan **Cypress**, yang telah diaudit dan diselaraskan dengan implementasi aktual (*routes*, *controllers*, *middleware*, dan *Blade views*).

**Prinsip Penyusunan Alur (End-to-End Tanpa Skip):**
* Setiap *user-facing flow* dimulai dari kondisi awal pengguna (*guest* belum terautentikasi di halaman `/login`) hingga mencapai hasil akhir dari fitur yang diuji.
* Untuk fitur-fitur yang memerlukan hak akses pengguna terautentikasi (**Profile Management**, **Product Management**, **Comment Management**, **Filter and Sort System**, dan **Favorites System**), tahapan membuka halaman `/login`, melakukan autentikasi, dan masuk ke halaman *landing page* (`/products/view/home`) dimasukkan secara eksplisit sebagai langkah awal di dalam alur sebelum masuk ke fitur utamanya.

---

## 1. User-Facing Flow 1 — Login (`FS1`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna membuka halaman login (`/login`), mengisi email kampus resmi (`@webmail.umm.ac.id`) dan kata sandi yang valid, menekan tombol **Login**, hingga berhasil dialihkan ke halaman *landing page* (`/products/view/home`) dengan notifikasi toast selamat datang (`Welcome back! <Nama>!`).
* **Traceability:** `FS1` (`RQ-001`, `TC1`) — File Spec: `cypress/e2e/TC-LOGIN-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Login — Buka Halaman Login:** Pengguna membuka halaman `/login` dan memastikan formulir autentikasi tampil | Server lokal aktif dan pengguna berada dalam status belum login (`guest`) di `http://127.0.0.1:8000/login` | Halaman login terbuka dengan kolom input `#email`, kolom input `#password`, dan tombol `Login` terlihat di layar | `cypress/e2e/TC-LOGIN-01.cy.js` |
| **2** | **Login — Input Kredensial Valid:** Pengguna mengisi alamat email kampus dan kata sandi yang valid pada formulir login | Pengguna berada di halaman `/login` dan akun uji terverifikasi tersedia di database MySQL | Kolom `#email` dan `#password` terisi sesuai kredensial valid tanpa galat validasi sisi klien | `cypress/e2e/TC-LOGIN-01.cy.js` |
| **3** | **Login — Submit & Masuk ke Landing Page:** Pengguna menekan tombol `Login` dan dialihkan ke halaman *landing page* | Formulir login telah terisi dengan email kampus dan kata sandi yang valid | Pengguna berhasil diautentikasi, URL berpindah ke `/products/view/home`, dan muncul toast sukses `Welcome back! <Nama>!` | `cypress/e2e/TC-LOGIN-01.cy.js` |

---

## 2. User-Facing Flow 2 — Register (`FS2`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna baru membuka halaman `/login`, mengklik tautan **Register here** menuju `/register`, mengisi seluruh data identitas mahasiswa kampus beserta kata sandi dan konfirmasinya, menekan tombol **Register**, hingga otomatis terautentikasi dan diarahkan ke halaman verifikasi email (`/verify`) dengan notifikasi sukses.
* **Traceability:** `FS2` (`RQ-003`, `TC3`) — File Spec: `cypress/e2e/TC-REG-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Register — Navigasi ke Halaman Pendaftaran:** Pengguna baru membuka `/login` lalu mengklik tautan `Register here` menuju `/register` | Pengguna belum login (`guest`) di `http://127.0.0.1:8000/login` | Halaman registrasi (`/register`) terbuka dan menampilkan seluruh kolom wajib (`#name`, `#nim`, `#major`, `#email`, `#whatsapp_no`, `#password`, `#password_confirmation`) | `cypress/e2e/TC-REG-01.cy.js` |
| **2** | **Register — Input Data Mahasiswa Kampus:** Pengguna mengisi formulir pendaftaran dengan data mahasiswa dan email kampus resmi yang belum terdaftar | Pengguna berada di halaman `/register` dan data NIM serta email uji belum terdaftar di database MySQL | Seluruh kolom pendaftaran terisi data valid sesuai format (NIM 15 digit, email `@webmail.umm.ac.id`, No WhatsApp 10–15 digit, dan konfirmasi kata sandi cocok) | `cypress/e2e/TC-REG-01.cy.js` |
| **3** | **Register — Submit Pendaftaran & Auto-Login:** Pengguna menekan tombol `Register` untuk membuat akun baru | Seluruh kolom pada formulir registrasi telah terisi dengan data valid | Akun baru tersimpan di database, pengguna otomatis login, diarahkan ke `/verify`, dan muncul toast sukses `'Akun berhasil dibuat! Cek inbox email kampus Anda untuk verifikasi.'` | `cypress/e2e/TC-REG-01.cy.js` |

---

## 3. User-Facing Flow 3 — Forgot Password (`FS3`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna yang lupa kata sandi membuka `/login`, mengklik tautan **Lupa kata sandi?** menuju `/password/forgot`, memasukkan email kampus terdaftar dan menekan **Verifikasi Email**, membuka formulir pengaturan kata sandi baru melalui tautan reset (`/password/reset/{token}?email=...`), menyimpan kata sandi baru hingga kembali ke `/login`, lalu melakukan login menggunakan kata sandi baru tersebut hingga masuk ke *landing page* (`/products/view/home`).
* **Traceability:** `FS3` (`RQ-005`, `TC5`) — File Spec: `cypress/e2e/TC-FORGOT-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Forgot Password — Navigasi dari Halaman Login:** Pengguna membuka `/login` lalu mengklik tautan `Lupa kata sandi?` | Pengguna belum login (`guest`) di `http://127.0.0.1:8000/login` | Halaman `/password/forgot` terbuka dan menampilkan kolom input `#email` serta tombol `Verifikasi Email` | `cypress/e2e/TC-FORGOT-01.cy.js` |
| **2** | **Forgot Password — Kirim Permintaan Tautan Reset:** Pengguna memasukkan email kampus terdaftar dan menekan `Verifikasi Email` | Pengguna berada di `/password/forgot` dan email uji sudah terdaftar di database | Sistem memproses permintaan reset, membuat token pada `password_reset_tokens`, dan menampilkan pesan bahwa tautan reset telah dikirim | `cypress/e2e/TC-FORGOT-01.cy.js` |
| **3** | **Forgot Password — Input & Simpan Kata Sandi Baru:** Pengguna membuka URL `/password/reset/{token}?email=...`, mengisi `#password` dan `#password_confirmation`, lalu menekan `Reset Password` | Token reset kata sandi valid tersedia untuk email uji | Kata sandi diperbarui di database, pengguna diarahkan kembali ke `/login`, dan muncul notifikasi reset kata sandi berhasil | `cypress/e2e/TC-FORGOT-01.cy.js` |
| **4** | **Forgot Password — Verifikasi Login dengan Kata Sandi Baru:** Pengguna mengisi form login menggunakan email terdaftar dan kata sandi baru yang baru diatur | Pengguna berada di halaman `/login` setelah proses reset kata sandi berhasil | Pengguna berhasil masuk ke `/products/view/home` dengan toast sukses `Welcome back! <Nama>!` | `cypress/e2e/TC-FORGOT-01.cy.js` |

---

## 4. User-Facing Flow 4 — Profile Management (`FS4`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna membuka `/login`, melakukan autentikasi hingga masuk ke *landing page* (`/products/view/home`), membuka dropdown akun (`#user-account`) dan mengklik **My Profile** menuju `/profile`, menekan tombol **Edit Profile** menuju `/profile/{id}/edit`, memperbarui kolom nama dan nomor WhatsApp (tanpa mengubah email agar status verifikasi tetap aktif), lalu menekan **Save Profile** hingga diarahkan kembali ke `/profile/{id}` dengan data terbaru tampil disertai toast sukses `'Profil berhasil diperbarui!'`.
* **Traceability:** `FS4` (`RQ-007`, `TC7`) — File Spec: `cypress/e2e/TC-PROF-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Profile Management — Autentikasi & Landing Page:** Pengguna membuka `/login`, mengisi email kampus dan kata sandi valid, lalu masuk ke *landing page* | Pengguna berada dalam status belum login (`guest`) di `/login` dan akun terverifikasi tersedia | Pengguna berhasil login, diarahkan ke `/products/view/home`, dan toast selamat datang tampil | `cypress/e2e/TC-PROF-01.cy.js` |
| **2** | **Profile Management — Buka Halaman Profil:** Pengguna mengklik `#user-account` pada navbar lalu mengklik `My Profile` | Pengguna telah login pada sesi aktif | Halaman `/profile` terbuka dan menampilkan informasi identitas pengguna (nama, NIM, jurusan, email kampus, dan nomor WhatsApp) | `cypress/e2e/TC-PROF-01.cy.js` |
| **3** | **Profile Management — Buka & Ubah Data Edit Profil:** Pengguna mengklik tombol `Edit Profile` lalu memperbarui kolom `#name` dan `#whatsapp_no` dengan data valid | Pengguna berada di halaman profil miliknya sendiri | Halaman `/profile/{id}/edit` terbuka dan kolom `#name` serta `#whatsapp_no` terisi dengan nilai pembaruan yang valid | `cypress/e2e/TC-PROF-01.cy.js` |
| **4** | **Profile Management — Simpan Pembaruan Profil:** Pengguna menekan tombol `Save Profile` dan memverifikasi data terbaru di halaman profil | Seluruh kolom wajib pada formulir edit profil telah terisi data valid | Perubahan tersimpan ke database, pengguna diarahkan kembali ke `/profile/{id}` dengan data terbaru tampil dan muncul toast `'Profil berhasil diperbarui!'` | `cypress/e2e/TC-PROF-01.cy.js` |

---

## 5. User-Facing Flow 5 — Product Management (`FS5`)

* **Alur Pengguna (*User-Facing Flow*):** Penjual membuka `/login`, melakukan autentikasi hingga masuk ke *landing page* (`/products/view/home`), menavigasi ke halaman **Seller Dashboard / My Products** (`/users/my-products`), mengklik **Add Product** menuju `/products/create`, mengisi seluruh atribut produk valid beserta unggahan foto hingga tersimpan dan dialihkan ke `/products/view/home` dengan toast `'Product has been successfully saved!'`, kembali ke `/users/my-products` untuk mengedit produk tersebut (`/products/{id}/edit`) hingga tersimpan dengan toast `'Product updated successfully!'`, lalu menghapus produk tersebut dari `/users/my-products` disertai konfirmasi hingga muncul toast `'Product deleted successfully!'`.
* **Traceability:** `FS5` (`RQ-009`, `RQ-011`, `TC9`, `TC11`, `TC14`, `TC16`, `TC19`, `TC21`, `TC24`) — File Spec: `cypress/e2e/TC-PROD-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Product Management — Autentikasi & Landing Page:** Penjual membuka `/login`, mengisi kredensial akun terverifikasi, dan masuk ke *landing page* | Penjual berada dalam status belum login (`guest`) di `/login` | Penjual berhasil login, diarahkan ke `/products/view/home`, dan toast selamat datang muncul | `cypress/e2e/TC-PROD-01.cy.js` |
| **2** | **Product Management — Buka Form Tambah Produk:** Penjual menavigasi ke `/users/my-products` lalu mengklik tombol `Add Product` | Penjual telah login pada sesi aktif dan email terverifikasi | Halaman `/products/create` terbuka dan menampilkan kolom unggah foto, `#name`, `#category`, `#price`, `#stock`, kondisi, dan `#description` | `cypress/e2e/TC-PROD-01.cy.js` |
| **3** | **Product Management — Tambah & Simpan Produk Baru:** Penjual mengunggah foto valid, mengisi seluruh atribut produk valid (kategori `Preloved`, harga `10.000–1.000.000`, stok `1–999`, kondisi), dan menekan tombol simpan | Formulir tambah produk terbuka dan file gambar uji valid tersedia di `cypress/fixtures/` | Produk baru tersimpan di database, pengguna dialihkan ke `/products/view/home`, dan muncul toast `'Product has been successfully saved!'` | `cypress/e2e/TC-PROD-01.cy.js` |
| **4** | **Product Management — Edit Produk:** Penjual membuka `/users/my-products`, mengklik ikon edit pada produk uji (`/products/{id}/edit`), mengubah data produk, lalu menyimpan perubahan | Produk uji sudah terdaftar di `/users/my-products` milik penjual yang sedang login | Perubahan tersimpan di database, pengguna dialihkan ke `/users/my-products`, data terbaru tampil, dan muncul toast `'Product updated successfully!'` | `cypress/e2e/TC-PROD-01.cy.js` |
| **5** | **Product Management — Hapus Produk:** Penjual menekan tombol hapus pada produk uji di `/users/my-products` dan mengonfirmasi dialog konfirmasi | Produk uji masih terdaftar pada `/users/my-products` milik penjual | Produk beserta relasi gambarnya terhapus dari database, daftar produk diperbarui, dan muncul toast `'Product deleted successfully!'` | `cypress/e2e/TC-PROD-01.cy.js` |

---

## 6. User-Facing Flow 6 — Comment Management (`FS6`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna membuka `/login`, melakukan autentikasi hingga masuk ke *landing page* (`/products/view/home`), membuka halaman detail produk miliknya (`/products/{id}`), memilih rating ($1\text{–}5$) dan mengisi teks komentar pada formulir ulasan, menekan **Submit Comment** hingga ulasan tampil pada `#comments-list` dengan toast `'Ulasan dan rating berhasil ditambahkan!'`, kemudian menekan tombol **Delete** (`.btn-delete-comment`) pada komentar tersebut dan mengonfirmasi penghapusan hingga komentar hilang dari daftar dengan toast `'Komentar berhasil dihapus.'`.
* **Catatan Audit UI:** Pada implementasi aktual di `resources/views/products/partials/_comments_section.blade.php`, tombol hapus komentar di UI hanya ditampilkan apabila pengguna yang login adalah pemilik produk sekaligus pembuat komentar dengan peran `admin`. Oleh karena itu, skenario E2E memastikan produk yang dibuka adalah produk milik akun uji yang sedang login.
* **Traceability:** `FS6` (`RQ-013`, `TC26`) — File Spec: `cypress/e2e/TC-COMM-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Comment Management — Autentikasi & Landing Page:** Pengguna membuka `/login`, mengisi kredensial valid, lalu masuk ke *landing page* | Pengguna berada dalam status belum login (`guest`) di `/login` | Pengguna berhasil login dan diarahkan ke `/products/view/home` dengan toast selamat datang | `cypress/e2e/TC-COMM-01.cy.js` |
| **2** | **Comment Management — Buka Halaman Detail Produk:** Pengguna membuka halaman detail produk (`/products/{id}`) milik akunnya melalui `/users/my-products` | Pengguna telah login dan memiliki minimal satu produk aktif | Halaman `/products/{id}` terbuka dengan informasi produk serta formulir `#comment-form` (rating dan `#comment-text`) terlihat | `cypress/e2e/TC-COMM-01.cy.js` |
| **3** | **Comment Management — Tambah Komentar & Rating:** Pengguna memilih nilai rating bintang (`.star-btn`), mengetik komentar pada `#comment-text`, lalu menekan `Submit Comment` | Pengguna berada di halaman detail produk dan formulir ulasan siap diisi | Komentar dan rating tersimpan di database, tampil pada `#comments-list`, dan muncul toast `'Ulasan dan rating berhasil ditambahkan!'` | `cypress/e2e/TC-COMM-01.cy.js` |
| **4** | **Comment Management — Hapus Komentar:** Pengguna menekan tombol `Delete` (`.btn-delete-comment`) pada komentar yang baru dibuat dan mengonfirmasi dialog | Komentar uji sudah tampil pada `#comments-list` di halaman detail produk milik pengguna | Komentar terhapus dari database dan `#comments-list`, serta muncul toast `'Komentar berhasil dihapus.'` | `cypress/e2e/TC-COMM-01.cy.js` |

---

## 7. User-Facing Flow 7 — Filter and Sort System (`FS7`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna membuka `/login`, melakukan autentikasi hingga masuk ke *landing page* (`/products/view/home`), menavigasi ke halaman katalog **Shop** (`/products/catalog`), memilih filter kategori produk yang tersedia pada `#filter-container` (misal `Preloved` atau `Food`), lalu menerapkan opsi pengurutan pada `#sort-select` (`Price: Low → High` atau `Price: High → Low`) hingga daftar kartu produk di katalog tampil terfilter dan terurut sesuai pilihan pengguna.
* **Traceability:** `FS7` (`RQ-015`, `TC28`) — File Spec: `cypress/e2e/TC-FILT-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Filter & Sort — Autentikasi, Landing Page & Akses Katalog:** Pengguna membuka `/login`, login kredensial valid ke `/products/view/home`, lalu membuka halaman `/products/catalog` | Pengguna berada dalam status belum login (`guest`) di `/login` dan database memuat variasi produk | Pengguna berhasil login, halaman `/products/catalog` terbuka, dan `#filter-container` serta `#sort-select` terlihat | `cypress/e2e/TC-FILT-01.cy.js` |
| **2** | **Filter & Sort — Filter Berdasarkan Kategori:** Pengguna mengklik salah satu kategori pada `.filter-category` di `#filter-container` | Pengguna berada di `/products/catalog` yang memuat beberapa kategori produk | URL memuat parameter `?filter=<Kategori>` dan seluruh kartu produk yang tampil memiliki `data-category` sesuai kategori yang dipilih | `cypress/e2e/TC-FILT-01.cy.js` |
| **3** | **Filter & Sort — Urutkan Hasil Produk:** Pengguna memilih opsi pengurutan pada `#sort-select` (`Price: Low → High` / `Price: High → Low`) | Daftar produk di katalog telah dimuat pada halaman saat ini | URL memuat parameter `sort=...` dan susunan harga pada kartu produk (`data-price`) terurut secara konsisten sesuai opsi pengurutan | `cypress/e2e/TC-FILT-01.cy.js` |

---

## 8. User-Facing Flow 8 — Favorites System (`FS8`)

* **Alur Pengguna (*User-Facing Flow*):** Pengguna membuka `/login`, melakukan autentikasi hingga masuk ke *landing page* (`/products/view/home`), membuka halaman katalog `/products/catalog`, menekan tombol favorit (`.btn-favorite`) pada suatu produk (*toggle on*) hingga muncul toast `'Added to Favorites'`, membuka halaman **My Favorites** (`/my-favorites`) untuk memastikan produk tersimpan tepat satu kali tanpa duplikasi, lalu menekan kembali tombol favorit (`.btn-favorite`) pada halaman `/my-favorites` (*toggle off*) hingga muncul toast `'Removed from Favorites'` dan produk terhapus dari daftar favorit.
* **Traceability:** `FS8` (`RQ-017`, `RQ-018`, `TC30`, `TC31`) — File Spec: `cypress/e2e/TC-FAV-01.cy.js`

| No | Fitur dan Skenario | Precondition | Expected Result | File Script |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Favorites System — Autentikasi & Landing Page:** Pengguna membuka `/login`, mengisi kredensial valid, lalu masuk ke *landing page* | Pengguna berada dalam status belum login (`guest`) di `/login` | Pengguna berhasil login, halaman `/products/view/home` terbuka, dan navigasi ke katalog tersedia | `cypress/e2e/TC-FAV-01.cy.js` |
| **2** | **Favorites System — Aktifkan Favorit (Toggle On):** Pengguna membuka `/products/catalog` dan menekan tombol `.btn-favorite` pada produk target | Pengguna telah login pada sesi aktif dan produk target belum ada di daftar favorit | Record favorit tersimpan di database, tombol berubah menjadi status aktif (`btn-danger`), dan muncul toast `'Added to Favorites'` | `cypress/e2e/TC-FAV-01.cy.js` |
| **3** | **Favorites System — Cek Daftar My Favorites:** Pengguna menavigasi ke halaman `/my-favorites` melalui menu akun (`#user-account` → `My Favorites`) | Produk target baru saja di-*toggle on* oleh pengguna yang sedang login | Halaman `/my-favorites` terbuka dan menampilkan produk target tepat satu kali tanpa duplikasi | `cypress/e2e/TC-FAV-01.cy.js` |
| **4** | **Favorites System — Nonaktifkan Favorit (Toggle Off):** Pengguna menekan kembali tombol `.btn-favorite` pada produk target di `/my-favorites` | Produk target sedang berstatus favorit pada akun pengguna yang login | Record favorit dihapus dari database, muncul toast `'Removed from Favorites'`, dan produk tidak lagi tampil di daftar `/my-favorites` | `cypress/e2e/TC-FAV-01.cy.js` |
