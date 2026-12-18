# KI-Protokoll

Die Aufgabenstellung verlangt offenzulegen, an welchen Stellen und wie KI geholfen hat,
wie hilfreich das war und welche kritischen Punkte aufgefallen sind.
Die Tabelle hält fest, was die KI beigetragen und was ich selbst entschieden habe.
Die Spalte „Meine Bewertung“ und die Reflexion schreibe ich selbst.

Werkzeuge: Claude (Anthropic), im Chat und im Sprachgespräch, mit Websuche,
Zugriff auf den Projektordner und einem gemeinsamen Konzept-Dokument;
ChatGPT für die Ausformulierung des diktierten Berichtstexts;
GPT-6.3 Astra für Produktbilder und Logo.

## Verlauf

| Datum | Schritt der Aufgabe | Was die KI beigetragen hat | Meine Entscheidung und Eigenleistung | Wie geprüft | Meine Bewertung |
| --- | --- | --- | --- | --- | --- |
| 14.12.2026 | Aufgabenwahl und Vorgehen | Empfahl das Webforum als schnellste Variante; Vorschlag für Ablauf, rechtliche Regeln (KI-Nutzung, Plagiat, Anonymisierung) und Portfolio-Version | Webshop gewählt | | |
| 14.12.2026 | Zielgruppe, Rollen, Use Cases, Funktionsumfang | Entwurf: 3 Rollen, 17 Use Cases mit Priorität (MoSCoW), MVP und Ausbaustufen | | | |
| 14.12.2026 | Zahlung und Compliance | Recherche und Entwurf zu DSGVO, Gastbestellung (DSK-Beschluss 2022, OLG Hamburg 2025), PCI DSS, PSD2, Button-Lösung, Grundpreis; Zahlungsablauf | PayPal statt Stripe gewählt | Quellen im Konzept verlinkt | |
| 14.12.2026 | Datenmodell | ER-Diagramm mit 7 Tabellen, u. a. Größen als Varianten und Preis-Kopie in Bestellungen | | | |
| 14.12.2026 | Produktdaten | Recherche der Beispiel-API DummyJSON | Idee, Produktdaten per API zu laden | Später verworfen: Die API enthält keine Kinderschuhe | |
| 15.12.2026 | Sortiment und Zielgruppe | Vorschläge für eine Nische; Hinweis, im Bericht nur erfundene Marken zu nutzen | Eingrenzung auf Lauflern- und Kleinkinderschuhe aus eigener Branchenkenntnis | | |
| 15.12.2026 | Shopname | Viele Namensvorschläge aus Märchen | Eigene Recherche: mehrere Vorschläge waren schon vergeben; „Wichtelschritt“ als Arbeitstitel behalten | | |
| 15.12.2026 | UI-Skizzen | 6 Seiten als klickbarer Prototyp; Sichtprüfung mit Korrektur von Umbrüchen und Rahmenhöhen | | | |
| 15.12.2026 | Technik und Datenhaltung | Vergleich PHP, Java und Python sowie SQLite, MySQL und PostgreSQL; zuerst PHP empfohlen, dann Python wegen meiner Vorerfahrung | Zuerst Python mit Flask und SQLite gewählt, später auf PHP umgestellt (siehe unten) | Mitschriften der Sprechstunden | |
| 15.12.2026 | Service-Ideen (Kreativität) | Größenberater vorgeschlagen (Zugabe einstellbar, Startwert 12 mm); Hinweis auf Datensparsamkeit beim Kinderprofil; Empfehlung, die Videoberatung als Ausbaustufe zu führen | Eigene Ideen: Kinderprofil, Fußscan per iPhone-App, Videoberatung. Größenberater und Kinderprofil ins MVP, Fußscan und Videoberatung als Ausbaustufe | | |
| 15.12.2026 | Code-Grundgerüst Katalog | Flask-App, Datenbankschema, 30 synthetische Produkte, Templates, CSS und 19 automatische Tests | | Tests liefen durch; Python-Fassung liegt im Ordner _archiv | |
| 15.12.2026 | Text des Projektberichts | ChatGPT: Ausformulierung des diktierten Textes und Rechtschreibung | Inhalte, Gliederung und Aussagen selbst diktiert; Endfassung selbst gelesen | Gegen den eigenen Projektstand gelesen | |
| 15.12.2026 | Form des Projektberichts | Claude: Umstellung von Ich-Form auf dritte Person laut Prüfungsleitfaden; Formulierungen wie „laut README“ direkt gefasst; Zählfehler „drei Ansätze“ zu „vier“ korrigiert | Auftrag zur reinen Formänderung; Inhalt unverändert | Änderungen selbst gegengelesen | |
| 15.12.2026 | Prüfung der Vorgaben | Prüfungsleitfaden, Aufgabenstellung und Mitschriften zweier Sprechstunden ausgewertet: Ich-Form vermeiden, Abgabe als PDF über myCampus, Code im Anhang oder als öffentlicher GitHub-Link, Python laut Tutor unerwünscht bzw. nur nach Rückfrage | Entscheidung: kein Python, Umstellung auf PHP | Aussagen in den Mitschriften selbst nachgelesen | |
| 15.12.2026 | Umstellung auf PHP | Katalog von Python/Flask nach PHP 8 ohne Framework übertragen: Front Controller, Repository mit PDO, Templates mit Maskierung, CSRF-Hilfen, eigener kleiner Testlauf mit 22 Tests | PHP gewählt (Standard der Aufgabenstellung); PHP selbst per Homebrew installiert | Alle 22 Tests bestanden; Seiten im Browser geprüft | |
| 17.12.2026 | Git und GitHub | Anleitung zu Repository, Branches, Commit, Push und Zusammenführen in VS Code; Hinweis, dass der übergeordnete Ordner „Studium“ ein fremdes Repository enthält | Eigenes Repository „wichtelschritt“ auf GitHub angelegt; Arbeit in Feature-Branches, dann Zusammenführen in main | Stand von main und GitHub verglichen | |
| 17.12.2026 | Warenkorb (UC06) – Eigenleistung | Gerüste mit TODOs, Erklärungen (Session, Arrays, foreach, ??, CSRF), Korrektur meiner Fehler | Funktionen cart_add, cart_show, cart_update, variant_by_id und variants_by_ids selbst geschrieben; Menge auf Bestand begrenzt; Versand ab 50 € frei | Im Browser durchgeklickt (Hinzufügen, Ändern, Entfernen, Versandgrenze) | |
| 18.12.2026 | Tests für den Warenkorb | Hilfsfunktionen post() und variant_id(), erster Test als Beispiel, Hilfe beim dritten Test | Test ohne CSRF-Token selbst geschrieben (nach Korrektur) | 25 von 25 Tests bestanden | |
| 18.12.2026 | Registrierung, Login, Logout (UC07, UC08) | Großteil des Codes (Vorlagen, Login/Logout, Session-Schutz, Tests) und Korrektur eines Fehlers im Router | Eingabeprüfungen bei der Registrierung und Login-Bedingung selbst geschrieben; eingebaut und im Browser getestet | Im Browser getestet; 28 von 28 Tests bestanden; Passwort-Hash in der Datenbank kontrolliert | |
| 18.12.2026 | Check-out und simulierte Zahlung (UC09, UC10) | Code von der KI erstellt: Kasse mit Gastbestellung, Bestellung in einer Transaktion mit Bestandsprüfung, simulierte PayPal-Zahlung, Bestätigungsseite, 7 Tests, CSS für Formulare | Umfang vorgegeben (Gastbestellung, PayPal als Simulation); Code geprüft, eingebaut und im Browser getestet | 35 von 35 Tests bestanden | |
| 18.12.2026 | Admin-Bereich (UC11, UC12) | Großteil des Codes (Zugriffsschutz, Seiten, Vorlagen, Tests) und Erklärungen; Hinweis auf SQL-Injection in meinem ersten Entwurf von set_stock | Abfragen all_orders, mark_order_shipped und set_stock mit Hilfe selbst geschrieben; eingebaut und im Browser getestet | Im Browser getestet; 40 von 40 Tests bestanden | |
| 18.12.2026 | Mobilansicht | Prüfung auf Handybreite, CSS von der KI: Tabellen als Karten, aufklappbarer Filter, scrollbare Admin-Tabellen | Entscheidung, was angepasst wird; Schuh-Grafiken erstelle ich selbst | Auf 390 px und Desktop geprüft; 40 von 40 Tests bestanden | |
| 18.12.2026 | Größenberater (eigene Service-Idee) | Umrechnung in Pariser Stich erklärt, Einbindung in die Produktseite, Tests; Korrektur eines fehlenden endif | Idee und Zugabe von mir; Formel in recommended_size() selbst geschrieben; Merge mit --no-ff | Im Browser mit 120, 128 und 134 mm getestet; 43 von 43 Tests bestanden | |
| 18.12.2026 | Produktbilder und Logo | Bilder und Logo (Wichtel-Silhouette, SVG) erzeugt mit GPT-6.3 Astra; Einbindung, Umwandlung der Bilder in WebP (11 MB auf 0,7 MB) und Favicon durch Claude | Bilder und Logo von mir mit GPT-6.3 Astra erstellen lassen, ausgewählt und nach Artikelnummer benannt; Entwurf der KI für das Logo verworfen | Alle 29 aktiven Artikel und die Kopfzeile im Browser geprüft; 43 von 43 Tests bestanden | |
| 18.12.2026 | Logo-Schriftzug | Schriftzug in Poppins Bold als SVG-Pfad (OFL-Schrift) durch Claude | Wunsch nach kleiner, runder Schrift; Ergebnis abgenommen | Kopfzeile im Browser geprüft | |
| 18.12.2026 | Angebotspreise | Spalte old_price_cents, Streichpreis und Hinweis auf den niedrigsten Preis der letzten 30 Tage (§ 11 PAngV) durch Claude | Anforderung gestellt, Datenbank neu angelegt | 45 von 45 Tests bestanden | |
| 18.12.2026 | Kopfzeile und Warenkorb-Animation | Symbol-Knöpfe mit Zähler, Flug-Animation, bleibende Bestätigung, Rücksicht auf reduzierte Bewegung durch Claude, angelehnt an Hinweise von Baymard und Nielsen Norman Group | Anforderung gestellt, Ergebnis im Browser geprüft | 45 von 45 Tests bestanden | |
| 18.12.2026 | Produktgalerie | Zusatzbilder je Artikel erzeugt mit GPT-6.3 Astra (Seiten- und Draufsichten als KI-Rekonstruktion, übrige als Ausschnitte der Originalbilder); Umwandlung in WebP (90 MB auf 4,7 MB), Galerie mit Vorschaubildern und Test durch Claude | Bilder erstellen lassen und bereitgestellt | 46 von 46 Tests bestanden | |
| 18.12.2026 | Produktgalerie überarbeitet | KI-rekonstruierte Ansichten ersetzt durch Ausschnitte des Original-Produktbilds (Nahaufnahme, Details, Sohlenrand), erzeugt mit eigenem Skript bin/galerie-erzeugen.py; durch Claude | Abweichende Ansichten bemängelt, Ergebnis geprüft | 52 von 52 Tests bestanden | |
| 18.12.2026 | Warenkorb und Kopfzeile neu gestaltet | Warenkorb als Karten mit Produktbild, Mengen-Stepper, Papierkorb-Symbol, Zusammenfassung mit Fortschrittsbalken bis zum kostenlosen Versand; Kopfzeile zweireihig, durch Claude | Gestaltung als zu altmodisch bemängelt, Ergebnis geprüft | 46 von 46 Tests bestanden, Screenshots Desktop und Handy | |
| 18.12.2026 | Kaufablauf einheitlich gestaltet | Schrittanzeige (Warenkorb, Adresse, Zahlung, Fertig), Kasse zweispaltig mit Artikelübersicht, Zahlungsseite und Bestellbestätigung mit Produktbildern durch Claude | Anforderung gestellt | 46 von 46 Tests bestanden, kompletter Bestellablauf per Screenshot auf Desktop und Handy geprüft | |
| 18.12.2026 | Weitere Zahlarten | Auswahl PayPal, Kreditkarte, Rechnung, Vorkasse (alle simuliert, keine Zahlungsdaten); Rechnung und Vorkasse ohne Zahlungsseite, Zahlungseingang im Admin-Bereich; Spaltenfehler in der Admin-Tabelle behoben; durch Claude | Anforderung gestellt; Entscheidung, kein echtes PayPal anzubinden | 48 von 48 Tests bestanden | |
| 18.12.2026 | Empfehlungen im Warenkorb | „Kunden kauften auch“ aus bezahlten Bestellungen, sonst „Passt dazu“ (Zubehör), im leeren Warenkorb „Aktuelle Angebote“; Zubehör direkt hinzufügbar; durch Claude | Anforderung gestellt (Upselling) | 51 von 51 Tests bestanden | |
| 18.12.2026 | Kaufablauf korrigiert | Zahlart nicht mehr auf der Adressseite: Adresse wird in der Session gemerkt, Zahlart, AGB und „Zahlungspflichtig bestellen“ auf eigener Seite /kasse/zahlung; Bestellung entsteht erst dort; durch Claude | Logikfehler im Ablauf selbst entdeckt und Korrektur verlangt | 52 von 52 Tests bestanden, Ablauf im Browser geprüft | |
| 18.12.2026 | Rechtstexte und Widerrufsbutton | Impressum (§ 5 DDG), Datenschutzerklärung passend zum Code, AGB, Widerrufsbelehrung mit Muster-Formular, Versand und Zahlung; alles mit fiktiven Firmendaten und Demo-Hinweis; Widerrufsfunktion „Vertrag widerrufen“ nach § 356a BGB (seit 19.06.2026) in zwei Schritten mit Eingangsbestätigung, neue Tabelle withdrawals; Druckansicht und PDFs; durch Claude | Idee, Rechtstexte bereitzustellen; Entscheidung für fiktive Firmendaten | 55 von 55 Tests bestanden | |
| 18.12.2026 | Hero und Vorteilsleiste | Entwurf der Startseite und Stimmungsbild von mir mit GPT-6.3 Astra erstellt; Umsetzung im Shop-Stil (Bild mit Verlauf, responsiv mit srcset, WebP) und Vorteilsleiste mit belegbaren Aussagen statt der Entwurfs-Texte durch Claude | Entwurf und Bild vorgegeben | 55 von 55 Tests bestanden, Desktop und Handy geprüft | |

