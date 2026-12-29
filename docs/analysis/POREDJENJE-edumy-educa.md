# Poređenje: Edumy 4.0.4 i Educa (lokalno, 24. i 25. 12. 2026.)

Educa commit: `4ba2cf7` (prvi i drugi prolaz) i `c67e4b4` (treći prolaz, 25. 12. 2026.). Oba sajta su instalirana lokalno, s istim demo sadržajem, i otvorena kao gost u Chromeu (Playwright) na širinama 1400 i 420 px.

**Zaključak (treći prolaz, `c67e4b4`):** Većina razlika iz drugog prolaza je zatvorena i to je provjereno na stranicama: forme u blokovima (jedna je i poslana), cijena i korpa, red veza ispod slajdera, strelice karusela, broj polaznika na karticama, slike blog objava, sekcije od ruba do ruba, čitljiva tamna stranica. Educa je i dalje tehnički čistija (28 prema 1437 prekršaja pristupačnosti, bez vanjskih servera). Ostaje kraći spisak razlika (tabela "Šta i dalje nedostaje" u trećem prolazu), a tri tipa blokova s podacima demoa ne prikazuju ništa. Cilj "sve funkcije originala, identične ili bolje" time **još nije potpuno dostignut**; da li je dizajn ljepši od originalnog ostaje odluka naručioca, jer je okom pregledano samo pet stranica.

Zaključak prva dva prolaza (`4ba2cf7`), radi poređenja: Urađena su dva prolaza: Educa bez podešavanja i Educa podešena kao što bi to uradio administrator. U oba je Educa tehnički čistija (pristupačnost, bez vanjskih servera, manje zahtjeva). Podešena Educa prikazuje sadržaj u 92 od 96 tipova blokova iz demoa, ali joj nedostaje niz funkcija originala (forme u blokovima, cijena i korpa, karuseli, ocjene na karticama, slike blog objava) i na pregledanim stranicama izgleda skromnije. Cilj iz `PRODUCT.md` ("identično ili bolje, dizajn ljepši od originalnog") **nije dostignut**.

Ograničenje koje važi za prvi prolaz (odjeljci do "Drugi prolaz"): Edumy je radio s gotovim podešavanjima teme iz demoa proizvođača, a Educa bez ikakvih podešavanja teme (zaglavlje, podnožje, boje, logo). Postavke blokova su prenesene samo tamo gdje se ime postavke poklapa.

## Stanje nakon poređenja (dopuna, 24. 12. 2026.)

Tekst ispod opisuje commit `4ba2cf7`. Od tada je dizajn urađen iznova, a razlike iz tabele "Šta Educa nema ni kad je podešena" su riješene u kodu. Poređenje dvaju sajtova jedan uz drugi ponovljeno je 25. 12. 2026. na commitu `c67e4b4`; rezultati su u odjeljku "Treći prolaz". Brojevi u odjeljcima prije njega opisuju `4ba2cf7`.

| Ranija razlika | Danas u kodu |
|---|---|
| Forma u bloku | `subscribe`, `parallax_subscribe`, `parallax_subscribe_2`, `hero_4` i `contact_form` prikazuju formu iz dodatka Projektra Form Builder |
| Cijena, puna cijena, korpa | `course_details` |
| Red veza ispod slajdera | `slider_1`, `slider_2` |
| Karusel | strelice i, ako se uključi, samostalno pomicanje; staje za posjetioce koji žele manje pokreta |
| Ocjena i broj polaznika na kartici | sve kartice kurseva |
| Slika blog objave | prvi prilog objave koji je slika |
| Ručni izbor događaja i objava | `event_list`, `event_list_2`; `blog_recent`, `blog_recent_list`, `blog_recent_slider`, `featured_posts` |
| Filteri po cijeni i ocjeni | `course_finder` (tekst, kategorija, cijena, ocjena); `cf_paid` i `cf_rating` ostaju kartice kurseva |
| Boje dugmadi | `subscribe`, `hero_4` |
| Sekcije od ruba do ruba, traka s naslovom i putanjom | regije pune širine, `titleband` |
| Zaglavlja, podnožja, prijava, blog, stranica kursa | 15, 10, 4, 6 i 3 varijante |

Boje: Educa vodi boja Aqua Splash `#85CED1` uz plavu `#005EFF` i tamnoplavu `#06122B`. Boje originala (`#2441E7`, `#FF1053`, `#192675`) nisu zadane, ali se mogu upisati u dvije postavke za boje teme.

## Postavka

| | Edumy | Educa |
|---|---|---|
| Moodle | 4.1.22+ | 5.2.6+ |
| PHP / baza | 8.1.34 / MariaDB 10.11 | 8.4.27 / PostgreSQL 16 |
| Sadržaj | demo proizvođača (dump + moodledata) | isti sadržaj prenesen skriptom |

Preneseno na Educu: 8 kategorija, 57 kurseva, 25 stranica, blog objave, događaji i 181 blok (svaki `cocoon_X` kao `educa_X`, s postavkama koje blok stvarno prikazuje, uključujući ugrađeni primjer sadržaja originala).

Upoređeno: 31 par stranica (naslovna, 25 demo stranica, kurs, kategorija, lista kurseva, blog, prijava).

## Rezultati

| Mjera (31 stranica, 1400 px) | Edumy | Educa |
|---|---|---|
| Stranice sa statusom 200 | 31 | 31 |
| Stranice s greškom u konzoli | 5 | 2 |
| Stranice koje zovu vanjske servere | 31 (Google Fonts) | 0 |
| Horizontalno pomjeranje na 420 px | 0 | 1 (blog; isto i s temom Boost) |
| Zahtjevi ukupno | 1347 | 994 |
| Prekršaji pristupačnosti (axe, WCAG 2 A/AA), ukupno elemenata | 1436 | 17 |
| – od toga u okviru stranice (zaglavlje, podnožje, sadržaj) | 341 | 11 |
| – od toga u blokovima koji postoje na oba sajta | 1084 (44 tipa) | 6 (3 tipa) |

Napomene:

- Brojevi pristupačnosti nisu potpuno ravnopravni: Educa blokovi ovdje prikazuju manje sadržaja, zaglavlje i podnožje Educe nisu podešeni, a 10 blokova u zatvorenoj ladici axe vjerovatno ne provjerava.
- 11 prekršaja u okviru stranice na Educi dolazi iz HTML-a demo stranice "UI Elements", ne iz teme.
- 6 prekršaja u Educa blokovima su kontrast boja u `tstmnls_5`, `hero_6` i `hero_7`, uz boje prenesene iz demoa.
- Broj zahtjeva i veličina stranice zavise i od verzije Moodlea (4.1 prema 5.2), ne samo od teme.
- Vrijeme učitavanja nije mjereno: lokalni server (php-cgi po zahtjevu) nije mjerodavan.

## Blokovi

Paket ima 107 tipova blokova; demo koristi 96.

| Stanje na Educi | Tipova |
|---|---|
| Uporediv sadržaj (tekst, veze, kontrole) | 48 |
| Vidljivo manje nego original | 42 |
| Ne prikazuje ništa | 6 |
| Nije upoređeno (demo ih ne koristi) | 11 |

"Vidljivo manje" znači: manje od pola teksta originala, osjetno manje veza ili manje kontrola forme. Uzrok nije razdvojen po bloku; može biti prenos (postavka ili slika s drugim imenom) ili stvarna razlika. Primjeri: `contact_form` (0 polja forme prema 6; forme starog dodatka se ne prenose), `subscribe` i `parallax_subscribe` (bez forme), `hero_4` (bez forme), `faqs`, `gallery_slider`, `event_body`, `boxes`, svi `tstmnls_*`, `users_slider*` (bez veza na profile), `course_intro`, `course_details`, `course_info`.

Šest tipova bez prikaza:

| Blok | Šta je utvrđeno |
|---|---|
| `slider_6`, `slider_7` | Educa ima ista polja (`title`, `title_2`, `subtitle`, `video`, `button_text`, `button_link`), ali original ovdje piše ključeve drugačije (`title_1`, `title_2_1`…), pa prenos po imenu nije uspio. Funkcija postoji; nije provjerena s ručno unesenim sadržajem. |
| `cf_paid`, `cf_rating` | Funkcionalna razlika: u originalu su to filteri liste kurseva (veze u bočnoj koloni), u Educi kartice kurseva (plaćeni/besplatni, najbolje ocijenjeni). Ovdje su prazni jer demo nema kurseve s cijenom, a ocjene nisu prenesene. |
| `featured_teacher` | Educa prikazuje kurseve koje odabrani korisnik smije uređivati; demo nema nijednog nastavnika na kursu (samo 4 upisa polaznika). Original blok ipak prikazuje. |
| `globalsearch_sb` | Original prikazuje polje za pretragu; Educa ništa. Globalna pretraga je na Educi isključena; uzrok nije potvrđen. |

Prenos postavki po imenu, samo za 127 blokova sa sačuvanim postavkama: 1412 postavki je našlo isto ime, 450 nije; 106 slika je smješteno, 49 nije. (Od tih 49 slika, 47 ne postoji ni u demo paketu proizvođača; vidi drugi prolaz.) 21 od 61 tipa prenosi se potpuno po imenu. Najveće razlike: `slider_4`, `faqs`, `parallax_testimonials`, `tablets`, `features`, `event_list_2`, `contact_form`, `event_list`, `slider_1`, `course_details`, `hero_3`. Razlika u imenu nije dokaz da funkcija nedostaje. Alat za migraciju još ne postoji (`docs/migration-map.md` ga navodi kao budući), a dio opcija se namjerno ne prenosi (autoplay karusela, lightbox, counterUp).

U 29 tipova Educa prikazuje manje slika nego original (svjedočanstva, heroji, koraci, blog kartice, događaji). Dio je posljedica prenosa (ugrađene slike originala su fajlovi teme), dio može biti stvarna razlika; nije razdvojeno.

## Razlike u ponašanju

