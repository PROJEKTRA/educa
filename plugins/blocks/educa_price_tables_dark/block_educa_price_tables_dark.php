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
 * Price tables (dark) block.
 *
 * @package    block_educa_price_tables_dark
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Price tables (dark) block, described by a schema.
 *
 * @package    block_educa_price_tables_dark
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_price_tables_dark extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 4,
            'count' => 'slidesnumber',
            'defaultcount' => 3,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_item_title' => ['type' => 'colour'],
                'color_item_body' => ['type' => 'colour'],
                'color_item_icon' => ['type' => 'colour'],
                'color_item_icon_hover' => ['type' => 'colour'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'featured_text' => ['type' => 'text'],
                'price' => ['type' => 'text'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'features' => ['type' => 'textarea'],
            ],
        ];
    }
}
