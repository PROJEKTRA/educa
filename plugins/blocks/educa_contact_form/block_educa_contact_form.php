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
 * Contact block.
 *
 * @package    block_educa_contact_form
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Contact block, described by a schema.
 *
 * @package    block_educa_contact_form
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_contact_form extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 6,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'form' => $this->form_field(),
                'button_text' => ['type' => 'text'],
                'address' => ['type' => 'textarea'],
                'map_url' => ['type' => 'url'],
                'map_lat' => ['type' => 'decimal'],
                'map_lng' => ['type' => 'decimal'],
                'zoom' => ['type' => 'select', 'options' => array_combine(range(3, 18), range(3, 18)), 'default' => '15'],
                'phone' => ['type' => 'text'],
                'email' => ['type' => 'text'],
                'image' => ['type' => 'image'],
                'imagealt' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
            ],
            'item' => [
                'title' => ['type' => 'text'],
                'body' => ['type' => 'textarea'],
                'icon' => ['type' => 'icon'],
            ],
        ];
    }

    /**
     * Adds the links of the contact data and the address of the support page, empty when support is switched off.
     *
     * @return array
     */
    protected function template_data(): array {
        global $CFG;

        $data = parent::template_data();
        $support = $CFG->supportavailability ?? CONTACT_SUPPORT_DISABLED;
        $data['contacturl'] = '';
        $number = preg_replace('/[^0-9+]/', '', (string) ($this->config->phone ?? ''));
        $data['phoneurl'] = $number === '' ? '' : 'tel:' . $number;
        $email = trim((string) ($this->config->email ?? ''));
        $data['emailurl'] = validate_email($email) ? 'mailto:' . $email : '';
        // A further way of contact needs a title or a text: an icon alone is not one.
        $data['items'] = array_values(array_filter($data['items'], fn($item) => trim($item['title'] . $item['body']) !== ''));
        $data['hasitems'] = !empty($data['items']);
        $data['hasways'] = trim($data['address'] . $data['phone'] . $data['email']) !== '' || $data['hasitems'];
        if ($support != CONTACT_SUPPORT_DISABLED) {
            // The support page sends a visitor it does not accept to the front page without a word.
            $login = $support == CONTACT_SUPPORT_AUTHENTICATED && (!isloggedin() || isguestuser());
            $url = new \moodle_url($login ? get_login_url() : '/user/contactsitesupport.php');
            $data['contacturl'] = $url->out(false);
        }
        $data['mapembed'] = '';
        $lat = $this->config->map_lat ?? '';
        $lng = $this->config->map_lng ?? '';
        if (is_numeric($lat) && is_numeric($lng) && abs((float) $lat) <= 85 && abs((float) $lng) <= 180) {
            // The map is not loaded with the page: the visitor asks for it, and only then OpenStreetMap is contacted.
            $lat = (float) $lat;
            $lng = (float) $lng;
            $zoom = max(3, min(18, (int) ($this->config->zoom ?? 15)));
            $span = 360 / (2 ** $zoom);
            $box = [$lng - $span, $lat - $span / 2, $lng + $span, $lat + $span / 2];
            $data['mapembed'] = (new \moodle_url('https://www.openstreetmap.org/export/embed.html', [
                'bbox' => implode(',', array_map(fn($value) => round($value, 5), $box)),
                'layer' => 'mapnik',
                'marker' => $lat . ',' . $lng,
            ]))->out(false);
            $data['maplink'] = (new \moodle_url('https://www.openstreetmap.org/', ['mlat' => $lat, 'mlon' => $lng]))->out(false)
                . '#map=' . $zoom . '/' . $lat . '/' . $lng;
        }
        return $data;
    }
}
