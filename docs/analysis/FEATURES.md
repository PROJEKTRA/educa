# Inventar funkcionalnosti: Cocoon "Edumy" 4.0.4 (kontrolna lista pariteta)

Izvor: `cocoon-edumy-moodle-v4.0.4/Existing Installations/Moodle 3.8, 3.9, 3.10, 3.11, 4.0 & 4.1/` (samo čitano). Analiza je **statička** (čitanje koda i dokumentacije, velikim dijelom automatskim izvlačenjem); ništa nije instalirano ni pokrenuto. Oznaka **[?]** znači da stavka nije utvrđena ili treba provjeru na živom Moodleu.

Licenca (`Licensing/README_License.txt`): PHP i integrisani HTML su GPL; CSS, slike, dizajn i "svi ostali dijelovi" su pod kupljenom ThemeForest licencom. Zato se u fork ne prenose CSS, slike, ikonski fontovi ni grafike. Vlastiti JavaScript autora nije izričito naveden kao GPL, pa ga treba tretirati kao ne-GPL dok se pravno ne razjasni **[?]**. Nazivi polja i postavki ovdje su navedeni radi pariteta i migracije podataka.

## 1. Pregled

- Tema `theme_edumy` (roditelj `boost`), `version 2022120203.04`, release 4.0.4.
- 107 blokova, 14 varijanti headera, 9 footera, 4 login rasporeda, 6 stilova bloga, 3 stila stranice kursa.
- 1 vlastiti lokalni plugin (Form Builder), 1 tuđi lokalni (Contact) i 2 tuđa izvještaja.
- Folder `Moodle 3.7` sadrži zasebnu, stariju varijantu (107 blokova, verzija teme 2021102708.34); nije analiziran.

| Porodica | Blokova |
|---|---|
| A. Hero slideri | 9 |
| B. Hero baneri | 7 |
| C. Parallax i pretplata | 9 |
| D. Testimonijali | 6 |
| E. Korisnici i nastavnici | 6 |
| F. Kartice kurseva (grid i slider) | 12 |
| G. Kategorije i filteri kurseva | 8 |
| H. Stranica kursa | 9 |
| I. Događaji | 7 |
| J. Blog | 4 |
| K. Sadržajni i marketinški | 23 |
| L. Forme | 2 |
| M. Korisnički paneli (Moj panel) | 3 |
| N. Globalna pretraga | 2 |
| **Ukupno** | **107** |

## 2. Zajednički mehanizmi blokova

Blokovi zavise od `theme/edumy/ccn/...` (bez teme ne rade):

- [ ] `ccnBlockHandler::ccnGetBlockApplicability`: određuje na kojim tipovima stranica se blok može dodati (`all`, `my`, `course-view`, `course-index-category`, `trulyAll`); postavka `dev_expose_blocks` otključava sve.
- [ ] `block_handler/edit.php`: zajednička sekcija forme `config_ccn_css_class`, `config_ccn_margin_top`, `config_ccn_margin_bottom`, `config_ccn_padding_top`, `config_ccn_padding_bottom` (selecti s koracima po 5; margina -200..200).
- [ ] `block_handler/attributes.php`: primjenjuje klasu i inline `ccn_style` na omotač bloka.
- [ ] `block_handler/specialization.php`: obrada konfiguracije pri učitavanju (naslov, razmaci).
- [ ] `block_handler/{config,edit,formats,specialization}/*_ccn_carousel.php`: zajednički fajlovi za karusele.
- [ ] Ponovljive stavke: select `slidesnumber` ili `items`, zatim polja s rednim brojem u nazivu (npr. `slide_title1`). U ovom dokumentu "po stavci".
- [ ] Fajlovi: filearea po bloku (`slides`, `content`, `images`, `items`) i `*_pluginfile` u `lib.php`. Konfiguracija je serijalizovana u `block_instances.configdata`; za migraciju postojećih sajtova zadržati nazive polja ili napisati migraciju.
- [ ] Boje: tekstualna polja s color pickerom (spectrum.js).
- [ ] Ikone: `font_handler/ccn_font_select.php` (velika lista klasa ikonskih fontova, 2977 linija).
- [ ] Handleri: `course` (detalji, cijena, filteri, kategorije, primjeri), `user` (profil, socijalni linkovi, provjera uloga), `blog`, `event`, `video` (YouTube/Vimeo embed), `rating` (zvjezdice), `page`, `mdl` (verzija jezgra), `ccnLazy`.
- [ ] Zadani (demo) sadržaj: dio blokova bez konfiguracije popunjava se primjerima (`ccnGetExample*Ids`).
- [ ] Live Customizer atributi `data-ccn*` u HTML-u (ima ih 79 blokova).
- [ ] JS ponašanja iz `javascript/script.js`: karusel (Swiper/slider), Isotope, counterUp, countdown, progressBar, magnificPopup/fancybox, WOW animacije, lozad, parallax; Bootstrap 4 `data-toggle`.

## 3. Blokovi po porodicama

`[]` uz boju = po stavci. "stranice" = primjenjivost bloka. "Live Customizer" = blok je na listi za vizuelno uređivanje (79 blokova). Imena polja su bez prefiksa `config_` i bez rednog broja.

### A. Hero slideri (9)

Obrazac: broj slajdova (`slidesnumber`), ponovljive grupe polja po slajdu, slika po slajdu (filearea `slides`), kloniranje i brisanje fajlova uz instancu (`instance_config_save/copy/delete`), karusel inicijaliziran JavaScriptom.

- [x] `cocoon_slider_1` (Slider style 1): Slider preko cijele širine: naslov, podnaslov i dugme po slajdu; tekstovi i stil strelica.
  - polja: `arrow_style` (select), `prev_1`, `prev_2`, `prev`, `next_1`, `next_2`, `next`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_btn_text`, `slide_btn_url`, `slide_btn_target` (select), `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; stranice: all; Live Customizer
- [x] `cocoon_slider_1_v` (Slider style 1: Video): Slider 1 s YouTube video pozadinom (`yt`), rezervnom slikom i 4 istaknute stavke.
  - polja: `arrow_style` (select), `prev_1`, `prev_2`, `prev`, `next_1`, `next_2`, `next`, `image` (filemanager), `yt`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_btn_text`, `slide_btn_url`, `slide_btn_target` (select)
  - fajlovi: `content`, `slides`; JS: karusel; vanjsko: YouTube/Vimeo; stranice: all; Live Customizer
- [x] `cocoon_slider_2` (Slider style 2): Druga vizuelna varijanta s istim sadržajnim modelom kao slider_1.
  - polja: `slidesnumber` (select), `arrow_style` (select), `prev_1`, `prev_2`, `prev`, `next_1`, `next_2`, `next`; po stavci: `slide_title`, `slide_subtitle`, `slide_btn_text`, `slide_btn_url`, `slide_btn_target` (select), `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; stranice: all; Live Customizer
- [x] `cocoon_slider_3` (Slider style 3): Slider s 4 linkovane istaknute stavke.
  - polja: `slidesnumber` (select), `arrow_style` (select), `prev_1`, `prev_2`, `prev`, `next_1`, `next_2`, `next`, `feature_1_title`, `feature_1_link`, `feature_2_title`, `feature_2_link`, `feature_3_title`, `feature_3_link`, `feature_4_title`, `feature_4_link`; po stavci: `slide_title`, `slide_subtitle`, `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_slider_4` (Slider style 4): Slider s dvodijelnim naslovom i bojama po slajdu.
  - polja: `image` (filemanager), `slidesnumber` (select); po stavci: `slide_title`, `slide_title_2`, `slide_line_break` (select), `slide_subtitle`, `slide_btn_text`, `slide_btn_url`, `slide_btn_target` (select); boje: `color_title`[], `color_title_2`[], `color_body`[], `color_btn`[], `color_btn_hover`[]
  - fajlovi: `content`, `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_slider_5` (Slider style 5): Slider čiji slajd može biti vezan na kurs (`course`).
  - polja: `slidesnumber` (select); po stavci: `slide_title`, `slide_title_2`, `slide_subtitle`, `slide_accent`, `course` (course), `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_slider_6` (Slider style 6): Slider sa slikom i dugmetom tipa link ili video (lightbox).
  - polja: `slidesnumber` (select); po stavci: `title`, `title_2`, `image` (filemanager), `button_type` (select), `video`, `subtitle`, `button_text`, `button_link`
  - fajlovi: `slides`; JS: karusel, lightbox; vanjsko: YouTube/Vimeo; stranice: all; Live Customizer