- Blok bez sačuvanih postavki: original prikazuje ugrađeni primjer sadržaja (49 od 181 bloka u demou tako radi), Educa prikazuje prazan okvir.
- Blokovi kategorija bez odabranih kategorija: original prikazuje sve, Educa nijednu.
- Bočni blokovi (kurs, kategorija, blog, događaj): original ih prikazuje u vidljivoj koloni, Educa u zatvorenoj ladici, pa ih gost ne vidi dok je ne otvori (10 blokova na 5 stranica). To je standardno ponašanje teme Boost. Od 29. 12. 2026. postavka teme `sidecolumn` na ekranima od 1200 px prikazuje te blokove kao otvorenu kolonu na javnim stranicama.
- Karuseli originala (kursevi, instruktori, svjedočanstva, slajderi sa strelicama) u Educi su mreže kartica ili vodoravna traka.
- Educa nema ocjene zvjezdicama na karticama kurseva ni broj polaznika.
- Zaglavlje s menijem i podnožje: original ih ima odmah, Educa tek nakon podešavanja teme (ovdje nije podešeno).
- Izgled u ovim uslovima: Educa stranice izgledaju kao osnovni Boost s karticama, znatno skromnije od originala (bez boja pozadine, ikona i slika u blokovima). Ovo je zapažanje, ne ocjena dizajna Educe: s podešenom temom i ručno unesenim slikama nije gledano.

## Nalazi na Educi

| # | Nalaz | Težina |
|---|---|---|
| 1 | Favicon vraća 404 na svakoj stranici (`/theme/image.php/educa/theme/<rev>/favicon`); ista putanja za Boost vraća 200. Uzrok nije razjašnjen. | niska |
| 2 | Blok bez postavki prikazuje prazan okvir umjesto primjera ili poruke. | srednja |
| 3 | `cf_paid` i `cf_rating` nisu filteri kao u originalu, nego kartice kurseva. | srednja (odluka proizvoda) |
| 4 | Postavke iz Edumy blokova se ne mogu prenijeti: alat za migraciju ne postoji, 450 od 1862 sačuvanih postavki demoa nema isto ime. | visoka, ako se očekuje prelazak postojećih sajtova |
| 5 | Kontrast boja u `tstmnls_5`, `hero_6`, `hero_7` s bojama iz demoa. | niska |

Nalazi nisu popravljani u ovom zadatku.

## Drugi prolaz: podešena Educa

Nakon prvog prolaza Educa je podešena onako kako bi to uradio administrator, bez vlastitog SCSS-a i bez izmjena koda:

- Tema: boja brenda, sekundarna boja, boja zaglavlja i podnožja, glavni meni (meni demoa s preslikanim adresama), e-pošta, telefon i dugme u zaglavlju, 4 kolone podnožja, meni i tekst podnožja, društvene mreže, kategorije u meniju, mreža kurseva. Logo i nazivi originala nisu preneseni.
- Moodle: `custommenuitems` i `supportavailability` (da dugme kontakt bloka ima kuda voditi).
- Blokovi: postavke čije se ime razlikuje samo po mjestu broja stavke (`feature_1_title` → `title1`, `title_2_1` → `title_21`), broj stavki, boje (`rgb()`/`rgba()` u heks, jer Educa po dizajnu prima samo heks), ikone, slike primjera iz foldera teme originala, video adrese, FAQ tekst.
- Ikone: Educa nudi 28 ikona. Ikona je birana pravilom po ključnoj riječi iz naziva ikone originala, a gdje nema pogotka stavljena je zvijezda (123 ikone). Zato izbor ikona na snimcima nije mjerilo izgleda (npr. telefon na "Web Development").
- Bočna ladica s blokovima je otvorena prije mjerenja.

Stanje prvog prolaza je sačuvano lokalno (`vergleich/baseline`), pa su obje varijante uporedive.

| Mjera (31 stranica, 1400 px) | Edumy | Educa, prvi prolaz | Educa, podešena |
|---|---|---|---|
| Tipovi blokova sa sadržajem (od 96) | 96 | 90 | 92 |
| Postavke demoa s mjestom u Educi | – | 2126 od 2744 | 2366 od 2714 |
| Tipovi s uporedivim tekstom, vezama i kontrolama / vidljivo manje | – | 48 / 42 | 50 / 42 |
| Zahtjevi ukupno | 1347 | 994 | 1077 |
| Prekršaji pristupačnosti (elementi) | 1438 | 17 | 121 |
| – od toga kontrast boja u blokovima | 245 | 6 | 106 (16 tipova) |
| Stranice koje zovu vanjske servere | 31 | 0 | 0 |

Šta se promijenilo:

- `slider_6` i `slider_7` sada prikazuju sadržaj. Prazni ostaju `cf_paid`, `cf_rating`, `featured_teacher` i `globalsearch_sb` (uzroci kao gore).
- Zaglavlje s menijem, kontaktom i dugmetom te tamno podnožje s četiri kolone rade i izgledaju uredno. Pločice kategorija imaju boje i ikone, brojači, koraci, cjenovnici i svjedočanstva imaju sadržaj i boje.
- Prekršaji kontrasta rastu na 106 čim se unesu boje iz demoa (najviše `course_categories*` i `course_grid_*`). To je pošteniji broj od 6 iz prvog prolaza; i dalje je daleko ispod originala.
- 47 od 49 slika koje su u prvom prolazu vođene kao "nesmještene" zapisano je u bazi demoa, ali fajlovi **ne postoje u demo paketu proizvođača** (npr. `hero_2`, `programs`, `event_slider`). Stvarno nesmještene su 2. Original u dijelu tih blokova ipak prikazuje sliku; odakle, nije provjereno po bloku.
- Logotipi partnera se učitavaju kad se dođe do njih (provjereno); na snimcima cijele stranice ih nema.
- Pet novih grešaka 403 u konzoli javlja se samo na pet stranica na kojima skripta otvara ladicu s blokovima kao gost. Uzrok (vjerovatno čuvanje postavke korisnika) nije potvrđen, niti je provjeren Boost.
- Naslovna Educe ispod blokova prikazuje spisak 25 demo stranica (aktivnosti kursa naslovne). Ispravka od 25. 12.: i original ga prikazuje na svojoj naslovnoj; to nije razlika.

Mjera "vidljivo manje" ostaje 42 tipa i u drugom prolazu. Dio je stvarna razlika (tabela ispod), a dio posljedica toga što original u DOM-u umnožava stavke karusela (potvrđeno za svjedočanstva: iste slike tri puta), pa broj znakova nije presuda.

### Šta Educa nema ni kad je podešena

| Razlika | Blokovi |
|---|---|
| Forma u bloku (pretplata, preporuka kurseva, kontakt polja) | `subscribe`, `parallax_subscribe`, `parallax_subscribe_2`, `hero_4`, `contact_form` (Educa daje dugme prema stranici za podršku) |
| Mapa, brojači i kartice s adresom u kontakt bloku | `contact_form` |
| Cijena, puna cijena, korpa | `course_details` |
| Red veza sa značajkama ispod slajdera | `slider_1`, `slider_2` |
| Karusel (strelice, autoplay, petlja) | svi `slider_*`, `tstmnls_*`, `users_slider*`, `courses_slider` (namjerno: vodoravna traka bez JavaScripta) |
| Ocjena zvjezdicama i broj polaznika na kartici kursa (po kodu: `courses_block` ih nema) | `course_grid*`, `featuredcourses`, `more_courses` |
| Slika objave na blog kartici (po kodu: `blog_posts()` ne čita priloge; prilozi nisu ni preneseni) | `blog_recent*` |
| Boje i slike po pojedinom događaju, ručni izbor događaja | `event_list`, `event_list_2` |
| Ručno uneseni slajdovi | `featured_posts` (Educa prikazuje stvarne blog objave) |
| Varijante izgleda (`style`) | `course_categories`, `users`, `tablets`, `parallax`, `parallax_counters`, `courses_slider`, `slider_2` |
| Broj i starost blog objava | `blog_recent*` |
| Boje dugmadi i pojedinih dijelova | `subscribe`, `course_grid_7`, `course_grid_8`, `hero_4`, dio `slider_4` |
| Izbor ikona | 28 ikona; original ima vlastiti, znatno veći skup |

Redovi bez napomene potvrđeni su šemom polja Educa blokova.

### Izgled podešene Educe

Pregledano okom: "Home 10", "Home 13" (tamna) i "Contact Us" u paru s originalom na 1400 px; naslovna, "Home 4" i stranica kursa samo na Educi; "Home 10" na 420 px. Ostalih 24 stranice nisu pregledane okom u drugom prolazu.

Uredno i čitljivo: zaglavlje s menijem, podnožje, pločice kategorija, mreža kurseva, brojači, cjenovnici, stranica kursa, raspored na 420 px (sve se slaže u jednu kolonu bez pomjeranja).

Slabije od originala:

- Blokovi stoje u okviru sadržaja (1272 px); original ima sekcije od ruba do ruba. Podnožje je također uže od stranice.
- Hero blok na "Home 10" i "Home 13" je tekst i dugme (ili tri slike) bez pozadine, forme za pretragu i strelica.
- Nema obojene trake s naslovom stranice i putanjom kao u originalu (postavka `headingimage` nije podešena).
- "Contact Us": original ima formu s četiri polja, Educa naslov i jedno dugme.
- Tamna varijanta ("Home 13") s bojama demoa: naslovi kurseva se ne vide (bijeli tekst na bijeloj kartici), dugme "View All Courses" je plavo na plavom, ikone u "Why Choose Us" jedva vidljive. Nije razdvojeno da li je uzrok prenos boja ili blok; to je i glavni izvor 106 prekršaja kontrasta.
- Naslov bloka svjedočanstava na obojenoj podlozi nema razmak od ruba.
- U bloku `tablets` slika je vrlo mala, pored dugmeta.

### Zaključak nakon drugog prolaza

- **Bolje od originala (izmjereno):** pristupačnost (121 prema 1438 elemenata), bez vanjskih servera, manje zahtjeva.
- **Sadržaj:** 92 od 96 tipova blokova prikazuje sadržaj demoa; to ne znači istu funkciju, vidi tabelu razlika.
- **Slabije:** funkcije iz tabele i izgled na pregledanim stranicama. Cilj "dizajn ljepši od originalnog" nije dostignut.
- **Za migraciju:** boje `rgb()`/`rgba()` treba pretvarati u heks (211 vrijednosti u demou), a ikone se ne mogu prenijeti jedan na jedan.

## Treći prolaz: Educa na `c67e4b4` (25. 12. 2026.)

Kod dodataka je uzet iz commita `c67e4b4` (`git archive`), stari dodaci su obrisani, prazan sajt je nadograđen (`admin/cli/upgrade.php`, bez grešaka, 120 blokova) i demo sadržaj je unesen iznova. Edumy nije mijenjan. Educa radi na Moodleu 5.2.6; CI projekta radi na 5.3.

