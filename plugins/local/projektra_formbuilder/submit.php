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
 * Receives a submission of a form shown by a block.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

$formid = required_param('formid', PARAM_INT);
$returnurl = optional_param('returnurl', '/', PARAM_LOCALURL);
$honeypot = optional_param('website', '', PARAM_RAW);

if (!empty($CFG->forcelogin)) {
    require_login();
}
require_sesskey();
$PAGE->set_context(context_system::instance());
$PAGE->set_url('/local/projektra_formbuilder/submit.php');
$form = $DB->get_record('local_projektra_forms', ['id' => $formid], '*', MUST_EXIST);
$return = new moodle_url($returnurl ?: '/');

if ($honeypot !== '') {
    // A person does not see this field; a script that fills every field is told it worked.
    redirect($return, get_string('submitted', 'local_projektra_formbuilder'), null, \core\output\notification::NOTIFY_SUCCESS);
}
if (!\local_projektra_formbuilder\captcha::request_passes()) {
    $message = get_string('error_captcha', 'local_projektra_formbuilder');
    redirect($return, $message, null, \core\output\notification::NOTIFY_ERROR);
}
$raw = [];
foreach (\local_projektra_formbuilder\definition::parse($form->definition) as $field) {
    $raw[$field['name']] = optional_param('f_' . $field['name'], '', PARAM_RAW);
}
$userid = isloggedin() && !isguestuser() ? (int) $USER->id : 0;
$errors = \local_projektra_formbuilder\manager::submit($form, $raw, $userid);
if ($errors) {
    $messages = [];
    foreach (array_unique(array_values($errors)) as $code) {
        $messages[] = get_string('error_' . $code, 'local_projektra_formbuilder');
    }
    redirect($return, implode(' ', $messages), null, \core\output\notification::NOTIFY_ERROR);
}
redirect($return, get_string('submitted', 'local_projektra_formbuilder'), null, \core\output\notification::NOTIFY_SUCCESS);