- [x] `cocoon_slider_7` (Slider style 7): Vizuelna varijanta slider_6 (isti model polja).
  - polja: `slidesnumber` (select); po stavci: `title`, `title_2`, `image` (filemanager), `button_type` (select), `video`, `subtitle`, `button_text`, `button_link`
  - fajlovi: `slides`; JS: karusel; vanjsko: YouTube/Vimeo; stranice: all; Live Customizer
- [x] `cocoon_slider_8` (Slider style 8): Slider s 4 istaknute stavke (naslov, podnaslov, ikona).
  - polja: `slidesnumber` (select), `feature_1_title`, `feature_1_subtitle`, `feature_1_icon` (select), `feature_2_title`, `feature_2_subtitle`, `feature_2_icon` (select), `feature_3_title`, `feature_3_subtitle`, `feature_3_icon` (select), `feature_4_title`, `feature_4_subtitle`, `feature_4_icon` (select); po stavci: `title`, `title_2`, `subtitle`, `image` (filemanager), `button_text`, `button_link`
  - fajlovi: `slides`; JS: karusel; handleri: ikone; stranice: all; Live Customizer

### B. Hero baneri (7)

Jedan baner (slika ili više slika, naslov, dugmad).

- [x] `cocoon_hero_1` (Hero 1): Hero s gradijentom i dugmetom; može otvoriti YouTube/Vimeo video u lightboxu.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `image` (filemanager); boje: `color_gradient_start`, `color_gradient_end`
  - fajlovi: `content`; JS: lightbox; vanjsko: YouTube/Vimeo; stranice: all; više instanci; Live Customizer
- [x] `cocoon_hero_2` (Hero 2): Jednostavan hero sa slikom i dugmetom.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `image` (filemanager)
  - fajlovi: `content`; stranice: all; Live Customizer
- [x] `cocoon_hero_3` (Hero 3 (with Search)): Hero slider s poljem pretrage i 4 istaknute stavke.
  - polja: `title`, `subtitle`, `slidesnumber` (select), `feature_1_title`, `feature_1_icon` (select), `feature_2_title`, `feature_2_icon` (select), `feature_3_title`, `feature_3_icon` (select), `feature_4_title`, `feature_4_icon` (select); po stavci: `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; handleri: ikone; stranice: all; Live Customizer
- [x] `cocoon_hero_4` (Hero 4): Hero s formom za prijavu interesa (šalje na `local/contact`) i 4 istaknute stavke.
  - polja: `title`, `title_2`, `subtitle`, `image` (filemanager), `form_title`, `form_text`, `form_button_text`, `form_icon` (select), `feature_1_title`, `feature_1_icon` (select), `feature_2_title`, `feature_2_icon` (select), `feature_3_title`, `feature_3_icon` (select), `feature_4_title`, `feature_4_icon` (select); boje: `color_title`, `color_title_2`, `color_subtitle`, `color_features`, `color_form_title`, `color_form_button`
  - fajlovi: `content`; vanjsko: `local_contact`; handleri: ikone; stranice: all; Live Customizer
- [x] `cocoon_hero_5` (Hero 5): Hero s više slika (stavki).
  - polja: `title`, `subtitle`, `items` (select); po stavci: `image` (filemanager)
  - fajlovi: `slides`; handleri: ikone; stranice: all; Live Customizer
- [x] `cocoon_hero_6` (Hero 6): Hero s dva dugmeta, slikama i bojama dugmadi.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `button_text_2`, `button_link_2`; po stavci: `image` (filemanager); boje: `color_title`, `color_subtitle`, `color_btn_1`, `color_btn_1_hover`, `color_btn_2`, `color_btn_2_hover`
  - fajlovi: `images`; JS: parallax; stranice: all; Live Customizer
- [x] `cocoon_hero_7` (Hero 7): Varijanta hero_6.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `button_text_2`, `button_link_2`; po stavci: `image` (filemanager); boje: `color_title`, `color_subtitle`, `color_btn_1`, `color_btn_1_hover`, `color_btn_2`, `color_btn_2_hover`
  - fajlovi: `images`; stranice: all; Live Customizer

### C. Parallax i pretplata (9)

Sekcija s pozadinskom slikom; kod pretplate i forma koja šalje na `local/contact/index.php` sa `sesskey`.

- [x] `cocoon_parallax` (Parallax): Parallax sekcija s naslovom i dugmetom.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `image` (filemanager)
  - fajlovi: `content`; JS: parallax; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_apps` (Parallax apps): Linkovi na App Store i Play Store sa slikama.
  - polja: `title`, `subtitle`, `app_store_btn_title`, `app_store_btn_subtitle`, `app_store_btn_link`, `app_store_btn_target` (select), `play_store_btn_title`, `play_store_btn_subtitle`, `play_store_btn_link`, `play_store_btn_target` (select); po stavci: `image` (filemanager)
  - fajlovi: `images`; JS: parallax; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_counters` (Parallax Counters): 4 animirana brojača s ikonama.
  - polja: `title`, `subtitle`, `image` (filemanager), `counter_1`, `counter_1_text`, `counter_1_icon` (select), `counter_2`, `counter_2_text`, `counter_2_icon` (select), `counter_3`, `counter_3_text`, `counter_3_icon` (select), `counter_4`, `counter_4_text`, `counter_4_icon` (select); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `content`; JS: parallax, counterUp; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_features` (Parallax Features): Ponovljive istaknute stavke (ikona, link).
  - polja: `title`, `subtitle`, `image` (filemanager), `slidesnumber` (select); po stavci: `title`, `link`, `icon` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_icon`, `color_hover`
  - fajlovi: `content`; JS: parallax; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_subscribe` (Parallax Subscribe): Pretplata na novosti s datumom za odbrojavanje.
  - polja: `title`, `subtitle`, `button_text`, `date` (date), `image` (filemanager), `form_title`, `form_subtitle`
  - fajlovi: `content`; JS: parallax, odbrojavanje; vanjsko: `local_contact`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_subscribe_2` (Parallax Subscribe 2): Varijanta pretplate.
  - polja: `title`, `subtitle`, `button_text`, `date` (date), `image` (filemanager), `form_title`, `form_subtitle`
  - fajlovi: `content`; JS: parallax, odbrojavanje; vanjsko: `local_contact`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_testimonials` (Parallax Testimonials): Testimonijali na parallax pozadini.
  - polja: `title`, `subtitle`, `image` (filemanager), `slidesnumber` (select); po stavci: `slide_title`, `subtitle`, `body`, `image` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `slides`; JS: karusel, parallax; stranice: all; više instanci; Live Customizer
- [x] `cocoon_parallax_white` (Parallax White): Svijetla parallax sekcija s dugmetom.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `button_target` (select), `image` (filemanager)
  - fajlovi: `content`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_subscribe` (Subscribe): Traka za newsletter pretplatu.
  - polja: `title`, `subtitle`, `button_text`, `box_shadow` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_btn`, `color_btn_hover`
  - fajlovi: `content`; vanjsko: `local_contact`; stranice: all; više instanci; Live Customizer

### D. Testimonijali (6)

Isti model: `style`, `autoplay`, `speed`, `loop`, broj slajdova, po slajdu ime, titula, tekst i fotografija (filearea `slides`).

