# PROVENANCE: porijeklo i licence paketa Edumy 4.0.4

Datum analize: 21.12.2026. Izvor (samo čitan): `cocoon-edumy-moodle-v4.0.4\`, uglavnom `Existing Installations\Moodle 3.8, 3.9, 3.10, 3.11, 4.0 & 4.1\`.

Ovo je tehnička analiza, **nije pravni savjet**. Prije prve prodaje mora je potvrditi pravnik (pitanja su u odjeljku 13).

Oznake presuda:

| Oznaka | Značenje |
|---|---|
| **PRENIJETI** (carry over) | GPL ili kompatibilno: zadržati zaglavlja, dodati atribuciju |
| **IZVORNI** (replace from upstream) | ne uzimati kopiju iz paketa, nego original projekta ili ono što Moodle već isporučuje |
| **NAPISATI** (rewrite) | nije GPL ili porijeklo nejasno: napisati, odnosno dizajnirati, kao naše |
| **IZBACITI** (drop) | ne prenositi |

## 1. Zaključak

1. Fork i prodaja **jesu mogući**, ali samo za GPL dio (PHP i "integrisani HTML"). Funkcionalnosti se mogu preuzeti.
2. **Dizajn se ne može preuzeti.** CSS, slike i dizajn nisu GPL. Po našem čitanju, ni Regular ni Extended ThemeForest licenca ne dozvoljavaju da ih prodajemo dalje u vlastitoj temi. "Identičan izgled" je moguć samo uz pismeno odobrenje nosilaca prava.
3. JavaScript koji je napisao Cocoon nije naveden među GPL dijelovima. Tretirati ga kao ne-GPL i napisati ponovo.
4. Paket sadrži biblioteku **s nekomercijalnom licencom** (jQuery mmenu, CC-BY-NC-4.0), koju tema učitava. Ne smije ući u naš proizvod.
5. Postoje ozbiljni sigurnosni propusti (odjeljak 10). PHP se pravno smije prenijeti, ali dio se mora ponovo napisati.
6. Nema znakova da je paket "nulled", ali u njemu nema ni dokaza kupovine.

## 2. Šta smijemo, a šta ne

**Smijemo**
- Uzeti PHP kod i HTML u njemu (PHP blokovi, rendereri, Mustache predlošci), mijenjati ga i prodavati pod našim imenom, uz GPL i atribuciju.
- Napraviti iste funkcionalnosti (iste blokove, postavke, rasporede) s vlastitim CSS-om, JavaScriptom i slikama.
- Napisati "zasnovano na temi Edumy, autor Cocoon". To je i obaveza poštenog forka.
- Koristiti biblioteke s MIT, BSD, OFL, LGPL ili GPLv3 licencom, preuzete od originalnih autora, uz njihove napomene.

**Ne smijemo**
- Kopirati, prepravljati ni "prefarbati" njihov CSS, slike, ikonice, sličice blokova, demo sadržaj ni vizuelni dizajn.
- Koristiti imena "Edumy" i "Cocoon" kao naš brend, niti ostaviti komponente `theme_edumy` i `block_cocoon_*`. GPL ne daje pravo na tuđe ime. Imena se smiju pojaviti samo u atribuciji.
- Isporučiti mmenu, Counter-Up, Flaticon ikonice, ni kompajlirane pakete bez izvornog koda.
- Staviti staru temu, demo instalaciju ili SQL dumpove u Git ili u isporuku.
- Koristiti riječ "Moodle" u imenu proizvoda, firme ili domene.
- Zabraniti kupcima da dalje dijele GPL dio. To im GPL dozvoljava. Zarada se štiti brendom, podrškom, ažuriranjima i vlastitim dizajnom.

## 3. Metod i ograničenja

Urađeno: pretraga zaglavlja, licencnih oznaka, vanjskih adresa i sumnjivih poziva, čitanje odabranih fajlova, metapodaci fontova, uzorak slika, javni izvori na webu.

**Nije urađeno ili nije potvrđeno:**
- ZIP arhive u `Demo Installation` nisu raspakovane; SQL dumpovi nisu detaljno pregledani.
- `Moodle 3.7` folder nije analiziran.
- Priloženi dodaci nisu upoređeni red po red s originalima, pa ne znamo da li ih je Cocoon mijenjao.
- Nije pregledana svaka od 757 PHP datoteka ni svaka slika.
- Kompajlirani JS paketi procijenjeni su po tragovima u tekstu; tačan spisak biblioteka u njima ne može se utvrditi bez izvornog koda.
- moodle.org i Envato Help stranice odbile su automatsko čitanje (HTTP 403).
- Sigurnosni nalazi su iz čitanja koda, nisu isprobani na instalaciji.

## 4. Licencni okvir

### 4.1 Šta paket kaže

- `Licensing\README_License.txt`: PHP kod i integrisani HTML su GPL; sve ostalo (CSS, slike, dizajn i drugo) je pod licencom kupljenom na ThemeForestu. **JavaScript se ne spominje.**
- `Licensing\GPL.txt` sadrži **GPL verziju 2**, a README ne navodi verziju. Moodle je GPL v3 ili noviji. Kad verzija nije navedena, GPL dozvoljava primaocu da izabere bilo koju, pa bi v3 trebalo biti moguće. Potvrditi s pravnikom.
- 566 od 757 PHP datoteka i 124 od 280 Mustache datoteka nemaju tekst GPL licence u zaglavlju. Oslanjaju se samo na README, pa ga treba sačuvati kao dokaz.

### 4.2 ThemeForest uslovi (Regular i Extended, sažeto)

- Licenca pokriva **jedan krajnji proizvod**. Regular ne dozvoljava prodaju, osim jednom klijentu.
- Extended dozvoljava prodaju tog jednog proizvoda, ali i dalje zabranjuje dalju distribuciju stavke kao šablona, alata ili s izvornim fajlovima, čak i izmijenjene (tačka 8).
- Pojedine komponente ne smiju se izdvajati i koristiti samostalno (tačka 10).
- Gdje za stavku ili njen dio važi GPL, za taj dio vrijedi GPL (tačka 14).

Posljedica, **po našem čitanju tačaka 8 i 10** (na osnovu sažetog teksta uslova; pravnik treba pročitati original): tema koju prodajemo mnogim kupcima je šablon s izvornim fajlovima, pa za ne-GPL dijelove to nije dozvoljeno ni s jednom od dvije licence.

### 4.3 Lanac prava

| Ko | Uloga | Dokaz |
|---|---|---|
| Cocoon, XTRA Enterprises Ltd. (createdbycocoon.com) | autor Moodle teme i blokova | zaglavlja s ©2021 u fajlovima form buildera, zaglavlje glavnog CSS-a, dokumentacija |
| CreativeLayers | autor ThemeForest **HTML šablona** istog imena "Edumy" (13 početnih stranica, Owl, Slick, MaxImage, Isotope) | javni ThemeForest oglas; u paketu se ne spominje |
| Moodle HQ i saradnici | izvorni rendereri i predlošci koje tema preklapa | zaglavlja (npr. Marina Glancy, Ryan Wyllie, Damyon Wiese) |
| Treće strane | biblioteke, fontovi, dodaci | odjeljci 6 do 8 |

Da je Moodle tema nastala iz CreativeLayers šablona je **zaključak** (isto ime, slična struktura i iste biblioteke), ne dokazana činjenica. Treba pitati Cocoon na osnovu čega koristi taj dizajn.

Napomena: komentari na vijetnamskom u form builderu upućuju na to da ga je možda pisao vanjski izvođač.

## 5. Ledger po kategorijama

| Kategorija | Porijeklo | Dokaz u paketu | Presuda |
|---|---|---|---|
| 107 blokova `blocks/cocoon_*`, PHP | Cocoon | README (GPL); većina bez zaglavlja | **PRENIJETI** uz preimenovanje, atribuciju i sigurnosni pregled |
| Ugrađeni CSS i slike unutar PHP-a | Cocoon | README: CSS nije GPL | **NAPISATI** |
| Demo tekstovi i zadane vrijednosti (lorem ipsum, adrese edumy.com) | Cocoon | u `edit_form.php` i blokovima | **NAPISATI** |
| `theme/edumy` PHP: `ccn/*` handleri, `lib.php`, `config.php`, layouti, postavke | Cocoon, dijelom Boost | GPL zaglavlje u `config.php`, `lib.php` | **PRENIJETI** i prilagoditi za 4.5/5.0 |
| Rendereri i preklapanja (`classes/output`, `renderers`, `navigation`) | Moodle jezgro + Cocoon izmjene | GPL zaglavlja i autori jezgra | **IZVORNI** (polazi se od 4.5/5.0 jezgra), pa ponovo primijeniti izmjene |
| Mustache predlošci, kopije jezgra i Boosta (`core*`, `mod_forum`, `theme_boost`) | Moodle + Cocoon | GPL zaglavlja | **IZVORNI** + ponovo primijeniti izmjene |
| Mustache predlošci koje je napisao Cocoon (header, footer) | Cocoon | README (integrisani HTML) | **PRENIJETI** ili napisati novi markup |
| `theme/edumy/templates/ccn_mdl_310` i kod za stare verzije | Cocoon | ime | **IZBACITI** |
| Jezički fajlovi `lang/en`, `lang/ar` | Cocoon | PHP | **PRENIJETI**, tekstove s imenom brenda izmijeniti |
| `db/install.xml`, `upgrade.php`, `version.php` | Cocoon | PHP/XML | **PRENIJETI**; potrebna migracija sa starih imena |
| `ccn/font_handler` (spisak klasa ikonica) | Cocoon + nazivi iz FA, Line Awesome, Flaticon | PHP | **NAPISATI** prema novom setu ikonica |
| Sav CSS u `theme/edumy/style` koji je Cocoonov (`cocoon*.css`, `responsive.css`, `menu.css`, `ccn-*`, mdl i header varijante) | Cocoon (moguće CreativeLayers) | zaglavlje "Created by Cocoon"; README | **NAPISATI** (`menu.css` usto sadrži mmenu) |
| Cocoonov JS: `script.js`, `cocoon.*preprocess*.js`, `cocoon.init*.js`, `blocks/cocoon_form/script.js` | Cocoon | bez licence | **NAPISATI** |
| `custom.css`, `style.css` (prazni ili korisnički) | Cocoon | | **IZBACITI** |
| Documentation, Demo Installation, For Developers, Moodle 3.7 | Cocoon | | **IZBACITI** |

## 6. JavaScript i CSS biblioteke

Moodle 4.5 već isporučuje jQuery 3.7.1, jQuery UI 1.13.2, Popper, Chart.js 4.4.2, PHPMailer 6.9.1, Font Awesome 6.5.2 i Bootstrap 4.6.2. Moodle 5.0 ima Bootstrap 5.3.3 i Font Awesome 6.7.2. U tabelama "jezgro: ne" znači da biblioteka nije na spisku `lib/thirdpartylibs.xml` grane 4.5 (i `theme/boost` spisku), pa se mora preuzeti od autora i isporučiti uz temu; spisak za 5.0 za te biblioteke nije provjeren. **Ista tema mora raditi i s Bootstrapom 4 i s Bootstrapom 5**, ili se održavaju dvije grane.

### 6.1 Blokeri i sporne licence

| Biblioteka | Licenca (dokaz) | Problem | Presuda |
|---|---|---|---|
| **jQuery mmenu 7.3.2** (`jquery.mmenu.all.js`, unutar `menu.css`) | CC-BY-NC-4.0, Fred Heusschen (zaglavlje) | nekomercijalna; učitava se u `config.php`; komercijalna licenca se kupuje posebno | **IZBACITI**; vlastiti meni ili Boost "drawer" |
| **Counter-Up** (+ Waypoints 2.0.3) | u fajlu "GPL v2"; repozitorij GPL-2.0 | ako je samo v2, nije spojivo s GPLv3; učitava se | **IZBACITI**; nekoliko redova vlastitog koda |
| **WOW.js 1.1.3** | u fajlu samo ©; javni izvori: GPLv3 ili komercijalna | pravno ista situacija kao Isotope i fancyBox (GPLv3 grana je upotrebljiva); učitava se | **IZBACITI** iz tehničkih razloga: isti efekat daju CSS i IntersectionObserver |
| **animate.css** | u fajlu bez oznake; starije verzije prema javnim izvorima MIT, novije Hippocratic 2.1 (nije GPL-kompatibilna) | verzija nepotvrđena | **NAPISATI** potrebne animacije |
| **Ace Responsive Menu 1.0** | u fajlu samo autor; na GitHubu bez jasne licence | nema dozvole | **IZBACITI** |
| **Isotope 3.0.4** | GPLv3 ili komercijalna (zaglavlje) | u redu samo ako naš JS koji ga koristi bude GPLv3 | **IZVORNI** (jezgro: ne) ili CSS grid |
| **fancyBox 3.5.7** | GPLv3 ili komercijalna (zaglavlje) | isto | **IZBACITI** (Moodle modal) ili **IZVORNI** (jezgro: ne) |

### 6.2 Ostale biblioteke

| Biblioteka | Licenca (dokaz) | Presuda |
|---|---|---|
| Bootstrap 4.2.1 JS i CSS | MIT (zaglavlje) | **IZVORNI** (jezgro: da) |
| jQuery 3.3.1 (u istom fajlu i jQuery UI 1.12.1), jQuery Migrate 3.0.1, jQuery UI CSS 1.11.4 | MIT | **IZVORNI** jQuery i jQuery UI (jezgro: da); Migrate izbaciti |
| Popper.js 1.x | MIT (zaglavlje) | **IZVORNI** (jezgro: da) |
| Chart.js 2.8.0 (`chart.min.js`; na kraju dodat i kod primjera s analitikom koji se aktivira samo na domeni chartjs.org) | MIT (zaglavlje) | **IZVORNI** (jezgro: da, `core/chart`) |
| Swiper 7.2.0 | MIT | **IZVORNI** (jezgro: ne), aktuelna verzija |
| Owl Carousel 2.0.0 / 2.2.0 (`slider.js`, `slider.css`, `owl.css`) | MIT (zaglavlje) | **IZBACITI**, zamijeniti Swiperom |
| jQuery Cycle 2.9998, MaxImage 2.0.8 (u `slider.js`, `slider.css`) | MIT/GPL (zaglavlje) | **IZBACITI** |
| bootstrap-select 1.13.2 | MIT | **IZBACITI** (Moodle autocomplete) |
| Magnific Popup 1.1.0 (i u `lightbox.css`, `magnific-popup.css`) | MIT upstream | **IZBACITI** ili **IZVORNI** (jezgro: ne) |
| Nivo Lightbox 1.2.0 (CSS i slike tema) | MIT upstream; u fajlu samo © | **IZBACITI** |
| jQuery Knob 1.2.12, Stellar.js 0.6.2, Ian Lunn Parallax 1.1.3 (`parallax.js`) | MIT, odnosno MIT/GPL | **IZBACITI** |
| Parallax.js, M. Wagerfield (`cocoon.script.parallax-scene.js`, i pored imena) | MIT (zaglavlje) | **IZVORNI** (jezgro: ne) ili izbaciti |
| Dropzone, M. Meno (`jquery.smartuploader.js`, preimenovan; `fileuploader.css`) | MIT (zaglavlje) | **IZBACITI** (Moodle filepicker) |
| Kartik date formatter + xdsoft datetimepicker (`timepicker.js`, `timecounter.css`) | upstream permisivne; u fajlu samo © | **IZBACITI** (nativno polje ili Moodle birač) |
| noUiSlider 14.5.0 | MIT (upstream `LICENSE.md`) | **IZVORNI** (jezgro: ne) ili nativni slider |
| SimpleBar 3.1.1 (+ normalize.css) | MIT | **IZBACITI** ili **IZVORNI** (jezgro: ne) |
| Spectrum 1.8.1 | MIT (zaglavlje) | **IZBACITI** (nativni birač boje) |
| scrollTo, ScrollToFixed, lozad 1.16.0, YoutubeBackground, mb.YTPlayer CSS | MIT ili MIT/GPL | **IZBACITI** (nativne mogućnosti preglednika) |
| Snackbar 0.1.14 | MIT (zaglavlje) | **IZBACITI** (Moodle toast) |
| bootstrap-tagsinput 0.8.0 | MIT upstream; u fajlu bez licence | **IZBACITI** |
| font-awesome-animation 0.0.8 | MIT | **IZBACITI** |
| CodeMirror (`cocoon.editor.theme.js` i `.css`, s temama) | MIT (zaglavlje) | **IZVORNI** (jezgro: ne) ili obično polje |
| YUI grafovi u `report_overviewstats` | dio dodatka, GPLv3+ | ide s dodatkom iz izvora |
| `megadropdown.css`, `progressbar.js/.css`, `single-counter.js`, `smartuploader2.js`, `chart-custome.js`, `dashboard-script.js`, `utils.js`, `googlemaps1.js`, `isotope.css`, `ytbg.css`, `bootstrap-edumy.css`, `dashbord_navitaion.css` | nema oznake licence ni autora | **NAPISATI** ili **IZBACITI** |

jQuery UI se u `blocks/cocoon_form` učitava i sa `code.jquery.com`; Google Fonts (Nunito i drugi) i Google Maps učitavaju se s Googlea. Fontove hostovati lokalno (privatnost), vanjske CDN pozive ukloniti.

## 7. Fontovi i setovi ikonica

| Set | Dokaz | Presuda |
|---|---|---|
| Font Awesome 4.7 | font OFL 1.1, CSS MIT (zaglavlje, metapodaci) | **IZVORNI**: Font Awesome 6 (jezgro: da) |
| Line Awesome (Icons8) | metapodaci "Icons8"; upstream MIT ili Good Boy | **IZVORNI** pod MIT (jezgro: nepotvrđeno) ili zamijeniti |
| Flaticon (tri kopije CSS/fonta) | samo "Flaticon" i datum 2019; **nema licence** | **IZBACITI**; zamjena npr. Tabler ili Bootstrap Icons (MIT) |
| CcnFlaticon (Cocoonov set) | font iz 2016, naziv "Flaticon"; nema licence ni autora ikonica | **IZBACITI** |
| Glyphicons Halflings | dolazi uz Bootstrap 3 | **IZBACITI** |
| Slick font | generisan alatom Fontastic; Slick je MIT | **IZBACITI** |
| `ytp-regular` (mb.YTPlayer) | bez metapodataka | **IZBACITI** |

Blokovi u bazi čuvaju nazive klasa ikonica (`flaticon-*`, `la-*`, `fa-*`). Za migraciju postojećih sajtova treba **tabela preslikavanja** na novi set.

## 8. Slike i grafika

| Grupa | Dokaz | Presuda |
|---|---|---|
| `theme/edumy/images` (blog, team, courses i drugo) | pregledan uzorak: sivi placeholderi; bez podataka o autoru ili izvoru | **IZBACITI**; koristiti vlastite ili provjereno slobodne |
| Logotipi, favicon, screenshot, `ccnBg*`, pattern, preloader | Cocoon brend i dizajn | **NAPISATI** (naši) |
| `ccn/visualize/ccn_block/jpeg` (110 velikih i 110 malih sličica) | snimci Cocoonovog dizajna | **NAPISATI**: vlastiti snimci naših blokova |
| `pix/lang` (332 SVG zastave) | bez oznake izvora | **IZVORNI**: set s jasnom licencom (npr. flag-icons, MIT; jezgro: ne) |
| Slike lightboxa i playera (`style/lightbox`, `nivolightbox-themes`, `ytplayer`) | dio biblioteka | **IZBACITI** s bibliotekama |
| `local/contact/pix`, `report/overviewstats/pix` | dio dodataka (GPL) | ide s dodatkom iz izvora |
| `local/cocoon_form_builder/pix` | Cocoon | **NAPISATI** |

## 9. Dodaci, PHP biblioteke, form builder i vizuelni uređivač

| Komponenta | Autor i licenca (dokaz) | Stanje izvornog projekta | Presuda |
|---|---|---|---|
| `local/contact` 1.0.0 (2019) | Michael Milette / TNG Consulting, GPL v3+ (`LICENSE.txt`, zaglavlja) | `michael-milette/moodle-local_contact`, 2.0.0, traži 3.7+; rad na 4.5/5.0 testirati. Nije u jezgru | **IZVORNI**; ne pakovati uz temu, preporučiti instalaciju |
| `report/overviewstats` 1.3 | David Mudrak, GPL v3+ (`LICENSE`) | `mudrd8mz/moodle-report_overviewstats`, 1.7.0 podržava 5.0 do 5.3; za 4.5 potrebno starije izdanje. Nije u jezgru | **IZVORNI** |
| `report/coursestats` 2.8 | Paulo Jr., GPL v3+ (`LICENSE`) | original navodno do 4.3; nasljednik `report_coursestats_v2` navodno 4.5 do 5.1 (iz pretrage, potvrditi na moodle.org). Nije u jezgru | **IZVORNI** ili izbaciti |
| PHPMailer 5.1 (`blocks/cocoon_form/phpmailer`) | LGPL, Prevost i Bointon (zaglavlje) | Moodle isporučuje 6.9.1 | **IZBACITI**; slati preko Moodle mail API-ja |
| `local/cocoon_form_builder`, PHP | Cocoon; zaglavlje bez licence, pokriva ga samo README | nema izvornog projekta | **NAPISATI** (sigurnost) |
| Form builder `builder/main.js`, `main.css`, `dist/index.html` | kompajliran React paket (tragovi Material UI, Redux, Ace, form-builder); poziva na `main.js.LICENSE.txt` **koji ne postoji**; izvornog koda nema | GPL i MIT obaveze ne mogu se ispuniti | **NAPISATI** |
| Vizuelni uređivač `ccn/visualize/*.php` | Cocoon, GPL po README | nema | **NAPISATI** (sigurnost) |
| `ccn/visualize/src/main.js` | kompajliran React paket (Material UI, lodash, spisak Font Awesome ikonica, CKEditor); bez izvora i licenci; CKEditor učitava s **proizvođačevog servera**; ostala adresa `localhost:8888` | isto | **NAPISATI** |
| `src/_main.js`, `_main.css`, fajlovi `_MOVED_TO_SKOLA*` | stare kopije i ostaci drugog proizvoda | | **IZBACITI** |

Moodle jezgro nema zamjenu za form builder za cijeli sajt ni za vizuelni uređivač blokova.

### 9.1 PHP fajlovi s ugrađenim CSS-om, slikama ili tuđim kodom

- `<style>` ili ugrađene slike: blokovi `boxes`, `course_categories`, `myorders`, `parallax_counters`, `parallax_features`, `parallax_subscribe`, `parallax_testimonials`, `slider_6`; `theme/edumy/ccn/ccn_themehandler.php`; `ccn/visualize/ccn_lcvb_construct.php`.
- Oko 155 PHP/Mustache fajlova ima `style=` atribute, a 40 upućuje na slike teme. Stil izdvojiti i napisati ponovo, a putanje slika zamijeniti.
- Tuđi kod u PHP-u s drugim uslovima: PHPMailer (LGPL).

## 10. Provjere licence, "phone home", obfuskacija, nulled

Pretrage su rađene samo u folderu `Existing Installations\Moodle 3.8 ... 4.1`. Folder `Moodle 3.7`, ZIP arhive i SQL u `Demo Installation`, SQL u `For Developers` i `Documentation` **nisu skenirani** na ove stavke.

| Provjera | Nalaz |
|---|---|
| Provjera licencnog ključa ili kupovine | nije nađena |
| Obfuskacija (`eval`, `gzinflate`, `str_rot13`) | nije nađena; `base64_decode` služi za upload |
| PHP pozivi prema vanjskim serverima | nisu nađeni |
| Vanjski resursi iz preglednika | da: `demo.createdbycocoon.com` (CKEditor skripta), `raphaelv3.sg-host.com` (razvojni server, sličice i adresa u `dist/index.html`). Nije provjera licence, ali otkriva IP korisnika i omogućava da tuđi server ubaci kod |
| Znakovi "nulled" paketa | nisu nađeni (nema warez fajlova ni ubačenog koda). To **ne dokazuje** legalnu kupovinu: treba License Certificate i purchase code |

### Sigurnosni nalazi (uzgredni, statička analiza)

| Težina | Nalaz |
|---|---|
| Kritično | `local/cocoon_form_builder/delete.php` i `updateinsert.php`: brisanje i upis formi bez prijave, ovlaštenja i `sesskey`, uz `Access-Control-Allow-Origin: *` |
| Kritično (po verziji) | PHPMailer 5.1 ima poznate kritične ranjivosti (npr. CVE-2016-10033); da li su ovdje iskoristive nije provjereno |
| Visoko | `ccn/visualize/ccn_lcvb_upd.php`: kreator kursa ili menadžer bilo gdje može mijenjati konfiguraciju bilo kojeg bloka; nema `sesskey` |
| Visoko | učitavanje skripte s proizvođačevog servera |
| Visoko | `local/cocoon_form_builder/submit.php`: javni endpoint s uploadom, bez `sesskey` |
| Srednje | `report/coursestats/csvgen.php`: izvoz bez prijave |

Ako se Edumy negdje koristi u produkciji, ove nalaze provjeriti odmah. Ovo nije potpuna sigurnosna revizija.

## 11. Ime "Educa"

- Komponenta `theme_educa`: nije nađena (GitHub pretraga `moodle-theme_educa`: 0 rezultata; web pretraga, i ona ograničena na moodle.org: nema pogodaka). Direktorij moodle.org **nije mogao biti direktno provjeren** (403), pa provjeriti ručno, uključujući Moodle Marketplace. Susjedna imena: `theme_educator`, `theme_educacionbe` i alat Educaplay.
- Brend "Educa" je **zauzet u istoj oblasti**: ThemeForest HTML šablon "Educa - Education & Courses" (PuriCreativeStudio) i WordPress LMS tema "Educa". Postoji i Educa, švicarska javna agencija za digitalno obrazovanje (educa.ch).
- Riječ je opisna, pa je slaba kao žig. Prije ulaganja u brend: pretraga EUIPO, WIPO i nacionalnog zavoda (klase 9 i 42). Razmotriti karakterističnije ime ili dodatak firme.
- Moodle žig: "Moodle" ne smije biti u imenu softvera, firme ili domene; komercijalna upotreba koja sugeriše povezanost traži pismenu dozvolu. Opis "za Moodle" potvrditi s pravnikom ili na trademarks@moodle.com.

## 12. Preporučeni postupak za legalan fork

1. Pribaviti i arhivirati dokaz kupovine (License Certificate) i cijeli originalni paket, izvan Git repozitorija.
2. Pisati Cocoonu i tražiti pismeni odgovor: GPL verzija, status JavaScripta, dozvola (ako je želimo) za dizajn.
3. Krenuti od Boost teme 4.5/5.0; prenositi PHP funkciju po funkciju, iz spiska funkcionalnosti.
4. Dizajn raditi nezavisno: dizajneri ne kopiraju vrijednosti, rasporede ni grafiku iz njihovog CSS-a.
5. Sav naš kod (i CSS i JS) objaviti pod GPL v3 ili novijom; to uklanja sporove oko GPL biblioteka i usklađeno je s Moodleom. Za naše slike i logo može posebna licenca.
6. U svaki preuzeti fajl: zadržati postojeće zaglavlje, dodati naš © s datumom i napomenu o izmjeni.
7. U korijen proizvoda: `LICENSE` (GPL v3), `README`, `thirdpartylibs.xml` i napomena o porijeklu.

Prijedlog teksta napomene (na engleskom, jer je proizvod na engleskom; pravnik potvrđuje):

> [Ime proizvoda] is a modified fork based on the Edumy theme for Moodle, originally developed by Cocoon (XTRA Enterprises Ltd.). PHP code and integrated HTML derived from Edumy are used under the GNU General Public License. Modifications (C) [godina] [naša firma]. The visual design, stylesheets and images of this product are our own and are not taken from Edumy. This product is not affiliated with or endorsed by Cocoon or Moodle HQ.

Rečenicu o dizajnu koristiti samo ako je to zaista tako.

## 13. Otvorena pitanja za pravnika

1. Koja je licenca kupljena (Regular ili Extended), na koje ime i za koji krajnji proizvod? Da li kupac licence odgovara firmi koja će prodavati?
2. Potvrđuje li split licenca pravo na komercijalni fork i prodaju GPL dijela? Koja verzija GPL-a važi, kad je priložen tekst v2 bez navedene verzije?
3. Je li Cocoonov JavaScript GPL (kao dio djela koje radi s Moodleom) ili pod ThemeForest licencom?
4. Šta tačno obuhvata "integrisani HTML" (Mustache, HTML u PHP-u, nazivi CSS klasa)?
5. Koliko sličan smije biti novi dizajn (raspored blokova, varijante headera i početnih stranica) a da ne bude povreda? Važe li prava i u zemljama u kojima prodajemo?
6. Ima li CreativeLayers prava na dizajn i markup Moodle teme?
7. Obaveze prema GPL-u pri prodaji: isporuka izvora, napomene o izmjenama, ugovorne odredbe prema kupcima (šta se smije ograničiti, a šta ne).
8. Smiju li naš CSS i slike imati vlasničku licencu, s obzirom na Moodleov stav o GPL-u za dodatke?
9. Da li je "Educa" slobodno kao ime i žig; kako smijemo pisati "za Moodle"?
10. Treba li obavijestiti Cocoon prije prodaje i postoji li rizik zbog ThemeForest uslova čak i kad se ne koristi ništa ne-GPL?

## 14. Izvori (provjereno 21.12.2026)

- https://themeforest.net/licenses/standard
- https://themeforest.net/licenses/terms/regular
- https://themeforest.net/licenses/terms/extended
- https://themeforest.net/item/edumy-lms-online-education-course-school-html-template/24648034
- https://themeforest.net/item/educa-education-courses-html-template/13472354
- https://www.wpeka.com/wordpress-lms-themes.html
- https://moodle.com/trademarks/
- https://raw.githubusercontent.com/moodle/moodle/MOODLE_405_STABLE/lib/thirdpartylibs.xml
- https://raw.githubusercontent.com/moodle/moodle/MOODLE_405_STABLE/theme/boost/thirdpartylibs.xml
- https://raw.githubusercontent.com/moodle/moodle/MOODLE_500_STABLE/theme/boost/thirdpartylibs.xml
- https://raw.githubusercontent.com/FrDH/mmenu-js/master/README.md
- https://api.github.com/repos/bfintal/Counter-Up
- https://github.com/matthieua/WOW/blob/master/package.json (putem pretrage)
- https://github.com/samsono/Ace-Responsive-Menu
- https://raw.githubusercontent.com/icons8/line-awesome/master/LICENSE.md
- https://raw.githubusercontent.com/michael-milette/moodle-local_contact/master/version.php
- https://raw.githubusercontent.com/mudrd8mz/moodle-report_overviewstats/master/version.php
- https://moodle.org/plugins/report_coursestats_v2/versions (putem pretrage)
- https://www.gnu.org/licenses/license-list.html
- https://raw.githubusercontent.com/leongersen/noUiSlider/master/LICENSE.md
- https://www.educa.ch/en
