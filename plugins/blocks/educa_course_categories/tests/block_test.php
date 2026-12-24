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

namespace block_educa_course_categories;

/**
 * Integration test of the Course categories block.
 *
 * @package    block_educa_course_categories
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Typed text is shown and made safe, and the block survives an empty configuration.
     */
    public function test_output_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['title' => 'Hello<script>x</script>'];
        $record = $this->getDataGenerator()->create_block('educa_course_categories', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_course_categories', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);

        $empty = $this->getDataGenerator()->create_block('educa_course_categories');
        $this->assertIsString(block_instance('educa_course_categories', $empty, $page)->get_content()->text);
    }

    /**
     * The number of courses says what it counts.
     */
    public function test_number_of_courses_has_a_label(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $category = $this->getDataGenerator()->create_category(['name' => 'Design']);
        $this->getDataGenerator()->create_course(['category' => $category->id]);
        $this->getDataGenerator()->create_course(['category' => $category->id]);
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_course_categories', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) ['categories' => [$category->id], 'body' => '1'])),
        ]);
        $html = block_instance('educa_course_categories', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Design', $html);
        $this->assertStringContainsString('Courses: 2', $html);
    }
}
