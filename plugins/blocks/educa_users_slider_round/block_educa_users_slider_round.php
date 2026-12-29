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
 * Users Slider Round block.
 *
 * @package    block_educa_users_slider_round
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Users Slider Round block, described by a schema.
 *
 * @package    block_educa_users_slider_round
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_users_slider_round extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'autoplay' => ['type' => 'select', 'options' => $this->yesno_options()],
                'autoplay_speed' => ['type' => 'select', 'options' => $this->speed_options(), 'default' => '6'],
                'loop' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
                'users' => ['type' => 'users'],
                'profile_views' => ['type' => 'select', 'options' => $this->yesno_options()],
            ],
        ];
    }

    /**
     * Adds the number of views of each profile, where the block asks for it. The theme counts the views.
     *
     * @return array
     */
    protected function template_data(): array {
        global $DB;

        $data = parent::template_data();
        if (empty($data['profile_views']) || empty($data['users'])) {
            return $data;
        }
        [$insql, $params] = $DB->get_in_or_equal(array_column($data['users'], 'id'), SQL_PARAMS_NAMED);
        $select = "name = :name AND userid $insql";
        $counts = $DB->get_records_select_menu('user_preferences', $select, $params + ['name' => 'theme_educa_profileviews'],
            '', 'userid, value');
        foreach ($data['users'] as $index => $card) {
            $data['users'][$index]['views'] = get_string('viewcount', 'block_educa_users_slider_round',
                (int) ($counts[$card['id']] ?? 0));
        }
        return $data;
    }
}
