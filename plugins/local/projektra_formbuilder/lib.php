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
 * Callbacks of Moodle: the chosen check also guards the forms of signing up and of a forgotten password, when the
 * administrator asks for it.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Adds the widget to a form of Moodle's own.
 *
 * @param MoodleQuickForm $mform The form.
 */
function local_projektra_formbuilder_add_captcha($mform): void {
    if (empty(get_config('local_projektra_formbuilder', 'captchasite'))) {
        return;
    }
    $widget = \local_projektra_formbuilder\captcha::widget();
    if ($widget !== '') {
        $mform->addElement('static', 'projektracaptcha', '', $widget);
    }
}

/**
 * The error of a form of Moodle's own whose request carries no good answer.
 *
 * @return array Errors by element.
 */
function local_projektra_formbuilder_captcha_errors(): array {
    if (empty(get_config('local_projektra_formbuilder', 'captchasite'))) {
        return [];
    }
    if (\local_projektra_formbuilder\captcha::request_passes()) {
        return [];
    }
    return ['projektracaptcha' => get_string('error_captcha', 'local_projektra_formbuilder')];
}

/**
 * The form of signing up.
 *
 * @param MoodleQuickForm $mform The form.
 */
function local_projektra_formbuilder_extend_signup_form($mform): void {
    local_projektra_formbuilder_add_captcha($mform);
}

/**
 * Checks the form of signing up.
 *
 * @param array $data Submitted data.
 * @return array Errors by element.
 */
function local_projektra_formbuilder_validate_extend_signup_form($data): array {
    return local_projektra_formbuilder_captcha_errors();
}

/**
 * The form of a forgotten password.
 *
 * @param MoodleQuickForm $mform The form.
 */
function local_projektra_formbuilder_extend_forgot_password_form($mform): void {
    local_projektra_formbuilder_add_captcha($mform);
}

/**
 * Checks the form of a forgotten password.
 *
 * @param array $data Submitted data.
 * @return array Errors by element.
 */
function local_projektra_formbuilder_validate_extend_forgot_password_form($data): array {
    return local_projektra_formbuilder_captcha_errors();
}
