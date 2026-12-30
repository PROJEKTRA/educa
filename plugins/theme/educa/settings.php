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
    require_once($CFG->dirroot . '/theme/educa/lib.php');

    // Moodle prepares a hidden page for every theme, so the theme has to create the visible one itself.
    $settings = new admin_settingpage('themesettingeduca', get_string('configtitle', 'theme_educa'));

    $s = function (string $key): string {
        return get_string($key, 'theme_educa');
    };

    // Not the colour picker: it also accepts colour names, which the text colour cannot be computed from.
    $hex = function (string $name, ?string $title = null, ?string $description = null) use ($s): admin_setting {
        $pattern = '/^(#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}))?$/';
        $title = $title ?? $s($name);
        return new admin_setting_configtext('theme_educa/' . $name, $title, $description ?? $s($name . '_desc'), '', $pattern);
    };

    $fields = [
        new admin_setting_configcolourpicker('theme_educa/brandcolor', $s('brandcolor'), $s('brandcolor_desc'), ''),
        new admin_setting_configcolourpicker('theme_educa/secondarycolor', $s('secondarycolor'), $s('secondarycolor_desc'), ''),
        $hex('gradientstart'),
        $hex('gradientend'),
        new admin_setting_scsscode('theme_educa/scsspre', $s('rawscsspre'), $s('rawscsspre_desc'), '', PARAM_RAW),
        new admin_setting_scsscode('theme_educa/scss', $s('rawscss'), $s('rawscss_desc'), '', PARAM_RAW),
    ];
    foreach ($fields as $field) {
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    // Fonts: delivered with the theme, or from Google when the administrator allows it. An own file below wins.
    $fonts = array_map(fn($font) => $font[0], theme_educa_fonts());
    $googlename = '/^[A-Za-z0-9 ]{0,60}$/';
    $fields = [
        new admin_setting_configselect(
            'theme_educa/textfont',
            $s('textfont'),
            $s('textfont_desc'),
            '',
            ['' => $s('textfont_standard')] + $fonts
        ),
        new admin_setting_configselect(
            'theme_educa/headingfont',
            $s('headingfont'),
            $s('headingfont_desc'),
            '',
            ['' => $s('headingfont_same')] + $fonts
        ),
        new admin_setting_configcheckbox('theme_educa/googlefonts', $s('googlefonts'), $s('googlefonts_desc'), 0),
        new admin_setting_configtext(
            'theme_educa/googletextfont',
            $s('googletextfont'),
            $s('googletextfont_desc'),
            '',
            $googlename
        ),
        new admin_setting_configtext(
            'theme_educa/googleheadingfont',
            $s('googleheadingfont'),
            $s('googleheadingfont_desc'),
            '',
            $googlename
        ),
    ];
    foreach ($fields as $field) {
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    // Files: page background, login background and own fonts. The titles of the pictures are those of Boost.
    $files = [];
    foreach (['backgroundimage', 'loginbackgroundimage'] as $name) {
        $title = get_string($name, 'theme_boost');
        $description = get_string($name . '_desc', 'theme_boost');
        $files[] = new admin_setting_configstoredfile('theme_educa/' . $name, $title, $description, $name);
    }
    foreach (array_keys(theme_educa_font_families()) as $name) {
        $types = ['maxfiles' => 1, 'accepted_types' => ['.woff2']];
        $files[] = new admin_setting_configstoredfile('theme_educa/' . $name, $s($name), $s($name . '_desc'), $name, 0, $types);
    }
    foreach ($files as $field) {
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    $picture = new admin_setting_configstoredfile(
        'theme_educa/headingimage',
        $s('headingimage'),
        $s('headingimage_desc'),
        'headingimage'
    );
    $footerlogo = new admin_setting_configstoredfile(
        'theme_educa/footerlogo',
        $s('footerlogo'),
        $s('footerlogo_desc'),
        'footerlogo',
        0,
        ['maxfiles' => 1, 'accepted_types' => ['.jpg', '.png', '.svg', '.webp']]
    );
    $logo = new admin_setting_configstoredfile(
        'theme_educa/logolight',
        $s('logolight'),
        $s('logolight_desc'),
        'logolight',
        0,
        ['maxfiles' => 1, 'accepted_types' => ['.jpg', '.png', '.svg', '.webp']]
    );
    $height = '/^([2-9][0-9]|1[01][0-9]|120)?$/';
    $menus = ['all' => $s('primarymenu_all'), 'loggedin' => $s('primarymenu_loggedin'), 'none' => $s('primarymenu_none')];
    $style = function (string $kind, int $count) use ($s): admin_setting {
        $list = [];
        for ($i = 1; $i <= $count; $i++) {
            $list[$i] = $i . ' · ' . $s($kind . $i);
        }
        $name = $kind . 'style';
        return new admin_setting_configselect('theme_educa/' . $name, $s($name), $s($name . '_desc'), 1, $list);
    };
    $looks = [
        $style('header', 15),
        $style('footer', 10),
        new admin_setting_configselect('theme_educa/titleband', $s('titleband'), $s('titleband_desc'), 'large', [
            'large' => $s('titleband_large'),
            'small' => $s('titleband_small'),
            'none' => $s('titleband_none'),
        ]),
        $picture,
        new admin_setting_configcheckbox('theme_educa/stockphotos', $s('stockphotos'), $s('stockphotos_desc'), 0),
        $footerlogo,
        $logo,
        new admin_setting_configtext('theme_educa/logoheight', $s('logoheight'), $s('logoheight_desc'), '', $height),
        $hex('headercolour'),
        $hex('footercolour'),
        new admin_setting_configselect('theme_educa/primarymenu', $s('primarymenu'), $s('primarymenu_desc'), 'all', $menus),
        new admin_setting_configcheckbox('theme_educa/breadcrumbcaps', $s('breadcrumbcaps'), '', 0),
    ];
    foreach ($looks as $field) {
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }
    $switches = ['showcoursecategory', 'showcoursestart', 'categorymenu', 'activitynavigation', 'profilecourses', 'profileviews'];
    foreach ($switches as $name) {
        $settings->add(new admin_setting_configcheckbox('theme_educa/' . $name, $s($name), '', 0));
    }
    foreach (['cardprice', 'cardrating', 'cardparticipants', 'cardupdated'] as $name) {
        $settings->add(new admin_setting_configcheckbox('theme_educa/' . $name, $s($name), $s('cards_desc'), 0));
    }
    $quiet = ['' => get_string('no'), 'learners' => $s('quietactivities_learners'), 'all' => $s('quietactivities_all')];
    $settings->add(new admin_setting_configselect(
        'theme_educa/quietactivities',
        $s('quietactivities'),
        $s('quietactivities_desc'),
        '',
        $quiet
    ));
    // Contact details and a button in the top bar.
    $header = [
        'headeremail' => PARAM_EMAIL,
        'headerphone' => PARAM_TEXT,
        'headerctatext' => PARAM_TEXT,
        // Checked when it is shown: only https addresses and paths of this site are linked.
        'headerctaurl' => PARAM_RAW,
    ];
    foreach ($header as $name => $type) {
        $field = new admin_setting_configtext('theme_educa/' . $name, $s($name), $s($name . '_desc'), '', $type);
        // The height of some headers depends on them.
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    $positions = ['' => $s('loginposition_default')];
    foreach (['left', 'center', 'right'] as $position) {
        $positions[$position] = $s('loginposition_' . $position);
    }
    $choices = [
        new admin_setting_configselect('theme_educa/loginposition', $s('loginposition'), $s('loginposition_desc'), '', $positions),
        new admin_setting_configcheckbox('theme_educa/loginpopup', $s('loginpopup'), $s('loginpopup_desc'), 0),
        new admin_setting_configcheckbox('theme_educa/liveeditor', $s('liveeditor'), $s('liveeditor_desc'), 1),
        new admin_setting_configcheckbox('theme_educa/workdashboard', $s('workdashboard'), $s('workdashboard_desc'), 0),
        new admin_setting_configcheckbox('theme_educa/workprofile', $s('workprofile'), $s('workprofile_desc'), 0),
        new admin_setting_configcheckbox('theme_educa/workcourse', $s('workcourse'), $s('workcourse_desc'), 0),
        new admin_setting_configcheckbox('theme_educa/workenrolled', $s('workenrolled'), $s('workenrolled_desc'), 0),
        new admin_setting_configcheckbox('theme_educa/worksticky', $s('worksticky'), $s('worksticky_desc'), 1),
        new admin_setting_configselect('theme_educa/workhead', $s('workhead'), $s('workhead_desc'), 'gradient', [
            'gradient' => $s('workhead_gradient'),
            'plain' => $s('workhead_plain'),
        ]),
        new admin_setting_configcheckbox('theme_educa/coursegrid', $s('coursegrid'), $s('coursegrid_desc'), 1),
        new admin_setting_configcheckbox('theme_educa/categorycards', $s('categorycards'), $s('categorycards_desc'), 0),
        $style('course', 3),
        $style('blog', 6),
        new admin_setting_configcheckbox('theme_educa/blogbyline', $s('blogbyline'), $s('blogbyline_desc'), 1),
    ];
    foreach ($choices as $field) {
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    // The icons are those of the blocks.
    $icons = class_exists('\local_educacore\safe') ? array_keys(\local_educacore\safe::icons()) : [];
    $icons = ['' => get_string('none')] + array_combine($icons, $icons);
    $settings->add(new admin_setting_configtextarea('theme_educa/footermenu', $s('footermenu'), $s('footermenu_desc'), ''));
    for ($i = 1; $i <= 4; $i++) {
        foreach (['tiletitle' => PARAM_TEXT, 'tiletext' => PARAM_TEXT, 'tileurl' => PARAM_URL] as $name => $type) {
            $title = get_string($name, 'theme_educa', $i);
            $settings->add(new admin_setting_configtext('theme_educa/' . $name . $i, $title, '', '', $type));
        }
        $title = get_string('tileicon', 'theme_educa', $i);
        $settings->add(new admin_setting_configselect('theme_educa/tileicon' . $i, $title, '', '', $icons));
        $field = $hex('tilecolour' . $i, get_string('tilecolour', 'theme_educa', $i), $s('tilecolour_desc'));
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    foreach (['backtotop', 'hidebreadcrumb', 'pagetransitions', 'prefetch', 'pagemeta', 'sidecolumn'] as $name) {
        $field = new admin_setting_configcheckbox('theme_educa/' . $name, $s($name), $s($name . '_desc'), 0);
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    // Effects for pictures, cards, fields and buttons. They are classes of the page, so no styles have to be built again.
    foreach (theme_educa_effects() as $name) {
        $settings->add(new admin_setting_configcheckbox('theme_educa/' . $name, $s($name), $s($name . '_desc'), 0));
    }
    $animations = ['' => get_string('none')];
    foreach (theme_educa_button_effects() as $name) {
        $animations[$name] = $s('effectbutton_' . $name);
    }
    $settings->add(new admin_setting_configselect(
        'theme_educa/effectbutton',
        $s('effectbutton'),
        $s('effectbutton_desc'),
        '',
        $animations
    ));
    foreach (['buttonshape' => ['square', 'soft', 'pill'], 'cardshadow' => ['none', 'strong']] as $name => $choices) {
        $options = ['' => $s($name . '_default')];
        foreach ($choices as $choice) {
            $options[$choice] = $s($name . '_' . $choice);
        }
        $settings->add(new admin_setting_configselect('theme_educa/' . $name, $s($name), $s($name . '_desc'), '', $options));
    }

    for ($i = 1; $i <= 4; $i++) {
        $title = get_string('footertitle', 'theme_educa', $i);
        $settings->add(new admin_setting_configtext('theme_educa/footertitle' . $i, $title, '', '', PARAM_TEXT));
        $title = get_string('footerbody', 'theme_educa', $i);
        $settings->add(new admin_setting_confightmleditor('theme_educa/footerbody' . $i, $title, '', ''));
    }

    $settings->add(new admin_setting_configcheckbox('theme_educa/exposeblocks', $s('exposeblocks'), $s('exposeblocks_desc'), 0));
    $settings->add(new admin_setting_configtext('theme_educa/footercall', $s('footercall'), $s('footercall_desc'), '', PARAM_TEXT));
    $settings->add(new admin_setting_configtextarea('theme_educa/footertext', $s('footertext'), $s('footertext_desc'), ''));
    foreach (theme_educa_social_networks() as $key => [$icon, $name]) {
        $settings->add(new admin_setting_configtext(
            'theme_educa/social_' . $key,
            $name,
            $s('social_desc'),
            '',
            PARAM_URL
        ));
    }

    if (!theme_educa_core_has_colour_modes()) {
        $field = new admin_setting_configselect('theme_educa/darkmode', $s('darkmode'), $s('darkmode_desc'), '', [
            '' => $s('darkmode_off'),
            'light' => $s('darkmode_light'),
            'auto' => $s('darkmode_auto'),
            'dark' => $s('darkmode_dark'),
        ]);
        $field->set_updatedcallback('theme_reset_all_caches');
        $settings->add($field);
    }

    // One page with tabs in place of one long page.
    $all = [];
    foreach ($settings->settings as $setting) {
        $all[$setting->name] = $setting;
    }
    $forgotten = array_diff(array_keys($all), array_merge(...array_values(theme_educa_setting_tabs())));
    if ($forgotten) {
        debugging('Educa: settings without a tab: ' . implode(', ', $forgotten), DEBUG_DEVELOPER);
    }
    $settings = new theme_boost_admin_settingspage_tabs('themesettingeduca', get_string('configtitle', 'theme_educa'));
    foreach (theme_educa_setting_tabs() as $tab => $names) {
        $part = new admin_settingpage('theme_educa_' . $tab, $s('tab_' . $tab));
        foreach ($names as $name) {
            $part->add($all[$name]);
        }
        $settings->add($part);
    }
    foreach (['googletextfont', 'googleheadingfont'] as $name) {
        $settings->hide_if('theme_educa/' . $name, 'theme_educa/googlefonts');
    }
}
