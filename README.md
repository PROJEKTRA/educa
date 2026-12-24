# Educa

Moodle tema kompanije PROJEKTRA za Moodle 4.5, 5.0 i novije.

**Educa je fork teme Edumy 4.0.4 (autor Cocoon).** Šta je preuzeto, pod kojom licencom i šta nije: [NOTICE.md](NOTICE.md).

## Stanje

U razvoju. U CI-ju (21.12.2026.) su instalacija, statičke provjere, PHPUnit (3 sastavnice + 2 bloka) i Behat (3 scenarija) prošli na Moodle 4.5.17 i 5.3.2. Stupanj `full` obuhvata i 5.0, 5.1 i 5.2, ali dok nije uspješno pokrenut, kompatibilnost s njima nije potvrđena.

| Dio | Stanje |
|---|---|
| `plugins/theme/educa` | osnova: Boost child tema s regijama za blokove |
| `plugins/local/educacore` | zajednički kod blokova |
| `plugins/local/projektra_formbuilder` | forme za blok `form` (zamjena za Form Builder originala) |
| `plugins/blocks/educa_*` | 120 blokova (svih 107 iz originala plus 13 novih, vidi [mapu](docs/migration-map.md)); `full` CI (PHPUnit, Behat, sigurnosne provjere) je sa 108 blokova prošao na Moodle 4.5, 5.0, 5.1, 5.2 i 5.3 s PostgreSQL-om i MariaDB-om, vidi QA izvještaj (o nama, značajke, FAQ, cijene, testimonijali, hero, parallax, slajderi, kartice kurseva, kategorije); stanje po bloku u [docs/migration-map.md](docs/migration-map.md) |
| `.github/workflows/moodle-ci.yml`, `security.yml` | gradirani testovi i sigurnosne provjere, vidi [TESTING.md](TESTING.md) |

Instalacija na test Moodle 4.5 ili noviji: folderi iz `plugins/theme`, `plugins/local` i `plugins/blocks` idu u istoimene foldere Moodlea (od verzije 5.1 unutar `public/`). Zip-ovi za instalaciju (jedan po dodatku i jedan zajednički) prave se skriptom `scripts/package-plugins.sh` u folder `dist/`.

## Dokumentacija

- [PRODUCT.md](PRODUCT.md): šta pravimo i pod kojim ograničenjima.
- [docs/analysis/](docs/analysis/): popis funkcija, porijeklo i licence, kompatibilnost.

## Licenca

PHP kod i ugrađeni HTML: GNU GPL v3 ili novija, vidi [LICENSE](LICENSE).
