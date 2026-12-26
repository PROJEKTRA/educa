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
 * Courses slider block.
 *
 * @package    block_educa_courses_slider
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Courses slider block: cards of courses.
 *
 * @package    block_educa_courses_slider
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_courses_slider extends \local_educacore\block\courses_block {
    /**
     * Fields of the block.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => array_merge([
                'autoplay' => ['type' => 'select', 'options' => $this->yesno_options()],
                'autoplay_speed' => ['type' => 'select', 'options' => $this->speed_options(), 'default' => '6'],
                'loop' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'style' => ['type' => 'select', 'options' => [
                    '' => get_string('style_standard', 'block_educa_courses_slider'),
                    'ground' => get_string('style_ground', 'block_educa_courses_slider'),
                ]],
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
     * Ids of the courses to show: the chosen ones, or the newest courses while none is chosen.
     *
     * @return array
     */
    protected function course_ids(): array {
        global $DB;

        $chosen = parent::course_ids();
        if ($chosen) {
            return $chosen;
        }
        $sql = 'SELECT id, timecreated FROM {course} WHERE visible = 1 AND id <> :site ORDER BY timecreated DESC, id DESC';
        return array_map('intval', array_keys($DB->get_records_sql($sql, ['site' => SITEID], 0, 8)));
    }
}
