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

namespace block_educa_notice;

/**
 * Tests of the Notice block.
 *
 * @package    block_educa_notice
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
        $record = $this->getDataGenerator()->create_block('educa_notice', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_notice', $record, $page)->get_content()->text;
    }

    /**
     * A notice disappears on its date, and a new text is not hidden by a browser that remembers the old one.
     */
    public function test_end_and_memory(): void {
        $first = $this->render_block(['text' => 'First <script>x</script>message']);
        $this->assertStringContainsString('First', $first);
        $this->assertStringNotContainsString('<script', $first);
        $this->assertMatchesRegularExpression('/data-educa-notice="educa-notice-\d+-[0-9a-f]{8}"/', $first);
        preg_match('/-([0-9a-f]{8})"/', $first, $old);
        preg_match('/-([0-9a-f]{8})"/', $this->render_block(['text' => 'Second message']), $new);
        $this->assertNotSame($old[1], $new[1]);

        $this->assertStringContainsString('Message', $this->render_block(['text' => 'Message', 'show_until' => time() + HOURSECS]));
        $this->assertSame('', $this->render_block(['text' => 'Message', 'show_until' => time() - HOURSECS]));
        $fixed = $this->render_block(['text' => 'Message', 'closable' => '0']);
        $this->assertStringNotContainsString('<button', $fixed);
    }
}
