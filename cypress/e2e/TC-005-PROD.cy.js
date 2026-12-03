// ============================================================
// TC-PROD-01 — Product Management (FS5)
// Satu perjalanan end-to-end: penjual login di /login hingga
// landing page, buka /users/my-products, tambah produk baru,
// edit produk tersebut, lalu hapus produk dari daftar.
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

const UNIQUE_SUFFIX = String(Date.now()).slice(-5)
const PRODUCT_NAME = `Buku Cypress ${UNIQUE_SUFFIX}`
const UPDATED_PRODUCT_NAME = `Buku Cypress Edited ${UNIQUE_SUFFIX}`

describe('TC-005-PROD — Product Management (FS5)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
    cy.task('ensureVerifiedUser', TEST_USER)
  })

  beforeEach(() => {
    // Ukuran tetap supaya layout tidak bergeser antar mesin
    cy.viewport(1440, 900)
  })

  it('1. Autentikasi & Landing Page: buka /login, login penjual terverifikasi, masuk ke beranda', () => {
    cy.visit(`${BASE_URL}/login`)
    cy.get('#email').clear().type(TEST_USER.email)
    cy.get('#password').clear().type(TEST_USER.password)
    cy.get('#form-login button[type="submit"]').click()

    cy.url().should('include', '/products/view/home')
    cy.get('#toast-container').should('contain.text', 'Welcome back!')

    cy.wait(2000)
  })

  it('2. Buka Form Tambah Produk: navigasi ke /users/my-products lalu klik Add Product', () => {
    cy.contains('a.nav-link', 'Dashboard').click()
    cy.url().should('include', '/users/my-products')

    cy.contains('a', 'Add Product').click()
    cy.url().should('include', '/products/create')
    cy.get('#form-product').should('be.visible')

    cy.wait(2000)
  })

  it('3. Tambah & Simpan Produk Baru: unggah foto, isi atribut valid, dan simpan', () => {
    cy.get('input.file-input[data-box="1"]').selectFile('cypress/fixtures/sample-product.png', {
      force: true,
    })
    cy.get('#name').clear().type(PRODUCT_NAME)
    cy.get('#category').select('Preloved')
    cy.get('#price').clear().type('45000')
    cy.get('#stock').clear().type('3')
    cy.get('input[name="condition"][value="Used - Good"]').check({ force: true })
    cy.get('#description')
      .clear()
      .type('Buku kalkulus kondisi sangat baik, siap pakai untuk kuliah.')

    cy.contains('button', 'Save Product').click()
    cy.url().should('include', '/products/view/home')
    cy.get('#toast-container').should('contain.text', 'Product has been successfully saved!')

    cy.wait(2000)
  })

  it('4. Edit Produk: buka /users/my-products, ubah data produk uji, dan simpan perubahan', () => {
    cy.contains('a.nav-link', 'Dashboard').click()
    cy.url().should('include', '/users/my-products')

    cy.contains('.rectangle-product-card', PRODUCT_NAME).within(() => {
      cy.get('a[href*="/edit"]').click()
    })

    cy.url().should('match', /\/products\/\d+\/edit$/)
    cy.get('#name').clear().type(UPDATED_PRODUCT_NAME)
    cy.get('#price').clear().type('55000')
    cy.contains('button', 'Save Changes').click()

    cy.url().should('include', '/users/my-products')
    cy.get('#toast-container').should('contain.text', 'Product updated successfully!')
    cy.contains('.rectangle-product-card', UPDATED_PRODUCT_NAME).should('be.visible')

    cy.wait(2000)
  })

  it('5. Hapus Produk: hapus produk uji dari /users/my-products dan konfirmasi dialog', () => {
    cy.on('window:confirm', () => true)
    cy.contains('.rectangle-product-card', UPDATED_PRODUCT_NAME).within(() => {
      cy.get('form[action*="/products/delete/"] button[type="submit"]').click()
    })

    cy.url().should('include', '/users/my-products')
    cy.get('#toast-container').should('contain.text', 'Product deleted successfully!')
    cy.contains('.rectangle-product-card', UPDATED_PRODUCT_NAME).should('not.exist')
  })
})
