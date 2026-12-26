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
 * The icons drawn for Educa: each has its picture and its style, and a block shows it.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\safe
 */
final class icons_test extends \advanced_testcase {
    /**
     * Every icon of the list has a picture and a style, and no picture is left without a name in the list.
     */
    public function test_every_icon_has_its_picture_and_style(): void {
        global $CFG;
        $folder = $CFG->dirroot . '/local/educacore/pix/icons';
        $styles = file_get_contents($CFG->dirroot . '/local/educacore/styles.css');
        $names = safe::own_icons();
        $this->assertNotEmpty($names);
        foreach ($names as $name) {
            $this->assertMatchesRegularExpression('/^[a-z-]+$/', $name);
            $picture = file_get_contents($folder . '/' . $name . '.svg');
            $this->assertStringContainsString('viewBox="0 0 24 24"', $picture, $name);
            $this->assertStringNotContainsString('<script', $picture, $name);
            $rule = '.educa-icon-' . $name . " {\n    --educa-icon: url([[pix:local_educacore|icons/" . $name . ']]);';
            $this->assertStringContainsString($rule, $styles, $name);
            $this->assertSame('educa-icon fa-fw educa-icon-' . $name, safe::icons()['educa-' . $name]);
        }
        $pictures = array_map(fn($path) => basename($path, '.svg'), glob($folder . '/*.svg'));
        sort($pictures);
        sort($names);
        $this->assertSame($names, $pictures);
        // The icons of Font Awesome stay first: stored names keep their meaning.
        $this->assertSame('graduation-cap', array_key_first(safe::icons()));
    }

    /**
     * A block shows a chosen icon of the set, and leaves out a name that is not in it.
     */
    public function test_block_shows_an_own_icon(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $page = new \moodle_page();
        $page->set_url('/');
        $config = ['title' => 'Boxes', 'items' => '2', 'title1' => 'One', 'icon1' => 'educa-leaf', 'title2' => 'Two',
            'icon2' => 'educa-nothing'];
        $record = $this->getDataGenerator()->create_block('educa_boxes', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        $html = block_instance('educa_boxes', $record, $page)->get_content()->text;
        $this->assertStringContainsString('educa-icon fa-fw educa-icon-leaf', $html);
        $this->assertStringNotContainsString('educa-nothing', $html);
    }
}
