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
 * Cards with shaped pictures block.
 *
 * @package    block_educa_shape_cards
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Cards with shaped pictures block, described by a schema.
 *
 * @package    block_educa_shape_cards
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_shape_cards extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 6,
            'count' => 'items',
            'defaultcount' => 3,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'wave' => ['type' => 'select', 'options' => [
                    '' => get_string('none'),
                    'top' => get_string('wave_top', 'block_educa_shape_cards'),
                    'bottom' => get_string('wave_bottom', 'block_educa_shape_cards'),
                    'both' => get_string('wave_both', 'block_educa_shape_cards'),
                ]],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'body' => ['type' => 'textarea'],
                'link' => ['type' => 'url'],
                'link_target' => ['type' => 'target'],
                'image' => ['type' => 'image'],
                'color' => ['type' => 'colour'],
                'color_shape' => ['type' => 'colour'],
            ],
        ];
    }
}
