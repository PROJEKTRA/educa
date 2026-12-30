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

/**
 * Example content for a block that has never been configured, so that its editor starts from a finished block and
 * not from an empty one. The texts come from the language files; courses, categories and people come from the site.
 * The block decides when the example is shown.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sample {
    /** @var int Number of courses or categories an example chooses. */
    private const CHOSEN = 8;

    /** @var string[] Icons for the entries, in turn. */
    private const ICONS = ['graduation-cap', 'users', 'certificate', 'laptop', 'clock', 'star', 'book', 'comments',
        'trophy', 'lightbulb', 'calendar', 'check'];

    /**
     * The example settings of a block.
     *
     * @param array $schema Schema of the block.
     * @param string $name Name of the block without its prefix, as in "faqs".
     * @param int $max Largest number of entries of the block.
     * @param bool $courses Whether the block shows the courses chosen in it. A block that finds its courses itself,
     *     as the courses of the current user, keeps its choice empty.
     * @return \stdClass|null The settings, null for a block the example has nothing for.
     */
    public static function config(array $schema, string $name, int $max, bool $courses = true): ?\stdClass {
        $kind = self::kind($name);
        $config = new \stdClass();
        foreach ($schema['block'] ?? [] as $field => $def) {
            $value = $def['type'] === 'courses' && !$courses ? null : self::block_value($field, $def['type'], $kind);
            if ($value !== null) {
                $config->$field = $value;
            }
        }
        $count = 0;
        if (!empty($schema['item'])) {
            $count = empty($schema['count']) ? $max : min($max, (int) ($schema['defaultcount'] ?? 3));
            if (!empty($schema['count'])) {
                $config->{$schema['count']} = $count;
            }
        }
        for ($i = 1; $i <= $count; $i++) {
            foreach ($schema['item'] as $field => $def) {
                $value = self::item_value($field, $def['type'], $kind, $i);
                if ($value !== null) {
                    $config->{$field . $i} = $value;
                }
            }
        }
        return (array) $config ? $config : null;
    }

    /**
     * The newest visible courses of the site.
     *
     * @return int[] Course ids.
     */
    private static function courses(): array {
        global $DB;
        $select = 'id <> ? AND visible = 1';
        $found = $DB->get_records_select('course', $select, [SITEID], 'timecreated DESC, id DESC', 'id', 0, self::CHOSEN);
        return array_map('intval', array_keys($found));
    }

    /**
     * The first categories of the site the current user sees.
     *
     * @return int[] Category ids.
     */
    private static function categories(): array {
        $top = \core_course_category::top();
        return array_slice(array_map('intval', array_keys($top->get_children())), 0, self::CHOSEN);
    }

    /**
     * What kind of entries a block has, by its name.
     *
     * @param string $name Name of the block without its prefix.
     * @return string
     */
    private static function kind(string $name): string {
        $kinds = [
            'people' => '/^(tstmnls|parallax_testimonials)/',
            'price' => '/^price_tables/',
            'faq' => '/^faqs$/',
            'steps' => '/^(steps|timeline|learning_path)/',
            'places' => '/^locations$/',
            'compare' => '/^compare$/',
            'events' => '/^event_(list|slider)/',
            'mine' => '/^(my_courses|recent_courses|continue_learning)/',
            'courses' => '/^(course_grid|courses_slider|featuredcourses|more_courses|cf_|course_finder|course_list)/',
            'categories' => '/^course_categories/',
            'team' => '/^(users|featured_teacher)/',
            'blog' => '/^(blog_|featured_posts|mynews)/',
        ];
        foreach ($kinds as $kind => $pattern) {
            if (preg_match($pattern, $name)) {
                return $kind;
            }
        }
        return 'default';
    }

    /**
     * One entry of a list in the language file, in turn.
     *
     * @param string $key Name of the string, without "sample_".
     * @param int $number Number of the entry, from 1.
     * @return string
     */
    private static function pick(string $key, int $number): string {
        $list = explode('|', get_string('sample_' . $key, 'local_educacore'));
        return str_replace(' ~ ', "\n", trim($list[($number - 1) % count($list)]));
    }

    /**
     * A value in the form its field type stores it.
     *
     * @param string $type Type of the field.
     * @param string $text The text.
     * @return string|array|null Null when the type holds no text.
     */
    private static function text(string $type, string $text) {
        if ($type === 'editor') {
            return ['text' => \html_writer::tag('p', s($text)), 'format' => FORMAT_HTML];
        }
        return in_array($type, ['text', 'textarea']) ? $text : null;
    }

    /**
     * Where an example button leads: to the courses of the site.
     *
     * @param string $field Name of the field.
     * @return string|null Null for an address that must be real, as that of a video or a map.
     */
    private static function address(string $field): ?string {
        if (preg_match('/map|video|website|store/', $field)) {
            return null;
        }
        return (new \moodle_url('/course/index.php'))->out(false);
    }

    /**
     * The example value of a field of the block.
     *
     * @param string $field Name of the field.
     * @param string $type Type of the field.
     * @param string $kind Kind of the block.
     * @return mixed Null when the field stays as it is.
     */
    private static function block_value(string $field, string $type, string $kind) {
        global $USER;
        if ($type === 'url') {
            return self::address($field);
        }
        if ($type === 'courses') {
            return self::courses() ?: null;
        }
        if ($type === 'categories') {
            return self::categories() ?: null;
        }
        if ($type === 'users') {
            // Outside a course the settings offer only the editor: the example chooses the same. A field for one
            // person stays empty, so that saving never sets a person the editor did not choose.
            return [(int) $USER->id];
        }
        if ($type === 'date' || $type === 'datetime') {
            $days = ['until' => 30, 'end_date' => 30, 'date' => 14];
            return isset($days[$field]) ? time() + $days[$field] * DAYSECS : null;
        }
        if ($type === 'icon') {
            if (preg_match('/^[a-z]+_(\d)_icon$/', $field, $found)) {
                return self::ICONS[((int) $found[1] - 1) % count(self::ICONS)];
            }
            return $field === 'icon' ? 'circle-info' : null;
        }
        $plain = [
            'title' => 'title_' . $kind,
            'subtitle' => 'subtitle',
            'button_text' => 'button',
            'button_text_2' => 'more',
            'body' => 'body',
            'description' => 'body',
            'form_title' => 'formtitle',
            'form_text' => 'formtext',
            'text' => 'notice',
            'phone' => 'phone',
            'email' => 'email',
            'address' => 'address',
            'location' => 'location',
            'time' => 'time',
        ];
        if (isset($plain[$field])) {
            return self::text($type, self::pick($plain[$field], 1));
        }
        $numbered = [
            '/^counter_(\d)$/' => 'counters',
            '/^counter_(\d)_text$/' => 'countertexts',
            '/^link_(\d)_title$/' => 'links',
            '/^feature_(\d)_title$/' => 'titles',
            '/^feature_(\d)_subtitle$/' => 'subtitles',
            '/^(?:col|panel)_(\d)_title$/' => 'titles',
            '/^col_(\d)_body$/' => 'bodies',
            '/^panel_(\d)_text$/' => 'bodies',
            '/^panel_(\d)_button_text$/' => 'more',
            '/^column_(\d)$/' => 'plans',
        ];
        foreach ($numbered as $pattern => $key) {
            if (preg_match($pattern, $field, $found)) {
                return self::text($type, self::pick($key, (int) $found[1]));
            }
        }
        return null;
    }

    /**
     * The example value of a field of an entry.
     *
     * @param string $field Name of the field, without the number of the entry.
     * @param string $type Type of the field.
     * @param string $kind Kind of the block.
     * @param int $i Number of the entry, from 1.
     * @return mixed Null when the field stays as it is.
     */
    private static function item_value(string $field, string $type, string $kind, int $i) {
        if ($type === 'url') {
            return self::address($field);
        }
        if ($type === 'icon') {
            return self::ICONS[($i - 1) % count(self::ICONS)];
        }
        if ($type === 'date') {
            return time() + $i * WEEKSECS;
        }
        if ($type === 'category') {
            return self::categories()[$i - 1] ?? null;
        }
        $titles = ['people' => 'names', 'price' => 'plans', 'faq' => 'questions', 'steps' => 'steps',
            'places' => 'places', 'compare' => 'rows', 'events' => 'eventnames'];
        $subtitles = ['people' => 'roles', 'price' => 'perperiod'];
        $bodies = ['people' => 'quotes', 'faq' => 'answers', 'steps' => 'stepbodies'];
        if (preg_match('/^value_(\d)$/', $field, $found)) {
            return self::text($type, self::pick(($i + (int) $found[1]) % 3 ? 'yes' : 'no', 1));
        }
        switch ($field) {
            case 'title':
            case 'slide_title':
            case 'item_title':
            case 'faq_title':
                return self::text($type, self::pick($titles[$kind] ?? 'titles', $i));
            case 'subtitle':
            case 'slide_subtitle':
                return self::text($type, self::pick($subtitles[$kind] ?? 'subtitles', $i));
            case 'body':
            case 'slide_text':
            case 'text':
            case 'faq_html':
                return self::text($type, self::pick($bodies[$kind] ?? 'bodies', $i));
            case 'button_text':
            case 'slide_btn_text':
                return self::text($type, self::pick($kind === 'price' ? 'choose' : 'more', 1));
            case 'period':
                return self::text($type, get_string('sample_week', 'local_educacore', $i));
            case 'price':
                return self::text($type, self::pick('prices', $i));
            case 'features':
                return self::text($type, self::pick('planfeatures', $i));
            case 'featured_text':
                return $i === 2 ? self::text($type, self::pick('featured', 1)) : null;
            case 'address':
            case 'hours':
            case 'phone':
            case 'email':
                return self::text($type, self::pick($field, 1));
            case 'slide_location':
                return self::text($type, self::pick('location', 1));
            case 'slide_time':
                return self::text($type, self::pick('time', 1));
        }
        return null;
    }
}
