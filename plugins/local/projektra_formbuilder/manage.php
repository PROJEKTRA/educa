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
 * Lists the forms, adds new ones and deletes them.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_projektra_formbuilder');
$context = context_system::instance();
require_capability('local/projektra_formbuilder:manage', $context);

$delete = optional_param('delete', 0, PARAM_INT);
if ($delete) {
    require_sesskey();
    \local_projektra_formbuilder\manager::delete_form($delete);
    redirect($PAGE->url);
}

$mform = new \local_projektra_formbuilder\form\create_form($PAGE->url);
$data = $mform->get_data();
if ($data) {
    \local_projektra_formbuilder\manager::create_form($data->name, $data->definition);
    redirect($PAGE->url);
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pluginname', 'local_projektra_formbuilder'));
$forms = $DB->get_records('local_projektra_forms', null, 'name ASC');
if ($forms) {
    $table = new html_table();
    $table->head = [get_string('formname', 'local_projektra_formbuilder'), 'ID', ''];
    foreach ($forms as $form) {
        $submissions = html_writer::link(
            new moodle_url('/local/projektra_formbuilder/submissions.php', ['id' => $form->id]),
            get_string('submissions', 'local_projektra_formbuilder')
        );
        $remove = html_writer::link(
            new moodle_url($PAGE->url, ['delete' => $form->id, 'sesskey' => sesskey()]),
            get_string('delete')
        );
        $table->data[] = [s($form->name), (int) $form->id, $submissions . ' | ' . $remove];
    }
    echo html_writer::table($table);
}
$mform->display();
echo $OUTPUT->footer();
