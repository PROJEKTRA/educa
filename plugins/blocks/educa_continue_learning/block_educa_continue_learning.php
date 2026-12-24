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
 * Continue learning block.
 *
 * @package    block_educa_continue_learning
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The last opened unfinished courses of the user, with the progress and a link to the next open activity.
 *
 * @package    block_educa_continue_learning
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_continue_learning extends \local_educacore\block\items_block {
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
                'courses_number' => ['type' => 'select', 'options' => $this->number_options(), 'default' => '3'],
                'button_text' => ['type' => 'text'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * The unfinished courses of the current user, the last opened first.
     *
     * @param int $number Highest number of courses.
     * @return array
     */
    private function open_courses(int $number): array {
        global $CFG, $DB, $USER;

        require_once($CFG->libdir . '/enrollib.php');
        $enrolled = array_keys(enrol_get_my_courses('id'));
        if (!$enrolled) {
            return [];
        }
        $access = $DB->get_records_menu('user_lastaccess', ['userid' => $USER->id], '', 'courseid, timeaccess');
        usort($enrolled, fn(int $a, int $b): int => ($access[$b] ?? 0) <=> ($access[$a] ?? 0) ?: $a <=> $b);
        $progress = self::course_progress($enrolled);
        $open = array_filter($enrolled, fn(int $id): bool => ($progress[$id] ?? 0) < 100);
        $open = array_slice($open, 0, $number);
        $finished = $this->finished_activities($open);
        $records = self::load_courses($open);
        $courses = [];
        foreach ($open as $id) {
            $name = format_string($records[$id]->fullname, true, ['context' => \context_course::instance($id)]);
            $course = [
                'name' => $name,
                'url' => (new \moodle_url('/course/view.php', ['id' => $id]))->out(false),
                'percent' => $progress[$id] ?? 0,
                'hasprogress' => isset($progress[$id]),
                'nextname' => '',
            ];
            $next = isset($progress[$id]) ? $this->next_activity($records[$id], $finished) : null;
            if ($next) {
                $course['nextname'] = $next->get_formatted_name();
                $course['url'] = $next->url->out(false);
            }
            $courses[] = $course;
        }
        return $courses;
    }

    /**
     * The activities of some courses the current user has completed.
     *
     * @param int[] $courseids Ids of the courses.
     * @return array Course module ids as keys.
     */
    private function finished_activities(array $courseids): array {
        global $DB, $USER;

        if (!$courseids) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED);
        $sql = "SELECT cmc.coursemoduleid, cmc.completionstate
                  FROM {course_modules_completion} cmc
                  JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid
                 WHERE cmc.userid = :userid AND cmc.completionstate IN (1, 2) AND cm.course $insql";
        return $DB->get_records_sql_menu($sql, $params + ['userid' => $USER->id]);
    }

    /**
     * The first activity of a course that the current user can open and has not completed.
     *
     * @param \stdClass $course Course record.
     * @param array $finished Ids of completed activities as keys.
     * @return \cm_info|null
     */
    private function next_activity(\stdClass $course, array $finished): ?\cm_info {
        foreach (get_fast_modinfo($course)->get_cms() as $cm) {
            if ($cm->completion && $cm->uservisible && $cm->url && !isset($finished[$cm->id])) {
                return $cm;
            }
        }
        return null;
    }

    /**
     * Adds the open courses, or for visitors the address of the login page.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $visitor = !isloggedin() || isguestuser();
        $data['loginurl'] = $visitor ? get_login_url() : '';
        $number = max(1, min(12, (int) ($this->config->courses_number ?? 3)));
        $data['courses'] = $visitor ? [] : $this->open_courses($number);
        $data['hascontent'] = $visitor || $data['courses'];
        return $data;
    }
}
