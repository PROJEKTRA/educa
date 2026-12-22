# Mapa starih i novih naziva (za budući alat za migraciju)

Upisati red za svaki preneseni blok odmah pri prenosu.

## `block_cocoon_about_1` u `block_educa_about_1`

| Staro | Novo |
|---|---|
| `config.ccn_margin_top`, `config.ccn_margin_bottom` | `config.margin_top`, `config.margin_bottom` |
| `config.ccn_css_class` | `config.css_class` |
| `config.ccn_padding_top`, `config.ccn_padding_bottom` | nema (u originalu isključeno u formi) |
| `config.title`, `config.body`, `config.style` | isto |
| | `config.imagealt` (novo) |
| filearea `content` (slika) | isto |
| filearea `content` (datoteke iz teksta, ako postoje) | filearea `body` |
| zadana slika `theme/edumy/images/about/8.jpg` | nema (slika nije pod GPL-om) |

## Opća pravila za sve blokove `block_cocoon_*` u `block_educa_*`

Isto kao kod about_1 (margine, css klasa, zadane slike). Ime ključa iz originala se zadržava gdje je moguće.

| Original | Educa |
|---|---|
| Klizači i karuseli (autoplay, brzina, petlja, tekst strelica) | CSS scroll-snap bez JavaScripta; ove opcije se namjerno ne prenose |
| Harmonika i tabovi | nativni `details`/`summary`, neovisne stavke |
| Isotope filtriranje, lightbox, counterUp | ne prenosi se; video lightbox postaje veza koja se otvara u novoj kartici |
| Boje po polju (`color_*`) | provjerena hex vrijednost, pohranjena kao CSS varijabla `--educa-<naziv>` |
| Stara varijanta "fiksnih 4 značajki" | lista stavki |
| Kategorije i kursevi | prikazuju se samo oni koje korisnik smije vidjeti |
