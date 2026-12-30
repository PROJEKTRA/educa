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

namespace theme_educa\output\core;

use html_writer;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/course/renderer.php');

/**
 * Course lists of Moodle with the facts of the settings on every course: price, rating, participants, last change.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    /** @var string[] The facts of the courses, ready for output, by course id. */
    private $educafacts = [];

    /** @var string[] Addresses of the pictures of the categories shown as cards, by category id. */
    private $educapictures = [];

    /**
     * Whether the categories of this page are shown as cards: on the list of all courses and on the page of a
     * category, where the setting asks for it.
     *
     * @return bool
     */
    private function educa_category_cards(): bool {
        return !empty($this->page->theme->settings->categorycards)
            && strpos((string) $this->page->pagetype, 'course-index') === 0;
    }

    /**
     * The categories inside a category. As cards, the pictures of all of them are read together first.
     *
     * @param \coursecat_helper $chelper Display options.
     * @param \core_course_category $coursecat The category they are in.
     * @param int $depth Depth of the category in the tree.
     * @return string
     */
    protected function coursecat_subcategories(\coursecat_helper $chelper, $coursecat, $depth) {
        global $CFG;

        if ($depth !== 0 || !$this->educa_category_cards()) {
            return parent::coursecat_subcategories($chelper, $coursecat, $depth);
        }
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $source = '\local_educacore\block\items_block';
        if (is_callable([$source, 'category_pictures'])) {
            $ids = array_keys($coursecat->get_children($chelper->get_categories_display_options()));
            // A category without a picture of its own gets one of the stock photos of the plugin.
            $this->educapictures = $source::category_pictures($ids) + $source::stock_pictures($ids);
        }
        $content = parent::coursecat_subcategories($chelper, $coursecat, $depth);
        return $content === '' ? '' : html_writer::div($content, 'educa-categories educa-categorylist');
    }

    /**
     * One category in the list. As a card it is a link with the name, the number of courses and, where there is one,
     * the picture of the category.
     *
     * @param \coursecat_helper $chelper Display options.
     * @param \core_course_category $coursecat The category.
     * @param int $depth Depth of the category in the tree.
     * @return string
     */
    protected function coursecat_category(\coursecat_helper $chelper, $coursecat, $depth) {
        if ($depth !== 1 || !$this->educa_category_cards()) {
            return parent::coursecat_category($chelper, $coursecat, $depth);
        }
        $picture = $this->educapictures[(int) $coursecat->id] ?? '';
        $card = '';
        if ($picture !== '') {
            $card .= html_writer::empty_tag('img', [
                'class' => 'educa-categories__picture', 'src' => $picture, 'alt' => '', 'loading' => 'lazy',
            ]);
        }
        $card .= html_writer::tag('h3', $coursecat->get_formatted_name(), ['class' => 'h5']);
        $count = $coursecat->get_courses_count(['recursive' => true]);
        $card .= html_writer::span(get_string('categorycourses', 'theme_educa', $count));
        $classes = 'educa-categories__card' . ($picture !== '' ? ' educa-categories__card--picture' : '')
            . ($coursecat->visible ? '' : ' dimmed');
        $url = new \moodle_url('/course/index.php', ['categoryid' => $coursecat->id]);
        return html_writer::link($url, $card, ['class' => $classes, 'data-categoryid' => $coursecat->id]);
    }

    /**
     * Reads the facts of all courses of a list together, not one by one.
     *
     * @param \coursecat_helper $chelper Display options.
     * @param array $courses Courses of the list.
     * @param int|null $totalcount Number of all courses.
     * @return string
     */
    protected function coursecat_courses(\coursecat_helper $chelper, $courses, $totalcount = null) {
        $ids = [];
        foreach ($courses as $course) {
            $ids[] = (int) $course->id;
        }
        $this->educa_read_facts($ids);
        return parent::coursecat_courses($chelper, $courses, $totalcount);
    }

    /**
     * The pictures and files of a course in a list. A course without a picture gets a stock photo, where the setting
     * asks for stock photos.
     *
     * @param \core_course_list_element $course The course.
     * @return string
     */
    protected function course_overview_files(\core_course_list_element $course): string {
        $content = parent::course_overview_files($course);
        if (strpos($content, 'class="courseimage"') !== false) {
            return $content;
        }
        $picture = theme_educa_stock_picture($this->page->theme, (int) $course->id, 3);
        if ($picture === '') {
            return $content;
        }
        return html_writer::div(html_writer::empty_tag('img', ['src' => $picture, 'alt' => '']), 'courseimage') . $content;
    }

    /**
     * Content of a course in a list, followed by its facts.
     *
     * @param \coursecat_helper $chelper Display options.
     * @param \stdClass|\core_course_list_element $course The course.
     * @return string
     */
    protected function coursecat_coursebox_content(\coursecat_helper $chelper, $course) {
        $content = parent::coursecat_coursebox_content($chelper, $course);
        if ($content === '') {
            return '';
        }
        // A course that is opened later in a long list comes alone.
        $this->educa_read_facts([(int) $course->id]);
        return $content . $this->educafacts[(int) $course->id];
    }

    /**
     * Prepares the chosen facts of courses that were not read yet.
     *
     * @param int[] $ids Course ids.
     */
    private function educa_read_facts(array $ids): void {
        global $CFG, $DB;

        $ids = array_diff($ids, array_keys($this->educafacts));
        if (!$ids) {
            return;
        }
        $this->educafacts += array_fill_keys($ids, '');
        $settings = $this->page->theme->settings;
        $items = array_fill_keys($ids, []);
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $source = '\local_educacore\block\courses_block';
        $source = is_callable([$source, 'course_facts']) ? $source : null;
        $wanted = array_filter(['rating', 'participants'], fn($fact) => !empty($settings->{'card' . $fact}));
        if ($source && $wanted) {
            foreach ($source::course_facts(array_fill_keys($ids, null), $wanted) as $id => $facts) {
                if ($facts['rating'] !== '') {
                    $text = html_writer::span($facts['rating'], '', ['aria-hidden' => 'true']);
                    $items[$id][] = [$text . html_writer::span($facts['ratingtext'], 'accesshide'), 'star', 'rating'];
                }
                if ($facts['participants'] !== '') {
                    $items[$id][] = [$facts['participants'], 'user', 'participants'];
                }
            }
        }
        if (!empty($settings->cardupdated)) {
            foreach ($DB->get_records_list('course', 'id', $ids, '', 'id, timemodified') as $id => $course) {
                if ($course->timemodified) {
                    $date = userdate($course->timemodified, get_string('strftimedatefullshort', 'langconfig'));
                    $items[$id][] = [get_string('updatedon', 'theme_educa', $date), 'clock', 'updated'];
                }
            }
        }
        if ($source && !empty($settings->cardprice)) {
            $methods = array_fill_keys($ids, []);
            foreach ($DB->get_records_list('enrol', 'courseid', $ids, 'id') as $method) {
                if ((int) $method->status === ENROL_INSTANCE_ENABLED) {
                    $methods[$method->courseid][$method->id] = $method;
                }
            }
            foreach ($methods as $id => $instances) {
                $items[$id][] = [s($source::price_of($instances)), '', 'price'];
            }
        }
        foreach (array_filter($items) as $id => $facts) {
            $html = '';
            foreach ($facts as [$text, $icon, $name]) {
                $glyph = html_writer::tag('i', '', ['class' => 'fa fa-' . $icon, 'aria-hidden' => 'true']) . ' ';
                $glyph = $icon === '' ? '' : $glyph;
                $class = 'educa-cardfacts__' . $name . ($name === 'rating' ? ' educa-course__rating' : '');
                $html .= html_writer::tag('li', $glyph . $text, ['class' => $class]);
            }
            $class = 'educa-course__facts educa-cardfacts list-unstyled';
            $this->educafacts[$id] = html_writer::tag('ul', $html, ['class' => $class]);
        }
    }
}
