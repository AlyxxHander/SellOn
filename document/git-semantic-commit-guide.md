# Panduan Semantic Commit Unit Testing (`unit_testing`)

Dokumen ini berisi panduan langkah demi langkah dan seluruh perintah `git add` serta `git commit` menggunakan format **Semantic Commit (Conventional Commits)** untuk ke-11 file unit/feature testing di folder `tests/Feature/`.

---

## 1. Apa Itu Semantic Commit?

**Semantic Commit** (mengacu pada standar *Conventional Commits*) adalah aturan penulisan pesan commit agar riwayat Git rapi, mudah dibaca, dan jelas maksud perubahannya.

Format dasarnya:

```text
<type>(<scope>): <description>
```

Penjelasan bagiannya:
- **`<type>`**: Jenis perubahan. Karena seluruh file kali ini adalah pengujian, tipenya adalah **`test`**.
- **`<scope>`**: Bagian/fitur yang diuji (ditulis huruf kecil, misal: `register`, `login`, `product`, `comment`).
- **`<description>`**: Ringkasan singkat perubahan dalam bahasa Inggris, diawali huruf kecil, menggunakan kata kerja bentuk dasar (*imperative*, misal `add ...`), dan tanpa tanda titik di akhir.

Contoh:
```text
test(login): add user login feature test for verified credentials
```

---

## 2. Persiapan Sebelum Commit

Jalankan perintah berikut terlebih dahulu di terminal pada root project:

```bash
# 1. Pastikan berada di branch unit_testing
git checkout unit_testing

# 2. Cek status file saat ini
git status
```

> **Catatan Penting:**
> - Folder pengujian yang aktif di repository ini adalah **`tests/Feature/`** (bukan `test/Feature/`).
> - Saat ini di workspace terdapat file lain yang belum di-commit (seperti `app/Http/Controllers/ProductController.php`, `public/uploads/products/...`, `tests/backup/`, serta file panduan `.md` ini). **Jangan gunakan `git add .`**, melainkan gunakan `git add <path-file>` sesuai daftar di bawah agar setiap commit bersih dan spesifik.
> - Jika suatu saat salah memasukkan file ke staging area, batalkan dengan:
>   ```bash
>   git reset HEAD <path-file>
>   ```

---

## 3. Daftar Perintah `git add` & `git commit` (Sesuai Urutan)

Jalankan perintah di bawah ini **satu per satu secara berurutan**.

### Commit 1 — Fitur: Register (`UserControllerRegisterTest.php`)
> **Catatan:** File `tests/Feature/UserControllerRegisterTest.php` sebelumnya pernah di-commit lalu dipindahkan ke `tests/Feature/1-Register/UserControllerRegisterTest.php`. Perintah di bawah sekaligus men-stage penghapusan file lama agar Git mencatatnya sebagai pemindahan/pembaruan yang bersih.

```bash
git add tests/Feature/UserControllerRegisterTest.php tests/Feature/1-Register/UserControllerRegisterTest.php
git commit -m "test(register): add user registration and email verification feature test"
```

---

### Commit 2 — Fitur: Login (`UserControllerLoginTest.php`)

```bash
git add tests/Feature/2-Login/UserControllerLoginTest.php
git commit -m "test(login): add user login feature test for verified credentials"
```

---

### Commit 3 — Fitur: Forgot Password (`UserControllerResetPasswordTest.php`)

```bash
git add tests/Feature/3-ForgotPassword/UserControllerResetPasswordTest.php
git commit -m "test(forgot-password): add password reset feature test"
```

---

### Commit 4 — Fitur: Profile Management (`UserControllerUpdateProfileTest.php`)

```bash
git add tests/Feature/4-ProfileManagement/UserControllerUpdateProfileTest.php
git commit -m "test(profile): add profile update and email re-verification feature test"
```

---

### Commit 5 — Fitur: Product Management — Store (`ProductControllerStoreTest.php`)

```bash
git add tests/Feature/5-ProductManagement/ProductControllerStoreTest.php
git commit -m "test(product): add product creation and image upload feature test"
```

---

