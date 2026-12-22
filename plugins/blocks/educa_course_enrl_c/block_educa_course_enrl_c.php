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
 * Course enrolment (custom) block.
 *
 * @package    block_educa_course_enrl_c
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course enrolment (custom) block, described by a schema.
 *
 * @package    block_educa_course_enrl_c
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_enrl_c extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 12,
            'count' => 'items',
            'defaultcount' => 4,
            'block' => [
                'price_title' => ['type' => 'text'],
                'price' => ['type' => 'text'],
                'full_price' => ['type' => 'text'],
                'add_to_cart_text' => ['type' => 'text'],
                'add_to_cart_link' => ['type' => 'url'],
                'buy_now_text' => ['type' => 'text'],
                'buy_now_link' => ['type' => 'url'],
                'includes_title' => ['type' => 'text'],
            ],
            'item' => [
                'item_title' => ['type' => 'text'],
                'item_icon' => ['type' => 'icon'],
            ],
        ];
    }
}
