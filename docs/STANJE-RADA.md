# Stanje rada

Jedini zajednički zapis o tome gdje je rad stao i kuda ide. Svaka sesija, na bilo kojem računaru, čita ga na početku s `origin/main` i dopunjava na kraju svakog završenog zadatka, u istom pull requestu kao i sam rad. Šta je testirano stoji u `docs/qa/QA-IZVJESTAJ-razvoj.md`, poređenje s originalom u `docs/analysis/POREDJENJE-edumy-educa.md`; ovdje se to ne ponavlja.

Zadnja izmjena: 26. 12. 2026.

## Smjer

Cilj iz `PRODUCT.md`: sve funkcije originala postoje, identične ili bolje, rade na podržanim verzijama Moodlea, a dizajn je vlastiti i ljepši od originalnog.

Lista funkcija koje su originalu nedostajale je urađena. Zato je smjer sada jedan: **dovesti postojeće do prvog izdanja**, ovim redom:

1. Spojiti otvoreni rad (tabela "Otvoreni rad").
2. Isprobati pakete na testnoj stranici naručioca (Moodle 4.5) i popraviti što se nađe.
3. Pregledati okom ono što je u QA izvještaju pod "Nije testirano", a može se pregledati lokalno.
4. Riješiti otvorene odluke naručioca (lista dolje).
5. QA izvještaj bez otvorenog kritičnog, visokog ili srednjeg nalaza, puna matrica na commitu izdanja, pa izdanje na izričit zahtjev.

Nove funkcije se ne počinju dok ih naručilac ne naruči. Ko dobije takav zahtjev, prvo ga upiše u "Otvoreni rad", da ga druga sesija vidi.

## Pravila za svaku sesiju

1. Na početku: `git fetch --prune`, `git status -sb`, pročitati ovaj fajl s `origin/main`. Isto stoji u fajlu s pravilima u korijenu repozitorija, koji svaka sesija učita sama.
2. Postoji jedan red rada, ovaj fajl. Prije uzimanja stavke pogledati i `gh pr list` i nove grane na GitHubu (`git branch -r`): upis na tuđoj grani se u `main` ne vidi. Sesija uzima prvu slobodnu stavku iz "Smjera" ili ono što naručilac traži, upisuje se u "Otvoreni rad" (grana i fajlovi), taj upis odmah pusha i odmah otvara pull request kao nacrt (draft). Otvoren nacrt je znak da je stavka zauzeta; ko zatekne tuđi nacrt za istu stavku, svoju granu ostavlja i uzima sljedeću.
3. Fajlove koje druga grana ima u tabeli ne dirati dok ta grana nije spojena.
4. Rad uvijek na novoj grani od `origin/main`. Nikad direktno na `main`, nikad `--force`.
5. Svaka popravka ima test koji prije pada, a poslije prolazi. Nalaz ide u QA izvještaj.
6. Na kraju: ažurirati ovaj fajl, pushati, otvoriti pull request. Spajanje, tag, izdanje i deployment samo na izričit zahtjev naručioca.
7. Tek što je u `main`, postoji za sve sesije. Lokalne bilješke jedne sesije druga ne vidi.
8. Nigdje se ne spominju AI alati ni redovi o koautoru. Iz originalnog paketa se ništa ne kopira.

## Stanje `main`

- Sadrži: ovaj zapis, ogledni sadržaj (`cli/demo.php --content`), temu, 122 bloka, četiri demo početne stranice, efekte, uređivač uživo, radni prostor za kontrolnu ploču, "Moje kurseve" i profil, vlastitih 40 ikona, alat za prenos s Edumyja, ZAP i CodeQL u punom CI-ju, popravke iz lokalnog pregleda (nalazi 97 do 104).
- Podržano: Moodle 4.5, 5.0, 5.1, 5.2 i 5.3; testirano na PostgreSQL i MariaDB.
- Zadnja zelena puna matrica: run `51958810067`, na sadržaju koji je spojen pull requestom 4. Tačan commit i brojevi su u prvom redu QA izvještaja.
- Prvo izdanje ne postoji. Nema taga, releasea ni deploymenta.

## Otvoreni rad

Jedna linija razvoja je `main`. Sve što je ovdje navedeno ulazi u `main` pull requestom; drugih dugotrajnih grana nema.

| Grana | Šta | Fajlovi | Stanje |
|---|---|---|---|
| `feat/demo-content-button` | dugmad u administraciji za postavljanje i uklanjanje oglednog sadržaja, bez komandne linije (stavka 1 iz reda rada) | `local/educacore/demo.php`, `local/educacore/lang/*/local_educacore.php`, `local/educacore/tests/behat/demo_content.feature`, `local/educacore/version.php` | urađeno, pull request otvoren; isprobano u Chromeu na lokalnom Moodleu 4.5 |
| `feat/workspace-course-pages` | radni prostor i na stranicama kursa i aktivnosti, isključen dok se ne izabere | `theme/educa/config.php`, `lib.php`, `settings.php`, `version.php`, `scss/educa/extras.scss`, `scss/educa/pages.scss`, `lang/*/theme_educa.php`, `tests/theme_test.php`, `tests/behat/*` | pushano, puna matrica u toku; pull request otvara sesija koja radi |

## Red rada (naručeno, još nije započeto)

Uzima se odozgo. Ko uzme stavku, premjesti je u "Otvoreni rad" s granom i fajlovima i taj upis odmah pusha.

