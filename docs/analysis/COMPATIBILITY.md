# Kompatibilnost teme s Moodle 4.5 LTS i 5.x

Datum analize: 21. 12. 2026.
Izvor koda (samo čitan): `cocoon-edumy-moodle-v4.0.4/Existing Installations/Moodle 3.8, 3.9, 3.10, 3.11, 4.0 & 4.1/`
Opseg: 1 tema (`theme_edumy`, roditelj `theme_boost`), 107 blokova, 2 `local`, 2 `report` plugina (ukupno 112 `version.php`, 757 PHP i 280 Mustache fajlova).

**Šta je ova analiza:** statička (lint, `grep`, čitanje koda) i provjera prema službenim izvorima. Moodle **nije instaliran niti pokrenut**. Nalazi o ponašanju u radu su izvedeni iz koda i moraju se potvrditi testom.

## 0. Sažetak

1. Paket u ovom obliku **ne radi na Moodle 4.5 ni 5.x**. Dvije nezavisne fatalne greške: PHP nekompatibilnost u `theme_edumy\navigation\primary` (B1) ruši praktično svaku stranicu, uključujući prijavu, a uklonjena funkcija `get_array_of_activities()` (B2) ruši 16 blokova za kurseve i prikaz liste kurseva u temi.
2. Ciljne verzije danas: **4.5 LTS, 5.0, 5.1, 5.2 i 5.3 LTS** (najnovije izdanje je 5.3.2). Podrška za 5.0 je istekla 5. 10. 2026.
3. Najveći posao: prelazak na Bootstrap 5, prepravka override-a iz doba 4.1 (renderi i 140 core šablona), zamjena starog renderera formata kursa i razdvajanje blokova od teme (svih 107 blokova uključuje fajlove iz `theme/edumy`).
4. **Kritični sigurnosni propusti** u `local_cocoon_form_builder` (brisanje i SQL injekcija bez prijave). Ako je ovaj paket negdje u produkciji, to treba riješiti odmah, neovisno o forku (poglavlje 3, E).

## 1. Verzije i zahtjevi

| Moodle | Izdan | Sigurnosna podrška do | PHP (min – max) | PostgreSQL | MySQL | MariaDB | MSSQL | Nadogradnja sa |
|---|---|---|---|---|---|---|---|---|
| 4.5 LTS | 7. 10. 2024 | 4. 10. 2027 | 8.1 – **8.3** | 13 | 8.0 | 10.6.7 | 2017 | 4.1.2+ |
| 5.0 | 14. 4. 2025 | 5. 10. 2026 (istekla) | 8.2 – 8.4 | 14 | 8.4 | 10.11.0 | 2017 | 4.2.3+ |
| 5.1 | 6. 10. 2025 | 19. 4. 2027 | 8.2 – 8.4 | 15 | 8.4 | 10.11.0 | 2017 | 4.2.3+ |
| 5.2 | 20. 4. 2026 | 4. 10. 2027 | 8.3 – 8.4 | 16 | 8.4 | 10.11.0 | 2019 | 4.4+ |
| 5.3 LTS | 5. 10. 2026 | 1. 10. 2029 | 8.3 – 8.4 | 17 | 8.4 | 11.4.0 | 2019 | 4.4+ |

