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
 * Action panels block.
 *
 * @package    block_educa_action_panels
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Action panels block, described by a schema.
 *
 * @package    block_educa_action_panels
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_action_panels extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'panel_1_title' => ['type' => 'text'],
                'panel_1_text' => ['type' => 'textarea'],
                'panel_1_button_text' => ['type' => 'text'],
                'panel_1_button_url' => ['type' => 'url'],
                'panel_1_button_target' => ['type' => 'target'],
                'panel_1_color_bg' => ['type' => 'colour'],
                'panel_1_color_title' => ['type' => 'colour'],
                'panel_1_color_body' => ['type' => 'colour'],
                'panel_1_color_btn' => ['type' => 'colour'],
                'panel_1_color_btn_hover' => ['type' => 'colour'],
                'panel_2_title' => ['type' => 'text'],
                'panel_2_text' => ['type' => 'textarea'],
                'panel_2_button_text' => ['type' => 'text'],
                'panel_2_button_url' => ['type' => 'url'],
                'panel_2_button_target' => ['type' => 'target'],
                'panel_2_color_bg' => ['type' => 'colour'],
                'panel_2_color_title' => ['type' => 'colour'],
                'panel_2_color_body' => ['type' => 'colour'],
                'panel_2_color_btn' => ['type' => 'colour'],
                'panel_2_color_btn_hover' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * Panels with a chosen background and no chosen text colour get text that can be read there.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        foreach (['panel_1', 'panel_2'] as $panel) {
            $ground = \local_educacore\safe::ground($data["{$panel}_color_bg"]);
            foreach ($ground ? ['title', 'body'] : [] as $part) {
                $name = "{$panel}_color_{$part}";
                $data[$name] = $data[$name] ?: ($ground['scheme'] === 'dark' ? '#ffffff' : '#000000');
            }
        }
        return $data;
    }
}
