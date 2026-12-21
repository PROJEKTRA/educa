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
 * Settings form of the Accordion block.
 *
 * @package    block_educa_accordion
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Settings form of the Accordion block.
 *
 * @package    block_educa_accordion
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_accordion_edit_form extends \local_educacore\block\edit_form {
    /**
     * Title, number of items and the items.
     *
     * @param MoodleQuickForm $mform The form.
     */
    protected function content_definition($mform): void {
        $component = 'block_educa_accordion';

        $mform->addElement('text', 'config_title', get_string('title', $component));
        $mform->setType('config_title', PARAM_TEXT);
        $mform->setDefault('config_title', get_string('defaulttitle', $component));

        $counts = array_combine(range(1, block_educa_accordion::MAXITEMS), range(1, block_educa_accordion::MAXITEMS));
        $mform->addElement('select', 'config_slidesnumber', get_string('itemcount', $component), $counts);
        $mform->setDefault('config_slidesnumber', 4);

        $options = ['maxfiles' => EDITOR_UNLIMITED_FILES, 'context' => $this->block->context];
        for ($i = 1; $i <= block_educa_accordion::MAXITEMS; $i++) {
            $mform->addElement('header', 'config_item' . $i, get_string('item', $component, $i));
            $mform->addElement('text', 'config_title' . $i, get_string('itemtitle', $component));
            $mform->setType('config_title' . $i, PARAM_TEXT);
            $mform->addElement('editor', 'config_text' . $i, get_string('itemtext', $component), null, $options);
            $mform->setType('config_text' . $i, PARAM_RAW); // Cleaned when the block is displayed.
        }
    }
}
