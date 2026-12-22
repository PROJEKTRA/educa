# QA izvještaj: razvojna faza (nije izvještaj izdanja)

Stanje: 22.12.2026. Ovo je radni izvještaj. Prvo izdanje još ne postoji, pa se nijedan dio ne smije prikazivati kao spreman za produkciju.

## Šta je stvarno pokrenuto (GitHub Actions, Moodle 4.5.17 i 5.3.2)

| Vrsta testa | Rezultat | Napomena |
|---|---|---|
| Statičke provjere (phplint, phpcs, phpdoc, validate, savepoints, mustache) | prošle za sve pushane blokove | zadnji zeleni run `50929086735` (commit `f5a63c2`) |
| Unit i integracijski testovi (PHPUnit) | prošli | provjeravaju sigurnost ispisa (XSS, `javascript:` adrese, ograničenje broja stavki) i vidljivost kurseva |
| End-to-end (Behat) | 4 scenarija prošla na staroj CI konfiguraciji | dodavanje bloka kroz sučelje i kroz generator, konfiguracija, prikaz u regiji |
| Sigurnosni testovi | run `50987115430`: Semgrep, Gitleaks, Trivy i image provjera prošli | Semgrep je prošao tek nakon anotacija uz obrazloženje; anotacije treba pregledati sigurnosni recenzent |
| Grunt (SCSS, Gherkin) | prošao u run `50987115430` | poziv bez putanje |
| Performanse | nisu pokrenute | traže staging (`STAGING_URL`) |

## Nalazi

| # | Nalaz | Težina | Popravka | Test prije/poslije | Status |
|---|---|---|---|---|---|
| 1 | Semgrep: neescapirani `{{{ }}}` u šablonima blokova | srednja | vrijednosti prolaze `format_string`/`format_text`; šabloni anotirani | PHPUnit provjere XSS; Semgrep run zelen | zatvoren (run 50987115430) |
| 2 | Grunt: poziv s putanjom | nizak | poziv bez putanje | run zelen | zatvoren |
| 3 | Testovi blokova bez sadržaja stavki (šablon se ne prikazuje) i test tijela kursa u povjerenom kontekstu | nizak (test) | testovi prepravljeni | PHPUnit run: preostao samo test predavača, popravljen lokalno | u provjeri |

## Napomena o povjerenom sadržaju

Uređivačka polja (editor) blokova u sistemskom ili kursnom kontekstu ne čiste se (`noclean`), kao kod Moodleovog HTML bloka: samo korisnici koji smiju uređivati blokove mogu unijeti HTML. U korisničkom kontekstu tekst se čisti. Ovo je namjerno i treba ostati dokumentirano u sigurnosnom pregledu.

## Stanje poslije zadnjeg CI-ja

CI run `51043935483` na commitu `f118802` (stupanj `standard`: Moodle 5.3 s PostgreSQL i Behat, plus MariaDB bez Behata) je prošao u cijelosti: instalacija, statičke provjere, Grunt, PHPUnit i Behat te Semgrep, Gitleaks i Trivy. U tom runu su pronađeni i popravljeni: redoslijed interfejsa u privacy providerima, nedostajući docblock, upit cijene koji nije radio na PostgreSQL-u (`cost` je tekstualno polje) i prazan šablon bloka `recent_courses`. Svaki nalaz je pokriven PHPUnit testom koji je prije popravka padao. 

`full` run `51046131467` (commit `f118802`): Moodle 5.0 (PHP 8.4 PostgreSQL, PHP 8.2 MariaDB), 5.1 (isto) i 5.2 (PHP 8.4 PostgreSQL) su prošli u cijelosti. Pali su: Moodle 5.2 s PHP 8.2 (greška u matrici: 5.2 traži PHP 8.3 ili novije, instalacija nije počela) i Moodle 4.5 na PostgreSQL i MariaDB (pet testova bloka korisnika; 4.5 javlja `debugging()` kad generator dobije ime s oznakama). Oba nalaza su popravljena (matrica: 5.2 s PHP 8.4 i 8.3; testovi upisuju nesigurno ime izravno u bazu) i čekaju novi `full` run. Dok on ne prođe, kompatibilnost se tvrdi samo za 5.0, 5.1 i 5.3 (PostgreSQL) te 5.0, 5.1 i 5.3 (MariaDB); 4.5 i 5.2 s MariaDB nisu potvrđeni.

## Nije testirano

- Moodle 5.0, 5.1, 5.2 (nikad pokrenuti), PHP 8.1, 8.2, MariaDB, Firefox profil.
- Stupanj `full` pipeline-a nikad nije pokrenut.
- Izgled u pregledniku: nijedan blok nije vizualno provjeren; nije provjerena ni pristupačnost (axe, tipkovnica, čitač ekrana).
- Obrasci blokova u uređivaču (npr. odabir korisnika), jer testovi ne renderiraju formu.
- Performanse, opterećenje, ZAP/DAST.
- Migracija sa starih instalacija (nije u opsegu).
- Pravni pregled licenci (GPL v2/v3, imena "Edumy" i "Cocoon") čeka pravnika.

## Uvjeti za izdanje

Izdanje nije gotovo dok je otvoren kritičan, visok ili srednji nalaz, osim uz pisanu prihvaćenost naručioca. Prije izdanja pokrenuti stupanj `full` na tačnom commitu i popuniti `QA-RELEASE-CHECKLIST.md`.