Izvori: [pregled izdanja](https://moodledev.io/general/releases), [4.5](https://moodledev.io/general/releases/4.5), [5.0](https://moodledev.io/general/releases/5.0), [5.1](https://moodledev.io/general/releases/5.1), [5.2](https://moodledev.io/general/releases/5.2), [5.3](https://moodledev.io/general/releases/5.3), [PHP politika](https://moodledev.io/general/development/policies/php).

Posljedice:
- PHP 8.4 **nije podržan na 4.5**.
- Od 5.0: `sodium`, `max_input_vars >= 5000`, samo 64-bitni PHP; Oracle više nije podržan.
- Postojeći korisnici na 4.1 idu u dva koraka (npr. 4.1 → 4.5 → 5.3).

## 2. Lomljive promjene 4.1 → 5.3 koje nas se tiču

### 2.1 Izlaz, renderi, teme
| Od | Promjena | Izvor |
|---|---|---|
| 4.2 | Font Awesome 4.7 → 6; uklonjeni YUI `popuphelp` i `tooltip`; uklonjene teme po uređaju | [theme/upgrade.txt](https://raw.githubusercontent.com/moodle/moodle/MOODLE_404_STABLE/theme/upgrade.txt) |
| 4.2 | `external_*` klase preseljene u `core_external`; context klase u `\core\context` (stari nazivi imaju alias) | [lib/upgrade.txt](https://raw.githubusercontent.com/moodle/moodle/MOODLE_404_STABLE/lib/upgrade.txt) |
| 4.4 | Novi `core/context_header` šablon; grupe u formama bez `fieldset` | [theme/upgrade.txt](https://raw.githubusercontent.com/moodle/moodle/MOODLE_404_STABLE/theme/upgrade.txt) |
| 4.4 | Hooks zamjenjuju `before_standard_html_head`, `before_http_headers`, `before_footer`, `standard_footer_html` i druge `lib.php` callbackove | [lib/upgrade.txt](https://raw.githubusercontent.com/moodle/moodle/MOODLE_404_STABLE/lib/upgrade.txt), [Hooks API](https://moodledev.io/docs/apis/core/hooks) |
| 4.5 | `render_context_header` zastario; uklonjene CSS klase `icon-pre`, `icon-post`, `iconlarge`...; `.no-gutters` → `.g-0` | [UPGRADING.md](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/UPGRADING.md), [4.5 devupdate](https://moodledev.io/docs/4.5/devupdate) |
| 5.0 | Zastarjeli `bs4-compat` (SCSS i JS), `sr_text()`; promijenjeni ID-jevi sklapanja sekcija | [UPGRADING.md](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/UPGRADING.md) |
| 5.1 | Activity chooser šabloni preseljeni u `core_courseformat`; uklonjen `block_section_links` | [5.1 devupdate](https://moodledev.io/docs/5.1/devupdate), [UPGRADING.md](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/UPGRADING.md) |
| 5.2 | Finalno uklanjanje zastarjelih metoda (do 4.4), `get_context_instance()`, `get_system_context()`; uklonjeni `flat_navigation.mustache`, `nav-drawer.mustache`, `should_display_main_logo` | [UPGRADING.md](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/UPGRADING.md), [5.2](https://moodledev.io/general/releases/5.2) |
| 5.3 | Nova primarna i sekundarna navigacija (design system), novi edit-mode prekidač, naslovi modala i `courseindexdrawerheading` su `<h2>`, `core/loginform` preseljen u core, uklonjena Classic tema, zadani font Noto Sans, eksperimentalni tamni način (doslovne boje se ne prilagođavaju); AMD ne smije uvoziti `theme_boost/bootstrap/*` | [UPGRADING.md](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/UPGRADING.md), [5.3 devupdate](https://moodledev.io/docs/5.3/devupdate), [frontend](https://moodledev.io/docs/5.3/guides/frontend) |

### 2.2 Bootstrap 4 → 5 (od 5.0)
Izvor: [BS5 vodič](https://moodledev.io/docs/5.2/guides/bs5migration).
- `data-toggle/target/...` → `data-bs-*`.
- `ml-/mr-/pl-/pr-` → `ms-/me-/ps-/pe-`; `float-/text-left/right` → `start/end`; `badge-*` → `text-bg-*`; `sr-only` → `visually-hidden`; `font-weight-*` → `fw-*`; `custom-*` → `form-*`; uklonjeni `.media`, `.form-group`, `.form-inline`, `.input-group-append/prepend`; `.close` → `.btn-close`.
- jQuery više nije potreban Bootstrapu; kompatibilni sloj (`theme_boost/bs4-compat`) važi do **Moodle 6.0** i ne hvata dinamički ubačen HTML.
- SCSS: `theme-color-level()` → `shift-color()`, promijenjena semantika `media-breakpoint-down()`.

### 2.3 Format kursa
- 4.4: uklonjeni `course/format/renderer.php` te `topics` i `weeks` renderer fajlovi; prikaz ide kroz `core_courseformat` output klase i šablone ([course/format/upgrade.txt](https://raw.githubusercontent.com/moodle/moodle/MOODLE_404_STABLE/course/format/upgrade.txt)).
- Stare `core_course_renderer::course_section_*` metode u 4.5 bacaju `coding_exception` ([4.5 renderer](https://github.com/moodle/moodle/blob/MOODLE_405_STABLE/course/renderer.php)), a u 5.3 ih nema ([5.3 renderer](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/public/course/renderer.php)).

### 2.4 Direktorij `public/` (od 5.1)
- Pluginovi se instaliraju u `public/theme`, `public/blocks`, `public/local`, `public/report`; web root pokazuje na `public/` ([restructure](https://moodledev.io/docs/5.1/guides/restructure)).
- `$CFG->dirroot` je `.../public`, novi `$CFG->root` je nivo iznad ([public/lib/setup.php](https://github.com/moodle/moodle/blob/MOODLE_501_STABLE/public/lib/setup.php)). `public/config.php` učitava korijenski `config.php` ([izvor](https://github.com/moodle/moodle/blob/MOODLE_501_STABLE/public/config.php)).
- **Zaključak za nas: mali uticaj.** `$CFG->dirroot . '/theme/...'` (660 pojava, 251 fajl) i relativni `require config.php` (14 fajlova) i dalje rade.
- Composer je u 5.3 opcion (osim OAuth 2 servera), obavezan od 6.0 ([instalacija](https://docs.moodle.org/503/en/Installing_Moodle)).

### 2.5 JS, blokovi, forme
- AMD/ES moduli u `amd/src` uz build u `amd/build`; 5.x uvodi i React komponente ([frontend](https://moodledev.io/docs/5.3/guides/frontend)). Node verzija za 5.3 je `lts/jod` (22) ([.nvmrc](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/.nvmrc)).
- `$THEME->javascripts` i `javascripts_footer` su **zastarjeli** i ne bi ih trebalo koristiti ([theme plugin](https://moodledev.io/docs/5.3/apis/plugintypes/theme)), ali ih 5.3 `theme_config` još obrađuje ([izvor](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/public/lib/classes/output/theme_config.php)).
- jQuery u 5.3 je 3.7.1, jQuery UI 1.14.1 ([plugins.php](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/public/lib/jquery/plugins.php)).
- Blok API: od 4.2 `block_edit_form` je `dynamic_form` i konfiguracija se otvara u modalu ([blocks/upgrade.txt](https://raw.githubusercontent.com/moodle/moodle/MOODLE_404_STABLE/blocks/upgrade.txt)). `block_base` za naše potrebe nije lomljivo mijenjan.
- Za mforms i file picker u pregledanim izvorima nema promjene koja lomi ovaj kod (nije iscrpno provjereno).

## 3. Mapiranje na kod, po težini

Brojevi su pojave (ne linije); obrasci su u Dodatku.

### A. Blokira instalaciju
**Nije nađeno, uz usku osnovu:** `php -l` na PHP 8.4.28 nad 757 fajlova (0 parse grešaka) i provjera da svih 112 `$plugin->component` odgovara direktoriju. `requires` vrijednosti (2010112400 – 2018051700) su stare, ali ne blokiraju. **Nisu pregledani** 3 `install.xml` i 37 `upgrade.php`; instalaciju i nadogradnju treba stvarno testirati.

Web ekrani nadogradnje koriste `maintenance` raspored, koji na granama >= 400 ne učitava problematični kod. Ali čim je tema aktivna, obične i administratorske stranice (i prijava) padaju na B1; izlaz je privremeno postaviti `$CFG->theme = 'boost';` u `config.php`.

### B. Fatalno u radu

| # | Nalaz | Gdje | Verzije |
|---|---|---|---|
| B1 | `get_primary_nav(): array` nije kompatibilan s core `get_primary_nav($parent = null): array` → PHP Fatal (isti obrazac potvrđen izdvojenim PHP primjerom) | `theme/edumy/classes/navigation/primary.php`, poziva se iz `ccn/ccn_themehandler.php`, koji uključuju rasporedi (`columns2`, `course`, `incourse`, `dashboard`, `my`, `profile`, `minimal`/`secure`, `login`) | 4.5 ([core](https://github.com/moodle/moodle/blob/MOODLE_405_STABLE/lib/classes/navigation/output/primary.php)), 5.3 ([core](https://github.com/moodle/moodle/blob/MOODLE_503_STABLE/public/lib/classes/navigation/output/primary.php)) |
| B2 | `get_array_of_activities()` je uklonjena (ima je [4.4 deprecatedlib](https://github.com/moodle/moodle/blob/MOODLE_404_STABLE/lib/deprecatedlib.php), nema je u 4.5 `deprecatedlib`/`course/lib.php` ni u 5.3 `course/lib.php`) → "undefined function" | `ccn/course_handler/ccn_course_handler.php:40` (`ccnGetCourseDetails`, koriste ga 16 blokova: course grid 1-8, slideri, featured, my courses ... i theme `course_renderer.php:638`); `ccn_activity_nav.php:35` (stranice kursa/aktivnosti uz odgovarajući raspored) | 4.5+ |
| B3 | `require_once course/format/topics/renderer.php` – fajl ne postoji | `theme/edumy/classes/format_topics_renderer.php:19` → kurs u formatu `topics` kad se traži taj renderer (i iz `ccn_activity_nav.php`) | 4.4+ |
| B4 | `require_once lib/coursecatlib.php` – fajl ne postoji (404 na grani 4.5); uz to `coursecat::` | `report/overviewstats/classes/chart_courses.php:26,103,108` | 4.5+ |
| B5 | `get_context_instance()` – u 4.5 finalno zastarjela, u 5.2 uklonjena | `blocks/cocoon_course_rating/...php:49,196`; `theme/edumy/ccn/form_handler/ccn_rate_course.php:20` | 4.5+ |
| B6 | `lib/recaptchalib.php` – fajl ne postoji (404 na grani 4.5) | `blocks/cocoon_contact_form/...php:409` (samo u toj grani koda) | 4.5+ |

### C. Pokvaren prikaz ili funkcija

| # | Nalaz | Obim |
|---|---|---|
| C1 | Bootstrap 4 `data-*` atributi (dropdown 23, collapse 21, tooltip 13, tab 9 ...). Po dijelovima: šabloni 40, classes 25, blokovi 22, `ccn/` 12, local 2. `data-bs-*`: 0 | 101 pojava, 41 fajl |
| C2 | BS4 klase: `ml/mr/pl/pr-*` 148 (74 fajla), `float/text-left/right` 255 (127), ostale (`badge-*`, `sr-only`, `custom-*`, `form-group` ...) 252 (90), `class="close"` 3 | oko 650 pojava |
| C3 | Tema se oslanja na Bootstrap iz Boosta: `bootstrap-edumy.css` je samo 73 bajta (`.container`), `bootstrap.min.css` (4.2.1) se učitava samo ispod grane 400, a `bootstrap.min.js` nigdje nije referenciran. Zato na 5.x problem prave BS4 markup i jQuery pozivi (`script.js`, `cocoon.init.preprocess.js`); `bootstrap-select` 1.13.2 je pisan za stariji Bootstrap i vjerovatno ga treba zamijeniti | cijela tema |
| C4 | `config.php` bira CSS po `$CFG->branch`: za 405/500/503 učitava listove za 400/401; nema ničeg za novije verzije, grane < 4.0 su mrtav kod | `config.php` |
| C5 | Override-i core šablona iz doba 4.1 (`core_message` 68, `theme_boost` 17, `core` 15, `core_course` 14 ...). 5.x mijenja navigaciju, editswitch, modale; CSS cilja `.moremenu` (11) i `.nav-link` (47) | 140 šablona |
| C6 | `standard_head_html()` i `standard_footer_html()` su prepisani bez core hookova (`before_standard_head_html_generation`, `before_standard_footer_html_generation`) → drugi pluginovi tiho gube ubačeni sadržaj | `classes/output/core_renderer.php:348, 474` |
| C7 | Bočna navigacija aktivnosti zove uklonjene `course_section_cm_name/text/completion/availability`; `catch(Exception)` to guta → prazan prikaz (vidljivo tek kad se poprave B2 i B3) | `course_renderer.php:953-1086`, `ccn/course_handler/ccn_activity_nav.php` |
| C8 | Postavka sklopivih sekcija i izgled kursa više nemaju efekta (vezani za stari renderer, B3) | format kursa |
| C9 | Birači boja i ikona u postavkama bloka se inicijaliziraju pri učitavanju stranice; u modalnoj formi vjerovatno neće raditi (testirati) | 50 `edit_form.php` |
| C10 | `$maxbytes` nije definisan (PHP upozorenje, može pokvariti AJAX odgovor modala uz uključen debug) | 25 `edit_form.php` |
| C11 | Tema učitava Font Awesome 4.7 preko core FA6; `fa fa-*` 170 pojava, nazivi `fa-*-o` 115 | ikone |
| C12 | `report_overviewstats` grafovi koriste YUI (radi dok YUI postoji; prepisati na Chart API) | 24 pojave YUI obrazaca u 13 fajlova |
| C13 | 5.3: 2740 doslovnih boja u `cocoon*.css` (ne prate tamni način) i promjena zadanog fonta | CSS |
| C14 | `$addblockbutton` se nigdje ne definiše, a ide u kontekst šablona → upozorenje i vjerovatno nema dugmeta "Dodaj blok" (testirati) | `ccn_themehandler_context.php:277` |
| C15 | 29 fajlova u `$THEME->javascripts` koristi globalni `$` (uz `jquery-migrate-3.0.0` nad jQuery 3.7.1); mehanizam je zastario, ponašanje na 5.x nije provjereno | `config.php` |

### D. Zastarjelo i dug

- PHP 8.4: 2 `Deprecated` (`report/overviewstats/classes/chart.php:44`, `ccn_course_handler.php:437`) i 1 `Warning` (`cocoon_event_body` linija 4).
- `context_course::` i slični aliasi: 67 pojava, 59 fajlova.
- `$plugin->cron` u 3 `version.php`.
- `should_display_main_logo()` override (core ga je uklonio).
- `print_error()` je uklonjena od 4.5: 3 poziva (`ccn_rate_course.php:16,21` u granama greške, u fajlu koji ionako pada na B5; `format_topics_renderer.php:352`, u fajlu koji pada na B3).
- Theme `course_section_cm_list()` zove `course_section_cm_list_item()` (baca izuzetak u 4.5, ne postoji u 5.3), ali ga zove samo stari topics renderer (B3). Brisati zajedno s njim.
- `$PAGE->flatnav` još postoji u 4.5 i 5.3, ali je naslijeđe (5.2 uklonila šablone); zamijeniti.
- `course_section_add_cm_control` zastario od 5.1.
- Nijedan `db/hooks.php`; postojeći `lib.php` callbackovi (`*_pluginfile`, `extend_navigation_course`) ne traže migraciju na hooks.
- Privacy provider ima 10 od 112 pluginova; tema, form builder i `coursestats` imaju vlastite tabele, a nemaju providera (GDPR).
- Testovi: 0 PHPUnit i 0 Behat.
- `amd/` ne postoji: sav JS ide kroz `$THEME->javascripts` (29 fajlova) i inline `<script>` (18 fajlova blokova).
- 78 blokova sklapa HTML spajanjem stringova u `get_content()`.

### E. Sigurnost (uočeno usput, nije potpuni audit)

| Težina | Nalaz |
|---|---|
| Kritično | `local/cocoon_form_builder/delete.php`: brisanje zapisa po `$_GET['id']` bez prijave, ovlasti i `sesskey` |
| Kritično | `getformdetail.php`: SQL injekcija (`$_GET['id']` spojen u upit) bez prijave |
| Kritično | `updateinsert.php`: bez prijave kreira/mijenja forme (uklj. primaoce e-maila), piše fajlove u `dataroot`, CORS `*` |
| Visoko | `getformlist.php`: popis svih formi bez prijave |
| Visoko | Ugrađen PHPMailer 5.1 (`blocks/cocoon_form/phpmailer`), u rasponu ranjivosti [CVE-2016-10033](https://nvd.nist.gov/vuln/detail/CVE-2016-10033) (< 5.2.18; iskoristivost zavisi od načina slanja, nije provjerena). Zamijeniti s `email_to_user()` |
| Visoko | `require_sesskey`/`confirm_sesskey`: 0 pojava u cijelom paketu; npr. `ccn_lcvb_upd.php` mijenja konfiguraciju bloka bez CSRF zaštite |
| Srednje | Direktni `$_GET/$_POST` i sl.: 111 pojava u 21 fajlu; `noclean => true` 19 pojava (provjeriti ko smije uređivati te blokove) |
| Srednje | `submit.php` koristi fiksni prefiks `mdl_`; `updateinsert.php` MySQL-specifičan `INFORMATION_SCHEMA` → ne radi na PostgreSQL ([DML API](https://moodledev.io/docs/apis/core/dml)) |

## 4. Preporučena arhitektura forka

### 4.1 Jedna grana za 4.5 i 5.x
`$plugin->requires = 2024100700;` (4.5) i `$plugin->supported = [405, 503];`. Granu za 4.5 odvojiti samo ako se razlike pokažu preskupim; BS4 podršku ukinuti kad 4.5 izađe iz podrške (10/2027).

```
repo/
  plugins/
    theme/<brend>/
    local/<brend>core/        zajedničke klase (sadašnji ccn/*_handler)
    local/<brend>forms/       form builder, napisan iznova
    blocks/<brend>_*/
    report/<brend>*/
  tools/                      pakovanje ZIP-ova, ravni direktorij za CI
  .github/workflows/
```
Isti ZIP se instalira u `moodle/` (4.5, 5.0) ili `moodle/public/` (5.1+). Kod ne smije pretpostavljati gdje je `config.php` u odnosu na `$CFG->dirroot`.

**Sprega blokova i teme (mjera posla):** svih 107 direktorija blokova referencira `theme/edumy` (210 fajlova) i sadrži 1219 pojava `theme_edumy`. Preimenovanje i premještanje zajedničkog koda zato dira svaki blok.

**Odluka za vlasnika:** nova imena komponenti (`theme_<brend>`) traže migracioni alat (`config_plugins`, `block_instances.blockname`, `files.component`, capabilities, tabele). Zadržavanje starih imena to izbjegava, ali ostavlja tuđi brend u kodu. Preporuka: nova imena i migracioni CLI skript. Trećestrane pluginove (`local_contact`, `report_overviewstats`, `report_coursestats` – imaju vlastite autore i licence) ne preimenovati, nego ih uzeti iz aktuelnog izvornog repozitorija gdje postoji.

### 4.2 Render sloj
- Po bloku: `classes/output/*.php` (`renderable` + `templatable`) i `templates/*.mustache`; `get_content()` samo puni podatke.
- Zajednička apstraktna klasa bloka u `local_<brend>core`; ista logika ne smije ostati kopirana u 107 blokova. Više varijanti (grid 1-8, hero 1-7, slider 1-8) mogu dijeliti kontekst, a razlikovati se šablonom. Nazive blokova zadržati po varijanti radi pariteta.
- Renderer override samo gdje je nužan i uvijek uz `parent::`; ne kopirati core metode (`standard_head_html`, `user_menu`, `block`).
- Format kursa: override `core_courseformat` šablona i output klasa, ili vlastiti `format_<brend>` za sklopivi prikaz.
- Od core šablona zadržati samo one s vidljivom namjernom razlikom; ostale obrisati.
- Hooks kroz `db/hooks.php` (svi ciljevi su >= 4.4).

### 4.3 SCSS
- `$THEME->scss` callback: tokeni (pre SCSS) → Boost preset → naši parcijali → korisnički SCSS. Umjesto liste od oko 40 CSS fajlova.
- Boje kroz CSS custom properties izvedene iz postavki (radi i tamni način).
- Ukloniti ugrađene Bootstrap, Font Awesome 4.7, `jquery-3.3.1`, `jquery-ui` gdje nisu nužni.

### 4.4 BS4 i BS5 istovremeno
`data-bs-*` **ne radi** na 4.5. Zato:
- Interakcije naših blokova (tabovi, akordion, karusel) kroz vlastite male AMD module s vlastitim `data-<brend>-*` atributima.
- Gdje se koristi core Bootstrap ponašanje: ispisati oba atributa (`data-toggle` i `data-bs-toggle`) i testirati na obje verzije.
- Razmake i poravnanja raditi vlastitim SCSS klasama, ne BS utility nazivima koji se razlikuju.

### 4.5 JavaScript
ES moduli u `amd/src`, build (`grunt amd`) u `amd/build` i commitovan; `import $ from 'core/jquery'` samo gdje treba; `js_call_amd` umjesto inline skripti; trećestrane biblioteke u `thirdpartylibs.xml`.

## 5. CI plan (GitHub Actions + moodle-plugin-ci)

Alat: `moodle-plugin-ci` 4.x (najnovije 4.5.13, [changelog](https://github.com/moodlehq/moodle-plugin-ci/blob/main/docs/CHANGELOG.md), [CLI](https://github.com/moodlehq/moodle-plugin-ci/blob/main/docs/CLI.md), [predložak](https://github.com/moodlehq/moodle-plugin-ci/blob/main/gha.dist.yml)).

| Moodle grana | PHP | Baza |
|---|---|---|
| MOODLE_405_STABLE | 8.1, 8.3 | pgsql, mariadb |
| MOODLE_500_STABLE | 8.2 | pgsql |
| MOODLE_501_STABLE | 8.4 | mariadb |
| MOODLE_502_STABLE | 8.3 | pgsql |
| MOODLE_503_STABLE | 8.3, 8.4 | pgsql, mariadb |

Servisi: `postgres:17` i `mariadb:11.4` zadovoljavaju sve grane.

**Više pluginova u jednom repou:** ne praviti matricu po pluginu (112 × matrica). Jedan job po ćeliji matrice instalira sve:

```yaml
- run: tools/flatten.sh plugins "$GITHUB_WORKSPACE/flat"   # sve plugine u jedan direktorij
- run: moodle-plugin-ci install --plugin "$GITHUB_WORKSPACE/flat/theme_brend" --extra-plugins "$GITHUB_WORKSPACE/flat" --db-type ${{ matrix.database }} --db-host 127.0.0.1
- run: for p in "$GITHUB_WORKSPACE"/flat/*; do moodle-plugin-ci validate "$p" || exit 1; done
```
`tools/flatten.sh` tek treba napisati, a ponašanje `--extra-plugins` s ovim rasporedom potvrditi prvim pokretanjem (dokumentacija ga ne opisuje detaljno).

Ostale provjere dolaze do svih 112 pluginova ovako:

```yaml
# statičke provjere: petlja po pluginu, skupi sve greške pa tek onda padni
- run: |
    rc=0
    for p in "$GITHUB_WORKSPACE"/flat/*; do
      for c in phplint "phpcs --max-warnings 0" "phpdoc --max-warnings 0" savepoints mustache "grunt --max-lint-warnings 0"; do
        moodle-plugin-ci $c "$p" || rc=1
      done
    done
    exit $rc
# PHPUnit i Behat: po pluginu koji ima testove
- run: |
    rc=0
    for p in "$GITHUB_WORKSPACE"/flat/*; do
      [ -d "$p/tests" ] && { moodle-plugin-ci phpunit --fail-on-warning "$p" || rc=1; }
      [ -d "$p/tests/behat" ] && { moodle-plugin-ci behat --suite brend "$p" || rc=1; }
    done
    exit $rc
```
Ako petlja bude prespora, PHPUnit pokrenuti jednom direktno iz Moodlea po komponentama, a statičke provjere podijeliti u zasebne jobove. Sintaksu komandi potvrditi prvim pokretanjem.

Faze (svaka blokira izdanje):
1. Brza, na svaki push: `phplint`, `phpcs --max-warnings 0`, `phpdoc`, `validate`, `savepoints`, `mustache`, `grunt`.
2. Unit i integracija: PHPUnit po komponenti na cijeloj matrici.
3. E2E: Behat (Chrome) na 405 i 503, s `--suite <brend>`; na 503 i tamni način (`--colourmode`).
4. Instalacija na praznu bazu i nadogradnja/migracija sa 4.1 demo podacima.
5. Sigurnost: testovi za `sesskey`/capability po svakoj ulaznoj skripti, Semgrep, provjera trećestranih biblioteka.
6. Performanse: mjerenje broja upita i vremena ključnih stranica (naslovna, kurs, dashboard) uz prag.
7. QA izvještaj po glavnom izdanju.

## 6. Lokalno testno okruženje

Zatečeno: Windows 11, PHP 8.4.28 (TS, x64), Node 22.23.2, npm 12, git, Chrome. **Nema** Composera, Jave, baze, Dockera ni upotrebljivog WSL-a; oko 156 GB slobodno.

**Bez ikakvog preuzimanja:** samo `php -l` i statička analiza. Moodle ne radi bez baze.

**PHP 8.4 (postojeći)** je dovoljan za 5.0 – 5.3. DLL-ovi `pgsql`, `mysqli`, `soap`, `opcache`, `sodium` postoje, ali nisu svi uključeni (`pgsql`, `mysqli`, `soap` nisu učitani), a `max_input_vars` je 1000. Koristiti zaseban ini fajl (`php -c putanja\moodle.ini`) s tim ekstenzijama i `max_input_vars=5000`, bez mijenjanja globalnog `php.ini`.

**Preuzimanja (ništa nije preuzeto):**

| # | Šta | Izvor | Veličina | Za šta |
|---|---|---|---|---|
| 1 | PostgreSQL 17.12 portable ZIP (`postgresql-17.12-4-windows-x64-binaries.zip`) | [EDB](https://www.enterprisedb.com/download-postgresql-binaries) | nije navedena; procjena 300+ MB | baza za sve grane |
| 2 | Moodle 5.3.2 ZIP | [download.moodle.org](https://download.moodle.org/releases/latest/) | 150,7 MB (tgz 93,7) | glavni cilj |
| 3 | Moodle 4.5.17 ZIP | [security releases](https://download.moodle.org/releases/security/) | 94,1 MB | 4.5 LTS |
| 4 | PHP 8.3.38 ZIP (`php-8.3.38-nts-Win32-vs16-x64.zip`) | [downloads.php.net](https://downloads.php.net/~windows/releases/) | 33 MB | potrebno samo za 4.5 |
| 5 | Composer 2.11.4 `composer.phar` | [getcomposer.org](https://getcomposer.org/download/) | oko 3 MB (procjena) | PHPUnit (povlači dev pakete, nekoliko stotina MB, procjena) |
| 6 | npm paketi Moodlea (`npm ci`) | npm registar | nekoliko stotina MB (procjena) | grunt, AMD build |
| 7 | Opcionalno: Moodle 5.1.10 / 5.2.6 ZIP | [supported](https://download.moodle.org/releases/supported/) | 95,1 / 137,6 MB | ručna provjera |
| 8 | Za Behat lokalno: Temurin JRE 17 | [Adoptium](https://adoptium.net/temurin/releases/?version=17&os=windows&arch=x64&package=jre) | oko 45 MB (procjena) | Selenium |
| 9 | Za Behat: `selenium-server-4.55.0.jar` | [selenium.dev](https://www.selenium.dev/downloads/) | 54,3 MB (minimalnu Javu provjeriti) | Selenium |
| 10 | Za Behat: ChromeDriver koji odgovara Chromeu | [Chrome for Testing](https://googlechromelabs.github.io/chrome-for-testing/) | oko 10 MB (procjena) | Selenium |

Preporuka: lokalno 1, 2, 5, 6 (razvoj i PHPUnit), zatim 3 i 4 za 4.5. Web server: ugrađeni `php -S` (za 5.1+ s `-t public`); na Windowsu je jednonitni, pa Behat (8–10) radije ostaviti CI-ju.

## 7. Nije provjereno

- Nikakva instalacija, nadogradnja ni pokretanje; nema testova u pregledniku.
- `UPGRADING.md` je čitan u dijelovima preko alata koji sažima; 5.1 dio nije pročitan u cijelosti. Prije implementacije pročitati ga cijelog iz lokalne kopije Moodlea.
- Potpisi svih override-a (`tag_renderer`, `myprofile` renderer, `core_renderer_maintenance`, ostale metode `core_renderer`) nisu svi upoređeni s core 4.5 – 5.3.
- Šabloni nisu upoređeni fajl po fajl s core verzijama.
- Uklonjene funkcije su provjerene prema popisu `deprecatedlib.php` s grane 4.4 (popis dobijen alatom koji sažima, pa može biti nepotpun). Uklonjene **metode klasa** i funkcije izvan `deprecatedlib` nisu sistematski provjerene.
- Ponašanje `$THEME->javascripts` i UMD biblioteka uz RequireJS i jQuery 3.7.1 na 5.x.
- 3 `install.xml` i 37 `upgrade.php`.
- `settings.php` (270 postavki), `db/upgrade.php` i pojedinačni `get_content()` blokova nisu pregledani red po red; moguće su dodatne greške u radu.
- Sigurnosni pregled je djelimičan.
- Licenciranje nije predmet ovog dokumenta.

## Dodatak: obrasci pretrage

`grep -rE` nad `*.php`, `*.mustache`, `*.js` (bez `*.min.js`):

```
BS4 data     data-(toggle|target|dismiss|ride|slide|slide-to|parent|placement|spy)=
BS5 data     data-bs-[a-z]+=
razmaci      \b(ml|mr|pl|pr)-((sm|md|lg|xl)-)?([0-5]|auto|n[1-5])\b
poravnanje   \b(float|text)-((sm|md|lg|xl)-)?(left|right)\b
ostale BS4   \b(badge-(pill|primary|...|dark)|sr-only|font-weight-[a-z]+|font-italic|no-gutters|custom-(select|control|checkbox|radio|switch|file|range)|form-group|form-inline|input-group-(append|prepend)|media-body|card-deck|jumbotron|btn-block|dropdown-menu-(right|left)|embed-responsive|form-row|thead-(light|dark)|text-monospace)\b
close        class=['"]close['"]
kontekst     \bcontext_(system|course|user|module|coursecat|block)::
uklonjeno    print_error *\(   get_context_instance|get_system_context   coursecat::|course_in_list
dirroot      \$CFG->dirroot
YUI          \bY\.(use|one|all|Node|on)\b|YUI\(|requires->yui|yui_module
superglobal  \$_(GET|POST|REQUEST|COOKIE|SERVER|FILES|SESSION)
sesskey      require_sesskey|confirm_sesskey
boje         #[0-9a-fA-F]{3,8}\b|rgba?\(        (style/cocoon*.css)
FA           class=['"][^'"]*\bfa fa-[a-z-]+    \bfa-[a-z-]*-o\b
```
Uklonjene funkcije: imena iz `lib/deprecatedlib.php` (MOODLE_404_STABLE), `grep -P` s obrascem `(?<![\w>:\$])(?<!function )(ime1|ime2|...)\s*\(`.
Lint: `php -n -d error_reporting=E_ALL -d display_errors=1 -l <fajl>`.