- [x] `cocoon_tstmnls` (Testimonials slider): Testimonijali, stil 1.
  - polja: `title`, `subtitle`, `style` (select), `autoplay` (select), `speed` (select), `loop` (select), `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_text`, `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tstmnls_2` (Testimonials slider 2): Testimonijali, stil 2 (s bojama).
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_text`, `file_slide` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tstmnls_3` (Testimonials slider 3): Testimonijali, stil 3.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_text`, `file_slide` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tstmnls_4` (Testimonials slider 4): Testimonijali, stil 4.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_text`, `file_slide` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tstmnls_5` (Testimonials slider 5): Testimonijali, stil 5.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_text`, `file_slide` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tstmnls_6` (Testimonials slider 6): Testimonijali, stil 6.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_text`, `file_slide` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci; Live Customizer

### E. Korisnici i nastavnici (6)

Odabir korisnika autocomplete poljem.

- [x] `cocoon_users` (Users): Mreža odabranih korisnika.
  - polja: `title`, `users` (autocomplete)
  - stranice: all; više instanci
- [x] `cocoon_users_slider` (Users Slider): Slider odabranih korisnika.
  - polja: `title`, `users` (autocomplete)
  - JS: karusel; handleri: user; stranice: all; više instanci; Live Customizer
- [x] `cocoon_users_slider_2` (Users Slider Large): Veliki slider korisnika.
  - polja: `title`, `subtitle`, `users` (autocomplete); boje: `color_bg`, `color_title`, `color_subtitle`, `color_item_title`, `color_item_body`
  - JS: karusel; handleri: user; stranice: all; više instanci; Live Customizer
- [x] `cocoon_users_slider_2_dark` (Users Slider Large Dark): Tamna varijanta.
  - polja: `title`, `subtitle`, `users` (autocomplete); boje: `color_bg`, `color_title`, `color_subtitle`, `color_item_title`, `color_item_body`
  - JS: karusel; handleri: user; stranice: all; više instanci; Live Customizer
- [x] `cocoon_users_slider_round` (Users Slider Round): Okrugli avatari; opcija prikaza broja pregleda profila.
  - polja: `title`, `subtitle`, `users` (autocomplete), `profile_views` (select); boje: `color_bg`, `color_title`, `color_subtitle`
  - JS: karusel; handleri: user; stranice: all; više instanci; Live Customizer
- [x] `cocoon_featured_teacher` (Featured Instructor): Istaknuti nastavnik s njegovim kursevima (kartice kurseva kao u porodici F).
  - polja: `title`, `courses_title`, `body` (textarea), `user` (autocomplete), `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`; po stavci: `image` (filemanager); boje: `color_bfbg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_course_enrol_btn`
  - fajlovi: `images`; handleri: course, user; stranice: all; Live Customizer

### F. Kartice kurseva (grid i slider) (12)

Zajednički prekidači prikaza (`course_image`, `updated`, `rating`, `description`, `enrolments`, `newsitems`, `price`, `enrol_btn`, hover tekst) i odabir kurseva poljem `courses`. Podaci preko `ccnCourseHandler::ccnGetCourseDetails` (cijena iz metoda upisa, slika iz overview fajlova, broj upisanih).

- [x] `cocoon_course_grid` (Featured courses masonry): Istaknuti kursevi, masonry s filterom (Isotope).
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select)
  - JS: Isotope; handleri: course; stranice: all; više instanci; Live Customizer
- [x] `cocoon_course_grid_2` (Featured Courses Large): Velike kartice istaknutih kurseva.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select), `button_bdrrd`; boje: `color_bg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_btn`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_course_grid_3` (Featured Courses Masonry 2): Masonry varijanta 2.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_course_enrol_btn`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_course_grid_4` (Featured Courses Masonry (Dark)): Masonry, tamna.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_button`, `color_course_title`, `color_course_subtitle`, `color_course_price`, `color_course_enrol_btn`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_course_grid_5` (Featured Courses Masonry 3): Masonry varijanta 3.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_course_enrol_btn`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_course_grid_6` (Featured Courses Masonry 4): Masonry varijanta 4.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_course_enrol_btn`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_course_grid_7` (Featured Courses Masonry 5): Masonry varijanta 5.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select), `button_bdrrd`; boje: `color_bg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_course_enrol_btn`, `color_btn`, `color_btn_hover`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_course_grid_8` (Featured Courses Masonry 6): Masonry varijanta 6.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course), `group` (select), `button_bdrrd`; boje: `color_bg`, `color_title`, `color_subtitle`, `color_course_card`, `color_course_title`, `color_course_price`, `color_course_enrol_btn`, `color_btn`, `color_btn_hover`
  - JS: Isotope; handleri: course; stranice: all; Live Customizer
- [x] `cocoon_courses_slider` (Courses slider): Slider odabranih kurseva.
  - polja: `title`, `subtitle`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course)
  - JS: karusel; handleri: course; stranice: all; više instanci; Live Customizer
- [x] `cocoon_featuredcourses` (Featured courses): Mreža istaknutih kurseva.
  - polja: `title`, `subtitle`, `button_text`, `button_link`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course)
  - handleri: course; stranice: all; više instanci; Live Customizer
- [x] `cocoon_more_courses` (Related courses): Povezani kursevi.
  - polja: `title`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`, `courses` (course)
  - handleri: course; stranice: all; više instanci; Live Customizer
- [x] `cocoon_my_courses` (My Courses): Kursevi trenutnog korisnika.
  - polja: `title`, `subtitle`, `hover_text`, `hover_accent`, `course_image` (select), `description` (select), `price` (select), `enrol_btn` (select), `enrol_btn_text`
  - handleri: course; stranice: all

### G. Kategorije i filteri kurseva (8)

Kategorije preko `ccnCourseHandler`; filteri grade URL parametre liste kurseva.

- [x] `cocoon_course_categories` (Course categories): Kategorije s overlayem.
  - polja: `title`, `subtitle`, `button_text`, `body` (select), `button_bdrrd`; po stavci: `categories` (autocomplete); boje: `color_bg`, `color_title`, `color_subtitle`, `color_overlay`, `color_hover`, `color_btn`
  - handleri: course; stranice: all; više instanci; Live Customizer
