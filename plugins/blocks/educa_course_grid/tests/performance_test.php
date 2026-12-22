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
     * Renders the block and counts the database queries it needs.
     *
     * @param array $courseids Courses to show.
     * @return int
     */
    private function count_queries(array $courseids): int {
        global $DB;

        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_course_grid', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) ['courses' => $courseids])),
        ]);
        $block = block_instance('educa_course_grid', $record, $page);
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
}