1. Ogledni sadržaj bez komandne linije: u radu, vidi "Otvoreni rad". Poslije spajanja ponovo napraviti pakete u `dist/` iz `main`.
2. **Tamni način na svim podržanim verzijama.** Danas postoji samo na Moodleu 5.3; naručeno je i za 4.5 do 5.2. Nova funkcija, mora biti izborna. Dira `theme/educa` (SCSS, `lib.php`, `settings.php`), zato tek kad `feat/workspace-course-pages` bude spojen.
3. **Lijeva regija za blokove.** Original ima regiju `left`, Educa je nema (ostalih pet ima). Čeka odluku naručioca.

## Testna stranica naručioca (stanje 26. 12. 2026.)

Moodle 4.5 s Educom 0.4.7 i svih 125 dodataka. Podešeno kroz preglednik, pod prijavom naručioca:

- Početna stranica "Akademija" (9 blokova) sa zaglavljem i podnožjem teme; 4 kategorije i 12 kurseva `DEMO-01` do `DEMO-12`, napravljeni Moodleovim učitavanjem kurseva iz CSV-a, bez slika i bez predavača (zato stavka 1 u redu rada).
- Uključeno: svih pet efekata, animacija dugmeta "flow", radni prostor na kontrolnoj ploči i profilu, prozor za prijavu, dugme za povratak na vrh, kategorija i datum na stranici kursa, broj polaznika i datum izmjene na karticama.
- Na istom serveru je i tema druge firme. Zbog nje adresa stranice s postavkama Educe preusmjerava drugdje; postavke Educe se tamo mijenjaju preko pretrage postavki u administraciji. Uzrok nije istraživan, ta tema nije dio ovog projekta i ne dira se.
- Pregledano: početna stranica, kontrolna ploča, stranica kategorije, način uređivanja (ručke za prevlačenje blokova postoje, pet regija su odredišta). Nije pregledano: prozor za prijavu kao posjetilac, uređivač uživo, stranica kursa, profil, telefon, samo prevlačenje mišem.

## Paketi za instalaciju

Paketi napravljeni 26. 12. 2026. sadrže i kod s grane `feat/demo-content` prije spajanja; poslije spajanja se prave iznova. Prave se iz `main` u folder `dist/` (nije u gitu), po uzoru na raspored originala:

- `Existing Installations/Moodle 4.5 and 5.0/` i `Existing Installations/Moodle 5.1, 5.2 and 5.3/public/`: folderi `theme`, `local` i `blocks`, raspakovani, za kopiranje u Moodle. Nastaju s `git archive origin/main plugins`.
- `Demo Installation/Moodle 4.5/`: `demo_files.zip` (Moodle 4.5 s Educom, bez `config.php`), `educa_demo.sql` (MariaDB ili MySQL) i `moodledata.zip`. Nastaje iz čiste lokalne instalacije Moodlea 4.5: instalirati Educu, pokrenuti `cli/demo.php --content --page=academy`, očistiti sesije, dnevnike, poruke i lozinku administratora, pa izvesti bazu. Na ciljnoj stranici se poslije uvoza pokreću `admin/tool/replace` za adresu, `cli/demo.php --page=...` i `reset_password`.
- `scripts/package-plugins.sh` pravi i po jedan zip za svaki dodatak.

Demo paket je isproban na drugoj lokalnoj stranici s drugom adresom (Moodle 4.5, MariaDB, PHP 8.1, Chrome). Na MySQL-u i na pravom serveru nije.

## Historija je prepisana 26. 12. 2026.

Iz prvih 25 commita uklonjen je red o koautoru. Svi brojevi commita su se promijenili.

- Checkout sa starim brojevima mora prije sljedećeg commita uraditi `git fetch --prune` i postaviti grane na stanje s GitHuba, ili se klonirati iznova. Znak: `git status -sb` pokazuje granu oko 200 commita ispred i iza istovremeno.
- Grana sa stare historije se ne pusha i ne spaja. Takva je `fix/local-review-findings`; njen rad je već u `main` preko `fix/local-review`.

## Grane na GitHubu

- Spojene u `main`, mogu se obrisati kad naručilac kaže: `feat/fork-foundation`, `ci/dast-und-codeql`, `docs/poredjenje-iste-postavke`, `fix/korisnicki-meni-na-telefonu`, `merge/uporedba-u-fork-foundation`.
- `check/*` (šest grana): dokazi da testovi padaju bez popravke. Ne spajaju se.
- `fix/local-review-findings`: stara historija, ne spajati.

## Otvorene odluke naručioca

1. Tamni način pregledati okom: lokalna stranica za pregled je Moodle 5.2, tamni način postoji od 5.3.
2. Vlastite ikone: je li 40 dovoljno ili crtati još?
3. Firefox, Safari i pravi telefon: ko testira?
4. Pravi sadržaj zdesna nalijevo: instalirati arapski jezički paket lokalno?
5. Alat za prenos: postoji li prava Edumy stranica ili backup za probu?
6. Prozor za prijavu s OAuth/SSO: je li neki pružalac planiran?
7. ZAP protiv testnog servera: adresa za `STAGING_URL`.
8. Brisanje spojenih grana i grane `fix/local-review-findings`.
9. Prvo izdanje: kada i s kojim brojem.

## Šta svaki računar ima samo za sebe

- Lokalne Moodle stranice (original i Educa), baze, pomoćne skripte i napravljeni paketi su izvan repozitorija. Svaki računar ima svoje.
- Testna stranica naručioca: adresu i prijavu daje naručilac; sesija na njoj radi samo kad je on prijavi u pregledniku.
- Originalni kupljeni paket nikad ne ide u git; njegove slike se nikud ne šalju.
