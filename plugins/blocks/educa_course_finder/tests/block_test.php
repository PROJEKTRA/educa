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

namespace block_educa_course_finder;

/**
 * Tests of the Course finder block.
 *
 * @package    block_educa_course_finder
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
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_course_finder', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_course_finder', $record, $page)->get_content()->text;
    }

    /**
     * Without a choice the visible courses are offered with their categories.
     */
    public function test_courses_and_categories(): void {
        $generator = $this->getDataGenerator();
        $design = $generator->create_category(['name' => 'Design']);
        $business = $generator->create_category(['name' => 'Business']);
        $first = $generator->create_course(['fullname' => 'First course', 'category' => $design->id]);
        $generator->create_course(['fullname' => 'Second course', 'category' => $business->id]);
        $generator->create_course(['fullname' => 'Hidden course', 'category' => $business->id, 'visible' => 0]);

        $html = $this->render_block([]);
        $this->assertSame(2, substr_count($html, 'class="educa-finder__card"'));
        $this->assertStringContainsString('data-educa-category="' . $design->id . '">Design</button>', $html);
        $this->assertStringContainsString('data-educa-category="' . $business->id . '">Business</button>', $html);
        $this->assertStringNotContainsString('Hidden course', $html);

        // One category alone needs no filter.
        $html = $this->render_block(['courses' => [$first->id]]);
        $this->assertStringNotContainsString('Second course', $html);
        $this->assertStringNotContainsString('</button>', $html);
    }

    /**
     * Price and rating are offered as filters only when they tell the courses apart.
     */
    public function test_price_and_rating(): void {
        global $DB;

        $generator = $this->getDataGenerator();
        $paid = $generator->create_course(['fullname' => 'Paid course']);
        $free = $generator->create_course(['fullname' => 'Free course']);
        $html = $this->render_block([]);
        $this->assertStringNotContainsString('</button>', $html);

        $manual = ['courseid' => $paid->id, 'enrol' => 'manual'];
        $DB->set_field('enrol', 'cost', '25', $manual);
        $DB->set_field('enrol', 'currency', 'EUR', $manual);
        \block_educa_course_rating\rating::save($free->id, get_admin()->id, 3);
        $html = $this->render_block([]);
        $this->assertStringContainsString('data-educa-price="paid" data-educa-rating=""', $html);
        $this->assertStringContainsString('data-educa-price="free" data-educa-rating="3"', $html);
        $this->assertStringContainsString('>With a price</button>', $html);
        $this->assertStringContainsString('>3 stars and more</button>', $html);
        $this->assertStringNotContainsString('>4 stars and more</button>', $html);

        // Facts the settings hide on the cards are no filters either.
        $html = $this->render_block(['price' => '0', 'card_rating' => '0']);
        $this->assertStringNotContainsString('</button>', $html);
    }
}
