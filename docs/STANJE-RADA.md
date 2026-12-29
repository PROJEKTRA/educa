# Stanje rada

Jedini zajednički zapis o tome gdje je rad stao i kuda ide. Svaka sesija, na bilo kojem računaru, čita ga na početku s `origin/main` i dopunjava na kraju svakog završenog zadatka, u istom pull requestu kao i sam rad. Šta je testirano stoji u `docs/qa/QA-IZVJESTAJ-razvoj.md`, poređenje s originalom u `docs/analysis/POREDJENJE-edumy-educa.md`; ovdje se to ne ponavlja.

Zadnja izmjena: 29. 12. 2026.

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

- Sadrži: ovaj zapis, ogledni sadržaj (dugmad u administraciji ili `cli/demo.php --content`), temu sa šest regija za blokove (i lijevom, kao u originalu), 122 bloka, četiri demo početne stranice, efekte, uređivač uživo, radni prostor za kontrolnu ploču, "Moje kurseve", profil, stranice kursa i aktivnosti, tamni način na svim verzijama (na 4.5 do 5.2 izborno), vlastitih 40 ikona, alat za prenos s Edumyja, ZAP i CodeQL u punom CI-ju, popravke iz lokalnog pregleda (nalazi 97 do 115).
- Podržano: Moodle 4.5, 5.0, 5.1, 5.2 i 5.3; testirano na PostgreSQL i MariaDB.
- Zadnja zelena puna matrica: run `52279630770` na `main` (`aca2f5d`, sadrži pull requestove 9 do 12). Poslije toga su se mijenjali samo dokumenti i jedan korak u testu (nalaz 104); puna matrica s tim korakom je zelena, run `52288702661` (`faf3f4f`). Puni run na `main` (`e6ad515`, `51981432805`) pao je samo na Moodleu 4.5 na jednom scenariju; to je bila greška u testu (nalaz 111), popravljena u pull requestu 9 i 11.
- Prvo izdanje ne postoji. Nema taga, releasea ni deploymenta.

## Otvoreni rad

Jedna linija razvoja je `main`. Sve što je ovdje navedeno ulazi u `main` pull requestom; drugih dugotrajnih grana nema.

| Grana | Šta | Fajlovi | Stanje |
|---|---|---|---|
| `feature/edumy-parity-review` | Potpuni pregled funkcija Edumyja i Educe (stavka 4 iz reda rada; naručilac je 28. 12. 2026. tražio da počne): ponovljeno poređenje na sadašnjem `main`, spisak onoga što nedostaje, pa gradnja toga s testom | `docs/analysis/POREDJENJE-edumy-educa.md`, `docs/qa/QA-IZVJESTAJ-razvoj.md`; tema: `lib.php`, `settings.php`, `version.php`, `classes/output/core/course_renderer.php`, `classes/output/core_blog_renderer.php`, `javascript/blocks.js`, `scss/educa/blocks.scss`, `scss/educa/extras.scss`, `lang`, `tests`; blokovi `educa_faqs`, `educa_gallery`, `educa_simple_counters`, `educa_parallax_counters`, `educa_live_counters`, `educa_course_categories`, `educa_course_categories_4`, `educa_featured_event`; `local/educacore`: `classes/block/courses_block.php`, `tests/cards_test.php`, `demo/`, `classes/migration/edumy.php`, `classes/block/items_block.php`, `lang`, `tests/migration_test.php` | nacrt: šesti prolaz poređenja upisan, osam funkcija napravljeno (brojači koji odbrojavaju, stupci galerije, otvoreno pitanje, slike kategorija, raspored istaknutog događaja, radni prostor kursa samo za upisane, brojači u sredini, kartice kategorija na listi kurseva) i jedna nova: fotografije iz paketa gdje slika nedostaje (postavka `stockphotos`). Poređenje 31 para stranica nije ponovljeno: lokalna Educa više nema prenesene demo stranice originala. Otvoreno i potvrđeno: bočna kolona. Od 29. 12. 2026. grana drži i `plugins/local/projektra_formbuilder` (provjera vanjskog servisa na formama). Novi testovi još nisu prošli CI |
| nema | tamni način (pull request 9), lijeva regija (10), popravka testa (11), ikone demo stranice (12), zapis o paketima (13) i provjera teksta na bijelim slikama (14) su spojeni | | |

