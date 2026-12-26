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
 * Adds the form builder to the site administration.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Moodle 4.5 creates the category of local plugins only for administrators.
$ADMIN->add($ADMIN->locate('localplugins') ? 'localplugins' : 'root', new admin_externalpage(
    'local_projektra_formbuilder',
    get_string('pluginname', 'local_projektra_formbuilder'),
    new moodle_url('/local/projektra_formbuilder/manage.php'),
    'local/projektra_formbuilder:manage'
));
