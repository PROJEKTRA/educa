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

namespace block_educa_shape_cards;

/**
 * Integration test of the Cards with shaped pictures block.
 *
 * @package    block_educa_shape_cards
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
        $config = (object) [
            'title' => 'Hello<script>x</script>',
            'items' => 2,
            'wave' => 'both',
            'title1' => 'First<script>y</script>',
            'color1' => '#7a3b5d',
            'title2' => 'Second',
            'color2' => '#ffe7a8',
            'color_shape2' => 'red;x',
            'link2' => 'https://example.com/',
        ];
        $record = $this->getDataGenerator()->create_block('educa_shape_cards', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_shape_cards', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringContainsString('First', $html);
        $this->assertStringNotContainsString('<script', $html);
        // Every card gets the mode whose text can be read on its ground; only a card with a link has the arrow.
        $this->assertStringContainsString('--educa-color: #7a3b5d', $html);
        $this->assertSame(1, substr_count($html, 'data-bs-theme="light" data-educa-item'));
        $this->assertSame(1, substr_count($html, 'educa-shapecards__arrow'));
        $this->assertStringNotContainsString('red;x', $html);
        // The waves are there only when they are chosen, and only a known choice counts.
        $this->assertStringContainsString('educa-shapecards--wave-both', $html);
        foreach (['', 'sideways'] as $choice) {
            $config->wave = $choice;
            $record = $this->getDataGenerator()->create_block('educa_shape_cards', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize($config)),
            ]);
            $html = block_instance('educa_shape_cards', $record, $page)->get_content()->text;
            $this->assertStringNotContainsString('educa-shapecards__wave', $html, $choice);
        }
        $empty = $this->getDataGenerator()->create_block('educa_shape_cards');
        $this->assertIsString(block_instance('educa_shape_cards', $empty, $page)->get_content()->text);
    }
}