Podešeno drugačije nego u drugom prolazu, jer nova verzija to nudi:

- Tema: zaglavlje 3 ("Blue bar with categories"), podnožje 1 ("Dark with columns"), velika traka s naslovom, cijena, ocjena i broj polaznika na karticama. Ostalo kao u drugom prolazu. Logo, slika naslova i vlastiti SCSS nisu postavljeni.
- Tri forme u dodatku Form Builder s poljima formi originala (bilten: e-pošta; kontakt: ime, e-pošta, tema, poruka; lista kurseva: ime, prezime, e-pošta, interes) i izabrane u blokovima `subscribe`, `parallax_subscribe`, `parallax_subscribe_2`, `hero_4`, `contact_form`.
- `contact_form`: adresa, telefon, e-pošta i veza na mapu (OpenStreetMap, iz koordinata demoa).
- `slider_1`, `slider_2`: red veza; `blog_recent*`, `featured_posts`, `event_list*`: broj objava i događaja.
- Boje `rgb()`/`rgba()` upisane kako stoje u demou (Educa ih sada prima); pretvorena je jedna neispravna vrijednost.
- Ikone: Educa nudi 94 ikone; i dalje su birane pravilom po ključnoj riječi (131 ikona), pa izbor ikona na snimcima nije mjerilo.
- Sadržaj: 4 upisa polaznika iz demoa, 3 od 4 slike blog objava (četvrtog fajla nema u paketu proizvođača) i cijena 49 USD na prvom kursu kao upis uz plaćanje. Original cijenu upisuje kao tekst u blok, pa kartica tog kursa na Educi pokazuje cijenu, a na originalu ne.

| Mjera (31 stranica, 1400 px) | Edumy | Educa, drugi prolaz (`4ba2cf7`) | Educa, treći prolaz (`c67e4b4`) |
|---|---|---|---|
| Stranice sa statusom 200 | 31 | 31 | 31 |
| Tipovi blokova sa sadržajem (od 96) | 96 | 92 | 93 |
| Postavke demoa s mjestom u Educi | – | 2366 od 2714 | 2422 od 2714 |
| Prekršaji pristupačnosti (elementi) | 1437 | 121 | 28 |
| – od toga kontrast boja u blokovima | 244 | 106 (16 tipova) | 17 (13 tipova) |
| Zahtjevi ukupno | 1347 | 1077 | 1221 |
| Preneseni podaci ukupno | 258 MB | 187 MB | 192 MB |
| Stranice koje zovu vanjske servere | 31 | 0 | 0 |
| Stranice s greškom u konzoli | 5 | 6 | 5 |
| Horizontalno pomjeranje na 420 px | 0 | 1 | 0 |
| Odgovori 404 | 2 | 1 (favicon) | 0 |

- 11 prekršaja izvan blokova i dalje dolazi iz HTML-a demo stranice "UI Elements".
- Preostalih 17 prekršaja kontrasta, s bojama demoa: `course_grid_3` do `course_grid_8`, `featuredcourses`, `course_categories_4`, `boxes`, `subscribe`, `tstmnls_5`, `hero_6`, `hero_7` (po jedan ili dva elementa).
- Pet grešaka u konzoli su isti odgovori 403 na pet stranica na kojima skripta otvara ladicu s blokovima kao gost; uzrok i dalje nije potvrđen.
- Favicon sada vraća 200 (provjereno direktnim zahtjevom); nalaz 1 je zatvoren. Nalaz 2 (prazan okvir bloka bez postavki) nije ponovo provjeren.
- axe broji samo sigurne prekršaje. Tekst na prelivu ili slici ne ocjenjuje: takvih neocijenjenih elemenata je na "Home 10" i "Home 13" 20 i 4 na Educi, a 93 i 65 na originalu. Brojevi kontrasta zato nisu potpuna slika ni za jedan sajt.
- Mjera "uporediv sadržaj / vidljivo manje": pravilo iz drugog prolaza (50 / 42) nije sačuvano i ne mogu ga ponoviti. S jednim pravilom primijenjenim na oba prolaza (vidljiv tekst ispod polovine, veze ispod polovine ili manje kontrola nego original) dobija se 40 / 52 za drugi i 41 / 52 za treći prolaz. Mjera je gruba: forma umjesto veze i umnožene stavke karusela originala računaju se kao "manje". Zato je presudna tabela ispod, provjerena na stranicama.

### Razlike iz drugog prolaza, provjerene na stranici

| Ranija razlika | Stanje na `c67e4b4` |
|---|---|
| Forma u bloku | Zatvoreno. Forme se prikazuju u svih pet blokova; forma biltena na naslovnoj je poslana kao gost i zapisana (poruka "Thank you, your message was sent."). Ostale forme nisu slane. Naslov, tekst i ikona iznad forme u `hero_4` te naslov forme u `parallax_subscribe*` nemaju polje. |
| Mapa, brojači i kartice s adresom u `contact_form` | Djelimično. Adresa, telefon i e-pošta s ikonama i veza "Show on the map" postoje; mape u stranici, četiri brojača i slike nema. |
| Cijena, puna cijena, korpa u `course_details` | Zatvoreno. Prikazano: "USD 49.00", precrtano "$69.00", "Buy now", "Add to Cart". Cijena dolazi iz upisa uz plaćanje, ne iz bloka. Kupovina nije isprobana. |
| Red veza ispod slajdera | Zatvoreno u `slider_1`. U `slider_2` polja postoje, ali demo tamo nema adrese; prikaz nije posebno provjeren. |
| Karusel | Djelimično. Strelice postoje (po dvije kontrole u slajderima, svjedočanstvima i redovima instruktora); postavka `autoplay` postoji, brzina i petlja ne. Pomicanje nije isprobano. |
| Ocjena i broj polaznika na kartici | Broj polaznika i broj aktivnosti se prikazuju. Ocjena nije provjerena: demo nema nijednu ocjenu, pa je Educa ne prikazuje, dok original crta prazne zvjezdice "(0)". |
| Slika blog objave | Zatvoreno u `blog_recent` i `blog_recent_slider` (3 slike, koliko ih ima u paketu). `blog_recent_list` ne prikazuje slike (original 4). |
| Boje i slike po događaju, ručni izbor događaja | Polje za izbor događaja postoji (nije isprobano). Boje i slike po pojedinom događaju nemaju polje. |
| Ručno uneseni slajdovi u `featured_posts` | Otvoreno; umjesto toga izbor stvarnih blog objava. |
| Varijante izgleda (`style`) | Otvoreno: `course_categories`, `users`, `tablets`, `parallax`, `parallax_counters`, `courses_slider`, `slider_2`, `course_intro`, `programs` nemaju to polje. |
| Broj i starost blog objava | Broj postoji, starost ne. |
| Boje dugmadi | Zatvoreno za `subscribe` i `hero_4`. Otvoreno: boja pri prelasku mišem u `course_grid_7` i `course_grid_8`, boje po slajdu u `slider_4`, boja podnaslova kursa. |
| Izbor ikona | 94 ikone umjesto 28; original i dalje ima veći vlastiti skup. |
| Sekcije od ruba do ruba, traka s naslovom | Zatvoreno; vidi izgled. |
| Nečitljiva tamna stranica ("Home 13") | Uglavnom zatvoreno: naslovi kurseva, kartice i cjenovnik su čitljivi. Ostaju dva dugmeta s bojama demoa: "View All Courses" u `course_categories_4` (kontrast 1,81) i dugme u `course_grid_4` (3,87). |

### Šta i dalje nedostaje

- Bez prikaza s podacima demoa: `cf_rating` (demo nema ocjena), `featured_teacher` (demo nema nastavnika na kursu; original blok ipak prikazuje), `globalsearch_sb` (uzrok nije potvrđen). `cf_paid` sada prikazuje kurs s cijenom.
- `cf_paid` i `cf_rating` su i dalje kartice, ne filteri. Filteri su u novom bloku `course_finder`, koji demo ne koristi i ovdje nije isproban.
- `courses_slider` bez izabranih kurseva ne prikazuje ništa ("Home 2", "Home 3"); original tada prikazuje kurseve. Isto je bilo i u drugom prolazu.
- 292 postavke demoa nemaju mjesto: pored redova iz tabele, zaobljenost dugmadi, grupisanje kurseva po kategoriji (`group`), tekstovi strelica, sjena, recenzije instruktora, datum u `parallax_subscribe`.
- Alat za migraciju postavki sa starog sajta i dalje ne postoji; prenos je ovdje rađen vlastitom skriptom.

### Izgled na `c67e4b4`

Pregledano okom na 1400 px: naslovna, "Home 10", "Home 13" (uz original), "Contact Us", stranica kursa; "Home 10" na 420 px. Ostalih 26 stranica nije pregledano okom.

- Sekcije idu od ruba do ruba, s vlastitim pozadinama i ritmom; hero blokovi imaju tamni preliv i strelice. Stranice više ne izgledaju kao osnovni Boost.
- Tamna stranica je čitljiva: kartice kurseva, koraci i cjenovnik imaju tamne kartice sa svijetlim tekstom.
- "Contact Us": naslov, adresa, telefon, e-pošta i forma s četiri polja.
- Na 420 px sve stoji u jednoj koloni bez pomjeranja stranice; redovi instruktora i svjedočanstava se pomiču vodoravno unutar bloka.
- Na demo stranicama traka s naslovom stranice stoji ispod blokova, pri dnu; u originalu je odmah ispod hero bloka. Uzrok nije razdvojen: moj raspored blokova (svi u regiji `fullwidth-top`, kao u demou) ili tema.
- Hero na "Home 13": original ima polje za pretragu u heroju, Educa nema.
- Kartice kurseva: original prikazuje datum izmjene i zvjezdice, Educa oznaku "Top Seller", polaznike, aktivnosti i cijenu.
- Naslovna ispod blokova prikazuje spisak 25 demo stranica, kao i naslovna originala.
- Na stranici kursa s obje otvorene ladice sadržaj je uzak, a podnožje uže od stranice.
- Prvo otvaranje stranice nakon čišćenja keša prikazano je bez stilova teme (zamjenski CSS dok se stilovi grade); nakon toga uredno. Viđeno jednom, nije ponovljeno.

