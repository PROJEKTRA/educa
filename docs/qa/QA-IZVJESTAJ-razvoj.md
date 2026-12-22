# QA izvještaj: razvojna faza (nije izvještaj izdanja)

Stanje: 22.12.2026. Ovo je radni izvještaj. Prvo izdanje još ne postoji, pa se nijedan dio ne smije prikazivati kao spreman za produkciju.

## Šta je stvarno pokrenuto (GitHub Actions, Moodle 4.5.17 i 5.3.2)

| Vrsta testa | Rezultat | Napomena |
|---|---|---|
| Statičke provjere (phplint, phpcs, phpdoc, validate, savepoints, mustache) | prošle za sve pushane blokove | zadnji zeleni run `50929086735` (commit `f5a63c2`) |
| Unit i integracijski testovi (PHPUnit) | prošli | provjeravaju sigurnost ispisa (XSS, `javascript:` adrese, ograničenje broja stavki) i vidljivost kurseva |
| End-to-end (Behat) | 4 scenarija prošla na staroj CI konfiguraciji | dodavanje bloka kroz sučelje i kroz generator, konfiguracija, prikaz u regiji |
| Sigurnosni testovi | prvi run nove pipeline (`50930029589`): tajne, Trivy i image prošli; Semgrep pao (252 nalaza, gotovo svi `{{{ }}}` u šablonima) | ispravka je lokalno pripremljena (anotacije uz obrazloženje), još nije pushana ni provjerena |
| Grunt (SCSS, Gherkin) | pao: pogrešan poziv | ispravka pripremljena, nije provjerena |
| Performanse | nisu pokrenute | traže staging (`STAGING_URL`) |

## Nalazi

| # | Nalaz | Težina | Popravka | Test prije/poslije | Status |
|---|---|---|---|---|---|
| 1 | Semgrep: neescapirani `{{{ }}}` u šablonima blokova | srednja dok se ne dokaže da su vrijednosti očišćene u PHP-u | vrijednosti prolaze `format_string`/`format_text` u `items_block`; šabloni anotirani | PHPUnit provjere XSS postoje; ponovni Semgrep run nije izveden | otvoren dok CI ne potvrdi |
| 2 | Grunt poziv s putanjom | nizak (CI konfiguracija) | poziv bez putanje | ponovni run nije izveden | otvoren dok CI ne potvrdi |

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
