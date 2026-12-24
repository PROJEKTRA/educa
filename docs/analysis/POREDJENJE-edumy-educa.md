# Poređenje: Edumy 4.0.4 i Educa (lokalno, 24. 12. 2026.)

Educa commit: `ee11f9e`. Oba sajta su instalirana lokalno, s istim demo sadržajem, i otvorena kao gost u Chromeu (Playwright) na širinama 1400 i 420 px.

**Zaključak:** Urađena su dva prolaza: Educa bez podešavanja i Educa podešena kao što bi to uradio administrator. U oba je Educa tehnički čistija (pristupačnost, bez vanjskih servera, manje zahtjeva). Podešena Educa prikazuje sadržaj u 92 od 96 tipova blokova iz demoa, ali joj nedostaje niz funkcija originala (forme u blokovima, cijena i korpa, karuseli, ocjene na karticama, slike blog objava) i na pregledanim stranicama izgleda skromnije. Cilj iz `PRODUCT.md` ("identično ili bolje, dizajn ljepši od originalnog") **nije dostignut**.

Ograničenje koje važi za prvi prolaz (odjeljci do "Drugi prolaz"): Edumy je radio s gotovim podešavanjima teme iz demoa proizvođača, a Educa bez ikakvih podešavanja teme (zaglavlje, podnožje, boje, logo). Postavke blokova su prenesene samo tamo gdje se ime postavke poklapa.

## Stanje nakon poređenja (dopuna, 24. 12. 2026.)

Tekst ispod opisuje commit `ee11f9e`. Od tada je dizajn urađen iznova, a razlike iz tabele "Šta Educa nema ni kad je podešena" su riješene u kodu. Poređenje dvaju sajtova jedan uz drugi **nije ponovljeno**, pa brojevi ispod nisu mjera današnjeg stanja.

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
- Bočni blokovi (kurs, kategorija, blog, događaj): original ih prikazuje u vidljivoj koloni, Educa u zatvorenoj ladici, pa ih gost ne vidi dok je ne otvori (10 blokova na 5 stranica). To je standardno ponašanje teme Boost.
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
- Naslovna Educe ispod blokova prikazuje spisak 25 demo stranica (aktivnosti kursa naslovne); original ga na snimku ne prikazuje. Nije usklađeno.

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

## Prijavljen administrator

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
