<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.
/**
 * Strings.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addform'] = 'Dodaj formu';
$string['cachedef_captchaused'] = 'Odgovoreni zadaci vlastite provjere sajta da piše osoba';
$string['captcha'] = 'Provjera da piše osoba';
$string['captcha_builtin'] = 'Vlastita provjera sajta (bez vanjskog servisa, bez ključeva)';
$string['captcha_desc'] = 'Provjera na formama blokova. Pita se posjetilac koji nije prijavljen. Vlastita provjera ' .
    'sajta daje pregledniku posjetioca kratak račun: ništa se ne šalje vanjskom serveru, ne ' .
    'postavlja se kolačić i niko ne rješava zagonetku; zaustavlja jednostavne robote i čini ' .
    'mnogo pokušaja skupim. Vanjski servis saznaje mrežnu adresu posjetioca; njegova skripta ' .
    'se dohvata tek kad posjetilac počne koristiti formu. Bez izbora, ili bez oba ključa ' .
    'servisa, forme zadržavaju skriveno polje zamke i ograničenje po satu.';
$string['captcha_done'] = 'Provjereno: možete poslati formu.';
$string['captcha_none'] = 'Nijedna (samo skriveno polje zamke i ograničenje po satu)';
$string['captcha_working'] = 'Provjerava se da piše osoba…';
$string['captchalogin'] = 'I pri prijavi, umjesto Moodleove reCAPTCHA provjere';
$string['captchalogin_desc'] = 'Prikazuje izabranu provjeru u formama za prijavu i provjerava je prije lozinke. ' .
    'Moodleova reCAPTCHA pri prijavi se ne prikazuje dok je ovo uključeno; njena postavka ' .
    'ostaje kakva jeste. Prijava mobilne aplikacije, web servisa i preko drugog sajta ' .
    '(jedinstvena prijava) se ne provjerava. Ako pogrešan ključ zaključa sve, u config.php ' .
    'dodajte red: $CFG->forced_plugin_settings[\'local_projektra_formbuilder\'][\'captchalogin\'] = 0;';
$string['captchasecret'] = 'Tajni ključ';
$string['captchasecret_desc'] = 'Tajni ključ izabranog servisa. Za Google reCAPTCHA oba ključa mogu ostati prazna: ' .
    'tada se koriste ključevi Moodleove vlastite postavke reCAPTCHA.';
$string['captchasite'] = 'I pri registraciji i zaboravljenoj lozinci';
$string['captchasite_desc'] = 'Prikazuje izabranu provjeru i na Moodleovim formama za registraciju i zaboravljenu ' .
    'lozinku. Moodleova vlastita reCAPTCHA na te dvije forme se ne prikazuje dok je ovo ' .
    'uključeno; njene postavke ostaju kakve jesu.';
$string['captchasitekey'] = 'Javni ključ';
$string['captchasitekey_desc'] = 'Javni ključ izabranog servisa.';
$string['definition'] = 'Polja';
$string['definition_help'] = 'Jedno polje u redu: tip|naziv|oznaka|obavezno|opcije. ' .
    'Tipovi: text, email, textarea, select, checkbox. ' .
    'Obavezno je 1 ili 0. Opcije polja select odvajaju se zarezima. Primjer: email|email|Vaša e-pošta|1';
$string['error_captcha'] = 'Potvrdite da ste osoba i pošaljite formu ponovo.';
$string['error_invalidemail'] = 'Adresa e-pošte nije ispravna.';
$string['error_nofields'] = 'Nije pronađeno nijedno ispravno polje. U svakom redu koristite tip|naziv|oznaka|obavezno|opcije.';
$string['error_required'] = 'Popunite sva obavezna polja.';
$string['error_toomany'] = 'Poslano je previše poruka. Pokušajte kasnije.';
$string['formname'] = 'Naziv forme';
$string['pluginname'] = 'PROJEKTRA graditelj formi';
$string['privacy:metadata'] = 'Graditelj formi sprema poslane forme.';
$string['privacy:metadata:captcha'] = 'Kad je administrator izabrao provjeru vanjskog servisa, odgovor posjetioca se šalje ' .
    'tom servisu. Vlastita provjera sajta ne šalje ništa.';
$string['privacy:metadata:captcha:address'] = 'Mrežna adresa posjetioca.';
$string['privacy:metadata:captcha:answer'] = 'Odgovor koji je dodatak servisa dao posjetiocu.';
$string['privacy:metadata:data'] = 'Poslane vrijednosti. Poruke gostiju se spremaju s korisnikom 0, ' .
    'ne mogu se povezati s osobom i ne izvoze se niti brišu po korisniku.';
$string['privacy:metadata:formid'] = 'Forma koja je poslana.';
$string['privacy:metadata:timecreated'] = 'Kada je forma poslana.';
$string['privacy:metadata:userid'] = 'Prijavljeni korisnik koji je poslao formu, ili 0 za gosta.';
$string['projektra_formbuilder:manage'] = 'Upravljanje formama i čitanje poslanih podataka';
$string['protection'] = 'PROJEKTRA forme: zaštita';
$string['submissions'] = 'Poslano';
$string['submit'] = 'Pošalji';
$string['submitted'] = 'Hvala, vaša poruka je poslana.';