Poređenje izgleda je zapažanje na pet stranica, ne ocjena dizajna.

### Nije testirano u trećem prolazu

- 12 novih blokova i `course_finder`, 15 zaglavlja (korišteno jedno), 10 podnožja (jedno), stilovi bloga, stranice kursa i prijave, tamni način rada, tri demo početne stranice, fontovi.
- Slanje formi osim biltena, kupovina, ocjenjivanje kursa, pomicanje karusela, izbor događaja i objava.
- Unos kroz forme blokova i teme: postavke su i ovdje upisane skriptom u bazu.
- Prijavljen administrator, polaznik i nastavnik na novom commitu.
- Educa na Moodleu 4.5, 5.0, 5.1 i 5.3 lokalno; brzina, opterećenje, sigurnost; tastatura, čitač ekrana, RTL, drugi preglednici.

## Četvrta provjera: Educa postavljena kako je dizajnirana (`c67e4b4`, 25. 12. 2026.)

U prva tri prolaza Educa je nosila stranice, boje i raspored originala. Ovdje je postavljena onako kako je zamišljena, bez izmjena koda:

- Vlastite boje teme (nijedna boja nije upisana), font Figtree, bez loga (zaglavlje ispisuje naziv sajta; repozitorij nema logo).
- Demo početna stranica "academy" iz `local/educacore/cli/demo.php`, zatim "school" i "company".
- Sadržaj: 8 kategorija, 57 kurseva, korisnici, blog i događaji iz demoa originala, bez njegovih blokova i 25 stranica. Sive slike iz paketa proizvođača zamijenjene su s deset fotografija iz `local/educacore/demo/` (CC0 prema `README.txt`; pojedinačni izvori nisu provjereni) na kursevima i blog objavama; svaki kurs je dobio nastavnika.
- Kratak glavni meni, četiri kolone podnožja s neutralnim tekstom, e-pošta i telefon u zaglavlju, društvene mreže, činjenice na karticama kurseva.

| Provjera (1400 i 420 px, gost) | Rezultat |
|---|---|
| Naslovne "academy", "school", "company"; lista kurseva, kategorija, kurs, blog, prijava (8 stranica) | status 200, 0 prekršaja pristupačnosti (axe, WCAG 2 A/AA), 0 odgovora 4xx/5xx, bez vanjskih servera, bez pomjeranja na 420 px. Jedina poruka u konzoli je Moodleova o `unload` na blogu. |
| 15 zaglavlja, 10 podnožja i 20 fontova na naslovnoj (20 kombinacija, svaka sa svojim stilovima) | svaka: 0 prekršaja, 0 grešaka, bez pomjeranja; izabrani font je učitan i primijenjen na tekst i naslove. |
| Poseban font naslova (Playfair Display uz Figtree) | primijenjen. |
| Google Fonts uključen (Rubik, Bitter) | fontovi primijenjeni; stranica tada zove `fonts.googleapis.com` i `fonts.gstatic.com`. Isključeno: nijedan vanjski server. |
| Tamni način (atribut `data-bs-theme="dark"` postavljen skriptom) | stranica čitljiva; 1 prekršaj kontrasta: naslov sajta ispod blokova. |

axe ne ocjenjuje tekst na slici ili prelivu: takvih elemenata je 9 do 38 po naslovnoj, zavisno od zaglavlja i podnožja.

Izgled, okom (naslovne tri demo stranice gore, cijela "academy" svijetla i tamna, lista kurseva, kurs, prijava; naslovna originala za poređenje):

- Naslovne izgledaju dovršeno: slika ili preliv u heroju, red prednosti, pločice kategorija, tražilica kurseva s filterima i karticama sa slikom, koraci, brojači, cjenovnik, blog sa slikama, tamno podnožje. Tri stranice se jasno razlikuju (prozirno, dvoredno i tamno zaglavlje).
- Stavke koje sam ranije naveo kao slabije, po uzroku:

| Ranije zapažanje | Uzrok |
|---|---|
| Roze na plavom | Moje podešavanje (boje originala). S vlastitim bojama ga nema. |
| Ikone pogrešne ili ponovljene | Moje pravilo za izbor. Demo stranice imaju smislene ikone. |
| Oznaka "Top Seller" na svakoj kartici | Tekst je podatak iz demoa originala (`hover_accent`). Razlika ostaje: Educa ga prikazuje stalno, original tek pri prelasku mišem. |
| Hero samo tekst i dugme | Podešavanje: demo stranice imaju sliku ili preliv; "school" ima i red prednosti u heroju. Polje za pretragu u heroju ne postoji; pretraga je u bloku `course_finder`. |
| Red kartica umjesto jednog svjedočanstva | Zavisi od tipa bloka: na naslovnoj (`tstmnls`) oba sajta prikazuju jedno svjedočanstvo; na "Home 13" original prikazuje jedno s portretom, Educa red od četiri kartice. Stvarna razlika za taj tip. |
| Spisak 25 stranica ispod blokova | Sadržaj demoa; i original ga prikazuje na svojoj naslovnoj. |
| Sive slike | Paket proizvođača; isto na oba sajta. |
| Teški naslovi | Dizajn. Stvar ukusa; font i težina se mijenjaju izborom fonta. |
| Standardne ikone umjesto crtanih | Stvarna razlika: 94 ikone Font Awesome, original ima vlastiti crtani skup. |
| Traka s naslovom ispod blokova | Stvarno, vidi nalaz 6: tema umeće regiju `fullwidth-top` iznad zaglavlja stranice (`theme_educa_insert_regions`). |

Novi nalazi (nisu popravljani):

| # | Nalaz | Težina |
|---|---|---|
| 6 | Naslov stranice stoji ispod blokova regije pune širine: na naslovnoj se naziv sajta (`h1`) pojavljuje sam iznad podnožja, na stranicama s blokovima traka s naslovom je pri dnu. U tamnom načinu taj naslov stoji u bijelom okviru i nema dovoljan kontrast. | srednja |
| 7 | Tamni način se ovdje (Moodle 5.2) ne može uključiti: nema prekidača, a postavka preglednika "tamno" ne mijenja stranicu. Prema `COMPATIBILITY.md` tamni način je funkcija Moodlea 5.3; na 5.3 ovdje nije provjeren. | urađeno: postavka "Tamni način" na 4.5 do 5.2, na 5.3 Moodleov |
| 8 | Stranica kursa s otvorenom lijevom ladicom: slika naslova ne ide do desnog ruba, podnožje je uže i pomjereno. Viđeno na jednom snimku. | niska |
| 9 | Stranica prijave prikazuje Moodleov vlastiti tekst ("Welcome to Moodle", "500M users"). Tekst je iz jezgra Moodlea 5.2. | niska |
| 10 | Prvo otvaranje nakon izmjene postavki teme stiže bez stilova teme dok se stilovi grade (zamjenski CSS). | niska |

Od 15 zaglavlja i 10 podnožja okom su pregledana zaglavlja 1, 5, 6 i 12 te podnožja 1 i 10; ostala su samo izmjerena.

Nije provjereno: prijavljeni korisnici i kontrolna tabla, stilovi stranice kursa i bloga osim zadanih, četiri rasporeda prijave, blokovi koje demo stranice ne koriste (demo stranice koriste 24 tipa, od toga 9 od 12 novih), tastatura i čitač ekrana, drugi preglednici.

## Popravke nakon četvrte provjere (25. 12. 2026.)

Stanje nalaza 6 do 10 nakon rada na kodu teme. Mjereno lokalno na Moodleu 5.2 (širine 1400 i 420 px, gost i administrator); CI je naveden u `docs/qa/QA-IZVJESTAJ-razvoj.md`.

| # | Stanje | Šta je urađeno |
|---|---|---|
| 6 | popravljeno | Na stranicama s trakom naslova traka sada otvara stranicu, a blokovi pune širine dolaze iza nje (redoslijed: traka, blokovi, Moodleove kartice, sadržaj; isti rub i širina trake kao bez blokova). Na naslovnoj koja počinje blokovima pune širine naziv sajta ostaje samo za čitače ekrana (i dalje jedan `h1`), a prazan prostor iznad podnožja je uklonjen kad stranica nema drugog sadržaja. Bez trake naslova (`titleband` = bez) naslov ostaje uz svoj sadržaj, ispod blokova: to je ostavljeno namjerno. |
| 7 | zatvoreno | Na Moodleu 4.5 do 5.2 tamni način daje tema: postavka "Tamni način" (isključena dok se ne izabere) i izbor svijetli, tamni ili kao uređaj u gornjoj traci, koji ostaje zapamćen uz nalog. Na 5.3 to radi sam Moodle. `darkmode.feature` ga provjerava na svim verzijama; pregledan okom na 4.5, 5.2 i 5.3. |
| 8 | nije ponovljeno | Na stvarnoj stranici (1400 i 1920 px, lijeva ladica otvorena, gost i administrator) traka naslova ide do oba ruba, a podnožje zauzima cijelu širinu pored ladice. Raniji snimak je bio snimak cijele stranice, koji je vjerovatni uzrok. Nije mjereno: zatvorena ladica na stranici kursa i desna ladica. Kod nije mijenjan. |
| 9 | popravljeno | Tema ima vlastiti tekst panela pored forme prijave: naziv sajta i jedna rečenica, bez "Welcome to Moodle" i Moodleovih brojeva. Upute sajta (Administracija > Dodaci > Autentifikacija > Upute) ga i dalje zamjenjuju. |
| 10 | ponašanje Moodlea | Zamjenski CSS dok se stilovi grade je ponašanje Boosta (`usefallback`), isto bez Educe. Nije mijenjano. |

Uočeno usput, nije popravljano: na stranici s otvorenom ladicom veza "Nazad na vrh" u podnožju dolazi ispod Moodleovog dugmeta za pomoć (niska težina). Dvostruka stavka "Calendar" u meniju na stranici kursa dolazi iz moje postavke menija, ne iz teme.

Razlike u dizajnu iz ranijih prolaza, odluke:

- Polje pretrage u heroju: nije dodano. Pretragu kurseva po tekstu, kategoriji, cijeni i ocjeni daje blok "Course finder", koji može stajati odmah ispod heroja.
- Crtani set ikona: nije dodan. Originalni se ne smije koristiti, a novi set znači tuđe datoteke i licencu; to je odluka naručioca.
- Blok svjedočanstava tipa "Home 13" (jedan citat s portretom): nije mijenjan.
- Oznaka "Top Seller" uvijek vidljiva: nije mijenjano.

