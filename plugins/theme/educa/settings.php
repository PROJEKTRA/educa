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
 * Theme settings.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 theme by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $fields = [
        new admin_setting_configcolourpicker('theme_educa/brandcolor', get_string('brandcolor', 'theme_educa'),
            get_string('brandcolor_desc', 'theme_educa'), ''),
        new admin_setting_scsscode('theme_educa/scsspre', get_string('rawscsspre', 'theme_educa'),
            get_string('rawscsspre_desc', 'theme_educa'), '', PARAM_RAW),
        new admin_setting_scsscode('theme_educa/scss', get_string('rawscss', 'theme_educa'),
            get_string('rawscss_desc', 'theme_educa'), '', PARAM_RAW),
    ];
    foreach ($fields as $field) {
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }
    $settings->add(new admin_setting_configcheckbox('theme_educa/exposeblocks', get_string('exposeblocks', 'theme_educa'),
        get_string('exposeblocks_desc', 'theme_educa'), 0));
}
