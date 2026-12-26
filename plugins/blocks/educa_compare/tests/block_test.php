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

namespace block_educa_compare;

/**
 * Tests of the Comparison block.
 *
 * @package    block_educa_compare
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
        $record = $this->getDataGenerator()->create_block('educa_compare', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_compare', $record, $page)->get_content()->text;
    }

    /**
     * Plus and minus become signs with a text for screen readers, columns without a name are left out.
     */
    public function test_table(): void {
        $html = $this->render_block([
            'items' => '2',
            'column_1' => 'Basic',
            'column_3' => 'Premium',
            'column_3_link' => 'https://example.com/premium',
            'highlight' => '3',
            'title1' => 'Certificate',
            'value_11' => '-',
            'value_21' => 'Not shown',
            'value_31' => '+',
            'title2' => 'Lessons<script>x</script>',
            'value_12' => '10',
            'value_32' => '40',
        ]);
        $this->assertSame(2, substr_count($html, '<th scope="col"'));
        $this->assertSame(2, substr_count($html, '<th scope="row"'));
        $this->assertStringNotContainsString('Not shown', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertSame(1, substr_count($html, 'fa-check'));
        $this->assertSame(1, substr_count($html, 'fa-minus'));
        $this->assertSame(1, substr_count($html, 'https://example.com/premium'));
        // The heading, two lines and the line of the button.
        $this->assertSame(4, substr_count($html, 'educa-compare__best'));
        $this->assertSame('', $this->render_block(['title' => 'Only a title']));
    }
}
