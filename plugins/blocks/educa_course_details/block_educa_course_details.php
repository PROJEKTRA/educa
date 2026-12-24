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
 * Course enrolment block.
 *
 * @package    block_educa_course_details
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course enrolment block, described by a schema.
 *
 * @package    block_educa_course_details
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_details extends \local_educacore\block\courses_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 12,
            'count' => 'items',
            'defaultcount' => 4,
            'block' => [
                'title' => ['type' => 'text'],
                'full_price' => ['type' => 'text'],
                'button_text' => ['type' => 'text'],
                'add_to_cart_text' => ['type' => 'text'],
                'add_to_cart_link' => ['type' => 'url'],
            ],
            'item' => [
                'item_title' => ['type' => 'text'],
                'item_icon' => ['type' => 'icon'],
            ],
        ];
    }

    /**
     * Price and enrolment address of the course the block is shown on.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $course = $this->page->course ?? null;
        $data['hascourse'] = false;
        if (!$course || $course->id == SITEID || !\core_course_category::can_view_course_info($course)) {
            return $data;
        }
        $data['hascourse'] = true;
        $data['price'] = $this->course_price($course);
        $context = \context_course::instance($course->id);
        $enrolled = isloggedin() && !isguestuser() && is_enrolled($context, null, '', true);
        $data['enrolurl'] = $enrolled ? '' : (new \moodle_url('/enrol/index.php', ['id' => $course->id]))->out(false);
        return $data;
    }
}
