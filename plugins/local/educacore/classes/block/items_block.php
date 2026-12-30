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
use local_educacore\spacing;

/**
 * A block made of a few settings and a list of items, described by a schema.
 *
 * Fields have the types text, textarea, editor, image, images, url, colour, select, icon, target, date, datetime,
 * decimal, category, categories, user, users, course and courses.
 * The options of a select are given in "options" (value => label), icons come from local_educacore\safe::icons().
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class items_block extends base {
    /** @var array Uploaded pictures of the block by file area and item number, read once per rendering. */
    private $pictures = [];

    /** @var array|null Forms that can be chosen, read once per block. */
    private $formoptions = null;

    /** @var array Courses chosen in course fields by id, read once per rendering. */
    private $chosencourses = [];

    /**
     * Describes the block.
     *
     * Keys: block (fields of the block), item (fields of every item), max (highest number of items),
     * count (setting that holds the number of items, empty when all items are shown) and defaultcount.
     *
     * @return array
     */
    abstract public function schema(): array;

    /**
     * Sets the block title.
     */
    public function init() {
        $this->title = get_string('pluginname', $this->component());
    }

    /**
     * The block may be added to every kind of page.
     *
     * @return array
     */
    public function applicable_formats() {
        return ['all' => true, 'my' => true, 'admin' => true, 'course-view' => true, 'course' => true];
    }

    /**
     * The two layouts offered by blocks that have a style setting.
     *
     * @return array
     */
    protected function style_options(): array {
        return [
            '0' => get_string('field_stylestandard', 'local_educacore'),
            '1' => get_string('field_stylewide', 'local_educacore'),
        ];
    }

    /**
     * Choice between a link and a video button.
     *
     * @return array
     */
    protected function button_options(): array {
        return [
            '0' => get_string('field_buttonlink', 'local_educacore'),
            '1' => get_string('field_buttonvideo', 'local_educacore'),
        ];
    }

    /**
     * Seconds an entry of a row stays before the row moves on by itself.
     *
     * @return array
     */
    protected function speed_options(): array {
        $options = [];
        foreach ([3, 4, 5, 6, 8, 10, 15] as $seconds) {
            $options[(string) $seconds] = get_string('numseconds', '', $seconds);
        }
        return $options;
    }

    /**
     * No or yes.
     *
     * @return array
     */
    protected function yesno_options(): array {
        return ['0' => get_string('no'), '1' => get_string('yes')];
    }

    /**
     * A field to choose a form of the form builder, which the block then shows.
     *
     * @return array Field definition; the field has to be called "form".
     */
    protected function form_field(): array {
        global $DB;

        if ($this->formoptions === null) {
            $this->formoptions = ['' => get_string('field_noform', 'local_educacore')];
            foreach ($DB->get_records('local_projektra_forms', null, 'name ASC', 'id, name') as $form) {
                $this->formoptions[(string) $form->id] = format_string($form->name);
            }
        }
        return ['type' => 'select', 'options' => $this->formoptions, 'form' => true];
    }

    /**
     * Fields of the chosen form and the address that receives it, for the template local_educacore/form.
     *
     * @return array Empty when no form is chosen or the form was deleted.
     */
    private function form_data(): array {
        global $DB;

        $formid = (int) ($this->config->form ?? 0);
        $form = $formid ? $DB->get_record('local_projektra_forms', ['id' => $formid]) : false;
        $fields = [];
        $long = false;
        foreach ($form ? \local_projektra_formbuilder\definition::parse($form->definition) : [] as $field) {
            $fields[] = [
                'name' => $field['name'],
                'label' => $field['label'],
                'required' => $field['required'],
                'options' => $field['options'],
                'istext' => $field['type'] === 'text',
                'isemail' => $field['type'] === 'email',
                'istextarea' => $field['type'] === 'textarea',
                'isselect' => $field['type'] === 'select',
                'ischeckbox' => $field['type'] === 'checkbox',
            ];
            $long = $long || in_array($field['type'], ['textarea', 'checkbox']);
        }
        if (!$fields) {
            return [];
        }
        // The template escapes this text itself.
        $options = ['context' => $this->context, 'escape' => false];
        $text = trim(format_string((string) ($this->config->button_text ?? ''), true, $options));
        // An older form builder has no check of an outside service.
        $captcha = \local_projektra_formbuilder\captcha::class;
        return [
            'fields' => $fields,
            // A field or two stand in one line with the button.
            'short' => !$long && count($fields) <= 2,
            'formid' => (int) $form->id,
            'actionurl' => (new \moodle_url('/local/projektra_formbuilder/submit.php'))->out(false),
            'sesskey' => sesskey(),
            'returnurl' => $this->page->url->out_as_local_url(false),
            'submittext' => $text === '' ? get_string('submit', 'local_projektra_formbuilder') : $text,
            'captcha' => class_exists($captcha) ? $captcha::widget() : '',
        ];
    }

    /**
     * How old a blog entry may be, in days; 0 is any age.
     *
     * @return array
     */
    protected function age_options(): array {
        $options = ['0' => get_string('any')];
        foreach ([30, 90, 365] as $days) {
            $options[(string) $days] = get_string('numdays', '', $days);
        }
        return $options;
    }

    /**
     * Numbers from 1 to 12.
     *
     * @return array
     */
    protected function number_options(): array {
        return array_combine(range(1, 12), range(1, 12));
    }

    /** @var int[] Draft areas of the pictures while a preview is shown: setting name => draft item id. */
    private array $drafts = [];

    /**
     * One value of the settings form for a preview: pictures stay in their draft area, dates become time stamps.
     *
     * @param string $key Setting name.
     * @param mixed $value Submitted value.
     * @param bool $editor Whether the setting is an editor.
     * @return mixed The value, null to leave the setting out.
     */
    protected function preview_value(string $key, $value, bool $editor) {
        foreach ($this->image_fields() as [, $imagekey]) {
            if ($imagekey === $key) {
                $this->drafts[$key] = is_scalar($value) ? (int) $value : 0;
                return null;
            }
        }
        $schema = $this->schema();
        $type = $schema['block'][$key]['type'] ?? '';
        if ($type === '' && preg_match('/^(.+?)(\d+)$/', $key, $parts) && $parts[2] <= $this->max_items()) {
            $type = $schema['item'][$parts[1]]['type'] ?? '';
        }
        if ($type === 'date' || $type === 'datetime') {
            if (!is_array($value) || empty($value['enabled'])) {
                return 0;
            }
            $part = fn(string $name) => (int) ($value[$name] ?? 0);
            return make_timestamp($part('year'), $part('month'), $part('day'), $part('hour'), $part('minute'));
        }
        return parent::preview_value($key, $value, $editor);
    }

    /**
     * Address of a picture: of the block, or of the draft area while a preview is shown.
     *
     * @param \stored_file $file The picture.
     * @param string $name Field name.
     * @param int $itemid Item number, 0 for the block.
     * @return string
     */
    private function picture_url(\stored_file $file, string $name, int $itemid): string {
        if ($file->get_component() === 'user' && $file->get_filearea() === 'draft') {
            return \moodle_url::make_draftfile_url($file->get_itemid(), '/', $file->get_filename())->out(false);
        }
        $filename = $file->get_filename();
        $url = \moodle_url::make_pluginfile_url($this->context->id, $this->component(), $name, $itemid, '/', $filename);
        return $url->out(false);
    }

    /**
     * Highest number of items.
     *
     * @return int
     */
    public function max_items(): int {
        return (int) ($this->schema()['max'] ?? 0);
    }

    /**
     * Names of the settings that hold ids of people, courses or categories.
     *
     * @return array
     */
    public function id_fields(): array {
        $types = ['user', 'users', 'course', 'courses', 'category', 'categories', 'events', 'posts'];
        $schema = $this->schema();
        $fields = [];
        foreach ($schema['block'] ?? [] as $name => $def) {
            if (in_array($def['type'], $types) || !empty($def['form'])) {
                $fields[] = $name;
            }
        }
        foreach ($schema['item'] ?? [] as $name => $def) {
            for ($i = 1; in_array($def['type'], $types) && $i <= $this->max_items(); $i++) {
                $fields[] = $name . $i;
            }
        }
        return $fields;
    }

    /**
     * Editor fields: field name => [file area, item id].
     *
     * @return array
     */
    public function editors(): array {
        $editors = [];
        $schema = $this->schema();
        foreach ($schema['block'] ?? [] as $name => $def) {
            if ($def['type'] === 'editor') {
                $editors[$name] = ['area' => $name, 'itemid' => 0];
            }
        }
        foreach ($schema['item'] ?? [] as $name => $def) {
            if ($def['type'] !== 'editor') {
                continue;
            }
            for ($i = 1; $i <= $this->max_items(); $i++) {
                $editors[$name . $i] = ['area' => $name, 'itemid' => $i];
            }
        }
        return $editors;
    }

    /**
     * Areas of all files: editors and images.
     *
     * @return array
     */
    public function file_areas(): array {
        $areas = parent::file_areas();
        $schema = $this->schema();
        foreach (array_merge($schema['block'] ?? [], $schema['item'] ?? []) as $name => $def) {
            if (in_array($def['type'], ['image', 'images'])) {
                $areas[] = $name;
            }
        }
        return array_values(array_unique($areas));
    }

    /**
     * Saves the uploaded images.
     *
     * @param \stdClass $config Configuration about to be stored.
     */
    protected function save_files(\stdClass $config): void {
        foreach ($this->image_fields() as [$name, $key, $itemid, $def]) {
            if (isset($config->$key)) {
                $options = ['subdirs' => 0, 'maxfiles' => $def['type'] === 'images' ? -1 : 1];
                file_save_draft_area_files($config->$key, $this->context->id, $this->component(), $name, $itemid, $options);
                unset($config->$key);
            }
        }
    }

    /**
     * Every image setting: [field name, setting name, item id, field definition].
     *
     * @return array
     */
    public function image_fields(): array {
        $fields = [];
        $schema = $this->schema();
        foreach ($schema['block'] ?? [] as $name => $def) {
            if (in_array($def['type'], ['image', 'images'])) {
                $fields[] = [$name, $name, 0, $def];
            }
        }
        foreach ($schema['item'] ?? [] as $name => $def) {
            if (!in_array($def['type'], ['image', 'images'])) {
                continue;
            }
            for ($i = 1; $i <= $this->max_items(); $i++) {
                $fields[] = [$name, $name . $i, $i, $def];
            }
        }
        return $fields;
    }

    /**
     * Number of items to show.
     *
     * @return int
     */
    protected function item_count(): int {
        $schema = $this->schema();
        if (empty($schema['count'])) {
            return $this->max_items();
        }
        $count = $this->config->{$schema['count']} ?? ($schema['defaultcount'] ?? 0);
        return max(0, min($this->max_items(), (int) $count));
    }

    /**
     * Turns one stored value into a value that is safe for the template.
     *
     * @param array $def Field definition.
     * @param string $name Field name.
     * @param string $key Name of the stored setting.
     * @param int $itemid Item number, 0 for the block.
     * @return string|array Text, or a list for an images or courses field.
     */
    protected function value(array $def, string $name, string $key, int $itemid) {
        $raw = $this->config->$key ?? ($def['default'] ?? '');
        switch ($def['type']) {
            case 'text':
                return format_string((string) $raw, true, ['context' => $this->context]);
            case 'textarea':
                return format_text((string) $raw, FORMAT_PLAIN, ['context' => $this->context]);
            case 'editor':
                $text = is_array($raw) ? (string) ($raw['text'] ?? '') : '';
                $format = is_array($raw) ? ($raw['format'] ?? FORMAT_HTML) : FORMAT_HTML;
                $contextid = $this->context->id;
                $text = file_rewrite_pluginfile_urls($text, 'pluginfile.php', $contextid, $this->component(), $name, $itemid);
                $options = ['context' => $this->context, 'noclean' => $this->content_is_trusted()];
                return format_text($text, $format, $options);
            case 'url':
                return safe::url($raw);
            case 'colour':
                return safe::colour($raw);
            case 'select':
                return array_key_exists((string) $raw, $def['options'] ?? []) ? (string) $raw : '';
            case 'icon':
                return safe::icons()[(string) $raw] ?? '';
            case 'date':
            case 'datetime':
                $stamp = is_numeric($raw) ? (int) $raw : 0;
                $format = $def['type'] === 'datetime' ? 'strftimedatetime' : 'strftimedaydate';
                return $stamp > 0 ? userdate($stamp, get_string($format, 'langconfig')) : '';
            case 'decimal':
                return is_numeric($raw) ? (string) (float) $raw : '';
            case 'category':
                return self::category_data((int) (is_array($raw) ? 0 : $raw));
            case 'categories':
                $cards = [];
                foreach (is_array($raw) ? $raw : [] as $id) {
                    $card = self::category_data((int) $id);
                    if ($card) {
                        $cards[] = $card;
                    }
                }
                return $cards;
            case 'course':
                $courseid = is_array($raw) ? 0 : (int) $raw;
                $course = $courseid > 1 ? ($this->chosencourses[$courseid] ?? null) : null;
                if (!$course || !\core_course_category::can_view_course_info($course)) {
                    return [];
                }
                $context = \context_course::instance($course->id);
                return [
                    'id' => (int) $course->id,
                    'name' => format_string($course->fullname, true, ['context' => $context]),
                    'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
                ];
            case 'user':
                $cards = $this->user_cards(is_array($raw) ? [] : [$raw]);
                return $cards ? reset($cards) : [];
            case 'users':
                return $this->user_cards(is_array($raw) ? $raw : []);
            case 'courses':
            case 'events':
            case 'posts':
                $ids = is_array($raw) ? $raw : [];
                return array_values(array_unique(array_filter(array_map('intval', $ids))));
            case 'target':
                return (string) $raw === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : '';
            case 'images':
                $images = [];
                foreach ($this->pictures[$name][$itemid] ?? [] as $file) {
                    $images[] = ['url' => $this->picture_url($file, $name, $itemid), 'name' => s($file->get_filename())];
                }
                return $images;
            case 'image':
                $file = $this->pictures[$name][$itemid][0] ?? null;
                if (!$file) {
                    return $this->stock_for_field($name, $itemid);
                }
                return $this->picture_url($file, $name, $itemid);
        }
        return '';
    }

    /**
     * A stock photo for a picture field that was left empty, where the site asks for stock photos. Only the blocks
     * whose picture is their content get one: a logo, a portrait or a block that changes its layout without a picture
     * stays as it is.
     *
     * @param string $name Name of the field.
     * @param int $itemid Number of the item, 0 for a field of the block.
     * @return string Address of the photo, or empty.
     */
    private function stock_for_field(string $name, int $itemid): string {
        $blocks = [
            'hero_1', 'hero_2', 'hero_5', 'hero_6', 'hero_7', 'hero_wave', 'shape_cards', 'slider_1', 'slider_2', 'slider_3',
            'slider_5', 'slider_1_v', 'slider_6', 'slider_7', 'slider_8', 'parallax', 'parallax_white', 'parallax_features',
            'parallax_counters', 'parallax_subscribe', 'parallax_subscribe_2', 'mosaic', 'featured_event', 'event_list',
            'event_list_2', 'featured_posts', 'steps', 'timeline',
        ];
        $block = preg_replace('/^(block_)?educa_/', '', $this->name());
        if (!in_array($name, ['image', 'file_slide'], true) || !in_array($block, $blocks, true) || !self::stock_enabled()) {
            return '';
        }
        return self::stock_picture((int) ($this->instance->id ?? 0) + $itemid, 9);
    }

    /**
     * Reads pictures, courses and categories of all fields and items together, not with queries for each of them.
     *
     * @param array $schema Description of the block.
     */
    private function preload(array $schema): void {
        $areas = [];
        $courseids = [];
        $categoryids = [];
        foreach (['block', 'item'] as $level) {
            foreach ($schema[$level] ?? [] as $name => $def) {
                if (in_array($def['type'], ['image', 'images'])) {
                    $areas[$name] = $name;
                }
                if (!in_array($def['type'], ['course', 'category', 'categories'])) {
                    continue;
                }
                $keys = [$name];
                if ($level === 'item') {
                    $keys = [];
                    for ($i = 1; $i <= $this->item_count(); $i++) {
                        $keys[] = $name . $i;
                    }
                }
                foreach ($keys as $key) {
                    $chosen = (array) ($this->config->$key ?? []);
                    if ($def['type'] === 'course') {
                        $courseids = array_merge($courseids, $chosen);
                    } else {
                        $categoryids = array_merge($categoryids, $chosen);
                    }
                }
            }
        }

        $this->pictures = [];
        if ($areas) {
            $contextid = $this->context->id;
            $component = $this->component();
            $sort = 'sortorder, filename';
            $files = get_file_storage()->get_area_files($contextid, $component, array_values($areas), false, $sort, false);
            foreach ($files as $file) {
                $this->pictures[$file->get_filearea()][$file->get_itemid()][] = $file;
            }
        }
        if ($this->drafts) {
            // A preview shows the pictures as they stand in the form: the draft areas of the person who edits.
            global $USER;
            $usercontextid = \context_user::instance($USER->id)->id;
            foreach ($this->image_fields() as [$name, $key, $itemid]) {
                if (!isset($this->drafts[$key])) {
                    continue;
                }
                $draftid = $this->drafts[$key];
                $files = get_file_storage()->get_area_files($usercontextid, 'user', 'draft', $draftid, 'filename', false);
                $this->pictures[$name][$itemid] = array_values($files);
            }
        }
        $this->chosencourses = self::load_courses($courseids);
        $categoryids = array_values(array_unique(array_filter(array_map('intval', $categoryids))));
        if ($categoryids) {
            // Fills the category cache of the request, which category_data() reads.
            \core_course_category::get_many($categoryids);
        }
    }

    /**
     * Course records, with the contexts of the courses and of their categories loaded in one query each.
     *
     * @param array $ids Course ids.
     * @return array Course records by id.
     */
    protected static function load_courses(array $ids): array {
        global $DB;

        $ids = array_unique(array_filter(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $contextfields = \context_helper::get_preload_record_columns_sql('ctx');
        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        $sql = "SELECT c.*, $contextfields
                  FROM {course} c
             LEFT JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = :level
                 WHERE c.id $insql";
        $courses = $DB->get_records_sql($sql, $params + ['level' => CONTEXT_COURSE]);
        $categoryids = [];
        foreach ($courses as $course) {
            \context_helper::preload_from_record($course);
            if ($course->category) {
                $categoryids[$course->category] = $course->category;
            }
        }
        if ($categoryids) {
            [$insql, $params] = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);
            $sql = "SELECT $contextfields
                      FROM {context} ctx
                     WHERE ctx.contextlevel = :level AND ctx.instanceid $insql";
            foreach ($DB->get_records_sql($sql, $params + ['level' => CONTEXT_COURSECAT]) as $record) {
                \context_helper::preload_from_record($record);
            }
        }
        return $courses;
    }

    /**
     * How much of some courses the current user has completed, read with one query for all courses.
     *
     * @param int[] $courseids Ids of the courses.
     * @return int[] Per cent by course id; a course without anything to complete is left out.
     */
    protected static function course_progress(array $courseids): array {
        global $CFG, $DB, $USER;

        if (!$courseids || empty($CFG->enablecompletion) || !isloggedin() || isguestuser()) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal(array_unique($courseids), SQL_PARAMS_NAMED);
        $sql = "SELECT c.id, COUNT(cm.id) AS total, MAX(cc.timecompleted) AS completed,
                       SUM(CASE WHEN cmc.completionstate IN (1, 2) THEN 1 ELSE 0 END) AS done
                  FROM {course} c
             LEFT JOIN {course_modules} cm ON cm.course = c.id AND cm.completion > 0 AND cm.visible = 1
                       AND cm.deletioninprogress = 0
             LEFT JOIN {course_modules_completion} cmc ON cmc.coursemoduleid = cm.id AND cmc.userid = :user1
             LEFT JOIN {course_completions} cc ON cc.course = c.id AND cc.userid = :user2
                 WHERE c.enablecompletion = 1 AND c.id $insql
              GROUP BY c.id";
        $progress = [];
        foreach ($DB->get_records_sql($sql, $params + ['user1' => $USER->id, 'user2' => $USER->id]) as $row) {
            if ($row->completed) {
                $progress[(int) $row->id] = 100;
            } else if ($row->total) {
                $progress[(int) $row->id] = (int) floor(100 * $row->done / $row->total);
            }
        }
        return $progress;
    }

    /**
     * Data for the template.
     *
     * @return array
     */
    protected function template_data(): array {
        $schema = $this->schema();
        $this->preload($schema);
        $data = [];
        $colours = [];
        foreach ($schema['block'] ?? [] as $name => $def) {
            $data[$name] = $this->value($def, $name, $name, 0);
            if ($def['type'] === 'colour' && $data[$name] !== '') {
                $colours[$name] = $data[$name];
            }
        }
        $items = [];
        for ($i = 1; $i <= $this->item_count(); $i++) {
            $item = ['number' => $i];
            $itemcolours = [];
            foreach ($schema['item'] ?? [] as $name => $def) {
                $item[$name] = $this->value($def, $name, $name . $i, $i);
                if ($def['type'] === 'colour' && $item[$name] !== '') {
                    $itemcolours[$name] = $item[$name];
                }
            }
            $item['ground'] = safe::ground(($item['color_bfbg'] ?? '') ?: ($item['color'] ?? ''));
            $item['inlinestyle'] = self::colour_style($itemcolours + self::hover_colours($item));
            if (empty($schema['count']) && !self::has_content($item)) {
                continue;
            }
            $items[] = $item;
        }
        $data['items'] = $items;
        $data['hasitems'] = !empty($items);
        $data['hasusers'] = !empty($data['users']);
        if (!empty($schema['block']['form']['form'])) {
            $data['form'] = $this->form_data();
            $data['hasform'] = !empty($data['form']);
        }
        if (!empty($schema['posts'])) {
            $data['posts'] = $this->blog_posts(
                (int) ($this->config->posts_number ?? $schema['posts']),
                $data['chosen_posts'] ?? [],
                (int) ($data['posts_age'] ?? 0)
            );
            $data['hasposts'] = !empty($data['posts']);
        }
        if (!empty($schema['events'])) {
            $data['events'] = $this->site_events(
                (int) ($this->config->events_number ?? $schema['events']),
                $data['chosen_events'] ?? []
            );
            $data['hasevents'] = !empty($data['events']);
            $data['structureddata'] = $this->structured_data($this->event_things($data['events']));
        }
        if (!empty($schema['news'])) {
            $data['news'] = $this->site_news((int) $schema['news']);
            $data['hasnews'] = !empty($data['news']);
        }
        if (!empty($schema['search'])) {
            $allowed = has_capability('moodle/search:query', \context_system::instance());
            $data['searchenabled'] = \core_search\manager::is_global_search_enabled() && $allowed;
        }
        $data['uniqid'] = \html_writer::random_id('educa');
        foreach ($schema['block'] ?? [] as $name => $def) {
            if (in_array($def['type'], ['images', 'editor'])) {
                $data['has' . $name] = !empty($data[$name]);
            }
        }
        $data['name'] = str_replace('_', '-', $this->component()) . '-' . $this->instance->id;
        $data['cssclass'] = spacing::css_class($this->config);
        $data['inlinestyle'] = trim(spacing::margin_style($this->config) . ' ' . self::colour_style($colours));
        $data['ground'] = safe::ground(($data['color_bg'] ?? '') ?: ($data['color_bfbg'] ?? ''));
        $gradient = [$data['color_gradient_start'] ?? '', $data['color_gradient_end'] ?? ''];
        if (!in_array('', $gradient) && safe::ground($gradient[0])['scheme'] === safe::ground($gradient[1])['scheme']) {
            $data['ground'] = ['strong' => true] + safe::ground($gradient[0]);
        }
        // On a white page such a title has a contrast below three.
        $data['lighttitle'] = !empty($data['color_title']) && safe::luminance($data['color_title']) > 0.3;
        $data['cardground'] = safe::ground($data['color_course_card'] ?? $data['color_panel_bg'] ?? '');
        return $data;
    }

    /**
     * The next visible site events of the calendar.
     *
     * @param int $limit Number of events, at most 12.
     * @param int[] $chosen Only these events, empty for all.
     * @return array
     */
    protected function site_events(int $limit, array $chosen = []): array {
        global $DB;

        $select = "eventtype = :type AND visible = 1 AND timestart + timeduration >= :now";
        $params = ['type' => 'site', 'now' => time()];
        if ($chosen) {
            [$insql, $ids] = $DB->get_in_or_equal($chosen, SQL_PARAMS_NAMED);
            $select .= " AND id $insql";
            $params += $ids;
        }
        $limit = max(1, min(12, $limit));
        $rows = $DB->get_records_select('event', $select, $params, 'timestart ASC', 'id, name, timestart', 0, $limit);
        $context = \context_system::instance();
        $events = [];
        foreach ($rows as $row) {
            $events[] = [
                'name' => format_string($row->name, true, ['context' => $context]),
                // The calendar has no page of a single event; like core, link to its day.
                'url' => (new \moodle_url(
                    '/calendar/view.php',
                    ['view' => 'day', 'time' => $row->timestart],
                    'event_' . $row->id
                ))->out(false),
                'stamp' => (int) $row->timestart,
                'date' => userdate($row->timestart, get_string('strftimedatetime', 'langconfig')),
                'day' => userdate($row->timestart, '%d'),
                'month' => userdate($row->timestart, '%b'),
            ];
        }
        return $events;
    }

    /**
     * The latest discussions of the site news forum the current user may read.
     *
     * @param int $limit Number of discussions, at most 12.
     * @return array
     */
    protected function site_news(int $limit): array {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/forum/lib.php');
        $forum = forum_get_course_forum(SITEID, 'news');
        $cm = $forum ? get_coursemodule_from_instance('forum', $forum->id, SITEID) : null;
        if (!$cm || !get_fast_modinfo(SITEID)->get_cm($cm->id)->uservisible) {
            return [];
        }
        $context = \context_module::instance($cm->id);
        if (!has_capability('mod/forum:viewdiscussion', $context)) {
            return [];
        }
        $now = time();
        $sql = "SELECT d.id, d.name, d.timemodified, p.message, p.messageformat
                  FROM {forum_discussions} d
                  JOIN {forum_posts} p ON p.id = d.firstpost
                 WHERE d.forum = :forum AND d.timestart <= :now1 AND (d.timeend = 0 OR d.timeend > :now2)
              ORDER BY d.timemodified DESC";
        $params = ['forum' => $forum->id, 'now1' => $now, 'now2' => $now];
        $items = [];
        foreach ($DB->get_records_sql($sql, $params, 0, min(12, $limit)) as $row) {
            $message = format_text($row->message, $row->messageformat, ['context' => $context]);
            $items[] = [
                'subject' => format_string($row->name, true, ['context' => $context]),
                'summary' => shorten_text(html_to_text($message, 0, false), 160),
                'url' => (new \moodle_url('/mod/forum/discuss.php', ['d' => $row->id]))->out(false),
                'date' => userdate($row->timemodified, get_string('strftimedaydate', 'langconfig')),
            ];
        }
        return $items;
    }

    /**
     * The latest blog entries the current user may read.
     *
     * Only entries published to the whole site (to logged in users) or to the world are used.
     *
     * @param int $limit Number of entries, at most 12.
     * @param int[] $chosen Only these entries, empty for all.
     * @param int $maxage Only entries of the last so many days, 0 for any age. This holds for chosen entries too.
     * @return array
     */
    protected function blog_posts(int $limit, array $chosen = [], int $maxage = 0): array {
        global $CFG, $DB;

        $systemcontext = \context_system::instance();
        if (empty($CFG->enableblogs) || !has_capability('moodle/blog:view', $systemcontext)) {
            return [];
        }
        $states = isloggedin() && !isguestuser() ? ['site', 'public'] : ['public'];
        [$insql, $params] = $DB->get_in_or_equal($states, SQL_PARAMS_NAMED);
        $fields = 'id, subject, summary, summaryformat, created';
        $select = "module = 'blog' AND publishstate $insql";
        if ($chosen) {
            [$idsql, $ids] = $DB->get_in_or_equal($chosen, SQL_PARAMS_NAMED, 'id');
            $select .= " AND id $idsql";
            $params += $ids;
        }
        if ($maxage > 0) {
            $select .= ' AND created >= :since';
            $params['since'] = time() - $maxage * DAYSECS;
        }
        $rows = $DB->get_records_select('post', $select, $params, 'created DESC, id DESC', $fields, 0, max(1, min(12, $limit)));
        $images = self::blog_images(array_keys($rows));
        $posts = [];
        $stock = self::stock_enabled();
        foreach ($rows as $row) {
            $summary = format_text($row->summary, $row->summaryformat, ['context' => $systemcontext]);
            $posts[] = [
                'subject' => format_string($row->subject, true, ['context' => $systemcontext]),
                'summary' => shorten_text(html_to_text($summary, 0, false), 160),
                'url' => (new \moodle_url('/blog/index.php', ['entryid' => $row->id]))->out(false),
                'date' => userdate($row->created, get_string('strftimedaydate', 'langconfig')),
                'image' => $images[$row->id] ?? ($stock ? self::stock_picture((int) $row->id, 6) : ''),
            ];
        }
        return $posts;
    }

    /**
     * The first picture attached to each blog entry, read with one query for all entries.
     *
     * @param int[] $ids Ids of the entries.
     * @return string[] Picture addresses by entry id.
     */
    private static function blog_images(array $ids): array {
        $contextid = \context_system::instance()->id;
        $files = $ids ? get_file_storage()->get_area_files($contextid, 'blog', 'attachment', $ids, 'itemid, filename', false) : [];
        $images = [];
        foreach ($files as $file) {
            $id = $file->get_itemid();
            if (!isset($images[$id]) && $file->is_valid_image()) {
                $path = $file->get_filepath();
                $url = \moodle_url::make_pluginfile_url($contextid, 'blog', 'attachment', $id, $path, $file->get_filename());
                $images[$id] = $url->out(false);
            }
        }
        return $images;
    }

    /**
     * Name, address and number of courses of a category the current user may see.
     *
     * @param int $id Category id.
     * @return array Empty when there is no such category or the user may not see it.
     */
    protected static function category_data(int $id): array {
        $category = $id > 0 ? \core_course_category::get($id, IGNORE_MISSING) : null;
        if (!$category) {
            return [];
        }
        return [
            'id' => (int) $category->id,
            'name' => $category->get_formatted_name(),
            'url' => (new \moodle_url('/course/index.php', ['categoryid' => $category->id]))->out(false),
            'count' => $category->get_courses_count(['recursive' => true]),
        ];
    }

    /**
     * No picture or the picture of the category: the choice of the blocks with category cards.
     *
     * @return array
     */
    protected function picture_options(): array {
        return [
            '' => get_string('field_picturenone', 'local_educacore'),
            'category' => get_string('field_picturecategory', 'local_educacore'),
            'stock' => get_string('field_picturestock', 'local_educacore'),
        ];
    }

    /**
     * A stock photo for each of some categories, for those that have no picture of their own. The photos are the
     * ones of this plugin (see demo/README.txt), and a category always gets the same one.
     *
     * @param int[] $ids Category ids.
     * @return string[] Address of the photo by category id.
     */
    public static function stock_pictures(array $ids): array {
        $pictures = [];
        foreach (array_filter(array_map('intval', $ids)) as $id) {
            $pictures[$id] = self::stock_picture($id);
        }
        return $pictures;
    }

    /**
     * One of the stock photos of this plugin (see demo/README.txt). The same number always gives the same photo.
     *
     * @param int $id Number of the thing the photo is for: a category, a course, a blog entry.
     * @param int $shift Moves the choice on, so that a course and a category with the same number differ.
     * @return string Address of the photo.
     */
    public static function stock_picture(int $id, int $shift = 0): string {
        $names = [
            'beakers', 'camera', 'campus', 'classroom', 'code', 'desk', 'drawing', 'facade', 'graduation', 'group',
            'library', 'meeting', 'pencil', 'reading', 'screens', 'shelves', 'stairs', 'statistics', 'typing', 'wireframes',
        ];
        $name = $names[(abs($id) + abs($shift)) % count($names)];
        return (new \moodle_url('/local/educacore/demo/' . $name . '.jpg'))->out(false);
    }

    /**
     * What a block says about its content to search engines and AI tools (schema.org), where the setting of the
     * Educa theme asks pages to describe themselves.
     *
     * @param array $things Things of schema.org, each with its type.
     * @return string A script for the page; empty without the setting or without things.
     */
    protected function structured_data(array $things): string {
        if (!$things || empty(get_config('theme_educa', 'pagemeta'))) {
            return '';
        }
        // The flags keep any text of the block from ending the script.
        $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => array_values($things)], $flags);
        return \html_writer::tag('script', $json, ['type' => 'application/ld+json']);
    }

    /**
     * Events as things of schema.org. An event needs a name and a start; one without either is left out.
     *
     * @param array $events Each with "name" (text or markup cleaned for the page) and "stamp" (time of the start), and
     *     optionally "url", "location", "description", "image" and "endstamp".
     * @return array
     */
    protected function event_things(array $events): array {
        $things = [];
        foreach ($events as $event) {
            $name = $this->plain_text((string) ($event['name'] ?? ''));
            $stamp = (int) ($event['stamp'] ?? 0);
            if ($name === '' || $stamp <= 0) {
                continue;
            }
            $thing = ['@type' => 'Event', 'name' => $name, 'startDate' => date('c', $stamp)];
            if (!empty($event['endstamp'])) {
                $thing['endDate'] = date('c', (int) $event['endstamp']);
            }
            foreach (['description', 'location'] as $key) {
                $text = is_string($event[$key] ?? null) ? $this->plain_text($event[$key]) : '';
                if ($text !== '') {
                    $thing[$key] = $key === 'location' ? ['@type' => 'Place', 'name' => $text] : $text;
                }
            }
            foreach (['url', 'image'] as $key) {
                if (!empty($event[$key])) {
                    $thing[$key] = (string) $event[$key];
                }
            }
            $things[] = $thing;
        }
        return $things;
    }

    /**
     * Plain text of a value that was cleaned for the page, for structured data.
     *
     * @param string $html Text or markup.
     * @return string
     */
    protected function plain_text(string $html): string {
        // Not html_to_text(): it writes bold words in capitals. Blocks of the text stay apart as words.
        $spaced = preg_replace('~<(/?(?:p|div|br|li|h[1-6]|tr|td)\b)~i', ' <$1', $html);
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($spaced), ENT_QUOTES)));
    }

    /**
     * Whether the site asks for a stock photo where a course or a blog entry has no picture of its own. The switch
     * is a setting of the Educa theme.
     *
     * @return bool
     */
    public static function stock_enabled(): bool {
        return !empty(get_config('theme_educa', 'stockphotos'));
    }

    /**
     * A picture for each of some categories: the first picture of its description, or else of one of its visible courses.
     *
     * Two queries read the pictures of all categories together. Moodle serves them, and only to people who may see
     * the category or the course.
     *
     * @param int[] $ids Category ids.
     * @return string[] Address of the picture by category id; a category without a picture is left out.
     */
    public static function category_pictures(array $ids): array {
        global $DB;

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (!$ids) {
            return [];
        }
        $pictures = [];
        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        $sql = "SELECT f.id, x.instanceid AS category, f.contextid, f.filepath, f.filename
                  FROM {context} x
                  JOIN {files} f ON f.contextid = x.id AND f.component = :component AND f.filearea = :area
                 WHERE x.contextlevel = :level AND x.instanceid $insql AND f.filename <> :folder
                       AND " . $DB->sql_like('f.mimetype', ':mime') . "
              ORDER BY f.filepath, f.filename";
        $params += ['component' => 'coursecat', 'area' => 'description', 'level' => CONTEXT_COURSECAT, 'folder' => '.',
            'mime' => 'image/%'];
        foreach ($DB->get_records_sql($sql, $params) as $file) {
            $url = \moodle_url::make_pluginfile_url(
                $file->contextid,
                'coursecat',
                'description',
                null,
                $file->filepath,
                $file->filename
            );
            $pictures[(int) $file->category] ??= $url->out(false);
        }
        $without = array_diff($ids, array_keys($pictures));
        if (!$without) {
            return $pictures;
        }
        [$insql, $params] = $DB->get_in_or_equal($without, SQL_PARAMS_NAMED);
        $sql = "SELECT f.id, c.category, f.contextid, f.filepath, f.filename
                  FROM {course} c
                  JOIN {context} x ON x.instanceid = c.id AND x.contextlevel = :level
                  JOIN {files} f ON f.contextid = x.id AND f.component = :component AND f.filearea = :area
                 WHERE c.visible = 1 AND c.category $insql AND f.filename <> :folder
                       AND " . $DB->sql_like('f.mimetype', ':mime') . "
              ORDER BY c.sortorder, f.sortorder, f.filename";
        $params += ['component' => 'course', 'area' => 'overviewfiles', 'level' => CONTEXT_COURSE, 'folder' => '.',
            'mime' => 'image/%'];
        foreach ($DB->get_records_sql($sql, $params) as $file) {
            $url = \moodle_url::make_pluginfile_url(
                $file->contextid,
                'course',
                'overviewfiles',
                null,
                $file->filepath,
                $file->filename
            );
            $pictures[(int) $file->category] ??= $url->out(false);
        }
        return $pictures;
    }

    /**
     * Name, picture and (when the viewer may open it) profile address of the chosen users.
     *
     * Deleted and suspended accounts are left out.
     *
     * @param array $ids User ids.
     * @return array
     */
    protected function user_cards(array $ids): array {
        global $DB;
        $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', $ids)))), 0, 24);
        if (!$ids) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
        // The user contexts are read along, for the pictures and the profile checks.
        $contextfields = \context_helper::get_preload_record_columns_sql('ctx');
        $sql = "SELECT u.*, $contextfields
                  FROM {user} u
             LEFT JOIN {context} ctx ON ctx.instanceid = u.id AND ctx.contextlevel = :level
                 WHERE u.id $insql AND u.deleted = 0 AND u.suspended = 0";
        $users = $DB->get_records_sql($sql, $params + ['level' => CONTEXT_USER]);
        $cards = [];
        foreach ($ids as $id) {
            if (empty($users[$id])) {
                continue;
            }
            $user = $users[$id];
            \context_helper::preload_from_record($user);
            $card = [
                'id' => (int) $user->id,
                'name' => fullname($user),
                'picture' => (new \user_picture($user))->get_url($this->page)->out(false),
            ];
            if (self::may_view_profile($user)) {
                $card['profileurl'] = (new \moodle_url('/user/profile.php', ['id' => $user->id]))->out(false);
            }
            $cards[] = $card;
        }
        return $cards;
    }

    /**
     * Whether the current user may open the profile of another user.
     *
     * Moodle 5.3 moved the check into the user class; older versions only have the function.
     *
     * @param \stdClass $user User record.
     * @return bool
     */
    private static function may_view_profile(\stdClass $user): bool {
        global $CFG;

        if (method_exists(\core\user::class, 'can_view_profile')) {
            return \core\user::can_view_profile($user);
        }
        require_once($CFG->dirroot . '/user/lib.php');
        return user_can_view_profile($user);
    }

    /**
     * Whether any field of an item has a value.
     *
     * @param array $item Item data.
     * @return bool
     */
    protected static function has_content(array $item): bool {
        unset($item['number'], $item['inlinestyle']);
        return !empty(array_filter($item));
    }

    /**
     * Colours as CSS custom properties, for example --educa-color-bg.
     *
     * @param array $colours Field name => validated colour.
     * @return string
     */
    protected static function colour_style(array $colours): string {
        $css = '';
        foreach ($colours as $name => $colour) {
            $css .= '--educa-' . str_replace('_', '-', preg_replace('/[^a-z0-9_]/', '', strtolower($name))) . ': ' . $colour . '; ';
        }
        return trim($css);
    }

    /**
     * Text colours for a background chosen for the mouse over an entry, where the editor chose none.
     *
     * @param array $item Values of the entry.
     * @return array Field name => colour.
     */
    private static function hover_colours(array $item): array {
        $ground = safe::ground(($item['color_bfbg_hover'] ?? '') ?: ($item['color_hover'] ?? ''));
        if (!$ground) {
            return [];
        }
        $colours = [];
        foreach (['title', 'body', 'icon'] as $part) {
            if (empty($item["color_{$part}"]) && empty($item["color_{$part}_hover"])) {
                $colours["color_{$part}_hover"] = $ground['scheme'] === 'dark' ? '#ffffff' : '#000000';
            }
        }
        return $colours;
    }

    /**
     * Builds the block.
     *
     * @return \stdClass
     */
    public function get_content() {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }
        // A block that was never configured starts with example content for its editor; visitors see it once saved.
        $example = $this->page->user_is_editing() && $this->use_sample();
        $data = $this->template_data();
        $this->content = new \stdClass();
        $this->content->footer = '';
        // Without the trim an empty block would count as filled and leave an empty frame on the page.
        $this->content->text = trim($OUTPUT->render_from_template($this->component() . '/content', $data));
        if ($this->content->text === '' && $this->page->user_is_editing()) {
            $this->content->text = \html_writer::div($this->empty_notice(), 'alert alert-info m-3');
            return $this->content;
        }
        if ($example) {
            $note = \html_writer::div(get_string('sample_note', 'local_educacore'), 'alert alert-info m-3 educa-sample-note');
            $this->content->text = $note . $this->content->text;
        }
        if ($this->content->text !== '' && $this->has_own_colours($data)) {
            // Colours are chosen while looking at the light mode, so the block keeps that mode on a dark page.
            // On a background of its own the block has the mode whose text can be read there.
            $attributes = ['data-bs-theme' => $data['ground']['scheme'] ?? 'light'];
            $classes = 'educa-own-colours';
            foreach (['ground' => 'educa-own-ground', 'cardground' => 'educa-own-cards'] as $part => $class) {
                if (!empty($data[$part])) {
                    $strong = $data[$part]['strong'] ? " {$class}--strong" : '';
                    $classes .= " {$class} {$class}--{$data[$part]['scheme']}{$strong}";
                }
            }
            $this->content->text = \html_writer::div($this->content->text, $classes, $attributes);
        }
        return $this->content;
    }

    /**
     * Gives a block that was never configured its example settings, for its editor, its settings form and its preview.
     * Nothing is stored: the example becomes the content of the block when its settings are saved.
     *
     * @return bool Whether the block now holds example settings.
     */
    public function use_sample(): bool {
        if (!empty($this->instance->configdata) || !empty((array) $this->config)) {
            return false;
        }
        // A block that says itself what is missing takes its content from the site.
        $notice = new \ReflectionMethod($this, 'empty_notice');
        if ($notice->getDeclaringClass()->getName() !== self::class) {
            return false;
        }
        $name = preg_replace('/^block_educa_/', '', $this->component());
        // A block with its own way to its courses, as the courses of the current user, keeps its choice empty.
        $courses = !method_exists($this, 'course_ids')
            || (new \ReflectionMethod($this, 'course_ids'))->getDeclaringClass()->getName() === courses_block::class;
        $sample = sample::config($this->schema(), $name, $this->max_items(), $courses);
        if (!$sample) {
            return false;
        }
        $this->config = $sample;
        return true;
    }

    /**
     * What an editor reads in place of a block that has nothing to show. A block that takes its content from the
     * site says what is missing there.
     *
     * @return string
     */
    protected function empty_notice(): string {
        return get_string('emptyblock', 'local_educacore');
    }

    /**
     * Whether the editor chose a colour for the block or for one of its entries.
     *
     * @param array $data Data of the template.
     * @return bool
     */
    private function has_own_colours(array $data): bool {
        $schema = $this->schema();
        foreach (['block' => [$data], 'item' => $data['items'] ?? []] as $part => $records) {
            foreach ($schema[$part] ?? [] as $name => $def) {
                if ($def['type'] === 'colour' && array_filter(array_column($records, $name))) {
                    return true;
                }
            }
        }
        return false;
    }
}
