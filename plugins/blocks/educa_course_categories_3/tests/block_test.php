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

namespace block_educa_course_categories_3;

/**
 * Integration test of the Course categories 3 block.
 *
 * @package    block_educa_course_categories_3
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Typed item text is shown and made safe, and an empty block survives.
     */
    public function test_item_text_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $category = $this->getDataGenerator()->create_category(['name' => 'Hello<b>x</b> category']);
        $config = (object) ['category1' => $category->id, 'items' => '1'];
        $record = $this->getDataGenerator()->create_block('educa_course_categories_3', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_course_categories_3', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<b>', $html);

        $empty = $this->getDataGenerator()->create_block('educa_course_categories_3');
        $this->assertIsString(block_instance('educa_course_categories_3', $empty, $page)->get_content()->text);
    }
}
