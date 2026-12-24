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
 * Countdown block.
 *
 * @package    block_educa_countdown
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The time that is left until a date: the start of a course, the end of an enrolment.
 *
 * @package    block_educa_countdown
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_countdown extends \local_educacore\block\items_block {
    /**
     * Fields of the block.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'until' => ['type' => 'datetime'],
                'end_text' => ['type' => 'text'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'image' => ['type' => 'image'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * Adds the time that is left.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $until = $this->config->until ?? 0;
        $until = is_numeric($until) ? (int) $until : 0;
        $data['running'] = $until > time();
        $data['ended'] = $until > 0 && !$data['running'];
        $data['stamp'] = $until;
        // The script of the theme adds hours, minutes and seconds. Without it the days and the date remain.
        $data['days'] = intdiv(max(0, $until - time()), DAYSECS);
        $data['hascontent'] = $data['title'] . $data['until'] !== '';
        return $data;
    }
}
