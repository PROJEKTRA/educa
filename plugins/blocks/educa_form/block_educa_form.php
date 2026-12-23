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
 * Form block.
 *
 * @package    block_educa_form
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Form block, described by a schema.
 *
 * @package    block_educa_form
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_form extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'title' => ['type' => 'text'],
                'form' => ['type' => 'select', 'options' => $this->form_options()],
            ],
        ];
    }

    /**
     * The chosen form is a record of this site.
     *
     * @return array
     */
    public function id_fields(): array {
        return ['form'];
    }

    /**
     * The forms that can be chosen.
     *
     * @return array Form id => name, with an empty first choice.
     */
    protected function form_options(): array {
        global $DB;

        $options = ['' => get_string('noform', 'block_educa_form')];
        foreach ($DB->get_records('local_projektra_forms', null, 'name ASC', 'id, name') as $form) {
            $options[(string) $form->id] = format_string($form->name);
        }
        return $options;
    }

    /**
     * The fields of the chosen form and the address that receives it.
     *
     * @return array
     */
    protected function template_data(): array {
        global $DB;

        $data = parent::template_data();
        $data['hasform'] = false;
        $formid = (int) ($this->config->form ?? 0);
        $form = $formid ? $DB->get_record('local_projektra_forms', ['id' => $formid]) : false;
        if (!$form) {
            return $data;
        }
        $data['fields'] = [];
        foreach (\local_projektra_formbuilder\definition::parse($form->definition) as $field) {
            $data['fields'][] = [
                'name' => $field['name'],
                'label' => $field['label'],
                'required' => $field['required'],
                'options' => $field['options'],
                'istext' => $field['type'] === 'text',
                'isemail' => $field['type'] === 'email',
                'istextarea' => $field['type'] === 'textarea',
                'isselect' => $field['type'] === 'select',
                'ischeckbox' => $field['type'] === 'checkbox',
            ];
        }
        $data['hasform'] = !empty($data['fields']);
        $data['formid'] = (int) $form->id;
        $data['actionurl'] = (new \moodle_url('/local/projektra_formbuilder/submit.php'))->out(false);
        $data['sesskey'] = sesskey();
        $data['returnurl'] = $this->page->url->out_as_local_url(false);
        return $data;
    }
}