- [x] `cocoon_course_categories_2` (Course categories 2): Kategorije s ikonama.
  - polja: `title`, `subtitle`, `button_text`, `body` (select), `items` (select); po stavci: `category` (autocomplete), `icon` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_button`
  - handleri: course, ikone; stranice: all; Live Customizer
- [x] `cocoon_course_categories_3` (Course categories 3): Kartice kategorija s bojom i ikonom.
  - polja: `title`, `subtitle`, `button_text`, `body` (select), `items` (select); po stavci: `category` (autocomplete), `icon` (select); boje: `color`[]
  - handleri: course, ikone; stranice: all; Live Customizer
- [x] `cocoon_course_categories_4` (Course categories 4 (Dark)): Tamna varijanta.
  - polja: `title`, `subtitle`, `button_text`, `body` (select), `items` (select); po stavci: `category` (autocomplete), `icon` (select); boje: `color`[], `color_bg`, `color_title`, `color_subtitle`, `color_button_text`
  - handleri: course, ikone; stranice: all; Live Customizer
- [x] `cocoon_course_categories_5` (Course categories 5): Kartice s bojom pozadine i hover bojom.
  - polja: `title`, `subtitle`, `button_text`, `body` (select), `items` (select); po stavci: `category` (autocomplete), `icon` (select); boje: `color_bfbg`[], `color_bfbg_hover`[]
  - handleri: course, ikone; stranice: all; Live Customizer
- [x] `cocoon_course_list` (Course Categories List): Bočna lista kategorija i podkategorija.
  - polja: `title`, `child_categories` (select)
  - JS: BS4 collapse/tabs; stranice: all
- [x] `cocoon_cf_paid` (Course Filter (Paid)): Filter kataloga: besplatni / plaćeni.
  - polja: `title`, `child_categories` (select)
  - JS: BS4 collapse/tabs; handleri: course; stranice: course-index-category
- [x] `cocoon_cf_rating` (Course Filter (Rating)): Filter kataloga po ocjeni.
  - polja: `title`, `child_categories` (select)
  - JS: BS4 collapse/tabs; handleri: course; stranice: course-index-category

### H. Stranica kursa (9)

Namijenjeni stranici kursa i upisa.

- [x] `cocoon_course_details` (Course Enrolment): Kartica upisa: cijena i dugme iz metoda upisa, lista stavki s ikonama.
  - polja: `items` (select); po stavci: `item_title`, `item_icon` (select)
  - handleri: course, ikone; stranice: course-view
- [x] `cocoon_course_enrl_c` (Course Enrolment Custom): Ručno uneseni cjenovni panel (cijena, puna cijena, linkovi za korpu i kupovinu, šta je uključeno).
  - polja: `price_title`, `price`, `full_price`, `add_to_cart_text`, `add_to_cart_link`, `buy_now_text`, `buy_now_link`, `includes_title`, `items` (select); po stavci: `item_title`, `item_icon` (select)
  - handleri: ikone; stranice: course-view
- [x] `cocoon_course_feat_a` (Course Features Advanced): Proizvoljna lista karakteristika (naslov, vrijednost, ikona).
  - polja: `title`, `slidesnumber` (select); po stavci: `item_title`, `item_subtitle`
  - stranice: course-view; više instanci
- [x] `cocoon_course_features` (Course Features): Fiksna lista karakteristika (predavanja, kvizovi, trajanje, nivo, jezik, provjere).
  - polja: `title`, `lectures`, `quizzes`, `duration`, `skill_level`, `language`, `assessments`
  - stranice: course-view
- [x] `cocoon_course_info` (Course Info): Info kartica sa slikom.
  - polja: `title`, `body`, `image` (filemanager)
  - fajlovi: `content`; stranice: course-view
- [x] `cocoon_course_instructor` (Course Instructor): Profil instruktora (iz korisnika, uz ručna preklapanja).
  - polja: `title`, `user` (autocomplete), `name`, `position`, `students`, `courses`, `image` (filemanager), `bio` (editor)
  - fajlovi: `content`; handleri: user; stranice: course-view; više instanci; Live Customizer
- [x] `cocoon_course_intro` (Course Intro): Uvod u kurs: video (YouTube/Vimeo), nastavnik, dijeljenje na Facebook.
  - polja: `user` (autocomplete), `show_teacher` (select), `video_url`, `accent`, `teacher`, `image` (filemanager)
  - fajlovi: `content`; vanjsko: YouTube/Vimeo, Facebook share; handleri: course, user, video; stranice: course-view; više instanci
- [x] `cocoon_course_overview` (Course Overview): Naslov i opis (editor).
  - polja: `title`, `description` (editor)
  - stranice: course-view; Live Customizer
- [x] `cocoon_course_rating` (Course Rating): Prosjek i raspodjela ocjena 1-5 i ocjenjivanje (capability `block/cocoon_course_rating:rate`, tabela `theme_edumy_courserate`).
  - polja: `title`
  - JS: progress bar; stranice: course-view; Live Customizer

### I. Događaji (7)

Sastavljaju stranicu događaja. Većina je ručni unos; `event_list` i `event_list_2` biraju događaje iz Moodle kalendara.

- [x] `cocoon_event_body` (Event Body): Tijelo događaja: naslov, datum, slika, odbrojavanje.
  - polja: `title`, `date` (date_time), `image` (filemanager)
  - fajlovi: `content`; JS: odbrojavanje; stranice: all; više instanci
- [x] `cocoon_event_contact` (Event Contact): Kontakt podaci i koordinate mape.
  - polja: `title`, `phone`, `email`, `website`, `map_lat`, `map_lng`
  - fajlovi: `content`; stranice: all; više instanci
- [x] `cocoon_event_details` (Event Details): Datum, vrijeme, lokacija.
  - polja: `title`, `date` (date), `time`, `location`
  - fajlovi: `content`; stranice: all; više instanci
- [x] `cocoon_event_list` (Event list): Lista kalendarskih događaja s bojama.
  - polja: `title`, `subtitle`, `button_text`, `items` (select); po stavci: `event` (autocomplete); boje: `color`[], `color_hover`[], `color_bg`, `color_title`, `color_subtitle`, `color_btn`
  - handleri: event, ikone; stranice: all; Live Customizer
- [x] `cocoon_event_list_2` (Event list 2): Lista s vlastitom slikom po događaju.
  - polja: `title`, `subtitle`, `button_text`, `items` (select); po stavci: `event` (autocomplete), `image` (filemanager); boje: `color_bg`[], `color_date`[], `color_bg`, `color_title`, `color_subtitle`, `color_btn`
  - fajlovi: `images`; handleri: event, ikone; stranice: all; Live Customizer
- [x] `cocoon_event_slider` (Event Slider): Slider ručno unesenih događaja.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `slide_title`, `slide_date` (date), `slide_location`, `slide_time`, `slide_url`, `file_slide` (filemanager)
  - fajlovi: `slides`; JS: karusel; stranice: all; više instanci
- [x] `cocoon_featured_event` (Featured Event): Jedan istaknuti događaj (početak, kraj, dugme).
  - polja: `title`, `body` (textarea), `date` (date), `end_date` (date), `time`, `location`, `button_text`, `button_link`, `image` (filemanager)
  - fajlovi: `content`; stranice: all; više instanci

### J. Blog (4)

Koriste Moodle blog (`/blog/lib.php`).

- [x] `cocoon_blog_recent` (Recent blog posts): Nedavne objave u dvije kolone.
  - polja: `title`, `subtitle`, `footer_text`, `button_text`, `button_link`
  - JS: karusel; handleri: blog; stranice: all; više instanci
- [x] `cocoon_blog_recent_list` (Recent blog posts list): Bočna lista objava.
  - polja: `title`
  - stranice: all
- [x] `cocoon_blog_recent_slider` (Recent blog posts slider): Slider nedavnih objava.
  - polja: `title`, `subtitle`; boje: `color_bg`, `color_title`, `color_subtitle`
  - JS: karusel; stranice: all; Live Customizer
- [x] `cocoon_featured_posts` (Featured Blog Posts Slider): Slider odabranih ili ručno unesenih objava.
  - polja: `title`; po stavci: `posts` (autocomplete)
  - fajlovi: `slides`; JS: karusel; handleri: blog; stranice: all; više instanci; Live Customizer

### K. Sadržajni i marketinški (23)

Statički sadržaj: naslov i podnaslov, ponovljive stavke ili fiksni paneli, ikone, boje, slike.

- [x] `cocoon_about_1` (About (Text with Image)): Tekst sa slikom.
  - polja: `title`, `body` (editor), `image` (filemanager)
  - fajlovi: `content`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_about_2` (About (Text 2 Columns)): Tekst u dvije kolone.
  - polja: `col_1_title`, `col_1_body` (editor), `col_2_title`, `col_2_body` (editor)
  - fajlovi: `content`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_accordion` (Accordion): Harmonika.
  - polja: `title`, `slidesnumber` (select); po stavci: `title`, `text` (editor)
  - fajlovi: `content`; JS: BS4 collapse/tabs; stranice: all; više instanci; Live Customizer
- [x] `cocoon_action_panels` (Action Panels): Dva poziva na akciju s bojama.
  - polja: `panel_1_title`, `panel_1_text`, `panel_1_button_text`, `panel_1_button_url`, `panel_1_button_target` (select), `panel_2_title`, `panel_2_text`, `panel_2_button_text`, `panel_2_button_url`, `panel_2_button_target` (select); boje: `panel_1_color_bg`, `panel_1_color_title`, `panel_1_color_body`, `panel_1_color_btn`, `panel_1_color_btn_hover`, `panel_2_color_bg`, `panel_2_color_title`, `panel_2_color_body`, `panel_2_color_btn`, `panel_2_color_btn_hover`
  - fajlovi: `content`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_boxes` (Boxes): Kutije s ikonom, linkom i bojama po stavci.
  - polja: `title`, `subtitle`, `items` (select); po stavci: `title`, `body`, `link`, `link_target` (select), `icon` (select); boje: `color`[], `color_hover`[], `color_icon`[], `color_icon_hover`[], `color_title`[], `color_title_hover`[], `color_body`[], `color_body_hover`[], `color_bg`, `color_title`, `color_subtitle`
  - handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_faqs` (FAQs): Česta pitanja; tijelo kao tekst ili HTML po stavci.
  - polja: `title`, `slidesnumber` (select); po stavci: `faq_title`, `faq_subtitle`, `body_type` (select), `faq_body` (textarea), `faq_html` (editor); boje: `color_bg`, `color_title`, `color_panel_bg`, `color_panel_title`, `color_panel_subtitle`, `color_panel_body`
  - fajlovi: `slides`, `content`; JS: BS4 collapse/tabs; stranice: all; više instanci; Live Customizer
- [x] `cocoon_features` (Features): Karakteristike s ikonama.
  - polja: `title`, `subtitle`, `style` (select), `items` (select); po stavci: `title`, `icon` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_item_title`, `color_item_icon`, `color_item_icon_hover`
  - fajlovi: `content`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_pills` (Pills): Kolone sa slikom i dugmetom.
  - polja: `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `slide_btn_text`, `slide_btn_link`, `button_target` (select), `file_slide` (filemanager)
  - fajlovi: `slides`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_programs` (Programs): Programi sa slikama.
  - polja: `title`, `subtitle`, `image` (filemanager), `slidesnumber` (select); po stavci: `slide_title`, `slide_subtitle`, `file_slide` (filemanager)
  - fajlovi: `slides`; stranice: all; više instanci
- [x] `cocoon_services` (Services): Usluge s ikonama.
  - polja: `title`, `subtitle`, `style` (select), `slidesnumber` (select); po stavci: `title`, `body` (textarea), `link`, `icon` (select)
  - fajlovi: `content`, `slides`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_services_dark` (Services Dark): Usluge, tamna varijanta.
  - polja: `title`, `subtitle`, `style` (select), `slidesnumber` (select); po stavci: `title`, `body` (textarea), `link`, `icon` (select); boje: `color_bg`, `color_title`, `color_subtitle`, `color_item_title`, `color_item_body`, `c_ccn_ic`, `c_ccn_i`
  - fajlovi: `content`, `slides`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_steps` (Steps): Koraci procesa sa slikama.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `title`, `body` (textarea), `link`, `image` (filemanager)
  - fajlovi: `items`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_steps_dark` (Steps Dark): Koraci, tamna varijanta.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `title`, `body` (textarea), `link`, `image` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`, `color_item_title`, `color_item_body`, `c_ccn_i_c`
  - fajlovi: `items`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tablets` (Tablets): 4 pločice s ikonama, linkovima i 8 boja po pločici.
  - polja: `title`, `subtitle`, `body` (editor), `button_text`, `button_link`, `image` (filemanager), `feature_1_title`, `feature_1_subtitle`, `feature_1_icon` (select), `feature_1_link`, `feature_2_title`, `feature_2_subtitle`, `feature_2_icon` (select), `feature_2_link`, `feature_3_title`, `feature_3_subtitle`, `feature_3_icon` (select), `feature_3_link`, `feature_4_title`, `feature_4_subtitle`, `feature_4_icon` (select), `feature_4_link`; boje: `color_1`, `color_hover_1`, `color_icon_1`, `color_icon_hover_1`, `color_title_1`, `color_title_hover_1`, `color_body_1`, `color_body_hover_1`, `color_2`, `color_hover_2`, `color_icon_2`, `color_icon_hover_2`, `color_title_2`, `color_title_hover_2`, `color_body_2`, `color_body_hover_2`, `color_3`, `color_hover_3`, `color_icon_3`, `color_icon_hover_3`, `color_title_3`, `color_title_hover_3`, `color_body_3`, `color_body_hover_3`, `color_4`, `color_hover_4`, `color_icon_4`, `color_icon_hover_4`, `color_title_4`, `color_title_hover_4`, `color_body_4`, `color_body_hover_4`
  - fajlovi: `content`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_tabs` (Tabs): Tabovi s editor sadržajem.
  - polja: `title`, `slidesnumber` (select); po stavci: `title`, `text` (editor)
  - fajlovi: `content`; JS: BS4 collapse/tabs; stranice: all; više instanci; Live Customizer
- [x] `cocoon_price_tables` (Price Tables): Cjenovne tabele.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `title`, `subtitle`, `featured_text`, `price`, `button_text`, `button_link`, `features` (textarea)
  - fajlovi: `slides`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_price_tables_dark` (Price Tables Dark): Cjenovne tabele, tamne.
  - polja: `title`, `subtitle`, `slidesnumber` (select); po stavci: `title`, `subtitle`, `featured_text`, `price`, `button_text`, `button_link`, `features` (textarea); boje: `color_bg`, `color_title`, `color_subtitle`, `c_ccn_ic`, `c_ccn_it`, `c_ccn_ibt`
  - fajlovi: `slides`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_simple_counters` (Simple Counters): 4 brojača s ikonama.
  - polja: `title`, `counter_1`, `counter_1_after`, `counter_1_text`, `counter_1_icon` (select), `counter_2`, `counter_2_after`, `counter_2_text`, `counter_2_icon` (select), `counter_3`, `counter_3_after`, `counter_3_text`, `counter_3_icon` (select), `counter_4`, `counter_4_after`, `counter_4_text`, `counter_4_icon` (select)
  - fajlovi: `content`; JS: counterUp; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_partners` (Partners): Logotipi partnera.
  - polja: `title`, `subtitle`, `image` (filemanager); boje: `color_bg`, `color_title`, `color_subtitle`
  - fajlovi: `content`; stranice: all; više instanci; Live Customizer
