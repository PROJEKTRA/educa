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
 * Notice block.
 *
 * @package    block_educa_notice
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * A short message in a band that ends by itself on a date and that a visitor can close.
 *
 * @package    block_educa_notice
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_notice extends \local_educacore\block\items_block {
    /**
     * How strongly the message stands out.
     *
     * @return array
     */
    private function kind_options(): array {
        return ['0' => get_string('kind_normal', $this->component()), '1' => get_string('kind_important', $this->component())];
    }

    /**
     * Fields of the block.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'text' => ['type' => 'text'],
                'icon' => ['type' => 'icon'],
                'link' => ['type' => 'url'],
                'linktext' => ['type' => 'text'],
                'kind' => ['type' => 'select', 'options' => $this->kind_options()],
                'closable' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'show_until' => ['type' => 'datetime'],
                'color_bg' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * Adds whether the message is still current, and the name under which a browser remembers that it was closed.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $until = $this->config->show_until ?? 0;
        $data['current'] = $data['text'] !== '' && (!is_numeric($until) || (int) $until <= 0 || (int) $until > time());
        // A new text is a new message, also for those who closed the old one.
        $data['key'] = 'educa-notice-' . $this->instance->id . '-' . substr(md5($data['text']), 0, 8);
        return $data;
    }
}
