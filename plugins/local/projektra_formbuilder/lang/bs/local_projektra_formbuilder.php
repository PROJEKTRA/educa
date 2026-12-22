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
$string['definition'] = 'Polja';
$string['definition_help'] = 'Jedno polje u redu: tip|naziv|oznaka|obavezno|opcije. ' .
    'Tipovi: text, email, textarea, select, checkbox. ' .
    'Obavezno je 1 ili 0. Opcije polja select odvajaju se zarezima. Primjer: email|email|Vaša e-pošta|1';
$string['error_invalidemail'] = 'Adresa e-pošte nije ispravna.';
$string['error_nofields'] = 'Nije pronađeno nijedno ispravno polje. U svakom redu koristite tip|naziv|oznaka|obavezno|opcije.';
$string['error_required'] = 'Popunite sva obavezna polja.';
$string['error_toomany'] = 'Poslano je previše poruka. Pokušajte kasnije.';
$string['formname'] = 'Naziv forme';
$string['pluginname'] = 'PROJEKTRA graditelj formi';
$string['privacy:metadata'] = 'Graditelj formi sprema poslane forme.';
$string['privacy:metadata:data'] = 'Poslane vrijednosti. Poruke gostiju se spremaju s korisnikom 0, ' .
    'ne mogu se povezati s osobom i ne izvoze se niti brišu po korisniku.';
$string['privacy:metadata:formid'] = 'Forma koja je poslana.';
$string['privacy:metadata:timecreated'] = 'Kada je forma poslana.';
$string['privacy:metadata:userid'] = 'Prijavljeni korisnik koji je poslao formu, ili 0 za gosta.';
$string['projektra_formbuilder:manage'] = 'Upravljanje formama i čitanje poslanih podataka';
$string['submissions'] = 'Poslano';
$string['submit'] = 'Pošalji';
$string['submitted'] = 'Hvala, vaša poruka je poslana.';
