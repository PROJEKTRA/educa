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
 * Tablets block.
 *
 * @package    block_educa_tablets
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Tablets block, described by a schema.
 *
 * @package    block_educa_tablets
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_tablets extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 8,
            'count' => 'items',
            'defaultcount' => 4,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'style' => ['type' => 'select', 'options' => [
                    '' => get_string('style_standard', 'block_educa_tablets'),
                    'left' => get_string('style_left', 'block_educa_tablets'),
                ]],
                'body' => ['type' => 'editor'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'image' => ['type' => 'image'],
                'imagealt' => ['type' => 'text'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'icon' => ['type' => 'icon'],
                'link' => ['type' => 'url'],
                'color' => ['type' => 'colour'],
                'color_hover' => ['type' => 'colour'],
                'color_icon' => ['type' => 'colour'],
                'color_icon_hover' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_title_hover' => ['type' => 'colour'],
                'color_body' => ['type' => 'colour'],
                'color_body_hover' => ['type' => 'colour'],
            ],
        ];
    }
}