## Red rada (naručeno, još nije započeto)

Uzima se odozgo. Prije uzimanja pogledati `gh pr list` i `git branch -r`; ko uzme stavku, upiše je u "Otvoreni rad" i odmah otvori nacrt pull requesta.

Naručilac je 28. 12. 2026. na testnoj stranici (Moodle 4.5) tražio tri stvari. Nijedna nije započeta, koda nema ni na jednoj grani. Mjerilo naručioca: "state of the art" tema.

1. **Podvlačenje u glavnom meniju.** Stavke u gornjoj traci ("Startseite", "Mehr") su podvučene, a aktivna stavka uz to ima i bijelu crtu ispod sebe, dakle dvije oznake odjednom. Naručilac pita je li podvlačenje najbolji način. Prijedlog: u glavnom meniju bez podvlačenja; aktivna stavka se označava crtom (i `aria-current`), podvlačenje samo na prelazak mišem i fokus; podvlačenje ostaje za veze u tekstu. Uzrok podvlačenja nije nađen; pravila glavnog menija su u `theme/educa/scss/educa/frame.scss` (od reda 27), pravilo za veze u tekstu u `design.scss` (red 120) i ono izuzima `.nav-link`. Provjeriti na Moodleu 4.5, gdje je viđeno, i na 5.x.
2. **Padajući meni "Mehr".** Izgleda neuredno: stavke su predaleko jedna od druge, uvlaka je neujednačena (kvačica aktivne stavke pomjera tekst), ispod zadnje stavke je prazan prostor. Treba ga oblikovati kao ostale menije teme. Uz popravku ide scenarij koji mjeri razmake.
3. **Opcije pristupačnosti.** Nova funkcija, mora biti izborna (isključena dok se ne izabere). Naručilac nije naveo sadržaj; prijedlog: meni u gornjoj traci s veličinom teksta, jačim kontrastom, podvlačenjem svih veza, manje pokreta i čitljivijim pismom, zapamćeno po korisniku (posjetiocu u pregledniku). Prije gradnje potvrditi s naručiocem koje opcije želi.

4. **Potpuni pregled funkcija Edumyja i Educe** (naručeno 26. 12. 2026.; započet 28. 12. 2026. na grani `feature/edumy-parity-review`: šesti prolaz u `docs/analysis/POREDJENJE-edumy-educa.md` nabraja šta je urađeno, šta i dalje nedostaje i koja imena postavki još treba pogledati; prvo sljedeće je slika kategorije u blokovima kategorija): graditelj stranica, prevlačenje, regije za blokove, alat za prenos, tamni način i ostalo; zatim odluka naručioca šta se mijenja, osmišljava iznova, dodaje ili redizajnira. Cilj je premium utisak, ne kopija.

