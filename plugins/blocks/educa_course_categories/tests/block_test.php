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

    /**
     * With the setting, a card shows the picture of its category, or else of one of its visible courses.
     */
    public function test_pictures_of_categories(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $generator = $this->getDataGenerator();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $own = $generator->create_category(['name' => 'Design']);
        $bycourse = $generator->create_category(['name' => 'Languages']);
        $bare = $generator->create_category(['name' => 'Health']);
        $hidden = $generator->create_course(['category' => $bycourse->id, 'visible' => 0]);
        $visible = $generator->create_course(['category' => $bycourse->id]);
        $inown = $generator->create_course(['category' => $own->id]);

        $storage = get_file_storage();
        $description = ['component' => 'coursecat', 'filearea' => 'description', 'itemid' => 0, 'filepath' => '/'];
        $cover = ['component' => 'course', 'filearea' => 'overviewfiles', 'itemid' => 0, 'filepath' => '/'];
        $files = [
            [$description, \context_coursecat::instance($own->id), 'design.png'],
            [$cover, \context_course::instance($hidden->id), 'hidden.png'],
            [$cover, \context_course::instance($visible->id), 'cover.png'],
            [$cover, \context_course::instance($inown->id), 'other.png'],
        ];
        foreach ($files as [$area, $context, $name]) {
            $storage->create_file_from_string($area + ['contextid' => $context->id, 'filename' => $name], $png);
        }

        $page = new \moodle_page();
        $page->set_url('/');
        $config = ['categories' => [$own->id, $bycourse->id, $bare->id], 'body' => '1'];
        $render = [];
        $choices = ['with' => ['picture' => 'category'], 'stock' => ['picture' => 'stock'], 'without' => [],
            'wrong' => ['picture' => 'x" onload="y']];
        foreach ($choices as $key => $more) {
            $record = $generator->create_block('educa_course_categories', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize((object) ($config + $more))),
            ]);
            $render[$key] = block_instance('educa_course_categories', $record, $page)->get_content()->text;
        }

        $this->assertSame(3, substr_count($render['with'], 'data-educa-item'));
        $this->assertSame(2, substr_count($render['with'], 'educa-categories__card educa-categories__card--picture'));
        $this->assertSame(2, substr_count($render['with'], '<img class="educa-categories__picture"'));
        $this->assertStringContainsString('/coursecat/description/design.png', $render['with']);
        $this->assertStringContainsString('/course/overviewfiles/cover.png', $render['with']);
        // A hidden course lends no picture, and the picture of the category comes before that of a course.
        $this->assertStringNotContainsString('hidden.png', $render['with']);
        $this->assertStringNotContainsString('other.png', $render['with']);

        // With stock photos the category without a picture gets one, and the others keep their own.
        $this->assertSame(3, substr_count($render['stock'], '<img class="educa-categories__picture"'));
        $this->assertSame(1, substr_count($render['stock'], '/local/educacore/demo/'));
        $this->assertStringContainsString('/coursecat/description/design.png', $render['stock']);
        $this->assertStringContainsString('/course/overviewfiles/cover.png', $render['stock']);
        $this->assertStringNotContainsString('/local/educacore/demo/', $render['with']);

        foreach (['without', 'wrong'] as $key) {
            $this->assertSame(3, substr_count($render[$key], 'data-educa-item'));
            $this->assertStringNotContainsString('<img', $render[$key]);
            $this->assertStringNotContainsString('educa-categories__card--picture', $render[$key]);
            $this->assertStringNotContainsString('onload', $render[$key]);
        }
    }
}
