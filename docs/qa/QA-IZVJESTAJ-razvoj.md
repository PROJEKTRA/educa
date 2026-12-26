# QA izvještaj: razvojna faza (nije izvještaj izdanja)

Stanje: 26.12.2026., commit `bd3d1a2`. Na tom commitu je zelena puna matrica, run `51895175973` (Moodle 4.5, 5.0, 5.1, 5.2 i 5.3, svaki na PostgreSQL i MariaDB; PHPUnit, Behat, provjere koda i svi sigurnosni poslovi, prvi put i ZAP i CodeQL). Preskočen je samo ZAP protiv testnog servera, jer `STAGING_URL` nije zadan. Ovo je radni izvještaj. Prvo izdanje još ne postoji, pa se nijedan dio ne smije prikazivati kao spreman za produkciju.

## Šta se provjerava (GitHub Actions)

| Vrsta testa | Šta pokriva | Stanje |
|---|---|---|
| Statičke provjere (phplint, phpcs, phpdoc, validate, savepoints, mustache), Grunt | tema, lokalni dodaci, svi blokovi | prolaze |
| Unit i integracijski testovi (PHPUnit) | 296 testova za sve dodatke (125 dodataka); među njima renderovanje svih 120 blokova, XSS i pristupačna imena, učinak svake postavke, posluživanje slika, backup i vraćanje kursa, linkovi, izbor osobe | prolaze na svih deset kombinacija |
| End-to-end (Behat) | 121 scenarij, među njima slanje forme od posjetioca do administratora: tekst na bijelim slikama, svih 120 blokova na tamnoj i jarkoj podlozi, dodavanje i podešavanje blokova (i kao nastavnik), regije, postavke teme, zaglavlje i podnožje, fontovi, katalog, mirne aktivnosti, pločice, potvrda o uplati i njen izgled na papiru, logo i slika zaglavlja, meni u šest zaglavlja, 10 podnožja sa stilovima bloga, kursa i trake naslova, vlastiti fontovi i pozadine, tri demo stranice, stranice Moodlea na računaru i telefonu, svi blokovi s primjerima na naslovnici kao posjetilac | prolaze (Chrome na PostgreSQL, Firefox na MariaDB) |
| Pristupačnost i raspored (axe, u Behatu) | stranice sa svim blokovima, po šest; širine 420 i 1400: bez vodoravnog pomicanja, svaka slika se preuzima sa servera; isto za sve blokove u tamnom načinu Moodlea 5.3 te za prijavu, listu kurseva na naslovnici i gornju traku | prolazi |
| Performanse | broj upita nad bazom za kartice kurseva; test opterećenja naslovnice s temom i deset blokova (k6, 8 korisnika, 1 minuta, p95 ispod 2 s) | prolazi; p95 odgovora 137 do 253 ms na pet verzija, bez grešaka |
| Instalacijski paketi | `scripts/test-package.sh`: svaka arhiva je ispravan ZIP s folderom dodatka na vrhu | prolazi |
| Sigurnosni testovi | Semgrep, Gitleaks, Trivy, SBOM, image, CodeQL (JavaScript), ZAP pasivno na privremenom sajtu s temom, blokovima i formom | prolaze; CodeQL 0 nalaza; ZAP 0 upozorenja uz 17 izuzetih pravila, svako s razlogom u `.zap/rules-ci.tsv` |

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
| 12 | Nepotpuna adresa u meniju podnožja ili na pločici (npr. `https://`) rušila je svaku stranicu s podnožjem, i administraciju | visoka | adresa koju Moodle ne može pročitati se preskače | `test_footer_menu_and_tiles` | zatvoren |
| 13 | Pločice Dashboarda pojavljivale su se i na stranici Poruka | srednja | prikazuju se samo na `my-index` | Behat | zatvoren |
| 14 | Uz sliku zaglavlja stavke padajućih menija u zaglavlju bile su bijele na bijelom | srednja | pravilo ne obuhvata `.dropdown-item` | `test_setting_styles` | zatvoren |
| 15 | Boja podnožja zadana imenom snimala se, a nije djelovala | niska | polje prima samo hex zapis | `theme_test.php` (dodan naknadno) | zatvoren |
| 16 | Blokovi: bijeli tekst na bijelom (tamni blokovi), tekst preko slika bez kontrasta, veze i kontrole bez imena, slike šire od telefona, prazni naslovi | srednja | ispravke u šablonima i CSS-u; tekst preko slika dobio je tamni veo | axe i provjera širine u Behatu, test svih blokova | zatvoren |
| 17 | Upiti nad bazom rasli su s brojem kurseva, korisnika, kategorija i slika | srednja | podaci se čitaju skupno | `query_budget_test.php` | zatvoren |
| 18 | Stil teme za `.educa-section` poništavao je bijele kartice i razmake pojedinih blokova | niska | pravilo teme ima nulti prioritet (`:where`) | vizualno nije provjereno | zatvoren |
| 19 | **Nijedna slika otpremljena u blok nije se mogla prikazati** (hero, slajderi, galerije, partneri): kod za posluživanje fajlova ignorisao je `itemid` iz adrese. Postojala je od prvih blokova; testovi su gledali samo HTML | kritična | adresa i posluživanje koriste isti `itemid` | `files_test.php` i provjera učitanih slika u Behatu (pala na 4.5, 5.0 i 5.1) | zatvoren |
| 20 | Klasa `sr-only` je zastarjela od Moodlea 5.0 | niska | Moodleova klasa `accesshide` | Behat (pao na 5.0 i 5.1) | zatvoren |
| 21 | Behat za sakrivanje glavnog menija padao na 4.5 do 5.1: Moodle u prvom zahtjevu poslije promjene postavke vraća prethodni (rezervni) CSS. Postavka radi; greška je bila u testu | niska (test) | korak za keš briše rezervni CSS | Behat | zatvoren |
| 22 | Pet blokova (`hero_4`, `subscribe`, `parallax_subscribe`, `parallax_subscribe_2`, `slider_1_v`) imalo je pogrešnu listu dozvoljenih fajlova, pa se njihove slike nisu mogle prikazati ni poslije popravke 19 | kritična | ispravljena lista | provjera slika u Behatu pita server za svaku sliku (pala na 4.5 do 5.1) | zatvoren |
| 23 | Linkovi u bloku kontakta za događaj niži od 24 px (WCAG 2.2, `target-size`) | srednja | veća površina linka | axe u Behatu (pao na 4.5, Firefox) | zatvoren |
| 24 | Backup, vraćanje, kopiranje i uvoz kursa gubili su sve slike i fajlove blokova | visoka | 53 bloka imaju svoje backup i restore zadatke | `backup_test.php` | zatvoren |
| 25 | Klik na događaj nije otvarao događaj (kalendar nema prikaz `event`) | visoka | link vodi na dan događaja, kao u jezgri | `links_test.php` | zatvoren |
| 26 | Nastavnik i korisnik na Nadzornoj ploči nisu mogli izabrati osobu u postavkama 8 blokova (pretraga traži sistemsku dozvolu) | visoka | ponuđeni su učesnici kursa koje smije vidjeti | `links_test.php`, Behat scenarij s nastavnikom | zatvoren |
| 27 | Izbor kurseva ignorisan u 5 blokova | srednja | izbor se poštuje | `settings_effect_test.php` | zatvoren |
| 28 | Slika bloka `slider_4` nikad se nije prikazala | srednja | slika je pozadina slajdova | `settings_effect_test.php` | zatvoren |
| 29 | Dugme „Kontaktirajte nas“ vraćalo je neprijavljene na naslovnicu | srednja | vodi na prijavu, a nema ga kad je podrška isključena | `links_test.php` | zatvoren |
| 30 | Moodle 4.5: menadžer nije mogao otvoriti form builder | srednja | stranica se dodaje i bez kategorije za lokalne dodatke | `settings_test.php` | zatvoren |
| 31 | Više postavki blokova se snima, ali nema efekta | srednja | svaka postavka sada mijenja prikaz | `settings_effect_test.php` | zatvoren |
| 32 | „Dugme za upis: da“ bez teksta nije prikazivalo dugme | niska | rezervni tekst iz jezgre | `settings_effect_test.php` | zatvoren |
| 33 | Opis postavke „Dozvoli sve blokove svuda“ nije tačan (utiče samo na blok About) | niska | ispravljen opis | nema (samo tekst) | zatvoren |
| 34 | Provjere rasporeda, slika i pristupačnosti te test skrivenog menija na 5.2 i 5.3 gledali su stranicu za prijavu, a ne naslovnicu: raniji „prolaz“ na tim verzijama nije vrijedio | srednja (test) | testovi uključuju javni pristup i padaju kad naslovnica ili blokovi nisu prikazani | Behat (pao na 5.2 i 5.3) | zatvoren |
| 35 | Blok najbolje ocijenjenih kurseva pri istim ocjenama mijenjao je redoslijed (MariaDB) | niska | drugi kriterij sortiranja | `links_test.php`; `settings_effect_test.php` (pao na 4.5 MariaDB) | zatvoren |
| 36 | U postavkama bloka nastavniku je prva osoba s liste bila unaprijed izabrana, pa bi snimanje tiho postavilo osobu koju nije izabrao | srednja | lista za jednu osobu počinje praznom stavkom | Behat scenarij s nastavnikom (pao na svim verzijama) | zatvoren |
| 37 | Pri kopiranju kursa nestajao je drugi od dva bloka istih postavki a različitih slika | niska | postavke pamte otisak fajlova bloka (za već snimljene blokove od sljedećeg snimanja) | `backup_test.php` | zatvoren |
| 38 | Poslije vraćanja kursa na **drugi** sajt, izabrane osobe, kursevi, kategorije i forma u postavkama blokova mogli su pokazivati na tuđe zapise | niska | na drugom sajtu se ti izbori prazne; na istom ostaju | `backup_test.php` | zatvoren |
| 39 | Uz položaj prijave „Sredina“ na Moodleu 5.2 i 5.3 nestajale su upute za prijavu koje je administrator upisao | srednja | upute forme su vidljive i na širokom ekranu | Behat (`settings.feature`) | zatvoren |
| 40 | Boja podnožja je mijenjala i boju teksta dugmeta ponovljenog u podnožju (slab kontrast) | srednja | pravilo za linkove ne dira dugmad | Behat, `theme_test.php` | zatvoren |
| 41 | Kad su upisani samo kontakti, na širokom ekranu ostajao je prazan pojas podnožja | niska | takvo podnožje se na širokom ekranu ne prikazuje | Behat, `theme_test.php` | zatvoren |
| 42 | U mreži kurseva slika je stajala pored teksta i stiskala ga | niska | slika je iznad teksta | Behat | zatvoren |
| 43 | Dva uzastopna vraćanja iste kopije s drugog sajta u isti kurs udvajala su blokove s izborima | niska | vraćeni blok pamti iz čega je nastao | `backup_test.php` | zatvoren |
| 44 | Uz uključen tamni način Moodlea 5.3 tekst u karticama blokova bio je nečitljiv (svijetao tekst na bijeloj pozadini, kontrast 1,3) | visoka | pozadine kartica prate boju teme; u svijetlom načinu ostaju kao prije | `darkmode.feature` (svi blokovi, axe; pao na 5.3 prije popravke) | zatvoren |
| 45 | Blok s vlastitom svijetlom podlogom imao je u tamnom načinu Moodlea 5.3 svijetao tekst na njoj | visoka | blok s izabranim bojama zadržava svijetli prikaz | `darkmode.feature`, `all_blocks_test.php` | zatvoren |
| 46 | Natpis prekidača „Edit mode“ taman na tamnom obojenom zaglavlju (nova postavka, samo 5.3) | srednja | boja natpisa prati zaglavlje | `settings.feature` | zatvoren |
| 47 | Svijetla glavna boja (npr. žuta) davala je bijeli tekst na svijetloj podlozi i nečitljive linkove; na nekim srednjim tonovima druge boje tamni tekst je imao kontrast ispod 4,5 | srednja | tema računa boju teksta i čitljiv oblik glavne boje | `theme_test::test_text_on_own_colours`; uz to 20.000 nasumičnih boja, bez vrijednosti ispod 4,5 | zatvoren |
| 48 | Bijeli tekst na tirkiznom kraju prelaza (brojači, podnožje 5, prednosti u uvodnoj slici) imao je slab kontrast | srednja | mirniji prelaz iza teksta, tamniji donji dio slike | nema automatskog testa: axe ne mjeri kontrast na prelazima; pregledano na snimkama | popravljen |
| 49 | Tabela poređenja je na telefonu bila odsječena na preporučenoj koloni | srednja | naziv reda stoji iznad vrijednosti, sve kolone stanu na ekran | provjera rasporeda u Behatu javlja odsječenu tabelu (`comparison cut off`) | zatvoren |
| 50 | Slika objave je na listi bloga pokrivala link na komentare | niska | link stoji na kraju kartice | `pages.feature` snima stranicu | zatvoren |
| 51 | Na Moodleu 5 naslovnica je zadano isključena, pa se postavljena demo stranica nije mogla vidjeti | srednja | postavljanje demo stranice uključuje naslovnicu, uklanjanje vraća staro stanje | `demo.feature` (pao u runu `51664294656`), `demo_test.php` | zatvoren |
| 52 | Vlastiti varijabilni font se učitavao bez raspona debljina, pa su naslovi bili umjetno podebljani | niska | tema prepoznaje varijabilni font i navodi raspon | `theme_test::test_fonts_of_the_theme` provjerava prepoznavanje na svim isporučenim fontovima | zatvoren |
| 53 | Lato iz Google fontova nema slova Č, č, Đ i đ (isto i u originalu), pa bi ih preglednik crtao drugim fontom | srednja | proširena slova dolaze iz verzije Lato 2.015 istog autora | sva slova svih 20 fontova provjerena čitanjem datoteka (ručno, nije u CI-ju); jedini preostali nedostatak za bosanski je podebljano Đ u fontu Oxygen, navedeno uz postavku | popravljen |
| 54 | Postavljanje demo stranice za firme se rušilo: stavke mozaika bez slike upisivale su datoteku bez imena | visoka | prazna polja stavki se ne spremaju | `demo_test.php` (3 testa pala na svim verzijama u runu `51672827887`, prošla u `51675483331`) | zatvoren |
| 55 | Test zaglavlja je pretpostavio da posjetilac ne vidi kategorije, što zadano važi tek od Moodlea 5.2 | niska (test) | test sam uključuje obaveznu prijavu | `theme_test::test_parts_of_the_header` (pao na 4.5 u runu `51672827887`, prošao u `51675483331`) | zatvoren |
| 56 | Na Moodleu 4.5 i 5.0 dugmad za uređivanje bloka preko cijele širine stajala su uz samu ivicu prozora, pa ih je Firefox prekrivao trakom za pomicanje | srednja | isti razmak kao naslov bloka | `regions.feature` provjerava razmak; na 5.0 s Firefoxom palo 10 scenarija u runu `51675483331` | zatvoren |
| 57 | Na Moodleu 5.3 sekcije početne stranice nisu bile preko cijele širine (57 px prazno sa svake strane) | srednja | tema poništava i novo pravilo Boosta 5.3 | provjera rasporeda u Behatu mjeri širinu regija (`not as wide as the page`); greška nađena na snimkama, ranije je nijedan test nije hvatao. Ista provjera nad snimljenom stranicom pada sa starim stilovima (1253 od 1367 px) i prolazi s novim | zatvoren |
| 58 | Na Moodleu 5.3 glavni meni i prekidač za uređivanje nisu koristili izabrani font | niska | font Moodleovih novih komponenti prati temu | `settings.feature` provjerava font menija; nad snimljenom stranicom pada sa starim stilovima (Noto Sans) i prolazi s novim | zatvoren |
| 59 | Pločice na kontrolnoj tabli dodirivale su karticu ispod i nisu bile poravnate s njom | niska | razmak i poravnanje | pregled na snimkama | popravljen |
| 60 | Provjera fontova je padala zbog skripte MathJax, koju sam Moodle učitava s cdn.jsdelivr.net | niska (test) | provjera gleda fontove i stilove, ne skripte | `settings.feature` (pao na 4.5) | zatvoren |
| 61 | Kartice kurseva na naslovnici: Moodleovo pravilo je davalo 8 umjesto 24 px razmaka, tekst je bio uz ivicu, a slika odrezana | srednja | tema vraća svoj razmak | provjera rasporeda u Behatu (`course card without room`); pada na snimljenoj stranici sa starim stilovima | zatvoren |
| 62 | Naslov i sadržaj kataloga, pretrage i bloga počinjali su 23 px desno od logotipa; na telefonu je razmak bio 8, 20 ili 28 px, zavisno od stranice | niska | jedna ivica na računaru, 20 px na telefonu | `title beside the logo`, `margin of the content`; padaju sa starim stilovima | zatvoren |
| 63 | Redovi s tri kartice (utisci) završavali su 48 px prije desne ivice | niska | do tri kartice popunjavaju red ili stoje po sredini | `row not in the middle`; pada sa starim stilovima | zatvoren |
| 64 | Označene riječi u rezultatima pretrage slabo su se čitale u tamnom načinu (tamnotirkizna na tamnoplavoj) | srednja | oznaka u boji teme s tamnim tekstom | pregled na snimkama | popravljen |
| 65 | Broj kurseva u kategorijama stajao je bez riječi (samo „2”) | niska | „Courses: 2”, „Kursevi: 2” | PHPUnit `test_number_of_courses_has_a_label` | zatvoren |
| 66 | Sitnice u izgledu: opis je dodirivao dugme u tamnim cijenama, uvod aktivnosti stajao je po sredini široke stranice, šara u zaglavlju bila je presječena, naslovi sadržaja bili su sivi, profil je na širem telefonu imao dvije uske kolone | niska | po jedno ciljano pravilo | mjerenje i pregled na snimkama 4.5 i 5.3 | popravljen |
| 67 | Potvrda o uplati štampala se s praznom drugom stranicom, a iz tamnog načina na tamnoj podlozi sa svijetlim tekstom | srednja | pravila za štampu: crn tekst na bijelom, visina po sadržaju | korak `the Educa receipt is ready for paper`; na snimljenim stranicama 4.5 i 5.3 pada sa starim stilovima; PDF iz Chromea pregledan | zatvoren |
| 68 | Moodle 5.3: u zaglavljima 5, 7, 8, 11 i 14 stavke glavnog menija stajale su 12 do 38 px prenisko, u zaglavlju 5 ispod plave trake; zaglavlje 13 nije imalo velika slova | srednja | visina stavki prema redu zaglavlja, pravila i za novi meni Moodlea 5.3 | `menu entry not in its line` i scenarij za šest zaglavlja; na snimljenim stranicama pada sa starim stilovima | zatvoren |
| 69 | Glavni naslov (h1): pet hero blokova pravilo je drugi pored imena stranice, a potvrda o uplati nije imala nijedan | niska | hero blokovi koriste h2 istog izgleda, potvrda h1 | `main headings`; pada na snimljenim stranicama; izgled prije i poslije isti u pikselu | zatvoren |
| 70 | Svijetla podnožja 3, 4, 7 i 9 u tamnom načinu: ikone mreža bile su tamne na tamnom (kontrast 1,3), a taman logo se nije vidio | srednja | svijetle ikone; svijetli logo iz postavki zamjenjuje i logo ovih podnožja | `icons of the footer in the dark mode` i PHPUnit provjera pravila za logo; provjera ikona na lokalnim stranicama pada sa starim stilovima | zatvoren |
| 71 | Podnožje 2: tekst poziva stajao je 36 px lijevo od kolona, a na uskom prozoru s klizačem stranica se pomicala u stranu | niska | traka u boji bez jedinica širine ekrana | `call of the footer beside its columns` i `page scrolls sideways`; padaju na starim stilovima | zatvoren |
| 72 | Podnožje 4: kontakti nisu bili po sredini kao ostatak | niska | jedno pravilo | pregled na slikama | popravljen |
| 73 | Blog 5: naslov je dodirivao dugme; u tamnom načinu dugme je bilo podvučeno | niska | razmak i pravilo za dugme | `title of the blog touches the button`; pada na starim stilovima | zatvoren |
| 74 | Bez trake naslova ime stranice bilo je sivo umjesto boje naslova | niska | pravilo naslovnice važi za sve stranice bez trake | pregled na slikama | popravljen |
| 75 | Tastatura: na tamnoj gornjoj traci okvir fokusa oko loga, korisničkog menija, prekidača i dugmeta menija na telefonu bio je jedva vidljiv (kontrast 1,6 do 2,8; potrebno 3) | srednja | okvir u boji teksta trake | `weak focus` u zajedničkoj provjeri stranica; na snimljenim stranicama 4.5 i 5.3 pada sa starim stilovima | zatvoren |
| 76 | Podnožje 8: tipka Tab išla je prvo na logo i ikone na dnu, pa nazad gore na kolone | niska | dijelovi podnožja pišu se redom kojim se vide | korak `the Tab key walks through the whole Educa page` i PHPUnit `test_footer_order`; korak na snimljenim stranicama 4.5 i 5.3 pada na starom podnožju | zatvoren |
| 77 | Izbor samo podloge bloka: na tamnoj podlozi oko 40 blokova imalo je nečitljiv tamni tekst (kontrast 1,2 do 1,8), a tamni blokovi na svijetloj podlozi bijeli tekst; isto za podlogu kartice, pločice i panela | srednja | tekst prati svjetlinu izabrane podloge; boje teksta koje urednik izabere ostaju glavne | `backgrounds.feature` (svih 120 blokova na tamnoj i na jarkoj podlozi) i PHPUnit `test_text_follows_the_chosen_background`; mjereno i na snimljenim stranicama 4.5 (4 podloge) i 5.3 (8 podloga), prije i poslije | zatvoren |
| 78 | Bijeli tekst na svijetloj slici bio je slabo čitljiv na dijelu slike: hero 3, slider 8, slider 4 na uskom ekranu i prijava preko slike (obje varijante) na uskom ekranu | srednja | tamni sloj pokriva mjesto na kojem tekst stoji | `backgrounds.feature`, korak `the texts of the Educa blocks can be read on white pictures` mjeri kontrast iz piksela sa sasvim bijelim slikama (1400 i 500 px); na snimljenim stranicama pada sa starim stilovima, a prolazi s novim na 4.5 i 5.3 | zatvoren |
| 79 | Blok s aplikacijama: preljev je stajao uz prozor, pa je bijeli tekst pri pomjeranju stranice na uskom ekranu prelazio preko svijetlog ugla | niska | preljev se pomjera s blokom | isti korak pao je u CI-ju (run `51765380468`, Moodle 4.5) i ponovljen je lokalno na toj stranici; s novim stilom prolazi u svakom položaju pomjeranja | zatvoren |
| 80 | Novo polje "Samo objave iz posljednjih" u četiri blog bloka nije imalo učinka kad su objave izabrane ručno | niska | granica starosti važi i za izabrane objave | `settings_effect_test` (svaka postavka mora promijeniti prikaz) pao je u CI-ju (run `51836126061`); proširen `cards_test` | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 81 | Vlastita boja ručno unesenog događaja bojila je i dan i mjesec, pa je na tamnoj ili svijetloj podlozi bloka kontrast bio 1,56 odnosno 2,33 | srednja | boja je samo linija sa strane; tekst zadržava boju teme | `backgrounds.feature` (tamne i svijetle podloge) pao je u CI-ju (run `51840450255`) | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 82 | Dugme "Prikaži mapu" u kontakt bloku mijenjalo je boju između svijetlog i tamnog načina, iako blok s izabranim bojama mora izgledati isto | niska | dugme ima vlastite stalne boje | `darkmode.feature` pao je u CI-ju (run `51840450255`) | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 83 | Alat za prenos blokova nije nalazio fajlove bloka (pogrešan poziv za listu fajlova) | srednja | fajlovi se čitaju po kontekstu i komponenti | `migration_test` pao je u CI-ju (run `51840450255`) | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 84 | Sažeti prikaz osoba nije se primjenjivao: stil teme je bio jači od stila bloka | niska | jači selektor u bloku | nađeno pregledom u pregledniku; nema automatskog testa | zatvoren |
| 85 | Ručno unesen događaj bez poveznice prikazivao je naslov kao običan sitan tekst | niska | naslov bez poveznice ima isti stil kao naslov s poveznicom | nađeno pregledom u pregledniku; nema automatskog testa | zatvoren |
| 86 | U jezicima zdesna nalijevo strelica na karticama kategorija (varijanta sa strelicama) pokazivala je udesno | niska | strelica i njen pomak okrenuti su za te jezike | nađeno pregledom u pregledniku; izmjereno nakon popravke (strelica ulijevo, pomak -6 px); nema automatskog testa | zatvoren |
| 87 | Uređivač uživo: slika dodana u formu nije se pojavila u pregledu dok se ne promijeni neko drugo polje, a u bloku "O nama" ni tada | niska | pregled prati i listu fajlova u formi; blok "O nama" u pregledu čita sliku koja čeka u formi | `preview_test` (slika iz forme u oba bloka); u pregledniku ponovljeno s blokovima "O nama" i "Kontakt": slika se vidi prije spremanja | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 88 | Test prozora za prijavu pozivao je funkciju koja ne postoji, pa je PHPUnit pao (run `51852206550`) | niska | test koristi `theme_reset_all_caches()` | isti test u CI-ju | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 89 | Uređivač uživo na Moodleu 5.3: stranica pregleda javljala je upozorenje "Undefined array key data-block", jer blok nije predala prikazu s nazivom (run `51859271287`) | srednja | stranica pregleda predaje naziv i broj bloka | Behat scenarij uređivača uživo u CI-ju | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 90 | Uređivač uživo: izmjena upisana u prvih 1,5 s nakon otvaranja nije se nikad pojavila u pregledu (run `51864274413`) | srednja | polazno stanje forme pamti se odmah pri otvaranju | isti Behat scenarij; lokalno u pregledniku: izmjena upisana odmah se vidi, bez suvišnih osvježavanja, ništa spremljeno nakon odustajanja | zatvoren; zeleno u runovima `51867807891` i `51867827917` |
| 91 | Dva bosanska teksta ista kao engleski (`field_iconown`, `liveedit_tablet`); test radnog prostora očekivao atribute drugim redom | niska | tekstovi prevedeni; test ispravljen | `language_test`, `theme_test` zeleni u runu `51864274413` | zatvoren |
| 92 | Behat na Moodleu 5.3 s Firefoxom povremeno je prolazio tek iz drugog pokušaja: poslije "Save changes" Moodle učita stranicu oko pola sekunde kasnije, a do tada stara izgleda spremna | niska (test) | korak koji čeka novu stranicu | dva puna runa bez ponavljanja (`51884041501`, `51886147174`) | zatvoren; zeleno i u runu `51895175973` |
| 93 | Poslije slanja forme poruka je stajala ispod svih blokova pune širine, na naslovnoj oko 6700 px niže, pa je posjetilac nije vidio | srednja | poruke stoje iznad blokova pune širine | `theme_test`, novi scenarij; lokalno 12 stranica s formom na 1400 i 420 px | zatvoren; run `51895175973` |
| 94 | Neispravna adresa u obaveznom polju javljena je kao prazno polje | niska | greška adrese se ne prepisuje | `definition_test`; ista provjera lokalno pada bez popravke | zatvoren; run `51895175973` |
| 95 | Tamni način Moodlea 5.3: kartice i prozori na sivoj podlozi izvan palete teme, veze u zaglavlju kartice s kontrastom 4,33 | niska | tamna paleta postavlja i `--bs-white` | provjera u koraku za tamni način; lokalno tri prijave prije, nijedna poslije | zatvoren; run `51895175973` |
| 96 | Najduži posao u CI-ju trajao je 41,5 od dozvoljenih 45 minuta | niska (CI) | granica 60 minuta | bez testa | zatvoren |

