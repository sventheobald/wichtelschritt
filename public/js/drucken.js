// Druckknopf auf den Rechtsseiten (inline-JavaScript ist per CSP verboten).
document.querySelectorAll('[data-drucken]').forEach((knopf) => {
  knopf.hidden = false;
  knopf.addEventListener('click', () => window.print());
});
