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
 * Course finder block.
 *
 * @package    block_educa_course_finder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course cards that can be searched and filtered by category without loading the page again.
 *
 * @package    block_educa_course_finder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_finder extends \local_educacore\block\courses_block {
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
                'courses' => ['type' => 'courses'],
            ], $this->course_fields(), [
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ]),
        ];
    }

    /**
     * The chosen courses, or the newest ones when none are chosen.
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
        return array_keys($DB->get_records_sql($sql, ['site' => SITEID], 0, self::MAXCARDS));
    }

    /**
     * Adds the filters: the categories of the courses, their prices and their ratings.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $ids = array_unique(array_column($data['cards'], 'categoryid'));
        \core_course_category::get_many($ids);
        $data['categories'] = [];
        foreach ($ids as $id) {
            $category = \core_course_category::get($id, IGNORE_MISSING);
            if ($category) {
                $data['categories'][] = ['id' => $id, 'name' => $category->get_formatted_name()];
            }
        }
        $data['hascategories'] = count($data['categories']) > 1;
        // A filter is offered when it can tell the courses apart.
        $prices = array_filter(array_column($data['cards'], 'price'));
        $data['hasprices'] = $prices && count(array_unique(array_column($data['cards'], 'paid'))) > 1;
        $data['ratings'] = [];
        $averages = array_filter(array_column($data['cards'], 'average'));
        foreach ([4, 3] as $stars) {
            if (array_filter($averages, fn($average) => (float) $average >= $stars)) {
                $data['ratings'][] = ['stars' => $stars, 'label' => get_string('ratingfrom', 'block_educa_course_finder', $stars)];
            }
        }
        $data['hasratings'] = !empty($data['ratings']);
        return $data;
    }
}
