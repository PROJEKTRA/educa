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

namespace local_educacore;

/**
 * Tests for the block appearance settings.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\spacing
 */
final class spacing_test extends \basic_testcase {
    /**
     * Offered values produce a style, including an explicit zero.
     */
    public function test_margin_style(): void {
        $config = (object) ['margin_top' => '-20', 'margin_bottom' => 'zero'];
        $this->assertSame('margin-top:-20px;margin-bottom:0px;', spacing::margin_style($config));
        $this->assertSame('', spacing::margin_style(null));
    }

    /**
     * Values the form does not offer never reach the page.
     */
    public function test_margin_style_rejects_other_values(): void {
        foreach (['0', '7', '205', '10px', '10;color:red', '"><script>'] as $value) {
            $this->assertSame('', spacing::margin_style((object) ['margin_top' => $value]), $value);
        }
    }

    /**
     * Custom classes cannot break out of the class attribute.
     */
    public function test_css_class(): void {
        $this->assertSame('one two-b_c', spacing::css_class((object) ['css_class' => ' one two-b_c ']));
        $this->assertSame('a onclickx1', spacing::css_class((object) ['css_class' => 'a" onclick="x(1)']));
    }
}
