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

namespace theme_educa;

/**
 * Tests for the theme configuration, styles and regions.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class theme_test extends \advanced_testcase {
    /**
     * The front page layout offers all regions. The drawer comes first: Moodle puts the navigation of a quiz, the media of
     * a lesson and the clock of an assignment into the first region of the page.
     */
    public function test_frontpage_regions(): void {
        $theme = \theme_config::load('educa');
        $expected = ['side-pre', 'fullwidth-top', 'above-content', 'below-content', 'fullwidth-bottom', 'left'];
        $this->assertSame($expected, $theme->layouts['frontpage']['regions']);
        $this->assertSame('side-pre', $theme->layouts['frontpage']['defaultregion']);
        $this->assertArrayHasKey('login', $theme->layouts);
    }

    /**
     * The stylesheet compiles and contains both the Boost and the Educa styles.
     */
    public function test_scss_compiles(): void {
        $this->resetAfterTest();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertStringContainsString('.educa-region', $css);
        $this->assertStringContainsString('.btn-primary', $css);

        // A raw SCSS setting must end up in the stylesheet exactly once.
        set_config('scss', '.educa-marker { width: 1px; }', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertSame(1, substr_count($css, '.educa-marker'));
    }

    /**
     * The footer shows the text safely and links only https addresses.
     */
    public function test_footer_text_and_social_links(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        set_config('footertext', "(c) PROJEKTRA <script>x</script>\nSecond line", 'theme_educa');
        set_config('social_facebook', 'https://facebook.com/projektra', 'theme_educa');
        set_config('social_github', 'javascript:alert(1)', 'theme_educa');
        set_config('social_youtube', 'http://example.com/not-secure', 'theme_educa');
        $html = theme_educa_footer_html(\theme_config::load('educa'));

        $this->assertStringContainsString('PROJEKTRA', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringContainsString('https://facebook.com/projektra', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('not-secure', $html);
    }

    /**
     * The parts of the footer are written in the order in which they are seen, so the Tab key does not jump back.
     */
    public function test_footer_order(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        set_config('footertitle1', 'Courses', 'theme_educa');
        set_config('social_facebook', 'https://facebook.com/projektra', 'theme_educa');
        foreach ([1 => false, 8 => true] as $style => $columnsfirst) {
            set_config('footerstyle', $style, 'theme_educa');
            $html = theme_educa_footer_html(\theme_config::load('educa'));
            $columns = strpos($html, 'educa-footer__columns');
            $brand = strpos($html, 'educa-footer__brand');
            $this->assertNotFalse($columns);
            $this->assertNotFalse($brand);
            $this->assertSame($columnsfirst, $columns < $brand, 'Footer ' . $style);
        }
    }

    /**
     * Nothing is added to the footer while no text and no link is set.
     */
    public function test_empty_footer(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertSame('', theme_educa_footer_html(\theme_config::load('educa')));
    }

    /**
     * The secondary colour reaches the stylesheet once, and an invalid value does not.
     */
    public function test_secondary_colour(): void {
        $this->resetAfterTest();
        set_config('secondarycolor', '#12ab34', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertStringContainsString('#12ab34', $css);

        set_config('secondarycolor', 'red; } .educa-injected { width: 7px', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertStringNotContainsString('educa-injected', $css);
        $this->assertStringNotContainsString('#12ab34', $css);
    }

    /**
     * The raw initial SCSS of the settings is compiled once, not once per theme in the chain.
     */
    public function test_initial_scss_appears_once(): void {
        $this->resetAfterTest();
        set_config('scsspre', '.educa-pre-marker { width: 1px; }', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertSame(1, substr_count($css, '.educa-pre-marker'));
    }

    /**
     * Filled footer columns are shown with a safe title and cleaned text.
     */
    public function test_footer_columns(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        set_config('footertitle1', 'About us<script>x</script>', 'theme_educa');
        set_config('footerbody2', '<p>Column text</p><script>alert(1)</script>', 'theme_educa');
        $html = theme_educa_footer_html(\theme_config::load('educa'));

        $this->assertStringContainsString('About us', $html);
        $this->assertStringContainsString('<p>Column text</p>', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertSame(2, substr_count($html, 'col-sm-6'));
    }

    /**
     * An uploaded font is loaded from this site and used for the text.
     */
    public function test_own_font(): void {
        $this->resetAfterTest();
        $file = [
            'contextid' => \context_system::instance()->id,
            'component' => 'theme_educa',
            'filearea' => 'fontbody',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'sample.woff2',
        ];
        get_file_storage()->create_file_from_string($file, 'font');
        set_config('fontbody', '/sample.woff2', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();

        $this->assertStringContainsString('@font-face', $css);
        $this->assertStringContainsString('Educa Text', $css);
        $this->assertStringContainsString('sample.woff2', $css);
        $this->assertStringNotContainsString('fonts.googleapis', $css);
    }

    /**
     * The settings page loads with all its strings and offers the fields of the footer and the files.
     */
    public function test_settings_page_loads(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $page = admin_get_root(true, true)->locate('themesettingeduca');

        $names = [];
        foreach ($page->settings as $setting) {
            $names[] = $setting->name;
        }
        $expected = [
            'brandcolor', 'textfont', 'googleheadingfont', 'fontbody', 'loginbackgroundimage', 'footerbody4',
            'logolight', 'gradientend', 'cardprice', 'quietactivities', 'tilecolour4', 'effectframe', 'effectbutton',
            'buttonshape', 'cardshadow', 'loginpopup', 'liveeditor', 'workdashboard', 'workhead',
        ];
        foreach (array_merge($expected, ['social_github']) as $name) {
            $this->assertContains($name, $names);
        }
        // Every setting stands on exactly one tab.
        $this->assertDebuggingNotCalled();
        $this->assertSame(array_unique($names), $names);
        $this->assertCount(8, $page->get_tabs());
        $tabs = theme_educa_setting_tabs();
        $this->assertCount(count($names), array_merge(...array_values($tabs)));
    }

    /**
     * The footer colour is refused when the text colour could not be computed from it.
     */
    public function test_footer_colour_takes_hex_only(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $field = null;
        foreach (admin_get_root(true, true)->locate('themesettingeduca')->settings as $setting) {
            $field = $setting->name === 'footercolour' ? $setting : $field;
        }
        $this->assertNotNull($field);

        // Saving answers with an empty text, or with what is wrong.
        foreach (['', '#fff', '#102030'] as $value) {
            $this->assertSame('', $field->write_setting($value), $value);
            $this->assertSame($value, get_config('theme_educa', 'footercolour'));
        }
        foreach (['red', 'rgb(1, 2, 3)', '#12345', '#fff; }'] as $value) {
            $this->assertNotSame('', $field->write_setting($value), $value);
            $this->assertSame('#102030', get_config('theme_educa', 'footercolour'));
        }
    }

    /**
     * The effects for pictures and buttons are classes of the page, and only those that are switched on.
     */
    public function test_effects_of_the_settings(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertSame([], theme_educa_effect_classes(\theme_config::load('educa')));

        set_config('effectframe', 1, 'theme_educa');
        set_config('effectglow', 1, 'theme_educa');
        set_config('effectbutton', 'shine', 'theme_educa');
        $classes = ['educa-fx-frame', 'educa-fx-glow', 'educa-fx-button-shine'];
        $this->assertSame($classes, theme_educa_effect_classes(\theme_config::load('educa')));

        // A value that is not one of the animations gives no class.
        set_config('effectbutton', 'shine x" onload="', 'theme_educa');
        $this->assertSame(['educa-fx-frame', 'educa-fx-glow'], theme_educa_effect_classes(\theme_config::load('educa')));

        // The shape of the buttons and the shadow of the cards are classes too; a choice that is not offered is ignored.
        set_config('buttonshape', 'pill', 'theme_educa');
        set_config('cardshadow', 'none" onload="x', 'theme_educa');
        $this->assertSame(
            ['educa-fx-frame', 'educa-fx-glow', 'educa-buttonshape-pill'],
            theme_educa_effect_classes(\theme_config::load('educa'))
        );
        set_config('buttonshape', '', 'theme_educa');
        set_config('cardshadow', '', 'theme_educa');

        // Every effect has its styles and its name in both languages, and each leaves people alone who ask for less motion.
        $css = \theme_config::load('educa')->get_css_content();
        foreach (['frame', 'veil', 'cardglow', 'glow', 'loadline'] as $name) {
            $this->assertStringContainsString('.educa-fx-' . $name, $css);
        }
        foreach (theme_educa_button_effects() as $name) {
            $this->assertStringContainsString('.educa-fx-button-' . $name, $css);
            $this->assertTrue(get_string_manager()->string_exists('effectbutton_' . $name, 'theme_educa'));
        }
        $this->assertMatchesRegularExpression('/prefers-reduced-motion:\s*no-preference/', $css);
        $this->assertStringContainsString('educa-fx-turn', $css);
    }

    /**
     * The link to the top and the hidden breadcrumb appear only when they are switched on.
     */
    public function test_back_to_top_and_breadcrumb(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $hidden = '/#page-navbar\s*\{\s*display:\s*none\s*!important/';
        theme_reset_all_caches();
        $this->assertDoesNotMatchRegularExpression($hidden, \theme_config::load('educa')->get_css_content());

        set_config('backtotop', 1, 'theme_educa');
        set_config('hidebreadcrumb', 1, 'theme_educa');
        theme_reset_all_caches();
        $theme = \theme_config::load('educa');
        $this->assertStringContainsString('href="#topofscroll"', theme_educa_footer_html($theme));
        $this->assertMatchesRegularExpression($hidden, $theme->get_css_content());
    }

    /**
     * Administration and report pages use the layout of the theme, which adds the footer.
     */
    public function test_administration_pages_use_the_theme_layout(): void {
        $this->resetAfterTest();
        $theme = \theme_config::load('educa');
        foreach (['base', 'admin', 'report'] as $layout) {
            $this->assertStringEndsWith('/theme/educa/layout/drawers.php', $theme->layout_file($layout));
        }
    }

    /**
     * The footer menu and the tiles link only https addresses and paths of this site.
     */
    public function test_footer_menu_and_tiles(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $menu = "About|/about\nSafe|https://example.com/x\nBad|javascript:alert(1)\nProtocol|//evil.example\nNo address\n"
            . "Incomplete|https://";
        set_config('footermenu', $menu, 'theme_educa');
        set_config('tiletitle1', 'My <script>x</script> courses', 'theme_educa');
        set_config('tileurl1', '/my/courses.php', 'theme_educa');
        set_config('tiletitle2', 'Help', 'theme_educa');
        set_config('tileurl2', 'javascript:alert(2)', 'theme_educa');
        $theme = \theme_config::load('educa');

        $html = theme_educa_footer_html($theme);
        $this->assertStringContainsString($CFG->wwwroot . '/about', $html);
        $this->assertStringContainsString('https://example.com/x', $html);
        foreach (['javascript:', 'evil.example', 'No address', 'Incomplete'] as $bad) {
            $this->assertStringNotContainsString($bad, $html);
        }

        $tiles = theme_educa_dashboard_tiles($theme);
        $this->assertStringContainsString($CFG->wwwroot . '/my/courses.php', $tiles);
        $this->assertStringContainsString('Help', $tiles);
        $this->assertStringNotContainsString('<script', $tiles);
        $this->assertStringNotContainsString('javascript:', $tiles);
    }

    /**
     * Colour and menu settings reach the stylesheet, with a readable text colour.
     */
    public function test_setting_styles(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertSame('#ffffff', theme_educa_text_colour('#123'));
        $this->assertSame('#000000', theme_educa_text_colour('#fafafa'));

        set_config('footercolour', '#102030', 'theme_educa');
        set_config('primarymenu', 'loggedin', 'theme_educa');
        set_config('breadcrumbcaps', 1, 'theme_educa');
        $scss = theme_educa_get_setting_scss(\theme_config::load('educa'));
        $this->assertStringContainsString('background-color: #102030; color: #ffffff', $scss);
        $this->assertStringContainsString('body.notloggedin .primary-navigation', $scss);
        $this->assertStringContainsString('body.notloggedin .navbar-toggler', $scss);
        $this->assertStringContainsString('text-transform: uppercase', $scss);

        set_config('headingimage', '/picture.png', 'theme_educa');
        $scss = theme_educa_get_setting_scss(\theme_config::load('educa'));
        $this->assertStringContainsString('--educa-band-picture: url("', $scss);

        set_config('footercolour', 'red; } body {', 'theme_educa');
        $scss = theme_educa_get_setting_scss(\theme_config::load('educa'));
        $this->assertStringNotContainsString('red', $scss);
    }

    /**
     * The title band names the page where Moodle would repeat the name of the site.
     */
    public function test_band_title(): void {
        global $CFG, $SITE;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $title = function (string $layout, string $title, string $heading): string {
            $page = new \moodle_page();
            $page->set_context(\context_system::instance());
            $page->set_url('/blog/index.php');
            $page->set_pagelayout($layout);
            $page->set_pagetype('blog-index');
            $page->force_theme('educa');
            $page->set_title($title);
            $page->set_heading($heading);
            return theme_educa_band_title($page);
        };
        $this->assertSame('Site blog', $title('standard', 'Site blog', $SITE->fullname));
        $this->assertSame('Tools &amp; tips', $title('standard', 'Tools & tips', $SITE->fullname));
        // A heading of its own stays, a page named like the site keeps it, and without the band nothing changes.
        $this->assertSame('', $title('standard', 'Blog of Sam', 'Sam Berg'));
        $this->assertSame('', $title('standard', $SITE->fullname, $SITE->fullname));
        $this->assertSame('', $title('admin', 'Site blog', $SITE->fullname));
    }

    /**
     * Title band, blog and course page carry the styles of the settings as classes of the page.
     */
    public function test_page_classes(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $classes = function (string $layout, string $type, bool $hero = false) use ($course): array {
            $page = new \moodle_page();
            $page->set_context(\context_course::instance($course->id));
            $page->set_course($course);
            $page->set_pagelayout($layout);
            $page->set_pagetype($type);
            $page->force_theme('educa');
            return theme_educa_page_classes($page, $hero);
        };
        $this->assertSame(['educa-band', 'educa-band-large', 'educa-coursepage-1'], $classes('course', 'course-view-topics'));
        $this->assertSame(['educa-band', 'educa-band-small'], $classes('incourse', 'mod-page-view'));
        $this->assertSame(['educa-band', 'educa-band-large', 'educa-blog-1'], $classes('standard', 'blog-index'));
        $this->assertSame(['educa-band', 'educa-band-small'], $classes('mydashboard', 'my-index'));
        $this->assertSame([], $classes('admin', 'admin-index'));
        // A hero that opens the page takes the place of the band, but the course page keeps the picture of the course.
        $this->assertSame([], $classes('incourse', 'mod-page-view', true));
        $this->assertSame(['educa-blog-1'], $classes('standard', 'blog-index', true));
        $this->assertSame(
            ['educa-band', 'educa-band-large', 'educa-coursepage-1'],
            $classes('course', 'course-view-topics', true)
        );
        $this->assertSame(['educa-login-split'], $classes('login', 'login-index'));

        set_config('titleband', 'none', 'theme_educa');
        set_config('coursestyle', 9, 'theme_educa');
        set_config('blogstyle', 6, 'theme_educa');
        theme_reset_all_caches();
        // A number that does not exist falls back to the first style.
        $this->assertSame(['educa-coursepage-1'], $classes('course', 'course-view-topics'));
        $this->assertSame(['educa-blog-6'], $classes('standard', 'blog-index'));
    }

    /**
     * The course page shows the category and the start date only when they are switched on.
     */
    public function test_course_meta(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        $category = $this->getDataGenerator()->create_category(['name' => 'Sample category']);
        $course = $this->getDataGenerator()->create_course(['category' => $category->id, 'startdate' => 1790000000]);
        $page = new \moodle_page();
        $page->set_url('/course/view.php', ['id' => $course->id]);
        $page->set_course($course);
        $page->set_pagelayout('course');
        $this->assertSame('', theme_educa_course_meta($page));

        set_config('showcoursecategory', 1, 'theme_educa');
        set_config('showcoursestart', 1, 'theme_educa');
        theme_reset_all_caches();
        $page = new \moodle_page();
        $page->set_url('/course/view.php', ['id' => $course->id]);
        $page->set_course($course);
        $page->set_pagelayout('course');
        $html = theme_educa_course_meta($page);
        $this->assertStringContainsString('Sample category', $html);
        $this->assertStringContainsString(userdate(1790000000, get_string('strftimedate', 'langconfig')), $html);
    }

    /**
     * The category menu lists only the categories the user may see.
     */
    public function test_category_menu(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->getDataGenerator()->create_category(['name' => '-Languages | evening']);
        $this->getDataGenerator()->create_category(['name' => 'Hidden area', 'visible' => 0]);
        $this->setUser($this->getDataGenerator()->create_user());
        $menu = theme_educa_category_menu();
        $this->assertStringContainsString("\n-Languages   evening|" . $CFG->wwwroot, $menu);
        $this->assertStringNotContainsString('Hidden area', $menu);
    }

    /**
     * The profile shows the taught courses and counts a viewer once per session.
     */
    public function test_profile_details(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $teacher = $generator->create_user();
        $course = $generator->create_course(['fullname' => 'Taught course']);
        $hidden = $generator->create_course(['fullname' => 'Secret course', 'visible' => 0]);
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
        $generator->enrol_user($teacher->id, $hidden->id, 'editingteacher');
        $this->setUser($generator->create_user());

        $tree = new \core_user\output\myprofile\tree();
        theme_educa_myprofile_navigation($tree, $teacher, false, null);
        $this->assertEmpty($tree->nodes);

        set_config('profilecourses', 1, 'theme_educa');
        set_config('profileviews', 1, 'theme_educa');
        $this->assertSame([(int) $course->id], array_keys(theme_educa_taught_courses($teacher->id)));
        theme_educa_myprofile_navigation($tree, $teacher, false, null);
        $this->assertCount(2, $tree->nodes);
        $this->assertSame(1, theme_educa_count_profile_view($teacher->id));
        $this->assertSame(1, theme_educa_count_profile_view($teacher->id), 'The same session counts once');
        $this->setUser($generator->create_user());
        $this->assertSame(2, theme_educa_count_profile_view($teacher->id), 'Another viewer counts');
        $this->setUser($teacher);
        $this->assertSame(2, theme_educa_count_profile_view($teacher->id), 'The owner does not count');
    }

    /**
     * Previous and next activity appear only when the setting is on.
     */
    public function test_activity_navigation(): void {
        global $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $generator->create_module('page', ['course' => $course->id]);
        $second = $generator->create_module('page', ['course' => $course->id]);
        $cm = get_fast_modinfo($course->id)->get_cm($second->cmid);

        foreach ([0 => false, 1 => true] as $setting => $expected) {
            set_config('activitynavigation', $setting, 'theme_educa');
            theme_reset_all_caches();
            $PAGE = new \moodle_page();
            $PAGE->set_url('/mod/page/view.php', ['id' => $cm->id]);
            $PAGE->set_cm($cm, $course);
            $PAGE->set_pagelayout('incourse');
            $html = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL)->activity_navigation();
            $this->assertSame($expected, $html !== '', "Setting {$setting}");
        }
    }

    /**
     * A message of Moodle is written once; without one there is no empty box.
     */
    public function test_messages(): void {
        global $CFG, $PAGE;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $PAGE->set_url('/');
        $output = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $this->assertSame('', theme_educa_messages_html($output));
        \core\notification::success('It was sent');
        $html = theme_educa_messages_html($output);
        $this->assertStringContainsString('<div class="educa-messages">', $html);
        $this->assertStringContainsString('It was sent', $html);
        $this->assertSame('', theme_educa_messages_html($output));
    }

    /**
     * Full width regions are placed before the content and before the footer.
     */
    public function test_insert_regions(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');

        $html = '<body><div id="topofscroll">x</div><footer id="page-footer"></footer></body>';
        $expected = '<body>T<div id="topofscroll">x</div>B<footer id="page-footer"></footer></body>';
        $this->assertSame($expected, theme_educa_insert_regions($html, 'T', 'B'));
        $this->assertSame($html, theme_educa_insert_regions($html, '', ''));
        $page = '<div id="topofscroll"><header></header><div id="page-content"></div></div>';
        $expected = '<div id="topofscroll"><header></header>C<div id="page-content"></div></div>';
        $this->assertSame($expected, theme_educa_insert_regions($page, '', '', 'C'));
        $this->assertSame('<body>T</body>', theme_educa_insert_regions('<body></body>', 'T', ''));
        $this->assertDebuggingCalled();

        // On a page with a title band the title stands above the full width blocks.
        $page = '<div id="topofscroll"><header id="page-header" class="x"><h1>N</h1></header><div id="page-content"></div></div>';
        $expected = '<div class="main-inner educa-title-first"><header id="page-header" class="x"><h1>N</h1></header></div>T'
            . '<div id="topofscroll"><div id="page-content"></div></div>';
        $this->assertSame($expected, theme_educa_insert_regions($page, 'T', '', '', true));
        // Without blocks in the region, and without a header to move, the page stays as it is.
        $this->assertSame($page, theme_educa_insert_regions($page, '', '', '', true));
        $plain = '<div id="topofscroll"><div id="page-content"></div></div>';
        $this->assertSame('T' . $plain, theme_educa_insert_regions($plain, 'T', '', '', true));

        // The left region is the first element inside the content, so it can stand beside the main region.
        $page = '<div id="page-content" class="pb-3"><div id="region-main-box"></div></div>';
        $expected = 'C<div id="page-content" class="pb-3">L<div id="region-main-box"></div></div>';
        $this->assertSame($expected, theme_educa_insert_regions($page, '', '', 'C', false, 'L'));
        $this->assertSame($page, theme_educa_insert_regions($page, '', '', '', false, ''));
    }

    /**
     * Contact links and the button are shown safely, and only what is usable.
     */
    public function test_contacts_of_the_settings(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertSame('', theme_educa_contacts_html(\theme_config::load('educa'), 'header'));

        set_config('headeremail', 'info@example.com', 'theme_educa');
        set_config('headerphone', '+387 33 123-456 <x>', 'theme_educa');
        set_config('headerctatext', 'Enrol <script>x</script>', 'theme_educa');
        set_config('headerctaurl', '/course/index.php', 'theme_educa');
        $html = theme_educa_contacts_html(\theme_config::load('educa'), 'header');
        $this->assertStringContainsString('href="mailto:info@example.com"', $html);
        $this->assertStringContainsString('href="tel:+38733123456"', $html);
        $this->assertStringContainsString('/course/index.php', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<x>', $html);
        $footer = theme_educa_footer_html(\theme_config::load('educa'));
        $this->assertStringContainsString('educa-contacts--footer', $footer);
        $this->assertStringContainsString('educa-footer--contacts-only', $footer);
        set_config('footertext', 'Line', 'theme_educa');
        $footer = theme_educa_footer_html(\theme_config::load('educa'));
        $this->assertStringNotContainsString('educa-footer--contacts-only', $footer);
        set_config('footercolour', '#ffffff', 'theme_educa');
        $scss = theme_educa_get_setting_scss(\theme_config::load('educa'));
        $this->assertStringContainsString('.educa-footer a:not(.btn)', $scss);

        set_config('headeremail', 'not an address', 'theme_educa');
        set_config('headerphone', 'call us', 'theme_educa');
        set_config('headerctaurl', 'javascript:alert(1)', 'theme_educa');
        $this->assertSame('', theme_educa_contacts_html(\theme_config::load('educa'), 'header'));
    }

    /**
     * The change from page to page reaches the stylesheet only when chosen, and only for visitors who allow motion.
     */
    public function test_page_transitions(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        theme_reset_all_caches();
        $this->assertStringNotContainsString('view-transition', theme_educa_get_setting_scss(\theme_config::load('educa')));

        set_config('pagetransitions', 1, 'theme_educa');
        theme_reset_all_caches();
        $scss = theme_educa_get_setting_scss(\theme_config::load('educa'));
        $this->assertStringContainsString('@view-transition { navigation: auto; }', $scss);
        $this->assertSame(1, substr_count($scss, '@media (prefers-reduced-motion: no-preference) {' . "\n    @view-transition"));
        // The stylesheet of the theme still builds with the rule in it.
        $css = (new \core_scss())->compile(theme_educa_transition_scss(\theme_config::load('educa')));
        $this->assertStringContainsString('@view-transition', $css);
        $this->assertStringContainsString('view-transition-name: educa-bar', $css);
    }

    /**
     * The arrangement of the login page is a class of the page, the course grid reaches the stylesheet only when chosen.
     */
    public function test_layout_settings(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        set_config('coursegrid', 0, 'theme_educa');
        theme_reset_all_caches();
        $theme = \theme_config::load('educa');
        $scss = theme_educa_get_setting_scss($theme);
        // Without a picture in the settings the artwork of the theme is used, not the one of Moodle.
        $this->assertStringContainsString('--educa-login-picture: url("[[pix:theme|login]]")', $scss);
        $this->assertFileExists($CFG->dirroot . '/theme/educa/pix/login.svg');
        $this->assertSame('educa-login-split', theme_educa_login_class($theme));
        $this->assertStringNotContainsString('.coursebox', $scss);

        set_config('loginposition', 'right', 'theme_educa');
        set_config('coursegrid', 1, 'theme_educa');
        theme_reset_all_caches();
        $theme = \theme_config::load('educa');
        $scss = theme_educa_get_setting_scss($theme);
        $this->assertSame('educa-login-right', theme_educa_login_class($theme));
        $this->assertStringContainsString('.coursebox', $scss);
        // The whole stylesheet still compiles with them.
        $this->assertStringContainsString('min(18rem, 100%)', \theme_config::load('educa')->get_css_content());
    }

    /**
     * The colour of the top bar brings a readable text colour, and nothing but a hex colour gets into the styles.
     */
    public function test_header_colour(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertSame('', theme_educa_header_scss(''));
        $this->assertSame('', theme_educa_header_scss('red; } body {'));
        $this->assertStringContainsString('color: #ffffff', theme_educa_header_scss('#102030'));
        $this->assertStringContainsString('color: #000000', theme_educa_header_scss('#ffe08a'));

        set_config('headercolour', '#102030', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertMatchesRegularExpression('/\.navbar\.fixed-top\s*\{\s*background-color:\s*#102030\s*!important/', $css);
    }

    /**
     * The uploaded logo stands in the footer, named after the site.
     */
    public function test_footer_logo(): void {
        global $CFG, $SITE;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertSame('', theme_educa_footer_logo(\theme_config::load('educa')));

        get_file_storage()->create_file_from_string([
            'contextid' => \context_system::instance()->id,
            'component' => 'theme_educa',
            'filearea' => 'footerlogo',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'logo.png',
        ], 'logo');
        set_config('footerlogo', '/logo.png', 'theme_educa');
        $html = theme_educa_footer_html(\theme_config::load('educa'));
        $this->assertStringContainsString('/theme_educa/footerlogo/', $html);
        $this->assertStringContainsString('alt="' . s($SITE->fullname) . '"', $html);
    }

    /**
     * Every header and footer has a name, and each header reaches the page with its height.
     */
    public function test_header_and_footer_styles(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertCount(15, theme_educa_header_styles());
        foreach (theme_educa_header_styles() as $number => [$height, , $parts]) {
            $this->assertTrue(get_string_manager()->string_exists('header' . $number, 'theme_educa'));
            set_config('headerstyle', $number, 'theme_educa');
            $theme = \theme_config::load('educa');
            $classes = theme_educa_header_classes($theme, false);
            $this->assertContains('educa-header-' . $number, $classes);
            $this->assertNotContains('educa-bar-over', $classes, 'Only above a dark opening picture');
            $strip = in_array('strip', explode(' ', $parts));
            $this->assertSame($height - ($strip ? 42 : 0), theme_educa_header_height($theme), 'No contacts, no line');
            $expected = '$navbar-height: ' . theme_educa_header_height($theme) . 'px';
            $this->assertStringContainsString($expected, theme_educa_get_pre_scss($theme));
        }
        set_config('footertext', 'Line', 'theme_educa');
        foreach ([1 => 1, 10 => 10, 11 => 1, 'x"' => 1] as $value => $expected) {
            set_config('footerstyle', $value, 'theme_educa');
            $html = theme_educa_footer_html(\theme_config::load('educa'));
            $this->assertStringContainsString("educa-footer--{$expected} ", $html);
        }
    }

    /**
     * The line with the contacts, the search and the call of the footer are built safely from the settings.
     */
    public function test_parts_of_the_header(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->getDataGenerator()->create_category(['name' => 'Languages <script>x</script>']);
        set_config('headerstyle', 6, 'theme_educa');
        set_config('headeremail', 'info@example.com', 'theme_educa');
        set_config('headerctatext', 'Enrol', 'theme_educa');
        set_config('headerctaurl', '/course/index.php', 'theme_educa');
        $theme = \theme_config::load('educa');
        $this->assertStringContainsString('mailto:info@example.com', theme_educa_strip_html($theme));
        $this->assertStringNotContainsString('mailto:', theme_educa_contacts_html($theme, 'header'));
        $this->assertStringContainsString('Enrol', theme_educa_contacts_html($theme, 'header'));
        $this->assertSame(118, theme_educa_header_height($theme));

        set_config('headerstyle', 2, 'theme_educa');
        $theme = \theme_config::load('educa');
        $this->assertSame('', theme_educa_strip_html($theme));
        // A visitor who may not browse the courses gets the bar without the menu, not an error.
        set_config('forcelogin', 1);
        $this->assertStringNotContainsString('Languages', theme_educa_header_tools($theme));
        $this->setAdminUser();
        \cache_helper::purge_by_event('changesincoursecat');
        $tools = theme_educa_header_tools($theme);
        $this->assertStringContainsString('Languages', $tools);
        $this->assertStringContainsString('/course/search.php', $tools);
        $this->assertStringNotContainsString('<script', $tools);

        $page = '<nav class="navbar fixed-top"><div class="container-fluid"><div id="usernavigation"></div></div></nav>';
        $expected = '<nav class="navbar fixed-top">S<div class="container-fluid">T<div id="usernavigation"></div></div></nav>';
        $this->assertSame($expected, theme_educa_insert_header($page, 'S', 'T'));
        $this->assertSame('<p></p>', theme_educa_insert_header('<p></p>', 'S', 'T'));

        $this->assertSame('', theme_educa_footer_call($theme));
        set_config('footercall', 'Start <script>x</script>today', 'theme_educa');
        $html = theme_educa_footer_html(\theme_config::load('educa'));
        $this->assertStringContainsString('educa-footer__call', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    /**
     * A transparent header needs a dark block at the top of the page.
     */
    public function test_transparent_header(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->assertTrue(theme_educa_opens_dark('<section data-block="educa_slider_2"><section data-block="html">'));
        $this->assertTrue(theme_educa_opens_dark('<section data-block="educa_parallax">'));
        $this->assertFalse(theme_educa_opens_dark('<section data-block="html"><section data-block="educa_slider_2">'));
        $this->assertFalse(theme_educa_opens_dark('<section data-block="educa_parallax_white">'));
        $this->assertFalse(theme_educa_opens_dark(''));
        $this->assertTrue(theme_educa_opens_hero('<section data-block="educa_hero_2"><section data-block="html">'));
        $this->assertTrue(theme_educa_opens_hero('<section data-block="educa_slider_1_v">'));
        $this->assertFalse(theme_educa_opens_hero('<section data-block="educa_gallery"><section data-block="educa_hero_2">'));
        $this->assertFalse(theme_educa_opens_hero(''));
        $classes = theme_educa_header_classes(\theme_config::load('educa'), true);
        $this->assertContains('educa-bar-over', $classes);
    }

    /**
     * Whatever two colours an administrator chooses, texts on them and links in the main colour can be read.
     */
    public function test_text_on_own_colours(): void {
        $contrast = function (string $one, string $two): float {
            $light = max(theme_educa_luminance($one), theme_educa_luminance($two));
            return ($light + 0.05) / (min(theme_educa_luminance($one), theme_educa_luminance($two)) + 0.05);
        };
        foreach (['#ffd400', '#777777', '#7a7a7a', '#85ced1', '#ff1053', '#2441e7', '#fff', '#000', '#0a8f5a'] as $colour) {
            $theme = (object) ['settings' => (object) ['brandcolor' => $colour, 'secondarycolor' => $colour]];
            $scss = theme_educa_get_pre_scss($theme);
            foreach (['educa-on-accent', 'educa-on-brand', 'educa-brand-readable'] as $name) {
                $this->assertSame(1, preg_match('/\$' . $name . ': (#[0-9a-f]+);/i', $scss, $found), $name);
                $ground = $name === 'educa-brand-readable' ? '#ffffff' : $colour;
                $this->assertGreaterThanOrEqual(4.5, $contrast($found[1], $ground), $name . ' with ' . $colour);
            }
        }
        // The colours of the theme itself stay as they are.
        $scss = theme_educa_get_pre_scss((object) ['settings' => (object) []]);
        $this->assertStringContainsString('$educa-on-brand: #ffffff; $educa-brand-readable: #005eff;', $scss);
        $this->assertStringNotContainsString('$link-color', $scss);
    }

    /**
     * Every font of the list is there with its files, is loaded from this site and used where it was chosen.
     */
    public function test_fonts_of_the_theme(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertGreaterThan(12, count(theme_educa_fonts()));
        foreach (theme_educa_fonts() as $files => [$family, $weights]) {
            $theme = (object) ['settings' => (object) ['headingfont' => $files]];
            $this->assertSame(['theme', $family, $files], theme_educa_chosen_font($theme, 'heading'));
            $this->assertSame(['', '', ''], theme_educa_chosen_font($theme, 'text'));
            $pre = theme_educa_get_pre_scss($theme);
            $this->assertStringContainsString('$headings-font-family: "' . $family . '"', $pre);
            $scss = theme_educa_get_font_scss($theme) . theme_educa_get_styles();
            $this->assertStringContainsString('font-family: "' . $family . '"', $scss);
            preg_match_all('/\[\[font:theme\|([^\]]+)\]\]/', $scss, $found);
            $this->assertNotEmpty(preg_grep('/^' . $files . '-latin/', $found[1]), $files);
            foreach ($found[1] as $file) {
                $content = file_get_contents($CFG->dirroot . '/theme/educa/fonts/' . $file);
                $this->assertSame('wOF2', substr($content, 0, 4), $file);
                if (strpos($file, $files . '-') === 0) {
                    $this->assertSame(!is_array($weights), theme_educa_is_variable_font($content), $file);
                }
            }
        }
        $this->assertFalse(theme_educa_is_variable_font('font'));
        $this->assertFalse(theme_educa_is_variable_font('wOF2' . str_repeat("\xff", 60)));

        // The stylesheet Moodle delivers names the font and the address of its file on this site.
        set_config('textfont', 'lexend', 'theme_educa');
        theme_reset_all_caches();
        $css = \theme_config::load('educa')->get_css_content();
        $this->assertStringContainsString('lexend-latin.woff2', $css);
        $this->assertStringNotContainsString('[[font:', $css);
        $this->assertStringNotContainsString('fonts.g', $css);
    }

    /**
     * Google is contacted only when the administrator allows it, and only for names that can be fonts.
     */
    public function test_fonts_from_google(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $theme = function (array $settings): \stdClass {
            return (object) ['settings' => (object) $settings];
        };
        $names = ['googletextfont' => 'Work Sans', 'googleheadingfont' => 'Bricolage Grotesque'];
        $this->assertNull(theme_educa_google_fonts_url($theme([])));
        $this->assertNull(theme_educa_google_fonts_url($theme($names)));
        $this->assertNull(theme_educa_google_fonts_url($theme(['googlefonts' => 1])));
        $this->assertNull(theme_educa_google_fonts_url($theme(['googlefonts' => 1, 'googletextfont' => 'X"; } body { x'])));

        $allowed = $theme($names + ['googlefonts' => 1, 'textfont' => 'lexend']);
        $url = theme_educa_google_fonts_url($allowed);
        $this->assertSame('fonts.googleapis.com', $url->get_host());
        $this->assertStringContainsString('Work Sans:400', $url->get_param('family'));
        $this->assertStringContainsString('|Bricolage Grotesque:400', $url->get_param('family'));
        $pre = theme_educa_get_pre_scss($allowed);
        $this->assertStringContainsString('$font-family-sans-serif: "Work Sans"', $pre);
        $this->assertStringContainsString('$headings-font-family: "Bricolage Grotesque"', $pre);

        // An own file wins, and nothing is loaded from Google for it.
        $own = $theme(['googlefonts' => 1, 'googletextfont' => 'Work Sans', 'fontbody' => '/sample.woff2']);
        $this->assertNull(theme_educa_google_fonts_url($own));
        $this->assertSame('own', theme_educa_chosen_font($own, 'text')[0]);
    }

    /**
     * The address of the fonts at Google reaches the head of a page only when it is allowed.
     */
    public function test_google_fonts_in_the_page(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        set_config('googletextfont', 'Work Sans', 'theme_educa');
        foreach ([0, 1] as $allowed) {
            set_config('googlefonts', $allowed, 'theme_educa');
            $page = new \moodle_page();
            $page->set_url('/');
            $page->set_context(\context_system::instance());
            $page->force_theme('educa');
            theme_educa_page_init($page);
            $head = $page->requires->get_head_code($page, $page->get_renderer('core'));
            $this->assertSame((bool) $allowed, strpos($head, 'fonts.googleapis.com') !== false);
        }
    }

    /**
     * The gradients take the colours of the settings, dark enough for white text.
     */
    public function test_gradient_colours(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $pre = theme_educa_get_pre_scss((object) ['settings' => (object) [
            'gradientstart' => '#3a0a52',
            'gradientend' => '#ffcc00',
        ]]);
        $this->assertStringContainsString('$educa-start: #3a0a52;', $pre);
        $this->assertStringNotContainsString('#ffcc00', $pre);
        preg_match('/\$educa-end: (#[0-9a-f]{6});/', $pre, $match);
        $this->assertSame('#ffffff', theme_educa_text_on($match[1]));
        $this->assertGreaterThanOrEqual(4.5, 1.05 / (theme_educa_luminance($match[1]) + 0.05));

        $wrong = (object) ['settings' => (object) ['gradientstart' => 'red; } body {']];
        $this->assertStringNotContainsString('$educa-start', theme_educa_get_pre_scss($wrong));
    }

    /**
     * The light logo is used where the bar is dark, and the height only within its limits.
     */
    public function test_logo_of_a_dark_bar(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $theme = \theme_config::load('educa');
        $this->assertSame('', theme_educa_logo_scss($theme, '#000012'));

        set_config('logolight', '/light.png', 'theme_educa');
        set_config('logoheight', '44', 'theme_educa');
        $theme = \theme_config::load('educa');
        $always = '/^\.navbar\.fixed-top \.logo \{ content: url\("[^"]*light\.png"\)/m';
        $this->assertMatchesRegularExpression($always, theme_educa_logo_scss($theme, '#000012'));
        $this->assertDoesNotMatchRegularExpression($always, theme_educa_logo_scss($theme, '#ffe08a'));
        $this->assertDoesNotMatchRegularExpression($always, theme_educa_logo_scss($theme, ''));
        $this->assertStringContainsString('[data-bs-theme="dark"] .navbar.fixed-top', theme_educa_logo_scss($theme, ''));
        $this->assertStringContainsString('height: 44px', theme_educa_logo_scss($theme, ''));
        $this->assertMatchesRegularExpression('/dark.*educa-footer--3.*educa-footer__logo/', theme_educa_logo_scss($theme, ''));

        set_config('logoheight', '900', 'theme_educa');
        $this->assertStringNotContainsString('900', theme_educa_logo_scss(\theme_config::load('educa'), ''));
    }

    /**
     * A tile shows its icon and has the text colour that goes with its colour.
     */
    public function test_tile_icon_and_colour(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        foreach ([1 => ['book', '#102030'], 2 => ['x" onclick="y', 'red; }']] as $i => [$icon, $colour]) {
            set_config('tiletitle' . $i, 'Tile ' . $i, 'theme_educa');
            set_config('tileicon' . $i, $icon, 'theme_educa');
            set_config('tilecolour' . $i, $colour, 'theme_educa');
        }
        $theme = \theme_config::load('educa');
        $html = theme_educa_dashboard_tiles($theme);
        $this->assertStringContainsString('fa fa-book', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $scss = theme_educa_get_setting_scss($theme);
        $this->assertStringContainsString('.educa-tile--1 { --educa-tile: #102030; --educa-tile-text: #ffffff; }', $scss);
        $this->assertStringNotContainsString('educa-tile--2', $scss);
    }

    /**
     * An activity is quiet for those chosen in the settings, and never while the page is edited or on other pages.
     */
    public function test_quiet_activities(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_and_enrol($course, 'student');
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $quiet = function (\stdClass $user, string $layout = 'incourse') use ($course): bool {
            $this->setUser($user);
            $page = new \moodle_page();
            $page->set_url('/mod/page/view.php');
            $page->set_course($course);
            $page->set_pagelayout($layout);
            $page->force_theme('educa');
            return theme_educa_is_quiet($page);
        };
        $this->assertFalse($quiet($student));
        set_config('quietactivities', 'learners', 'theme_educa');
        theme_reset_all_caches();
        $this->assertTrue($quiet($student));
        $this->assertFalse($quiet($teacher));
        $this->assertFalse($quiet($student, 'course'));
        set_config('quietactivities', 'all', 'theme_educa');
        theme_reset_all_caches();
        $this->assertTrue($quiet($teacher));
    }

    /**
     * The catalogue shows the chosen facts on every course, and nothing while none is chosen.
     */
    public function test_facts_in_the_catalogue(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        $generator = $this->getDataGenerator();
        $category = $generator->create_category();
        for ($i = 0; $i < 6; $i++) {
            $course = $generator->create_course(['category' => $category->id, 'summary' => 'About the course']);
            $generator->create_and_enrol($course, 'student');
        }
        $DB->set_field('enrol', 'cost', '49.00', ['courseid' => $course->id, 'enrol' => 'manual']);
        $DB->set_field('enrol', 'currency', 'EUR', ['courseid' => $course->id, 'enrol' => 'manual']);
        $catalogue = function () use ($category): string {
            $page = new \moodle_page();
            $page->set_url('/course/index.php', ['categoryid' => $category->id]);
            $page->set_context(\context_coursecat::instance($category->id));
            $page->force_theme('educa');
            return $page->get_renderer('core', 'course')->course_category($category->id);
        };
        $html = $catalogue();
        $this->assertStringContainsString('About the course', $html);
        $this->assertStringNotContainsString('educa-cardfacts', $html);

        set_config('cardprice', 1, 'theme_educa');
        set_config('cardparticipants', 1, 'theme_educa');
        set_config('cardupdated', 1, 'theme_educa');
        theme_reset_all_caches();
        $html = $catalogue();
        $this->assertSame(6, substr_count($html, 'educa-cardfacts__price'));
        $this->assertSame(6, substr_count($html, 'educa-cardfacts__participants'));
        $this->assertSame(6, substr_count($html, 'educa-cardfacts__updated'));
        $this->assertStringContainsString('49', $html);
        $this->assertStringNotContainsString('educa-cardfacts__rating', $html);
    }

    /**
     * The login window is offered only to visitors who are not logged in, only when it is switched on, and not on the login page.
     */
    public function test_login_window(): void {
        global $CFG;
        $this->resetAfterTest();
        $page = new \moodle_page();
        $page->set_url('/');
        $page->set_context(\context_system::instance());
        $page->set_pagelayout('frontpage');
        $page->force_theme('educa');

        $this->assertSame('', theme_educa_login_dialog_html($page));

        set_config('loginpopup', 1, 'theme_educa');
        theme_reset_all_caches();
        $page = new \moodle_page();
        $page->set_url('/');
        $page->set_context(\context_system::instance());
        $page->set_pagelayout('frontpage');
        $page->force_theme('educa');
        $html = theme_educa_login_dialog_html($page);
        $this->assertStringContainsString('<dialog', $html);
        $this->assertStringContainsString('name="logintoken"', $html);
        $this->assertStringContainsString('autocomplete="current-password"', $html);
        $this->assertStringContainsString('action="' . $CFG->wwwroot . '/login/index.php"', $html);

        $this->setGuestUser();
        $this->assertStringContainsString('<dialog', theme_educa_login_dialog_html($page));
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame('', theme_educa_login_dialog_html($page));

        $this->setUser(null);
        $CFG->alternateloginurl = 'https://example.com/sso';
        $this->assertSame('', theme_educa_login_dialog_html($page));
        $CFG->alternateloginurl = '';
        $login = new \moodle_page();
        $login->set_url('/login/index.php');
        $login->set_context(\context_system::instance());
        $login->set_pagelayout('login');
        $login->force_theme('educa');
        $this->assertSame('', theme_educa_login_dialog_html($login));
    }

    /**
     * The workspace shows the menu of the person on the dashboard and the profile, only where it is switched on.
     */
    public function test_workspace_menu(): void {
        $this->resetAfterTest();
        $page = function (string $layout, string $path): \moodle_page {
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url($path);
            $page->set_context(\context_system::instance());
            $page->set_pagelayout($layout);
            $page->force_theme('educa');
            return $page;
        };
        $user = $this->getDataGenerator()->create_user(['firstname' => 'Amra', 'lastname' => 'Test']);
        $this->setUser($user);
        $this->assertSame('', theme_educa_work_html($page('mydashboard', '/my/')));
        $this->assertNotContains('educa-work', theme_educa_page_classes($page('mydashboard', '/my/')));

        set_config('workdashboard', 1, 'theme_educa');
        $dashboard = $page('mydashboard', '/my/');
        $html = theme_educa_work_html($dashboard);
        $this->assertContains('educa-work', theme_educa_page_classes($dashboard));
        $this->assertStringContainsString('Amra Test', $html);
        $this->assertStringContainsString('educa-work__rail--gradient educa-work__rail--sticky', $html);
        $this->assertSame(1, substr_count($html, 'aria-current="page"'));
        $this->assertMatchesRegularExpression('~aria-current="page" href="[^"]*/my/"~', $html);
        $this->assertStringContainsString('/login/logout.php?sesskey=' . sesskey(), $html);
        $this->assertSame('', theme_educa_work_html($page('mypublic', '/user/profile.php')));
        $this->assertSame('', theme_educa_work_html($page('frontpage', '/')));

        set_config('workprofile', 1, 'theme_educa');
        set_config('worksticky', 0, 'theme_educa');
        set_config('workhead', 'plain', 'theme_educa');
        $html = theme_educa_work_html($page('mypublic', '/user/profile.php'));
        $this->assertStringContainsString('educa-work__rail--plain', $html);
        $this->assertStringNotContainsString('educa-work__rail--sticky', $html);

        $this->setGuestUser();
        $this->assertSame('', theme_educa_work_html($page('mydashboard', '/my/')));
    }

    /**
     * The blocks at the side stand open as a column only with the setting and only on the pages that visitors read
     * before they learn; inside a course they stay in their drawer.
     */
    public function test_side_column(): void {
        $this->resetAfterTest();
        set_config('theme', 'educa');
        $course = $this->getDataGenerator()->create_course();
        $page = function (string $type, string $url) use ($course): \moodle_page {
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url($url);
            $page->set_context(\context_course::instance($course->id));
            $page->set_pagetype($type);
            $page->force_theme('educa');
            return $page;
        };
        $this->assertFalse(theme_educa_has_side_column($page('course-index', '/course/index.php')));
        $this->assertSame('', theme_educa_side_column_html($page('course-index', '/course/index.php')));

        set_config('sidecolumn', 1, 'theme_educa');
        $open = ['course-index', 'course-index-category', 'course-search', 'course-info', 'enrol-index', 'blog-index',
            'calendar-view'];
        foreach ($open as $type) {
            $this->assertTrue(theme_educa_has_side_column($page($type, '/course/index.php')), $type);
        }
        foreach (['course-view-topics', 'mod-quiz-view', 'site-index', 'my-index', 'admin-index'] as $type) {
            $this->assertFalse(theme_educa_has_side_column($page($type, '/course/view.php')), $type);
            $this->assertSame('', theme_educa_side_column_html($page($type, '/course/view.php')));
        }
        $this->assertContains('educa-sidecolumn', theme_educa_page_classes($page('blog-index', '/blog/index.php')));
        $this->assertNotContains('educa-sidecolumn', theme_educa_page_classes($page('my-index', '/my/index.php')));
        $html = theme_educa_side_column_html($page('course-index', '/course/index.php'));
        $this->assertStringContainsString('(min-width: 1200px)', $html);
        $this->assertStringContainsString('theme_boost-drawers-blocks', $html);
    }

    /**
     * A page describes itself for link previews and as structured data only where the setting asks for it, a hidden
     * course is not described, and no text of the site can end the script.
     */
    public function test_page_meta_and_prefetch(): void {
        global $CFG, $DB, $PAGE;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        $course = $this->getDataGenerator()->create_course([
            'fullname' => 'Meta & more',
            'summary' => '<p>What the course <b>teaches</b>.</p>',
        ]);
        $coursepage = function () use ($course): \moodle_page {
            global $DB;
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url('/course/view.php', ['id' => $course->id]);
            $page->set_course($DB->get_record('course', ['id' => $course->id]));
            $page->set_pagelayout('course');
            $page->force_theme('educa');
            return $page;
        };
        // The path of a page asks Moodle for its menus, and those read the address of the page of the request.
        $PAGE->set_url('/course/view.php', ['id' => $course->id]);
        $this->assertSame('', theme_educa_page_meta_html($coursepage()));
        $this->assertSame('', theme_educa_prefetch_html($coursepage()));

        set_config('pagemeta', 1, 'theme_educa');
        set_config('prefetch', 1, 'theme_educa');
        $html = theme_educa_page_meta_html($coursepage());
        $this->assertStringContainsString('<meta property="og:title" content="Meta &amp; more"', $html);
        $this->assertStringContainsString('<meta name="description" content="What the course teaches."', $html);
        $this->assertStringContainsString('"@type":"Course","name":"Meta \u0026 more"', $html);
        $this->assertStringContainsString('"provider":{"@type":"Organization"', $html);
        $this->assertSame(1, substr_count($html, '</script>'));
        $data = json_decode(preg_replace('~^.*<script type="application/ld\+json">(.*)</script>.*$~s', '$1', $html), true);
        $this->assertSame('https://schema.org', $data['@context']);

        $rules = theme_educa_prefetch_html($coursepage());
        $this->assertStringContainsString('<script type="speculationrules">', $rules);
        $this->assertStringContainsString('sesskey', $rules);
        $this->assertStringContainsString($CFG->wwwroot . '/*', $rules);

        $DB->set_field('course', 'visible', 0, ['id' => $course->id]);
        $this->assertStringNotContainsString('"@type":"Course"', theme_educa_page_meta_html($coursepage()));
    }

    /**
     * Stock photos fill the places without a picture only where the setting asks for them, and a picture of the
     * course itself always comes first.
     */
    public function test_stock_photos_where_a_picture_is_missing(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        $generator = $this->getDataGenerator();
        $category = $generator->create_category();
        $bare = $generator->create_course(['category' => $category->id, 'fullname' => 'Bare course']);
        $own = $generator->create_course(['category' => $category->id, 'fullname' => 'Own course']);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        get_file_storage()->create_file_from_string([
            'contextid' => \context_course::instance($own->id)->id, 'component' => 'course', 'filearea' => 'overviewfiles',
            'itemid' => 0, 'filepath' => '/', 'filename' => 'cover.png',
        ], $png);
        $catalogue = function () use ($category): string {
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url('/course/index.php', ['categoryid' => $category->id]);
            $page->set_context(\context_coursecat::instance($category->id));
            $page->force_theme('educa');
            return $page->get_renderer('core', 'course')->course_category($category->id);
        };
        $coursepage = function (\stdClass $course): \moodle_page {
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url('/course/view.php', ['id' => $course->id]);
            $page->set_course($course);
            $page->set_pagelayout('course');
            $page->force_theme('educa');
            return $page;
        };

        $html = $catalogue();
        $this->assertSame(1, substr_count($html, 'class="courseimage"'));
        $this->assertStringNotContainsString('/local/educacore/demo/', $html);
        $this->assertSame('', theme_educa_course_picture($coursepage($bare)));
        $this->assertSame('', theme_educa_stock_picture($coursepage($bare)->theme, 2));
        $this->assertStringContainsString('[[pix:theme|login]]', theme_educa_login_scss($coursepage($bare)->theme));

        set_config('stockphotos', 1, 'theme_educa');
        $html = $catalogue();
        $this->assertSame(2, substr_count($html, 'class="courseimage"'));
        $this->assertSame(1, substr_count($html, '/local/educacore/demo/'));
        $this->assertStringContainsString('/course/overviewfiles/cover.png', $html);
        $this->assertStringContainsString('/local/educacore/demo/', theme_educa_course_picture($coursepage($bare)));
        $this->assertStringContainsString('cover.png', theme_educa_course_picture($coursepage($own)));
        // The title band of the other pages gets a photo too, and with it the dark layer for its text.
        $page = $coursepage($bare);
        $this->assertStringContainsString('/local/educacore/demo/', theme_educa_stock_picture($page->theme, 2));
        $this->assertStringContainsString('--educa-band-picture: url("', theme_educa_get_setting_scss($page->theme));
        // The login page shows a photo in place of the artwork of the theme.
        $login = theme_educa_login_scss($page->theme);
        $this->assertStringContainsString('/local/educacore/demo/', $login);
        $this->assertStringNotContainsString('[[pix:theme|login]]', $login);
    }

    /**
     * An entry without a picture gets a stock photo on Moodle's own blog pages, in the place of the pictures of an
     * entry, only where the setting asks for stock photos.
     */
    public function test_stock_photo_on_the_blog_pages(): void {
        global $CFG, $DB, $PAGE;

        require_once($CFG->dirroot . '/blog/lib.php');
        require_once($CFG->dirroot . '/blog/locallib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        set_config('enableblogs', 1);
        // The comments of an entry set up the page a second time, which a test page does not allow.
        set_config('blogusecomments', 0);
        $id = $DB->insert_record('post', (object) [
            'module' => 'blog', 'userid' => get_admin()->id, 'subject' => 'Bare entry', 'summary' => '<p>Text</p>',
            'summaryformat' => FORMAT_HTML, 'content' => '', 'publishstate' => 'site', 'created' => time(),
            'lastmodified' => time(),
        ]);
        $render = function () use ($id): string {
            global $PAGE;
            theme_reset_all_caches();
            $PAGE = new \moodle_page();
            $PAGE->set_url('/blog/index.php');
            $PAGE->set_context(\context_system::instance());
            $PAGE->force_theme('educa');
            $renderer = $PAGE->get_renderer('blog');
            $this->assertInstanceOf(\theme_educa\output\core_blog_renderer::class, $renderer);
            $entry = new \blog_entry($id);
            $entry->prepare_render();
            return $renderer->render($entry);
        };
        $html = $render();
        $this->assertStringContainsString('Bare entry', $html);
        $this->assertStringNotContainsString('attachedimages', $html);

        set_config('stockphotos', 1, 'theme_educa');
        $html = $render();
        $this->assertSame(1, substr_count($html, 'class="attachedimages"><img src="'));
        $this->assertSame(1, substr_count($html, '/local/educacore/demo/'));
        $this->assertGreaterThan(strpos($html, 'class="audience"'), strpos($html, 'class="attachedimages"'));
    }

    /**
     * The list of all courses shows its categories as cards with their pictures only where the setting asks for it.
     */
    public function test_categories_as_cards(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('theme', 'educa');
        $generator = $this->getDataGenerator();
        $design = $generator->create_category(['name' => 'Design <b>one</b>']);
        $bare = $generator->create_category(['name' => 'Health']);
        $hidden = $generator->create_category(['name' => 'Archive', 'visible' => 0]);
        $inside = $generator->create_category(['name' => 'Inside', 'parent' => $design->id]);
        $course = $generator->create_course(['category' => $design->id]);
        $generator->create_course(['category' => $design->id]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        get_file_storage()->create_file_from_string([
            'contextid' => \context_course::instance($course->id)->id, 'component' => 'course', 'filearea' => 'overviewfiles',
            'itemid' => 0, 'filepath' => '/', 'filename' => 'cover.png',
        ], $png);
        $list = function (): string {
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url('/course/index.php');
            $page->set_context(\context_system::instance());
            $page->set_pagetype('course-index');
            $page->force_theme('educa');
            return $page->get_renderer('core', 'course')->course_category(0);
        };

        $html = $list();
        $this->assertStringNotContainsString('educa-categories__card', $html);
        $this->assertStringContainsString('collapsible-actions', $html);

        set_config('categorycards', 1, 'theme_educa');
        $html = $list();
        $this->assertStringContainsString('class="educa-categories educa-categorylist"', $html);
        // The category with a course picture shows that one; the three without get a stock photo each.
        $this->assertSame(4, substr_count($html, 'educa-categories__card educa-categories__card--picture'));
        $this->assertSame(1, substr_count($html, '/course/overviewfiles/cover.png'));
        $this->assertSame(3, substr_count($html, '/local/educacore/demo/'));
        $this->assertStringContainsString('categoryid=' . $bare->id, $html);
        $this->assertStringContainsString('Courses: 2', $html);
        $this->assertStringContainsString('Courses: 0', $html);
        // The name is cleaned, a hidden category is marked, and a category inside another one gets no card here.
        $this->assertStringNotContainsString('<b>one</b>', $html);
        $card = 'educa-categories__card educa-categories__card--picture dimmed" data-categoryid="' . $hidden->id;
        $this->assertStringContainsString($card, $html);
        $this->assertStringNotContainsString('data-categoryid="' . $inside->id . '"', $html);

        // Somebody who may not see hidden categories gets no card for one.
        $this->setGuestUser();
        $html = $list();
        $this->assertStringContainsString('data-categoryid="' . $bare->id . '"', $html);
        $this->assertStringNotContainsString('data-categoryid="' . $hidden->id . '"', $html);
    }

    /**
     * The pages of a course and its activities show the menu of the person only where that is switched on, and never to
     * guests, in a quiet activity or on the pages of the site itself.
     */
    public function test_workspace_menu_in_courses(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $page = function (string $layout, \stdClass $course): \moodle_page {
            theme_reset_all_caches();
            $page = new \moodle_page();
            $page->set_url('/course/view.php', ['id' => $course->id]);
            $page->set_course($course);
            $page->set_pagelayout($layout);
            $page->force_theme('educa');
            return $page;
        };
        $this->setUser($user);
        set_config('workdashboard', 1, 'theme_educa');
        $this->assertSame('', theme_educa_work_html($page('course', $course)));
        $this->assertNotContains('educa-work', theme_educa_page_classes($page('incourse', $course)));

        set_config('workcourse', 1, 'theme_educa');
        foreach (['course', 'incourse'] as $layout) {
            $this->assertStringContainsString(fullname($user), theme_educa_work_html($page($layout, $course)));
            $classes = theme_educa_page_classes($page($layout, $course));
            $this->assertContains('educa-work', $classes);
            $this->assertContains('educa-work--course', $classes);
        }
        $this->assertSame('', theme_educa_work_html($page('incourse', get_site())));

        set_config('quietactivities', 'all', 'theme_educa');
        $this->assertSame('', theme_educa_work_html($page('incourse', $course)));
        $this->assertNotContains('educa-work', theme_educa_page_classes($page('incourse', $course)));
        $this->assertNotSame('', theme_educa_work_html($page('course', $course)));

        $this->setGuestUser();
        $this->assertSame('', theme_educa_work_html($page('course', $course)));

        // Only for people enrolled, where that is chosen: a person who is logged in but not enrolled gets no menu.
        $visitor = $this->getDataGenerator()->create_user();
        $this->setUser($visitor);
        $this->assertStringContainsString(fullname($visitor), theme_educa_work_html($page('course', $course)));
        set_config('workenrolled', 1, 'theme_educa');
        $this->assertSame('', theme_educa_work_html($page('course', $course)));
        $this->assertNotContains('educa-work', theme_educa_page_classes($page('course', $course)));
        $this->setUser($user);
        $this->assertStringContainsString(fullname($user), theme_educa_work_html($page('course', $course)));
        $this->assertContains('educa-work', theme_educa_page_classes($page('course', $course)));
    }

    /**
     * The dark mode for a Moodle without colour modes is off until it is chosen, and Moodle's own one is left alone.
     */
    public function test_dark_mode_is_optional(): void {
        global $CFG, $PAGE;
        $this->resetAfterTest();
        $this->setUser($this->getDataGenerator()->create_user());
        $theme = \theme_config::load('educa');
        $this->assertSame('', theme_educa_colour_mode($theme));
        $this->assertSame('', theme_educa_dark_scss($theme));
        $this->assertSame('a { color: #000; }', theme_educa_dark_css('a { color: #000; }', $theme));

        $theme->settings->darkmode = 'dark';
        $on = !theme_educa_core_has_colour_modes();
        $this->assertSame((int) $CFG->branch < 503, $on);
        $this->assertSame($on ? 'dark' : '', theme_educa_colour_mode($theme));
        $this->assertSame($on, theme_educa_dark_scss($theme) !== '');
        $this->assertSame($on, in_array('darkmode', theme_educa_setting_tabs()['general'], true));

        // What a person chose comes first, and nonsense does not count.
        set_user_preference('theme_educa_colourmode', 'light');
        $this->assertSame($on ? 'light' : '', theme_educa_colour_mode($theme));
        set_user_preference('theme_educa_colourmode', 'purple');
        $this->assertSame($on ? 'dark' : '', theme_educa_colour_mode($theme));
        set_user_preference('theme_educa_colourmode', 'auto');

        $PAGE->set_url('/');
        $PAGE->set_context(\context_system::instance());
        $PAGE->force_theme('educa');
        $PAGE->theme->settings->darkmode = 'dark';
        $output = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $this->assertSame($on, strpos($output->htmlattributes(), 'data-educa-colourmode="auto"') !== false);
        $menu = theme_educa_colour_mode_menu($PAGE);
        $this->assertSame($on ? 3 : 0, substr_count($menu, 'role="menuitemradio"'));
        $this->assertSame($on ? 1 : 0, substr_count($menu, 'aria-checked="true"'));

        // Without an account nobody can keep a choice; the setting decides.
        $this->setUser(null);
        $this->assertSame('', theme_educa_colour_mode_menu($PAGE));
        $this->assertSame($on ? 'dark' : '', theme_educa_colour_mode($theme));
    }

    /**
     * The stylesheet with the dark mode is built without a warning. The site for browser tests ends the build on the first one.
     */
    public function test_dark_stylesheet_is_built(): void {
        $this->resetAfterTest();
        $theme = \theme_config::load('educa');
        $theme->settings->darkmode = 'dark';
        $warnings = [];
        set_error_handler(function (int $level, string $text, string $file, int $line) use (&$warnings): bool {
            $warnings[] = "{$text} in {$file}:{$line}";
            return true;
        }, E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE);
        try {
            $css = $theme->get_css_content();
        } finally {
            restore_error_handler();
        }
        $this->assertSame([], array_unique($warnings));
        $this->assertStringContainsString('.educa-footer', $css);
        $this->assertSame(!theme_educa_core_has_colour_modes(), strpos($css, '--educa-dark-bg-fff:') !== false);
    }

    /**
     * The colours of Moodle become properties with the same colour as a fallback, so the light mode stays as it is.
     */
    public function test_dark_styles(): void {
        \theme_config::load('educa');
        $css = '.card { color: #212529; background: #fff; border: 1px solid #dee2e6; }'
            . '.alert { background-color: #fcefdc; }'
            . '.btn-warning { color: #212529; background-color: #f0ad4e; }'
            . '.arrow { background: #fff url("data:image/svg+xml;utf8,%3csvg fill=\'#fff\'/%3e") no-repeat; }'
            . '.hint { color: rgba(0, 0, 0, 0.5); }'
            . '.main { color: var(--bs-primary); }'
            . '.wrong { color: #ca3120; } .deep { background: #dcdcdc; }'
            . '.btn { --bs-btn-bg: #e9ecef; --bs-btn-color: #000; }'
            . ':root { --bs-white: #fff; }'
            . '@media (min-width: 1px) { .inner { color: black; } }'
            . '.educa-box { color: #212529; }'
            . '.educa-dark-start { color: inherit; } .after { color: #212529; }';
        $dark = (new dark_styles())->convert($css);

        $this->assertStringContainsString('.card { color: var(--educa-dark-fg-212529, #212529);', $dark);
        $this->assertStringContainsString('background: var(--educa-dark-bg-fff, #fff);', $dark);
        $this->assertStringContainsString('border: 1px solid var(--educa-dark-line-dee2e6, #dee2e6);', $dark);
        $this->assertStringContainsString('.alert { background-color: var(--educa-dark-bg-fcefdc, #fcefdc);', $dark);
        $this->assertStringContainsString('.hint { color: var(--educa-dark-fg-rgba-0-0-0-0-5, rgba(0, 0, 0, 0.5));', $dark);
        $this->assertStringContainsString('.main { color: var(--educa-dark-fg-primary, var(--bs-primary));', $dark);
        $this->assertStringContainsString('--bs-btn-bg: var(--educa-dark-bg-e9ecef, #e9ecef);', $dark);
        $this->assertStringContainsString('.inner { color: var(--educa-dark-fg-black, black);', $dark);
        // Dark text on a yellow button, the inside of a picture, the values of the whole page and the styles of Educa stay.
        $this->assertStringContainsString('.btn-warning { color: #212529; background-color: #f0ad4e; }', $dark);
        $this->assertStringContainsString('.arrow { background: var(--educa-dark-bg-fff, #fff) url(', $dark);
        $this->assertStringContainsString("utf8,%3csvg fill='#fff'/%3e", $dark);
        $this->assertStringContainsString(':root { --bs-white: #fff; }', $dark);
        $this->assertStringContainsString('.educa-box { color: #212529; }', $dark);
        $this->assertStringContainsString('.after { color: #212529; }', $dark);

        // With the fallbacks put in and without the definitions at its end it is the stylesheet of before.
        $light = substr($dark, 0, strpos($dark, "\n[data-bs-theme=\"dark\"]{"));
        $light = preg_replace('/var\(--educa-dark-[a-z0-9-]+, ((?:[^()]|\([^()]*\))+)\)/', '$1', $light);
        $this->assertSame($css, $light);

        // Every text can be read on every ground.
        preg_match_all('/--educa-dark-(bg|fg)-[a-z0-9-]+:(#[0-9a-f]{6});/', $dark, $values, PREG_SET_ORDER);
        $this->assertGreaterThan(5, count($values));
        foreach ($values as [, $kind, $ground]) {
            foreach ($values as [, $other, $text]) {
                if ($kind === 'bg' && $other === 'fg') {
                    $contrast = (theme_educa_luminance($text) + 0.05) / (theme_educa_luminance($ground) + 0.05);
                    $this->assertGreaterThan(4.5, $contrast, "{$text} on {$ground}");
                }
            }
        }
    }

    /**
     * The colour mode a person chose is part of the export of their data.
     */
    public function test_colour_mode_is_exported(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        set_user_preference('theme_educa_colourmode', 'dark', $user);
        \theme_educa\privacy\provider::export_user_preferences($user->id);
        $writer = \core_privacy\local\request\writer::with_context(\context_system::instance());
        $this->assertSame('dark', $writer->get_user_preferences('theme_educa')->theme_educa_colourmode->value);
    }

    /**
     * Counters count up only when their effect is switched on, and it leaves people alone who ask for less motion.
     */
    public function test_counters_that_count_up_are_an_effect(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/educa/lib.php');
        $this->resetAfterTest();
        $this->assertContains('effectcount', theme_educa_effects());
        $this->assertNotContains('educa-fx-count', theme_educa_effect_classes(\theme_config::load('educa')));

        set_config('effectcount', 1, 'theme_educa');
        $this->assertContains('educa-fx-count', theme_educa_effect_classes(\theme_config::load('educa')));
        $this->assertStringContainsString('.educa-fx-count', \theme_config::load('educa')->get_css_content());
        $this->assertTrue(get_string_manager()->string_exists('effectcount', 'theme_educa'));
        $this->assertTrue(get_string_manager()->string_exists('effectcount_desc', 'theme_educa'));

        // The script touches the numbers only on a page with the class of the effect.
        $script = file_get_contents($CFG->dirroot . '/theme/educa/javascript/blocks.js');
        $this->assertStringContainsString('body.educa-fx-count [data-educa-count]', $script);
        $this->assertStringContainsString('(prefers-reduced-motion: reduce)', $script);
    }
}