5. **Plan poboljšanja iz poređenja** (naručeno 29. 12. 2026.; mjerilo naručioca: optimizirano, "state of the art", dizajnerski jezik za 2027. i dalje, spremno za doba AI-ja). Radi se odozgo, na grani `feature/edumy-parity-review` dok nije spojena, jer drži iste fajlove teme. Sve novo je progresivno poboljšanje bez novih zavisnosti: preglednik koji nešto ne podržava dobija sadašnji izgled. Svaka stavka ima test koji prije pada, a poslije prolazi.

   A. Završiti otvoreno
   1. Podvlačenje u glavnom meniju (stavka 1 gore). **Urađeno 29. 12. 2026.** Uzrok je bila sama tema: pravilo obojene gornje trake (`theme_educa_header_scss` u `lib.php`) i pravilo zaglavlja s tamnim redom (`frame.scss`) podvlačili su i stavku otvorene stranice, koja već ima crtu. Sada otvorena stranica ima samo crtu, a podvlačenje ostaje za prelazak mišem.
   2. Padajući meni "Više" (stavka 2 gore). **Urađeno 29. 12. 2026.** Uzrok: pravilo koje stavkama trake daje visinu trake (84 px) važilo je i za stavke u padajućem meniju. Sada imaju vlastitu visinu (32 px), bez praznine ispod zadnje. Kvačica otvorene stranice na Moodleu 5.2 ne pomjera tekst; na 4.5, gdje je to viđeno, nije pregledano.
   3. Imena postavki originala koja još nisu bila pogledana. **Urađeno 29. 12. 2026.**: tabela u `docs/analysis/POREDJENJE-edumy-educa.md` ("Imena postavki koja još treba pogledati"). Jedna stvarna razlika je izgrađena (broj pregleda profila u `users_slider_round`); četiri imena u originalu ne rade ništa, tri su namjerne razlike.
   4. Fotografije iz paketa: tamni način, zdesna nalijevo, blokovi na telefonu i ostala tri rasporeda stranice za prijavu. **Pregledano 29. 12. 2026.** lokalno, bez nalaza; šta je mjereno, a šta gledano okom, stoji u QA izvještaju.

   B. Dizajnerski jezik
   5. Prelazi između stranica (View Transitions između dokumenata), isključeni uz "manje pokreta". **Urađeno 29. 12. 2026.**: postavka teme `pagetransitions` (isključena dok se ne izabere), gornja traka pri prelazu stoji.
   6. Kartice koje se prilagođavaju širini svoje regije (container queries), počevši od kartice kursa i blog kartice. **Urađeno 29. 12. 2026.** za blokove kurseva i bloga: u regiji užoj od 21 rem kartice se zbijaju (razmaci, naslov, oznake). Ostale vrste kartica (događaji, korisnici, kategorije) još mjere prozor. **Dopuna 29. 12. 2026.:** isto pravilo sada važi i za blokove kategorija, korisnika i liste događaja (manji razmaci, niže kartice kategorija, manje ime korisnika). Klizači već mjere vlastitu širinu (širina kartice u postocima trake); blokovi stranice jednog događaja i dalje mjere prozor i nisu mijenjani.
   7. Tipografija: uravnoteženi prelomi naslova (`text-wrap`), tečne veličine naslova gdje još nisu. **Urađeno 29. 12. 2026.**: naslovi i podnaslovi se lome u redove ujednačene dužine, pasusi blokova ne završavaju jednom riječju, naslov bloka u običnoj regiji je na telefonu manji (1,5 do 1,75 rem).
   8. Načini jačeg kontrasta i nametnutih boja (`prefers-contrast`, `forced-colors`). **Urađeno 29. 12. 2026.**: uz traženi jači kontrast linije i tekst su jači u oba načina boja; uz nametnute boje otvorena stranica ostaje jedina s crtom u glavnom meniju. Ostatak teme u nametnutim bojama pogledan je samo na listi kurseva.
   9. Brzina. **Urađeno 29. 12. 2026.**: postavka `prefetch` (isključena dok se ne izabere) dohvata stranicu čim posjetilac nacilja njenu poveznicu; poveznice koje nešto mijenjaju su izuzete. Odgođeno crtanje blokova (`content-visibility`) je izmjereno i **nije izgrađeno**: na naslovnici s 8 blokova skratilo je raspoređivanje za oko 10 do 15 % (oko 200 na oko 170 ms, uz veliko rasipanje mjerenja), a pravilo odsijeca sve što blok crta preko svog ruba (sjene kartica, valovi).

   C. Spremno za AI
   10. Strukturirani podaci (JSON-LD, schema.org) i 11. opis i slika za dijeljenje veza (Open Graph). **Urađeno 29. 12. 2026.** kao jedna postavka `pagemeta` (isključena dok se ne izabere): sajt i organizacija na naslovnoj, kurs na stranicama vidljivog kursa, javna blog objava, putanja stranice. **Još nije urađeno:** česta pitanja (`FAQPage`) i događaji (`Event`), jer ih crtaju blokovi, a ne tema. **Dopuna 29. 12. 2026.:** blok čestih pitanja opisuje svoja pitanja s odgovorom (`FAQPage`), a oba bloka liste događaja opisuju događaje sajta iz kalendara (`Event` s nazivom, početkom i vezom), uz istu postavku `pagemeta`. Od 29. 12. 2026. opisuju se i ručno upisani događaji liste, istaknuti događaj (`educa_featured_event`: naziv, početak, kraj, mjesto, opis, veza) i klizač događaja (`educa_event_slider`); događaj bez datuma se ne opisuje. Blokovi stranice jednog događaja (`educa_event_body`, `_contact`, `_details`) se ne opisuju. Dva bloka liste događaja na istoj stranici opisuju iste događaje dvaput.
   12. Moodleove vlastite AI funkcije. **Djelimično urađeno 29. 12. 2026.**: ladica AI pomoćnika na stranici aktivnosti je počinjala 60 px od vrha (iza gornje trake teme) i imala svijetlu podlogu i u tamnom načinu; sada počinje ispod trake i nosi boje načina. **Nije pregledano:** odgovor pomoćnika (lokalno nema pravog pružaoca), AI dugmad u uređivaču teksta, Moodle 4.5 do 5.1 i 5.3. **Dopuna 29. 12. 2026.:** AI dugme u uređivaču teksta i prozor s pravilima korištenja pregledani su u svijetlom i tamnom načinu; prozor prati način boja. Traka uređivača ostaje svijetla i u tamnom načinu, kao cijeli Moodleov uređivač, a ne samo AI dugme; to nije mijenjano. Prozor za sam AI zahtjev i odgovor nisu viđeni.

   D. Čeka odluku naručioca (ne gradi se prije odgovora)
   - Zaštita formi od neželjenih poruka. **Odlučeno i urađeno 29. 12. 2026.** (naručilac: reCAPTCHA ili druga provjera po izboru administratora, za forme i za cijeli sajt): u `local_projektra_formbuilder` administrator bira Google reCAPTCHA v2, hCaptcha ili Cloudflare Turnstile i upisuje ključeve (Administracija, Dodaci, Lokalni dodaci, "PROJEKTRA forme: zaštita"). Važi za forme u blokovima, a uz drugu postavku i za Moodleove forme registracije i zaboravljene lozinke. Prijavljen korisnik se ne pita. Skripta servisa se dohvata tek kad posjetilac dotakne formu. Bez izbora ostaju skriveno polje zamke i ograničenje po satu, koji su postojali i prije. **Dopuna 29. 12. 2026.** (naručilac: zamijeniti Moodleovu reCAPTCHA i naći provjere usklađene s GDPR-om): izbor sada ima i vlastitu provjeru sajta (preglednik radi kratak račun; bez vanjskog servisa, kolačića, ključeva i zagonetke), Friendly Captcha i CaptchaFox (oba iz Njemačke). Treća postavka "I pri prijavi, umjesto Moodleove reCAPTCHA provjere" stavlja izabranu provjeru u svaku formu za prijavu (stranica za prijavu bilo koje teme, prozor za prijavu Educe, blok prijave) i provjerava je prije lozinke; Moodleova reCAPTCHA se za taj zahtjev sakrije od Moodlea (prijava, zaboravljena lozinka, registracija), a njene postavke ostaju sačuvane. Nije obuhvaćeno: prijava mobilne aplikacije, web servisa i jedinstvena prijava. Izlaz u nuždi: `$CFG->forced_plugin_settings['local_projektra_formbuilder']['captchalogin'] = 0;` u `config.php`. Pregledani, a neugrađeni servisi: Captcha.eu, TrustCaptcha, Prosopo, ALTCHA, Private Captcha (drugačija provjera na serveru; ugraditi tek na zahtjev).
   - Bočna kolona. **Odlučeno i urađeno 29. 12. 2026.** (naručilac: stalno vidljiva kolona na širokim ekranima, ladica na malim i unutar kursa, kao postavka koja je u početku isključena): postavka teme `sidecolumn` ("Blokovi sa strane kao otvorena kolona na širokim ekranima"). Od 1200 px ladica blokova je otvorena već pri crtanju stranice na listi kurseva, kategoriji, pretrazi, informacijama o kursu (i stranici upisa), blogu i kalendaru; otvara se onako kako je Moodle otvara korisniku koji ju je ostavio otvorenu, pa dugme, tastatura i čitači ekrana rade kao i inače, a korisniku se ništa ne čuva. Ispod 1200 px i unutar kursa ostaje ladica. Posjetilac kolonu može zatvoriti na stranici.
   - Opcije pristupačnosti (stavka 3 gore): koje opcije.
   - `llms.txt` (sažetak sajta za AI alate): šta sajt otkriva AI alatima odlučuje naručilac.
   - Ponovni uvoz demoa originala u lokalnu Educu za poređenje svih 31 stranica (briše sadašnji probni sajt).