- [x] `cocoon_gallery` (Gallery): Galerija slika.
  - polja: `title`, `subtitle`, `image` (filemanager)
  - fajlovi: `content`; JS: lightbox; stranice: all; više instanci
- [x] `cocoon_gallery_slider` (Gallery Slider): Galerija kao slider.
  - polja: `title`, `subtitle`, `image` (filemanager)
  - fajlovi: `content`; JS: karusel; stranice: all; više instanci
- [x] `cocoon_featured_video` (Featured Video): Video (lightbox) s istaknutim stavkama i lazy slikom.
  - polja: `video_url`, `image` (filemanager), `slidesnumber` (select); po stavci: `title`, `subtitle`, `subtitle_2`; boje: `color_bfbg`, `color_title`, `color_subtitle`, `color_overlay`
  - fajlovi: `content`; JS: lightbox, counterUp, lazy; vanjsko: YouTube/Vimeo; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_custom_html` (Custom HTML): Slobodan HTML.
  - polja: `title`, `body` (editor)
  - stranice: trulyAll; više instanci

### L. Forme (2)

- [x] `cocoon_contact_form` (Contact Form): Kontakt forma (stil, info stavke, Google mapa, reCAPTCHA); šalje na `local/contact` ili prikazuje formu iz Form Buildera.
  - polja: `style` (select), `items` (select), `title`, `subtitle`, `recaptcha` (select), `map_lat`, `map_lng`, `map_address`, `zoom` (select); po stavci: `title`, `subtitle` (textarea), `icon` (select), `image` (filemanager)
  - fajlovi: `images`; vanjsko: Google Maps, reCAPTCHA, `local_contact`; handleri: ikone; stranice: all; više instanci; Live Customizer
- [x] `cocoon_form` (Form): Prikaz forme iz `local_cocoon_form_builder`: AJAX ili POST, prilozi, e-mail primaocima i automatski odgovor (PHPMailer u bloku).
  - polja: `form` (select)
  - fajlovi: `images`; vanjsko: jQuery UI s CDN-a; handleri: ikone; stranice: all; više instanci

### M. Korisnički paneli (Moj panel) (3)

Bez konfiguracije ili samo naslov.

- [x] `cocoon_mynews` (My News): Novosti sajta (forum novosti).
  - bez konfiguracijskih polja
  - stranice: my
- [x] `cocoon_myorders` (My Orders): Pregled upisa s plaćanjem i računom za štampu (metode upisa i `order_receipt_*` postavke).
  - polja: `title`
  - vanjsko: Google Fonts; handleri: course; stranice: my
- [x] `cocoon_myviews` (My Profile Views): Grafikon pregleda vlastitog profila (tabela `theme_edumy_counter`).
  - bez konfiguracijskih polja
  - JS: grafikon (inline skripta); stranice: my

### N. Globalna pretraga (2)

Zahtijevaju uključenu Moodle globalnu pretragu.

- [x] `cocoon_globalsearch_n` (Global search (navbar)): Pretraga za navigacijsku traku.
  - bez konfiguracijskih polja
  - stranice: all
- [x] `cocoon_globalsearch_sb` (Global search (sidebar)): Pretraga za bočnu kolonu.
  - bez konfiguracijskih polja
  - stranice: all

Napomene o blokovima:

- JS i vanjske zavisnosti izvedene su pretragom koda bloka; tačne inicijalizacije provjeriti pri portanju **[?]**.
- Dokumentacija pominje blokove "Featured Image" i "Featured Text", a renderer `cocoon_gallery_video`; takvih foldera nema u paketu.
- Capabilities: blokovi imaju `db/access.php` s `addinstance` (rizik `RISK_SPAM | RISK_XSS`; manager/editingteacher) i `myaddinstance` (`user`), osim tri `blog_recent*` bloka koja nemaju `myaddinstance`. Jedina dodatna je `block/cocoon_course_rating:rate` (student, editingteacher, manager).
- Privacy API (`classes/privacy/provider.php`) ima samo 9 blokova: `blog_recent`, `blog_recent_list`, `blog_recent_slider`, `globalsearch_n`, `globalsearch_sb`, `hero_3`, `hero_5`, `mynews`, `myorders`. Ostalih 98 ga nema.
- Dio blokova deklariše `has_config()`, a nijedan nema `settings.php` ni `db/install.xml` (upiti na `block_cocoon_*` tabele su zakomentarisan mrtav kod).

## 4. Postavke teme (`settings.php`, prefiks `theme_edumy/`)

- [x] **General**: `blogstyle` (1-6), `back_to_top`, `language_menu`, `favicon` (fajl). **Educa:** favicon i jezički meni daje Moodle; back-to-top je `backtotop`; `blogstyle` (1-6).
- [x] **Logo**: `logotype`, `logo_image` (vidljivo/skriveno), `logo_image_width`, `logo_image_height`, `headerlogo1`-`headerlogo4`, `headerlogo_mobile`; footer: `logotype_footer`, `logo_image_footer`, `logo_image_width_footer`, `logo_image_height_footer`, `footerlogo1`. **Educa:** logo i kompaktni logo daje Moodle; `logolight` (svijetli logo za tamnu traku i tamni način), `logoheight`, logo podnožja `footerlogo`. Jedan svijetli logo zamjenjuje četiri logotipa po varijanti zaglavlja.
- [x] **Header**: `library_list` (meni kategorija), `header_search` (ikona/polje/skriveno), `header_login` (popup/link/skriveno), `header_main_menu` (svi/samo prijavljeni), `disable_primary_nav`, `headertype` (1-14), `headertype_settings`, `email_address`, `phone`, `cta_text`, `cta_link`, `cta_icon_ccn_icon_class`. **Educa:** `headerstyle`: 15 zaglavlja, svako i za telefon; `primarymenu` (svi / samo prijavljeni / sakriven), `categorymenu` (kategorije u meniju), `headeremail`, `headerphone`, `headerctatext`, `headerctaurl`. Prijava u skočnom prozoru namjerno nije prenesena: menadžeri lozinki i zaštita prijave rade na Moodleovoj stranici.
- [x] **Breadcrumb**: `heading_bg` (slika), `breadcrumb_style` (veliki/srednji/mali/vrlo mali/skriven), `breadcrumb_title`, `breadcrumb_trail`, `breadcrumb_clip`, `breadcrumb_caps`. **Educa:** `titleband` (velika / mala / bez), `hidebreadcrumb`, `breadcrumbcaps`, `headingimage` (slika iza naslova).
- [ ] **Preloader**: `preloader_image`, `preloader_duration` (čekaj load / jezgro / najviše 5, 4, 3 ili 2 s / isključen). **Educa:** namjerno izostavljen: samo usporava prikaz.
- [x] **Footer**: `cocoon_copyright`, `footertype` (1-9), `footer_col_1_title`..`footer_col_5_title`, `footer_col_1_body`..`footer_col_5_body`, `footer_menu`. **Educa:** `footerstyle`: 10 podnožja; `footertext`, 4 stupca, `footermenu`, `footercolour`, `footercall` i mreže.
- [x] **Course**: `course_price_format` (14 formata u course handleru), `course_ratings` (skriveno / dekorativnih 5 zvjezdica / stvarne), `coursecat_modified`, `coursecat_enrolments`, `coursecat_announcements`, `coursecat_prices`, `courseliststyle` (grid/list), `course_single_style` (v1/v2/v3), `course_enrolment_payment` (svi plaćeni / neki besplatni), `singlecourse_blocks` (na svim stranicama kursa / samo na glavnoj), `course_start_date`, `course_category`, `course_content_enroled_only`, `topics_format_collapsible`, `quiz_layout`. **Educa:** na karticama kataloga, pretrage i naslovnice: `cardprice`, `cardrating` (samo stvarne ocjene), `cardparticipants`, `cardupdated`; `coursegrid`; `coursestyle` (3 stila stranice kursa); `showcoursecategory`, `showcoursestart`. Format cijene određuje Moodle prema jeziku; dekorativne zvjezdice bez ocjena nisu prenesene jer obmanjuju kupca. Sadržaj samo za upisane i sklopive sekcije daje Moodle.
- [ ] **Social**: `social_target` i `cocoon_<mreža>_url` za: facebook, twitter, instagram, pinterest, dribbble, google, youtube, vk, 500px, behance, digg, flickr, foursquare, linkedin, medium, meetup, snapchat, tumblr, vimeo, wechat, whatsapp, wordpress, weibo, telegram, moodle, amazon, slideshare, soundcloud, leanpub, xing, bitcoin, twitch, github, gitlab, forumbee, trello, weixin, slack (38 mreža). **Educa:** sve mreže originala (`social_*`, samo `https://`); uvijek se otvaraju u novom prozoru.
- [x] **Color**: `color_gradient_start`, `color_gradient_end`, `color_primary`, `color_primary_alternate`, `color_secondary`, `color_tertiary`, `color_accent`, `color_accent_2`..`color_accent_4`, `color_parallax`; header: `color_header_style_2_top/bottom`, `_3_top`, `_4_top`, `_5`, `_6_top`; footer: `color_footer_style_1_top/bottom`, `_2_top/bottom`, `_3_top/middle/bottom`, `_5_top/bottom`, `_6_all`, `_7_top/bottom`. Primjena: placeholderi `[[setting:...]]` u CSS-u preko `theme_edumy_process_css` (također `[[cocoon:edumy]]`, `[[string:...]]`). **Educa:** `brandcolor`, `secondarycolor`, `headercolour`, `footercolour`, prelazi `gradientstart` i `gradientend` (presvijetla boja se potamni da bijeli tekst ostane čitljiv); ostale nijanse se računaju iz njih ili idu preko `Raw SCSS`.
- [x] **Dashboard**: `dashboard_header` (gradijent/bijeli), `dashboard_sticky_header`, `dashboard_sticky_drawer`, `dashboard_left_drawer`, `breadcrumb_clip_dash`; 4 pločice: `dashboard_tablet_N_{visibility,title,subtitle,url,color,ccn_icon_class}`. **Educa:** 4 pločice s naslovom, tekstom, adresom, ikonom i bojom (`tiletitle`, `tiletext`, `tileurl`, `tileicon`, `tilecolour` 1-4); boja teksta se računa. Ljepljivo zaglavlje i ladice su Boostovi.
- [x] **User**: `login_layout` (4 stila), `login_bg`; ikone u navigaciji `{navigation,notification,messages,dark_mode}_icon_{visibility,ccn_icon_class}`, `profile_icon_username`; računi: `order_receipt_address_line_1`..`_3`, `order_receipt_zip`, `order_receipt_phone`, `order_receipt_email`; `user_custf_other`. **Educa:** `loginposition`: 4 rasporeda prijave, slika `loginbackgroundimage`; potvrda o uplati za štampu ili PDF u bloku Moje narudžbe (prodavac i napomena u postavkama bloka). Ikone navigacije i ime pored slike daje Moodle.
- [x] **Fonts**: `primary_font`, `secondary_font` (lista Google Fontova), vlastiti fontovi `upload_font_{eot,woff2,woff,ttf,svg}` i `upload_font_secondary_{eot,woff2,woff,ttf,svg}`. **Educa:** lista od 20 Google fontova za tekst i naslove, isporučenih s temom (svih 12 iz originala), vlastiti WOFF2 (`fontbody`, `fontheading`) i, ako administrator dozvoli, bilo koji font direktno s Googlea.
- [x] **Layout**: `dashboard_layout`, `coursemainpage_layout` (tema / Dashboard za upisane / Dashboard svima / Focus za upisane / Focus svima), `incourse_layout`, `user_profile_layout`, `edumy_focus_sidebar`, `edumy_homepage_core`. **Educa:** raspored Focus je `quietactivities`: aktivnosti bez menija, kontakata, podnožja i blokova pune širine, za polaznike ili za sve, nikad dok se stranica uređuje. Ostali rasporedi su Moodleovi.
- [ ] **Optimization**: `lazy_loading`. **Educa:** `lazy_loading`: nije potrebno, slike blokova su CSS pozadine ili ih optimizuje preglednik.
- [x] **Advanced**: `gmaps_key`, `custom_css`, `custom_css_dashboard`, `custom_css_h5p`, `custom_js`, `custom_js_dashboard`, `blog_post_author`, `blog_post_date`, `page_settings_controls`, `logo_url`, `iconset_{edumy,cocoon,fontawesome,lineawesome}`, `reduced_iconset`, `meta_description`, `meta_abstract`, `meta_keywords`, `dev_expose_blocks`. **Educa:** custom CSS preko `Raw SCSS`, custom JS i meta preko Moodleovog Dodatnog HTML-a; `blog_post_author` i `blog_post_date` su `blogbyline`; `dev_expose_blocks` je `exposeblocks`; ikonski setovi zamijenjeni Font Awesomeom.
- [ ] Jezici: `lang/en` (oko 670 linija sa stringovima) i `lang/ar` (dio je ostao na engleskom). Bosanskog jezika nema. **Educa:** `en` i `bs`; arapski nije prenesen.

