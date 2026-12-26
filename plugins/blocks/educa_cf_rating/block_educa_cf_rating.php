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
 * Course filter (rating) block.
 *
 * @package    block_educa_cf_rating
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course filter (rating) block: cards of courses.
 *
 * @package    block_educa_cf_rating
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_cf_rating extends \local_educacore\block\courses_block {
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
                'filter' => ['type' => 'select', 'options' => $this->yesno_options()],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_course_card' => ['type' => 'colour'],
                'color_course_title' => ['type' => 'colour'],
                'color_course_price' => ['type' => 'colour'],
                'color_button' => ['type' => 'colour'],
            ]),
        ];
    }

    /**
     * The visible courses with the best average rating of the Educa course rating block.
     *
     * When courses are chosen in the settings, only those are considered.
     *
     * @return array
     */
    protected function course_ids(): array {
        global $DB;

        if (!$DB->get_manager()->table_exists('block_educa_course_rating')) {
            return [];
        }
        $sql = 'SELECT r.courseid, AVG(r.rating) AS average, COUNT(1) AS total
                  FROM {block_educa_course_rating} r
                  JOIN {course} c ON c.id = r.courseid AND c.visible = 1
              GROUP BY r.courseid
              ORDER BY average DESC, total DESC, r.courseid DESC';
        $chosen = parent::course_ids();
        $ids = array_map('intval', array_keys($DB->get_records_sql($sql, [], 0, $chosen ? 0 : 12)));
        return $chosen ? array_slice(array_values(array_intersect($ids, $chosen)), 0, 12) : $ids;
    }

    /**
     * Data for the template: the filter by stars, with the steps that at least one course reaches.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $data['ratings'] = [];
        $averages = array_filter(array_column($data['cards'], 'average'));
        foreach ([4, 3] as $stars) {
            if (array_filter($averages, fn($average) => (float) $average >= $stars)) {
                $data['ratings'][] = ['stars' => $stars, 'label' => get_string('ratingfrom', 'block_educa_cf_rating', $stars)];
            }
        }
        $data['filter'] = !empty($data['filter']) && !empty($data['ratings']);
        return $data;
    }
}
