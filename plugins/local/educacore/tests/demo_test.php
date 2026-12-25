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

use local_educacore\demo\installer;

/**
 * The demo home pages: complete in both languages, made of settings the blocks know, and removable without a trace.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\demo\installer
 * @covers     \local_educacore\demo\page
 * @covers     \local_educacore\demo\academy
 * @covers     \local_educacore\demo\school
 * @covers     \local_educacore\demo\company
 * @covers     \local_educacore\demo\health
 */
final class demo_test extends \advanced_testcase {
    /**
     * Loads the class of all blocks and logs in as administrator.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->libdir . '/blocklib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
    }

    /**
     * The names of the pages.
     *
     * @return array
     */
    public static function pages(): array {
        return ['academy' => ['academy'], 'school' => ['school'], 'company' => ['company'], 'health' => ['health']];
    }

    /**
     * Every setting of a demo page exists in its block, every picture in the folder, and every text in both languages.
     *
     * @dataProvider pages
     * @param string $name Name of the page.
     */
    public function test_settings_and_texts(string $name): void {
        $class = installer::PAGES[$name];
        $english = (new $class('en', [1, 2, 3, 4]))->blocks();
        $bosnian = (new $class('bs', [1, 2, 3, 4]))->blocks();
        $this->assertSame(array_column($english, 0), array_column($bosnian, 0));
        $problems = [];
        foreach ($english as $i => [$block, $config]) {
            $this->assertSame(array_keys($config), array_keys($bosnian[$i][1]), $block);
            $instance = block_instance('educa_' . $block);
            $schema = $instance->schema();
            $types = array_column($schema['block'], 'type');
            $types = $types ? array_combine(array_keys($schema['block']), $types) : [];
            if (!empty($schema['count'])) {
                $types[$schema['count']] = 'count';
            }
            for ($n = 1; $n <= $instance->max_items(); $n++) {
                foreach ($schema['item'] ?? [] as $field => $def) {
                    $types[$field . $n] = $def['type'];
                }
            }
            foreach ($config as $key => $value) {
                if (!isset($types[$key])) {
                    $problems[] = "{$block}: there is no setting {$key}";
                    continue;
                }
                if ($types[$key] === 'image' && !is_readable(__DIR__ . '/../demo/' . $value)) {
                    $problems[] = "{$block}: there is no picture {$value}";
                }
                if ($types[$key] === 'icon' && !isset(safe::icons()[$value])) {
                    $problems[] = "{$block}: there is no icon {$value}";
                }
                $text = in_array($types[$key], ['text', 'textarea', 'editor']);
                // Numbers, prices, addresses and signs are the same in both languages.
                $words = $text && preg_match('/\p{L}{3}/u', is_array($value) ? strip_tags($value['text']) : $value);
                if ($words && strpos(is_array($value) ? '' : $value, '@') === false && $value === $bosnian[$i][1][$key]) {
                    $problems[] = "{$block}: {$key} is not translated";
                }
            }
        }
        $this->assertSame('', implode("\n", $problems));
    }

    /**
     * Every block of a demo page shows something on a site with courses, events and blog entries.
     *
     * @dataProvider pages
     * @param string $name Name of the page.
     */
    public function test_every_block_shows_something(string $name): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/calendar/lib.php');
        $generator = $this->getDataGenerator();
        $category = $generator->create_category(['name' => 'Sample category']);
        $course = $generator->create_course([
            'category' => $category->id,
            'fullname' => 'Sample course',
            'startdate' => time() + WEEKSECS,
        ]);
        $generator->create_module('page', ['course' => $course->id]);
        $generator->enrol_user(get_admin()->id, $course->id);
        $DB->insert_record('user_lastaccess', (object) [
            'userid' => get_admin()->id,
            'courseid' => $course->id,
            'timeaccess' => time(),
        ]);
        \calendar_event::create((object) [
            'name' => 'Sample event',
            'eventtype' => 'site',
            'courseid' => SITEID,
            'userid' => get_admin()->id,
            'timestart' => time() + DAYSECS,
        ], false);
        set_config('enableblogs', 1);
        $DB->insert_record('post', (object) [
            'module' => 'blog',
            'userid' => get_admin()->id,
            'subject' => 'Sample entry',
            'summary' => 'Text',
            'summaryformat' => FORMAT_HTML,
            'publishstate' => 'site',
            'created' => time(),
            'lastmodified' => time(),
        ]);

