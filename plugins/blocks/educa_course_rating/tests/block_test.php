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

namespace block_educa_course_rating;

/**
 * Integration test of the Course rating block.
 *
 * @package    block_educa_course_rating
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \block_educa_course_rating
 * @covers     \block_educa_course_rating\rating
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
        require_once($CFG->dirroot . '/blocks/educa_course_rating/block_educa_course_rating.php');
        $page = new \moodle_page();
        $page->set_url('/course/view.php', ['id' => $course->id]);
        $page->set_course($course);
        $record = $this->getDataGenerator()->create_block('educa_course_rating', [
            'parentcontextid' => \context_course::instance($course->id)->id,
        ]);
        return block_instance('educa_course_rating', $record, $page)->get_content()->text;
    }

    /**
     * Average and distribution are computed, and a second rating of the same user replaces the first.
     */
    public function test_summary_and_replacement(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $one = $generator->create_user();
        $two = $generator->create_user();

        rating::save($course->id, $one->id, 5);
        rating::save($course->id, $two->id, 2);
        $summary = rating::summary($course->id);
        $this->assertSame(2, $summary['count']);
        $this->assertSame('3.5', $summary['average']);

        rating::save($course->id, $two->id, 4);
        $summary = rating::summary($course->id);
        $this->assertSame(2, $summary['count']);
        $this->assertSame('4.5', $summary['average']);
        $this->assertSame(4, rating::user_rating($course->id, $two->id));
    }

    /**
     * Values outside one to five are refused.
     */
    public function test_invalid_value_is_refused(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        $this->expectException(\invalid_parameter_exception::class);
        rating::save($course->id, $user->id, 6);
    }

    /**
     * The form is shown only to enrolled users, and the block shows the average.
     */
    public function test_form_only_for_enrolled_users(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_user();
        $other = $generator->create_user();
        $generator->enrol_user($student->id, $course->id);
        rating::save($course->id, $student->id, 4);

        $this->setUser($student);
        $html = $this->render_on_course($course);
        $this->assertStringContainsString('4.0', $html);
        $this->assertStringContainsString('name="rating"', $html);

        $this->setUser($other);
        $this->assertStringNotContainsString('name="rating"', $this->render_on_course($course));
    }

    /**
     * Ratings are exported and deleted through the privacy provider.
     */
    public function test_privacy_provider(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $user = $generator->create_user();
        $other = $generator->create_user();
        rating::save($course->id, $user->id, 3);
        rating::save($course->id, $other->id, 5);
        $context = \context_course::instance($course->id);

        $list = privacy\provider::get_contexts_for_userid($user->id);
        $this->assertSame([$context->id], array_map('intval', $list->get_contextids()));

        $approved = new \core_privacy\local\request\approved_contextlist($user, 'block_educa_course_rating', [$context->id]);
        privacy\provider::delete_data_for_user($approved);
        $this->assertFalse($DB->record_exists('block_educa_course_rating', ['userid' => $user->id]));
        $this->assertTrue($DB->record_exists('block_educa_course_rating', ['userid' => $other->id]));
    }
    /**
     * A double click: the second request did not see the first rating yet and must not fail or add a second row.
     */
    public function test_parallel_rating_of_the_same_user(): void {
        global $DB;
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $user = $this->getDataGenerator()->create_user();
        rating::save($course->id, $user->id, 2);

        $insert = new \ReflectionMethod(rating::class, 'insert');
        $insert->setAccessible(true);
        $insert->invoke(null, (int) $course->id, (int) $user->id, 4, time());

        $this->assertSame(4, rating::user_rating($course->id, $user->id));
        $this->assertSame(1, $DB->count_records(rating::TABLE, ['courseid' => $course->id]));
    }
}
