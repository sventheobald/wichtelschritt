# Wichtelschritt – Onlineshop für Lauflernschuhe (MVP)

Studienprojekt im Modul „Projekt: Einstieg in die Web-Programmierung“ (IU).
Der Shop ist erfunden; Marke, Produkte, Preise und Bestände sind synthetische Testdaten.

## Stand

- Fertig: Katalog mit Startseite und Angeboten, Kategorien mit Unterkategorien,
  Filter nach Art und Größe, Sortierung, Seitenaufteilung, Produktseite mit
  Größenwahl und Grundpreis, Suche.
- Als Nächstes: Warenkorb, Registrierung und Login, Check-out mit simuliertem
  PayPal-Anbieter, Admin-Bereich.

## Technik

PHP 8.3 oder neuer ohne Framework, SQLite über PDO, HTML-Templates in PHP,
eigenes CSS ohne externe Schriften oder Skripte. Kein Composer und keine
zusätzlichen Pakete nötig.

## Einrichten auf dem Mac

PHP einmalig installieren (Homebrew): `brew install php`

Im Terminal:

```bash
cd ~/Studium/"Projekt Webprogrammierung"/wichtelschritt
php -v                                          # muss 8.3 oder neuer sein
php bin/init-db.php                             # Datenbank anlegen und Testdaten laden
php -S 127.0.0.1:8000 -t public public/index.php
```

Dann im Browser http://127.0.0.1:8000 öffnen. Der Server läuft, bis man im
Terminal Ctrl+C drückt; in dieses Fenster nichts anderes eintippen.

Tests (in einem zweiten Terminal-Tab): `php tests/KatalogTest.php`

## Aufbau

| Datei | Aufgabe |
| --- | --- |
| `public/index.php` | Einstiegspunkt (Front Controller), Session-Cookie, Header |
| `public/css/style.css` | Gestaltung |
| `src/app.php` | Routen und Seitenlogik: Startseite, Kategorie, Produkt, Suche |
| `src/repository.php` | Alle SQL-Abfragen des Katalogs |
| `src/db.php` | Datenbankverbindung, Schema, Testdaten |
| `src/helpers.php` | Ausgabe-Maskierung, Preis-, Grundpreis- und Größenformat, Templates, CSRF |
| `templates/` | HTML-Vorlagen |
| `data/schema.sql` | Die 7 Tabellen des Datenmodells |
| `data/seed_products.json` | 30 synthetische Produkte |
| `config.php` | Einstellungen |
| `bin/init-db.php` | Datenbank neu anlegen |
| `tests/KatalogTest.php` | Funktions- und Sicherheitstests |
| `docs/KI-Protokoll.md` | Wo und wie KI geholfen hat |

Die Datenbank liegt in `var/` und damit außerhalb des öffentlich erreichbaren Ordners `public/`.

## Sicherheit im Code

- SQL nur mit vorbereiteten Abfragen (PDO, Platzhalter `?`); die Sortierung kommt aus einer festen Liste; `%` und `_` in Suchbegriffen werden maskiert.
- Jede Ausgabe läuft über `e()` (`htmlspecialchars`) – Schutz vor XSS.
- CSRF-Token für alle künftigen POST-Formulare: `csrf_field()` im Formular, `csrf_valid()` beim Verarbeiten.
- Session-Cookie mit HttpOnly und SameSite=Lax; `SHOP_COOKIE_SECURE=1` setzt zusätzlich Secure (bei HTTPS).
- Sicherheitsheader mit Content-Security-Policy; keine externen Schriften oder Skripte, damit keine Daten an Dritte gehen.
- Passwörter werden mit `password_hash()` gespeichert (folgt mit dem Login).
