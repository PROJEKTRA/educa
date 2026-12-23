# QA izvještaj: razvojna faza (nije izvještaj izdanja)

Stanje: 22.12.2026. Ovo je radni izvještaj. Prvo izdanje još ne postoji, pa se nijedan dio ne smije prikazivati kao spreman za produkciju.

## Šta se provjerava (GitHub Actions)

| Vrsta testa | Šta pokriva | Stanje |
|---|---|---|
| Statičke provjere (phplint, phpcs, phpdoc, validate, savepoints, mustache), Grunt | tema, lokalni dodaci, svi blokovi | prolaze |
| Unit i integracijski testovi (PHPUnit) | svaki dodatak; uz to test koji renderuje svih 108 Educa blokova s popunjenim postavkama i sadržajem, traži da svaki nešto ispiše, i provjerava ubacivanje HTML-a i skripti, prazne veze, imena elemenata, labele, dupli `id`) | prolaze |
| End-to-end (Behat) | dodavanje i podešavanje blokova, regije, postavke teme u administraciji, podnožje | prolaze (Chrome na PostgreSQL, Firefox na MariaDB u stupnju `full`) |
| Pristupačnost (axe, u Behatu) | jedan konfigurisan blok na naslovnici | prošlo; ostali blokovi nisu provjereni axeom |
| Performanse | broj upita nad bazom za kartice kurseva (4 i 24 kursa); test opterećenja naslovnice s temom i blokovima u CI-ju (k6, p95 ispod 2 s) | broj upita prošao; test opterećenja čeka prvi prolaz |
| Instalacijski paketi | `scripts/test-package.sh`: svaka arhiva je ispravan ZIP s folderom dodatka na vrhu | prolazi |
| Sigurnosni testovi | Semgrep, Gitleaks, Trivy, SBOM, image | prolaze; DAST/ZAP nije pokrenut (nema `STAGING_URL`) |

## Nalazi

