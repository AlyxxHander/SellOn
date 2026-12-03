// ============================================================
// TC-FILT-01 — Filter and Sort System (FS7)
// Satu perjalanan end-to-end: pengguna login di /login hingga
// landing page, buka katalog (/products/catalog), filter produk
// berdasarkan kategori, lalu urutkan hasil berdasarkan harga.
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

describe('TC-007-FILT — Filter and Sort System (FS7)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
    cy.task('ensureVerifiedUser', TEST_USER)
    cy.task('ensureCatalogVariety', { email: TEST_USER.email })
  })

  beforeEach(() => {
    // Ukuran tetap supaya layout tidak bergeser antar mesin
    cy.viewport(1440, 900)
  })

  it('1. Autentikasi, Landing Page & Akses Katalog: login lalu buka /products/catalog', () => {
    cy.visit(`${BASE_URL}/login`)
    cy.get('#email').clear().type(TEST_USER.email)
    cy.get('#password').clear().type(TEST_USER.password)
    cy.get('#form-login button[type="submit"]').click()

    cy.url().should('include', '/products/view/home')
    cy.get('#toast-container').should('contain.text', 'Welcome back!')

    cy.contains('a.nav-link', 'Shop').click()
    cy.url().should('include', '/products/catalog')
    cy.get('#filter-container').should('be.visible')
    cy.get('#sort-select').should('be.visible')

    cy.wait(2000)
  })

  it('2. Filter Berdasarkan Kategori: pilih kategori Preloved dan verifikasi daftar produk', () => {
    cy.get('#filter-container .filter-category[data-filter="Preloved"]').click()
    cy.url().should('include', 'filter=Preloved')

    cy.get('#product-grid .square-product-card').should('have.length.at.least', 1)
    cy.get('#product-grid .square-product-card').each(($card) => {
      expect($card.attr('data-category')).to.equal('Preloved')
    })

    cy.wait(2000)
  })

  it('3. Urutkan Hasil Produk: pilih Price: Low → High dan verifikasi urutan harga', () => {
    cy.get('#sort-select').select('Price: Low → High')
    cy.url().should('include', 'sort=')

    cy.get('#product-grid .square-product-card').then(($cards) => {
      const prices = [...$cards].map((el) => Number(el.getAttribute('data-price')))
      const sortedPrices = [...prices].sort((a, b) => a - b)
      expect(prices).to.deep.equal(sortedPrices)
    })
  })
})
