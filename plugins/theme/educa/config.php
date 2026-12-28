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
 * Theme configuration.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 theme by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/lib.php');

$THEME->name = 'educa';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->usefallback = true;
$THEME->javascripts_footer = ['tracks', 'blocks'];
// The SCSS callbacks of Boost run through the parent chain; the ones named here only add to them.
$THEME->scss = function ($theme) {
    return theme_educa_get_main_scss_content($theme);
};
$THEME->prescsscallback = 'theme_educa_get_pre_scss';
$THEME->extrascsscallback = 'theme_educa_get_extra_scss';
$THEME->csspostprocess = 'theme_educa_dark_css';
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->activityheaderconfig = ['notitle' => true];

// Layouts that offer the Educa block regions. All others are inherited from Boost. The drawer comes first: Moodle puts the
// navigation of a quiz, the media of a lesson and the clock of an assignment into the first region of the page.
$regions = ['side-pre', 'fullwidth-top', 'above-content', 'below-content', 'fullwidth-bottom', 'left'];
$layouts = [
    'standard' => [],
    'course' => ['langmenu' => true],
    'coursecategory' => [],
    'incourse' => [],
    'frontpage' => ['nonavbar' => true],
    'mycourses' => ['nonavbar' => true],
    'mydashboard' => ['nonavbar' => true, 'langmenu' => true],
    'mypublic' => [],
];
foreach ($layouts as $name => $options) {
    $THEME->layouts[$name] = [
        'file' => 'drawers.php',
        'regions' => $regions,
        'defaultregion' => 'side-pre',
        'options' => $options,
    ];
}

// Administration, report and plain pages keep the regions of Boost; the theme layout adds the footer of the settings.
foreach (['base' => [], 'admin' => ['side-pre'], 'report' => ['side-pre']] as $name => $boostregions) {
    $THEME->layouts[$name] = ['file' => 'drawers.php', 'regions' => $boostregions];
    if ($boostregions) {
        $THEME->layouts[$name]['defaultregion'] = 'side-pre';
    }
}
