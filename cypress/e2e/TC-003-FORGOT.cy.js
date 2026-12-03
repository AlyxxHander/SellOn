// ============================================================
// TC-FORGOT-01 — Forgot Password (FS3)
// Satu perjalanan end-to-end: pengguna membuka /login, menuju
// /password/forgot, mengirim permintaan reset password, membuka
// tautan reset valid, menyimpan password baru, lalu login ulang.
// ============================================================

const BASE_URL = 'http://127.0.0.1:8000'
const UNIQUE_SUFFIX = String(Date.now()).slice(-6)
const FORGOT_USER = {
  email: `forgot_${UNIQUE_SUFFIX}@webmail.umm.ac.id`,
  password: 'OldPassword123',
  name: `User Forgot ${UNIQUE_SUFFIX}`,
  nim: `202310370${UNIQUE_SUFFIX}`,
  major: 'Informatika',
  whatsapp_no: '081234567891',
}
const NEW_PASSWORD = 'NewPassword123'

describe('TC-003-FORGOT — Forgot Password (FS3)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
    cy.task('ensureVerifiedUser', FORGOT_USER)
  })

  beforeEach(() => {
    // Ukuran tetap supaya layout tidak bergeser antar mesin
    cy.viewport(1440, 900)
  })

  it('1. Navigasi dari Halaman Login: buka /login lalu klik Lupa kata sandi?', () => {
    cy.visit(`${BASE_URL}/login`)
    cy.contains('a', 'Lupa kata sandi?').click()

    cy.url().should('include', '/password/forgot')
    cy.get('#forgot_password_form').should('be.visible')
    cy.get('#email').should('be.visible')

    cy.wait(2000)
  })

  it('2. Kirim Permintaan Tautan Reset: isi email terdaftar dan tekan Verifikasi Email', () => {
    cy.get('#email').clear().type(FORGOT_USER.email)
    cy.get('#forgot_password_form button[type="submit"]').click()

    cy.url().should('include', '/password/forgot')

    cy.wait(2000)
  })

  it('3. Input & Simpan Kata Sandi Baru: buka tautan reset valid dan simpan password baru', () => {
    cy.task('createPasswordResetUrl', { email: FORGOT_USER.email }).then((resetUrl) => {
      cy.visit(`${BASE_URL}${resetUrl}`)
      cy.get('input[name="token"]').should('exist')
      cy.get('input[name="email"][type="hidden"]').should('have.value', FORGOT_USER.email)

      cy.get('#password').clear().type(NEW_PASSWORD)
      cy.get('#password_confirmation').clear().type(NEW_PASSWORD)
      cy.contains('button', 'Reset Password').click()
    })

    cy.url().should('include', '/login')

    cy.wait(2000)
  })

  it('4. Verifikasi Login dengan Kata Sandi Baru: masuk ke /products/view/home', () => {
    cy.get('#email').clear().type(FORGOT_USER.email)
    cy.get('#password').clear().type(NEW_PASSWORD)
    cy.get('#form-login button[type="submit"]').click()

    cy.url().should('include', '/products/view/home')
    cy.get('#toast-container').should('contain.text', 'Welcome back!')
  })
})