Naručilac je uz to naveo zbirku alata `https://github.com/topics/reverse-engineer-anything` "ako zatreba". Nije korištena. Za originalni kupljeni paket i dalje važi: ponašanje se smije gledati, ništa se ne kopira.

## Testna stranica naručioca (stanje 28. 12. 2026.)

Moodle 4.5 s kodom iz `main` (`7ffe08c`, verzija teme `2026123009`); fajlove je kopirao naručilac. Podešeno kroz preglednik, pod prijavom naručioca:

- Ogledni sadržaj dodan dugmetom u administraciji: 4 kategorije, 12 kurseva sa slikama, 3 predavača, 6 polaznika. Dvanaest ranije ručno napravljenih kurseva bez slika je prije toga obrisano. Početna stranica "Akademija" (9 blokova) postavljena iznova.
- Uključeno: svih pet efekata, animacija dugmeta "flow", radni prostor na kontrolnoj ploči, profilu i stranicama kursa, tamni način ("svijetlo dok neko ne izabere", prekidač u gornjoj traci), prozor za prijavu, dugme za povratak na vrh, kategorija i datum na stranici kursa, broj polaznika i datum izmjene na karticama.
- Postavke Educe se tamo mijenjaju preko pretrage postavki u administraciji; ranije je adresa stranice s postavkama preusmjeravala drugdje zbog teme druge firme na istom serveru. Ta tema nije dio ovog projekta i ne dira se.
- Pregledano 28. 12.: početna stranica, stranica kategorije (slike, predavač, broj polaznika), stranica kursa s menijem radnog prostora; bez prelijevanja i bez grešaka skripti. Nije pregledano: tamni način okom, lijeva regija s blokom, prozor za prijavu kao posjetilac, uređivač uživo, profil, telefon, samo prevlačenje mišem.