Napomena o privatnosti: MathJax dolazi s vanjskog servera zbog Moodleove zadane postavke, ne zbog teme. Ko to ne želi, mijenja adresu ili isključuje filter u Administracija > Dodaci > Filteri > MathJax.

## Napomena o povjerenom sadržaju

Uređivačka polja (editor) blokova u sistemskom ili kursnom kontekstu ne čiste se (`noclean`), kao kod Moodleovog HTML bloka: samo korisnici koji smiju uređivati blokove mogu unijeti HTML. U korisničkom kontekstu tekst se čisti. Ovo je namjerno i treba ostati dokumentirano u sigurnosnom pregledu.

## Stanje CI-ja

**Stanje 25. 12. 2026. (grana `feat/fork-foundation`):** od `aee4ba6` je dodano mnogo toga (efekti, četvrta demo stranica, dva nova bloka i funkcije iz pregleda "Šta iz originala još nedostaje"). Nijedan run na tim izmjenama još nije prošao u cijelosti. Run `51840450255` (standardni, `d15ff10`): pale su statičke provjere (tri predugačka reda), PHPUnit (1 test) i Behat (3 od 114 scenarija); to su nalazi 81 do 83 i popravljeni su. Puna matrica na ovim izmjenama nije pokrenuta do kraja. Tekst ispod opisuje posljednje potpuno zeleno stanje.