### Efekti za slike, kartice, polja i dugmad (nova funkcija)

Nove postavke teme, kartica "Općenito". Sve su isključene dok ih administrator ne izabere, pa se postojeći sajtovi ne mijenjaju:

| Postavka | Šta radi |
|---|---|
| Okvir na slikama | tanka linija unutar ruba slike kursa, blog objave i galerije; pod pokazivačem se pomjeri prema rubu i dobije boju akcenta |
| Animirani sloj preko slika | sloj u glavnoj boji podigne se preko slike pod pokazivačem |
| Kružno svjetlo na karticama | svjetlo kruži rubom kartice kursa i blog objave pod pokazivačem, a kartica sjaji |
| Kružno svjetlo i sjaj na poljima | dok se u polje forme piše, svjetlo kruži njegovim rubom i polje sjaji; prsten fokusa ostaje |
| Animacija dugmadi | izbor jedne od jedanaest: podizanje sa sjenom, pritisak na rub, traka svjetla, sloj sa strane, sloj iz sredine, krug iz sredine, svjetlo koje teče, koso svjetlo koje stalno prolazi, sjaj, prstenovi koji pulsiraju, kružno svjetlo sa sjajem |

Samo CSS, bez novih biblioteka i bez tuđeg koda; primjeri koje je naručilac poslao (kružno svjetlo sa sjajem, zbirka animacija dugmadi) poslužili su kao opis izgleda. Uz postavku uređaja "manje pokreta" ništa se ne pomjera (izmjereno za deset animacija, polje i kartice; jedanaesta se uz tu postavku ne prikazuje). Animacija dugmadi važi za glavnu dugmad (`btn-primary`, `btn-secondary` i obrubljene varijante), ne za dugmad spojenu s poljem, strelice menija i dugmad-ikone. Kartice kod kojih je slika podloga cijele kartice (mreža kurseva 3, istaknute objave) ostaju kakve jesu. Kružno svjetlo se vrti u preglednicima koji podržavaju `@property`; u ostalima svjetlo stoji.

Lokalno mjereno (Moodle 5.2, Chrome): jedanaest animacija na dugmetu prijave, polje prijave, kartice kursa i bloga, te provjera stranica s uključenim efektima. Nije provjereno: galerija (demo stranice je nemaju), tamni način, ekrani na dodir, Firefox i Safari. Jedanaesta animacija (koso svjetlo koje stalno prolazi) napravljena je prema dugmetu koje je naručilac pokazao na stranici uživo i tražio da se pogleda; pogledano je samo ponašanje dugmeta, kod je vlastiti.

### Četvrta gotova početna stranica: platforma za zdravlje i zajednicu (nova funkcija)

Na zahtjev naručioca dodana je četvrta gotova stranica, "health", po uzoru na stranicu koju je naručilac naveo. Preuzet je samo raspored: mirno otvaranje u jednoj boji, kartice s vrstama pomoći, po jedna obojena traka za svaku grupu ljudi (odrastanje, život, starenje), tri prednosti i dva poziva na kraju. Tekstovi (engleski i bosanski), boje i slike su vlastiti; s uzora nije preuzet nijedan tekst, slika ni crtež. Stranica postavlja i boje teme (glavnu i sekundarnu) i serifni font naslova, a uklanjanje stranice ih vraća.

Za otvaranje te stranice napravljen je, na zahtjev naručioca, jedan poseban novi blok "[Educa] Hero s valovima" (`block_educa_hero_wave`): obojena podloga koja se završava valom, slika u mekom obliku, obojeni oblik iza nje te prsten i tačka kao sitni elementi. Polja: naslov, tekst, dugme, slika, boja podloge, boja oblika i boja ispod vala (prazno: pozadina stranice). Val i oblici su vlastiti crtež (SVG putanja i CSS), ništa nije preuzeto s uzora. Blok radi i bez Educa teme.

Tri trake programa koriste drugi novi blok, "[Educa] Kartice sa slikama u oblicima" (`block_educa_shape_cards`): svaka kartica ima vlastitu boju, fotografiju izrezanu u meki oblik (tri oblika se smjenjuju), obojeni oblik iza nje i strelicu kad ima poveznicu. Polja: naslov, podnaslov i boja pozadine bloka; po kartici naslov, tekst, poveznica, slika, boja kartice i boja oblika. Boja teksta se bira sama prema boji kartice. Blok po izboru crta val na gornjem, donjem ili oba ruba svoje obojene pozadine (isključeno dok se ne izabere); na ovoj stranici valove imaju žuta i zelena traka.

Lokalno mjereno (Moodle 5.2, Chrome, 1400 i 420 px, engleski): 8 blokova, status 200, 0 prekršaja pristupačnosti, bez prelijevanja u širinu, bez grešaka u konzoli. Razlika prema uzoru koja ostaje: uzor ima crtane ilustracije i vrtuljak; ovdje su fotografije iz postojećeg demo skupa (učionice, biblioteka, zgrade), koje naručilac treba zamijeniti vlastitim. Nije provjereno: tamni način.

### Šta iz originala još nedostaje (pregled 25. 12. 2026.) i kako se pravi iznova

Pregled je sastavljen iz inventara `FEATURES.md`, ovog izvještaja i sadašnjeg koda. Naručilac traži da se ono što nedostaje ne kopira, nego napravi iznova, na vlastiti način.

| Funkcija originala | Stanje u Educi | Vlastita verzija |
|---|---|---|
| Ekran za učitavanje (preloader) | urađeno ovdje | "Linija svjetla pri otvaranju stranice": tanka linija jednom pređe vrhom prozora, ništa ne prekriva i ne usporava; isključena dok se ne izabere |
| Starost blog objava u blokovima | urađeno ovdje | polje "Samo objave iz posljednjih" (bilo koje / 30 / 90 / 365 dana) u četiri blog bloka; važi i za ručno izabrane objave |
| Brzina i petlja karusela | urađeno | u sva 24 bloka s karuselom: "Koliko dugo stavka ostaje" (3 do 15 s) i "Na kraju kreni ispočetka"; u `slider_1/2/3` i vlastiti tekst strelica |
| `courses_slider` bez izabranih kurseva | urađeno | prikazuje osam najnovijih vidljivih kurseva |
| Slike u `blog_recent_list` | urađeno | mala slika uz objavu koja je ima |
| Boje i slike po događaju | urađeno | uz događaje iz kalendara do četiri ručno unesena događaja (naslov, datum, poveznica, slika, boja kao linija sa strane) u `event_list` i `event_list_2` |
| Ručno uneseni slajdovi u `featured_posts` | urađeno | do četiri ručne kartice uz stvarne objave |
| Varijante izgleda (`style`) | urađeno u osam blokova | strelice na karticama kategorija, sažeti prikaz osoba, slika prije teksta (`tablets`), svijetla parallax traka (2 bloka), slajder kurseva na vlastitoj podlozi, slajder visine prozora, boja po programu; `course_intro` u originalu nema taj izbor |
| `cf_paid` i `cf_rating` kao filteri | urađeno | `cf_paid`: izbor "plaćeni i besplatni, s filterom"; `cf_rating`: "filter po zvjezdicama"; koristi se skripta tražilice kurseva |
| Mapa u `contact_form` | urađeno | širina, dužina i uvećanje; mapa s OpenStreetMapa učitava se tek kad posjetilac pritisne dugme (prije toga nijedan zahtjev ne ide van sajta) |
| Stavke kontakta s ikonom i slika u `contact_form` | urađeno | do šest dodatnih načina kontakta (naslov, tekst, ikona) uz adresu, telefon i e-poštu, i slika ispred forme. reCAPTCHA iz originala nije prenesena: forma Educe traži ključ sesije, a zaštita od neželjenih poruka vanjskim servisom je odluka naručioca |
| Boja dugmeta pod mišem u `course_grid_7/8`, boja podnaslova kursa | urađeno | polja boja u sedam blokova; boje po slajdu u `slider_4` već postoje |
| Zaobljenost dugmadi i sjena | urađeno | postavke teme "Oblik dugmadi" i "Sjena kartica" |
| Grupisanje kurseva po kategoriji (`group`) | urađeno | u svih osam mreža kurseva: ime kategorije stoji iznad njenih kartica, bez skripte |
| Naslov i tekst iznad forme, datum u `parallax_subscribe` | urađeno | polja u `hero_4`, `parallax_subscribe` i `parallax_subscribe_2`; datum pokreće odbrojavanje |
| Polje za pretragu u heroju | urađeno | izbor u bloku "Hero s valovima"; `hero_3` ga je već imao |
| Alat za prenos postavki sa sajta s originalom | urađeno, isprobano samo na jednom bloku | `local/educacore/cli/migrate_edumy.php`: blokove `cocoon_*` na istom sajtu pretvara u `educa_*` (mjesto, redoslijed, postavke, slike); bez `--execute` samo izvještava. Na stvarnom sajtu s originalom nije isproban |
| Prijava u skočnom prozoru | urađeno kao izbor | postavka "Prijava u prozoru iznad stranice" (isključena dok se ne izabere): Moodleova forma s tokenom prijave u `<dialog>`; bez skripte poveznica vodi na stranicu prijave |
| Vizuelni uređivač blokova (Live Customizer) | urađeno | Dugme "Uređivač uživo" na svakom Educa bloku (postavka teme, uključena): radni prostor preko cijelog prozora, postavke u traci lijevo u tri dijela (Sadržaj, Izgled, Napredno), platno s pregledom desno; prerađeno 29. 12. 2026. po primjedbi naručioca. Original osvježava pregled na dugme "Update" i pri izmjeni nekih polja; ovdje pregled sam prati svaku izmjenu (tekst, boje, izbori, datumi, uređivač teksta, slike koje čekaju u formi), nudi širinu računara, tableta i telefona, upisani tekst pokazuje odmah, klik na tekst u platnu vodi na njegovo polje, i ništa se ne sprema prije "Sačuvaj promjene". |
| Arapski jezik i RTL | smjer zdesna nalijevo radi; prevoda na arapski nema | Moodle sam okreće stilove. Provjereno lokalno s engleskim tekstom prikazanim zdesna nalijevo (1400 i 420 px): bez prelijevanja, karuseli se kreću u pravom smjeru, prozor za prijavu je okrenut. Jedini nalaz (strelica na karticama kategorija) je popravljen. Sa stvarnim arapskim tekstom i fontom nije provjereno |
| Vlastiti rasporedi profila i kontrolne ploče | urađeno | postavke "Kontrolna ploča kao radni prostor", "Profil kao radni prostor" i "Stranice kursa i aktivnosti kao radni prostor" (isključene dok se ne izaberu): meni osobe sa strane (slika, ime, kontrolna ploča, kursevi, profil, ocjene, poruke, kalendar, fajlovi, postavke, odjava), po izboru ostaje vidljiv pri pomjeranju, zaglavlje s preljevom ili jednobojno; na uskom ekranu red iznad sadržaja. Na stranicama kursa i aktivnosti Moodle 4 i noviji već ima indeks kursa i ladicu blokova sa strane: kad je uz njih premalo mjesta, meni je red iznad sadržaja. Original tu nudi i izbor "samo za upisane"; ovdje meni vide svi prijavljeni osim gostiju |
| Vlastiti skup ikona | urađeno | 40 linijskih ikona nacrtanih za Educu (`local/educacore/pix/icons`, GPL kao i ostatak), nude se u svakom polju za ikonu ispred Font Awesome ikona i na pločicama kontrolne ploče; boju uzimaju od teksta. Original ima oko 480 ikona iz kupljenog fonta, koji se ne smije prenijeti |

