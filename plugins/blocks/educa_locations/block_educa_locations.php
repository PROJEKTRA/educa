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
 * Locations block.
 *
 * @package    block_educa_locations
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Branches, campuses or offices with address, opening hours and contacts.
 *
 * @package    block_educa_locations
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_locations extends \local_educacore\block\items_block {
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
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'address' => ['type' => 'textarea'],
                'hours' => ['type' => 'textarea'],
                'phone' => ['type' => 'text'],
                'email' => ['type' => 'text'],
                'map_url' => ['type' => 'url'],
                'image' => ['type' => 'image'],
            ],
        ];
    }

    /**
     * Adds the links of the phone numbers and email addresses.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        foreach ($data['items'] as $index => $item) {
            $number = preg_replace('/[^0-9+]/', '', (string) ($this->config->{'phone' . $item['number']} ?? ''));
            $data['items'][$index]['phoneurl'] = $number === '' ? '' : 'tel:' . $number;
            $email = trim((string) ($this->config->{'email' . $item['number']} ?? ''));
            $data['items'][$index]['emailurl'] = validate_email($email) ? 'mailto:' . $email : '';
        }
        return $data;
    }
}
