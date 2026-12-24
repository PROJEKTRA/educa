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
 * Mosaic block.
 *
 * @package    block_educa_mosaic
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Tiles of different sizes for pictures, texts and links in one closed area.
 *
 * @package    block_educa_mosaic
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_mosaic extends \local_educacore\block\items_block {
    /**
     * Sizes of a tile.
     *
     * @return array
     */
    private function size_options(): array {
        $options = [];
        foreach (['normal', 'wide', 'tall', 'large'] as $size) {
            $options[$size] = get_string('size_' . $size, $this->component());
        }
        return $options;
    }

    /**
     * Colours of a tile, all from the palette of the theme.
     *
     * @return array
     */
    private function tone_options(): array {
        $options = [];
        foreach (['accent', 'soft', 'dark', 'brand'] as $tone) {
            $options[$tone] = get_string('tone_' . $tone, $this->component());
        }
        return $options;
    }

    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 8,
            'count' => 'items',
            'defaultcount' => 5,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'body' => ['type' => 'textarea'],
                'image' => ['type' => 'image'],
                'icon' => ['type' => 'icon'],
                'link' => ['type' => 'url'],
                'size' => ['type' => 'select', 'options' => $this->size_options()],
                'tone' => ['type' => 'select', 'options' => $this->tone_options()],
            ],
        ];
    }
}
