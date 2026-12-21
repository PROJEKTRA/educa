# Sigurnosni pregled: Edumy / Cocoon tema i dodaci (osnova za naš fork)

Datum: 2026-12-21
Vrsta: statički pregled koda. Ništa nije pokretano ni mijenjano.

Pregledani izvor (sve putanje u dokumentu su relativne na ovaj folder):
`C:\Projekti\PROJEKTRA\Educa\cocoon-edumy-moodle-v4.0.4\Existing Installations\Moodle 3.8, 3.9, 3.10, 3.11, 4.0 & 4.1\`

## 1. Sažetak

| Težina | Broj | Kriterij |
|---|---|---|
| Kritičan | 5 | Napadač bez prijave ili običan korisnik (student) može preuzeti podatke, poštu servera ili tuđu (admin) sesiju |
| Visok | 7 | Ozbiljna zloupotreba uz određenu ulogu ili uslov, ili ograničeno bez prijave |
| Srednji | 8 | Curenje podataka, ranjive biblioteke, usklađenost |
| Nizak | 8 | Higijena koda, svjesne admin funkcije |

**Zaključak: paket se ne smije prodavati ni postavljati na produkciju dok se ne poprave svi kritični, visoki i srednji nalazi.** `local/cocoon_form_builder` treba napisati ispočetka.

U pretraženom PHP kodu nisu nađeni `eval`, `exec`/`shell_exec`, `curl` i drugi izlazni HTTP zahtjevi iz PHP-a (pa ni SSRF), `move_uploaded_file`, `include` s putanjom iz korisničkog unosa (path traversal), obfuscirani kod ni PHP ubačen u slike i fontove. Jedini nađeni `unserialize` radi nad konstantom (`report/coursestats/classes/observer.php:61`). Nije nađen aktivan backdoor ni "phone-home". Postoje uspavani ostaci s vanjskim hostovima (S-08). Ovo nije dokaz da ih nema: minificirani JS paketi su samo pretraženi po obrascima.

## 2. Kritični nalazi

### K-01 SQL injection bez prijave
- Mjesto: `local/cocoon_form_builder/getformdetail.php:14-25` (upit na `:24`).
- Problem: `$_GET['id']` se lijepi u SQL. Nema `require_login`, capability ni provjere tipa. Uz to je postavljen `Access-Control-Allow-Origin: *` (`:11`).
- Posljedica: anonimni posjetilac može čitati proizvoljne podatke iz Moodle baze (korisnici, hashovi lozinki, tokeni).
- Popravak: `require_login()`, `require_capability('local/<plugin>:manage', context_system::instance())`, `required_param('id', PARAM_INT)`, `$DB->get_record('...', ['id' => $id], '*', MUST_EXIST)`. Ukloniti CORS header.

### K-02 Upravljanje formama potpuno otvoreno (kreiranje, izmjena, brisanje, čitanje)
- Mjesta: `updateinsert.php:11-117`, `delete.php:11-24`, `getformlist.php:11-35`, `getformdetail.php:29-45` (sve u `local/cocoon_form_builder/`).
- Problem: nema prijave, capability ni `sesskey`. `$_POST` se prepisuje sirovim JSON-om i upisuje u bazu bez čišćenja. Brisanje radi običnim GET zahtjevom.
- Posljedice (lanac):
  - Sadržaj forme (`json`, `confirm_message`) blok ispisuje neočišćen (`blocks/cocoon_form/block_cocoon_form.php:145, 229, 237-238, 262, 273`; `confirm_message` i u `local/cocoon_form_builder/submit.php:188`), pa anonimni napadač dobija **stored XSS** na svakoj stranici s formom.
  - Polje `url` postaje cilj preusmjeravanja (`block_cocoon_form.php:137`).
  - Primaoci (`recipients`) se mogu pročitati i zamijeniti, pa prijave korisnika idu napadaču.
  - Forme se mogu obrisati.
  - `updateinsert.php:31-71` snima priloge u korijen `$CFG->dataroot` bez ograničenja veličine i broja i bez brisanja: punjenje diska. Fajlovi nisu web-dostupni, pa ovo nije izvršavanje koda.
- Popravak: servise zamijeniti Moodle external funkcijama (`db/services.php`, `external_api`) s `validate_context` i `require_capability`; strogi `PARAM_*` za svako polje; JSON provjeriti po shemi (dozvoljeni tipovi polja i `subtype`); izlaz kroz `s()`/`format_string()`/`clean_text()`; prilozi kroz File API s `maxbytes` i `accepted_types`.

### K-03 Otvoreni mail relay kroz `submit.php`
- Mjesto: `local/cocoon_form_builder/submit.php:11-195`.
- Problem: nema prijave, `sesskey`, CAPTCHA ni ograničenja učestalosti. Automatski odgovor (`:141-184`) šalje poruku iz forme na svaku adresu koju pošiljalac upiše u polje.
- Posljedica: spam i phishing s našeg mail servera. Uz K-02 napadač određuje i primaoce i HTML sadržaj i priloge.
- Dodatno: `processData()` radi `htmlspecialchars` prije `urldecode` (`:56` pa `:124`), što poništava zaštitu; checkbox vrijednosti (`:67`) se uopšte ne escapuju. Ubacivanje HTML-a u mail primaocu.
- Popravak: `require_sesskey()`, CAPTCHA za neprijavljene, rate limit po IP-u i formi, prvo dekodirati pa escapovati, automatski odgovor samo na provjerenu adresu i bez sadržaja koji kontroliše pošiljalac. Slati kroz `email_to_user()`.

### K-04 Stored XSS preko imena i prezimena na profilu
- Mjesto: `theme/edumy/classes/output/core_user/myprofile/renderer.php:157` (ime i prezime u `alt` atributu bez `s()`).
- Problem (pretpostavka o core-u, potvrditi testom): Moodle čisti ime s `PARAM_NOTAGS`, što uklanja tagove, ali ne navodnike. Navodnik zatvara atribut i dozvoljava dodavanje event handlera.
- Posljedica: svaki korisnik koji smije mijenjati svoje ime može izvršiti skriptu u browseru svakoga ko otvori njegov profil, uključujući administratora.
- Isti obrazac: tooltip atributi za društvene mreže (`renderer.php:390-402`, `ccn/user_handler/ccn_user_handler.php:224-236`). Ta polja ne postoje u novijem core-u; kod treba ukloniti.
- Popravak: `html_writer::img()` ili `s()` za svaku vrijednost u atributu; avatar kroz `$OUTPUT->user_picture()`.

### K-05 Stored XSS preko naslova blog zapisa
- Mjesta: `theme/edumy/renderers/blog_renderer.php:245, 303, 342, 379`; `blocks/cocoon_blog_recent/block_cocoon_blog_recent.php:135`; `blocks/cocoon_blog_recent_list/block_cocoon_blog_recent_list.php:110`; `blocks/cocoon_blog_recent_slider/block_cocoon_blog_recent_slider.php:138`.
- Problem: `$entry->subject` (ili `format_text` rezultat, koji ne štiti atribute) ide u `alt="..."`.
- Posljedica: svaki korisnik s pravom pisanja bloga izvršava skriptu kod čitalaca. Pretpostavka o core-u: naslov je `PARAM_TEXT` (navodnici prolaze). Potvrditi testom.
- Popravak: `s()` u atributima, `format_string()` u tekstu.

## 3. Visoki nalazi

### V-01 Blok "custom HTML": svaki korisnik ubacuje skriptu na svoju kontrolnu tablu
- Mjesta: `blocks/cocoon_custom_html/block_cocoon_custom_html.php:22-25` (`trulyAll`, uključuje `my`), `:43, 51, 59, 66` (`noclean => true`); `db/access.php:4-12` (`myaddinstance` za ulogu `user`); `edit_form.php:14, 18` (`PARAM_RAW`).
- Posljedica: sam po sebi XSS na vlastitoj stranici (opasno uz "Prijavi se kao"); u kursu ga nastavnik koristi protiv studenata i admina.
- **Postaje kritičan ako se potvrdi lanac s V-02** (korisnik pošalje adminu link koji prikazuje njegov blok).
- Popravak: ukloniti `noclean`; koristiti isto pravilo kao core `block_html` (`content_is_trusted()`); ukloniti `myaddinstance` za `user` ili uvijek čistiti sadržaj na dashboardu.

### V-02 Prikaz bilo kojeg bloka po ID-u bez provjere prava
- Mjesta: `theme/edumy/layout/ccn_visualize_block.php:13-37`, uključuje se iz `theme/edumy/config.php:36-38`; `theme/edumy/ccn/visualize/ccn_lcvb_updresp.php:13-41`.
- Problem: `bui_editid` / `ccn_bid` se koristi bez provjere konteksta i capability-ja. `updresp` traži samo ulogu menadžera ili kreatora kursa bilo gdje.
- Posljedica: čitanje sadržaja blokova iz tuđih kurseva i s tuđih dashboarda; prenošenje XSS-a iz V-01 i V-05 na bilo koju `admin` stranicu preko linka.
- Za potvrditi na test instanci: koje `admin` layout stranice otvaraju obični korisnici i da li core prekine zahtjev prije renderovanja layouta.
- Popravak: živi pregled je aktivna funkcija, pa ga za paritet funkcionalnosti treba ponovo napisati: `require_capability('moodle/block:edit', context_block::instance($id))`, `require_sesskey()`, `PARAM_INT`. Uklanjanje je odluka o proizvodu.

### V-03 AJAX za izmjenu blokova: eskalacija privilegija i CSRF
- Mjesta: `theme/edumy/ccn/visualize/ccn_lcvb_upd.php:18-48`; `__MOVED_TO_SKOLA_ccn_lcvb_upd_page.php:18-80` (ista funkcija); `_MOVED_TO_SKOLAccn_lcvb_add.php:13-51`; provjera uloge `ccn/user_handler/ccn_user_handler.php:243-263`.
- Problem: dovoljna je uloga `manager` ili `coursecreator` **bilo gdje** (npr. u jednoj kategoriji). Nema provjere nad kontekstom bloka, nema `sesskey`, imena i vrijednosti konfiguracije su proizvoljni. `_add` instancira klasu bloka prema parametru iz URL-a.
- Posljedica: izmjena bilo kojeg bloka na cijelom sajtu (stored XSS za admina, SQL injection iz V-04), i to i preko tuđe stranice (CSRF).
- Popravak: `ccn_lcvb_upd.php` i oba `MOVED` fajla su uspavani ostaci (poziv iz aktivnog koda nije nađen), obrisati ih. `ccn_lcvb_updresp.php` se **koristi** za živi pregled bloka (`layout/ccn_visualize_block.php:15`); vidi V-02. Svako novo snimanje samo kroz external funkcije s provjerom po kontekstu bloka.

### V-04 SQL injection preko konfiguracije bloka forme
- Mjesto: `blocks/cocoon_form/block_cocoon_form.php:64-66`.
- Problem: `$this->config->form` se lijepi u SQL. Obrazac za uređivanje nudi select, ali vrijednost se može postaviti mimo njega (V-03, vraćanje pripremljenog backupa kursa).
- Popravak: `$DB->get_record('...', ['id' => (int) $this->config->form])` i obrada slučaja kada zapis ne postoji.

### V-05 Sistemski XSS kroz konfiguraciju blokova
Svako ko smije dodati blok (`editingteacher`, `manager`) može ubaciti skriptu koju izvršavaju studenti i administratori.

| Obrazac | Raširenost | Primjeri |
|---|---|---|
| Konfiguracija spojena direktno u HTML (gornja granica: obrazac hvata i ranije formatirane vrijednosti) | 97 od 107 blokova (348 linija) | `blocks/cocoon_hero_1/block_cocoon_hero_1.php:74-75` |
| Sirova vrijednost u `data-ccn-cv="..."` | 34 bloka | `cocoon_event_list`, `cocoon_hero_1` |
| Vrijednost spojena u `style="..."` | 37 blokova | isti obrazac za margine: `ccn/block_handler/attributes.php:20, 24` |
| Konfiguracija u `href` (sirova ili kroz `format_text`) | 39 blokova | `cocoon_hero_1:95`, `cocoon_course_enrl_c:71`, `cocoon_course_grid_7:310` |
| `noclean => true` bez provjere povjerenja | 4 bloka | `cocoon_about_1:61`, `cocoon_about_2:36, 38`, `cocoon_tabs:120`, `cocoon_custom_html` |
| `PARAM_RAW` u `edit_form.php` | 302 `setType` poziva | `ccn/block_handler/edit.php` (`config_ccn_css_class`) |

- `format_text()` čisti HTML tijelo, ali **ne štiti atribute** i ne blokira `javascript:` u običnom tekstu koji završi u `href`.
- Isti obrazac u `ccn/general_handler/ccn_video_handler.php` (ID videa iz URL-a).
- Postavka `dev_expose_blocks` (`ccn/block_handler/ccn_block_handler.php:13, 87`) dozvoljava sve blokove svuda, pa i na dashboardu. Ukloniti je.
- Popravak: prelazak na renderable + Mustache s `{{ }}`; `s()` za atribute; `PARAM_URL` i `moodle_url` za linkove; validacija boja (regex) i margina (`PARAM_INT`); `format_string()` za naslove; `format_text()` s kontekstom i bez `noclean`. Dodati CI provjeru koja odbija spajanje `config->` u HTML.

### V-06 `csvgen.php` dostupan bez prijave
- Mjesto: `report/coursestats/csvgen.php:25-103`.
- Problem: za razliku od ostalih stranica izvještaja, nema `require_login` ni `admin_externalpage_setup`.
- Posljedica: anonimni posjetilac preuzima nazive svih kategorija (i skrivenih) i statistiku kurseva.
- Popravak: `admin_externalpage_setup('reportcoursestats')`, `csv_export_writer` (štiti i od formula u CSV-u).

### V-07 Forma bloka (ne-AJAX) bez `sesskey` i CAPTCHA
- Mjesto: `blocks/cocoon_form/block_cocoon_form.php:77-202`.
- Posljedica: na javnoj stranici anonimni posjetilac ili tuđi sajt može masovno slati formu; automatski odgovor (`:158-200`) ide na upisanu adresu; checkbox vrijednosti ulaze u mail neescapovane (`:101`).
- Popravak: jedan zajednički obrađivač za AJAX i običan POST, s mjerama iz K-03.

## 4. Srednji nalazi

### S-01 Profil i blokovi zanemaruju postavke privatnosti
- `myprofile/renderer.php:376-380` prikazuje telefon i e-mail bez provjere `maildisplay`, identity pravila i (za telefon) `hiddenuserfields`.
- `blocks/cocoon_course_instructor/...:66` i `blocks/cocoon_users/block_cocoon_users.php:74` prikazuju zadnji pristup bez provjere `hiddenuserfields`.
- Popravak: koristiti core `user_get_user_details()` i `\core_user\fields` s provjerom konteksta.

### S-02 Skriveni kursevi i privatni kalendarski događaji vidljivi svima
- Kursevi: `ccn/course_handler/ccn_course_handler.php:12-36` ne provjerava vidljivost; `:738-749` uzima primjere iz svih kurseva.
- Događaji: `ccn/event_handler/ccn_event_handler.php:12, 31-41, 56`; `blocks/cocoon_event_list/...:34, 130-158`; `blocks/cocoon_event_list_2/...:167-174`. Zadano se uzimaju prvi događaji s cijelog sajta, bez obzira na vlasnika.
- Naziv i lokacija se ispisuju bez `format_string()`/`s()`; ako lokacija u core-u nije očišćena, ovo je i XSS (potvrditi).
- Popravak: `core_course_category::can_view_course_info()`, kalendarski API s provjerom prava, escapovanje.

### S-03 Ocjenjivanje kursa: CSRF i nema opsega
- Mjesto: `theme/edumy/ccn/form_handler/ccn_rate_course.php:12-35`.
- Nema `require_sesskey()`; `rating` je bilo koji cijeli broj, pa se prosjek može pokvariti.
- Popravak: `require_sesskey()`, provjera 1-5, `sesskey` polje u formi bloka.

### S-04 Ubacivanje HTML-a u mail kontakt forme
- Mjesto: `local/contact/classes/local_contact.php:256` (regex bez `$` na kraju), `:273, 294` (ime polja neescapovano), `:309` (user agent i referer neescapovani).
- Posljedica: anonimni pošiljalac ubacuje linkove i HTML u poruku koju prima administrator (phishing).
- Popravak: `s()` za ključeve i zaglavlja, sidren regex, obrada nizova prije `trim()`. Po mogućnosti uzeti zadnju zvaničnu verziju plugina (isporučena je 1.0.0 iz 2019).

### S-05 Ugrađen PHPMailer 5.1 (uspavan)
- Mjesto: `blocks/cocoon_form/phpmailer/class.phpmailer.php:303`.
- Poznate RCE ranjivosti (CVE-2016-10033, CVE-2016-10045). Nije nađen nijedan `require` ovih klasa; `CustomMailer` koristi `get_mailer()`.
- Popravak: obrisati `class.phpmailer.php`, `class.smtp.php` i `language/`. `class.custommailer.php` (kopija `email_to_user()`) se koristi; ukloniti ga kada forma pređe na `email_to_user()`.

### S-06 Ranjive i zastarjele JS biblioteke

| Biblioteka | Verzija | Učitava se | Poznato | Akcija |
|---|---|---|---|---|
| jQuery UI (CDN) | 1.12.1 | da (`block_cocoon_form.php:210-211`) | CVE-2021-41182/41183/41184, CVE-2022-31160 | core jQuery UI ili ukloniti |
| bootstrap-select | 1.13.2 | da | CVE-2019-20921 | ukloniti ili 1.13.18+ |
| Chart.js | 2.8.0 | da (`cocoon_myviews:97, 152`) | CVE-2020-7746 | core Chart API |
| CodeMirror | 5.58.1 | da (stranice postavki) | CVE-2020-7760 | core editor ili 5.65+ |
| jQuery | 3.3.1 | referenca nije nađena | CVE-2019-11358, CVE-2020-11022/11023 | obrisati (core ima svoj) |
| Bootstrap | 4.2.1 | referenca nije nađena | CVE-2019-8331 | obrisati (core ima svoj) |
| jQuery UI (lokalni) | 1.12.1 | referenca nije nađena | kao gore | obrisati |
| CKEditor (CDN) | 4.16.0 | ne (vidi S-08) | više CVE-ova | obrisati |

Ostale (jQuery Migrate 3.0.1, Swiper 7.2.0, Fancybox 3.5.7, Isotope 3.0.4, Owl Carousel 2.0.0, Magnific Popup 1.1.0, mmenu 8.5.3, noUiSlider 14.5.0, spectrum 1.8.1, SimpleBar 3.1.1, smartuploader i dr.) provjeriti s `retire.js` i `npm audit` u CI forka.

### S-07 Privacy API (GDPR)
- Postoji samo 10 `privacy/provider.php` fajlova (9 blokova i `local/contact`).
- Nemaju ga: tema (tabele `theme_edumy_counter` s IP adresom i posjetama profilu, `theme_edumy_courserate` s ocjenama po korisniku), form builder (e-mail adrese), oba izvještaja i 98 blokova.
- `local/contact` se deklariše kao `null_provider`, a šalje ime, e-mail, IP i user agent mailom.
- IP u brojaču je samo heksadecimalno zapisan (`renderer.php:58-60` područje), dakle i dalje lični podatak.
- Popravak: provideri s izvozom i brisanjem za temu; `null_provider` gdje zaista nema podataka; metadata za slanje mailom; rok čuvanja za brojač.

### S-08 Vanjski resursi i uspavani ostaci dobavljača
- Aktivno: jQuery UI s `code.jquery.com` bez SRI (`block_cocoon_form.php:210-211`), Google Fonts (`theme/edumy/lib.php:395+`), Google Maps (`templates/*/footer.mustache:35`). Prenos IP adresa trećim stranama; fontove hostati lokalno.
- Uspavano: `ccn/visualize/src/main.js` i `_main.js` učitavaju CKEditor s `demo.createdbycocoon.com` i sadrže zahtjeve na `localhost:8888`; `ccn_lcvb_construct.php:136` koristi slike s `raphaelv3.sg-host.com`; `local/cocoon_form_builder/dist/index.html` ima isti host kao razvojni fallback (samo kad URL sadrži `localhost:3000`).
- `ccn_lcvb_construct.php` trenutno nije uključen (`ccn_themehandler.php:33-35` zakomentarisano). **Ne uključivati ga**: ispisuje konfiguraciju svih blokova prije provjere prava (`:114` prije `:119`), bez HTML zaštite.
- Popravak: obrisati uspavane `visualize/src/` i `ccn_lcvb_construct.php` (slike zadržati ako trebaju), izbaciti dev hostove iz builda.

## 5. Niski nalazi

- **N-01** `local_contact.php:134`: provjera referera ne radi (`stripos(...) != 0` propušta i kada domena uopšte nije nađena). Štiti `sesskey`. Koristiti `!== 0` ili ukloniti.
- **N-02** `local/contact/index.php:150-154`: provjera prefiksa propušta domene koje počinju kao `wwwroot`. Koristiti `PARAM_LOCALURL`.
- **N-03** `report/coursestats/index.php:108`, `courses.php:72, 78`, `details.php:61`: nazivi bez `format_string()` i `href` bez navodnika.
- **N-04** Varijable direktno u SQL-u, trenutno iz sigurnih izvora: `myprofile/renderer.php:64-66`, `blocks/cocoon_course_rating/...:144, 176-177`. Prepraviti na parametre. Uz to `submit.php:21` ima tvrdo upisan prefiks `mdl_`, a `updateinsert.php:104` radi samo na MySQL-u.
- **N-05** `blocks/cocoon_form/script.js:39-42`: ime lokalnog fajla u HTML (samo vlastiti browser); `:21` ubacuje odgovor servera kao HTML.
- **N-06** Po dizajnu, samo za admina, dokumentovati: proizvoljan JS/CSS iz postavki (`ccn_themehandler.php:450-467`), `noclean` u footeru (`ccn_themehandler_context.php:117-125`). Ispraviti `format_text()` korišten za URL-ove (`:77-114`).

- **N-07** 29 od 65 `*_pluginfile` funkcija (obrazac `blocks/cocoon_about_1/lib.php:17`, grana na `:57`) nema provjeru vlasnika za blok u `CONTEXT_USER` (ostalih 36 je ima). Slike s tuđe kontrolne table mogle bi se preuzeti ako blok tamo može stajati (npr. uz `dev_expose_blocks`). Dodati istu provjeru svuda.
- **N-08** 319 PHP fajlova (bez `lang/` i `phpmailer/`) ne sadrži ni `MOODLE_INTERNAL` ni referencu na `config.php`; uglavnom klase blokova, `edit_form.php`, `lib.php`, `version.php`, `db/access.php`. Direktan poziv onih s izvršnim kodom na vrhu daje fatalnu grešku i, uz uključen prikaz grešaka, otkriva putanju. Dodati `defined('MOODLE_INTERNAL') || die();` tamo gdje codechecker to traži.

## 6. Šta je u redu
- Block `*_pluginfile` funkcije (65) provjeravaju kontekst, prijavu/kategoriju i tačan file area, po obrascu core `block_html` (izuzetak: N-07).
- `theme_edumy_pluginfile` ima listu dozvoljenih file area.
- Pronađeni `accepted_types` za upload u blokovima dozvoljavaju samo rasterske slike.
- `local/contact` provjerava `sesskey` i reCAPTCHA na serveru (ako je podešena i nije isključena).
- `report/overviewstats` koristi prijavu i capability; ostale stranice `coursestats` koriste `admin_externalpage_setup`.
- Popup prijave šalje `logintoken`.

## 7. Preporučeni redoslijed u forku
1. Odmah obrisati uspavano: `ccn_lcvb_upd.php`, oba `MOVED` fajla, `ccn_lcvb_construct.php`, `visualize/src/`, `class.phpmailer.php`, `class.smtp.php`, `phpmailer/language/`, nekorištene JS biblioteke. Ne brisati `ccn_lcvb_updresp.php` i `ccn_visualize_block.php` bez zamjene (V-02); `class.custommailer.php` se uklanja tek s prepisom forme.
2. Ne isporučivati postojeći `local/cocoon_form_builder` ni `block_cocoon_form`; napisati ponovo (K-01 do K-03, V-04, V-07).
3. K-04, K-05, V-06 (male, izolovane izmjene).
4. V-01, V-02, V-05 (prelazak blokova na Mustache i stroge tipove).
5. Srednji pa niski.

Za svaki popravak prvo test koji pada (PHPUnit ili Behat), zatim popravak i ponovni test. U CI dodati: `moodle-plugin-ci` (codechecker, PHPUnit, Behat), statičku sigurnosnu analizu, `retire.js`, testove "anonimni i student dobijaju odbijen pristup" za svaki endpoint.

## 8. Šta NIJE pregledano
- **Nema dinamičkog testiranja.** Nijedan nalaz nije potvrđen na pokrenutoj instanci.
- **Ponašanje Moodle core-a** (PARAM tipovi za naslov bloga, lokaciju događaja, `admin` layout, `bui_editid`, serviranje fajlova) zasniva se na poznavanju core-a; izvorni kod core-a nije bio dostupan. Kompatibilnost s 4.5/5.0 nije ocjenjivana.
- **Blokovi:** većina od 107 glavnih fajlova i gotovo svi `edit_form.php` nisu čitani pojedinačno, nego pretraženi po obrascima. Brojevi u V-05 su rezultat pretrage, ne ručne provjere svakog slučaja.
- **Mustache:** 280 šablona (oko 1.900 `{{{ }}}` ispisa) samo pretraženo; nije provjeren porijeklo svake varijable.
- **Veliki renderer-i i handleri** (`core_renderer.php`, `course_renderer.php`, `renderers.php`, navigacija, `course_handler`, `lib.php`, `settings.php`) pregledani djelimično.
- **Minificirani i React paketi** (form builder, vizualizator, `cocoon.lcvb`, biblioteke): samo pretraga po obrascima; nisu dekompajlirani.
- Binarni fajlovi, fontovi, slike i jezički fajlovi: samo gruba pretraga.
- Folderi van zadane putanje: `Moodle 3.7`, `Demo Installation` (uključujući eventualne backupe i podatke), `For Developers`, `Documentation`, `Licensing`.
- Licence i autorska prava (uključujući GPL/komercijalne licence za Fancybox i Isotope) nisu dio ovog pregleda.
- Nema testova performansi ni pregleda konfiguracije servera.
