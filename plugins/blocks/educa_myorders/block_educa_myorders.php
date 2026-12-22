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
 * My orders block.
 *
 * @package    block_educa_myorders
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * My orders block, described by a schema.
 *
 * @package    block_educa_myorders
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_myorders extends \local_educacore\block\items_block {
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
     * The payments of the current user, newest first.
     *
     * @return array
     */
    protected function template_data(): array {
        global $DB, $USER;

        $data = parent::template_data();
        $data['loggedin'] = isloggedin() && !isguestuser();
        $data['orders'] = [];
        if (!$data['loggedin']) {
            return $data;
        }
        $payments = $DB->get_records('payments', ['userid' => $USER->id], 'timecreated DESC', '*', 0, 12);
        // The paid courses are read for all payments together.
        $enrolids = [];
        foreach ($payments as $payment) {
            if ($payment->component === 'enrol_fee') {
                $enrolids[] = $payment->itemid;
            }
        }
        $enrolments = $enrolids ? $DB->get_records_list('enrol', 'id', $enrolids, '', 'id, courseid') : [];
        $courses = self::load_courses(array_column($enrolments, 'courseid'));
        foreach ($payments as $payment) {
            $name = get_string('pluginname', $payment->component);
            $url = '';
            if ($payment->component === 'enrol_fee') {
                $courseid = $enrolments[$payment->itemid]->courseid ?? 0;
                $course = $courses[$courseid] ?? null;
                if ($course && \core_course_category::can_view_course_info($course)) {
                    $name = format_string($course->fullname, true, ['context' => \context_course::instance($course->id)]);
                    $url = (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false);
                }
            }
            $data['orders'][] = [
                'date' => userdate($payment->timecreated, get_string('strftimedatefullshort', 'langconfig')),
                'name' => $name,
                'url' => $url,
                'amount' => \core_payment\helper::get_cost_as_string((float) $payment->amount, $payment->currency),
            ];
        }
        $data['hasorders'] = !empty($data['orders']);
        return $data;
    }
}