`full` run `51770758873` na commitu `aee4ba6` prošao je na svih deset kombinacija: Moodle 4.5, 5.0, 5.1, 5.2 i 5.3, svaka s PostgreSQL-om i MariaDB-om (PHP 8.1 do 8.4). Prošli su instalacija, statičke provjere, Grunt, PHPUnit (264 testa), Behat (110 od 110 scenarija), test opterećenja (na PostgreSQL poslovima) te Semgrep, Gitleaks, Trivy, SBOM i image provjera. CodeQL i DAST su preskočeni. Instalacijski paket je napravljen iz istog commita; kasnije izmjene su samo u dokumentaciji.

Testovi su provjereni i obrnuto, na kodu bez popravki, i tada su padali:

| Run | Šta je pokrenuto | Rezultat |
|---|---|---|
| `51427971174` | testovi za nalaze 19 do 37 na kodu prije popravki | palo 13 PHPUnit testova, scenarij s nastavnikom i 17 stranica s blokovima |
| `51434686515` | test za nalaz 38 | pao |
| `51465126813` | testovi za nalaze 39 do 43 | pala 2 PHPUnit testa i 3 scenarija; boju dugmeta (40) tu potvrđuje samo PHPUnit provjera pravila |
| `51570628848` | test za nalaz 15 uz ranije polje za boju (samo Moodle 5.3) | pao |
| `51623465310` | testovi za nalaz 45 na kodu bez popravke | pao 1 PHPUnit test i 3 scenarija; provjera vidljivog fokusa pri tome **nije** pala iako je fokus bio sakriven, pa je test popravljen |
| `51628327246` | popravljena provjera fokusa na kodu sa sakrivenim fokusom | palo 12 od 54 scenarija s porukom „No visible focus“ i 1 PHPUnit test; provjera dakle radi |
| `51465493231` | test za nalaz 44 (samo Moodle 5.3) | palo svih 6 stranica |
| `51664294656` | demo stranice prije popravke nalaza 51 | pala 4 scenarija |
| `51672827887` | testovi za nalaze 54 i 55 na kodu bez popravke | pala 3 testa na svim verzijama i 1 na starijim |
| `51675483331` | nalazi 56 i 60 | palo 10 scenarija na 5.0 s Firefoxom, 2 na 4.5 |