## 5. Layouti i regije

**Educa (stanje 22.12.2026.):** regije `fullwidth-top`, `above-content`, `below-content`, `fullwidth-bottom` i `side-pre` postoje; `left` ne postoji (Boost ima jednu bočnu ladicu). Ostali layouti su Boostovi.

Regije (R): `fullwidth-top`, `fullwidth-bottom`, `above-content`, `below-content`, `left`, `side-pre`. Zadana regija je `side-pre` (login: `below-content`).

| Layout | Fajl | Regije | Napomena |
|---|---|---|---|
| base | columns2.php | nema | |
| standard, coursecategory, frontpage | columns2.php | R | frontpage: `nonavbar` |
| course | ccn_course.php | R | `langmenu` |
| incourse | ccn_incourse.php | R | redoslijed regija zavisi od `quiz_layout` |
| admin | ccn_dashboard.php ili ccn_visualize_block.php | R | drugi kad URL ima `bui_editid` i `cocoon_live_customizer` |
| mycourses, mydashboard | ccn_my.php | R | |
| mypublic | ccn_user_profile.php | R | |
| login | login.php | R | |
| popup, frametop, print | ccn_minimal.php | nema | |
| embedded, redirect | embedded.php (nasljeđuje se iz Boosta) | nema | |
| maintenance | ccn_maintenance.php | nema | |
| report | ccn_dashboard.php | side-pre | |
| secure | ccn_minimal.php | side-pre | u `layout/` postoji i `secure.php`, config ga ne koristi |

