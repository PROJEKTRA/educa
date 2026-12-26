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
 * My profile views block.
 *
 * @package    block_educa_myviews
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * My profile views block, described by a schema.
 *
 * @package    block_educa_myviews
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_myviews extends \local_educacore\block\items_block {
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
     * Views of the profile of the current user on each of the last seven days, from the standard log.
     *
     * @return array
     */
    protected function template_data(): array {
        global $DB, $USER;

        $data = parent::template_data();
        $data['loggedin'] = isloggedin() && !isguestuser();
        $data['days'] = [];
        $data['total'] = 0;
        if (!$data['loggedin']) {
            return $data;
        }
        $start = usergetmidnight(time() - 6 * DAYSECS);
        $select = 'eventname = :event AND relateduserid = :userid AND userid <> :viewer AND timecreated >= :start';
        $params = ['event' => '\\core\\event\\user_profile_viewed', 'userid' => $USER->id,
            'viewer' => $USER->id, 'start' => $start];
        $counts = [];
        $table = new \xmldb_table('logstore_standard_log');
        if ($DB->get_manager()->table_exists($table)) {
            foreach ($DB->get_fieldset_select('logstore_standard_log', 'timecreated', $select, $params) as $time) {
                $key = userdate($time, '%Y-%m-%d');
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }
        $max = max(1, $counts ? max($counts) : 1);
        for ($day = 0; $day < 7; $day++) {
            $time = $start + $day * DAYSECS + 12 * HOURSECS;
            $count = $counts[userdate($time, '%Y-%m-%d')] ?? 0;
            $data['total'] += $count;
            $data['days'][] = [
                'label' => userdate($time, get_string('strftimedayshort', 'langconfig')),
                'count' => $count,
                'percent' => (int) round(100 * $count / $max),
            ];
        }
        return $data;
    }
}
