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

namespace local_educacore\block;

use local_educacore\safe;

/**
 * A block that shows course cards. The courses come from the settings or from the page.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class courses_block extends items_block {
    /** @var int Highest number of cards. */
    protected const MAXCARDS = 24;

    /**
     * Fields shared by all blocks with course cards.
     *
     * @return array
     */
    protected function course_fields(): array {
        return [
            'hover_text' => ['type' => 'text'],
            'hover_accent' => ['type' => 'text'],
            'course_image' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
            'description' => ['type' => 'select', 'options' => $this->description_options()],
            'price' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
            'enrol_btn' => ['type' => 'select', 'options' => $this->yesno_options()],
            'enrol_btn_text' => ['type' => 'text'],
            'card_rating' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
            'card_participants' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
            'card_activities' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
            'card_teacher' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
        ];
    }

    /**
     * Length of the course summary: hidden, shown in full, or cut to a number of characters.
     *
     * @return array
     */
    protected function description_options(): array {
        $options = ['0' => get_string('field_hidden', 'local_educacore'), '1' => get_string('field_visible', 'local_educacore')];
        foreach ([2 => 50, 3 => 100, 4 => 150, 5 => 200, 6 => 350, 7 => 500] as $key => $length) {
            $options[(string) $key] = get_string('field_visiblemax', 'local_educacore', $length);
        }
        return $options;
    }

    /**
     * Number of characters of the summary for a description setting, null for the whole text.
     *
     * @param string $setting Stored setting.
     * @return int|null
     */
    protected static function summary_length(string $setting): ?int {
        $lengths = ['2' => 50, '3' => 100, '4' => 150, '5' => 200, '6' => 350, '7' => 500];
        return $lengths[$setting] ?? null;
    }

    /**
     * Ids of the courses to show.
     *
     * @return array
     */
    protected function course_ids(): array {
        $ids = $this->config->courses ?? [];
        return is_array($ids) ? array_values(array_unique(array_filter(array_map('intval', $ids)))) : [];
    }

    /**
     * Price of a course as text, from its enrolment methods, or an empty string when none has a price.
     *
     * @param \stdClass $course Course record.
     * @return string
     */
    protected function course_price(\stdClass $course): string {
        global $DB;

        $instances = $DB->get_records('enrol', ['courseid' => $course->id, 'status' => ENROL_INSTANCE_ENABLED]);
        return self::price_of($instances);
    }

    /**
     * Price text of the first enrolment method that has a price.
     *
     * @param array $instances Enabled enrolment instances of one course.
     * @return string
     */
    public static function price_of(array $instances): string {
        foreach ($instances as $instance) {
            $cost = $instance->cost ?? null;
            if (is_numeric($cost) && (float) $cost > 0 && !empty($instance->currency)) {
                return \core_payment\helper::get_cost_as_string((float) $cost, $instance->currency);
            }
        }
        return get_string('free', 'local_educacore');
    }

    /**
     * Cards for the courses the current user may see.
     *
     * @param array $ids Course ids.
     * @return array
     */
    protected function course_cards(array $ids): array {
        global $DB;

        $showimage = ($this->config->course_image ?? '1') === '1';
        $showprice = ($this->config->price ?? '1') === '1';
        $summary = (string) ($this->config->description ?? '0');
        $enrol = ($this->config->enrol_btn ?? '0') === '1';
        $cards = [];
        // Courses, their contexts and their enrolment methods are read once for all cards, not once per card.
        $ids = array_slice($ids, 0, self::MAXCARDS);
        $courses = self::load_courses($ids);
        $instances = [];
        if ($showprice && $courses) {
            foreach ($DB->get_records_list('enrol', 'courseid', array_keys($courses), 'id') as $instance) {
                if ((int) $instance->status === ENROL_INSTANCE_ENABLED) {
                    $instances[$instance->courseid][$instance->id] = $instance;
                }
            }
        }
        $wanted = array_filter(['rating', 'participants', 'activities', 'teacher'], fn($fact) => $this->shows('card_' . $fact));
        $facts = self::course_facts($courses, $wanted);
        foreach ($ids as $id) {
            $course = $courses[$id] ?? null;
            if (!$course || $course->id == SITEID || !\core_course_category::can_view_course_info($course)) {
                continue;
            }
            $context = \context_course::instance($course->id);
            $price = $showprice ? self::price_of($instances[$course->id] ?? []) : '';
            $card = [
                'categoryid' => (int) $course->category,
                'name' => format_string($course->fullname, true, ['context' => $context]),
                'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                'image' => '',
                'description' => '',
                'price' => $price,
                'paid' => $price !== '' && $price !== get_string('free', 'local_educacore'),
                'enroltext' => '',
            ] + $facts[$course->id];
            if ($showimage) {
                $listed = new \core_course_list_element($course);
                foreach ($listed->get_course_overviewfiles() as $file) {
                    if ($file->is_valid_image()) {
                        $url = \moodle_url::make_pluginfile_url(
                            $file->get_contextid(),
                            'course',
                            'overviewfiles',
                            null,
                            $file->get_filepath(),
                            $file->get_filename()
                        );
                        $card['image'] = $url->out(false);
                        break;
                    }
                }
                if ($card['image'] === '' && self::stock_enabled()) {
                    $card['image'] = self::stock_picture((int) $course->id, 3);
                }
            }
            if ($summary !== '0') {
                $text = format_text($course->summary, $course->summaryformat, ['context' => $context]);
                $length = self::summary_length($summary);
                $card['description'] = $length === null ? $text : shorten_text($text, $length);
            }
            if ($enrol) {
                $text = format_string($this->config->enrol_btn_text ?? '', true, ['context' => $this->context]);
                $card['enroltext'] = trim($text) === '' ? get_string('enrolme', 'core_enrol') : $text;
            }
            $cards[] = $card;
        }
        return $cards;
    }

    /**
     * Rating, participants, activities and teachers of the courses.
     *
     * Each fact is read with one query for all courses. A fact without a value is left empty and not shown.
     *
     * @param array $courses Course records by id; without the teachers the ids are enough.
     * @param string[] $wanted Facts to read: rating, participants, activities, teacher.
     * @return array[] Card data by course id.
     */
    public static function course_facts(array $courses, array $wanted): array {
        global $DB;

        $empty = array_fill_keys(['average', 'rating', 'ratingtext', 'participants', 'activities', 'teacher', 'hasfacts'], '');
        $facts = array_fill_keys(array_keys($courses), $empty);
        if (!$courses) {
            return $facts;
        }
        [$insql, $params] = $DB->get_in_or_equal(array_keys($courses), SQL_PARAMS_NAMED);
        if (in_array('rating', $wanted) && $DB->get_manager()->table_exists('block_educa_course_rating')) {
            $sql = "SELECT r.courseid, AVG(r.rating) AS average, COUNT(1) AS total
                      FROM {block_educa_course_rating} r
                     WHERE r.courseid $insql
                  GROUP BY r.courseid";
            foreach ($DB->get_records_sql($sql, $params) as $row) {
                $average = format_float((float) $row->average, 1);
                $facts[$row->courseid]['average'] = (string) round((float) $row->average, 1);
                $facts[$row->courseid]['rating'] = $average . ' (' . (int) $row->total . ')';
                $about = (object) ['average' => $average, 'count' => (int) $row->total];
                $facts[$row->courseid]['ratingtext'] = get_string('card_ratingtext', 'local_educacore', $about);
            }
        }
        if (in_array('participants', $wanted)) {
            $sql = "SELECT e.courseid, COUNT(DISTINCT ue.userid) AS total
                      FROM {enrol} e
                      JOIN {user_enrolments} ue ON ue.enrolid = e.id AND ue.status = :active
                     WHERE e.status = :enabled AND e.courseid $insql
                  GROUP BY e.courseid";
            $states = ['active' => ENROL_USER_ACTIVE, 'enabled' => ENROL_INSTANCE_ENABLED];
            foreach ($DB->get_records_sql($sql, $params + $states) as $row) {
                $facts[$row->courseid]['participants'] = get_string('card_participants', 'local_educacore', (int) $row->total);
            }
        }
        if (in_array('activities', $wanted)) {
            // Labels only structure the course page and are not counted.
            $sql = "SELECT cm.course AS courseid, COUNT(1) AS total
                      FROM {course_modules} cm
                      JOIN {modules} m ON m.id = cm.module AND m.visible = 1 AND m.name <> 'label'
                      JOIN {course_sections} cs ON cs.id = cm.section AND cs.visible = 1
                     WHERE cm.visible = 1 AND cm.deletioninprogress = 0 AND cm.course $insql
                  GROUP BY cm.course";
            foreach ($DB->get_records_sql($sql, $params) as $row) {
                $facts[$row->courseid]['activities'] = get_string('card_activities', 'local_educacore', (int) $row->total);
            }
        }
        if (in_array('teacher', $wanted)) {
            \core_course_category::preload_course_contacts($courses);
            foreach ($courses as $course) {
                $contacts = (new \core_course_list_element($course))->get_course_contacts();
                $names = array_slice(array_unique(array_column($contacts, 'username')), 0, 2);
                $facts[$course->id]['teacher'] = implode(', ', $names);
            }
        }
        foreach ($facts as $id => $fact) {
            $facts[$id]['hasfacts'] = $fact['rating'] . $fact['participants'] . $fact['activities'] !== '';
        }
        return $facts;
    }

    /**
     * Whether a yes or no setting of the cards, on by default, is on.
     *
     * @param string $setting Name of the setting.
     * @return bool
     */
    private function shows(string $setting): bool {
        return (string) ($this->config->$setting ?? '1') === '1';
    }

    /**
     * Data for the template, with the course cards added.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $data['cards'] = $this->course_cards($this->course_ids());
        $data['hascards'] = !empty($data['cards']);
        $data['groups'] = [];
        if ((string) ($this->config->group ?? '0') === '1') {
            // One group per category, in the order in which the categories first appear among the cards.
            foreach ($data['cards'] as $card) {
                $id = $card['categoryid'];
                if (!isset($data['groups'][$id])) {
                    $category = \core_course_category::get($id, IGNORE_MISSING, true);
                    $data['groups'][$id] = ['name' => $category ? $category->get_formatted_name() : '', 'cards' => []];
                }
                $data['groups'][$id]['cards'][] = $card;
            }
            $data['groups'] = array_values($data['groups']);
        }
        $data['hasgroups'] = !empty($data['groups']);
        return $data;
    }
}
