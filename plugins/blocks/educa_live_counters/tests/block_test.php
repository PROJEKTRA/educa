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

namespace block_educa_live_counters;

/**
 * Tests of the Live numbers block.
 *
 * @package    block_educa_live_counters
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
        $record = $this->getDataGenerator()->create_block('educa_live_counters', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_live_counters', $record, $page)->get_content()->text;
    }

    /**
     * Hidden courses and suspended people do not count, and a number of zero is left out.
     */
    public function test_numbers(): void {
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $hidden = $generator->create_course(['visible' => 0]);
        $generator->create_and_enrol($course);
        $generator->create_and_enrol($course);
        $generator->create_and_enrol($course, 'editingteacher');
        $generator->create_and_enrol($hidden);
        $suspended = $generator->create_user(['suspended' => 1]);
        $generator->enrol_user($suspended->id, $course->id);
        $generator->create_module('page', ['course' => $course->id]);
        $generator->create_module('label', ['course' => $course->id]);

        $html = $this->render_block([]);
        preg_match_all('~__number"[^>]*>([^<]*)</strong>\s*<span class="educa-live__label">([^<]*)<~', $html, $found);
        $expected = ['Participants' => '3', 'Courses' => '1', 'Teachers' => '1', 'Activities' => '1'];
        $this->assertSame($expected, array_combine($found[2], $found[1]));
        $this->assertStringNotContainsString('Teachers', $this->render_block(['show_teachers' => '0']));
    }
}
