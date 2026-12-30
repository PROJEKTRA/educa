# Izmjene

## 0.4.8

Izdanje teme Educa i njenih dodataka. Podržani su Moodle 4.5, 5.0, 5.1, 5.2 i 5.3, na PostgreSQL-u i MariaDB-u.

### Šta paket sadrži

- Tema `theme_educa` (na temelju Boosta): šest regija za blokove, četiri demo početne stranice, zaglavlja i podnožja po izboru, tamni način (na Moodleu 4.5 do 5.2 izborno), vlastitih 40 ikona, radni prostor za kontrolnu ploču, "Moje kurseve", profil, stranice kursa i aktivnosti.
- 122 bloka `block_educa_*` za početne i ostale stranice. Novi blok se otvara s primjerom sadržaja.
- Uređivač uživo: postavke bloka i pregled jedan uz drugi; tekst, boje i margine se vide čim se promijene; poništavanje i ponavljanje; pregled u širini računara, tableta i telefona; izbor "Blokovi ove stranice" vodi od bloka do bloka.
- Biblioteka blokova: lista "Dodaj blok" s pretragom i slikom bloka (104 od 122 bloka imaju sliku).
- `local_educacore`: zajednička osnova blokova, ogledni sadržaj (dugmad u administraciji ili `cli/demo.php`), alat za prenos postavki s teme Edumy.
- `local_projektra_formbuilder`: forme za blokove, sa zaštitom po izboru administratora (Google reCAPTCHA v2, hCaptcha ili Cloudflare Turnstile).
- Izborne postavke, isključene dok se ne izaberu: prelazi između stranica, raniji dohvat stranica, strukturirani podaci i opis za dijeljenje veza, bočna kolona na širokim ekranima, prozor za prijavu.

### Poznata ograničenja

- Osamnaest blokova u biblioteci nema sliku, jer posjetiocu testnog sajta ne prikazuju ništa (npr. "Moji kursevi", značke, blog, forma); njihova kartica pokazuje obris bloka.
- Uređivač uživo prikazuje jedan blok, ne cijelu stranicu.
- Safari nije u automatskim testovima. Edge ne provjerava telefonsku širinu, jer njegov prozor ne može biti uži od oko 500 px.
- Na širini od 477 px s vidljivom trakom za pomjeranje gornja traka administratora na stranici kursa je 2 px preširoka (viđeno samo u Edgeu u automatskom testu).
- Opcije pristupačnosti i `llms.txt` nisu izgrađeni; čekaju odluku naručioca.

Šta je testirano, s kojim rezultatom, i šta nije testirano: `docs/qa/QA-IZVJESTAJ-0.4.8.md`.
