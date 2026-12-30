# QA izvještaj: Educa 0.4.8

Datum: 30. 12. 2026. Grana: `release/0.4.8`, pull request 19. Ispitani commit: `28655bb`. Kod dodataka (folder `plugins`) je isti kao na commitu `a45efd7`, s kojeg je napravljen paket; između njih je promijenjeno samo pravilo sigurnosnog skena za CI i zapis o testiranju.

Historija svih nalaza do ovog izdanja je u `docs/qa/QA-IZVJESTAJ-razvoj.md`. Ovdje je stanje izdanja.

## Rezultat

Puna matrica, GitHub Actions, run `52804487259` na `28655bb`: 52 posla su prošla, 1 je preskočen (`security / dast`, sken stvarnog staging servera; adresa stagingu nije postavljena).

| Vrsta testa | Šta je pokrenuto | Rezultat |
|---|---|---|
| Statičke provjere i Grunt | phplint, phpcs, phpdoc, validate, savepoints, mustache, stylelint, za temu, dva lokalna dodatka i 122 bloka; Moodle 4.5, 5.0, 5.1, 5.2 i 5.3 | prolazi u svih 10 poslova |
| Unit i integracijski testovi (PHPUnit) | testovi svih 125 dodataka (336 testnih funkcija u 143 fajla), na 5 verzija Moodlea, PostgreSQL i MariaDB, PHP 8.1 do 8.4 | prolazi u svih 10 poslova |
| End-to-end (Behat) | 141 scenarij u tri dijela (44, 39 i 58): Chrome na PostgreSQL-u i Firefox na MariaDB-u na svih 5 verzija, Edge na Moodleu 5.3 | prolazi u sva 33 posla |
| Pristupačnost i raspored | axe i provjera širine 420 i 1400 px, unutar Behata | prolazi; Edge ne provjerava 420 px |
| Performanse | broj upita za kartice kurseva (PHPUnit); test opterećenja naslovnice (k6, 8 korisnika, 1 minuta, prag p95 ispod 2 s) na 5 verzija | prolazi; očitano p95 zahtjeva 181 ms (Moodle 5.3) i 236 ms (Moodle 4.5) |
| Sigurnost | Semgrep, Gitleaks, Trivy (zavisnosti i image), SBOM, CodeQL, ZAP pasivno na privremenom sajtu | prolazi; ZAP 0 upozorenja uz 18 izuzetih pravila, svako s razlogom u `.zap/rules-ci.tsv` |
| Instalacijski paketi | `scripts/test-package.sh` u CI-ju | prolazi |

## Nalazi u pripremi izdanja

| Br. | Nalaz | Ozbiljnost | Popravka | Ponovni test |
|---|---|---|---|---|
| 1 | Puni nivo CI-ja nije pravio matricu poslova, pa se nijedan Moodle posao nije pokrenuo, a korak plana to nije prijavio (run `52796434533`). Uzrok: izmjena od istog dana koja je dodala Edge. | srednja | zagrade u upitu; neuspjela ili prazna matrica sada prekida run (`9b07870`) | run `52804487259`: 43 Moodle posla pokrenuta i prošla |
| 2 | Scenarij biblioteke blokova je tražio dugme "Add a block" po oznaci koju imaju tek Moodle 5.1 i noviji; pao je na 4.5 (Chrome) i 5.0 (Firefox), run `52797359004`. Greška testa; tema radi isto na svim verzijama. | niska | scenarij prihvata oba oblika dugmeta (`a45efd7`) | prolazi na svih 5 verzija |
| 3 | ZAP pravilo 20020: PHP privremenog servera u CI-ju (8.4.29) ima poznate ranjivosti i šalje verziju u zaglavlju (run `52803052019`). Tiče se testnog okruženja, ne koda teme. | niska | izuzeto samo u pravilima za CI, s razlogom; pravila za staging ga i dalje ne propuštaju (`28655bb`) | sken prolazi |
| 4 | Slike blokova u biblioteci: 30 blokova bez slike, 12 slika odsječeno, jer je CI snimao samo prozor. | niska | CI snima cijelu stranicu; slike izrezane iznova | 104 od 122 bloka ima cijelu sliku; sve pregledane na jednom listu |

Otvorenih nalaza kritične, visoke ili srednje ozbiljnosti nema.

Otvoreno, niska ozbiljnost:

- 18 blokova nema sliku u biblioteci (posjetiocu testnog sajta ne prikazuju ništa); kartica pokazuje obris.
- Uređivač uživo prikazuje jedan blok, ne cijelu stranicu.
- Na širini od 477 px s vidljivom trakom za pomjeranje gornja traka administratora na stranici kursa je 2 px preširoka (viđeno samo u Edgeu u CI-ju).

## Paket

`dist/educa-0.4.8/` i `dist/educa-0.4.8-bez-demo-fajlova.zip`, napravljeni s commita `a45efd7`. Provjereno: tema nosi izdanje 0.4.8, 122 bloka, 104 slike blokova, arhive su ispravni ZIP-ovi, u demo fajlovima nema `config.php`.

## Nije testirano

- Demo instalacija iz paketa 0.4.8 i nadogradnja s 0.4.7 isprobane su samo lokalno (Moodle 4.5, MariaDB, PHP 8.1): bez greške, 44 s; pojedinosti su u listi za izdanje. Na stvarnom serveru, na Moodleu 5.x i na PostgreSQL-u nadogradnja postojeće stranice nije isprobana (CI na tim verzijama radi samo čistu instalaciju).
- Staging i ručne provjere: stanje svake stavke iz `QA-RELEASE-CHECKLIST.md` je u `docs/qa/QA-RELEASE-CHECKLIST-0.4.8.md`; stavke koje traže osobu ili staging nisu urađene.
- Safari i stvarni telefon. Edge je ispitan samo na Moodleu 5.3 i bez telefonske širine.
- Stvarni čitač ekrana (npr. NVDA). Zoom 200 % i fokus tastature izmjereni su samo lokalno u Chromeu, bez stranice kursa (vidi listu za izdanje).
- Novi izgled biblioteke blokova: pregledan okom samo lokalno u Chromeu na Moodleu 5.2, svijetli način. Tamni način, Edge i Firefox nisu pregledani okom.
- Opterećenje s mnogo korisnika i na stvarnom serveru; aktivno ZAP skeniranje i skeniranje kao prijavljen korisnik.
- Sve ostalo s liste "Nije testirano" u `docs/qa/QA-IZVJESTAJ-razvoj.md` vrijedi i za ovo izdanje.

## Odobrenje

Naručilac je 30. 12. 2026. izričito zatražio spajanje pull requesta 19 i tag `v0.4.8`, uz prihvatanje neurađenih ručnih stavki (staging, Safari, stvarni telefon, čitač ekrana). Puna matrica je prošla i na `f61cb7c` (run `52812171874`) i `a9ba46a` (run `52823800679`); od `28655bb` su se mijenjali samo dokumenti. Deployment nije dio ovog zahtjeva.
