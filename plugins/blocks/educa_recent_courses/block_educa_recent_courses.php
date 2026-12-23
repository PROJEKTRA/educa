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
 * Recently viewed courses block.
 *
 * @package    block_educa_recent_courses
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Recently viewed courses block: cards of courses.
 *
 * @package    block_educa_recent_courses
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_recent_courses extends \local_educacore\block\courses_block {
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
                'color_course_price' => ['type' => 'colour'],
                'color_button' => ['type' => 'colour'],
            ]),
        ];
    }

    /**
     * The courses the current user has opened most recently.
     *
     * When courses are chosen in the settings, only those are considered.
     *
     * @return array
     */
    protected function course_ids(): array {
        global $DB, $USER;

        if (!isloggedin() || isguestuser()) {
            return [];
        }
        $sql = 'SELECT courseid FROM {user_lastaccess} WHERE userid = :userid ORDER BY timeaccess DESC';
        $chosen = parent::course_ids();
        $records = $DB->get_records_sql($sql, ['userid' => $USER->id], 0, $chosen ? 0 : 12);
        $ids = array_map('intval', array_keys($records));
        return $chosen ? array_slice(array_values(array_intersect($ids, $chosen)), 0, 12) : $ids;
    }
}
