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

$quiet = theme_educa_is_quiet($PAGE);
$fullwidthtop = $quiet ? '' : theme_educa_region_html($OUTPUT, $PAGE, 'fullwidth-top');
$tiles = $PAGE->pagetype === 'my-index' ? theme_educa_dashboard_tiles($PAGE->theme) : '';
$work = $quiet ? '' : theme_educa_work_html($PAGE);
// The footer of the settings follows the blocks. Boost's own footer is a popover behind the help button.
$fullwidthbottom = $quiet ? '' : theme_educa_region_html($OUTPUT, $PAGE, 'fullwidth-bottom')
    . theme_educa_footer_html($PAGE->theme) . theme_educa_tabbar_html($PAGE->theme);
$fullwidthbottom .= theme_educa_login_dialog_html($PAGE) . theme_educa_liveedit_html($PAGE);
$fullwidthbottom .= theme_educa_side_column_html($PAGE);
$left = $quiet ? '' : theme_educa_region_html($OUTPUT, $PAGE, 'left');
$hero = theme_educa_opens_hero($fullwidthtop);
$OUTPUT->educa_hero($hero);
// Moodle shows its messages in the content, which would be far below the blocks.
$messages = $fullwidthtop === '' ? '' : theme_educa_messages_html($OUTPUT);
// While the page is edited, the tools of the blocks need the place at the top. A message needs it as well.
$over = $PAGE->pagelayout === 'frontpage' && !$PAGE->user_is_editing() && $messages === '';
$OUTPUT->educa_header_over($over && theme_educa_opens_dark($fullwidthtop));

ob_start();
require($CFG->dirroot . '/theme/boost/layout/drawers.php');
$titlefirst = in_array('educa-band', theme_educa_page_classes($PAGE, $hero), true);
$html = theme_educa_insert_regions(
    ob_get_clean(),
    $messages . $fullwidthtop,
    $fullwidthbottom,
    $tiles . $work,
    $titlefirst,
    $left
);
echo theme_educa_insert_header($html, theme_educa_strip_html($PAGE->theme), theme_educa_header_tools($PAGE->theme));
