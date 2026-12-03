// ============================================================
// TC-FAV-01 — Favorites System (FS8)
// Satu perjalanan end-to-end: pengguna login di /login hingga
// landing page, toggle on favorit produk di katalog, cek daftar
// di /my-favorites, lalu toggle off favorit hingga terhapus.
// ============================================================

const BASE_URL = 'http://127.0.0.1:8000'
const TEST_USER = {
  email: 'admin1@webmail.umm.ac.id',
  password: 'ADMIN123',
  name: 'Azka Ryan Pradipta',
  nim: '202210370311001',
  major: 'Informatika',
  whatsapp_no: '081234567890',
}

let targetProductName = ''
let targetProductId = ''

describe('TC-008-FAV — Favorites System (FS8)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
    cy.task('ensureVerifiedUser', TEST_USER)
    cy.task('ensureUserProduct', { email: TEST_USER.email })
  })

  beforeEach(() => {
    // Ukuran tetap supaya layout tidak bergeser antar mesin
    cy.viewport(1440, 900)
  })

  it('1. Autentikasi & Landing Page: buka /login, login kredensial valid, masuk ke beranda', () => {
    cy.visit(`${BASE_URL}/login`)
    cy.get('#email').clear().type(TEST_USER.email)
    cy.get('#password').clear().type(TEST_USER.password)
    cy.get('#form-login button[type="submit"]').click()

    cy.url().should('include', '/products/view/home')
    cy.get('#toast-container').should('contain.text', 'Welcome back!')

    cy.wait(2000)
  })

  it('2. Aktifkan Favorit (Toggle On): buka katalog dan tandai produk sebagai favorit', () => {
    cy.contains('a.nav-link', 'Shop').click()
    cy.url().should('include', '/products/catalog')

    // Pastikan produk pertama belum dalam status favorit sebelum memulai toggle on
    cy.get('#product-grid .square-product-card')
      .first()
      .find('.btn-favorite')
      .then(($btn) => {
        if ($btn.hasClass('btn-danger')) {
          cy.wrap($btn).click()
          cy.get('#toast-container').should('contain.text', 'Removed from Favorites')
        }
      })

    cy.get('#product-grid .square-product-card')
      .first()
      .then(($card) => {
        targetProductName = $card.find('h3').text().trim()
        targetProductId = $card.find('.btn-favorite').attr('data-id')

        cy.wrap($card).find('.btn-favorite').click()
        cy.get('#toast-container').should('contain.text', 'Added to Favorites')
      })

    cy.wait(2000)
  })

  it('3. Cek Daftar My Favorites: buka /my-favorites dan pastikan tampil tanpa duplikasi', () => {
    cy.get('#user-account').click()
    cy.get('#user-menu a[href*="/my-favorites"]').click()
    cy.url().should('include', '/my-favorites')

    cy.get(`.btn-favorite[data-id="${targetProductId}"]`).should('have.length', 1)
    cy.contains('#product-favorite-container h3', targetProductName).should('be.visible')

    cy.wait(2000)
  })

  it('4. Nonaktifkan Favorit (Toggle Off): hapus produk dari daftar My Favorites', () => {
    cy.get(`.btn-favorite[data-id="${targetProductId}"]`).click()
    cy.get('#toast-container').should('contain.text', 'Removed from Favorites')
    cy.get(`.btn-favorite[data-id="${targetProductId}"]`).should('not.exist')
  })
})
