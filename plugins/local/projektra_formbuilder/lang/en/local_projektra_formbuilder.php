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

$string['addform'] = 'Add form';
$string['cachedef_captchaused'] = 'Answered tasks of the site\'s own check that a person is writing';
$string['captcha'] = 'Check that a person is writing';
$string['captcha_builtin'] = 'The site\'s own check (no outside service, no keys)';
$string['captcha_desc'] = 'A check on the forms of blocks. Visitors who are not logged in are asked. The site\'s own ' .
    'check lets the browser of the visitor do a short calculation: nothing is sent to an ' .
    'outside server, no cookie is set and nobody has to solve a puzzle; it stops simple ' .
    'robots and makes many attempts costly. An outside service learns the network address of ' .
    'the visitor; its script is fetched only when a visitor starts to use a form. Without a ' .
    'choice, or without both keys of a service, the forms keep their hidden trap field and ' .
    'their hourly limit.';
$string['captcha_done'] = 'Checked: you can send the form.';
$string['captcha_none'] = 'None (hidden trap field and hourly limit only)';
$string['captcha_working'] = 'Checking that a person is writing…';
$string['captchalogin'] = 'Also on logging in, in place of Moodle\'s reCAPTCHA';
$string['captchalogin_desc'] = 'Shows the chosen check in the forms for logging in and tests it before the password. ' .
    'Moodle\'s own reCAPTCHA on logging in is not shown while this is on; its setting stays ' .
    'as it is. Logging in of the mobile app, of web services and through another site (single ' .
    'sign-on) is not checked. If a wrong key locks everybody out, add this line to config.php: ' .
    '$CFG->forced_plugin_settings[\'local_projektra_formbuilder\'][\'captchalogin\'] = 0;';
$string['captchasecret'] = 'Secret key';
$string['captchasecret_desc'] = 'The secret key of the chosen service. For Google reCAPTCHA both keys may stay empty: ' .
    'the keys of Moodle\'s own reCAPTCHA setting are used then.';
$string['captchasite'] = 'Also on signing up and on a forgotten password';
$string['captchasite_desc'] = 'Shows the chosen check on Moodle\'s forms for signing up and for a forgotten password ' .
    'as well. Moodle\'s own reCAPTCHA on these two forms is not shown while this is on; its ' .
    'settings stay as they are.';
$string['captchasitekey'] = 'Site key';
$string['captchasitekey_desc'] = 'The public key of the chosen service.';
$string['definition'] = 'Fields';
$string['definition_help'] = 'One field per line: type|name|label|required|options. ' .
    'Types: text, email, textarea, select, checkbox. ' .
    'Required is 1 or 0. Options of a select are separated by commas. Example: email|email|Your email|1';
$string['error_captcha'] = 'Please confirm that you are a person and send the form again.';
$string['error_invalidemail'] = 'The email address is not valid.';
$string['error_nofields'] = 'No valid field was found. Use type|name|label|required|options on each line.';
$string['error_required'] = 'Please fill in all required fields.';
$string['error_toomany'] = 'Too many messages were sent. Please try again later.';
$string['formname'] = 'Name of the form';
$string['pluginname'] = 'PROJEKTRA form builder';
$string['privacy:metadata'] = 'The form builder stores the submissions of forms.';
$string['privacy:metadata:captcha'] = 'When the administrator has chosen a check of an outside service, the answer of a ' .
    'visitor is sent to that service. The site\'s own check sends nothing.';
$string['privacy:metadata:captcha:address'] = 'The network address of the visitor.';
$string['privacy:metadata:captcha:answer'] = 'The answer that the widget of the service has given the visitor.';
$string['privacy:metadata:data'] = 'The values that were submitted. Submissions of guests are stored with user 0, ' .
    'cannot be linked to a person and are not exported or erased by user.';
$string['privacy:metadata:formid'] = 'The form that was submitted.';
$string['privacy:metadata:timecreated'] = 'When the form was submitted.';
$string['privacy:metadata:userid'] = 'The logged-in user who submitted the form, or 0 for a guest.';
$string['projektra_formbuilder:manage'] = 'Manage forms and read their submissions';
$string['protection'] = 'PROJEKTRA forms: protection';
$string['submissions'] = 'Submissions';
$string['submit'] = 'Send';
$string['submitted'] = 'Thank you, your message was sent.';
