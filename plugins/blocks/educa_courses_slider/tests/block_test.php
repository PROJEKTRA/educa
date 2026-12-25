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

namespace block_educa_courses_slider;

/**
 * Integration test of the Courses slider block.
 *
 * @package    block_educa_courses_slider
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders the block with the given configuration.
     *
     * @param array $config Block configuration.
     * @return string
     */
    private function render_block(array $config): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_courses_slider', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_courses_slider', $record, $page)->get_content()->text;
    }

    /**
     * Visible courses are shown with a safe name, hidden courses only to people who may see them.
     */
    public function test_courses_are_shown_to_those_who_may_see_them(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $visible = $generator->create_course(['fullname' => 'Open<script>x</script> course', 'shortname' => 'OPEN']);
        $hidden = $generator->create_course(['fullname' => 'Secret course', 'shortname' => 'SECRET', 'visible' => 0]);
        $config = ['courses' => [$visible->id, $hidden->id], 'price' => '1'];

        $student = $generator->create_user();
        $this->setUser($student);
        $html = $this->render_block($config);
        $this->assertStringContainsString('Open', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Secret course', $html);

        $this->setAdminUser();
        $html = $this->render_block($config);
        $this->assertStringContainsString('Secret course', $html);
    }

    /**
     * An empty configuration does not fail; without a choice the newest visible courses are shown.
     */
    public function test_empty_configuration(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->assertIsString($this->render_block([]));

        $generator = $this->getDataGenerator();
        $generator->create_course(['fullname' => 'Newest course']);
        $generator->create_course(['fullname' => 'Hidden course', 'visible' => 0]);
        $html = $this->render_block([]);
        $this->assertStringContainsString('Newest course', $html);
        $this->assertStringNotContainsString('Hidden course', $html);
    }

    /**
     * The time an entry stays and the choice not to start again reach the row; a time that is not offered does not.
     */
    public function test_speed_and_loop(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->getDataGenerator()->create_course();
        $html = $this->render_block(['autoplay' => '1', 'autoplay_speed' => '10', 'loop' => '0']);
        $this->assertStringContainsString('data-educa-speed="10"', $html);
        $this->assertStringContainsString('data-educa-noloop', $html);
        $html = $this->render_block(['autoplay' => '1', 'autoplay_speed' => '1" onload="x']);
        $this->assertStringNotContainsString('data-educa-speed', $html);
        $this->assertStringNotContainsString('data-educa-noloop', $html);
        $this->assertStringNotContainsString('onload', $html);
    }

    /**
     * The colour chosen in the settings reaches the block as a custom property; a value that is no colour does not.
     */
    public function test_own_colour(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $html = $this->render_block(['courses' => [$course->id], 'color_course_subtitle' => '#aa3300']);
        $this->assertStringContainsString('--educa-color-course-subtitle: #aa3300', $html);
        $html = $this->render_block(['courses' => [$course->id], 'color_course_subtitle' => 'red; x']);
        $this->assertStringNotContainsString('--educa-color-course-subtitle', $html);
    }
}
