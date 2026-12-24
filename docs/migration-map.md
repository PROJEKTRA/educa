# Mapa starih i novih naziva (za budući alat za migraciju)

Upisati red za svaki preneseni blok odmah pri prenosu.

## `block_cocoon_about_1` u `block_educa_about_1`

| Staro | Novo |
|---|---|
| `config.ccn_margin_top`, `config.ccn_margin_bottom` | `config.margin_top`, `config.margin_bottom` |
| `config.ccn_css_class` | `config.css_class` |
| `config.ccn_padding_top`, `config.ccn_padding_bottom` | nema (u originalu isključeno u formi) |
| `config.title`, `config.body`, `config.style` | isto |
| | `config.imagealt` (novo) |
| filearea `content` (slika) | isto |
| filearea `content` (datoteke iz teksta, ako postoje) | filearea `body` |
| zadana slika `theme/edumy/images/about/8.jpg` | nema (slika nije pod GPL-om) |

## Opća pravila za sve blokove `block_cocoon_*` u `block_educa_*`

Isto kao kod about_1 (margine, css klasa, zadane slike). Ime ključa iz originala se zadržava gdje je moguće.

| Original | Educa |
|---|---|
| Klizači i karuseli (autoplay, brzina, petlja, tekst strelica) | CSS scroll-snap bez JavaScripta; ove opcije se namjerno ne prenose |
| Harmonika i tabovi | nativni `details`/`summary`, neovisne stavke |
| Isotope filtriranje, lightbox, counterUp | ne prenosi se; video lightbox postaje veza koja se otvara u novoj kartici |
| Boje po polju (`color_*`) | provjerena hex vrijednost, pohranjena kao CSS varijabla `--educa-<naziv>` |
| Stara varijanta "fiksnih 4 značajki" | lista stavki |
| Kategorije i kursevi | prikazuju se samo oni koje korisnik smije vidjeti |

## Blokovi koji čitaju podatke Moodlea (dodano 22.12.2026.)

| Original | Educa |
|---|---|
| Korisnici (predavači, polaznici) po ID-u | polje `user`/`users`; ne prikazuju se obrisani i suspendirani računi, profil se povezuje samo ako ga korisnik smije vidjeti |
| Blog (nedavni članci, istaknute objave) | samo unosi s objavom `site` ili `public`; traži uključen blog i pravo `moodle/blog:view` |
| Događaji (popis, detalji, kontakt, slajder) | popis uzima buduće vidljive događaje tipa `site`; karta se gradi samo iz dva numerička polja (OpenStreetMap veza, bez ugrađenog skripta) |
| Moje novosti | zadnje rasprave foruma vijesti sajta, uz provjeru prava |
| Pretraga (globalsearch, hero 3) | GET forma; prikazuje se samo ako je globalna pretraga uključena i korisnik smije pretraživati |
| Ocjena kursa (`course_rating`) | nova tablica `block_educa_course_rating` (jedna ocjena po korisniku i kursu), pravo `block/educa_course_rating:rate`, privacy provider; stare ocjene se ne prenose |
| Nedavno pregledani kursevi (nema u originalu, novi blok `recent_courses`) | tablica `user_lastaccess`; prikazuju se samo kursevi koje korisnik smije vidjeti |
| Video u pozadini slidera (`slider_1_v`) | slika i veza koja otvara video u novoj kartici (bez ugrađenog YouTubea) |
| Hero 4 (forma interesa prema `local/contact`) | poziv na akciju (dugme s vezom); forma nije prenesena dok se ne napravi sigurna zamjena |

| Pretplata (`subscribe`, `parallax_subscribe`, `parallax_subscribe_2`) | poziv na akciju s vezom (npr. na vanjsku uslugu za bilten); Educa ne sprema adrese e-pošte i ne prima unos, odbrojavanje nije preneseno |

| Kontakt forma (`contact_form`) | veza na Moodleovu formu za podršku sajta (`/user/contactsitesupport.php`); Educa sama ne prima poruke, pa nema vlastite zaštite od spama ni vlastitog slanja pošte |

| Filter po cijeni (`cf_paid`) | lista kartica kurseva: plaćeni ili besplatni, prema cijeni uključenih načina upisa; nije filter kataloga na stranici kurseva |
| Filter po ocjeni (`cf_rating`) | lista najbolje ocijenjenih kurseva iz tablice bloka `course_rating` (zavisnost); nije filter kataloga |

