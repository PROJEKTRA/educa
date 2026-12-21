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