| # | Nalaz | Težina | Popravka | Test | Status |
|---|---|---|---|---|---|
| 1 | Semgrep: neescapirani `{{{ }}}` u šablonima blokova | srednja | vrijednosti prolaze `format_string`/`format_text`; šabloni anotirani | PHPUnit provjere XSS; Semgrep | zatvoren |
| 2 | Grunt: poziv s putanjom | niska | poziv bez putanje | Grunt | zatvoren |
| 3 | Testovi blokova bez sadržaja stavki | niska (test) | testovi prepravljeni | PHPUnit | zatvoren |
| 4 | **Stranica postavki teme nije postojala u administraciji**: nijedna postavka teme nije se mogla podesiti kroz sučelje | visoka | `settings.php` pravi vlastitu stranicu | `test_settings_page_loads` (pao prije popravke, run `51134649437`) i Behat scenarij kroz administraciju | zatvoren |
| 5 | Tekst i društvene mreže podnožja bili su sakriveni u Boostovom prozoru pomoći | srednja | podnožje se ispisuje na stranici | Behat scenarij (dodan uz popravku, nije pokrenut na starom kodu) | zatvoren |
| 6 | "Raw initial SCSS" se kompajlirao dvaput | niska | callback više ne poziva Boostov drugi put | `test_initial_scss_appears_once` (pao prije, run `51132328827`) | zatvoren |
| 7 | Devet blokova zvalo funkciju zastarjelu od Moodlea 5.3 | niska | `core\\user::can_view_profile` uz staru funkciju za starije verzije | test svih blokova (pao prije) | zatvoren |
| 8 | `slider_3`: veza s praznom adresom | niska | bez adrese se ispisuje samo tekst | test svih blokova (pao prije) | zatvoren |
| 9 | Kartice kurseva: 3 upita po kursu (72 upita za 24 kursa) | srednja | kursevi i metode upisa čitaju se jednom za sve kartice | `performance_test` (pao prije, run `51127306829`) i test cijena | zatvoren |
| 10 | Skripta za pakovanje je pod Git Bashom pravila tar arhive s nastavkom `.zip`; raniji paketi nisu se mogli instalirati | srednja | skripta koristi `zip` ili `bsdtar` i staje ako ih nema | `scripts/test-package.sh` (pao prije, prošao poslije; dodan u CI) | zatvoren |
| 11 | Test svih blokova je za 18 blokova prolazio a da blok ništa nije ispisao | srednja (test) | testu dodan sadržaj i stranica kursa; prazan ispis je sada nalaz | isti test (pao prije, run `51166478745`) | zatvoren |
| 12 | Nepotpuna adresa u meniju podnožja ili na pločici (npr. `https://`) rušila je svaku stranicu s podnožjem, i administraciju | visoka | adresa koju Moodle ne može pročitati se preskače | `test_footer_menu_and_tiles` | čeka CI |
| 13 | Pločice Dashboarda pojavljivale su se i na stranici Poruka | srednja | prikazuju se samo na `my-index` | Behat | čeka CI |
| 14 | Uz sliku zaglavlja stavke padajućih menija u zaglavlju bile su bijele na bijelom | srednja | pravilo ne obuhvata `.dropdown-item` | `test_setting_styles` | čeka CI |
| 15 | Boja podnožja zadana imenom snimala se, a nije djelovala | niska | polje prima samo hex zapis | nema zasebnog testa | zatvoren pregledom koda |
| 16 | Blokovi: bijeli tekst na bijelom (tamni blokovi), tekst preko slika bez kontrasta, veze i kontrole bez imena, slike šire od telefona, prazni naslovi | srednja | ispravke u šablonima i CSS-u; tekst preko slika dobio je tamni veo | axe i provjera širine u Behatu, test svih blokova | čeka CI |
| 17 | Upiti nad bazom rasli su s brojem kurseva, korisnika, kategorija i slika | srednja | podaci se čitaju skupno | `query_budget_test.php` | čeka CI |
| 18 | Stil teme za `.educa-section` poništavao je bijele kartice i razmake pojedinih blokova | niska | pravilo teme ima nulti prioritet (`:where`) | vizualno nije provjereno | čeka CI |
| 19 | **Nijedna slika otpremljena u blok nije se mogla prikazati** (hero, slajderi, galerije, partneri): kod za posluživanje fajlova ignorisao je `itemid` iz adrese. Postojala je od prvih blokova; testovi su gledali samo HTML | kritična | adresa i posluživanje koriste isti `itemid` | `files_test.php` i provjera učitanih slika u Behatu (pala na 4.5, 5.0 i 5.1) | čeka CI |
| 20 | Klasa `sr-only` je zastarjela od Moodlea 5.0 | niska | Moodleova klasa `accesshide` | Behat (pao na 5.0 i 5.1) | čeka CI |
| 21 | Behat za sakrivanje glavnog menija padao na 4.5 do 5.1: Moodle u prvom zahtjevu poslije promjene postavke vraća prethodni (rezervni) CSS. Postavka radi; greška je bila u testu | niska (test) | korak za keš briše rezervni CSS | Behat | čeka CI |
| 22 | Pet blokova (`hero_4`, `subscribe`, `parallax_subscribe`, `parallax_subscribe_2`, `slider_1_v`) imalo je pogrešnu listu dozvoljenih fajlova, pa se njihove slike nisu mogle prikazati ni poslije popravke 19 | kritična | ispravljena lista | provjera slika u Behatu pita server za svaku sliku (pala na 4.5 do 5.1) | čeka CI |
| 23 | Linkovi u bloku kontakta za događaj niži od 24 px (WCAG 2.2, `target-size`) | srednja | veća površina linka | axe u Behatu (pao na 4.5, Firefox) | čeka CI |
| 24 | Backup, vraćanje, kopiranje i uvoz kursa gubili su sve slike i fajlove blokova | visoka | 53 bloka imaju svoje backup i restore zadatke | `backup_test.php` | čeka CI |
| 25 | Klik na događaj nije otvarao događaj (kalendar nema prikaz `event`) | visoka | link vodi na dan događaja, kao u jezgri | `links_test.php` | čeka CI |
| 26 | Nastavnik i korisnik na Nadzornoj ploči nisu mogli izabrati osobu u postavkama 8 blokova (pretraga traži sistemsku dozvolu) | visoka | ponuđeni su učesnici kursa koje smije vidjeti | `links_test.php`, Behat scenarij s nastavnikom | čeka CI |
| 27 | Izbor kurseva ignorisan u 5 blokova | srednja | izbor se poštuje | `settings_effect_test.php` | čeka CI |
| 28 | Slika bloka `slider_4` nikad se nije prikazala | srednja | slika je pozadina slajdova | `settings_effect_test.php` | čeka CI |
| 29 | Dugme „Kontaktirajte nas“ vraćalo je neprijavljene na naslovnicu | srednja | vodi na prijavu, a nema ga kad je podrška isključena | `links_test.php` | čeka CI |
| 30 | Moodle 4.5: menadžer nije mogao otvoriti form builder | srednja | stranica se dodaje i bez kategorije za lokalne dodatke | `settings_test.php` | čeka CI |
| 31 | Više postavki blokova se snima, ali nema efekta | srednja | svaka postavka sada mijenja prikaz | `settings_effect_test.php` | čeka CI |
| 32 | „Dugme za upis: da“ bez teksta nije prikazivalo dugme | niska | rezervni tekst iz jezgre | `settings_effect_test.php` | čeka CI |
| 33 | Opis postavke „Dozvoli sve blokove svuda“ nije tačan (utiče samo na blok About) | niska | ispravljen opis | nema (samo tekst) | čeka CI |
| 34 | Provjere rasporeda, slika i pristupačnosti te test skrivenog menija na 5.2 i 5.3 gledali su stranicu za prijavu, a ne naslovnicu: raniji „prolaz“ na tim verzijama nije vrijedio | srednja (test) | testovi uključuju javni pristup i padaju kad naslovnica ili blokovi nisu prikazani | Behat (pao na 5.2 i 5.3) | čeka CI |
| 35 | Blok najbolje ocijenjenih kurseva pri istim ocjenama mijenjao je redoslijed (MariaDB) | niska | drugi kriterij sortiranja | `links_test.php`; `settings_effect_test.php` (pao na 4.5 MariaDB) | čeka CI |
| 36 | U postavkama bloka nastavniku je prva osoba s liste bila unaprijed izabrana, pa bi snimanje tiho postavilo osobu koju nije izabrao | srednja | lista za jednu osobu počinje praznom stavkom | Behat scenarij s nastavnikom (pao na svim verzijama) | čeka CI |
| 37 | Pri kopiranju kursa nestajao je drugi od dva bloka istih postavki a različitih slika | niska | postavke pamte otisak fajlova bloka (za već snimljene blokove od sljedećeg snimanja) | `backup_test.php` | čeka CI |
| 38 | Poslije vraćanja kursa na **drugi** sajt, izabrane osobe, kursevi i kategorije u postavkama blokova mogu pokazivati na tuđe zapise. Isto ponašanje imaju osnovni backup zadatak Moodlea i izvorna tema | niska | nije popravljeno: poznato ograničenje, čeka odluku naručioca | nema | otvoren |

