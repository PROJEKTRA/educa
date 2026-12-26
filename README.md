# Educa

Moodle theme by PROJEKTRA for Moodle 4.5, 5.0 and later. *Bosanski tekst je ispod.*

**Educa is a fork of the theme Edumy 4.0.4 (author: Cocoon).** What was taken over, under which licence, and what was not: [NOTICE.md](NOTICE.md).

## Status

In development; there is no release yet. What has been tested on which Moodle version, and what has not, is in the [QA report](docs/qa/QA-IZVJESTAJ-razvoj.md) (in Bosnian).

| Part | Content |
|---|---|
| `plugins/theme/educa` | Theme based on Boost: 15 headers, 10 footers, 4 login layouts, 6 blog styles, 3 course page styles, regions for blocks |
| `plugins/local/educacore` | Shared code of the blocks and four demo home pages (academy, school, company, health platform) |
| `plugins/local/projektra_formbuilder` | Forms for the block `form` (in place of the Form Builder of the original) |
| `plugins/blocks/educa_*` | 120 blocks: all 107 of the original and 13 new ones, see the [map](docs/migration-map.md) |
| `.github/workflows/` | Graded tests and security checks, see [TESTING.md](TESTING.md) |

The theme and all blocks speak English and Bosnian.

## Installation on a test site

The folders in `plugins/theme`, `plugins/local` and `plugins/blocks` go into the folders of the same name in Moodle (from 5.1 inside `public/`). `scripts/package-plugins.sh` makes the ZIP files, one for each plugin and one for all, in `dist/`.

A finished home page to start with: *Site administration > Appearance > Educa demo home page*. It can be removed there again. Sample categories, courses with pictures, teachers and learners (who cannot log in) come from the command line: `php local/educacore/cli/demo.php --content`, and go away with `--remove-content`.

## Documentation

- [PRODUCT.md](PRODUCT.md): what we make and under which limits
- [docs/analysis/](docs/analysis/): list of functions, origin and licences, compatibility

## Licence

PHP code and integrated HTML: GNU GPL v3 or later, see [LICENSE](LICENSE).

---

# Educa (bosanski)

Moodle tema kompanije PROJEKTRA za Moodle 4.5, 5.0 i novije.

**Educa je fork teme Edumy 4.0.4 (autor Cocoon).** Šta je preuzeto, pod kojom licencom i šta nije: [NOTICE.md](NOTICE.md).

## Stanje

U razvoju; izdanje još ne postoji. Šta je testirano na kojoj verziji Moodlea, a šta nije, piše u [QA izvještaju](docs/qa/QA-IZVJESTAJ-razvoj.md).

| Dio | Sadržaj |
|---|---|
| `plugins/theme/educa` | Tema na osnovi Boosta: 15 zaglavlja, 10 podnožja, 4 rasporeda prijave, 6 stilova bloga, 3 stila stranice kursa, regije za blokove |
| `plugins/local/educacore` | Zajednički kod blokova i četiri demo početne stranice (akademija, škola, firma, platforma za zdravlje) |
| `plugins/local/projektra_formbuilder` | Forme za blok `form` (zamjena za Form Builder originala) |
| `plugins/blocks/educa_*` | 120 blokova: svih 107 iz originala i 13 novih, vidi [mapu](docs/migration-map.md) |
| `.github/workflows/` | Gradirani testovi i sigurnosne provjere, vidi [TESTING.md](TESTING.md) |

Tema i svi blokovi govore engleski i bosanski.

## Instalacija na testnu stranicu

Folderi iz `plugins/theme`, `plugins/local` i `plugins/blocks` idu u istoimene foldere Moodlea (od verzije 5.1 unutar `public/`). `scripts/package-plugins.sh` pravi ZIP fajlove, jedan po dodatku i jedan zajednički, u folder `dist/`.

Gotova početna stranica za početak: *Administracija stranice > Izgled > Educa demo početna stranica*. Tu se može i ukloniti. Ogledne kategorije, kursevi sa slikama, predavači i polaznici (koji se ne mogu prijaviti) dodaju se s komandne linije: `php local/educacore/cli/demo.php --content`, a uklanjaju s `--remove-content`.

## Dokumentacija

- [PRODUCT.md](PRODUCT.md): šta pravimo i pod kojim ograničenjima
- [docs/analysis/](docs/analysis/): popis funkcija, porijeklo i licence, kompatibilnost

## Licenca

PHP kod i ugrađeni HTML: GNU GPL v3 ili novija, vidi [LICENSE](LICENSE).