### Commit 6 — Fitur: Product Management — Update (`ProductControllerUpdateTest.php`)

```bash
git add tests/Feature/5-ProductManagement/ProductControllerUpdateTest.php
git commit -m "test(product): add product update and image replacement feature test"
```

---

### Commit 7 — Fitur: Product Management — Destroy (`ProductControllerDestroyTest.php`)

```bash
git add tests/Feature/5-ProductManagement/ProductControllerDestroyTest.php
git commit -m "test(product): add product deletion and image cleanup feature test"
```

---

### Commit 8 — Fitur: Comment Management — Store (`ProductCommentControllerStoreTest.php`)

```bash
git add tests/Feature/6-CommentManagement/ProductCommentControllerStoreTest.php
git commit -m "test(comment): add comment creation feature test"
```

---

### Commit 9 — Fitur: Comment Management — Destroy (`ProductCommentControllerDestroyTest.php`)

```bash
git add tests/Feature/6-CommentManagement/ProductCommentControllerDestroyTest.php
git commit -m "test(comment): add comment deletion by owner feature test"
```

---

### Commit 10 — Fitur: Filter and Sort System (`UserControllerMyProductsTest.php`)

```bash
git add tests/Feature/7-FilterAndSortSystem/UserControllerMyProductsTest.php
git commit -m "test(filter-sort): add my products category filter feature test"
```

---

### Commit 11 — Fitur: Favorite System (`FavoriteControllerToggleTest.php`)

```bash
git add tests/Feature/8-FavoriteSystem/FavoriteControllerToggleTest.php
git commit -m "test(favorite): add favorite toggle feature test"
```

---

## 4. Verifikasi & Push Setelah Semua Commit Selesai

Setelah ke-11 commit di atas dijalankan, periksa hasilnya dengan perintah berikut:

```bash
# Lihat 11 commit terakhir secara ringkas
git log --oneline -n 12

# Pastikan tidak ada file unit test yang tertinggal
git status

# (Opsional) Push branch unit_testing ke remote repository
git push -u origin unit_testing
```

---

## 5. Ringkasan Urutan Commit

| No | Fitur | Scope | File Target | Pesan Semantic Commit |
|---:|---|---|---|---|
| 1 | Register | `register` | `tests/Feature/1-Register/UserControllerRegisterTest.php` | `test(register): add user registration and email verification feature test` |
| 2 | Login | `login` | `tests/Feature/2-Login/UserControllerLoginTest.php` | `test(login): add user login feature test for verified credentials` |
| 3 | Forgot Password | `forgot-password` | `tests/Feature/3-ForgotPassword/UserControllerResetPasswordTest.php` | `test(forgot-password): add password reset feature test` |
| 4 | Profile Management | `profile` | `tests/Feature/4-ProfileManagement/UserControllerUpdateProfileTest.php` | `test(profile): add profile update and email re-verification feature test` |
| 5 | Product Management | `product` | `tests/Feature/5-ProductManagement/ProductControllerStoreTest.php` | `test(product): add product creation and image upload feature test` |
| 6 | Product Management | `product` | `tests/Feature/5-ProductManagement/ProductControllerUpdateTest.php` | `test(product): add product update and image replacement feature test` |
| 7 | Product Management | `product` | `tests/Feature/5-ProductManagement/ProductControllerDestroyTest.php` | `test(product): add product deletion and image cleanup feature test` |
| 8 | Comment Management | `comment` | `tests/Feature/6-CommentManagement/ProductCommentControllerStoreTest.php` | `test(comment): add comment creation feature test` |
| 9 | Comment Management | `comment` | `tests/Feature/6-CommentManagement/ProductCommentControllerDestroyTest.php` | `test(comment): add comment deletion by owner feature test` |
| 10 | Filter and Sort System | `filter-sort` | `tests/Feature/7-FilterAndSortSystem/UserControllerMyProductsTest.php` | `test(filter-sort): add my products category filter feature test` |
| 11 | Favorite System | `favorite` | `tests/Feature/8-FavoriteSystem/FavoriteControllerToggleTest.php` | `test(favorite): add favorite toggle feature test` |
