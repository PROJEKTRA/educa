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

namespace block_educa_course_grid;

/**
 * Performance test of the course cards: the database queries must not pile up with the number of courses.
 *
 * @package    block_educa_course_grid
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class performance_test extends \advanced_testcase {
    /**
     * Creates a course grid block for the given courses.
     *
     * @param array $courseids Courses to show.
     * @return \block_base
     */
    private function course_grid(array $courseids): \block_base {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_course_grid', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) ['courses' => $courseids])),
        ]);
        return block_instance('educa_course_grid', $record, $page);
    }

    /**
     * HTML of the block for the given courses.
     *
     * @param array $courseids Courses to show.
     * @return string
     */
    private function render_cards(array $courseids): string {
        return $this->course_grid($courseids)->get_content()->text;
    }

    /**
     * Renders the block and counts the database queries it needs.
     *
     * @param array $courseids Courses to show.
     * @return int
     */
    private function count_queries(array $courseids): int {
        global $DB;

        $block = $this->course_grid($courseids);
        $before = $DB->perf_get_queries();
        $html = $block->get_content()->text;
        $queries = $DB->perf_get_queries() - $before;
        $this->assertStringContainsString('Course number ' . count($courseids), $html);
        return $queries;
    }

    /**
     * Each further course card may cost one query (its image files), not one for every piece of data.
     */
    public function test_queries_per_course_card(): void {
        $this->resetAfterTest();
        $ids = [];
        for ($i = 1; $i <= 24; $i++) {
            $ids[] = (int) $this->getDataGenerator()->create_course(['fullname' => 'Course number ' . $i])->id;
        }
        $this->setUser($this->getDataGenerator()->create_user());

        // The first rendering fills the caches, which would otherwise be counted as cost of the few courses.
        $this->count_queries(array_slice($ids, 0, 4));
        $few = $this->count_queries(array_slice($ids, 0, 4));
        $many = $this->count_queries($ids);

        $this->assertLessThanOrEqual(30, $many - $few, "Queries for 4 cards: {$few}, for 24 cards: {$many}.");
    }
    /**

     * Prices read together still belong to their own course, and a disabled enrolment method counts for nothing.
     */
    public function test_prices_belong_to_their_course(): void {
        global $DB;
        $this->resetAfterTest();
        $paid = $this->getDataGenerator()->create_course(['fullname' => 'Course number 2']);
        $free = $this->getDataGenerator()->create_course(['fullname' => 'Course number 1']);
        $manual = ['courseid' => $paid->id, 'enrol' => 'manual'];
        $DB->set_field('enrol', 'cost', '25', $manual);
        $DB->set_field('enrol', 'currency', 'EUR', $manual);
        $DB->insert_record('enrol', (object) [
            'enrol' => 'fee',
            'courseid' => $free->id,
            'status' => ENROL_INSTANCE_DISABLED,
            'cost' => '99',
            'currency' => 'EUR',
        ]);
        $this->setUser($this->getDataGenerator()->create_user());

        $html = $this->render_cards([(int) $free->id, (int) $paid->id]);
        $this->assertStringContainsString('25.00', $html);
        $this->assertStringNotContainsString('99.00', $html);
        $this->assertStringContainsString(get_string('free', 'local_educacore'), $html);
    }
}