        $count = installer::install($name, 'en', true);
        $this->assertSame($name, installer::current());
        $records = $DB->get_records('block_instances', ['pagetypepattern' => 'site-index', 'defaultregion' => 'fullwidth-top']);
        $this->assertCount($count, $records);
        $this->assertGreaterThan(7, $count);
        $page = new \moodle_page();
        $page->set_url('/');
        foreach ($records as $record) {
            $html = block_instance($record->blockname, $record, $page)->get_content()->text;
            $this->assertStringContainsString('<section', $html, $record->blockname);
            $title = unserialize_object(base64_decode($record->configdata))->title ?? '';
            $this->assertStringContainsString(s($title), $html, $record->blockname);
        }
    }

    /**
     * A demo page replaces the one before, leaves the blocks of the site alone, and removing it puts the settings back.
     */
    public function test_nothing_is_left_behind(): void {
        global $CFG, $DB;

        $own = $this->getDataGenerator()->create_block('educa_hero_1', [
            'parentcontextid' => \context_system::instance()->id,
            'pagetypepattern' => 'site-index',
            'defaultregion' => 'fullwidth-top',
        ]);
        set_config('frontpage', '6');
        set_config('headerstyle', '9', 'theme_educa');
        unset_config('footercall', 'theme_educa');
        $blocks = $DB->count_records('block_instances');
        $files = $DB->count_records('files', ['component' => 'block_educa_slider_1']);

        $first = installer::install('academy', 'en', true);
        $this->assertSame($blocks + $first, $DB->count_records('block_instances'));
        $this->assertSame('', get_config('core', 'frontpage'));
        $this->assertSame('1', get_config('theme_educa', 'headerstyle'));
        $this->assertGreaterThan($files, $DB->count_records('files', ['component' => 'block_educa_slider_1']));

        $second = installer::install('company', 'bs', true);
        $this->assertSame($blocks + $second, $DB->count_records('block_instances'));
        $this->assertSame('12', get_config('theme_educa', 'headerstyle'));

        // A page with a colour and a font of its own takes both away again.
        set_config('brandcolor', '#123456', 'theme_educa');
        unset_config('headingfont', 'theme_educa');
        installer::install('health', 'en', true);
        $this->assertSame('#7a3b5d', get_config('theme_educa', 'brandcolor'));
        $this->assertSame('lora', get_config('theme_educa', 'headingfont'));

        installer::remove();
        $this->assertSame('#123456', get_config('theme_educa', 'brandcolor'));
        $this->assertFalse(get_config('theme_educa', 'headingfont'));
        $this->assertSame('', installer::current());
        $this->assertSame($blocks, $DB->count_records('block_instances'));
        $this->assertTrue($DB->record_exists('block_instances', ['id' => $own->id]));
        $this->assertSame($files, $DB->count_records('files', ['component' => 'block_educa_slider_1']));
        $this->assertSame('6', get_config('core', 'frontpage'));
        $this->assertSame('9', get_config('theme_educa', 'headerstyle'));
        $this->assertFalse(get_config('theme_educa', 'footercall'));

        // Without the choice the settings stay as they are; only a front page that is switched off has to be opened.
        set_config('enablemyhome', '0');
        installer::install('school', 'en', false);
        $this->assertSame('9', get_config('theme_educa', 'headerstyle'));
        $this->assertSame('1', get_config('core', 'enablemyhome'));
        installer::remove();
        $this->assertSame('0', get_config('core', 'enablemyhome'));
        $this->assertSame('9', get_config('theme_educa', 'headerstyle'));
    }

    /**
     * Only the known pages can be set up.
     */
    public function test_unknown_page(): void {
        $this->expectException(\invalid_parameter_exception::class);
        installer::install('../academy', 'en', true);
    }
}
