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

namespace block_educa_recent_courses;

/**
 * Integration test of the Recently viewed courses block.
 *
 * @package    block_educa_recent_courses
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
        $record = $this->getDataGenerator()->create_block('educa_recent_courses', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_recent_courses', $record, $page)->get_content()->text;
    }

    /**
     * Courses the user has opened are shown with a safe name; a hidden course and unopened courses are not.
     */
    public function test_viewed_courses_are_shown_to_those_who_may_see_them(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $seen = $generator->create_course(['fullname' => 'Open<script>x</script> course', 'shortname' => 'OPEN']);
        $hidden = $generator->create_course(['fullname' => 'Secret course', 'shortname' => 'SECRET', 'visible' => 0]);
        $unseen = $generator->create_course(['fullname' => 'Never opened course', 'shortname' => 'NEVER']);

        $student = $generator->create_user();
        foreach ([$seen, $hidden, $unseen] as $course) {
            $generator->enrol_user($student->id, $course->id);
        }
        foreach ([$seen, $hidden] as $course) {
            $DB->insert_record('user_lastaccess', (object) [
                'userid' => $student->id,
                'courseid' => $course->id,
                'timeaccess' => time(),
            ]);
        }
        $this->setUser($student);
        $html = $this->render_block(['price' => '1']);
        $this->assertStringContainsString('Open', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Secret course', $html);
        $this->assertStringNotContainsString('Never opened course', $html);
    }

    /**
     * An empty configuration shows nothing and does not fail.
     */
    public function test_empty_configuration(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->assertIsString($this->render_block([]));
    }
}
