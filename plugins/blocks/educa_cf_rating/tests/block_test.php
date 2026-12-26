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

namespace block_educa_cf_rating;

/**
 * Integration test of the Course filter (rating) block.
 *
 * @package    block_educa_cf_rating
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
        $record = $this->getDataGenerator()->create_block('educa_cf_rating', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_cf_rating', $record, $page)->get_content()->text;
    }

    /**
     * The best rated visible course comes first; unrated and hidden courses are not shown.
     */
    public function test_best_rated_courses_are_shown(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $good = $generator->create_course(['fullname' => 'Good<script>x</script> course', 'shortname' => 'GOOD']);
        $plain = $generator->create_course(['fullname' => 'Plain course', 'shortname' => 'PLAIN']);
        $hidden = $generator->create_course(['fullname' => 'Secret course', 'shortname' => 'SECRET', 'visible' => 0]);
        $generator->create_course(['fullname' => 'Unrated course', 'shortname' => 'NONE']);
        $user = $generator->create_user();
        \block_educa_course_rating\rating::save($good->id, $user->id, 5);
        \block_educa_course_rating\rating::save($plain->id, $user->id, 2);
        \block_educa_course_rating\rating::save($hidden->id, $user->id, 5);

        $this->setUser($generator->create_user());
        $html = $this->render_block(['price' => '1']);
        $this->assertStringContainsString('Good', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertLessThan(strpos($html, 'Plain course'), strpos($html, 'Good'));
        $this->assertStringNotContainsString('Secret course', $html);
        $this->assertStringNotContainsString('Unrated course', $html);
        $this->assertStringNotContainsString('data-educa-finder', $html);

        // With the filter the visitor can ask for four stars and more; every card carries its average.
        $html = $this->render_block(['price' => '1', 'filter' => '1']);
        $this->assertStringContainsString('data-educa-finder', $html);
        $this->assertStringContainsString('data-educa-rating="4"', $html);
        $this->assertSame(1, substr_count($html, 'data-educa-rating="5"'));
        $this->assertSame(1, substr_count($html, 'data-educa-rating="2"'));
    }

    /**
     * An empty configuration shows nothing and does not fail.
     */
    public function test_empty_configuration(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->assertIsString($this->render_block([]));
    }
}
