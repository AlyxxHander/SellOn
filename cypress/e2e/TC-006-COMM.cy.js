// ============================================================
// TC-COMM-01 — Comment Management (FS6)
// Satu perjalanan end-to-end: pengguna login di /login hingga
// landing page, buka detail produk miliknya, tambah rating dan
// komentar, lalu hapus komentar tersebut dari daftar ulasan.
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
const COMMENT_TEXT = `Ulasan Cypress ${Date.now()} - Produk sangat sesuai deskripsi.`

describe('TC-006-COMM — Comment Management (FS6)', { testIsolation: false }, () => {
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

  it('2. Buka Halaman Detail Produk: buka detail produk milik akun melalui Dashboard', () => {
    cy.contains('a.nav-link', 'Dashboard').click()
    cy.url().should('include', '/users/my-products')

    cy.get('.rectangle-product-card a[href*="/products/"]').first().click()
    cy.url().should('match', /\/products\/\d+$/)
    cy.get('#comment-form').should('be.visible')

    cy.wait(2000)
  })

  it('3. Tambah Komentar & Rating: pilih bintang rating, isi ulasan, dan submit', () => {
    cy.get('#star-rating-container .star-btn[data-value="4"]').click()
    cy.get('#rating-input').should('have.value', '4')
    cy.get('#comment-text').clear().type(COMMENT_TEXT)
    cy.get('#comment-form button[type="submit"]').click()

    cy.wait(2000)

    cy.get('#toast-container').should('contain.text', 'Ulasan dan rating berhasil ditambahkan!')
    cy.get('#comments-list').should('contain.text', COMMENT_TEXT)
  })

  it('4. Hapus Komentar: klik Delete pada komentar baru dan konfirmasi penghapusan', () => {
    cy.on('window:confirm', () => true)
    cy.contains('#comments-list > div', COMMENT_TEXT).within(() => {
      cy.get('.btn-delete-comment').click()
    })

    cy.get('#toast-container').should('contain.text', 'Komentar berhasil dihapus.')
    cy.get('#comments-list').should('not.contain.text', COMMENT_TEXT)
  })
})