Lokalno provjereno (Moodle 5.2, Chrome, 1400 i 420 px) na probnoj stranici s 18 blokova: status 200, bez prelijevanja, bez grešaka u konzoli, bez vanjskih adresa pri učitavanju, 0 prekršaja pristupačnosti. Pregledano okom: strelice kategorija, sažete osobe, svijetla traka, boje programa, ručni događaji, odbrojavanje, mapa (učitava se tek na klik), polje za pretragu u heroju. Prozor za prijavu: otvara se, zatvara tipkom Escape, pogrešna lozinka vodi na stranicu prijave s porukom, tačna prijavljuje. Filteri `cf_paid` i `cf_rating` nisu viđeni lokalno jer lokalni sajt nema plaćenih ni ocijenjenih kurseva; pokrivaju ih jedinični testovi.

## Peti prolaz: iste postavke na oba sajta, Educa na Moodleu 5.3 (25. 12. 2026.)

Rađeno na drugom računaru, neovisno o prethodnim prolazima: Edumy 4.0.4 na Moodleu 4.0.1 i Educa 0.4.7 (`3fcad19` s popravkama ispod) na Moodleu 5.3.2+. Oba sajta rade samo lokalno i stoje jedan pored drugog na jednoj stranici, kao snimak i uživo.

Šta je izjednačeno: 8 kategorija, 58 kurseva, 25 stranica, 4 blog objave s oznakama, 124 komentara, događaji, korisnici, 186 Educinih blokova na istim mjestima, boje, fontovi, meni, zaglavlje 1, podnožje 1, kontakt, društvene mreže i pristup gosta. Od postavki blokova upisano je 2079, 206 nema mjesto u Educi, a 499 se ne koristi ni u originalu (stavke iznad izabranog broja i postavke karusela).

Prilagođeno na oba sajta jednako:

- Sive zamjenske slike iz paketa proizvođača zamijenjene su fotografijama iz `local/educacore/demo/`, a portreti inicijalima.
- 50 slika nedostaje u paketu; zamijenjene su slikama istog imena iz teme originala.
- Dva događaja su pomjerena u 2027, jer Educa prikazuje samo nadolazeće.

Samo na Educi: hero ili slajder je stavljen na prvo mjesto, jer ga original skriptom sam podiže na vrh.

| Mjera (35 parova stranica, 1400 i 420 px, gost) | Edumy | Educa |
|---|---|---|
| Stranice s greškom u konzoli ili odgovorom 4xx | 3 | 0 |
| Slomljene slike | 1 | 0 |
| Horizontalno pomjeranje | 0 | 0 |
| Tipovi blokova vidljivi na snimljenim stranicama | 96 | 92 |

Četiri tipa bez prikaza: `featured_teacher` (na kursevima nema nastavnika), `cf_paid` (nema kursa s cijenom), `cf_rating` (nema ocjena) i `globalsearch_sb` (globalna pretraga na Educinom sajtu nije uključena, pa blok s razlogom ne prikazuje formu). `courses_slider` bez izabranih kurseva ne prikazuje ništa na "Home 2" i "Home 3".

### Popravljeno u ovom prolazu

