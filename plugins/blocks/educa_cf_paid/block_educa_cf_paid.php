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
 * Course filter (paid) block.
 *
 * @package    block_educa_cf_paid
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course filter (paid) block: cards of courses.
 *
 * @package    block_educa_cf_paid
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_cf_paid extends \local_educacore\block\courses_block {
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
                'show' => ['type' => 'select', 'options' => [
                    'paid' => get_string('onlypaid', 'block_educa_cf_paid'),
                    'free' => get_string('onlyfree', 'block_educa_cf_paid'),
                    'both' => get_string('both', 'block_educa_cf_paid'),
                ], 'default' => 'paid'],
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
     * The newest visible courses that have, or have not, an enabled enrolment method with a price.
     *
     * When courses are chosen in the settings, only those are considered.
     *
     * @return array
     */
    protected function course_ids(): array {
        global $DB;

        $sql = "SELECT id, courseid, cost FROM {enrol} WHERE status = :status AND currency <> '' AND cost IS NOT NULL";
        $paid = [];
        foreach ($DB->get_records_sql($sql, ['status' => ENROL_INSTANCE_ENABLED]) as $instance) {
            if (is_numeric($instance->cost) && (float) $instance->cost > 0) {
                $paid[] = (int) $instance->courseid;
            }
        }
        $wantpaid = ($this->config->show ?? 'paid') !== 'free';
        $both = ($this->config->show ?? 'paid') === 'both';
        $chosen = parent::course_ids();
        $ids = [];
        $select = 'id <> :site AND visible = 1';
        $records = $DB->get_records_select('course', $select, ['site' => SITEID], 'timecreated DESC, id DESC', 'id');
        foreach (array_keys($records) as $id) {
            if ($chosen && !in_array((int) $id, $chosen, true)) {
                continue;
            }
            if ($both || in_array((int) $id, $paid, true) === $wantpaid) {
                $ids[] = (int) $id;
            }
            if (count($ids) >= 12) {
                break;
            }
        }
        return $ids;
    }

    /**
     * Data for the template: with both kinds of courses the visitor gets a filter, when it can tell the courses apart.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $kinds = count(array_unique(array_column($data['cards'], 'paid')));
        $data['filter'] = ($this->config->show ?? 'paid') === 'both' && $kinds > 1;
        return $data;
    }
}
