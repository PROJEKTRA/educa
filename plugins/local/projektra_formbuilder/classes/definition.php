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
 * Reads and checks the definition of a form.
 *
 * One field per line: type|name|label|required|options. Types are text, email, textarea, select and checkbox.
 * The options of a select are separated by commas.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class definition {
    /** @var string[] Field types that are allowed. */
    const TYPES = ['text', 'email', 'textarea', 'select', 'checkbox'];

    /** @var int Longest accepted value of a field. */
    const MAXLENGTH = 2000;

    /**
     * Fields described by the text. Lines that are not valid are skipped.
     *
     * @param string $text Definition.
     * @return array List of arrays with type, name, label, required and options.
     */
    public static function parse(string $text): array {
        $fields = [];
        $names = [];
        foreach (preg_split('/\R/', $text) as $line) {
            $parts = array_map('trim', explode('|', $line));
            $type = strtolower($parts[0]);
            $name = isset($parts[1]) ? substr(preg_replace('/[^a-z0-9_]/', '', strtolower($parts[1])), 0, 30) : '';
            $label = $parts[2] ?? '';
            if (!in_array($type, self::TYPES, true) || $name === '' || $label === '' || isset($names[$name])) {
                continue;
            }
            $names[$name] = true;
            $options = [];
            if ($type === 'select' && !empty($parts[4])) {
                $options = array_values(array_filter(array_map('trim', explode(',', $parts[4])), 'strlen'));
            }
            if ($type === 'select' && !$options) {
                continue;
            }
            $fields[] = [
                'type' => $type,
                'name' => $name,
                'label' => clean_param($label, PARAM_TEXT),
                'required' => !empty($parts[3]) && $parts[3] !== '0',
                'options' => array_map(fn($option) => clean_param($option, PARAM_TEXT), $options),
            ];
        }
        return $fields;
    }

    /**
     * Checks the submitted values against the fields.
     *
     * @param array $fields Fields from parse().
     * @param array $raw Submitted values by field name.
     * @return array The clean values by name and the errors by name.
     */
    public static function validate(array $fields, array $raw): array {
        $values = [];
        $errors = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            $input = $raw[$name] ?? '';
            $input = is_scalar($input) ? trim((string) $input) : '';
            switch ($field['type']) {
                case 'email':
                    $value = clean_param($input, PARAM_EMAIL);
                    break;
                case 'select':
                    $value = in_array($input, $field['options'], true) ? $input : '';
                    break;
                case 'checkbox':
                    $value = $input === '' || $input === '0' ? '0' : '1';
                    break;
                default:
                    $value = clean_param($input, PARAM_TEXT);
            }
            if ($field['type'] === 'email' && $input !== '' && $value === '') {
                $errors[$name] = 'invalidemail';
            }
            if (\core_text::strlen($value) > self::MAXLENGTH) {
                $value = \core_text::substr($value, 0, self::MAXLENGTH);
            }
            if ($field['required'] && ($value === '' || ($field['type'] === 'checkbox' && $value === '0'))) {
                // A wrong address is not a missing one.
                $errors[$name] ??= 'required';
            }
            $values[$name] = $value;
        }
        return [$values, $errors];
    }
}
