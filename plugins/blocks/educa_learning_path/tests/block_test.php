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

namespace block_educa_learning_path;

/**
 * Tests of the Learning path block.
 *
 * @package    block_educa_learning_path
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
        $record = $this->getDataGenerator()->create_block('educa_learning_path', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_learning_path', $record, $page)->get_content()->text;
    }

    /**
     * The steps show the progress of the person who looks at them, and hidden courses are left out.
     */
    public function test_progress_and_hidden_courses(): void {
        global $DB;

        set_config('enablecompletion', 1);
        $generator = $this->getDataGenerator();
        $first = $generator->create_course(['fullname' => 'First course', 'enablecompletion' => 1]);
        $second = $generator->create_course(['fullname' => 'Second course', 'enablecompletion' => 1]);
        $hidden = $generator->create_course(['fullname' => 'Secret course', 'visible' => 0]);
        $user = $generator->create_and_enrol($first);
        $generator->enrol_user($user->id, $second->id);
        $DB->insert_record('course_completions', (object) [
            'userid' => $user->id,
            'course' => $first->id,
            'timecompleted' => time(),
        ]);
        $pages = [];
        for ($i = 0; $i < 4; $i++) {
            $pages[] = $generator->create_module('page', ['course' => $second->id, 'completion' => 1]);
        }
        $DB->insert_record('course_modules_completion', (object) [
            'coursemoduleid' => $pages[0]->cmid,
            'userid' => $user->id,
            'completionstate' => 1,
            'timemodified' => time(),
        ]);
        $config = ['items' => '3', 'course1' => $first->id, 'course2' => $second->id, 'course3' => $hidden->id];

        $this->setUser($user);
        $html = $this->render_block($config + ['title2' => 'Own heading']);
        $this->assertSame(2, substr_count($html, 'data-educa-item'));
        $this->assertSame(1, substr_count($html, 'educa-path__step--done'));
        $this->assertStringContainsString('25% completed', $html);
        $this->assertStringContainsString('Own heading', $html);
        $this->assertStringContainsString('Second course', $html);
        $this->assertStringNotContainsString('Secret course', $html);

        $this->assertStringNotContainsString('% completed', $this->render_block($config + ['show_progress' => '0']));
        $this->setUser($generator->create_user());
        $this->assertStringNotContainsString('educa-path__state', $this->render_block($config));
    }
}
