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
 * Badges block.
 *
 * @package    block_educa_badges
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The badges of the site, with those the viewer has earned.
 *
 * @package    block_educa_badges
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_badges extends \local_educacore\block\items_block {
    /**
     * Which badges are shown.
     *
     * @return array
     */
    private function source_options(): array {
        return ['0' => get_string('source_all', $this->component()), '1' => get_string('source_mine', $this->component())];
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
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'source' => ['type' => 'select', 'options' => $this->source_options()],
                'badges_number' => ['type' => 'select', 'options' => $this->number_options(), 'default' => '6'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * The active badges of the site, those of the current user first.
     *
     * @param bool $mine Whether only the badges of the current user are shown.
     * @param int $number Highest number of badges.
     * @return array
     */
    private function site_badges(bool $mine, int $number): array {
        global $CFG, $DB, $USER;

        $context = \context_system::instance();
        if (empty($CFG->enablebadges) || !has_capability('moodle/badges:viewbadges', $context)) {
            return [];
        }
        require_once($CFG->libdir . '/badgeslib.php');
        $join = $mine ? 'JOIN' : 'LEFT JOIN';
        $sql = "SELECT b.id, b.name, b.description, bi.uniquehash, CASE WHEN bi.id IS NULL THEN 1 ELSE 0 END AS missing
                  FROM {badge} b
                 $join {badge_issued} bi ON bi.badgeid = b.id AND bi.userid = :userid
                 WHERE b.type = :type AND b.status IN (:active, :locked)
              ORDER BY missing, b.name, b.id";
        $params = [
            'userid' => (int) $USER->id,
            'type' => BADGE_TYPE_SITE,
            'active' => BADGE_STATUS_ACTIVE,
            'locked' => BADGE_STATUS_ACTIVE_LOCKED,
        ];
        $badges = [];
        foreach ($DB->get_records_sql($sql, $params, 0, $number) as $row) {
            $image = \moodle_url::make_pluginfile_url($context->id, 'badges', 'badgeimage', $row->id, '/', 'f1', false);
            $url = new \moodle_url('/badges/badgeclass.php', ['id' => $row->id]);
            if ($row->uniquehash) {
                $url = new \moodle_url('/badges/badge.php', ['hash' => $row->uniquehash]);
            }
            $badges[] = [
                'name' => format_string($row->name, true, ['context' => $context]),
                'description' => shorten_text(html_to_text($row->description, 0, false), 120),
                'image' => $image->out(false),
                'url' => $url->out(false),
                'earned' => !$row->missing,
            ];
        }
        return $badges;
    }

    /**
     * Adds the badges.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $number = max(1, min(12, (int) ($this->config->badges_number ?? 6)));
        $data['badges'] = $this->site_badges(($this->config->source ?? '0') === '1', $number);
        $data['hasbadges'] = !empty($data['badges']);
        return $data;
    }
}