## Paketi za instalaciju

Zadnji paketi su napravljeni 28. 12. 2026. iz `main` (`aca2f5d` na jednom računaru, `7ffe08c` na drugom; razlika je samo u jednom fajlu testa). Poslije svake promjene koda u `main` prave se iznova. Prave se iz `main` u folder `dist/` (nije u gitu), po uzoru na raspored originala:

- `Existing Installations/Moodle 4.5 and 5.0/` i `Existing Installations/Moodle 5.1, 5.2 and 5.3/public/`: folderi `theme`, `local` i `blocks`, raspakovani, za kopiranje u Moodle. Nastaju s `git archive origin/main plugins`.
- `Demo Installation/Moodle 4.5/`: `demo_files.zip` (Moodle 4.5 s Educom, bez `config.php`), `educa_demo.sql` (MariaDB ili MySQL) i `moodledata.zip`. Nastaje iz čiste lokalne instalacije Moodlea 4.5: instalirati Educu, pokrenuti `cli/demo.php --content --page=academy`, očistiti sesije, dnevnike, poruke i lozinku administratora, pa izvesti bazu. Iz baze se brišu i oznaka stranice (`siteidentifier`), tajna za izvoz kalendara (`calendar_exportsalt`) i putanja `geoip2file`, da ih kopije ne dijele. Na ciljnoj stranici se poslije uvoza pokreću `admin/tool/replace` za adresu, `cfg.php --name=calendar_exportsalt --set=<slučajan tekst>`, `cli/demo.php --page=...` i `reset_password`.
- `scripts/package-plugins.sh` pravi i po jedan zip za svaki dodatak.

