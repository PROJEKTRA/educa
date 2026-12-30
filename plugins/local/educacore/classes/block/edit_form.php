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

    /** @var \block_base|null The block whose settings are open: its page holds the other blocks of that page. */
    public static $open = null;

    /**
     * Fills the editors and the file managers with the stored values.
     *
     * @param \stdClass $defaults Block instance data.
     */
    public function set_data($defaults) {
        self::$open = $this->block;
        // A block that was never configured opens with its example content, ready to be changed and saved.
        if ($this->block instanceof items_block) {
            $this->block->use_sample();
        }
        $config = $this->block->config;
        $stored = [];
        foreach ($this->block->editors() as $field => $info) {
            $component = $this->block->component();
            editor::prepare($defaults, $config, $field, $this->block->context, $component, $info['area'], $info['itemid']);
            if (is_object($config) && isset($config->$field)) {
                $stored[$field] = $config->$field;
                // The parent would otherwise overwrite the prepared editor value.
                unset($config->$field);
            }
        }
        $this->prepare_files($defaults);

        parent::set_data($defaults);

        foreach ($stored as $field => $value) {
            $config->$field = $value;
        }
    }

    /**
     * Prepares the draft areas of file managers.
     *
     * @param \stdClass $defaults Block instance data.
     */
    protected function prepare_files($defaults): void {
    }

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
