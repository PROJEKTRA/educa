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
 * Event slider block.
 *
 * @package    block_educa_event_slider
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Event slider block, described by a schema.
 *
 * @package    block_educa_event_slider
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_event_slider extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 8,
            'count' => 'items',
            'defaultcount' => 3,
            'block' => [
                'autoplay' => ['type' => 'select', 'options' => $this->yesno_options()],
                'autoplay_speed' => ['type' => 'select', 'options' => $this->speed_options(), 'default' => '6'],
                'loop' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
            ],
            'item' => [
                'slide_title' => ['type' => 'text'],
                'slide_date' => ['type' => 'date'],
                'slide_location' => ['type' => 'text'],
                'slide_time' => ['type' => 'text'],
                'slide_url' => ['type' => 'url'],
                'file_slide' => ['type' => 'image'],
            ],
        ];
    }

    /**
     * Data for the template: the events as structured data, for search engines and AI tools.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $events = [];
        foreach ($data['items'] as $item) {
            $events[] = [
                'name' => $item['slide_title'] ?? '',
                'stamp' => (int) ($this->config->{'slide_date' . $item['number']} ?? 0),
                'location' => $item['slide_location'] ?? '',
                'url' => $item['slide_url'] ?? '',
            ];
        }
        $data['structureddata'] = $this->structured_data($this->event_things($events));
        return $data;
    }
}
