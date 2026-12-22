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

namespace block_educa_course_overview;

/**
 * Integration test of the course_overview block.
 *
 * @package    block_educa_course_overview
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
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['description' => ['text' => 'Hello<script>x</script>', 'format' => FORMAT_HTML]];
        $record = $this->getDataGenerator()->create_block('educa_course_overview', [
            'parentcontextid' => \context_user::instance($user->id)->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_course_overview', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);

        $empty = $this->getDataGenerator()->create_block('educa_course_overview');
        $this->assertIsString(block_instance('educa_course_overview', $empty, $page)->get_content()->text);
    }
}
