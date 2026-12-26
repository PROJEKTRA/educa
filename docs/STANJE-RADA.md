# Stanje rada

Jedini zajednički zapis o tome gdje je rad stao. Čita se na početku svake sesije, na bilo kojem računaru, i dopunjava na kraju svakog završenog zadatka, u istom commitu ili pull requestu kao i sam rad. Šta je testirano i s kojim rezultatom stoji u `docs/qa/QA-IZVJESTAJ-razvoj.md`; poređenje s originalom u `docs/analysis/POREDJENJE-edumy-educa.md`. Ovdje se to ne ponavlja.

Zadnja izmjena: 26. 12. 2026.

## Kako se radi s dva računara

1. Na početku: `git fetch --prune`, zatim `git status -sb`, pa pročitati ovaj fajl s `origin/main`.
2. Rad uvijek na novoj grani od `origin/main`. Nikad direktno na `main`, nikad `--force`.
3. Prije početka upisati se u tabelu "Ko šta radi" (grana i fajlovi) i to odmah pushati, da druga sesija vidi.
4. Fajlove koje druga sesija ima u tabeli ne dirati dok njena grana nije spojena.
5. Na kraju zadatka: ažurirati ovaj fajl, pushati, otvoriti pull request. Spajanje u `main` samo na izričit zahtjev naručioca.
6. Tek što je u `main`, postoji za obje sesije. Lokalne bilješke i memorija jedne sesije druga ne vidi.

## Stanje

- `main` je na `72b65a6`: cijela tema, uređivač uživo, radni prostor, vlastitih 40 ikona, ZAP i CodeQL u punom CI-ju. Standardni CI na tom commitu je zelen (Moodle 5.3, PostgreSQL i MariaDB).
- Puna matrica (Moodle 4.5 do 5.3) zelena je na sadržaju koji je spojen pull requestom 1 (runovi `51938411844` i `51942557051`), prije prepisivanja historije. Na samom `72b65a6` puna matrica nije pokrenuta.
- Lista "Šta iz originala još nedostaje" u poređenju je cijela urađena. Novih funkcija s te liste nema.
- Prvo izdanje ne postoji. Nema taga, releasea ni deploymenta.

## Historija je prepisana 26. 12. 2026.

Iz prvih 25 commita uklonjen je red o koautoru. Svi brojevi commita su se promijenili (`main` prije: `7e8848b`, poslije: `d7db391`).

- Checkout koji još ima stare brojeve mora prije sljedećeg commita uraditi `git fetch --prune` i postaviti grane na stanje s GitHuba, ili se klonirati iznova. Znak: `git status -sb` pokazuje granu istovremeno oko 200 commita ispred i iza.
- Grana sa stare historije se ne pusha i ne spaja, jer vraća uklonjene redove.
- Rezerva stanja prije prepisivanja postoji samo na računaru na kojem je urađena, izvan repozitorija.

## Ko šta radi

| Sesija | Grana | Šta | Fajlovi koje dira | Stanje |
|---|---|---|---|---|
| računar A (funkcije) | `docs/stanje-rada` | ovaj fajl | `docs/STANJE-RADA.md` | pull request otvoren |
| računar B (testiranje, popravke, CI) | `fix/local-review` | meniji Moodlea 5.3 preko blokova, traka kurseva, meni radnog prostora ispod naslova, uređivač uživo | `theme/educa/javascript/blocks.js`, `scss/educa/extras.scss`, `scss/educa/pages.scss`, `blocks/educa_courses_slider/styles.css`, Behat testovi teme | u radu, nije spojeno |

Podjela dok naručilac ne kaže drugačije: računar B testira, popravlja i vodi CI; računar A pravi nove funkcije i ne dira fajlove iz reda računara B dok `fix/local-review` nije spojen.

## Grane na GitHubu

- `fix/local-review`: rad računara B, na novoj historiji. Ispravna grana.
- `fix/local-review-findings`: raniji push istog rada na staroj historiji, nosi 25 uklonjenih redova. Ne spajati. Brisanje čeka odluku naručioca.
- `check/*` (šest grana): dokazi da testovi padaju bez popravke. Ne spajaju se.
- `feat/fork-foundation`, `ci/dast-und-codeql`, `docs/poredjenje-iste-postavke`, `fix/korisnicki-meni-na-telefonu`, `merge/uporedba-u-fork-foundation`: sve je već u `main`.

## Šta je sljedeće

Bez odluke naručioca može se raditi:

1. Puna matrica na glavi `main`.
2. Pregled okom na lokalnoj stranici: radni prostor na "Moji kursevi"; uređivač uživo s izborom kurseva, osoba i datuma, u kursu i na ličnoj kontrolnoj ploči; 35 vlastitih ikona koje nisu viđene u blokovima; tri varijante rasporeda (tablets left, slider full, courses slider ground); filteri kurseva po cijeni i ocjeni.
3. Svaki nalaz: popravka uz test koji prije pada, a poslije prolazi, i upis u QA izvještaj.

## Otvorene odluke naručioca

1. Tamni način pregledati okom: lokalna stranica je Moodle 5.2, tamni način postoji od 5.3. Nadograditi lokalnu stranicu ili ostaviti samo CI?
2. Radni prostor i na stranicama kursa i aktivnosti, kao u originalu?
3. Vlastite ikone: je li 40 dovoljno ili crtati još?
4. Firefox, Safari i pravi telefon: ko testira?
5. Pravi sadržaj zdesna nalijevo: instalirati arapski jezički paket lokalno?
6. Alat za prenos: postoji li prava Edumy stranica ili backup za probu?
7. Prozor za prijavu s OAuth/SSO: je li neki pružalac planiran?
8. ZAP protiv testnog servera: postoji li adresa za `STAGING_URL`?
9. Brisanje grane `fix/local-review-findings`.
10. Prvo izdanje: kada i s kojim brojem.

## Šta svaki računar ima samo za sebe

- Lokalne Moodle stranice za poređenje (original i Educa), baze i pomoćne skripte su izvan repozitorija. Na računaru A su u `C:\Projekti\PROJEKTRA\educa-lokal`. Računar B ima svoje.
- Originalni kupljeni paket nikad ne ide u git; njegove slike se nikud ne šalju.
