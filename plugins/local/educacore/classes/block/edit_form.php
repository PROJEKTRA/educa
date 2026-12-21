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

namespace local_educacore\block;

use local_educacore\spacing;

/**
 * Settings form shared by all Educa blocks.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class edit_form extends \block_edit_form {
    /**
     * Adds the settings specific to one block.
     *
     * @param \MoodleQuickForm $mform The form.
     */
    abstract protected function content_definition($mform): void;

    /**
     * Block settings followed by the shared appearance settings.
     *
     * @param \MoodleQuickForm $mform The form.
     */
    protected function specific_definition($mform) {
        $mform->addElement('header', 'config_header', get_string('blocksettings', 'block'));
        $this->content_definition($mform);

        $mform->addElement('header', 'config_appearance', get_string('appearance', 'local_educacore'));
        $options = spacing::options(get_string('margindefault', 'local_educacore'));
        foreach (['margin_top' => 'margintop', 'margin_bottom' => 'marginbottom'] as $name => $string) {
            $mform->addElement('select', 'config_' . $name, get_string($string, 'local_educacore'), $options);
            $mform->setDefault('config_' . $name, '0');
        }
        $mform->addElement('text', 'config_css_class', get_string('cssclass', 'local_educacore'));
        $mform->setType('config_css_class', PARAM_TEXT);
    }
}
