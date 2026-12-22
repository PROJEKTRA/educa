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
 * Lists the submissions of a form.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

$id = required_param('id', PARAM_INT);
$url = new moodle_url('/local/projektra_formbuilder/submissions.php', ['id' => $id]);
admin_externalpage_setup('local_projektra_formbuilder', '', null, $url);
require_capability('local/projektra_formbuilder:manage', context_system::instance());

$form = $DB->get_record('local_projektra_forms', ['id' => $id], '*', MUST_EXIST);
$fields = \local_projektra_formbuilder\definition::parse($form->definition);

echo $OUTPUT->header();
echo $OUTPUT->heading(s($form->name));
$table = new html_table();
$table->head = array_merge([get_string('date')], array_map(fn($field) => s($field['label']), $fields));
foreach ($DB->get_records('local_projektra_formsubs', ['formid' => $id], 'timecreated DESC', '*', 0, 500) as $row) {
    $values = json_decode($row->data, true) ?: [];
    $cells = [userdate($row->timecreated)];
    foreach ($fields as $field) {
        $cells[] = s((string) ($values[$field['name']] ?? ''));
    }
    $table->data[] = $cells;
}
echo html_writer::table($table);
echo $OUTPUT->footer();
