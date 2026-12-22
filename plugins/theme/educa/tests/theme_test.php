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
     * The front page layout offers all regions.
     */
    public function test_frontpage_regions(): void {
        $theme = \theme_config::load('educa');
        $expected = ['fullwidth-top', 'above-content', 'below-content', 'fullwidth-bottom', 'side-pre'];
        $this->assertSame($expected, $theme->layouts['frontpage']['regions']);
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
        foreach (['brandcolor', 'fontbody', 'loginbackgroundimage', 'footerbody4', 'social_github'] as $name) {
            $this->assertContains($name, $names);
        }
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
            $this->assertSame('drawers.php', $theme->layouts[$layout]['file']);
            $this->assertSame('educa', $theme->layouts[$layout]['theme']);
        }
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
        $this->assertSame('<body>T</body>', theme_educa_insert_regions('<body></body>', 'T', ''));
        $this->assertDebuggingCalled();
    }
}
