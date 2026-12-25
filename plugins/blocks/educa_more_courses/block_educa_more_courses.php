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

/**
 * Related courses block.
 *
 * @package    block_educa_more_courses
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Related courses block: cards of courses.
 *
 * @package    block_educa_more_courses
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_more_courses extends \local_educacore\block\courses_block {
    /**
     * Fields of the block.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => array_merge([
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
            ], $this->course_fields(), [
                'courses' => ['type' => 'courses'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_course_card' => ['type' => 'colour'],
                'color_course_title' => ['type' => 'colour'],
                'color_course_subtitle' => ['type' => 'colour'],
                'color_course_price' => ['type' => 'colour'],
                'color_button' => ['type' => 'colour'],
            ]),
        ];
    }

    /**
     * Configured courses, or else other visible courses of the category of the current course.
     *
     * @return array
     */
    protected function course_ids(): array {
        global $DB;

        $ids = parent::course_ids();
        $course = $this->page->course;
        if ($ids || empty($course->id) || $course->id == SITEID) {
            return $ids;
        }
        $select = 'category = :category AND visible = 1 AND id <> :id';
        $params = ['category' => $course->category, 'id' => $course->id];
        return array_keys($DB->get_records_select('course', $select, $params, 'sortorder ASC', 'id', 0, 8));
    }
}
