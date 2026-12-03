// ============================================================
// TC-PROF-01 — Profile Management (FS4)
// Satu perjalanan end-to-end: pengguna login di /login hingga
// landing page, membuka halaman profil, mengedit nama dan nomor
// WhatsApp, lalu menyimpan dan memverifikasi pembaruan profil.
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
const UPDATED_NAME = 'Azka Ryan Pradipta Updated'
const UPDATED_WHATSAPP = '081299988877'

describe('TC-004-PROF — Profile Management (FS4)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
    cy.task('ensureVerifiedUser', TEST_USER)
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

  it('2. Buka Halaman Profil: klik dropdown akun lalu pilih My Profile', () => {
    cy.get('#user-account').click()
    cy.get('#user-menu').should('not.have.class', 'hidden')
    cy.get('#user-menu a[href*="/profile"]').click()

    cy.url().should('include', '/profile')
    cy.contains('h1', TEST_USER.name).should('be.visible')

    cy.wait(2000)
  })

  it('3. Buka & Ubah Data Edit Profil: klik Edit Profile lalu ubah nama dan WhatsApp', () => {
    cy.contains('a', 'Edit Profile').click()
    cy.url().should('match', /\/profile\/\d+\/edit$/)
    cy.get('#form-profile').should('be.visible')

    cy.get('#name').clear().type(UPDATED_NAME).should('have.value', UPDATED_NAME)
    cy.get('#whatsapp_no').clear().type(UPDATED_WHATSAPP).should('have.value', UPDATED_WHATSAPP)

    cy.wait(2000)
  })

  it('4. Simpan Pembaruan Profil: simpan perubahan dan verifikasi data terbaru tampil', () => {
    cy.get('#form-profile button[type="submit"]').click()

    cy.url().should('match', /\/profile\/\d+$/)
    cy.get('#toast-container').should('contain.text', 'Profil berhasil diperbarui!')
    cy.contains('h1', UPDATED_NAME).should('be.visible')
    cy.contains(UPDATED_WHATSAPP).should('be.visible')

    // Kembalikan data profil ke nilai awal agar data uji tetap bersih
    cy.contains('a', 'Edit Profile').click()
    cy.get('#name').clear().type(TEST_USER.name)
    cy.get('#whatsapp_no').clear().type(TEST_USER.whatsapp_no)
    cy.get('#form-profile button[type="submit"]').click()
    cy.get('#toast-container').should('contain.text', 'Profil berhasil diperbarui!')
  })
})
