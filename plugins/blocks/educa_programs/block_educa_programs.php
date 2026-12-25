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
 * Programs block.
 *
 * @package    block_educa_programs
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Programs block, described by a schema.
 *
 * @package    block_educa_programs
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_programs extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 8,
            'count' => 'slidesnumber',
            'defaultcount' => 4,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'image' => ['type' => 'image'],
            ],
            'item' => [
                'slide_title' => ['type' => 'text'],
                'slide_subtitle' => ['type' => 'text'],
                'style' => ['type' => 'select', 'options' => [
                    '' => get_string('style_standard', 'block_educa_programs'),
                    'warm' => get_string('style_warm', 'block_educa_programs'),
                    'green' => get_string('style_green', 'block_educa_programs'),
                    'blue' => get_string('style_blue', 'block_educa_programs'),
                    'teal' => get_string('style_teal', 'block_educa_programs'),
                ]],
                'file_slide' => ['type' => 'image'],
            ],
        ];
    }
}
