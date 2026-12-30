# Tests und Qualitätssicherung

Die CI testet nicht immer alles. Sie wählt pro Lauf eine Stufe, damit kleine PRs in wenigen Minuten durch sind und große Releases gründlich geprüft werden. Pflicht-Check für den Merge ist nur `gate`. Er schlägt fehl, sobald irgendein Job der gewählten Stufe fehlschlägt.

## Stufen

| Stufe | Wann | Ziel-Laufzeit | Was läuft |
|---|---|---|---|
| docs | PR ändert nur Markdown, Doku, Lizenz | unter 1 Min. | Secret-Scan |
| quick | jede normale PR | unter 5 Min. | Lint, Typprüfung, Build, Unit-Tests, Secrets im Arbeitsstand, Semgrep nur auf dem Diff, bekannte Schwachstellen in Abhängigkeiten |
| standard | Push auf main, Minor- und Patch-Release, PR an riskanten Dateien, Label `test:standard` | unter 15 Min. | zusätzlich Coverage-Schwelle, Integration, Regression, E2E-Smoke in Chromium, Secrets in der ganzen Historie, Semgrep komplett, IaC, Container-Image |
| full | Major-Release (`vX.0.0`, auch `-rc`), manueller Start, montags 02:17 UTC, Label `test:full` | so lange wie nötig | zusätzlich E2E in Chromium, Firefox und WebKit, DAST mit ZAP gegen Staging, Lasttest, Migrationen, Mutationstests, SBOM, Lizenzbericht, optional CodeQL |

Riskante Dateien stehen in `.github/test-risk-paths.txt` (Login, Rechte, Migrationen, Abhängigkeiten, CI, Infrastruktur). Wer dort etwas ändert, bekommt automatisch standard.

In `moodle-ci.yml` läuft Behat in drei parallelen Teilen (Tags `@educa_s1` bis `@educa_s3` in der ersten Zeile jeder Feature-Datei), getrennt von den statischen Prüfungen, PHPUnit und dem Lasttest. Eine neue Feature-Datei braucht eines dieser Tags, sonst läuft sie in keinem Teil. Ein Branch wird über seine Pull Request getestet; ein Push löst nur auf `main` und für Tags einen Lauf aus.

Volle Prüfung erzwingen: Label `test:full` an die PR hängen oder unter Actions den Workflow mit "Run workflow" starten. Für Moodle-Repos gilt dasselbe mit `moodle-ci.yml`.

## Testarten und Ordner

| Ordner | Inhalt | Regel |
|---|---|---|
| `tests/unit` | reine Logik ohne Netzwerk, Datenbank oder Dateisystem | schnell, unter 1 Sekunde pro Test |
| `tests/integration` | Zusammenspiel mit echter Datenbank, Queue, externen Diensten als Container | Dienste über `compose.test.yml` |
| `tests/regression` | ein Test pro behobenem Fehler, Dateiname mit Ticketnummer | muss vor dem Fix rot gewesen sein |
| `tests/e2e` | Abläufe im Browser aus Nutzersicht | wichtige Abläufe mit `@smoke` markieren |
| `tests/security` | Sicherheitsheader, Zugriff ohne Anmeldung, Rechte zwischen Rollen | läuft mit den E2E-Tests |
| `tests/perf` | k6: in der CI gegen die frisch installierte Testseite mit Theme und Blöcken (Chrome-Jobs, p95 unter 2 s); gegen Staging mit `STAGING_URL` | Schwellen im Skript und im Workflow |

Moodle nutzt die Moodle-Konventionen: PHPUnit unter `tests/`, Behat unter `tests/behat/`. Barrierefreiheit dort mit dem Schritt `the page should meet accessibility standards` und dem Tag `@accessibility`.

## Regeln im Alltag

1. Neue oder geänderte Logik bekommt Unit-Tests im selben PR.
2. Jeder Bugfix bekommt einen Regressionstest. Ohne diesen Test wird der Fix nicht gemergt.
3. Neue Oberfläche bekommt mindestens einen E2E-Test. Ist der Ablauf geschäftskritisch (Login, Kauf, Kursanmeldung, Datenexport), dann mit `@smoke`.
4. Rollen und Rechte: pro geschütztem Endpunkt ein Test, dass eine fremde oder fehlende Anmeldung abgewiesen wird.
5. Flaky Tests sofort aus dem Pflichtlauf nehmen: E2E mit `@quarantine` im Titel, Unit-Tests mit `skip` und Ticketnummer. Spätestens nach einer Woche repariert oder gelöscht.
6. Wiederholungen gibt es nur bei E2E (maximal 2). Unit- und Integrationstests laufen ohne Wiederholung.
7. Coverage-Schwelle 80 % für Zeilen und Zweige (`COVERAGE_MIN` im Makefile). Ältere Projekte starten beim aktuellen Wert und heben ihn schrittweise an.

## Sicherheitsfunde

- Secrets: Schlüssel sofort beim Anbieter sperren und neu erzeugen. Aus der Historie löschen reicht nicht.
- Abhängigkeiten (Trivy): Update einspielen. Geht das nicht, Eintrag in `.trivyignore` mit Begründung, Ticket und Ablaufdatum (`exp:JJJJ-MM-TT`).
- Semgrep: Fund beheben. Falschmeldungen mit `nosemgrep: <regel>` und kurzer Begründung in derselben Zeile.
- ZAP: Regeln in `.zap/rules.tsv` (Staging) und `.zap/rules-ci.tsv` (Wegwerfseite in full) auf WARN oder IGNORE setzen nur mit Begründung im Kommentar.

## Einstellungen pro Repo

| Variable | Zweck |
|---|---|
| `STAGING_URL` | Zusätzliches Ziel für DAST. Ohne Wert scannt full nur die Wegwerfseite, die `moodle-ci.yml` selbst aufsetzt. |
| `E2E_BASE_URL` | optional: E2E gegen eine laufende Umgebung statt lokal gestarteter Anwendung |
| `ZAP_ACTIVE` | `true` schaltet den aktiven ZAP-Scan ein. Nur gegen Staging, nie gegen Produktion. |
| `ENABLE_CODEQL`, `CODEQL_LANGUAGES` | CodeQL in full. In öffentlichen Repos immer, in privaten nur mit GitHub Code Security. |
| `MOODLE_MATRIX` | Moodle-Versionen und PHP-Versionen für full |

Branch Protection für `main`: PR mit Review, Check `gate` als Pflicht, keine Force-Pushes. Labels `test:full` und `test:standard` anlegen.

## Lokal

```
make test          # entspricht ungefähr quick
make coverage test-integration test-regression
pre-commit install # Secret-Scan vor jedem Commit
```

Vor Major-Releases zusätzlich die manuelle Prüfung nach `QA-RELEASE-CHECKLIST.md`.
