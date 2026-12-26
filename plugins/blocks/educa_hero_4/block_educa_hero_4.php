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
 * Hero 4 (with call to action) block.
 *
 * @package    block_educa_hero_4
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Hero 4 (with call to action) block, described by a schema.
 *
 * @package    block_educa_hero_4
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_hero_4 extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 4,
            'count' => 'items',
            'defaultcount' => 4,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'form_title' => ['type' => 'text'],
                'form_text' => ['type' => 'text'],
                'form' => $this->form_field(),
                'button_text' => ['type' => 'text'],
                'button_url' => ['type' => 'url'],
                'image' => ['type' => 'image'],
                'imagealt' => ['type' => 'text'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_features' => ['type' => 'colour'],
                'color_btn' => ['type' => 'colour'],
                'color_btn_hover' => ['type' => 'colour'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'icon' => ['type' => 'icon'],
            ],
        ];
    }
}
