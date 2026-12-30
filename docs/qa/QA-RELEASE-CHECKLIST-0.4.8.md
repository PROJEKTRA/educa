# Lista za izdanje 0.4.8: stanje po stavkama

Datum: 30. 12. 2026. Stavke su iz `QA-RELEASE-CHECKLIST.md`. Ta lista važi za izdanja `vX.0.0` i za izdanja koja mijenjaju prijavu, prava, plaćanje ili model podataka. Izdanje 0.4.8 nije `vX.0.0`, ali od 0.4.7 donosi zaštitu formi i Moodleovih stranica s reCAPTCHA poljem, npr. registracije (CAPTCHA po izboru administratora) i dopunu izjave o privatnosti dodatka za forme, pa je lista ovdje prošla stavku po stavku.

"Urađeno" znači da postoji dokaz. "Nije urađeno" znači da stavku mora uraditi osoba ili da traži server kojeg nema; nijedna takva stavka nije prikazana kao prošla.

## Priprema

| Stavka | Stanje | Dokaz ili razlog |
|---|---|---|
| Staging ima kandidata za izdanje i anonimiziranu kopiju produkcijskih podataka | nije urađeno | staging za Educu ne postoji; deployment se radi samo na izričit zahtjev naručioca |
| Changelog i upute za prelazak | urađeno | `CHANGELOG.md`; `UPUTSTVO.md` u paketu `dist/educa-0.4.8/` |
| Plan povratka: ko odlučuje, koja komanda, koliko traje | nije urađeno | traži odluku naručioca; tehnički korak je vraćanje foldera dodataka i baze iz backupa napravljenog prije instalacije |

## Stručna provjera

| Stavka | Stanje | Dokaz ili razlog |
|---|---|---|
| Pet glavnih tokova po ulozi (gost, korisnik, administrator) | djelimično | automatski: 141 Behat scenarij kao gost, polaznik, nastavnik i administrator, run `52804487259`; ručni prolaz osobe nije urađen |
| Nove funkcije prema kriterijima | djelimično | biblioteka blokova, uređivač od bloka do bloka i primjer u novom bloku imaju Behat scenarije; okom pregledano lokalno u Chromeu |
| 60 minuta slobodnog testiranja rubnih slučajeva | nije urađeno | traži osobu |
| Desktop (Chrome, Firefox, Safari) i najmanje jedan telefon | djelimično | Chrome i Firefox na pet verzija Moodlea, Edge na 5.3, širina 420 px u Chromeu i Firefoxu; Safari i stvarni telefon nisu |

## Podaci i rad

| Stavka | Stanje | Dokaz ili razlog |
|---|---|---|
| Nadogradnja s produkcijskog stanja na stagingu, s trajanjem | djelimično | nema produkcije ni staginga. Lokalna proba 30. 12. 2026.: demo paket 0.4.8 (baza stanja 0.4.7, Moodle 4.5, MariaDB 10.11, PHP 8.1) postavljen po uputstvu u privremenu bazu; `upgrade.php` je podigao svih 125 dodataka na 0.4.8 bez greške za 44 s. Poslije toga: `demo.php --page=academy --lang=bs` i `purge_caches.php` bez greške, naslovnica, lista kurseva i prijava otvorene u Chromeu (odgovor 200, tema Educa, 8 blokova na naslovnici, nijedna slika ni fajl s greškom, bez greške JavaScripta) |
| Backup i vraćanje na praznom okruženju | djelimično | backup i vraćanje kursa s blokovima pokriva PHPUnit na pet verzija. Lokalna proba 30. 12. 2026.: baza nadograđene demo stranice izvezena i vraćena u praznu bazu za 41 s; isti broj tabela (497), kurseva, blokova, korisnika, fajlova i postavki. Stranica nije pokrenuta nad vraćenom bazom, a folder `moodledata` nije vraćan iz backupa |
| Nadzor, logovi i alarmi na stagingu | nije urađeno | nema staginga |
| Cron, cache, zakazani zadaci, pregled dodataka bez upozorenja | djelimično | na lokalnoj probi demo paketa cron je prošao jednom bez greške i cache je očišćen; na stvarnoj stranici nije provjereno. CI instalira sve dodatke bez greške na pet verzija |

