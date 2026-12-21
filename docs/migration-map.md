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