Demo paket od 28. 12. 2026. je po ovim koracima instaliran u praznu bazu s drugom adresom (Moodle 4.5, MariaDB, PHP 8.4, Chrome) i pregledan kao posjetilac (1400 i 390 px) i kao administrator. PHP 8.4 je noviji od onoga što Moodle 4.5 zvanično podržava, pa je lokalno provjera okruženja prilagođena; u paketu je originalna. Na MySQL-u i na pravom serveru nije isproban. Pri prvoj prijavi administratora Moodle jednom traži da se potvrdi adresa za poruke bez odgovora.

## Historija je prepisana 26. 12. 2026.

Iz prvih 25 commita uklonjen je red o koautoru. Svi brojevi commita su se promijenili.

- Checkout sa starim brojevima mora prije sljedećeg commita uraditi `git fetch --prune` i postaviti grane na stanje s GitHuba, ili se klonirati iznova. Znak: `git status -sb` pokazuje granu oko 200 commita ispred i iza istovremeno.
- Grana sa stare historije se ne pusha i ne spaja.

## Grane na GitHubu

- `main` je jedina trajna grana. Uz nju postoje samo grane otvorenog rada iz tabele gore.
- Spojene grane i grana sa stare historije (`fix/local-review-findings`) obrisane su 26. 12. 2026. na zahtjev naručioca; sav njihov sadržaj je u `main`. Grana pull requesta se briše čim je spojen.
- `check/*` (šest grana): dokazi da testovi padaju bez popravke. Ne spajaju se i ostaju dok naručilac ne kaže drugačije.

## Otvorene odluke naručioca

1. Tamni način: pregledan je okom na 4.5, 5.2 i 5.3. Hoće li na testnoj stranici naručioca biti uključen i s kojim početnim izborom?
2. Vlastite ikone: je li 40 dovoljno ili crtati još?
3. Firefox, Safari i pravi telefon: ko testira?
4. Pravi sadržaj zdesna nalijevo: instalirati arapski jezički paket lokalno?
5. Alat za prenos: postoji li prava Edumy stranica ili backup za probu?
6. Prozor za prijavu s OAuth/SSO: je li neki pružalac planiran?
7. ZAP protiv testnog servera: adresa za `STAGING_URL`.
8. Grane `check/*`: zadržati kao dokaz ili obrisati?
9. Prvo izdanje: kada i s kojim brojem.

## Šta svaki računar ima samo za sebe

- Lokalne Moodle stranice (original i Educa), baze, pomoćne skripte i napravljeni paketi su izvan repozitorija. Svaki računar ima svoje.
- Testna stranica naručioca: adresu i prijavu daje naručilac; sesija na njoj radi samo kad je on prijavi u pregledniku.
- Originalni kupljeni paket nikad ne ide u git; njegove slike se nikud ne šalju.
