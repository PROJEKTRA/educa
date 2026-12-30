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
 * Simple counters block.
 *
 * @package    block_educa_simple_counters
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Simple counters block, described by a schema.
 *
 * @package    block_educa_simple_counters
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_simple_counters extends \local_educacore\block\items_block {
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
                'align' => ['type' => 'select', 'options' => [
                    '' => get_string('align_left', 'block_educa_simple_counters'),
                    'center' => get_string('align_center', 'block_educa_simple_counters'),
                ]],
                'counter_1' => ['type' => 'text'],
                'counter_1_after' => ['type' => 'text'],
                'counter_1_text' => ['type' => 'text'],
                'counter_1_icon' => ['type' => 'icon'],
                'counter_2' => ['type' => 'text'],
                'counter_2_after' => ['type' => 'text'],
                'counter_2_text' => ['type' => 'text'],
                'counter_2_icon' => ['type' => 'icon'],
                'counter_3' => ['type' => 'text'],
                'counter_3_after' => ['type' => 'text'],
                'counter_3_text' => ['type' => 'text'],
                'counter_3_icon' => ['type' => 'icon'],
                'counter_4' => ['type' => 'text'],
                'counter_4_after' => ['type' => 'text'],
                'counter_4_text' => ['type' => 'text'],
                'counter_4_icon' => ['type' => 'icon'],
            ],
        ];
    }
}
