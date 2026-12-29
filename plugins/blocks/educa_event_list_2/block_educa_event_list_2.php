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
 * Event list 2 block.
 *
 * @package    block_educa_event_list_2
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Event list 2 block, described by a schema.
 *
 * @package    block_educa_event_list_2
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_event_list_2 extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 4,
            'events' => 5,
            'block' => [
                'title' => ['type' => 'text'],
                'events_number' => ['type' => 'select', 'options' => $this->number_options(), 'default' => '5'],
                'chosen_events' => ['type' => 'events'],
                'subtitle' => ['type' => 'text'],
                'button_text' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_date' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'color_btn' => ['type' => 'colour'],
            ],
            // Events written by hand stand after those of the calendar, each with its own picture and colour.
            'item' => [
                'title' => ['type' => 'text'],
                'date' => ['type' => 'date'],
                'link' => ['type' => 'url'],
                'image' => ['type' => 'image'],
                'color' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * Data for the template: day and month of the events written by hand; the block is shown when it has any event.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        // An event needs a title: a colour or a picture alone is not one.
        $data['items'] = array_values(array_filter($data['items'], fn($item) => $item['title'] !== ''));
        $data['hasitems'] = !empty($data['items']);
        foreach ($data['items'] as $index => $item) {
            $stamp = (int) ($this->config->{'date' . $item['number']} ?? 0);
            $data['items'][$index]['day'] = $stamp > 0 ? userdate($stamp, '%d') : '';
            $data['items'][$index]['month'] = $stamp > 0 ? userdate($stamp, '%b') : '';
            $data['items'][$index]['stamp'] = $stamp;
        }
        // The events written by hand are described like those of the calendar.
        $written = [];
        foreach ($data['items'] as $item) {
            $written[] = ['name' => $item['title'], 'stamp' => $item['stamp'], 'url' => $item['link']];
        }
        $data['structureddata'] = $this->structured_data($this->event_things(array_merge($data['events'] ?? [], $written)));
        $data['hasany'] = !empty($data['hasevents']) || !empty($data['hasitems']);
        return $data;
    }
}
