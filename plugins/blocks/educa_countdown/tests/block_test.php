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

namespace block_educa_countdown;

/**
 * Tests of the Countdown block.
 *
 * @package    block_educa_countdown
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
        $record = $this->getDataGenerator()->create_block('educa_countdown', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_countdown', $record, $page)->get_content()->text;
    }

    /**
     * Before the date the block shows the days that are left, afterwards the closing text.
     */
    public function test_before_and_after_the_date(): void {
        $config = ['title' => 'Enrolment', 'end_text' => 'Enrolment is closed'];
        $html = $this->render_block($config + ['until' => time() + 3 * DAYSECS + HOURSECS]);
        $this->assertStringContainsString('data-educa-unit="days">3<', $html);
        $this->assertStringNotContainsString('Enrolment is closed', $html);

        $html = $this->render_block($config + ['until' => time() - HOURSECS]);
        $this->assertStringNotContainsString('data-educa-countdown', $html);
        $this->assertStringContainsString('Enrolment is closed', $html);
        $this->assertSame('', $this->render_block([]));
    }
}
