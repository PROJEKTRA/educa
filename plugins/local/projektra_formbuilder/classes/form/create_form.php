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

namespace local_projektra_formbuilder\form;

/**
 * Form for adding a form.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class create_form extends \moodleform {
    /**
     * Defines the fields.
     */
    protected function definition(): void {
        $mform = $this->_form;
        $mform->addElement('text', 'name', get_string('formname', 'local_projektra_formbuilder'), ['size' => 50]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addElement('textarea', 'definition', get_string('definition', 'local_projektra_formbuilder'), 'rows="8" cols="60"');
        $mform->setType('definition', PARAM_RAW);
        $mform->addRule('definition', null, 'required', null, 'client');
        $mform->addHelpButton('definition', 'definition', 'local_projektra_formbuilder');
        $this->add_action_buttons(false, get_string('addform', 'local_projektra_formbuilder'));
    }

    /**
     * Checks that the definition describes at least one field.
     *
     * @param array $data Submitted data.
     * @param array $files Submitted files.
     * @return array Errors by element name.
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        if (!\local_projektra_formbuilder\definition::parse($data['definition'])) {
            $errors['definition'] = get_string('error_nofields', 'local_projektra_formbuilder');
        }
        return $errors;
    }
}
