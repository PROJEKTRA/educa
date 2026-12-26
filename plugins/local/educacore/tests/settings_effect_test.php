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
 * Every setting an Educa block offers must do something.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class settings_effect_test extends \advanced_testcase {
    /**
     * @var array Settings that act only in a situation this test does not set up: "block: setting" => reason.
     *            Keep it empty when possible.
     */
    private const EXCEPTIONS = [];

    /** @var string Colour of the tested setting. */
    private const COLOUR = '#123456';

    /** @var string Colour of all the other colour settings. */
    private const OTHERCOLOUR = '#654321';

    /** @var string A picture of one pixel; course pictures are only shown when they are real pictures. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    /** @var array Ids of the test data: courses, a course without enrolments, category, user and form. */
    private array $data = [];

    /**
     * Changing any setting of any block with a schema changes what the block shows.
     */
    public function test_every_setting_changes_the_output(): void {
        $this->resetAfterTest();
        $this->create_content();

        $problems = [];
        foreach (array_keys(\core_component::get_plugin_list('block')) as $name) {
            if (strpos($name, 'educa_') !== 0) {
                continue;
            }
            $block = $this->instance($name);
            if (!$block instanceof items_block) {
                continue;
            }
            $schema = $block->schema();
            $this->add_files($block);
            $css = $this->stylesheets($name);

            foreach ($this->contexts($schema) as [$selects, $bare]) {
                $config = $this->config($schema, $selects, $bare);
                if ($this->render($block, $config) !== $this->render($block, $config)) {
                    // Without a stable output every setting would seem to work.
                    $problems[] = "{$name}: the output differs between two renderings";
                    break;
                }
            }

            foreach ($this->settings($schema) as $setting => [$def, $keys, $field]) {
                if (isset(self::EXCEPTIONS["{$name}: {$setting}"])) {
                    continue;
                }
                if (!$this->has_effect($block, $schema, $def, $keys, $field, $css)) {
                    $problems[] = "{$name}: {$setting} changes nothing";
                }
            }
        }
        $this->assertSame('', implode("\n", $problems), count($problems) . ' problems found');
    }

    /**
     * A layout choice needs a rule that changes the layout: a class nobody styles changes nothing on the screen.
     */
    public function test_every_full_width_choice_has_a_style(): void {
        $checked = 0;
        foreach (array_keys(\core_component::get_plugin_list('block')) as $name) {
            $folder = \core_component::get_component_directory('block_' . $name);
            $code = file_get_contents("{$folder}/block_{$name}.php");
            if (strpos($name, 'educa_') !== 0 || strpos($code, '$this->style_options()') === false) {
                continue;
            }
            $styles = file_get_contents("{$folder}/styles.css");
            $this->assertStringContainsString('.educa-' . substr($name, 6) . '--wide ', $styles, $name);
            $checked++;
        }
        $this->assertSame(4, $checked);
    }

    /**
     * A course card has a named enrol button also when no text is typed for it.
     */
    public function test_enrol_button_without_a_text(): void {
        $this->resetAfterTest();
        $this->create_content();

        $block = $this->instance('educa_course_grid');
        $config = (object) ['courses' => [$this->data['courses'][0]], 'enrol_btn' => '1', 'enrol_btn_text' => ''];
        $this->assertStringContainsString(get_string('enrolme', 'core_enrol'), $this->render($block, $config));
    }

    /**
     * The settings of a schema: name => [definition, stored keys, field name].
     *
     * @param array $schema Schema of the block.
     * @return array
     */
    private function settings(array $schema): array {
        $settings = [];
        foreach ($schema['block'] ?? [] as $field => $def) {
            $settings[$field] = [$def, [$field], $field];
        }
        foreach ($schema['item'] ?? [] as $field => $def) {
            $keys = [];
            for ($i = 1; $i <= (int) $schema['max']; $i++) {
                $keys[] = $field . $i;
            }
            // Block and item fields may have the same name.
            $settings['item ' . $field] = [$def, $keys, $field];
        }
        if (!empty($schema['count'])) {
            $settings[$schema['count']] = [['type' => 'count'], [$schema['count']], $schema['count']];
        }
        return $settings;
    }

    /**
     * Situations a setting is tried in: all choices left alone, one choice made at a time, and at last no texts and pictures.
     *
     * Some settings need another one (the button text needs "enrol button: yes"), others only fill a gap
     * (the chosen user shows where no name and picture are typed in).
     *
     * @param array $schema Schema of the block.
     * @return array List of [stored key => chosen option, whether texts and pictures are left out].
     */
    private function contexts(array $schema): array {
        $contexts = [[[], false]];
        foreach ($this->settings($schema) as [$def, $keys]) {
            if ($def['type'] !== 'select') {
                continue;
            }
            foreach (array_keys($def['options'] ?? []) as $option) {
                $contexts[] = [array_fill_keys($keys, (string) $option), false];
            }
        }
        $contexts[] = [[], true];
        return $contexts;
    }

    /**
     * Whether a setting changes the output in at least one situation.
     *
     * @param items_block $block The block.
     * @param array $schema Its schema.
     * @param array $def Definition of the setting.
     * @param array $keys Stored keys of the setting.
     * @param string $field Field name; item keys end with the item number.
     * @param string $css Stylesheets that apply to the block.
     * @return bool
     */
    private function has_effect(
        items_block $block,
        array $schema,
        array $def,
        array $keys,
        string $field,
        string $css
    ): bool {
        foreach ($this->contexts($schema) as [$selects, $bare]) {
            if ($bare) {
                $this->delete_files($block, array_column($block->image_fields(), 1));
            }
            $differs = $this->differs($block, $this->config($schema, $selects, $bare), $def, $keys, $field, $css);
            $this->add_files($block);
            if ($differs) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether a setting changes the output in one situation.
     *
     * @param items_block $block The block.
     * @param \stdClass $config The other settings.
     * @param array $def Definition of the setting.
     * @param array $keys Stored keys of the setting.
     * @param string $field Field name.
     * @param string $css Stylesheets that apply to the block.
     * @return bool
     */
    private function differs(
        items_block $block,
        \stdClass $config,
        array $def,
        array $keys,
        string $field,
        string $css
    ): bool {
        if ($def['type'] === 'image' || $def['type'] === 'images') {
            $with = $this->render($block, $config);
            $this->delete_files($block, $keys);
            return $with !== $this->render($block, $config);
        }
        if ($def['type'] === 'colour') {
            foreach ($keys as $key) {
                $config->$key = self::COLOUR;
            }
            return $this->uses_colour($this->render($block, $config), $field, $css);
        }
        foreach ($keys as $key) {
            unset($config->$key);
        }
        $unset = $this->render($block, $config);
        foreach ($this->values($def, $keys[0]) as $value) {
            foreach ($keys as $key) {
                $config->$key = $value;
            }
            if ($this->render($block, $config) !== $unset) {
                return true;
            }
        }
        return false;
    }

    /**
     * Whether a colour reaches the page: every colour is written as a CSS property, which alone does nothing.
     *
     * @param string $html Block content with the colour set.
     * @param string $field Name of the colour field.
     * @param string $css Stylesheets that apply to the block.
     * @return bool
     */
    private function uses_colour(string $html, string $field, string $css): bool {
        $property = '--educa-' . str_replace('_', '-', $field);
        $declaration = $property . ': ' . self::COLOUR . ';';
        if (strpos(str_replace($declaration, '', $html), self::COLOUR) !== false) {
            return true;
        }
        $read = preg_match('/var\(\s*' . preg_quote($property, '/') . '\s*[,)]/', $css) === 1;
        return $read && strpos($html, $declaration) !== false;
    }

    /**
     * The values a setting is tried with.
     *
     * @param array $def Definition of the setting.
     * @param string $key Stored key.
     * @return array
     */
    private function values(array $def, string $key): array {
        if ($def['type'] === 'datetime') {
            // One date to come and one long past.
            return [4000000000, 1];
        }
        if ($def['type'] === 'select') {
            return array_map('strval', array_keys($def['options'] ?? []));
        }
        return [$def['type'] === 'count' ? '1' : $this->sample($def, $key)];
    }

    /**
     * Settings with every field filled, except the choices, which are only made as asked.
     *
     * @param array $schema Schema of the block.
     * @param array $selects Stored key => chosen option.
     * @param bool $bare Whether texts are left out.
     * @return \stdClass
     */
    private function config(array $schema, array $selects, bool $bare): \stdClass {
        // Choices are only made as asked, pictures are files and not settings.
        $skipped = ['select', 'image', 'images'];
        if ($bare) {
            $skipped = array_merge($skipped, ['text', 'textarea', 'editor']);
        }
        $config = [];
        foreach ($this->settings($schema) as [$def, $keys]) {
            foreach ($keys as $key) {
                if ($def['type'] === 'count') {
                    $config[$key] = (int) $schema['max'];
                } else if (!in_array($def['type'], $skipped)) {
                    $config[$key] = $this->sample($def, $key);
                }
            }
        }
        return (object) ($selects + $config);
    }

    /**
     * A value for one field, different for every field where that is possible.
     *
     * @param array $def Field definition.
     * @param string $key Stored key.
     * @return mixed
     */
    private function sample(array $def, string $key) {
        switch ($def['type']) {
            case 'text':
            case 'textarea':
                return 'Value of ' . $key;
            case 'editor':
                return ['text' => '<p>Paragraph of ' . $key . '</p>', 'format' => FORMAT_HTML];
            case 'url':
                return 'https://example.com/' . $key;
            case 'colour':
                return self::OTHERCOLOUR;
            case 'icon':
                return (string) array_key_first(safe::icons());
            case 'date':
            case 'datetime':
                // A notice is only shown until its date, everything else may lie in the past.
                return $key === 'show_until' ? 4000000000 : 1790000000;
            case 'decimal':
                return '4.5';
            case 'category':
                return $this->data['category'];
            case 'categories':
                return [$this->data['category']];
            case 'course':
                return $this->data['courses'][0];
            case 'courses':
                // Not all courses, so that a choice differs from the automatic lists.
                return [$this->data['courses'][0], $this->data['courses'][2]];
            case 'user':
                return $this->data['user'];
            case 'users':
                return [$this->data['user']];
            case 'events':
            case 'posts':
                // Two of three, so that both the choice and the number make a difference.
                return $this->data[$def['type']];
            case 'target':
                return '_blank';
        }
        return '';
    }

    /**
     * A new instance of the block on the site page.
     *
     * @param string $name Block name.
     * @return \block_base
     */
    private function instance(string $name): \block_base {
        $page = new \moodle_page();
        $page->set_url('/');
        // The enrol button is only offered to a user who is not enrolled; rating only to one who is.
        $courses = ['educa_course_details' => 'unenrolled', 'educa_course_rating' => 'courses'];
        if (isset($courses[$name])) {
            $ids = (array) $this->data[$courses[$name]];
            $page->set_course(get_course($ids[0]));
        }
        $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => \context_system::instance()->id]);
        return block_instance($name, $record, $page);
    }

    /**
     * The content of the block with the given settings, without the parts that are new on every rendering.
     *
     * @param \block_base $block The block.
     * @param \stdClass $config Settings.
     * @return string
     */
    private function render(\block_base $block, \stdClass $config): string {
        $block->config = clone $config;
        $block->content = null;
        $content = $block->get_content();
        return preg_replace('/educa[0-9a-f]{8,}/', 'educa', ($content->text ?? '') . ($content->footer ?? ''));
    }

    /**
     * The stylesheets of the block and of the theme. Other blocks may not be installed, so theirs do not count.
     *
     * @param string $name Block name.
     * @return string
     */
    private function stylesheets(string $name): string {
        $files = [
            \core_component::get_plugin_directory('block', $name) . '/styles.css',
            \core_component::get_plugin_directory('theme', 'educa') . '/scss/post.scss',
        ];
        $css = '';
        foreach ($files as $file) {
            $css .= is_readable($file) ? file_get_contents($file) : '';
        }
        return $css;
    }

    /**
     * Stores a picture in every image field that has none.
     *
     * @param items_block $block The block.
     */
    private function add_files(items_block $block): void {
        foreach ($block->image_fields() as [$area, , $itemid]) {
            $this->add_file($block->context->id, $block->component(), $area, $itemid);
        }
    }

    /**
     * Removes the pictures of the given image fields.
     *
     * @param items_block $block The block.
     * @param array $keys Stored keys of the fields.
     */
    private function delete_files(items_block $block, array $keys): void {
        foreach ($block->image_fields() as [$area, $key, $itemid]) {
            if (in_array($key, $keys)) {
                get_file_storage()->delete_area_files($block->context->id, $block->component(), $area, $itemid);
            }
        }
    }

    /**
     * Stores one picture, unless it is there already.
     *
     * @param int $contextid Context.
     * @param string $component Component.
     * @param string $area File area.
     * @param int $itemid Item number.
     */
    private function add_file(int $contextid, string $component, string $area, int $itemid): void {
        $storage = get_file_storage();
        if ($storage->file_exists($contextid, $component, $area, $itemid, '/', 'sample.png')) {
            return;
        }
        $storage->create_file_from_string([
            'contextid' => $contextid,
            'component' => $component,
            'filearea' => $area,
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => 'sample.png',
        ], base64_decode(self::PNG));
    }

    /**
     * The content that data blocks read: three rated courses with pictures, two of them paid, news, events,
     * a blog entry and a form.
     */
    private function create_content(): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/forum/lib.php');
        require_once($CFG->dirroot . '/calendar/lib.php');
        require_once($CFG->libdir . '/badgeslib.php');
        set_config('enablecompletion', 1);
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $admin = (int) get_admin()->id;
        $category = $generator->create_category(['name' => 'Sample category']);
        $generator->create_category(['name' => 'Sample subcategory', 'parent' => $category->id]);
        $this->data = [
            'category' => (int) $category->id,
            'user' => (int) $generator->create_user()->id,
            'courses' => [],
        ];

        foreach ([true, true, false] as $number => $paid) {
            $record = ['category' => $category->id, 'fullname' => 'Sample course ' . $number, 'enablecompletion' => 1];
            $courseid = (int) $generator->create_course($record)->id;
            $this->data['courses'][] = $courseid;
            $this->add_file(\context_course::instance($courseid)->id, 'course', 'overviewfiles', 0);
            $page = $generator->create_module('page', ['course' => $courseid, 'completion' => 1]);
            $generator->create_module('page', ['course' => $courseid, 'completion' => 1]);
            $DB->insert_record('course_modules_completion', (object) [
                'coursemoduleid' => $page->cmid,
                'userid' => $admin,
                'completionstate' => 1,
                'timemodified' => time(),
            ]);
            $generator->enrol_user($admin, $courseid);
            $generator->enrol_user($this->data['user'], $courseid, 'editingteacher');
            \block_educa_course_rating\rating::save($courseid, $admin, 4);
            $DB->insert_record('user_lastaccess', (object) [
                'userid' => $admin,
                'courseid' => $courseid,
                'timeaccess' => time() - $number,
            ]);
            $manual = ['courseid' => $courseid, 'enrol' => 'manual'];
            if ($paid) {
                $DB->set_field('enrol', 'cost', '25', $manual);
                $DB->set_field('enrol', 'currency', 'EUR', $manual);
            }
        }
        $record = ['category' => $category->id, 'fullname' => 'Sample course without enrolments'];
        $this->data['unenrolled'] = (int) $generator->create_course($record)->id;
        $DB->insert_record('course_completions', (object) [
            'userid' => $this->data['user'],
            'course' => $this->data['courses'][0],
            'timecompleted' => time(),
        ]);
        // Two courses of the category and one of another category start soon.
        $other = $generator->create_category(['name' => 'Another category']);
        foreach ([$category->id, $category->id, $other->id] as $number => $categoryid) {
            $generator->create_course([
                'category' => $categoryid,
                'fullname' => 'Coming course ' . $number,
                'startdate' => time() + (10 + $number) * DAYSECS,
            ]);
        }
        $badges = $generator->get_plugin_generator('core_badges');
        $badges->create_badge(['name' => 'Another badge']);
        $DB->insert_record('badge_issued', (object) [
            'badgeid' => $badges->create_badge(['name' => 'Earned badge'])->id,
            'userid' => $admin,
            'uniquehash' => 'sample',
            'dateissued' => time(),
            'visible' => 1,
        ]);
        $DB->insert_record('payments', (object) [
            'component' => 'enrol_fee',
            'paymentarea' => 'fee',
            'itemid' => $DB->get_field('enrol', 'id', ['courseid' => $this->data['courses'][0], 'enrol' => 'manual']),
            'userid' => $admin,
            'amount' => '25',
            'currency' => 'EUR',
            'accountid' => 1,
            'gateway' => 'paypal',
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        set_config('enableglobalsearch', 1);
        set_config('enableblogs', 1);
        $DB->insert_record('post', (object) [
            'module' => 'blog',
            'userid' => $admin,
            'subject' => 'Older entry',
            'summary' => '<p>Older entry text</p>',
            'summaryformat' => FORMAT_HTML,
            'publishstate' => 'site',
            'created' => time() - DAYSECS,
            'lastmodified' => time() - DAYSECS,
        ]);
        $DB->insert_record('post', (object) [
            'module' => 'blog',
            'userid' => $admin,
            'subject' => 'Sample entry',
            'summary' => '<p>Sample entry text</p>',
            'summaryformat' => FORMAT_HTML,
            'publishstate' => 'site',
            'created' => time(),
            'lastmodified' => time(),
        ]);
        $DB->insert_record('post', (object) [
            'module' => 'blog',
            'userid' => $admin,
            'subject' => 'Oldest entry',
            'summary' => '<p>Oldest entry text</p>',
            'summaryformat' => FORMAT_HTML,
            'publishstate' => 'site',
            // Older than a month, so that the limit of age makes a difference.
            'created' => time() - 45 * DAYSECS,
            'lastmodified' => time() - 45 * DAYSECS,
        ]);
        $posts = $DB->get_fieldset_select('post', 'id', "module = 'blog' AND subject <> ?", ['Sample entry']);
        $this->data['posts'] = array_map('intval', $posts);
        // Three of them, so that their number and a choice make a difference.
        $this->data['events'] = [];
        foreach ([1, 2, 3] as $day) {
            $event = \calendar_event::create((object) [
                'name' => 'Sample event ' . $day,
                'eventtype' => 'site',
                'courseid' => SITEID,
                'userid' => $admin,
                'timestart' => time() + $day * DAYSECS,
            ], false);
            if ($day > 1) {
                $this->data['events'][] = (int) $event->id;
            }
        }
        $forum = forum_get_course_forum(SITEID, 'news');
        $generator->get_plugin_generator('mod_forum')->create_discussion([
            'course' => SITEID,
            'forum' => $forum->id,
            'userid' => $admin,
            'name' => 'Sample news',
        ]);
        $definition = "text|fullname|Your name|required\nselect|topic|Topic|optional|One,Two";
        $this->data['form'] = \local_projektra_formbuilder\manager::create_form('Sample form', $definition);
    }
}
