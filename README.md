# Educa

Moodle tema kompanije PROJEKTRA za Moodle 4.5, 5.0 i novije.

**Educa je fork teme Edumy 4.0.4 (autor Cocoon).** Šta je preuzeto, pod kojom licencom i šta nije: [NOTICE.md](NOTICE.md).

## Stanje

U razvoju. Ništa još nije pokrenuto u Moodleu, pa kompatibilnost nije potvrđena ni za jednu verziju.

| Dio | Stanje |
|---|---|
| `plugins/theme/educa` | osnova: Boost child tema s regijama za blokove |
| `plugins/local/educacore` | zajednički kod blokova |
| `plugins/blocks/educa_about_1` | prvi od 107 blokova |
| `.github/workflows/ci.yml` | testovi za Moodle 4.5 i 5.3; prvo pokretanje (21.12.2026.) blokirala je naplata GitHub Actions |

Instalacija na test Moodle 4.5 ili noviji: folderi iz `plugins/theme`, `plugins/local` i `plugins/blocks` idu u istoimene foldere Moodlea (od verzije 5.1 unutar `public/`).

## Dokumentacija

- [PRODUCT.md](PRODUCT.md): šta pravimo i pod kojim ograničenjima.
- [docs/analysis/](docs/analysis/): popis funkcija, porijeklo i licence, kompatibilnost, sigurnosni pregled originala.

## Licenca

PHP kod i ugrađeni HTML: GNU GPL v3 ili novija, vidi [LICENSE](LICENSE).
