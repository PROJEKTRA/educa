# Educa

Moodle tema kompanije PROJEKTRA za Moodle 4.5, 5.0 i novije.

**Educa je fork teme Edumy 4.0.4 (autor Cocoon).** Šta je preuzeto, pod kojom licencom i šta nije: [NOTICE.md](NOTICE.md).

## Stanje

U razvoju. U CI-ju (21.12.2026.) su instalacija, statičke provjere, PHPUnit (3 sastavnice + 2 bloka) i Behat (3 scenarija) prošli na Moodle 4.5.17 i 5.3.2. Verzije 5.0, 5.1 i 5.2 još nisu u CI matrici, pa za njih kompatibilnost nije potvrđena.

| Dio | Stanje |
|---|---|
| `plugins/theme/educa` | osnova: Boost child tema s regijama za blokove |
| `plugins/local/educacore` | zajednički kod blokova |
| `plugins/blocks/educa_about_1`, `educa_custom_html` | prva dva od 107 blokova |
| `.github/workflows/ci.yml` | testovi za Moodle 4.5 i 5.3 |

Instalacija na test Moodle 4.5 ili noviji: folderi iz `plugins/theme`, `plugins/local` i `plugins/blocks` idu u istoimene foldere Moodlea (od verzije 5.1 unutar `public/`).

## Dokumentacija

- [PRODUCT.md](PRODUCT.md): šta pravimo i pod kojim ograničenjima.
- [docs/analysis/](docs/analysis/): popis funkcija, porijeklo i licence, kompatibilnost, sigurnosni pregled originala.

## Licenca

PHP kod i ugrađeni HTML: GNU GPL v3 ili novija, vidi [LICENSE](LICENSE).