## Was nicht auf Anhieb stimmte

Beobachtungen als Grundlage für die eigene Reflexion:

- Ein von der KI geschriebener Test war falsch. Er erwartete ein Produkt auf Seite 1, das wegen der Seitenaufteilung auf Seite 2 stand. Der Testlauf zeigte den Fehler, danach wurde der Test korrigiert.
- Im ersten CSS fehlte der Abstand unter dem Seitenkopf. Das fiel erst bei der Sichtprüfung auf.
- In den UI-Skizzen brach der Warenkorb-Button um, und zwei Seiten waren zu kurz. Auch das fiel erst bei der Sichtprüfung auf.
- Die KI hat ihre Namensvorschläge nicht auf bestehende Marken geprüft; mehrere waren schon vergeben.
- Die Technikempfehlung änderte sich von PHP zu Python, als meine Vorerfahrung berücksichtigt wurde.
- Rechtliche Aussagen stützen sich auf verlinkte Quellen. Die KI ersetzt keine Rechtsberatung.
- Die KI hat zuerst Python empfohlen, ohne die Vorgaben des Tutors aus den Sprechstunden zu kennen. Erst die Mitschriften zeigten, dass Python unerwünscht ist; das kostete eine Umstellung.
- Bei der Übertragung nach PHP war ein Fehler in der Größenanzeige („Gr. 19–24“): PHP las den Gedankenstrich als Teil des Variablennamens. Der Test zur Größenanzeige hat das aufgedeckt.
- Meine eigenen Fehler beim Warenkorb, die die KI erklärt hat: Code außerhalb einer Funktion (wäre bei jedem Seitenaufruf gelaufen), eine Funktion innerhalb einer anderen Funktion, eine Route in der falschen Datei, fehlende Klammern bei `??` und `+`, Verwechslung von gesendeten Werten und Rückgabewert im Test.
- Die KI hat eine Anleitung für VS Code gegeben, während ein zweites, fremdes Repository („Studium“) geöffnet war; erst ein Screenshot zeigte das. Ohne Nachfrage wäre beinahe im falschen Repository committet worden.

## Noch selbst zu prüfen

- [ ] Shop nach der README lokal starten und alle Seiten durchklicken
- [ ] Code Datei für Datei lesen und jede Stelle erklären können
- [ ] Quellen zu DSGVO, Gastbestellung, PCI DSS und PayPal selbst lesen
- [ ] Mitschrift der Sprechstunde vom 10.12.2026 erstellen und auf neue Vorgaben prüfen
- [ ] Spalte „Meine Bewertung“ und die Reflexion in eigenen Worten ergänzen
