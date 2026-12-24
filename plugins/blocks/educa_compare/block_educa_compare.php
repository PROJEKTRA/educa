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
 * Comparison block.
 *
 * @package    block_educa_compare
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * A table that compares up to four offers, courses or memberships line by line.
 *
 * @package    block_educa_compare
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_compare extends \local_educacore\block\items_block {
    /**
     * The column that stands out.
     *
     * @return array
     */
    private function highlight_options(): array {
        $options = ['0' => get_string('none')];
        for ($i = 1; $i <= 4; $i++) {
            $options[(string) $i] = get_string('column_' . $i, $this->component());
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
            'max' => 15,
            'count' => 'items',
            'defaultcount' => 5,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'column_1' => ['type' => 'text'],
                'column_1_link' => ['type' => 'url'],
                'column_2' => ['type' => 'text'],
                'column_2_link' => ['type' => 'url'],
                'column_3' => ['type' => 'text'],
                'column_3_link' => ['type' => 'url'],
                'column_4' => ['type' => 'text'],
                'column_4_link' => ['type' => 'url'],
                'button_text' => ['type' => 'text'],
                'highlight' => ['type' => 'select', 'options' => $this->highlight_options()],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'value_1' => ['type' => 'text'],
                'value_2' => ['type' => 'text'],
                'value_3' => ['type' => 'text'],
                'value_4' => ['type' => 'text'],
            ],
        ];
    }

    /**
     * Turns the columns and lines of the settings into a table.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $data['columns'] = [];
        for ($i = 1; $i <= 4; $i++) {
            if ($data['column_' . $i] !== '') {
                $data['columns'][] = [
                    'number' => $i,
                    'name' => $data['column_' . $i],
                    'link' => $data['column_' . $i . '_link'],
                    'highlighted' => $data['highlight'] === (string) $i,
                ];
            }
        }
        $data['rows'] = [];
        foreach ($data['items'] as $item) {
            $cells = [];
            foreach ($data['columns'] as $column) {
                $value = trim($item['value_' . $column['number']]);
                $cells[] = [
                    'yes' => $value === '+',
                    'no' => $value === '-',
                    'value' => $value,
                    'hasvalue' => !in_array($value, ['', '+', '-']),
                    'highlighted' => $column['highlighted'],
                ];
            }
            if ($item['title'] !== '') {
                $data['rows'][] = ['name' => $item['title'], 'cells' => $cells];
            }
        }
        $data['hastable'] = $data['columns'] && $data['rows'];
        $data['haslinks'] = (bool) array_filter(array_column($data['columns'], 'link'));
        return $data;
    }
}
