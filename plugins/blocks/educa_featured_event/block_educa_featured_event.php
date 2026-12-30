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
 * Featured event block.
 *
 * @package    block_educa_featured_event
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Featured event block, described by a schema.
 *
 * @package    block_educa_featured_event
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_featured_event extends \local_educacore\block\items_block {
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
                'body' => ['type' => 'textarea'],
                'date' => ['type' => 'date'],
                'end_date' => ['type' => 'date'],
                'time' => ['type' => 'text'],
                'location' => ['type' => 'text'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'image' => ['type' => 'image'],
                'imagealt' => ['type' => 'text'],
                // Empty keeps the picture above the text in a narrow region; 'side' puts it beside the text there too.
                'layout' => ['type' => 'select', 'options' => [
                    '' => get_string('layout_auto', 'block_educa_featured_event'),
                    'side' => get_string('layout_side', 'block_educa_featured_event'),
                ]],
            ],
        ];
    }

    /**
     * Data for the template: the event as structured data, for search engines and AI tools.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $data['structureddata'] = $this->structured_data($this->event_things([[
            'name' => $data['title'] ?? '',
            'stamp' => (int) ($this->config->date ?? 0),
            'endstamp' => (int) ($this->config->end_date ?? 0),
            'location' => $data['location'] ?? '',
            'description' => $data['body'] ?? '',
            'url' => $data['button_link'] ?? '',
        ]]));
        return $data;
    }
}
