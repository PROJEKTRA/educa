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

namespace block_educa_course_details;

/**
 * Integration test of the Course enrolment block.
 *
 * @package    block_educa_course_details
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders the block on a course page.
     *
     * @param \stdClass $course Course.
     * @return string
     */
    private function render_on_course(\stdClass $course): string {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_course_details/block_educa_course_details.php');
        $page = new \moodle_page();
        $page->set_url('/course/view.php', ['id' => $course->id]);
        $page->set_course($course);
        $record = $this->getDataGenerator()->create_block('educa_course_details', [
            'parentcontextid' => \context_course::instance($course->id)->id,
            'configdata' => base64_encode(serialize((object) ['title' => 'Enrol<script>x</script>'])),
        ]);
        return block_instance('educa_course_details', $record, $page)->get_content()->text;
    }

    /**
     * The enrol link is shown to people who are not enrolled and not to those who are.
     */
    public function test_enrol_link_only_for_those_not_enrolled(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $enrolled = $generator->create_user();
        $generator->enrol_user($enrolled->id, $course->id);

        $this->setUser($student);
        $html = $this->render_on_course($course);
        $this->assertStringContainsString('/enrol/index.php?id=' . $course->id, $html);

        $this->setUser($enrolled);
        $this->assertStringNotContainsString('/enrol/index.php', $this->render_on_course($course));
    }
}
