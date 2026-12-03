// ============================================================
// TC-REG-01 — Register (FS2)
// Satu perjalanan end-to-end: pengguna baru membuka /login,
// menavigasi ke /register, mengisi data mahasiswa kampus valid,
// lalu submit hingga diarahkan ke halaman verifikasi email (/verify).
// ============================================================

const BASE_URL = 'http://127.0.0.1:8000'
const UNIQUE_SUFFIX = String(Date.now()).slice(-6)
const NEW_USER = {
  name: `Mahasiswa Uji ${UNIQUE_SUFFIX}`,
  nim: `202210370${UNIQUE_SUFFIX}`,
  major: 'Informatika',
  email: `cypress_${UNIQUE_SUFFIX}@webmail.umm.ac.id`,
  whatsapp_no: '081234567890',
  password: 'Password123',
}

describe('TC-002-REG — Register (FS2)', { testIsolation: false }, () => {
  before(() => {
    cy.clearCookies()
    cy.clearLocalStorage()
  })

  beforeEach(() => {
    // Ukuran tetap supaya layout tidak bergeser antar mesin
    cy.viewport(1440, 900)
  })

  it('1. Navigasi ke Halaman Pendaftaran: buka /login lalu menuju /register', () => {
    cy.visit(`${BASE_URL}/login`)
    cy.contains('a', 'Register here').click()

    cy.url().should('include', '/register')
    cy.get('#form-register').should('be.visible')
    cy.get('#name').should('be.visible')
    cy.get('#nim').should('be.visible')
    cy.get('#major').should('be.visible')
    cy.get('#email').should('be.visible')
    cy.get('#whatsapp_no').should('be.visible')
    cy.get('#password').should('be.visible')
    cy.get('#password_confirmation').should('be.visible')

    cy.wait(2000)
  })

  it('2. Input Data Mahasiswa Kampus: isi seluruh kolom wajib dengan format valid', () => {
    cy.get('#name').clear().type(NEW_USER.name).should('have.value', NEW_USER.name)
    cy.get('#nim').clear().type(NEW_USER.nim).should('have.value', NEW_USER.nim)
    cy.get('#major').clear().type(NEW_USER.major).should('have.value', NEW_USER.major)
    cy.get('#email').clear().type(NEW_USER.email).should('have.value', NEW_USER.email)
    cy.get('#whatsapp_no').clear().type(NEW_USER.whatsapp_no).should('have.value', NEW_USER.whatsapp_no)
    cy.get('#password').clear().type(NEW_USER.password)
    cy.get('#password_confirmation').clear().type(NEW_USER.password)

    cy.wait(2000)
  })

  it('3. Submit Pendaftaran & Auto-Login: diarahkan ke /verify dengan toast akun berhasil dibuat', () => {
    cy.get('#form-register button[type="submit"]').click()

    cy.url().should('include', '/verify')
    cy.get('#toast-container').should(
      'contain.text',
      'Akun berhasil dibuat! Cek inbox email kampus Anda untuk verifikasi.'
    )
  })
})
