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

- ALL-01: HPOS-/Block-Deklarationen vervollständigt. Ein Versionsheader allein gilt nicht als Kompatibilitätsnachweis; das Produktionsprofil prüft WordPress 7.1.5/WooCommerce 11.3.1.
- ALL-02: Syntax-/Domänentests umfassen zusätzlich PHP 8.5/8.6. Die bisherigen Mindestversionen bleiben zunächst erhalten; eine Anhebung ist eine gesondert anzukündigende inkompatible Änderung.
- CI-01: Wöchentlicher Kompatibilitätslauf auf main, zusätzlich zu Pull Requests und manuellem Start.
- CI-02: Releaseprüfungen installieren das tatsächlich erzeugte versionierte Paket; Veröffentlichung hängt von bestandenen Prüfungen ab.
- CI-03: Festes Produktionsprofil, Minimum, aktuelles/neues PHP, Latest und WordPress-Vorabprofil. CPT und HPOS werden getrennt geprüft; ausgeführte Versionen stehen im Jobprotokoll.

## Sicherheit und Grenzen

Die Verschlüsselung gespeicherter API-Schlüssel schützt einen isolierten Datenbankabzug. Wer Datenbank und WordPress-Salts bzw. den gesamten Host besitzt, kann die Schlüssel weiterhin entschlüsseln. Bei Salt-Wechsel müssen sie neu eingegeben werden; fehlerhafte Entschlüsselung verwendet keinen unlesbaren Wert als Schlüssel. Konstanten in wp-config.php bleiben eine unterstützte Bereitstellungsoption.

Google-Routes-Schlüssel zusätzlich im Google-Projekt auf die tatsächlich benötigte API und, wo möglich, Server-IP beschränken. Quoten und Budgetbenachrichtigungen im Google-Projekt konfigurieren; eine Budgetbenachrichtigung ist keine garantierte harte Kostensperre.

Historische Bestellmetadaten werden bei optionaler Datenbereinigung erhalten. Transients in einem externen Cache laufen nach ihrer bestehenden TTL aus; fremde Cache-Inhalte werden nicht pauschal gelöscht.

## Prüfnachweis

Lokale Syntax-/Fach-/DOM-/Paketprüfungen und GitHub-Integrationsprüfungen werden getrennt dokumentiert. Der vollständige Abschlussnachweis folgt nach den CI-Läufen des finalen Commits. Noch laufende oder fehlende Prüfungen gelten nicht als bestanden.