| Moje narudžbe (`myorders`) | zadnjih 12 uplata prijavljenog korisnika iz Moodleove tablice `payments`; za `enrol_fee` s imenom i vezom na kurs (ako ga smije vidjeti) |

| Pregledi profila (`myviews`) | stupci za zadnjih 7 dana iz standardnog loga (događaj `user_profile_viewed`), samo za vlastiti profil; prazan ako je log isključen |

| Forma (`form`, `local_cocoon_formbuilder`) | novi dodatak `local_projektra_formbuilder` (tablice `local_projektra_forms`, `local_projektra_formsubs`): vlastiti zapis forme (tip\|naziv\|oznaka\|obavezno\|opcije), provjera na serveru, `sesskey`, skriveno polje protiv botova, ograničenje od 200 poslanih po satu i formi, privacy provider; podaci iz starog dodatka se ne prenose, a poruke se ne šalju e-poštom nego se čitaju u administraciji |

Svi blokovi iz popisa su preneseni ili zamijenjeni (vidi napomene gore).

## Postavke teme

| Grupa originala | U Educa |
|---|---|
| General: `favicon` | Moodle: Izgled > Logotipi > Favicon |
| General: `language_menu` | Moodle: jezički meni u korisničkom meniju i na stranicama s `langmenu` |
| General: `back_to_top` | `backtotop`: veza na vrh u podnožju |
| General: `blogstyle` | nije preneseno |
| Logo (10+ varijanti) | Moodle: Izgled > Logotipi (logo i kompaktni logo); logo podnožja: `footerlogo`; zasebni logotipi po varijanti zaglavlja nisu preneseni |
| Color: `color_primary`, `color_secondary` | `brandcolor`, `secondarycolor`, `headercolour`, `footercolour` (boja teksta se računa); ostale boje i gradijenti preko `Raw SCSS` |
| Pozadine | `backgroundimage`, `loginbackgroundimage` |
| Fonts | `fontbody`, `fontheading`: vlastite WOFF2 datoteke s ovog sajta. Lista Google fontova nije prenesena (slala bi podatke posjetilaca trećoj strani) |
| Footer: `cocoon_copyright`, `footer_col_*` | `footertext` i do 4 stupca (`footertitle1-4`, `footerbody1-4`), vidljivo na stranici (i na administratorskim i izvještajnim stranicama; ne na prijavi, popup i print stranicama); 9 stilova i `footer_menu` nisu preneseni; `footermenu` (red "Naziv|adresa"), `footercolour` |
| Social | sve mreže (`social_*`); samo `https://` adrese |
| Advanced: `custom_css` | `Raw SCSS` |
| Advanced: `custom_js`, `meta_*` | Moodle: Izgled > Dodatni HTML |
| Advanced: `dev_expose_blocks` | `exposeblocks` |
| Breadcrumb | `hidebreadcrumb`, `breadcrumbcaps`, `headingimage`; ostali stilovi nisu preneseni |
| Header: `header_main_menu`, `disable_primary_nav` | `primarymenu`: svi / samo prijavljeni / sakriven |
| Header: `email_address`, `phone`, `cta_text`, `cta_link` | `headeremail`, `headerphone`, `headerctatext`, `headerctaurl`: u gornjoj traci, na uskim ekranima kontakt i dugme su u podnožju; ikona dugmeta nije prenesena |
| User: `login_layout` (4 stila) | `loginposition`: forma lijevo, u sredini ili desno; ostali izgled prijave je Moodleov |
| Course: `courseliststyle` (mreža/lista) | `coursegrid`: kartice jedna pored druge u katalogu, pretrazi i na naslovnici |
| Header (14 varijanti), Preloader | nisu preneseni: standardno Boost zaglavlje; preloader namjerno izostavljen (usporava prikaz) |
| Course: datum početka i kategorija | `showcoursestart`, `showcoursecategory` |
| Header: `library_list` | `categorymenu`: kategorije u glavnom meniju |
| Navigacija aktivnosti | `activitynavigation` |
| Korisnički profil: kursevi koje predaje, brojač pregleda | `profilecourses`, `profileviews` (brojač kreće od nule, IP adrese se ne čuvaju) |
| Dashboard: 4 pločice | `tiletitle1-4`, `tiletext1-4`, `tileurl1-4` |
| Ostale postavke za Course, Dashboard, User (ikone), Layout, Optimization | nisu prenesene: koristi se ponašanje Moodlea; računi i ikone navigacije nemaju zamjenu |