| # | Nalaz | Težina | Popravka i test |
|---|---|---|---|
| 11 | Na Moodleu 5.3 je iznad trake s naslovom, kad iza nje slijede blokovi pune širine, stajala prazna pruga od 40 px. Moodle 5.3 ima jače pravilo za stranice ograničene širine; na 5.2 se ne vidi. | niska | Pravilo u `pages.scss` imenuje i `body`. Izmjereno prije 124 px, poslije 84 px (donji rub menija). Provjera je dodana u zajednički korak za izgled stranice. |
| 12 | Polja formi u blokovima (bilten, kontakt, `hero_4`) imala su proziran okvir: na svijetloj pozadini polje se nije vidjelo. axe to ne prijavljuje. Testne stranice nisu imale nijednu formu u bloku. | srednja | Vidljiv okvir u `showcase.scss`; novi scenario s formom na pozadini svijetloj kao polje. |
| 13 | `hero_4` ("Home 12") i `hero_7` ("Home 17") nemaju postavku za podlogu, pa je izabrani bijeli naslov stajao na svijetloj stranici i nije se mogao pročitati. Slika heroja ni u demou nije postavljena; original i bez nje crta taman ili obojen sloj. | srednja | Svijetao naslov bez slike dobija tamnu podlogu. Test za oba bloka (svijetao, taman i crven naslov, bez boje) i scenario koji provjerava kontrast na stranici. |
| 8 | Uz otvorenu ladicu slika naslova i podnožje kursa nisu išli do ruba prozora (nalaz iz ranijeg prolaza, potvrđen i na 5.3): `#page` je uži od prozora i sam je odsijecao traku. | niska | Odsijeca se tek na `#page-wrapper`, a podloga podnožja ide do rubova. Provjereno na 1400 px s lijevom, desnom, obje i bez ladice, te bez trake. Provjera je dodana u zajednički korak za izgled stranice. |
| 14 | Traka s naslovom je stajala i iznad heroja ili slajdera; u originalu heroj zamjenjuje traku. | odluka o dizajnu (25. 12. 2026.: heroj zamjenjuje traku) | Kad je prvi blok pune širine heroj ili slajder, stranica nema traku, a naslov stoji neposredno iznad njenog sadržaja. Stranica kursa zadržava traku sa slikom kursa. Provjereno na 25 stranica: 16 s herojem se promijenilo, 9 ostalih nije. Testovi klasa stranice i scenario s redoslijedom. |
| 15 | Prekidač za uređivanje dodirivao je kontakte u zaglavlju (razmak 0 piksela na svim širinama računara). Vidljivo samo korisnicima koji smiju uređivati, zato ga snimci gosta nisu pokazali. | niska | Razmak od 0,75rem u `frame.scss`. Provjera u koraku za kontakte u zaglavlju prije ispravke pada, poslije prolazi; mjereno od 992 do 1920 piksela bez preklapanja. |
| 16 | Kad je administrator prijavljen kao drugi korisnik, tekst "You are logged in as …" je na telefonu bio širi od zaglavlja: meni korisnika je bio odsječen, a stranica s providnim zaglavljem se pomjerala ustranu. Moodle tekst tu želi sakriti, ali ga njegova klasa `d-flex` poništi. | niska | Pravilo u `frame.scss` ispod 576 piksela; dvije slike korisnika ostaju. Provjera menija je dodana u zajednički korak za izgled stranice i novi scenario. Lokalno na 5.3 prije ispravke pada na telefonskim širinama, poslije prolazi od 320 do 1400 piksela. |
| 17 | Izabrane stavke u Moodleovim poljima za pretragu (npr. kategorija u postavkama kursa) stoje na sporednoj boji teme, a tekst im je uvijek bio taman. Uz tamnu sporednu boju kontrast je 1,23, uz crvenu iz poređenja 4,2; potrebno je 4,5. | srednja | Tekst uzima boju koja se čita na izabranoj (`design.scss`). Novi scenario s tamnom sporednom bojom. Lokalno na 5.3: prije ispravke axe prijavljuje oba slučaja, poslije nijedan. |
| 18 | Nakon slanja forme Moodle ispisuje poruku u sadržaju, a on stoji ispod svih blokova pune širine: na naslovnoj 6707 px od vrha (na telefonu 10445). Posjetilac se vraća na vrh i ne vidi da li je forma poslana. Raniji prolaz je vidio samo da poruka postoji, ne i gdje. | srednja | Na stranicama s blokovima pune širine poruke stoje iznad njih (`theme_educa_messages_html()`). Provjereno na svih 12 demo stranica s formom, na 1400 i 420 px. Test funkcije i scenario od slanja forme do popisa unosa kod administratora. |
| 19 | Neispravna adresa u obaveznom polju forme javljena je kao "Please fill in all required fields." Preglednik propušta npr. `ana@firma`, pa do toga dolazi i običan posjetilac. | niska | Greška adrese se više ne prepisuje (`definition.php`). Provjera prije ispravke vraća `required`, poslije `invalidemail`; dodan je test. |
| 20 | U tamnom načinu Moodlea 5.3 kartice, prozori i meniji stajali su na Moodleovoj sivoj (#343a40) usred tamnoplave palete teme; veze u zaglavlju kartice ("UI Elements") imale su kontrast 4,33, a potrebno je 4,5. | niska | Tamna paleta u `design.scss` postavlja i tu boju (`--bs-white`, Moodle je koristi samo za podloge). Prije ispravke tri prijave axe-a, poslije nijedna. Provjera podloge kartice je dodana u korak za tamni način. |

### Vidljive razlike uz iste postavke

- Bočna kolona: original na kursu, kategoriji, blogu i događaju prikazuje blokove stalno desno; Educa ih drži u ladici koju posjetilac otvara. To je najveća razlika u rasporedu.
- Lista svih kurseva: original prikazuje kategorije sa slikama, Educa sklopljen spisak kategorija.
- `featured_event` ("Event List"): original ima sliku lijevo i tekst desno; Educa velike kartice jednu ispod druge, pa je stranica duža (4419 prema 2561 px).
- `tablets` ("What We Do"): original ima četiri obojene kartice pored teksta, Educa sive kartice u redu ispod.
- `course_categories` i `course_categories_4`: original prikazuje sliku kategorije, Educa obojenu ili sivu pločicu.
- Prva stavka pitanja i odgovora je u originalu otvorena, u Educi su sve zatvorene.
- Naslovi kurseva u `course_grid_2` ("Home 12"): demo bira bijelu karticu i bijeli naslov. U originalu tekst stoji na slici kursa, u Educi ispod nje, pa se s tim bojama ne vidi. Educa prikazuje tačno izabrane boje; pri prenosu treba izabrati tamniji naslov.
- Brojači: original ih pri učitavanju odbrojava, pa snimci pokazuju različite brojeve; upisane vrijednosti su iste.
- Oznaka "Top Seller" je u originalu vidljiva tek pri prelasku mišem, u Educi stalno.
- Vlastiti HTML iz demoa (npr. dugme "Read More", stranica "UI Elements") koristi CSS klase originala i u Educi nema njegov izgled.

Postavke bez mjesta u Educi, najčešće: varijanta izgleda (`style`), grupisanje kurseva (`group`), boje dugmeta za upis i pri prelasku mišem, zaobljenost dugmeta, naslov i tekst iznad forme (`hero_4`, `parallax_subscribe*`), brojači i mapa u `contact_form`, boje pojedinih događaja, ručni slajdovi u `featured_posts`.

Nije testirano u ovom prolazu: ostala zaglavlja i podnožja, tastatura i čitač ekrana, stvarni telefon, brzina (oba sajta rade na PHP-ovom razvojnom serveru). Prijavljeni korisnici su provjereni naknadno, 26. 12. 2026., samo na Educi: 19 stranica kao administrator i 16 kao korisnik, na 1400 i 420 px. Osim nalaza 16 i 17 preostale prijave axe-a su na dijelovima samog Moodlea (poruke, vremenska linija, kartice i polja administracije). Tamni način je provjeren naknadno, 26. 12. 2026., samo na Educi na 5.3 i na 1400 px: 21 stranica, 10 kao gost i 11 kao administrator, kontrast u oba načina. Jedina prijava je Moodleov popis dozvoljenih vrsta datoteka u postavkama kursa (uvijek taman tekst); tema tu nije mijenjana. Slanje formi je provjereno naknadno, 26. 12. 2026., samo na Educi i kao gost: prva forma na svakoj od 12 stranica koje je imaju (nalazi 18 i 19). Tamni način na širini telefona (390 px) provjeren je istog dana na 5.3, u Chromeu, ne na stvarnom telefonu: sve demo stranice kao gost i 14 stranica kao administrator, kontrast i bočno pomicanje. Našao je nalaz 20. Preostale prijave na stranicama Home 9, 11 i 13 do 17 iste su u svijetlom načinu i dolaze od boja prepisanih iz demoa. Pregled ocjena se pomiče ustranu, a stranica s porukama na telefonu ima uzak stupac (širina iz Moodleovog šablona); tema ih ne mijenja.

## Šesti prolaz: polje po polje (28. 12. 2026.)

Educa: `main` (`6eae048`) s izmjenama grane `feature/edumy-parity-review`, lokalno na Moodleu 5.2. Original: Edumy 4.0.4 na Moodleu 4.1, lokalno.

Šta je upoređeno:

- Imena postavki u formama svih 107 blokova originala s poljima 122 Educina bloka (popis polja je izvezen iz sadašnjeg koda). Većina imena koja se ne poklapaju su ista postavka pod drugim imenom; pregledano je ručno 36 blokova s najviše razlika.
- Postavke teme iz inventara (`FEATURES.md`, odjeljak 4) pročitane su uz popis postavki koje Educa sada ima. Nova razlika nije uočena, ali popis nije prolažen stavku po stavku na stranici.
- Otvorene razlike iz petog prolaza, svaka u sadašnjem kodu.

Šta nije urađeno: stranice nisu ponovo snimljene jedna uz drugu. Mreža računara je tokom prolaza ispadala (lokalne veze su čekale 10 do 30 sekundi, GitHub nije bio dostupan), pa je original gledan kroz svoje forme i spremljene postavke demoa, a Educa na jednoj lokalnoj stranici.

### Nedostajalo je i urađeno u ovom prolazu

| Funkcija originala | Vlastita verzija u Educi |
|---|---|
| Brojači odbrojavaju do svoje vrijednosti | Postavka teme "Brojači koji odbrojavaju" (isključena dok se ne izabere), za `simple_counters`, `parallax_counters` i `live_counters`. Broj jednom odbroji od nule kad dođe u vidno polje. Stranica uvijek nosi pravi broj: bez skripte se vidi on, čitač ekrana čita njega, a osobama koje traže manje pokreta ništa se ne pomjera. Znak između hiljada i tekst uz broj ostaju ("6,500", "896.673+"); broj koji nije cijeli ("4.5", "24/7") se ne dira. |
| Broj slika u redu galerije (1, 2, 3, 4 ili 6) | Polje "Slika u jednom redu" u bloku `gallery`. Bez izbora ostaje sadašnji mozaik s prvom velikom slikom; s izborom je mreža ravnomjerna, na telefonu najviše dvije slike u redu. Alat za prenos prenosi izbor s originala. |
| Prvo pitanje otvoreno (viđeno u petom prolazu) | Polje "Otvoreno kad se stranica učita" u bloku `faqs`: nijedno pitanje (kao do sada), prvo ili sva. |
| Slika kategorije na karticama `course_categories` i `course_categories_4` | Polje "Slika na karticama" u oba bloka: bez slike (kao do sada) ili slika kategorije. Kao u originalu, uzima se prva slika iz opisa kategorije, a ako je nema, slika prvog vidljivog kursa u kategoriji. Preko slike stoji taman sloj, pa naziv i broj kurseva ostaju bijeli i čitljivi; kategorija bez slike zadržava obojenu pločicu. Slike se čitaju s dva upita za cijeli blok, bez obzira na broj kartica. |
| `featured_event`: slika lijevo, tekst desno i u užem dijelu stranice | Educa je to već radila u regijama pune širine; u užim regijama slika je stajala iznad teksta. Novo polje "Slika i tekst" u bloku: jedno pored drugog samo gdje blok ima punu širinu (kao do sada) ili i u regijama iznad i ispod sadržaja (od 992 px). U ladici blokova i lijevoj koloni slika uvijek ostaje iznad teksta, jer su preuske. Alat za prenos postavlja drugi izbor, jer original uvijek slaže tako. Značka s danom i mjesecom preko slike nije prenesena; datum stoji u spisku ispod teksta. |
| Radni prostor kursa samo za upisane (`coursemainpage_layout` i `incourse_layout` originala) | Postavka teme "Radni prostor kursa samo za upisane" uz `workcourse` (isključena dok se ne izabere): meni na stranicama kursa i aktivnosti vide samo upisani u taj kurs. Administrator koji nije upisan meni tada ne vidi. |
| Brojači poravnati u sredinu (`style` u `simple_counters`) | Polje "Brojevi i tekstovi" u bloku: na početku reda (kao do sada) ili u sredini. Alat za prenos prenosi izbor s originala. |
| Kategorije sa slikama na listi svih kurseva | Postavka teme "Kategorije kurseva kao kartice sa slikom" (isključena dok se ne izabere). Lista svih kurseva i stranica kategorije tada prikazuju potkategorije kao kartice s nazivom, brojem kurseva i slikom, umjesto Moodleovog spiska koji se otvara. Slika se bira kao u blokovima kategorija; kategorija bez vlastite slike dobija jednu od deset fotografija iz paketa (`local/educacore/demo/`, CC0, izvori u `README.txt`), uvijek istu za istu kategoriju. Blokovi kategorija imaju isti izbor kao treću mogućnost polja "Slika na karticama". Pretraga, izbor kategorije, straničenje i kursevi kategorije ostaju Moodleovi. |
| Slike na mjestima gdje ih nema (nema u originalu; naručilac tražio 28. 12. 2026.) | Postavka teme "Fotografije iz paketa gdje slika nedostaje" (isključena dok se ne izabere). Naslovna traka bez vlastite slike, stranica za prijavu bez vlastite pozadinske slike (fotografija umjesto grafike teme), kurs bez slike (lista kurseva, stranica kursa, blokovi kurseva) , blog objava bez slike (stranice bloga i blog blokovi) i 28 blokova kojima je slika sadržaj, a polje je ostalo prazno, dobijaju jednu od 20 fotografija iz `local/educacore/demo/` (deset dodano 29. 12. 2026.; sve CC0 s Wikimedia Commons, autor i izvor svake u `demo/README.txt`). Vlastita slika uvijek ima prednost; blok kojem su slike isključene ostaje bez njih. |

Na originalu je izmjereno (stranica "FAQ", dva bloka `cocoon_faqs`): u svakom bloku je prvo pitanje otvoreno, ostala zatvorena.

Lokalno provjereno u Chromeu na Moodleu 5.2, svijetli način, širine 1400, 1024 i 420 px: brojač odbrojava (na 1400 px uhvaćen usred odbrojavanja), visina bloka se pri tome ne mijenja, "4.5" ostaje netaknut, prvo pitanje je otvoreno, galerija ima tri jednaka stupca (na 420 px dva), bez bočnog pomicanja i bez grešaka skripte. Uz traženo manje pokreta brojevi se ne diraju. Novi testovi (pet jediničnih i jedan scenarij u pregledniku) su napisani, ali u ovom prolazu nisu pokrenuti: lokalno nema PHPUnita ni Behata, a CI nije bio dostupan.

Slike kategorija su lokalno provjerene na istoj stranici, 1400 i 420 px, svijetli način: u prvom bloku 5 od 6 kartica ima sliku (šesta kategorija nema ni sliku ni kurs), u drugom 3 od 4; slika pokriva cijelu karticu, tekst je bijel, visina kartice je ista sa slikom i bez nje, bez bočnog pomicanja, bez grešaka skripte i bez neuspjelih zahtjeva. Slike su u ovoj provjeri dolazile s kurseva; slika iz opisa kategorije provjerava se samo jediničnim testom. Dva jedinična testa i jedan scenarij u pregledniku su napisani i pokreće ih samo CI.

Istaknuti događaj je lokalno provjeren u regiji iznad sadržaja, u ladici blokova (268 px) i u lijevoj koloni (256 px), na 1400, 1024 i 420 px, svijetli način: u ladici i lijevoj koloni slika ostaje iznad teksta; iznad sadržaja, s izborom "i iznad i ispod sadržaja", slika (5 dijelova) stoji lijevo od teksta (7 dijelova) i blok je visok 400 px umjesto 1116 px (na 1400 px); na 420 px slika je iznad teksta; bez izbora je sve kao prije; bez bočnog pomicanja i bez grešaka skripte. Radni prostor samo za upisane provjeren je lokalno pozivom funkcije teme za upisanu i neupisanu osobu u sve tri kombinacije postavki, ne na stranici u pregledniku. Za oboje su napisani jedinični testovi (blok, alat za prenos, tema); scenarija u pregledniku nema.

Kartice kategorija na listi svih kurseva su lokalno provjerene u Chromeu na Moodleu 5.2 (1400 i 420 px, svijetli način, kao posjetilac): 9 kartica, svih 9 sa slikom (deveta kategorija nema ni sliku ni kurs, pa nosi fotografiju iz paketa), četiri u redu na 1400 px i jedna na 420 px, bijeli tekst, Moodleov link za otvaranje spiska je skriven, bez bočnog pomicanja, bez grešaka skripte i bez neuspjelih zahtjeva. S isključenom postavkom stranica je ista kao prije. Potkategorije na stranici kategorije nisu pregledane u pregledniku, jer ih lokalni sajt nema. Jedan jedinični test i jedan scenarij u pregledniku su napisani; pokreće ih CI.

Fotografije iz paketa su s uključenom postavkom lokalno provjerene u Chromeu (1400 i 420 px, svijetli način, 29. 12. 2026.), s privremeno dodanim sadržajem bez slika koji je poslije uklonjen: naslovna traka na listi kurseva, stranici kategorije i blogu; kurs bez slike na stranici kategorije i na stranici upisa; dvije blog objave bez slike na spisku bloga i na stranici jedne objave (fotografija stoji na mjestu slike objave, u istom okviru kao i vlastite slike); 28 blokova s praznim poljem slike na naslovnici (hero, slider, parallax, kartice, događaji, koraci, vremenska linija). Svuda se slike učitavaju, tekst preko njih je čitljiv, nema bočnog pomicanja ni grešaka. Blokovi su pregledani samo na 1400 px. Blokovi kojima je slika logo ili portret, galerije i blokovi koji bez slike mijenjaju raspored (`hero_4`, `slider_4`, `course_intro`, `course_instructor`) namjerno ne dobijaju fotografiju. Lokalna naslovnica nema praznih mjesta za sliku, pa se na njoj ništa ne mijenja dok se ne doda blok bez slike.

### Šta i dalje nedostaje (provjereno u kodu)

| Razlika | Stanje | Prijedlog |
|---|---|---|
| Zaštita formi od neželjenih poruka (reCAPTCHA u originalu) | Urađeno 29. 12. 2026.: administrator bira vlastitu provjeru sajta (bez vanjskog servisa), reCAPTCHA v2, hCaptcha, Cloudflare Turnstile, Friendly Captcha ili CaptchaFox, po želji i na prijavi umjesto Moodleove reCAPTCHA; bez izbora ostaju skriveno polje zamke i ograničenje po satu | Original nudi samo reCAPTCHA |
| Bočna kolona stalno vidljiva | Od pull requesta 10 postoji lijeva regija; desna je i dalje ladica. Potvrđeno 28. 12. 2026. na listi kurseva i blogu, ali lokalna Educa na tim stranicama nema nijedan blok, pa ladica nije gledana | Odluka naručioca: ostaviti Moodleovu ladicu ili dodati postavku "blokovi stalno vidljivi" |

### Imena postavki koja još treba pogledati

Ova imena postoje u formama originala, a u Educi polje tog imena nije postojalo. Pregledana su 29. 12. 2026. u kodu originala (šta forma nudi i šta blok s vrijednošću radi):

| Ime | Šta radi u originalu | Educa |
|---|---|---|
| `profile_views` u `users_slider_round` | Ispod imena korisnika ispisuje broj pregleda profila | Nedostajalo je, urađeno: polje "Prikaži broj pregleda profila" (isključeno dok se ne izabere). Broj je onaj koji tema već broji uz postavku pregleda profila. Pet zvjezdica koje original uvijek crta uz svakog korisnika, bez ikakve ocjene iza njih, nisu preuzete |
| Boja tačkica u `users_slider_round` | Polje je u formi isključeno (zakomentarisano) | Nije razlika |
| `child_categories` u `cf_paid` i `cf_rating` | Polje je u formi, ali ga ta dva bloka ne čitaju; čita ga samo `course_list` | Nije razlika |
| `overrides` u `course_intro` i `course_instructor` | Naslov grupe polja u formi, nije postavka | Nije razlika |
| `rating` i `reviews` u `course_instructor` | Polja i ispis su isključeni (zakomentarisani) | Nije razlika |
| `map_style` u `contact_form` | Bira vrstu Google karte (zadana, putna, satelitska, hibridna, teren) | Namjerna razlika: Educa ne učitava Google kartu ni ključ, nego OpenStreetMap, i to tek kad posjetilac klikne. Satelitske i hibridne karte bez vanjskog servisa s ključem nema |
| `box_shadow` u `subscribe` | Uključuje ili isključuje sjenu polja i dugmeta forme | Namjerna razlika: polja Educine forme nemaju sjenu, nego vidljiv rub (to provjerava postojeći scenarij), pa nema šta da se isključi |
| `arrow_style` u `slider_1` do `slider_7` | Strelice s dva reda teksta, s jednim redom, ili bez strelica | Educa ima strelice s jednim tekstom (`prev`, `next`). "Bez strelica" namjerno nije izgrađeno: uz strelice stoji dugme za pauzu, koje slajder koji se sam pomjera mora imati zbog pristupačnosti |

Pregledano 28. 12. 2026. u kodu originala, postavka `style`:

- U 11 blokova (`steps`, `steps_dark`, `tstmnls_2` do `tstmnls_6`, `parallax_features`, `parallax_testimonials`, `course_categories_3`, `course_categories_5`) izbor je u formi originala isključen (zakomentarisan), pa ga korisnik originala ne može ni postaviti. Nije razlika.
- `contact_form`: forma s kartom, sa slikom ili sama. Educa isto postiže poljima: karta se prikazuje kad je upisana, slika kad je postavljena. Nije razlika.
- `event_slider`: standardna ili puna visina. Educin blok je traka kartica, a ne slajder preko cijelog ekrana, pa izbor nema na šta da se primijeni. Namjerna razlika u dizajnu.
- `simple_counters`: lijevo ili u sredini. Nedostajalo je i urađeno je (tabela gore).

### Stranice jedna uz drugu (28. 12. 2026., kad se mreža vratila)

Potpuno poređenje 31 para stranica nije ponovljeno i ne može se ponoviti na sadašnjem lokalnom sajtu: lokalna Educa je 28. 12. ponovo postavljena kao probni sajt i više nema 25 prenesenih demo stranica originala (adrese iz ranijih prolaza vraćaju 404). Za ponavljanje treba ponovo uvesti demo originala u lokalnu Educu, što briše sadašnji probni sajt; to čeka odluku naručioca.

Izmjerene su četiri stranice koje oba sajta imaju (naslovna, lista kurseva, blog, prijava), na 1400 i 420 px, samo brojevi iz stranice, bez snimaka originala. Sve vraćaju 200, bez bočnog pomicanja i bez grešaka skripte na oba sajta.

| Stranica | Original | Educa |
|---|---|---|
| Lista kurseva (`/course/index.php`) | 8 kategorija, 8 slika u sadržaju, 5 bočnih blokova stalno vidljivo, visina 3065 px | 9 kategorija, nijedna slika, nijedan bočni blok, visina 1408 px |
| Blog | 4 slike, 4 bočna bloka stalno vidljiva, polje pretrage | 8 slika, bez bočnih blokova, bez polja pretrage na stranici |
| Prijava | visina 1772 px, 3 forme | visina 900 px, 1 forma |
| Naslovna | 8 blokova, visina 7382 px | 8 blokova, visina 6173 px (drugi sadržaj, nije isti demo) |

Potvrđeno otvoreno: lista kurseva bez slika kategorija i bočna kolona koja u originalu stalno stoji uz sadržaj.

### Nije testirano u šestom prolazu

- Poređenje stranica jedna uz drugu, telefon, tamni način i Moodle 4.5 do 5.1 i 5.3 za tri nove funkcije.
- Novi testovi nisu pokrenuti (vidi gore).
- Forme blokova nisu spremane kroz preglednik; nova polja su upisana skriptom i prikazana.
- Polaznik i nastavnik, 11 tipova blokova koje demo ne koristi i četiri tipa koji bez podataka ne prikazuju ništa nisu ponovo gledani.

## Prijavljen administrator (na `4ba2cf7`)

Na oba sajta: prijava, kontrolna tabla i administracija sajta se učitavaju bez JavaScript grešaka. Forma za postavke bloka "Slider style 1" se otvara (Edumy 91 polje, Educa 62). Ništa nije sačuvano kroz formu.

## Nije testirano

- 11 tipova blokova koje demo ne koristi.
- Unos sadržaja kroz forme blokova: u drugom prolazu postavke su upisane skriptom u bazu, ne kroz forme, pa provjere formi nisu prošle.
- Podešavanja teme koja nisu korištena: logo, slika zaglavlja stranice, pozadine, vlastiti fontovi, pločice kontrolne table.
- Čuvanje postavki bloka kroz formu, dodavanje bloka, upload slika.
- Polaznik i nastavnik (upis, plaćanje, ocjenjivanje kursa, slanje kontakt forme).
- Podešavanja teme (boje, logo, zaglavlje, podnožje) i tamni način rada.
- Original na Moodleu 4.5 i novijem; Educa na drugim verzijama osim 5.2.
- Brzina, opterećenje, sigurnost.
- Tastatura, čitač ekrana, RTL, drugi preglednici.
- Vizuelna ocjena je data na osnovu snimaka ekrana uzorka stranica, ne svih 124.

Snimci ekrana originala nisu u repozitoriju (dizajn originala nije pod GPL licencom).
