// Fortschreitende Verbesserung: Ohne JavaScript wird das Formular normal abgeschickt.
document.addEventListener('submit', async (event) => {
  const form = event.target.closest('form[data-warenkorb]');
  if (!form || !window.fetch) return;
  event.preventDefault();

  const knopf = form.querySelector('button');
  knopf.disabled = true;
  try {
    const antwort = await fetch(form.action, { method: 'POST', body: new FormData(form) });
    if (!antwort.ok) throw new Error(antwort.status);
    // Neue Anzahl aus der Antwortseite lesen, so bleibt der Server die einzige Quelle.
    const seite = new DOMParser().parseFromString(await antwort.text(), 'text/html');
    const neu = seite.querySelector('.warenkorb__zahl');
    await fliegen(document.querySelector('.bild--gross img'));
    aktualisieren(neu ? neu.textContent.trim() : null);
    melden();
  } catch (fehler) {
    form.submit(); // Im Fehlerfall klassisch abschicken
  } finally {
    knopf.disabled = false;
  }
});

function fliegen(bild) {
  const ziel = document.querySelector('.warenkorb .icon');
  const ruhig = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!bild || !ziel || ruhig || !bild.animate) return Promise.resolve();

  const start = bild.getBoundingClientRect();
  const ende = ziel.getBoundingClientRect();
  const kopie = bild.cloneNode();
  kopie.className = 'flugbild';
  Object.assign(kopie.style, { left: start.left + 'px', top: start.top + 'px', width: start.width + 'px', height: start.height + 'px' });
  document.body.append(kopie);

  const dx = ende.left + ende.width / 2 - (start.left + start.width / 2);
  const dy = ende.top + ende.height / 2 - (start.top + start.height / 2);
  const flug = kopie.animate([
    { transform: 'translate(0, 0) scale(1)', opacity: 1 },
    { transform: `translate(${dx * 0.5}px, ${dy - 80}px) scale(0.45)`, opacity: 0.9, offset: 0.55 },
    { transform: `translate(${dx}px, ${dy}px) scale(0.06)`, opacity: 0.3 }
  ], { duration: 750, easing: 'cubic-bezier(.5,0,.75,0)' });
  return flug.finished.then(() => kopie.remove());
}

function aktualisieren(anzahl) {
  const link = document.querySelector('.warenkorb');
  const zahl = link.querySelector('.warenkorb__zahl');
  if (anzahl === null) return;
  zahl.textContent = anzahl;
  zahl.hidden = anzahl === '0';
  link.setAttribute('aria-label', `Warenkorb, ${anzahl} Artikel`);
  link.classList.remove('warenkorb--hopp');
  void link.offsetWidth; // Animation neu starten
  link.classList.add('warenkorb--hopp');
}

function melden() {
  const box = document.querySelector('.meldung');
  const name = document.querySelector('h1')?.textContent.trim() ?? 'Artikel';
  box.innerHTML = '';
  const text = document.createElement('p');
  text.textContent = `${name} liegt im Warenkorb.`;
  const weiter = document.createElement('a');
  weiter.href = '/warenkorb';
  weiter.className = 'btn';
  weiter.textContent = 'Zum Warenkorb';
  const zu = document.createElement('button');
  zu.type = 'button';
  zu.className = 'meldung__zu';
  zu.setAttribute('aria-label', 'Hinweis schließen');
  zu.textContent = '×';
  zu.addEventListener('click', () => { box.hidden = true; });
  box.append(text, weiter, zu);
  box.hidden = false;
}

// Galerie: Vorschaubild anklicken tauscht das große Bild, ohne die Seite neu zu laden.
document.addEventListener('click', (event) => {
  const vorschau = event.target.closest('.galerie__vorschau');
  if (!vorschau) return;
  event.preventDefault();
  const gross = document.querySelector('.bild--gross img');
  gross.src = vorschau.dataset.bild;
  gross.alt = vorschau.dataset.alt;
  document.querySelectorAll('.galerie__vorschau').forEach((a) => a.removeAttribute('aria-current'));
  vorschau.setAttribute('aria-current', 'true');
  history.replaceState(null, '', vorschau.href);
});
