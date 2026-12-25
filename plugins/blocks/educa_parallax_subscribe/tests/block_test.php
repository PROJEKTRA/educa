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

namespace block_educa_parallax_subscribe;

/**
 * Integration test of the Parallax subscribe block.
 *
 * @package    block_educa_parallax_subscribe
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders the block with the given configuration.
     *
     * @param array $config Block configuration.
     * @return string
     */
    private function render_block(array $config): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_parallax_subscribe', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_parallax_subscribe', $record, $page)->get_content()->text;
    }

    /**
     * Text is made safe, a script address does not become a link, and an empty block survives.
     */
    public function test_output_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['title' => 'Hello<script>x</script>', 'button_url' => 'javascript:alert(1)'];
        $record = $this->getDataGenerator()->create_block('educa_parallax_subscribe', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_parallax_subscribe', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);

        $empty = $this->getDataGenerator()->create_block('educa_parallax_subscribe');
        $this->assertIsString(block_instance('educa_parallax_subscribe', $empty, $page)->get_content()->text);
    }

    /**
     * A date in the future shows a countdown, a past date and no date show none.
     */
    public function test_countdown(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $html = $this->render_block(['title' => 'Soon', 'date' => time() + 3 * DAYSECS + 60]);
        $this->assertStringContainsString('data-educa-countdown', $html);
        $this->assertStringContainsString('data-educa-unit="days">3<', $html);
        $this->assertStringNotContainsString('data-educa-countdown', $this->render_block(['title' => 'Soon', 'date' => time() - 60]));
        $this->assertStringNotContainsString('data-educa-countdown', $this->render_block(['title' => 'Soon', 'date' => 'x']));
        $this->assertStringNotContainsString('data-educa-countdown', $this->render_block(['title' => 'Soon']));
    }
}