## Sigurnost i zaštita podataka

| Stavka | Stanje | Dokaz ili razlog |
|---|---|---|
| Tuđi zapisi nedostupni promjenom ID-a u adresi ili API-ju | djelimično | PHPUnit provjerava prava blokova i forme; ručni pokušaj na stvarnoj stranici nije urađen |
| Nove forme i uploadi: tip i veličina fajla, poruke grešaka | djelimično | forma i njena zaštita imaju PHPUnit i Behat testove; novih uploada u 0.4.8 nema |
| Novi lični podaci u evidenciji obrade; brisanje i izvoz | djelimično | izjava o privatnosti dodatka za forme je dopunjena za vanjske CAPTCHA servise; evidenciju obrade vodi naručilac |
| Cookie banner i pristanci | nije provjereno | tema nema vlastiti banner; pristanke vodi Moodle ili vanjski alat stranice |
| ZAP izvještaj punog runa pročitan | urađeno | 0 upozorenja, 18 izuzetih pravila s razlogom u `.zap/rules-ci.tsv`; novo izuzeto pravilo 20020 tiče se PHP-a CI runnera |

## Pristupačnost

| Stavka | Stanje | Dokaz ili razlog |
|---|---|---|
| Cijeli tok samo tastaturom, fokus vidljiv | djelimično | axe u Behatu na svim stranicama s blokovima. Lokalno izmjereno 30. 12. 2026. (Chrome, Moodle 5.2, 1400 px): tipkom Tab kroz naslovnicu kao gost (39 stajališta), prijavu (14) i kontrolnu ploču kao administrator (39); svako stajalište je vidljivo i ima okvir fokusa. Stranica kursa i cijeli tok (npr. upis, slanje forme) samo tastaturom nisu prošli ručno |
| Uzorak s čitačem ekrana | nije urađeno | traži osobu s NVDA ili VoiceOverom |
| Zoom 200 % bez odsječenog sadržaja | djelimično | lokalno izmjereno 30. 12. 2026. (Chrome, Moodle 5.2) na širini 700 px, što odgovara zoomu 200 % na ekranu od 1400 px: naslovnica, prijava i lista kurseva kao gost; kontrolna ploča, moji kursevi, profil i postavke teme kao administrator. Nigdje vodoravnog pomicanja ni elementa izvan ekrana. Mjereno brojem, nije pregledano okom; stranica kursa nije mjerena |

## Odobrenje

| Stavka | Stanje | Dokaz ili razlog |
|---|---|---|
| Otvorene greške ocijenjene | urađeno | nema otvorenog kritičnog, visokog ni srednjeg nalaza; tri niska su u `CHANGELOG.md` i `QA-IZVJESTAJ-0.4.8.md` |
| Odobrenje voditelja projekta ili naručioca | urađeno | naručilac je 30. 12. 2026. izričito zatražio spajanje pull requesta 19 i tag `v0.4.8` ("Spoji i taguj"), nakon što mu je rečeno da time pismeno prihvata neurađene ručne stavke s ove liste |
| Termin izdanja i kontakt za prvih 48 sati | nije urađeno | čeka naručioca |

## Zaključak

Automatski dio je potpun i zelen. Stavke označene "nije urađeno" ili "djelimično" naručilac je prihvatio 30. 12. 2026. zahtjevom za spajanje i tag; one ostaju neurađene i vrijede kao poznato ograničenje izdanja 0.4.8 (Safari, stvarni telefon, čitač ekrana, staging, plan povratka, termin i kontakt).

Odvojeno od ove liste, tri odluke naručioca i dalje čekaju i nisu dio 0.4.8: opcije pristupačnosti, `llms.txt` i oznaka "[Educa]" u nazivima blokova.
