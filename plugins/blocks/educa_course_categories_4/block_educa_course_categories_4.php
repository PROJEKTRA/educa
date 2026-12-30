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
 * Course categories 4 block.
 *
 * @package    block_educa_course_categories_4
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course categories 4 block, described by a schema.
 *
 * @package    block_educa_course_categories_4
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_categories_4 extends \local_educacore\block\items_block {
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
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'picture' => ['type' => 'select', 'options' => $this->picture_options()],
                'button_text' => ['type' => 'text'],
                'body' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_button_text' => ['type' => 'colour'],
            ],
            'item' => [
                'category' => ['type' => 'category'],
                'icon' => ['type' => 'icon'],
                'color' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * Data for the template: with the setting, every card gets the picture of its category.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        if ($data['picture'] === '') {
            return $data;
        }
        $ids = array_column(array_column($data['items'], 'category'), 'id');
        $pictures = self::category_pictures($ids) + ($data['picture'] === 'stock' ? self::stock_pictures($ids) : []);
        foreach ($data['items'] as $index => $item) {
            if (!empty($item['category'])) {
                $data['items'][$index]['category']['image'] = $pictures[$item['category']['id']] ?? '';
            }
        }
        return $data;
    }
}