## Napomena o povjerenom sadržaju

Uređivačka polja (editor) blokova u sistemskom ili kursnom kontekstu ne čiste se (`noclean`), kao kod Moodleovog HTML bloka: samo korisnici koji smiju uređivati blokove mogu unijeti HTML. U korisničkom kontekstu tekst se čisti. Ovo je namjerno i treba ostati dokumentirano u sigurnosnom pregledu.

## Stanje CI-ja

`full` run `51175694366` na commitu `2f5d12e` prošao je na svih deset kombinacija: Moodle 4.5, 5.0, 5.1, 5.2 i 5.3, svaka s PostgreSQL-om i MariaDB-om (PHP 8.1 do 8.4). Prošli su instalacija, statičke provjere, Grunt, PHPUnit za sve dodatke, Behat na svih deset poslova te Semgrep, Gitleaks, Trivy, SBOM i image provjera. Commiti poslije `2f5d12e` mijenjaju samo dokumentaciju; kod je isti.

Raniji nezavisni sigurnosni pregled novih dodataka (forma, ocjena kursa, narudžbe, pregledi profila) našao je šest manjih nalaza, svi su popravljeni. Slučaj dvostrukog klika na ocjenu sada ima test.

Od ovog stanja nije otvoren nijedan poznati nalaz. To ne znači da je spremno za produkciju: stavke ispod nisu testirane.

## Nije testirano

- Izgled u pregledniku: nijedan blok ni postavka teme nisu vizualno provjereni; tipkovnica i čitač ekrana nisu provjereni.
- Opterećenje na stvarnom serveru i s mnogo korisnika (CI mjeri samo naslovnicu na privremenoj instalaciji); ZAP/DAST.
- Učitavanje vlastitih slika pozadine i fontova kroz preglednik (font je provjeren samo u stylesheetu).
- Migracija sa starih instalacija (nije u opsegu).
- Instalacija na stvarnom serveru korisnika.
- Pravni pregled licenci (GPL v2/v3, imena "Edumy" i "Cocoon") čeka pravnika.

## Uvjeti za izdanje

Izdanje nije gotovo dok je otvoren kritičan, visok ili srednji nalaz, osim uz pisanu prihvaćenost naručioca. Prije izdanja pokrenuti stupanj `full` na tačnom commitu i popuniti `QA-RELEASE-CHECKLIST.md`.
