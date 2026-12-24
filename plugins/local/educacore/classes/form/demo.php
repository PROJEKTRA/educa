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

namespace local_educacore\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

use local_educacore\demo\installer;

/**
 * Choice of a demo home page.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class demo extends \moodleform {
    /**
     * Page, language and whether the settings are changed too.
     */
    protected function definition(): void {
        $mform = $this->_form;
        $choices = [];
        foreach (array_keys(installer::PAGES) as $name) {
            $text = get_string('demo_' . $name, 'local_educacore');
            $choices[] = $mform->createElement('radio', 'page', '', $text, $name);
        }
        $mform->addGroup($choices, 'pages', get_string('demo_page', 'local_educacore'), '<br>', false);
        $mform->setDefault('page', installer::current() ?: 'academy');
        $languages = ['en' => 'English', 'bs' => 'Bosanski'];
        $mform->addElement('select', 'lang', get_string('language'), $languages);
        $mform->setDefault('lang', current_language() === 'bs' ? 'bs' : 'en');
        $mform->addElement('advcheckbox', 'settings', '', get_string('demo_settings', 'local_educacore'));
        $mform->setDefault('settings', 1);
        $this->add_action_buttons(false, get_string('demo_install', 'local_educacore'));
    }
}
