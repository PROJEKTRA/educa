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
use local_educacore\block\sample;

/**
 * A block that was never configured starts with example content for its editor.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\block\sample
 * @covers     \local_educacore\block\items_block
 */
final class sample_test extends \advanced_testcase {
    /**
     * A block instance on the front page.
     *
     * @param string $name Block name.
     * @param array|null $config Stored settings, null for a block that was never configured.
     * @param bool $editing Whether the user is editing the page.
     * @return \block_base
     */
    private function instance(string $name, ?array $config, bool $editing): \block_base {
        global $USER;
        $USER->editing = $editing ? 1 : 0;
        $page = new \moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block($name, [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => $config === null ? '' : base64_encode(serialize((object) $config)),
        ]);
        return block_instance($name, $record, $page);
    }

    /**
     * The editor sees the example and a note; a visitor does not see the example; nothing is stored.
     */
    public function test_a_new_block_shows_an_example_to_its_editor_only(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $block = $this->instance('educa_faqs', null, true);
        $html = $block->get_content()->text;
        $this->assertStringContainsString(get_string('sample_title_faq', 'local_educacore'), $html);
        $this->assertStringContainsString('How do I enrol in a course?', $html);
        $this->assertStringContainsString('educa-sample-note', $html);
        $this->assertSame('', (string) $DB->get_field('block_instances', 'configdata', ['id' => $block->instance->id]));

        $html = $this->instance('educa_faqs', null, false)->get_content()->text;
        $this->assertStringNotContainsString('How do I enrol in a course?', $html);
        $this->assertStringNotContainsString('educa-sample-note', $html);
    }

    /**
     * A block that was saved, even with nothing in it, keeps what its editor decided.
     */
    public function test_a_saved_block_gets_no_example(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $block = $this->instance('educa_faqs', [], true);
        $html = $block->get_content()->text;
        $this->assertStringNotContainsString('How do I enrol in a course?', $html);
        $this->assertStringNotContainsString('educa-sample-note', $html);

        $block = $this->instance('educa_faqs', ['title' => 'Own title', 'slidesnumber' => 1, 'faq_title1' => 'Own question'], true);
        $html = $block->get_content()->text;
        $this->assertStringContainsString('Own question', $html);
        $this->assertStringNotContainsString('educa-sample-note', $html);
        $this->assertStringNotContainsString('How do I enrol in a course?', $html);
    }

    /**
     * A block that shows courses, categories or people starts with those of the site.
     */
    public function test_a_block_with_content_of_the_site_starts_with_it(): void {
        global $USER;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $category = $generator->create_category(['name' => 'Example languages']);
        $hidden = $generator->create_course(['fullname' => 'Hidden course', 'visible' => 0]);
        $course = $generator->create_course(['fullname' => 'Example Spanish', 'category' => $category->id]);

        $block = $this->instance('educa_course_grid', null, true);
        $html = $block->get_content()->text;
        $this->assertStringContainsString('Example Spanish', $html);
        $this->assertStringNotContainsString('Hidden course', $html);
        $this->assertStringContainsString('educa-sample-note', $html);
        $this->assertContains((int) $course->id, $block->config->courses);
        $this->assertNotContains((int) $hidden->id, $block->config->courses);

        // A block that finds its courses itself keeps its choice empty, or it would show only those chosen.
        $block = $this->instance('educa_my_courses', null, false);
        $this->assertTrue($block->use_sample());
        $this->assertFalse(isset($block->config->courses));

        $block = $this->instance('educa_users', null, false);
        $this->assertTrue($block->use_sample());
        $this->assertSame([(int) $USER->id], $block->config->users);

        // A field for one person stays empty: saving must not set a person the editor did not choose.
        $block = $this->instance('educa_featured_teacher', null, false);
        $block->use_sample();
        $this->assertFalse(isset($block->config->user));

        $block = $this->instance('educa_course_categories_2', null, true);
        $this->assertStringContainsString('Example languages', $block->get_content()->text);
    }

    /**
     * The preview of a block that was never configured shows the example its settings form holds.
     */
    public function test_the_example_is_in_the_settings(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $block = $this->instance('educa_price_tables', null, false);
        $this->assertTrue($block->use_sample());
        $this->assertSame(get_string('sample_title_price', 'local_educacore'), $block->config->title);
        $this->assertSame(3, $block->config->slidesnumber);
        $this->assertFalse($block->use_sample());
    }

    /**
     * Every example names only settings its block has, in every block.
     */
    public function test_examples_fit_the_settings_of_their_blocks(): void {
        global $CFG;
        $this->resetAfterTest();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');

        $withexample = 0;
        foreach (\core_component::get_plugin_list('block') as $name => $dir) {
            if (strpos($name, 'educa_') !== 0) {
                continue;
            }
            $block = block_instance($name);
            if (!$block instanceof items_block) {
                continue;
            }
            $schema = $block->schema();
            $config = sample::config($schema, substr($name, 6), $block->max_items());
            if (!$config) {
                continue;
            }
            $withexample++;
            $known = array_keys($schema['block'] ?? []);
            if (!empty($schema['count'])) {
                $known[] = $schema['count'];
            }
            for ($i = 1; $i <= $block->max_items(); $i++) {
                foreach (array_keys($schema['item'] ?? []) as $field) {
                    $known[] = $field . $i;
                }
            }
            $this->assertSame([], array_values(array_diff(array_keys((array) $config), $known)), $name);
            foreach ((array) $config as $key => $value) {
                $this->assertNotSame('', is_array($value) ? (string) ($value['text'] ?? 'chosen') : (string) $value, "$name: $key");
            }
        }
        $this->assertGreaterThan(60, $withexample);
    }
}
