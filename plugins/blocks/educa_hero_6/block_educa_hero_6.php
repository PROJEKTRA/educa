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
 * Hero 6 block.
 *
 * @package    block_educa_hero_6
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Hero 6 block, described by a schema.
 *
 * @package    block_educa_hero_6
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_hero_6 extends \local_educacore\block\items_block {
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
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'button_text_2' => ['type' => 'text'],
                'button_link_2' => ['type' => 'url'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_btn_1' => ['type' => 'colour'],
                'color_btn_1_hover' => ['type' => 'colour'],
                'color_btn_2' => ['type' => 'colour'],
                'color_btn_2_hover' => ['type' => 'colour'],
            ],
            'item' => [
                'image' => ['type' => 'image'],
            ],
        ];
    }
}
