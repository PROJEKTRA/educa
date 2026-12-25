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
 * Slider style 2 block.
 *
 * @package    block_educa_slider_2
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Slider style 2 block, described by a schema.
 *
 * @package    block_educa_slider_2
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_slider_2 extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 8,
            'count' => 'slidesnumber',
            'defaultcount' => 3,
            'block' => [
                'autoplay' => ['type' => 'select', 'options' => $this->yesno_options()],
                'autoplay_speed' => ['type' => 'select', 'options' => $this->speed_options(), 'default' => '6'],
                'loop' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'style' => ['type' => 'select', 'options' => [
                    '' => get_string('style_standard', 'block_educa_slider_2'),
                    'full' => get_string('style_full', 'block_educa_slider_2'),
                ]],
                'prev' => ['type' => 'text'],
                'next' => ['type' => 'text'],
                'link_1_title' => ['type' => 'text'],
                'link_1_icon' => ['type' => 'icon'],
                'link_1_url' => ['type' => 'url'],
                'link_2_title' => ['type' => 'text'],
                'link_2_icon' => ['type' => 'icon'],
                'link_2_url' => ['type' => 'url'],
                'link_3_title' => ['type' => 'text'],
                'link_3_icon' => ['type' => 'icon'],
                'link_3_url' => ['type' => 'url'],
                'link_4_title' => ['type' => 'text'],
                'link_4_icon' => ['type' => 'icon'],
                'link_4_url' => ['type' => 'url'],
            ],
            'item' => [
                'slide_title' => ['type' => 'text'],
                'slide_subtitle' => ['type' => 'text'],
                'slide_btn_text' => ['type' => 'text'],
                'slide_btn_url' => ['type' => 'url'],
                'slide_btn_target' => ['type' => 'target'],
                'file_slide' => ['type' => 'image'],
            ],
        ];
    }
}
