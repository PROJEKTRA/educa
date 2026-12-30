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
 * Course starts block.
 *
 * @package    block_educa_course_starts
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The courses that start next, taken from the start dates of the courses.
 *
 * @package    block_educa_course_starts
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_starts extends \local_educacore\block\items_block {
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
                'categories' => ['type' => 'categories'],
                'courses_number' => ['type' => 'select', 'options' => $this->number_options(), 'default' => '4'],
                'button_text' => ['type' => 'text'],
                'button_link' => ['type' => 'url'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
        ];
    }

    /**
     * The next courses the current user may see.
     *
     * @param int $number Highest number of courses.
     * @return array
     */
    private function next_courses(int $number): array {
        global $DB;

        $select = 'visible = 1 AND id <> :site AND startdate > :now';
        $params = ['site' => SITEID, 'now' => time()];
        $categories = $this->chosen_categories();
        if ($categories) {
            [$insql, $inparams] = $DB->get_in_or_equal($categories, SQL_PARAMS_NAMED);
            $select .= " AND category $insql";
            $params += $inparams;
        }
        // More than needed are read, because some may be hidden from this user.
        $ids = $DB->get_fieldset_sql(
            "SELECT id FROM {course} WHERE $select ORDER BY startdate, id",
            $params
        );
        $courses = self::load_courses(array_slice($ids, 0, 4 * $number));
        \core_course_category::get_many(array_unique(array_column($courses, 'category')));
        $starts = [];
        foreach ($ids as $id) {
            $course = $courses[$id] ?? null;
            if (count($starts) >= $number || !$course) {
                break;
            }
            if (!\core_course_category::can_view_course_info($course)) {
                continue;
            }
            $category = \core_course_category::get($course->category, IGNORE_MISSING);
            $starts[] = [
                'name' => format_string($course->fullname, true, ['context' => \context_course::instance($course->id)]),
                'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                'category' => $category ? $category->get_formatted_name() : '',
                'day' => userdate($course->startdate, '%d'),
                'month' => userdate($course->startdate, '%b'),
                'date' => userdate($course->startdate, get_string('strftimedaydate', 'langconfig')),
            ];
        }
        return $starts;
    }

    /**
     * The chosen categories and everything below them.
     *
     * @return int[] Empty when no category is chosen.
     */
    private function chosen_categories(): array {
        $chosen = $this->config->categories ?? [];
        $ids = [];
        foreach (is_array($chosen) ? $chosen : [] as $id) {
            $category = \core_course_category::get((int) $id, IGNORE_MISSING);
            if ($category) {
                $ids = array_merge($ids, [(int) $category->id], $category->get_all_children_ids());
            }
        }
        return $ids;
    }

    /**
     * The block has no settings to fill in: it waits for a course with a start date in the future.
     *
     * @return string
     */
    protected function empty_notice(): string {
        $key = $this->chosen_categories() ? 'nostarts_categories' : 'nostarts';
        return get_string($key, 'block_educa_course_starts');
    }

    /**
     * Adds the courses that start next.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $number = max(1, min(12, (int) ($this->config->courses_number ?? 4)));
        $data['starts'] = $this->next_courses($number);
        $data['hasstarts'] = !empty($data['starts']);
        return $data;
    }
}
