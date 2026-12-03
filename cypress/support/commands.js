// Custom commands untuk alur E2E Sellon

/**
 * Alur awal wajib (non-guest):
 * Buka /login -> isi email & password -> submit -> verifikasi masuk ke landing page (/products/view/home)
 */
Cypress.Commands.add("loginToLandingPage", (email, password) => {
  cy.visit("/login");
  cy.get("#form-login").should("be.visible");
  cy.get("#email").clear().type(email);
  cy.get("#password").clear().type(password);
  cy.get('#form-login button[type="submit"]').click();

  cy.url().should("include", "/products/view/home");
  cy.get("#toast-container").should("contain.text", "Welcome back!");
});
