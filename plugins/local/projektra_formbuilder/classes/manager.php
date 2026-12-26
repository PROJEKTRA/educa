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

namespace local_projektra_formbuilder;

/**
 * Stores forms and their submissions.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class manager {
    /** @var int Most submissions accepted per form in one hour. */
    const HOURLYLIMIT = 200;

    /**
     * Saves a new form.
     *
     * @param string $name Name of the form.
     * @param string $definition Definition text.
     * @return int Id of the form.
     */
    public static function create_form(string $name, string $definition): int {
        global $DB;

        $now = time();
        return $DB->insert_record('local_projektra_forms', (object) [
            'name' => clean_param($name, PARAM_TEXT),
            'definition' => $definition,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    /**
     * Deletes a form with its submissions.
     *
     * @param int $formid Id of the form.
     */
    public static function delete_form(int $formid): void {
        global $DB;

        $DB->delete_records('local_projektra_formsubs', ['formid' => $formid]);
        $DB->delete_records('local_projektra_forms', ['id' => $formid]);
    }

    /**
     * Stores a submission of a form.
     *
     * @param \stdClass $form Form record.
     * @param array $raw Submitted values by field name.
     * @param int $userid User id, or 0 for a guest.
     * @return array Errors by field name; empty when stored; a 'toomany' error when the hourly limit is reached.
     */
    public static function submit(\stdClass $form, array $raw, int $userid): array {
        global $DB;

        $fields = definition::parse($form->definition);
        [$values, $errors] = definition::validate($fields, $raw);
        if ($errors) {
            return $errors;
        }
        $since = time() - HOURSECS;
        $recent = $DB->count_records_select('local_projektra_formsubs', 'formid = ? AND timecreated > ?', [$form->id, $since]);
        if ($recent >= self::HOURLYLIMIT) {
            return ['form' => 'toomany'];
        }
        $DB->insert_record('local_projektra_formsubs', (object) [
            'formid' => $form->id,
            'userid' => $userid,
            'data' => json_encode($values),
            'timecreated' => time(),
        ]);
        return [];
    }
}
