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
 * Boost drawers layout with the two full width Educa regions added.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if (!empty($PAGE->theme->settings->categorymenu)) {
    // Only for this request: Boost builds the main menu from the custom menu items.
    $CFG->custommenuitems = trim(($CFG->custommenuitems ?? '') . "\n" . theme_educa_category_menu());
}

$fullwidthtop = theme_educa_region_html($OUTPUT, $PAGE, 'fullwidth-top');
if ($PAGE->pagelayout === 'mydashboard') {
    $fullwidthtop = theme_educa_dashboard_tiles($PAGE->theme) . $fullwidthtop;
}
// The footer of the settings follows the blocks. Boost's own footer is a popover behind the help button.
$fullwidthbottom = theme_educa_region_html($OUTPUT, $PAGE, 'fullwidth-bottom') . theme_educa_footer_html($PAGE->theme);

ob_start();
require($CFG->dirroot . '/theme/boost/layout/drawers.php');
echo theme_educa_insert_regions(ob_get_clean(), $fullwidthtop, $fullwidthbottom);
