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
 * Featured instructor block.
 *
 * @package    block_educa_featured_teacher
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Featured instructor block: cards of courses.
 *
 * @package    block_educa_featured_teacher
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_featured_teacher extends \local_educacore\block\courses_block {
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
                'courses_title' => ['type' => 'text'],
                'body' => ['type' => 'textarea'],
                'user' => ['type' => 'user'],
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
     * Courses in which the chosen user is enrolled and may edit the course; the viewer sees only the ones allowed.
     *
     * When courses are chosen in the settings, only those are considered.
     *
     * @return array
     */
    protected function course_ids(): array {
        $userid = (int) ($this->config->user ?? 0);
        if ($userid <= 0) {
            return [];
        }
        $ids = [];
        $chosen = parent::course_ids();
        // The courses the user may edit are read once; asking course by course costs a query for each.
        $editable = array_column(get_user_capability_course('moodle/course:update', $userid) ?: [], 'id', 'id');
        foreach (enrol_get_all_users_courses($userid, true, 'id', 'visible DESC, sortorder ASC') as $course) {
            if (isset($editable[$course->id]) && (!$chosen || in_array((int) $course->id, $chosen, true))) {
                $ids[] = (int) $course->id;
            }
            if (count($ids) >= 12) {
                break;
            }
        }
        return $ids;
    }
}
