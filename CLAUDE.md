# Educa: pravila rada u ovom repozitoriju

Ovaj fajl čita svaka sesija, na svakom računaru, čim otvori repozitorij.

## Prije bilo kakvog rada

1. `git fetch --prune`, zatim `git status -sb`.
2. Pročitati zajednički zapis s glavne grane: `git show origin/main:docs/STANJE-RADA.md`.
3. Raditi po njemu. Tamo su smjer, red rada, otvoreni rad po granama, pravila i otvorene odluke naručioca.

## Jedna linija razvoja

- Jedina linija je `main`. Rad se radi na kratkoj grani od `origin/main` i vraća se u `main` pull requestom.
- Prije početka: pogledati `gh pr list` i `git branch -r`, da stavku nije već uzela druga sesija. Zatim upisati granu i fajlove u tabelu "Otvoreni rad" u `docs/STANJE-RADA.md`, taj upis odmah pushati i odmah otvoriti pull request kao nacrt. Otvoren nacrt znači da je stavka zauzeta.
- Fajlove koje druga grana ima u toj tabeli ne dirati dok ta grana nije spojena.
- Na kraju zadatka: dopuniti `docs/STANJE-RADA.md` u istom pull requestu kao i rad.
- Što nije u `main`, druga sesija ne vidi. Lokalne bilješke nisu zajedničko stanje.
- Nikad commit direktno na `main`, nikad `--force`. Spajanje, tag, izdanje i deployment samo na izričit zahtjev naručioca.

## Gdje je šta

- Cilj proizvoda: `PRODUCT.md`.
- Šta je testirano, nalazi i šta nije testirano: `docs/qa/QA-IZVJESTAJ-razvoj.md`.
- Poređenje s originalom: `docs/analysis/POREDJENJE-edumy-educa.md`.
- Kako se testira: `TESTING.md`.

## Što se nikad ne radi

- Originalni kupljeni paket ne ide u git i iz njega se ništa ne kopira; njegove slike se nikud ne šalju.
- U kodu, komentarima, commitima, pull requestima i dokumentima ne spominju se AI alati ni redovi o koautoru.
- Lozinke, ključevi, tokeni i `.env` fajlovi se ne commitaju.