Provjere za nalaze 61, 62, 63, 70, 71, 73, 75 i 76 pokrenute su nad snimljenim stranicama sa starim stilovima i tamo padaju; u CI-ju su pokrenute samo s popravkom. Za nalaze 47, 49, 50, 52, 59 i 65 test nije pokretan na kodu bez popravke. Nalazi 48, 53, 59, 64, 66, 72 i 74 nemaju automatski test.

Raniji nezavisni sigurnosni pregled novih dodataka (forma, ocjena kursa, narudžbe, pregledi profila) našao je šest manjih nalaza, svi su popravljeni. Pregled izmjena od 23.12. nije našao novi XSS ni propust u pristupu fajlovima.

Nema poznatih otvorenih nalaza. To ne znači da je spremno za produkciju: stavke ispod nisu testirane.

## Nije testirano

- Izgled: dizajn je nakon ocjene od 24.12.2026. urađen iznova i pregledan na snimkama (desktop, telefon, tamni način); naručilac ga još nije potvrdio. Provjera sa stvarnim čitačem ekrana (npr. NVDA) nije urađena; na 57 snimljenih stranica po verziji provjereni su jezik, naslovi, oblasti stranice i imena kontrola. Tipkom Tab je provjereno da je svaka kontrola blokova dostupna; provjera vidljivog fokusa dokazano hvata sakriven fokus (run `51628327246`). Na ostatku stranice kontrast okvira fokusa izmjeren je na snimljenim stranicama 4.5 i 5.3 (1400 i 420 px, na 5.3 i u tamnom načinu). Tipkom Tab je na tim stranicama, u svih 15 zaglavlja i 10 podnožja dostupna svaka vidljiva kontrola; u CI-ju se to provjerava na blogu i stranici kursa sa svakim podnožjem. U zaglavljima 5, 7 i 14 redoslijed je logo, glavni meni, alati, iako alati stoje iznad menija; to je Moodleov redoslijed.
- Stilovi blokova su provjereni samo s primjerima sadržaja. Tekst na izabranoj podlozi bira tema, ali ako urednik izabere i boju teksta, ona ostaje takva i kad je kontrast slab. Kod preljeva iz svijetle u tamnu boju, koji urednik sam izabere, kontrast nije mjeren.
- Opterećenje na stvarnom serveru i s mnogo korisnika (CI mjeri samo naslovnicu na privremenoj instalaciji).
- Aktivno ZAP skeniranje (napad) i skeniranje kao prijavljen korisnik ili na stvarnom serveru. ZAP u CI-ju samo posmatra stranice koje vidi gost.
- Štampanje potvrde na pravom štampaču i iz Safarija (pregledani su PDF-ovi iz Chromea i Firefoxa). Svijetli logo je u svih 15 zaglavlja pregledan na snimkama Moodlea 5.3, u CI-ju samo u zadanom.
- Nove postavke, 10 podnožja, stilovi bloga, kursa i trake naslova na telefonu pregledani su na lokalnim kopijama snimljenih stranica, ne na stvarnom telefonu.
- Fontovi direktno s Googlea nisu dio CI-ja. Ručno je provjereno: servis odgovara na adrese za Inter, Figtree, Lobster (samo jedna debljina) i par Source Sans 3 / Playfair Display, a taj par se u Chromeu učitava s bosanskim slovima, podebljano i kurzivom.
- Alat za prenos blokova sa sajta s originalnom temom isproban je lokalno samo na jednom ručno upisanom bloku i jediničnim testom; na stvarnom sajtu s originalom nije.
- Nove funkcije od 25. 12. 2026.: pregledane u Chromeu na Moodleu 5.2 (1400 i 420 px, svijetli način). Nisu pregledane u tamnom načinu, u Firefoxu i Safariju, na stvarnom telefonu ni na Moodleu 4.5 do 5.1. Filteri `cf_paid` i `cf_rating`, varijante "slika prije teksta", "slajder visine prozora" i "slajder kurseva na podlozi" nisu pregledani okom. Mapa zavisi od servisa OpenStreetMap i njegovih uslova korištenja; to nije dio CI-ja.
- Jezici zdesna nalijevo: provjerena je samo naslovnica s 18 blokova, lokalno, s engleskim tekstom prikazanim zdesna nalijevo. Stvarni arapski ili hebrejski tekst, ostale stranice i svih 15 zaglavlja nisu provjereni; prevoda teme na te jezike nema.
- Uređivač uživo: isproban lokalno na Moodleu 5.2 u Chromeu s blokovima "Kutije", "O nama" i "Kontakt" (naslov, boja, uređivač teksta, slika dodana u formu, širina telefona, odustajanje, spremanje). Izbor kurseva, osoba i datuma u pregledniku nije isproban (pokriva ih jedinični test), kao ni Atto uređivač, blok u kursu ili na ličnoj kontrolnoj ploči i Moodle 4.5 do 5.1 (tu ga provjerava samo Behat scenarij u CI-ju).
- Radni prostor: pregledan lokalno na kontrolnoj ploči i profilu (1400 i 420 px), kao administrator i kao običan korisnik, i zdesna nalijevo na kontrolnoj ploči. Stranica "Moji kursevi" nije pregledana (lokalno je isključena), a tamni način postoji tek od Moodlea 5.3 i lokalno se ne može pregledati.
- Vlastite ikone: sve 40 pregledano na listu; u blokovima pregledane četiri (kutije i kontakt). Safari stariji od 15.4 ne poznaje svojstvo `mask` bez prefiksa i tamo bi ikona bila puni kvadrat.
- Kontakt blok: dodatni načini kontakta pregledani su lokalno (1400 i 420 px); slika ispred forme nije pregledana okom, a forma nema zaštitu od neželjenih poruka vanjskim servisom (reCAPTCHA iz originala nije prenesena).
- Prozor za prijavu: isproban s ručnom prijavom; s vanjskim načinima prijave (OAuth, SSO) i s menadžerom lozinki nije.
- Instalacija na stvarnom serveru korisnika.
- Pravni pregled licenci (GPL v2/v3, imena "Edumy" i "Cocoon") čeka pravnika.

## Uvjeti za izdanje

Izdanje nije gotovo dok je otvoren kritičan, visok ili srednji nalaz, osim uz pisanu prihvaćenost naručioca. Prije izdanja pokrenuti stupanj `full` na tačnom commitu i popuniti `QA-RELEASE-CHECKLIST.md`.