Dodatno: `addblockposition` = flat nav; `activityheaderconfig notitle`; stilovi se uključuju uslovno po verziji jezgra (3.7-4.1) i po `headertype`/`footertype`, `custom.css` zadnji.

## 6. Templejti, rendereri i vlastite stranice

**Educa (stanje 24.12.2026.):** prijava, katalog, stranica kursa, blog, profil i Dashboard imaju vlastiti izgled preko stilova i malog renderera, bez preklopljenih templejta jezgra, pa nova verzija Moodlea ne traži njihovo ponovno pisanje. Live Customizer i panel za slaganje blokova nisu preneseni: blokovi se dodaju i podešavaju standardnim Moodle uređivanjem, a gotovu početnu stranicu postavlja jedan klik (akademija, škola, firma). Ocjene kurseva i forme su zamijenjene vlastitim dodacima.

### Templejti (mustache)
- [ ] Header `ccn_header_1`..`14` i mobilni `ccn_header_mob_1`..`14`, `ccn_header_mob_user`; varijante za Moodle 4.x u `templates/ccn_mdl_400/`.
- [ ] Footer: 9 opcija, fajlovi `ccn_footer_default`, `_4`, `_8`, `_9`, `_essentials` (mapiranje opcija na fajlove **[?]**).
- [ ] Login: `ccn_login`, `ccn_login_1`..`3`, `ccn_loginform`; `core/loginform`, `core/signup_form_layout`.
- [ ] Ostalo: breadcrumb, preloader, modali (popup login/pretraga), jezički meni, social ikone, korisnički meni i popup, ikona pretrage, global search, blog liste 4-6, tag index, dashboard/focus/clean/minimal/my, dashboard pločice.
- [ ] Preklopljeni templejti jezgra: `core/*`, `core_calendar/*`, `core_course/*` (uklj. modchooser, activity navigation, coursecard), `core_form`, `core_message/*` (cijeli message drawer), `core_tag`, `mod_forum`, `theme_boost/*`, `block_myoverview`, `block_recentlyaccessedcourses`, `block_starredcourses`.

### Rendereri i klase
- [ ] `core_renderer` (logotipi, favicon, meta tagovi, jezički i custom meni, korisnički meni, omotač bloka s Live Customizer dugmetom, naslovi), `core_renderer_maintenance`.
- [ ] `core/course_renderer` (katalog grid/list, kategorije, kartice kurseva, pretraga kurseva, navigacija sekcija i aktivnosti, liste na naslovnici).
- [ ] `core/tag_renderer`, `core_user/myprofile/renderer`, `mod_forum_renderer`, `block_myoverview_renderer`, `icon_system_fontawesome`, `navigation/primary`, `renderers/blog_renderer` (6 stilova), `format_topics_renderer` (sklopive sekcije; nije utvrđeno da li se na 4.x uopšte učitava **[?]**), `admin_settingspage_tabs`.

### Vlastite stranice i tokovi
- [ ] **Login**: 4 rasporeda, popup login u headeru (`ccn_loginform.php`), pozadinska slika.
- [ ] **Registracija**: Moodle e-mail samoregistracija s preklopljenim layoutom; link se prikazuje ako je registracija uključena. `ccn_registrationform.php` je prazan fajl. `user_custf_other` premješta vlastita polja profila u "General".
- [ ] **Globalna pretraga**: ikona/polje u headeru i 2 bloka; vodi na `/search/index.php`.
- [ ] **Katalog i stranica kursa**: grid/list, filteri (plaćeno, ocjena), 3 stila stranice kursa, rasporedi Frontend/Dashboard/Focus, sadržaj samo za upisane, blokovi samo na glavnoj stranici, navigacija aktivnosti, datum početka i kategorija u zaglavlju. **Educa:** Moodleov katalog i stranica kursa; `coursegrid`, `coursestyle` (3 stila), `cardprice`, `cardrating`, `cardparticipants`, `cardupdated`, `showcoursecategory`, `showcoursestart`, `activitynavigation`, `quietactivities` (raspored Focus). Filtriranje daje blok Tražilica kurseva.
- [ ] **Događaji**: nema posebne stranice; sastavlja se od blokova porodice I i preklopljenog kalendara.
- [ ] **Ocjene**: `ccn/form_handler/ccn_rate_course.php` (`id`, `rating`); upis ili izmjena u `theme_edumy_courserate`.
- [ ] **Korisnički profil**: vlastiti raspored (frontend ili dashboard), socijalni linkovi, kursevi koje predaje, brojač pregleda profila (`theme_edumy_counter`, čuva IP). **Educa:** Moodle profil, uz `profilecourses` (kursevi koje predaje) i `profileviews` (broj pregleda bez IP adresa). Socijalni linkovi preko Moodle vlastitih polja profila; vlastiti rasporedi nisu preneseni.
- [ ] **Dashboard / Moji kursevi**: ljuska s lijevom ladicom, 4 pločice, ljepljivi header i ladica, dark mode (klasa `ccnDarkMode` na klijentu; trajno pamćenje nije potvrđeno **[?]**).
- [ ] **Ostalo**: meni postavki stranice (`page_settings_controls`), back-to-top, preloader, jezički meni, RTL za arapski **[?]**.
- [ ] **Live Customizer**: dugme na bloku vodi na `ccn_visualize_block.php` (pregled), `ccn_lcvb_updresp.php` (render), `ccn_lcvb_upd.php` (snimanje JSON-om) i `visualize/src/main.js|css` (izgrađen bundle oko 700 KB; izvorni kod UI-ja nije nađen **[?]**).
- [ ] **Panel za slaganje blokova**: `ccn_lcvb_construct.php` (JSON regija i blokova, galerija dostupnih blokova sa sličicama). Njegovo uključivanje je zakomentarisano u `ccn_themehandler.php`, a fajlovi `_MOVED_TO_SKOLA*` su ostaci: tretirati kao neaktivno.

