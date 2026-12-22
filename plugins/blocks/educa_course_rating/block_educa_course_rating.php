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
 * Course rating block.
 *
 * @package    block_educa_course_rating
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course rating block, described by a schema.
 *
 * @package    block_educa_course_rating
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_rating extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'title' => ['type' => 'text'],
            ],
        ];
    }

    /**
     * Summary of the ratings of the course the block is shown on, and the rating form for enrolled users.
     *
     * @return array
     */
    protected function template_data(): array {
        global $USER;

        $data = parent::template_data();
        $course = $this->page->course ?? null;
        $data['hascourse'] = false;
        if (!$course || $course->id == SITEID || !\core_course_category::can_view_course_info($course)) {
            return $data;
        }
        $summary = \block_educa_course_rating\rating::summary((int) $course->id);
        $data = array_merge($data, $summary);
        $data['hascourse'] = true;
        $data['hasratings'] = $summary['count'] > 0;
        $data['courseid'] = (int) $course->id;
        $context = \context_course::instance($course->id);
        $data['canrate'] = isloggedin() && !isguestuser() && is_enrolled($context, null, '', true)
            && has_capability('block/educa_course_rating:rate', $context);
        if ($data['canrate']) {
            $own = \block_educa_course_rating\rating::user_rating((int) $course->id, (int) $USER->id);
            $data['actionurl'] = (new \moodle_url('/blocks/educa_course_rating/rate.php'))->out(false);
            $data['sesskey'] = sesskey();
            $data['choices'] = [];
            for ($value = 5; $value >= 1; $value--) {
                $data['choices'][] = ['value' => $value, 'selected' => $value === ($own ?: 5)];
            }
        }
        return $data;
    }
}
