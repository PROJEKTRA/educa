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
 * Featured blog posts slider block.
 *
 * @package    block_educa_featured_posts
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Featured blog posts slider block, described by a schema.
 *
 * @package    block_educa_featured_posts
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_featured_posts extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 4,
            'posts' => 8,
            'block' => [
                'autoplay' => ['type' => 'select', 'options' => $this->yesno_options()],
                'autoplay_speed' => ['type' => 'select', 'options' => $this->speed_options(), 'default' => '6'],
                'loop' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'title' => ['type' => 'text'],
                'posts_number' => ['type' => 'select', 'options' => $this->number_options(), 'default' => '8'],
                'posts_age' => ['type' => 'select', 'options' => $this->age_options()],
                'chosen_posts' => ['type' => 'posts'],
            ],
            // Cards written by hand stand after the blog entries; an empty one is left out.
            'item' => [
                'title' => ['type' => 'text'],
                'body' => ['type' => 'textarea'],
                'link' => ['type' => 'url'],
                'image' => ['type' => 'image'],
            ],
        ];
    }

    /**
     * Data for the template: the block is shown when it has blog entries or cards written by hand.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $data['hasany'] = !empty($data['hasposts']) || !empty($data['hasitems']);
        return $data;
    }
}
