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

1. Na početku: `git fetch --prune`, `git status -sb`, pročitati ovaj fajl s `origin/main`.
2. Postoji jedan red rada, ovaj fajl. Sesija uzima prvu slobodnu stavku iz "Smjera" ili ono što naručilac traži, i upisuje se u "Otvoreni rad" prije nego počne (grana i fajlovi); taj upis odmah pusha.
3. Fajlove koje druga grana ima u tabeli ne dirati dok ta grana nije spojena.
4. Rad uvijek na novoj grani od `origin/main`. Nikad direktno na `main`, nikad `--force`.
5. Svaka popravka ima test koji prije pada, a poslije prolazi. Nalaz ide u QA izvještaj.
6. Na kraju: ažurirati ovaj fajl, pushati, otvoriti pull request. Spajanje, tag, izdanje i deployment samo na izričit zahtjev naručioca.
7. Tek što je u `main`, postoji za sve sesije. Lokalne bilješke jedne sesije druga ne vidi.
8. Nigdje se ne spominju AI alati ni redovi o koautoru. Iz originalnog paketa se ništa ne kopira.

## Stanje `main`

- Sadrži: temu, 122 bloka, četiri demo početne stranice, efekte, uređivač uživo, radni prostor za kontrolnu ploču, "Moje kurseve" i profil, vlastitih 40 ikona, alat za prenos s Edumyja, ZAP i CodeQL u punom CI-ju, popravke iz lokalnog pregleda (nalazi 97 do 104).
- Podržano: Moodle 4.5, 5.0, 5.1, 5.2 i 5.3; testirano na PostgreSQL i MariaDB.
- Zadnja zelena puna matrica: run `51958810067`, na sadržaju koji je spojen pull requestom 4. Tačan commit i brojevi su u prvom redu QA izvještaja.
- Prvo izdanje ne postoji. Nema taga, releasea ni deploymenta.

## Otvoreni rad

| Grana | Šta | Fajlovi | Stanje |
|---|---|---|---|
| `docs/stanje-rada` | ovaj fajl | `docs/STANJE-RADA.md` | pull request 3 otvoren |
| `feat/demo-content` | ogledni sadržaj za demo stranicu: 4 kategorije, 12 kurseva sa slikama, 3 predavača, 6 polaznika koji se ne mogu prijaviti; `cli/demo.php --content` i `--remove-content` | `local/educacore/classes/demo/content.php`, `local/educacore/cli/demo.php`, `local/educacore/tests/demo_content_test.php`, `README.md` | pushano; testovi još nisu prošli CI |
| `feat/workspace-course-pages` | radni prostor i na stranicama kursa (druga sesija) | upisuje sesija koja radi | u radu |

## Paketi za instalaciju

Prave se iz `main` u folder `dist/` (nije u gitu), po uzoru na raspored originala:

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
