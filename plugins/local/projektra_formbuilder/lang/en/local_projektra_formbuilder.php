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
$string['definition'] = 'Fields';
$string['definition_help'] = 'One field per line: type|name|label|required|options. ' .
    'Types: text, email, textarea, select, checkbox. ' .
    'Required is 1 or 0. Options of a select are separated by commas. Example: email|email|Your email|1';
$string['error_invalidemail'] = 'The email address is not valid.';
$string['error_nofields'] = 'No valid field was found. Use type|name|label|required|options on each line.';
$string['error_required'] = 'Please fill in all required fields.';
$string['error_toomany'] = 'Too many messages were sent. Please try again later.';
$string['formname'] = 'Name of the form';
$string['pluginname'] = 'PROJEKTRA form builder';
$string['privacy:metadata'] = 'The form builder stores the submissions of forms.';
$string['privacy:metadata:data'] = 'The values that were submitted. Submissions of guests are stored with user 0, ' .
    'cannot be linked to a person and are not exported or erased by user.';
$string['privacy:metadata:formid'] = 'The form that was submitted.';
$string['privacy:metadata:timecreated'] = 'When the form was submitted.';
$string['privacy:metadata:userid'] = 'The logged-in user who submitted the form, or 0 for a guest.';
$string['projektra_formbuilder:manage'] = 'Manage forms and read their submissions';
$string['submissions'] = 'Submissions';
$string['submit'] = 'Send';
$string['submitted'] = 'Thank you, your message was sent.';
