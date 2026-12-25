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

namespace block_educa_cf_paid;

/**
 * Integration test of the Course filter (paid) block.
 *
 * @package    block_educa_cf_paid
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
        $record = $this->getDataGenerator()->create_block('educa_cf_paid', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_cf_paid', $record, $page)->get_content()->text;
    }

    /**
     * Paid or free courses are chosen by their enrolment method price; hidden courses are never shown.
     */
    public function test_paid_and_free_courses_are_told_apart(): void {
        global $DB;
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $paid = $generator->create_course(['fullname' => 'Paid<script>x</script> course', 'shortname' => 'PAID']);
        $free = $generator->create_course(['fullname' => 'Free course', 'shortname' => 'FREE']);
        $hidden = $generator->create_course(['fullname' => 'Secret paid course', 'shortname' => 'SECRET', 'visible' => 0]);
        foreach ([$paid, $hidden] as $course) {
            $DB->set_field('enrol', 'cost', '10', ['courseid' => $course->id, 'enrol' => 'manual']);
            $DB->set_field('enrol', 'currency', 'EUR', ['courseid' => $course->id, 'enrol' => 'manual']);
        }
        $student = $generator->create_user();
        $this->setUser($student);

        $html = $this->render_block(['show' => 'paid', 'price' => '1']);
        $this->assertStringContainsString('Paid', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Free course', $html);
        $this->assertStringNotContainsString('Secret paid course', $html);

        $html = $this->render_block(['show' => 'free', 'price' => '1']);
        $this->assertStringContainsString('Free course', $html);
        $this->assertStringNotContainsString('Paid', $html);
        $this->assertStringNotContainsString('data-educa-finder', $html);

        // Both kinds together come with a filter by price; a hidden course is still not shown.
        $html = $this->render_block(['show' => 'both', 'price' => '1']);
        $this->assertStringContainsString('Free course', $html);
        $this->assertStringContainsString('Paid', $html);
        $this->assertStringNotContainsString('Secret paid course', $html);
        $this->assertStringContainsString('data-educa-finder', $html);
        $card = 'educa-finder__card" data-educa-category="' . $paid->category . '" data-educa-price="paid"';
        $this->assertSame(1, substr_count($html, $card));
        $this->assertSame(1, substr_count($html, 'data-educa-price="free" data-educa-rating'));

        // Without prices on the cards there is nothing to filter by.
        $html = $this->render_block(['show' => 'both', 'price' => '0']);
        $this->assertStringNotContainsString('data-educa-finder', $html);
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
