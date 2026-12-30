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

namespace block_educa_course_starts;

/**
 * Tests of the Course starts block.
 *
 * @package    block_educa_course_starts
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Loads the class of all blocks and logs in as administrator.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $this->resetAfterTest();
        $this->setAdminUser();
    }

    /**
     * Renders the block with the given configuration.
     *
     * @param array $config Block configuration.
     * @return string
     */
    private function render_block(array $config): string {
        $page = new \moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_course_starts', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_course_starts', $record, $page)->get_content()->text;
    }

    /**
     * Only visible courses that have not started yet are shown, the earliest first, also from sub-categories.
     */
    public function test_next_courses(): void {
        $generator = $this->getDataGenerator();
        $parent = $generator->create_category(['name' => 'Design']);
        $child = $generator->create_category(['name' => 'Web', 'parent' => $parent->id]);
        $other = $generator->create_category(['name' => 'Business']);
        $courses = [
            ['Later course', 20, $child->id, 1],
            ['Sooner course', 5, $parent->id, 1],
            ['Started course', -5, $parent->id, 1],
            ['Hidden course', 6, $parent->id, 0],
            ['Business course', 1, $other->id, 1],
        ];
        foreach ($courses as [$name, $days, $category, $visible]) {
            $generator->create_course([
                'fullname' => $name,
                'startdate' => time() + $days * DAYSECS,
                'category' => $category,
                'visible' => $visible,
            ]);
        }
        $this->setUser($generator->create_user());

        $html = $this->render_block([]);
        $this->assertMatchesRegularExpression('/Business course.*Sooner course.*Later course/s', $html);
        $this->assertStringNotContainsString('Started course', $html);
        $this->assertStringNotContainsString('Hidden course', $html);

        $html = $this->render_block(['categories' => [$parent->id]]);
        $this->assertMatchesRegularExpression('/Sooner course.*Later course/s', $html);
        $this->assertStringNotContainsString('Business course', $html);
        $this->assertSame(1, substr_count($this->render_block(['courses_number' => '1']), 'data-educa-item'));
    }

    /**
     * Without a course that starts in the future visitors see nothing, and the editor reads what is missing: a start
     * date, not a setting of the block.
     */
    public function test_editor_reads_what_is_missing(): void {
        global $USER;

        $generator = $this->getDataGenerator();
        $category = $generator->create_category(['name' => 'Design']);
        $generator->create_course(['fullname' => 'Started course', 'startdate' => time() - DAYSECS]);
        $this->assertSame('', $this->render_block(['title' => 'Starting soon']));

        $USER->editing = 1;
        $html = $this->render_block(['title' => 'Starting soon']);
        $this->assertStringContainsString(get_string('nostarts', 'block_educa_course_starts'), $html);
        $this->assertStringNotContainsString(get_string('emptyblock', 'local_educacore'), $html);
        $html = $this->render_block(['categories' => [$category->id]]);
        $this->assertStringContainsString(get_string('nostarts_categories', 'block_educa_course_starts'), $html);
    }
}
