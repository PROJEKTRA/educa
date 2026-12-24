# Poređenje: Edumy 4.0.4 i Educa (lokalno, 24. 12. 2026.)

Educa commit: `ee11f9e`. Oba sajta su instalirana lokalno, s istim demo sadržajem, i otvorena kao gost u Chromeu (Playwright) na širinama 1400 i 420 px.

**Zaključak:** Educa je u ovom mjerenju tehnički čistija (pristupačnost, bez vanjskih servera, manje zahtjeva). Od 96 tipova blokova iz demoa, 48 je prikazalo uporediv sadržaj, 42 vidljivo manje, 6 ništa. Cilj iz `PRODUCT.md` ("identično ili bolje, dizajn ljepši od originalnog") **nije potvrđen**.

Ograničenje koje važi za cijeli dokument: Edumy je radio s gotovim podešavanjima teme iz demoa proizvođača, a Educa bez ikakvih podešavanja teme (zaglavlje, podnožje, boje, logo). Postavke blokova su prenesene samo tamo gdje se ime postavke poklapa.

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

Prenos postavki po imenu, samo za 127 blokova sa sačuvanim postavkama: 1412 postavki je našlo isto ime, 450 nije; 106 slika je smješteno, 49 nije. 21 od 61 tipa prenosi se potpuno po imenu. Najveće razlike: `slider_4`, `faqs`, `parallax_testimonials`, `tablets`, `features`, `event_list_2`, `contact_form`, `event_list`, `slider_1`, `course_details`, `hero_3`. Razlika u imenu nije dokaz da funkcija nedostaje. Alat za migraciju još ne postoji (`docs/migration-map.md` ga navodi kao budući), a dio opcija se namjerno ne prenosi (autoplay karusela, lightbox, counterUp).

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

## Prijavljen administrator

Na oba sajta: prijava, kontrolna tabla i administracija sajta se učitavaju bez JavaScript grešaka. Forma za postavke bloka "Slider style 1" se otvara (Edumy 91 polje, Educa 62). Ništa nije sačuvano kroz formu.

## Nije testirano

- 11 tipova blokova koje demo ne koristi.
- Educa s podešenom temom i sa sadržajem unesenim ručno kroz forme blokova (jedino tako se dizajn može pošteno uporediti).
- Čuvanje postavki bloka kroz formu, dodavanje bloka, upload slika.
- Polaznik i nastavnik (upis, plaćanje, ocjenjivanje kursa, slanje kontakt forme).
- Podešavanja teme (boje, logo, zaglavlje, podnožje) i tamni način rada.
- Original na Moodleu 4.5 i novijem; Educa na drugim verzijama osim 5.2.
- Brzina, opterećenje, sigurnost.
- Tastatura, čitač ekrana, RTL, drugi preglednici.
- Vizuelna ocjena je data na osnovu snimaka ekrana uzorka stranica, ne svih 124.

Snimci ekrana originala nisu u repozitoriju (dizajn originala nije pod GPL licencom).
