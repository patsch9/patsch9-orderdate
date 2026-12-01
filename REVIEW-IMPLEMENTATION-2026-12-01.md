# Umsetzung des Reviews vom 01.12.2026

Releaseziel: 2026.12.1. Kein Release-Tag und keine produktive Veröffentlichung wurden durch diese Implementierung ausgelöst.

## Vorgehensweise

Ausgangsstand des main-Branches dokumentiert, vorhandene Prüfungen ausgeführt und den Originalbericht jeder Korrektur zugrunde gelegt. Änderungen erfolgen in einem eigenen Branch. Fachliche Schutzmechanismen werden serverseitig durchgesetzt.

## Finding-Zuordnung

| Finding | Umsetzung | Validierung |
| --- | --- | --- |
| OD-01 | Zentrale Matrix prüft den frisch geladenen persistierten Ausgangsstatus. Abgeholt ist nur nach Bereit zur Abholung möglich; Admin, REST und allgemeines CRUD nutzen dieselbe Regel. | tests/integration-pickups.php |
| OD-02 | Öffentlicher ausschließlich lesender, nicht gecachter Endpunkt liefert einen frisch serverseitig gerenderten Bestellbereich. JavaScript erhält zulässige Benutzereingaben und Fokus; keine Wiederherstellung veralteter Nonces. Auch Bestellschluss wird aktualisiert. | tests/browser-checkout.cjs; tests/test-order-deadline.php |
| OD-03 | Blockeinfügung ist rekursiv duplikatfrei, prüft die Struktur und verändert unbekannte Strukturen nicht. Eine reine Additional-Fields-Datumsangabe ersetzt weder dynamische erlaubte Tage noch deren produktspezifische Zeitfenster; die vorhandene spezielle Integration bleibt daher erhalten. | tests/test-block-insertion.php; Browserprüfung echter Checkout-Blocks |
| OD-04 | Classic- und Block-Checkout verwenden sichtbare native, beschriftete Selects mit serverseitig vorgegebenen Terminen. Damit entfällt die Abhängigkeit von der jQuery-UI-Datepicker-Bedienung. | Node-Blocktests und Browserprüfung |
| OD-05 | Notices speichern Typ und Text. Erfolge, Fehler und nicht zugestellte Vorschlagsmails erhalten success/error/warning mit erlaubten WordPress-Klassen. | Codeprüfung; Integrationsabläufe |
| OD-06 | Deaktivierung stoppt die Indexierung und überführt eigene Bestellstatus kontrolliert in verarbeitbare Kernstatus. Originalstatus und Termine bleiben dokumentiert. Optionale Deinstallation entfernt Produktregeln/Einstellungen, keine Bestellhistorie. | Native CPT-/HPOS-Integration und Deaktivierung des installierten Pakets |

## Gemeinsame Findings

- ALL-01: HPOS-/Block-Deklarationen vervollständigt; WC tested up to nach erfolgreicher Prüfung auf 11.3.1 aktualisiert. Das Produktionsprofil prüft WordPress 7.1.5/WooCommerce 11.3.1.
- ALL-02: Syntax-/Domänentests umfassen zusätzlich PHP 8.5/8.6. Die bisherigen Mindestversionen bleiben zunächst erhalten; eine Anhebung ist eine gesondert anzukündigende inkompatible Änderung.
- CI-01: Wöchentlicher Kompatibilitätslauf auf main, zusätzlich zu Pull Requests und manuellem Start.
- CI-02: Releaseprüfungen installieren das tatsächlich erzeugte versionierte Paket; Veröffentlichung hängt von bestandenen Prüfungen ab.
- CI-03: Festes Produktionsprofil, Minimum, aktuelles/neues PHP, Latest und WordPress-Vorabprofil. CPT und HPOS werden getrennt geprüft; ausgeführte Versionen stehen im Jobprotokoll.

## Sicherheit und Grenzen

Deaktivierung überführt die eigenen Status über den aktiven WooCommerce-Data-Store in administrierbare Kernstatus, ohne neue Statusereignisse, Zahlungsbestätigungen oder Versand von Status-E-Mails. Zahlungs-/Abschlussdaten, Termine und der ursprüngliche Status bleiben erhalten. Ist WooCommerce bereits inaktiv, verwendet ein eng begrenzter Fallback on-hold, ohne eine Zahlung zu unterstellen. Optionale Deinstallation entfernt keine Bestellhistorie. Die komplexe dynamische Terminauswahl bleibt eine eigene Checkout-Integration; unbekannte Blockstrukturen werden kontrolliert behandelt.

## Prüfnachweis

- Native PHP-Syntax-/Regeltests PHP 8.2–8.6, Node-Blocktests, Paket-/Gate-Tests und strikter Plugin Check bestanden.
- Echte WordPress-/MariaDB-Tests in CPT und HPOS prüfen zentrale Statusübergänge einschließlich REST/CRUD, Terminbestätigung, Zahlung vor Ort, Bestandsbehandlung und Deaktivierung ohne neue Statusereignisse oder geänderte Zahlungs-/Abschlussdaten.
- Browserregressionen auf echten Produktseiten, klassischem Checkout und Checkout Blocks prüfen native Datumsauswahl und Aktualisierung des Bestellbereichs ohne Dokumentreload bei erhaltener Varianten-/Mengenauswahl.

Die [vollständige Kompatibilitätsmatrix](https://github.com/patsch9/patsch9-orderdate/actions/runs/46617375530) umfasst zwölf erfolgreiche native Integrationsjobs: sechs Profile jeweils in CPT und HPOS. Profile: deklariertes Minimum, Produktion (WP 7.1.5/WC 11.3.1/PHP 8.4), PHP 8.5, PHP 8.6, Latest sowie WP 7.2-RC3. Versionsstände stehen im jeweiligen Jobprotokoll. Pull Requests verwenden anschließend das kleinere verpflichtende Produktionsprofil; die vollständige Matrix läuft wöchentlich und manuell.

Die finalen PR-Prüfungen sind im Checks-Bereich des Pull Requests nachvollziehbar. Kein Release-Tag, WordPress.org-Upload oder produktiver Shoptest wurde ausgeführt. Releaseworkflows sind so verknüpft, dass das tatsächlich versionierte Paket vor Veröffentlichung installiert, in CPT/HPOS geprüft und dem strikten Plugin Check unterzogen wird.

CI-Werkzeuge: Jeder native WP-CLI-Prüfpfad kontrolliert die tatsächlich installierte Version. Falls setup-php den Tooldownload nicht erfolgreich abgeschlossen hat, wird ausschließlich WP-CLI 2.12.0 aus dem offiziellen Release mit festgelegter SHA-256-Prüfsumme geladen. Fehler beim Download, Hash oder Versionsabgleich bleiben verpflichtend fehlschlagend.
