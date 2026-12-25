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

/**
 * The preview of a block shows the settings of the form as they stand, and stores nothing.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\block\base
 * @covers     \local_educacore\block\items_block
 */
final class preview_test extends \advanced_testcase {
    /**
     * A block instance with stored settings.
     *
     * @param string $name Block name.
     * @param array $config Stored settings.
     * @return \block_base
     */
    private function instance(string $name, array $config): \block_base {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block($name, [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance($name, $record, $page);
    }

    /**
     * Texts, colours, lists and dates of the form are shown; the stored settings stay as they were.
     */
    public function test_values_of_the_form_are_shown_not_stored(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $block = $this->instance('educa_boxes', ['title' => 'Stored title', 'title1' => 'Stored box']);
        $before = $DB->get_field('block_instances', 'configdata', ['id' => $block->instance->id]);
        $block->preview([
            'title' => 'Typed title <script>alert(1)</script>',
            'color_bg' => '#123456',
            'items' => '2',
            'title1' => 'First typed box',
            'title2' => 'Second typed box',
            'bad key!' => 'left out',
        ]);
        $html = $block->get_content()->text;
        $this->assertStringContainsString('Typed title', $html);
        $this->assertStringContainsString('--educa-color-bg: #123456;', $html);
        $this->assertStringContainsString('Second typed box', $html);
        $this->assertStringNotContainsString('Stored', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertSame($before, $DB->get_field('block_instances', 'configdata', ['id' => $block->instance->id]));

        $soon = time() + 3 * DAYSECS;
        $date = ['enabled' => '1'] + array_combine(
            ['year', 'month', 'day', 'hour', 'minute'],
            explode('-', userdate($soon, '%Y-%m-%d-%H-%M'))
        );
        $block = $this->instance('educa_parallax_subscribe', ['title' => 'Stored']);
        $block->preview(['title' => 'Counting', 'date' => $date]);
        $this->assertStringContainsString('data-educa-countdown', $block->get_content()->text);
        $block = $this->instance('educa_parallax_subscribe', ['title' => 'Stored', 'date' => $soon]);
        $block->preview(['title' => 'Not counting', 'date' => ['year' => '2030', 'month' => '1', 'day' => '1']]);
        $this->assertStringNotContainsString('data-educa-countdown', $block->get_content()->text);

        $course = $this->getDataGenerator()->create_course(['fullname' => 'Chosen in the form']);
        $block = $this->instance('educa_course_grid', []);
        $block->preview(['title' => 'Courses', 'courses' => ['_qf__force_multiselect_submission', (string) $course->id]]);
        $this->assertStringContainsString('Chosen in the form', $block->get_content()->text);
    }

    /**
     * The text of an editor and a picture that waits in the draft area are shown.
     */
    public function test_editor_text_and_draft_pictures_are_shown(): void {
        global $USER;
        $this->resetAfterTest();
        $this->setAdminUser();

        $block = $this->instance('educa_about_1', ['title' => 'Stored']);
        $block->preview(['title' => 'About us', 'body' => ['text' => '<p>Typed <em>text</em></p>', 'format' => FORMAT_HTML]]);
        $html = $block->get_content()->text;
        $this->assertStringContainsString('About us', $html);
        $this->assertStringContainsString('Typed <em>text</em>', $html);

        $draftid = file_get_unused_draft_itemid();
        $block->preview(['title' => 'About us', 'image' => (string) $draftid]);
        $this->assertStringNotContainsString('<img', $block->get_content()->text);
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($USER->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $draftid,
            'filepath' => '/',
            'filename' => 'waiting.png',
        ], 'picture');
        $block = $this->instance('educa_about_1', ['title' => 'Stored']);
        $block->preview(['title' => 'About us', 'image' => (string) $draftid, 'imagealt' => 'Waiting']);
        $html = $block->get_content()->text;
        $this->assertStringContainsString('/draftfile.php/', $html);
        $this->assertStringContainsString('waiting.png', $html);

        $block = $this->instance('educa_contact_form', ['title' => 'Stored']);
        $block->preview(['title' => 'Contact', 'image' => (string) $draftid, 'imagealt' => 'A waiting picture']);
        $html = $block->get_content()->text;
        $this->assertStringContainsString('/draftfile.php/', $html);
        $this->assertStringContainsString('waiting.png', $html);
        $this->assertStringContainsString('alt="A waiting picture"', $html);
        $stored = get_file_storage()->get_area_files($block->context->id, 'block_educa_contact_form', 'image', 0, 'id', false);
        $this->assertCount(0, $stored);
    }
}