## 7. Tabele baze

| Tabela | Kolone | Upotreba |
|---|---|---|
| `theme_edumy_courserate` | id, course, user, rating | ocjene kurseva |
| `theme_edumy_counter` | id, course, ip, time | pregledi profila (kolona `course` se koristi kao ID korisnika) |
| `theme_edumy_stats` | id, course, time, currenttime, sum | upotreba nije nađena **[?]** |
| `theme_edumy` | id | upotreba nije nađena **[?]** |
| `cocoon_form_builder_forms` | id, title, json, data, url, confirm_message, recipients, status, ajax | forme (plugin) |
| `cocoon_form_builder` | id | upotreba nije nađena **[?]** |
| `report_coursestats` | id, courseid, prev_usage_type, curr_usage_type, last_update, categoryid | izvještaj |

Imena `cocoon_form_builder*` ne prate Frankenstyle prefiks (`local_...`). Tema nema `db/access.php` (nema vlastitih capabilities) ni privacy provider.

## 8. Lokalni i report pluginovi

| Plugin | Verzija | Autor / copyright | Samostalno objavljen? | Funkcije |
|---|---|---|---|---|
| `local_cocoon_form_builder` | 1.0.0 (2021060824) | Cocoon, XTRA Enterprises Ltd. (2021) | Nije nađen trag; izgleda kao dio paketa teme **[?]** | React drag-and-drop graditelj formi (samo izgrađen `builder/main.js`), lista/uređivanje/brisanje, primaoci, potvrdna poruka, auto-odgovor s prilozima, AJAX; admin stranica `manage.php` (`moodle/site:config`). |
| `local_contact` | 1.0.0 (2019111700) | Michael Milette, TNG Consulting Inc. (2015-2019) | Da (GitHub `michael-milette/moodle-local_contact`), GPL v3 | Obrada kontakt formi e-mailom; postavke `recipient_list`, `loginrequired`, `nosubjectsitename`, `recapchainfo`, `norecaptcha`; reCAPTCHA; privacy provider. |
| `report_coursestats` | v2.8 (2019101801) | Paulo Jr. (2017), UFLA | Da (moodle.org plugins) | Statistika tipova korištenja kurseva, grafikoni, po kategoriji, CSV izvoz; event observer. |
| `report_overviewstats` | v1.3 (2019111900) | David Mudrák (2013) | Da (moodle.org plugins) | Prijave po danu, zemlje, jezici, kursevi po kategoriji/veličini, upisi; capability `report/overviewstats:view`; YUI grafikoni. |

Tri tuđa plugina ne treba forkati pod vlastitim brendom: preporuka je instalirati aktuelne izvorne verzije (kompatibilnost s 4.5/5.x provjeriti **[?]**) i zadržati njihove copyright oznake. `local_contact` je zavisnost blokova s formama i pretplatom.

Ugrađene biblioteke trećih strana: PHPMailer (kopija u `blocks/cocoon_form/phpmailer/`, iako ga Moodle već ima), jQuery pluginovi, Bootstrap, Swiper, Chart.js, ikonski fontovi i dr. Svaka ima vlastitu licencu; popisati u `thirdpartylibs.xml`.

## 9. Sigurnost originala

Nalazi o sigurnosti originalnog paketa namjerno nisu u ovom javnom repozitoriju: opisuju nepopravljene propuste tuđeg softvera. PROJEKTRA ih čuva lokalno.

## 10. Kompatibilnost s Moodle 4.5 / 5.x (uočeni rizici, lista nije potpuna)

- Bootstrap 4 `data-toggle` i BS4 klase (Moodle 5.0 koristi Bootstrap 5); tema nosi i vlastiti Bootstrap CSS/JS.
- Globalni jQuery skripti preko `$THEME->javascripts` i inline `<script>` u blokovima; prebaciti na ES/AMD module.
- Korisnička polja `icq`, `skype`, `yahoo`, `aim`, `msn` uklonjena su iz jezgra (od 3.11), a handler ih još čita.
- `format_topics_renderer`, `print_error`, `BLOCK_ADDBLOCK_POSITION_FLATNAV`, `theme_overridden_renderer_factory` preklopi: provjeriti **[?]**.
- Preklopljeni templejti jezgra (naročito message drawer, myoverview, modchooser) zastarjeli su za 4.5/5.x; preklapati što manje.
- `version.php` blokova traži vrlo stare verzije (od Moodle 2.0); dodati `requires`/`supported`, Privacy API i testove.
- Moodle 5.1 uvodi `public/` direktorij; provjeriti relativne putanje do `config.php` u samostalnim skriptama **[?]**.

## 11. Nije utvrđeno / nije pregledano

- Ponašanje u pregledniku, izgled, responzivnost, RTL: ništa nije pokrenuto.
- `Demo Installation` (baza, moodledata, demo sadržaj) i `For Developers` nisu pregledani.
- Minificirani/izgrađeni JS (Form Builder, Live Customizer) nije analiziran iznutra, pa njihove detaljne funkcije treba popisati na živoj instalaciji originala.
- Dokumentacija opisuje PayPal upis; course handler i `myorders` čitaju metode upisa s cijenom (uklj. PayPal i Stripe). `enrol_paypal` se povlači iz novijeg jezgra, pa računati na `enrol_fee` i payment gateway **[?]**.

## Grupe za portanje

Prvo tanak vertikalni rez kroz sve slojeve, zatim grupe po zajedničkom obrascu.

0. **Temelj i pravni okvir**: ime komponente, GPL zaglavlja sa zadržanim Cocoon copyrightom i oznakom forka, popis biblioteka, vlastiti dizajn sistem (bez originalnog CSS-a i grafika), CI s testovima.
1. **Vertikalni rez**: jezgro teme (nasljeđivanje Boosta, layouti, 6 regija, 1 header, 1 footer, logo/boje/fontovi), zajednička osnova blokova (primjenjivost, razmaci i klase, ponovljive stavke, pluginfile, privacy, backup/restore) i dio porodice **K**: `about_1`, `features`, `accordion`, `custom_html`. Provjera na 4.5 i 5.x.
2. **Vizuelni uvod**: B (hero), A (slideri), D (testimonijali), C (parallax/pretplata) uz jedan zajednički karusel modul.
3. **Katalog**: course handler (cijene, upisi, ocjene), F, G, course renderer (grid/list, filteri).
4. **Stranica kursa**: H, 3 stila, Dashboard/Focus rasporedi, ocjene (nova sigurna implementacija).
5. **Ostali sadržaj**: ostatak K, E, J (6 stilova bloga), I, N.
6. **Varijante ljuske**: svi headeri, footeri i login rasporedi, breadcrumb, preloader, social, sve postavke.
7. **Korisnički dio**: profil, dashboard pločice, M, dark mode, stilovi poruka, kalendara, foruma i tagova.
8. **Forme**: L, novi Form Builder (sigurnost od nule) i integracija `local_contact`.
9. **Live Customizer** (najveći rizik: izvorni kod UI-ja nije dostupan, piše se iznova) i migracija konfiguracija sa starih instalacija ako je potrebna.

Odluka koju treba donijeti prije grupe 1: zadržati imena `block_cocoon_*`, tabele i nazive polja (lakša migracija postojećih sajtova) ili preimenovati pod vlastiti brend (tada treba migracioni alat).
