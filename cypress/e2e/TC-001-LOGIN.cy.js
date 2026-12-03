// ============================================================
// TC-LOGIN-01 — Login (FS1)
// Satu perjalanan end-to-end: pengguna membuka halaman /login,
// mengisi email kampus resmi dan kata sandi valid, lalu submit
// hingga dialihkan ke landing page (/products/view/home).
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

describe('TC-001-LOGIN — Login (FS1)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
    cy.task('ensureVerifiedUser', TEST_USER)
  })

  beforeEach(() => {
    // Ukuran tetap supaya layout tidak bergeser antar mesin
    cy.viewport(1440, 900)
  })

  it('1. Buka Halaman Login: /login terbuka dan formulir autentikasi tampil', () => {
    cy.visit(`${BASE_URL}/login`)
    cy.get('#login-view').should('be.visible')
    cy.get('#email').should('be.visible')
    cy.get('#password').should('be.visible')
    cy.get('#form-login button[type="submit"]')
      .should('be.visible')
      .and('contain.text', 'Login')

    cy.wait(2000)
  })

  it('2. Input Kredensial Valid: kolom email kampus dan kata sandi terisi tanpa galat', () => {
    cy.get('#email').clear().type(TEST_USER.email).should('have.value', TEST_USER.email)
    cy.get('#password').clear().type(TEST_USER.password).should('have.value', TEST_USER.password)
    cy.get('#err-login-email').should('have.class', 'hidden')
    cy.get('#err-login-password').should('have.class', 'hidden')

    cy.wait(2000)
  })

  it('3. Submit & Masuk ke Landing Page: dialihkan ke /products/view/home dengan toast sukses', () => {
    cy.get('#form-login button[type="submit"]').click()

    cy.url().should('include', '/products/view/home')
    cy.get('#toast-container').should('contain.text', 'Welcome back!')
  })
})
