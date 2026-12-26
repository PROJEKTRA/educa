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

namespace block_educa_hero_wave;

/**
 * Integration test of the Hero with waves block.
 *
 * @package    block_educa_hero_wave
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Typed text is shown and made safe, and the block survives an empty configuration.
     */
    public function test_output_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['title' => 'Hello<script>x</script>'];
        $record = $this->getDataGenerator()->create_block('educa_hero_wave', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_hero_wave', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);
        // The wave closes the block also without a picture; the shapes come with the picture only.
        $this->assertStringContainsString('educa-wavehero__wave', $html);
        $this->assertStringNotContainsString('educa-wavehero__blob', $html);

        $config = (object) ['title' => 'Hello', 'color_bg' => '#7a3b5d', 'color_next' => '#ffe7a8', 'color_shape' => 'red;x'];
        $record = $this->getDataGenerator()->create_block('educa_hero_wave', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_hero_wave', $record, $page)->get_content()->text;
        $this->assertStringContainsString('--educa-color-bg: #7a3b5d', $html);
        $this->assertStringContainsString('--educa-color-next: #ffe7a8', $html);
        $this->assertStringNotContainsString('red;x', $html);
        $this->assertStringContainsString('educa-own-ground--dark', $html);
        $empty = $this->getDataGenerator()->create_block('educa_hero_wave');
        $this->assertIsString(block_instance('educa_hero_wave', $empty, $page)->get_content()->text);
    }

    /**
     * The search field is there only when it is switched on, and it searches the courses of this site.
     */
    public function test_search_field(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        $page = new \moodle_page();
        $page->set_url('/');
        foreach (['1' => 1, '0' => 0] as $choice => $forms) {
            $record = $this->getDataGenerator()->create_block('educa_hero_wave', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize((object) ['title' => 'Hello', 'search' => (string) $choice])),
            ]);
            $html = block_instance('educa_hero_wave', $record, $page)->get_content()->text;
            $this->assertSame($forms, substr_count($html, 'action="' . $CFG->wwwroot . '/course/search.php"'));
        }
    }
}
