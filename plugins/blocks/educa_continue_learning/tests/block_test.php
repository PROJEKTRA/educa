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

namespace block_educa_continue_learning;

/**
 * Tests of the Continue learning block.
 *
 * @package    block_educa_continue_learning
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
        $record = $this->getDataGenerator()->create_block('educa_continue_learning', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_continue_learning', $record, $page)->get_content()->text;
    }

    /**
     * The block leads to the first open activity, leaves out finished courses and asks visitors to log in.
     */
    public function test_next_step(): void {
        global $DB;

        set_config('enablecompletion', 1);
        $generator = $this->getDataGenerator();
        $open = $generator->create_course(['fullname' => 'Open course', 'enablecompletion' => 1]);
        $finished = $generator->create_course(['fullname' => 'Finished course', 'enablecompletion' => 1]);
        $user = $generator->create_and_enrol($open);
        $generator->enrol_user($user->id, $finished->id);
        $first = $generator->create_module('page', ['course' => $open->id, 'name' => 'First page', 'completion' => 1]);
        $generator->create_module('page', ['course' => $open->id, 'name' => 'Hidden page', 'completion' => 1, 'visible' => 0]);
        $next = $generator->create_module('page', ['course' => $open->id, 'name' => 'Second page', 'completion' => 1]);
        $DB->insert_record('course_modules_completion', (object) [
            'coursemoduleid' => $first->cmid,
            'userid' => $user->id,
            'completionstate' => 1,
            'timemodified' => time(),
        ]);
        $DB->insert_record('course_completions', (object) [
            'userid' => $user->id,
            'course' => $finished->id,
            'timecompleted' => time(),
        ]);

        $this->setUser($user);
        $html = $this->render_block([]);
        $this->assertStringContainsString('50% completed', $html);
        $this->assertStringContainsString('Second page', $html);
        $this->assertStringContainsString('/mod/page/view.php?id=' . $next->cmid, $html);
        $this->assertStringNotContainsString('Hidden page', $html);
        $this->assertStringNotContainsString('Finished course', $html);

        $this->setUser(0);
        $html = $this->render_block([]);
        $this->assertStringContainsString('/login/index.php', $html);
        $this->assertStringNotContainsString('Open course', $html);
    }
}
