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
 * Settings form of the Custom HTML block.
 *
 * @package    block_educa_custom_html
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Settings form of the Custom HTML block.
 *
 * @package    block_educa_custom_html
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_custom_html_edit_form extends \local_educacore\block\edit_form {
    /**
     * Title, text and box style.
     *
     * @param MoodleQuickForm $mform The form.
     */
    protected function content_definition($mform): void {
        $component = 'block_educa_custom_html';

        $mform->addElement('text', 'config_title', get_string('title', $component));
        $mform->setType('config_title', PARAM_TEXT);
        $mform->setDefault('config_title', get_string('defaulttitle', $component));

        $options = ['maxfiles' => EDITOR_UNLIMITED_FILES, 'context' => $this->block->context];
        $mform->addElement('editor', 'config_body', get_string('body', $component), null, $options);
        $mform->setType('config_body', PARAM_RAW); // Cleaned when the block is displayed.

        $radios = [
            $mform->createElement('radio', 'config_style', '', get_string('stylenone', $component), 0),
            $mform->createElement('radio', 'config_style', '', get_string('styleborder', $component), 1),
            $mform->createElement('radio', 'config_style', '', get_string('styleshadow', $component), 2),
        ];
        $mform->addGroup($radios, 'stylegroup', get_string('style', $component), [' '], false);
    }
}
