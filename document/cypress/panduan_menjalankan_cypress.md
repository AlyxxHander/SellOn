# Panduan Menjalankan Skrip Cypress — Sellon

Seluruh skrip pengujian *end-to-end* (E2E) ditempatkan secara terpusat pada folder `cypress/e2e/` dan dikonfigurasi melalui [cypress.config.js](file:///d:/Coding%20Stuff/Pemrograman%20Web%20(Personal)/sellon/cypress.config.js).

## 1. Prasyarat Sebelum Menjalankan Cypress
1. **Database MySQL aktif** dan migrasi sudah dijalankan:
   ```powershell
   php artisan migrate
   ```
2. **Storage link tersedia** (untuk tampilan foto produk yang diunggah pada skenario Product Management):
   ```powershell
   php artisan storage:link
   ```
3. **Build aset frontend (Vite)** atau jalankan Vite dev server agar CSS/JS aplikasi termuat:
   ```powershell
   npm run build
   ```
   *(Atau jalankan `npm run dev` di terminal terpisah).*
4. **Jalankan server lokal Laravel** pada `http://127.0.0.1:8000` di terminal terpisah:
   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

> **Catatan Windows PowerShell:** Jika perintah `npx` terblokir *Execution Policy* (`npx.ps1 cannot be loaded`), gunakan `.\node_modules\.bin\cypress.cmd` atau `npx.cmd` sebagai pengganti `npx`.

---

## 2. Daftar 8 Skrip Cypress (Terpusat di `cypress/e2e/`)

| No | Fitur Utama | File Skrip | Alur yang Diuji |
| :---: | :--- | :--- | :--- |
| 1 | **Login** (`FS1`) | `cypress/e2e/TC-LOGIN-01.cy.js` | `/login` → input kredensial → `/products/view/home` |
| 2 | **Register** (`FS2`) | `cypress/e2e/TC-REG-01.cy.js` | `/login` → `/register` → isi data mahasiswa → `/verify` |
| 3 | **Forgot Password** (`FS3`) | `cypress/e2e/TC-FORGOT-01.cy.js` | `/login` → `/password/forgot` → `/password/reset/{token}` → `/login` → `/products/view/home` |
| 4 | **Profile Management** (`FS4`) | `cypress/e2e/TC-PROF-01.cy.js` | `/login` → `/products/view/home` → `/profile` → `/profile/{id}/edit` → simpan & verifikasi |
| 5 | **Product Management** (`FS5`) | `cypress/e2e/TC-PROD-01.cy.js` | `/login` → `/products/view/home` → `/users/my-products` → Create → Edit → Delete |
| 6 | **Comment Management** (`FS6`) | `cypress/e2e/TC-COMM-01.cy.js` | `/login` → `/products/view/home` → `/users/my-products` → `/products/{id}` → Tambah & Hapus Ulasan |
| 7 | **Filter & Sort System** (`FS7`) | `cypress/e2e/TC-FILT-01.cy.js` | `/login` → `/products/view/home` → `/products/catalog` → Filter Kategori → Sort Harga |
| 8 | **Favorites System** (`FS8`) | `cypress/e2e/TC-FAV-01.cy.js` | `/login` → `/products/view/home` → `/products/catalog` (Toggle On) → `/my-favorites` (Cek & Toggle Off) |

---

## 3. Cara Menjalankan Setiap Skrip Cypress (Mode Headless / CLI)

Buka terminal baru di root proyek `sellon`, lalu jalankan perintah berikut sesuai skrip yang ingin diuji:

1. **Login (`FS1`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-LOGIN-01.cy.js"
   ```
2. **Register (`FS2`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-REG-01.cy.js"
   ```
3. **Forgot Password (`FS3`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-FORGOT-01.cy.js"
   ```
4. **Profile Management (`FS4`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-PROF-01.cy.js"
   ```
5. **Product Management (`FS5`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-PROD-01.cy.js"
   ```
6. **Comment Management (`FS6`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-COMM-01.cy.js"
   ```
7. **Filter & Sort System (`FS7`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-FILT-01.cy.js"
   ```
8. **Favorites System (`FS8`)**
   ```powershell
   .\node_modules\.bin\cypress.cmd run --spec "cypress/e2e/TC-FAV-01.cy.js"
   ```

---

## 4. Menjalankan Semua Skrip atau Mode Interaktif (GUI)

* **Menjalankan seluruh 8 skrip sekaligus (headless):**
  ```powershell
  .\node_modules\.bin\cypress.cmd run
  ```
* **Membuka Cypress Test Runner GUI (untuk melihat langkah klik secara visual):**
  ```powershell
  .\node_modules\.bin\cypress.cmd open
  ```
  Pilih **E2E Testing** → pilih browser (Chrome/Electron) → klik salah satu file `.cy.js` untuk menjalankannya.
