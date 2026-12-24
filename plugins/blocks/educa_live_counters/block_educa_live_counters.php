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
 * Live numbers block.
 *
 * @package    block_educa_live_counters
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Numbers that Moodle counts itself: participants, courses, teachers, activities and completed courses.
 *
 * @package    block_educa_live_counters
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_live_counters extends \local_educacore\block\items_block {
    /** @var string[] Icons of the numbers. */
    private const ICONS = [
        'participants' => 'fa fa-users',
        'courses' => 'fa fa-book',
        'teachers' => 'fa fa-user',
        'activities' => 'fa fa-pencil',
        'completions' => 'fa fa-certificate',
    ];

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
                'show_participants' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'show_courses' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'show_teachers' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'show_activities' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'show_completions' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * Counts what the site has. Hidden courses and deleted or suspended people do not count.
     *
     * @return int[] Numbers by name.
     */
    private static function count_site(): array {
        global $CFG, $DB;

        $people = 'JOIN {user} u ON u.deleted = 0 AND u.suspended = 0';
        $numbers = array_fill_keys(array_keys(self::ICONS), 0);
        $sql = "SELECT COUNT(DISTINCT ue.userid)
                  FROM {user_enrolments} ue
                  JOIN {enrol} e ON e.id = ue.enrolid AND e.status = :enabled
                  JOIN {course} c ON c.id = e.courseid AND c.visible = 1
                  $people AND u.id = ue.userid
                 WHERE ue.status = :active";
        $states = ['enabled' => ENROL_INSTANCE_ENABLED, 'active' => ENROL_USER_ACTIVE];
        $numbers['participants'] = $DB->count_records_sql($sql, $states);
        $numbers['courses'] = $DB->count_records_select('course', 'visible = 1 AND id <> :site', ['site' => SITEID]);
        $roles = array_filter(array_map('intval', explode(',', $CFG->coursecontact ?? '')));
        if ($roles) {
            [$insql, $params] = $DB->get_in_or_equal($roles, SQL_PARAMS_NAMED);
            $sql = "SELECT COUNT(DISTINCT ra.userid)
                      FROM {role_assignments} ra
                      JOIN {context} ctx ON ctx.id = ra.contextid AND ctx.contextlevel = :level
                      JOIN {course} c ON c.id = ctx.instanceid AND c.visible = 1
                      $people AND u.id = ra.userid
                     WHERE ra.roleid $insql";
            $numbers['teachers'] = $DB->count_records_sql($sql, $params + ['level' => CONTEXT_COURSE]);
        }
        $sql = "SELECT COUNT(1)
                  FROM {course_modules} cm
                  JOIN {modules} m ON m.id = cm.module AND m.visible = 1 AND m.name <> 'label'
                  JOIN {course} c ON c.id = cm.course AND c.visible = 1 AND c.id <> :site
                 WHERE cm.visible = 1 AND cm.deletioninprogress = 0";
        $numbers['activities'] = $DB->count_records_sql($sql, ['site' => SITEID]);
        $sql = "SELECT COUNT(1)
                  FROM {course_completions} cc
                  JOIN {course} c ON c.id = cc.course AND c.visible = 1
                 WHERE cc.timecompleted > 0";
        $numbers['completions'] = $DB->count_records_sql($sql);
        return $numbers;
    }

    /**
     * Adds the numbers, which are counted again after an hour.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $cache = \cache::make($this->component(), 'numbers');
        $numbers = $cache->get('site');
        if ($numbers === false) {
            $numbers = self::count_site();
            $cache->set('site', $numbers);
        }
        $data['counters'] = [];
        foreach (self::ICONS as $name => $icon) {
            // Nobody is won over by a zero.
            if (($this->config->{'show_' . $name} ?? '1') === '1' && $numbers[$name] > 0) {
                $data['counters'][] = [
                    'icon' => $icon,
                    'number' => number_format($numbers[$name], 0, '', get_string('thousandssep', 'langconfig')),
                    'label' => get_string($name, $this->component()),
                ];
            }
        }
        $data['hascounters'] = !empty($data['counters']);
        return $data;
    }
}
