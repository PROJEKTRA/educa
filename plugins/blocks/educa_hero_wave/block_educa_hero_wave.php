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
 * Hero with waves block.
 *
 * @package    block_educa_hero_wave
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Hero with waves block, described by a schema.
 *
 * @package    block_educa_hero_wave
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_hero_wave extends \local_educacore\block\items_block {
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
                'subtitle' => ['type' => 'text'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'search' => ['type' => 'select', 'options' => $this->yesno_options()],
                'image' => ['type' => 'image'],
                'color_bg' => ['type' => 'colour'],
                'color_shape' => ['type' => 'colour'],
                'color_next' => ['type' => 'colour'],
            ],
        ];
    }
}
