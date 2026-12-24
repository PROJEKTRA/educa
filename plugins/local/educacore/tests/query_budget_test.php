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

namespace local_educacore;

use local_educacore\block\items_block;

/**
 * Query budget of every Educa block: more courses, categories, users or entries must not pile up database queries.
 *
 * Every block is rendered with few and with many records, each time as in a new request, and only the difference of the
 * query counts is checked, so that the absolute numbers of a Moodle version or database do not matter.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class query_budget_test extends \advanced_testcase {
    /** @var int Records of each kind in the first measurement. */
    private const FEW = 1;

    /** @var int Records of each kind in the second measurement. */
    private const MANY = 12;

    /** @var int Queries a block may need more with many records, whatever their number. */
    private const SLACK = 2;

    /** @var string[] Blocks that show something only on the page of a course. */
    private const COURSEPAGE = ['educa_course_details', 'educa_course_rating'];

    /** @var int[] Ids of the courses. */
    private array $courses = [];

    /** @var int[] Ids of the top categories. */
    private array $categories = [];

    /** @var int[] Ids of the users shown by the user blocks. */
    private array $users = [];

    /** @var \stdClass The logged in user who looks at the blocks. */
    private \stdClass $viewer;

    /** @var int Teacher of all courses. */
    private int $teacher = 0;

    /** @var int Id of the first form. */
    private int $form = 0;

    /**
     * No block may need more queries for each further record than the budget of its kind.
     */
    public function test_queries_do_not_pile_up(): void {
        $this->resetAfterTest();
        $this->prepare_site();

        $few = $this->measure(self::FEW);
        $many = $this->measure(self::MANY);

        $problems = [];
        foreach ($many as $name => [$queries, $perrecord]) {
            $allowed = $perrecord * (self::MANY - self::FEW) + self::SLACK;
            if ($queries - $few[$name][0] > $allowed) {
                $problems[] = "{$name}: {$few[$name][0]} queries for " . self::FEW . " records, {$queries} for "
                    . self::MANY . ", allowed difference {$allowed}";
            }
        }
        $this->assertSame('', implode("\n", $problems), count($problems) . ' blocks over their query budget');
    }

    /**
     * Pictures and sub-categories read together still belong to their own item and parent.
     */
    public function test_records_read_together_keep_their_place(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        foreach (['Alpha', 'Beta'] as $name) {
            $parent = $generator->create_category(['name' => $name]);
            $generator->create_category(['name' => "Under {$name}", 'parent' => $parent->id]);
            $generator->create_category(['name' => "Hidden {$name}", 'parent' => $parent->id, 'visible' => 0]);
        }
        $this->setUser($generator->create_user());

        $slider = $this->instance('educa_slider_1');
        $this->add_file($slider, 'file_slide', 1, 'first.png');
        $this->add_file($slider, 'file_slide', 3, 'third.png');
        $schema = $slider->schema();
        $slider->config = (object) [$schema['count'] => 3, 'slide_title1' => 'One', 'slide_title2' => 'Two',
            'slide_title3' => 'Three'];
        $html = $slider->get_content()->text;
        $this->assertMatchesRegularExpression('~/file_slide/1/first\.png.*One.*Two.*/file_slide/3/third\.png.*Three~s', $html);
        $this->assertSame(2, substr_count($html, '.png'));

        $gallery = $this->instance('educa_gallery');
        $this->add_file($gallery, 'image', 0, 'b.png');
        $this->add_file($gallery, 'image', 0, 'a.png');
        $gallery->config = new \stdClass();
        $this->assertMatchesRegularExpression('~a\.png.*b\.png~s', $gallery->get_content()->text);

        $list = $this->instance('educa_course_list');
        $list->config = new \stdClass();
        $html = $list->get_content()->text;
        $this->assertMatchesRegularExpression('~>Alpha<.*>Under Alpha<.*>Beta<.*>Under Beta<~s', $html);
        $this->assertStringNotContainsString('Hidden', $html);
    }

    /**
     * Settings and users that stay the same in both measurements.
     */
    private function prepare_site(): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/forum/lib.php');
        require_once($CFG->dirroot . '/calendar/lib.php');
        set_config('enableblogs', 1);
        // Without active filters a formatted text costs the same on every Moodle version: the lookup of the filters.
        $DB->delete_records('filter_active');
        $this->viewer = $this->getDataGenerator()->create_user(['firstname' => 'Viewer', 'lastname' => 'Sample']);
        $this->teacher = (int) $this->getDataGenerator()->create_user()->id;
    }

    /**
     * Adds records until there are the given number of each kind.
     *
     * @param int $size Number of records.
     */
    private function grow(int $size): void {
        global $DB;

        $generator = $this->getDataGenerator();
        $admin = (int) get_admin()->id;
        $viewer = (int) $this->viewer->id;
        for ($i = count($this->courses) + 1; $i <= $size; $i++) {
            $category = $generator->create_category(['name' => "Category number {$i}"]);
            $generator->create_category(['name' => "Subcategory number {$i}", 'parent' => $category->id]);
            $this->categories[] = (int) $category->id;

            $course = (int) $generator->create_course([
                'fullname' => "Course number {$i}",
                'category' => $category->id,
                'summary' => '<p>Summary</p>',
                'startdate' => time() + $i * DAYSECS,
                'enablecompletion' => 1,
            ])->id;
            $this->courses[] = $course;
            $generator->enrol_user($viewer, $course, 'student');
            $generator->enrol_user($this->teacher, $course, 'editingteacher');
            $manual = ['courseid' => $course, 'enrol' => 'manual'];
            $DB->set_field('enrol', 'cost', '25', $manual);
            $DB->set_field('enrol', 'currency', 'EUR', $manual);
            $DB->insert_record('user_lastaccess', (object) ['userid' => $viewer, 'courseid' => $course, 'timeaccess' => time()]);
            $DB->insert_record('payments', (object) [
                'component' => 'enrol_fee',
                'paymentarea' => 'fee',
                'itemid' => $DB->get_field('enrol', 'id', $manual),
                'userid' => $viewer,
                'amount' => '25',
                'currency' => 'EUR',
                'accountid' => 1,
                'gateway' => 'paypal',
                'timecreated' => time(),
                'timemodified' => time(),
            ]);

            $user = (int) $generator->create_user(['firstname' => 'User', 'lastname' => "number {$i}"])->id;
            $this->users[] = $user;
            \block_educa_course_rating\rating::save($course, $viewer, 4);
            \block_educa_course_rating\rating::save($this->courses[0], $user, 5);
            $DB->insert_record('logstore_standard_log', (object) [
                'eventname' => '\\core\\event\\user_profile_viewed',
                'component' => 'core',
                'action' => 'viewed',
                'target' => 'user_profile',
                'crud' => 'r',
                'edulevel' => 0,
                'contextid' => \context_system::instance()->id,
                'contextlevel' => CONTEXT_SYSTEM,
                'contextinstanceid' => 0,
                'userid' => $user,
                'relateduserid' => $viewer,
                'timecreated' => time(),
            ]);

            $DB->insert_record('post', (object) [
                'module' => 'blog',
                'userid' => $admin,
                'subject' => "Entry number {$i}",
                'summary' => '<p>Text</p>',
                'summaryformat' => FORMAT_HTML,
                'publishstate' => 'site',
                'created' => time(),
                'lastmodified' => time(),
            ]);
            \calendar_event::create((object) [
                'name' => "Event number {$i}",
                'eventtype' => 'site',
                'courseid' => SITEID,
                'userid' => $admin,
                'timestart' => time() + DAYSECS + $i,
            ], false);
            $generator->get_plugin_generator('mod_forum')->create_discussion([
                'course' => SITEID,
                'forum' => forum_get_course_forum(SITEID, 'news')->id,
                'userid' => $admin,
                'name' => "News number {$i}",
            ]);
            $form = \local_projektra_formbuilder\manager::create_form("Form number {$i}", 'text|fullname|Your name|required');
            $this->form = $this->form ?: (int) $form;
        }
    }

    /**
     * Grows the data and counts the queries of every block with a schema.
     *
     * @param int $size Number of records of each kind.
     * @return array Block name => [queries, queries allowed for each further record].
     */
    private function measure(int $size): array {
        global $DB;

        $this->setAdminUser();
        $this->grow($size);
        $this->setUser($this->viewer);

        $results = [];
        foreach (array_keys(\core_component::get_plugin_list('block')) as $name) {
            if (strpos($name, 'educa_') !== 0) {
                continue;
            }
            $block = $this->instance($name);
            // Blocks without a schema show only their own settings.
            if (!$block instanceof items_block) {
                continue;
            }
            $this->add_pictures($block, $size);
            $block->config = $this->config($block, $size);

            // Strings, templates and what the new data made stale are read by a first rendering, which is not counted.
            $block->content = null;
            $block->get_content();
            $this->new_request();
            $block->content = null;
            $before = $DB->perf_get_queries();
            $html = $block->get_content()->text;
            $results[$name] = [$DB->perf_get_queries() - $before, $this->queries_per_record($block)];

            // A block that does not show the records would pass without having been measured.
            foreach ($this->expected_records($block, $size) as $word => $number) {
                preg_match_all('/\b' . $word . ' number (\d+)/', $html, $matches);
                $this->assertCount($number, array_unique($matches[1]), "{$name} with {$size} records: {$word}");
            }
        }
        return $results;
    }

    /**
     * Forgets what Moodle keeps during a request, so that a rendering reads it again like a new page view.
     */
    private function new_request(): void {
        \context_helper::reset_caches();
        \cache_helper::purge_by_event('changesincoursecat');
        \core_filters\filter_manager::reset_caches();
    }

    /**
     * Queries a block may need for each further record. What is left is done by Moodle once per record:
     * the overview files and filters of a course card, the course count of a category (two queries), the profile
     * check of a user (two queries). The course list counts a category and its sub-category.
     *
     * @param items_block $block The block.
     * @return int
     */
    private function queries_per_record(items_block $block): int {
        if ($block->name() === 'educa_course_list') {
            return 4;
        }
        return array_intersect($this->field_types($block), ['courses', 'categories', 'category', 'users']) ? 2 : 0;
    }

    /**
     * How many different records the block has to show.
     *
     * @param items_block $block The block.
     * @param int $size Number of records of each kind.
     * @return array First word of the record names => number.
     */
    private function expected_records(items_block $block, int $size): array {
        $schema = $block->schema();
        $types = $this->field_types($block);
        $peritem = min($size, $block->max_items());
        $expected = [];
        if (in_array('courses', $types) || $block->name() === 'educa_myorders') {
            $expected['Course'] = $size;
        }
        if (in_array('course', $types)) {
            $expected['Course'] = $peritem;
        }
        if (in_array('categories', $types) || $block->name() === 'educa_course_list') {
            $expected['Category'] = $size;
        }
        if (in_array('category', $types)) {
            $expected['Category'] = $peritem;
        }
        if ($block->name() === 'educa_course_list') {
            $expected['Subcategory'] = $size;
        }
        if (in_array('users', $types)) {
            $expected['User'] = $size;
        }
        if ($block->name() === 'educa_course_starts') {
            // The block shows four courses unless another number is chosen.
            $expected = ['Course' => min($size, 4), 'Category' => min($size, 4)];
        }
        foreach (['posts' => 'Entry', 'events' => 'Event', 'news' => 'News'] as $key => $word) {
            if (!empty($schema[$key])) {
                $expected[$word] = min($size, $schema[$key]);
            }
        }
        return $expected;
    }

    /**
     * The types of all fields of a block.
     *
     * @param items_block $block The block.
     * @return string[]
     */
    private function field_types(items_block $block): array {
        $schema = $block->schema();
        $fields = array_merge(array_values($schema['block'] ?? []), array_values($schema['item'] ?? []));
        return array_column($fields, 'type');
    }

    /**
     * A new instance of the block on the site page, or on the page of the first course.
     *
     * @param string $name Block name.
     * @return \block_base
     */
    private function instance(string $name): \block_base {
        $page = new \moodle_page();
        $page->set_url('/');
        if (in_array($name, self::COURSEPAGE) && $this->courses) {
            $page->set_course(get_course($this->courses[0]));
        }
        $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => \context_system::instance()->id]);
        return block_instance($name, $record, $page);
    }

    /**
     * Settings that show as many records as there are.
     *
     * @param items_block $block The block.
     * @param int $size Number of records of each kind.
     * @return \stdClass
     */
    private function config(items_block $block, int $size): \stdClass {
        $schema = $block->schema();
        $config = [];
        foreach ($schema['block'] ?? [] as $field => $def) {
            $config[$field] = $this->sample($def['type'], $size, 1);
        }
        $items = min($size, $block->max_items());
        foreach ($schema['item'] ?? [] as $field => $def) {
            for ($i = 1; $i <= $items; $i++) {
                $config[$field . $i] = $this->sample($def['type'], $size, $i);
            }
        }
        if (!empty($schema['count'])) {
            $config[$schema['count']] = $items;
        }
        if (isset($schema['block']['courses'])) {
            // The course summary and the button are hidden unless chosen.
            $config['description'] = '1';
            $config['enrol_btn'] = '1';
            $config['enrol_btn_text'] = 'Sample text';
        }
        if (isset($schema['block']['show_until'])) {
            // A notice is only shown until its date.
            $config['show_until'] = 4000000000;
        }
        if (isset($schema['block']['form'])) {
            $config['form'] = (string) $this->form;
        }
        // Settings left out keep their default.
        return (object) array_filter($config, fn($value) => $value !== null);
    }

    /**
     * A value for one field.
     *
     * @param string $type Field type.
     * @param int $size Number of records of each kind.
     * @param int $i Item number.
     * @return mixed Null for fields that keep their default.
     */
    private function sample(string $type, int $size, int $i) {
        switch ($type) {
            case 'text':
            case 'textarea':
                return 'Sample text';
            case 'editor':
                return ['text' => '<p>Sample paragraph</p>', 'format' => FORMAT_HTML];
            case 'url':
                return 'https://example.com/page';
            case 'colour':
                return '#123456';
            case 'icon':
                return (string) array_key_first(safe::icons());
            case 'date':
            case 'datetime':
                return 1790000000;
            case 'decimal':
                return '4.5';
            case 'category':
                return $this->categories[$i - 1];
            case 'categories':
                return array_slice($this->categories, 0, $size);
            case 'course':
                return $this->courses[$i - 1];
            case 'courses':
                return array_slice($this->courses, 0, $size);
            case 'user':
                return $this->teacher;
            case 'users':
                return array_slice($this->users, 0, $size);
        }
        return null;
    }

    /**
     * Pictures in the image fields: one for every item, and as many as there are records in a field for several.
     *
     * @param items_block $block The block.
     * @param int $size Number of records of each kind.
     */
    private function add_pictures(items_block $block, int $size): void {
        foreach ($block->image_fields() as [$area, , $itemid, $def]) {
            $number = $def['type'] === 'images' ? $size : 1;
            for ($i = 1; $i <= $number && $itemid <= $size; $i++) {
                $this->add_file($block, $area, $itemid, "picture{$i}.png");
            }
        }
    }

    /**
     * Stores one picture of a block.
     *
     * @param \block_base $block The block.
     * @param string $area File area.
     * @param int $itemid Item number.
     * @param string $filename File name.
     */
    private function add_file(\block_base $block, string $area, int $itemid, string $filename): void {
        get_file_storage()->create_file_from_string([
            'contextid' => $block->context->id,
            'component' => 'block_' . $block->name(),
            'filearea' => $area,
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => $filename,
        ], 'picture');
    }
}
