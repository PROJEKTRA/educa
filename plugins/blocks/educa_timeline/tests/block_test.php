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

namespace block_educa_timeline;

/**
 * Tests of the Timeline block.
 *
 * @package    block_educa_timeline
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Loads the class of all blocks and logs in as administrator.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $this->resetAfterTest();
        $this->setAdminUser();
    }

    /**
     * Renders the block with the given configuration.
     *
     * @param array $config Block configuration.
     * @return string
     */
    private function render_block(array $config): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_timeline', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_timeline', $record, $page)->get_content()->text;
    }

    /**
     * The entries keep their order and only the chosen number is shown.
     */
    public function test_order_and_number(): void {
        $html = $this->render_block([
            'items' => '2',
            'period1' => '2019',
            'title1' => 'First<script>x</script>',
            'period2' => '2024',
            'title2' => 'Second',
            'title3' => 'Third',
        ]);
        $this->assertMatchesRegularExpression('/2019.*First.*2024.*Second/s', $html);
        $this->assertSame(2, substr_count($html, 'data-educa-item'));
        $this->assertStringNotContainsString('Third', $html);
        $this->assertStringNotContainsString('<script', $html);
    }
}
