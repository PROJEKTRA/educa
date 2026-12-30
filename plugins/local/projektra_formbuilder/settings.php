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
 * Adds the form builder to the site administration.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Moodle 4.5 creates the category of local plugins only for administrators.
$ADMIN->add($ADMIN->locate('localplugins') ? 'localplugins' : 'root', new admin_externalpage(
    'local_projektra_formbuilder',
    get_string('pluginname', 'local_projektra_formbuilder'),
    new moodle_url('/local/projektra_formbuilder/manage.php'),
    'local/projektra_formbuilder:manage'
));

if ($hassiteconfig) {
    // The check that a person is writing. Without a choice the forms keep their hidden trap field and hourly limit.
    $settings = new admin_settingpage(
        'local_projektra_formbuilder_protection',
        get_string('protection', 'local_projektra_formbuilder')
    );
    $ADMIN->add($ADMIN->locate('localplugins') ? 'localplugins' : 'root', $settings);
    $settings->add(new admin_setting_configselect(
        'local_projektra_formbuilder/captcha',
        get_string('captcha', 'local_projektra_formbuilder'),
        get_string('captcha_desc', 'local_projektra_formbuilder'),
        '',
        [
            '' => get_string('captcha_none', 'local_projektra_formbuilder'),
            'builtin' => get_string('captcha_builtin', 'local_projektra_formbuilder'),
            'recaptcha' => 'Google reCAPTCHA v2',
            'hcaptcha' => 'hCaptcha',
            'turnstile' => 'Cloudflare Turnstile',
            'friendlycaptcha' => 'Friendly Captcha',
            'captchafox' => 'CaptchaFox',
        ]
    ));
    $settings->add(new admin_setting_configtext(
        'local_projektra_formbuilder/captchasitekey',
        get_string('captchasitekey', 'local_projektra_formbuilder'),
        get_string('captchasitekey_desc', 'local_projektra_formbuilder'),
        '',
        PARAM_RAW_TRIMMED
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'local_projektra_formbuilder/captchasecret',
        get_string('captchasecret', 'local_projektra_formbuilder'),
        get_string('captchasecret_desc', 'local_projektra_formbuilder'),
        ''
    ));
    $settings->add(new admin_setting_configcheckbox(
        'local_projektra_formbuilder/captchasite',
        get_string('captchasite', 'local_projektra_formbuilder'),
        get_string('captchasite_desc', 'local_projektra_formbuilder'),
        0
    ));
    $settings->add(new admin_setting_configcheckbox(
        'local_projektra_formbuilder/captchalogin',
        get_string('captchalogin', 'local_projektra_formbuilder'),
        get_string('captchalogin_desc', 'local_projektra_formbuilder'),
        0
    ));
}
