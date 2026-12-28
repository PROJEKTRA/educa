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

namespace block_educa_simple_counters;

/**
 * Integration test of the Simple counters block.
 *
 * @package    block_educa_simple_counters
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
        $config = (object) ['counter_1' => 'Hello<script>x</script>'];
        $record = $this->getDataGenerator()->create_block('educa_simple_counters', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_simple_counters', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);

        $empty = $this->getDataGenerator()->create_block('educa_simple_counters');
        $this->assertIsString(block_instance('educa_simple_counters', $empty, $page)->get_content()->text);
    }

    /**
     * Every number is marked for the script that counts it up, and stands in the page as it was typed.
     */
    public function test_numbers_are_marked_for_counting(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['counter_1' => '6,500', 'counter_1_text' => 'Students', 'counter_3' => '42'];
        $record = $this->getDataGenerator()->create_block('educa_simple_counters', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_simple_counters', $record, $page)->get_content()->text;
        $this->assertSame(2, substr_count($html, 'data-educa-count'));
        $this->assertStringContainsString('data-educa-count>6,500', $html);
        $this->assertStringContainsString('data-educa-count>42', $html);
        $this->assertStringNotContainsString('educa-simple_counters--', $html);

        // Numbers in the middle are a class of the block; a value that is not offered changes nothing.
        foreach (['center' => true, 'right' => false] as $align => $marked) {
            $config->align = $align;
            $record = $this->getDataGenerator()->create_block('educa_simple_counters', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize($config)),
            ]);
            $html = block_instance('educa_simple_counters', $record, $page)->get_content()->text;
            $this->assertSame($marked, str_contains($html, 'educa-simple_counters educa-simple_counters--center '));
            $this->assertStringNotContainsString('educa-simple_counters--right', $html);
        }
    }
}
