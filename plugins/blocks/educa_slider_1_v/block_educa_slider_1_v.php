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
 * Slider style 1: Video block.
 *
 * @package    block_educa_slider_1_v
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Slider style 1: Video block, described by a schema.
 *
 * @package    block_educa_slider_1_v
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_slider_1_v extends \local_educacore\block\items_block {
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
                'video_url' => ['type' => 'url'],
                'image' => ['type' => 'image'],
                'imagealt' => ['type' => 'text'],
            ],
            'item' => [
                'slide_title' => ['type' => 'text'],
                'slide_subtitle' => ['type' => 'text'],
                'slide_btn_text' => ['type' => 'text'],
                'slide_btn_url' => ['type' => 'url'],
            ],
        ];
    }
}
