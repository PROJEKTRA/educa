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

namespace block_educa_course_categories_4;

/**
 * Integration test of the Course categories 4 block.
 *
 * @package    block_educa_course_categories_4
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
        $record = $this->getDataGenerator()->create_block('educa_course_categories_4', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_course_categories_4', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<b>', $html);

        $empty = $this->getDataGenerator()->create_block('educa_course_categories_4');
        $this->assertIsString(block_instance('educa_course_categories_4', $empty, $page)->get_content()->text);
    }

    /**
     * With the setting, the card of an item shows the picture of its category; without it there is no picture.
     */
    public function test_picture_of_the_category(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $category = $generator->create_category(['name' => 'Design']);
        $bare = $generator->create_category(['name' => 'Health']);
        get_file_storage()->create_file_from_string([
            'contextid' => \context_coursecat::instance($category->id)->id,
            'component' => 'coursecat',
            'filearea' => 'description',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'design.png',
        ], $png);

        $page = new \moodle_page();
        $page->set_url('/');
        $config = ['category1' => $category->id, 'category2' => $bare->id, 'items' => '2'];
        $render = [];
        $choices = ['with' => ['picture' => 'category'], 'stock' => ['picture' => 'stock'], 'without' => []];
        foreach ($choices as $key => $more) {
            $record = $generator->create_block('educa_course_categories_4', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize((object) ($config + $more))),
            ]);
            $render[$key] = block_instance('educa_course_categories_4', $record, $page)->get_content()->text;
        }
        $this->assertSame(2, substr_count($render['with'], 'data-educa-item'));
        $this->assertSame(1, substr_count($render['with'], '<img class="educa-categories__picture"'));
        $this->assertStringContainsString('/coursecat/description/design.png', $render['with']);
        $this->assertSame(2, substr_count($render['stock'], '<img class="educa-categories__picture"'));
        $this->assertSame(1, substr_count($render['stock'], '/local/educacore/demo/'));
        $this->assertSame(2, substr_count($render['without'], 'data-educa-item'));
        $this->assertStringNotContainsString('<img', $render['without']);
    }
}
