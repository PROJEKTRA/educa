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

use local_educacore\block\people;

/**
 * Links of the blocks lead somewhere, and person fields offer people.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\block\people
 */
final class links_test extends \advanced_testcase {
    /**
     * An event links to its day in the calendar.
     */
    public function test_event_links_to_its_day(): void {
        global $CFG;
        require_once($CFG->dirroot . '/calendar/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $start = time() + DAYSECS;
        $details = ['name' => 'Open day', 'eventtype' => 'site', 'courseid' => SITEID, 'timestart' => $start];
        $event = \calendar_event::create((object) $details, false);

        $html = $this->content('educa_event_list');
        $this->assertStringContainsString("calendar/view.php?view=day&amp;time={$start}#event_{$event->id}", $html);
    }

    /**
     * The contact button never leads a visitor to a page that turns them away.
     */
    public function test_contact_button_follows_the_support_setting(): void {
        global $CFG;
        $this->resetAfterTest();
        $CFG->supportavailability = CONTACT_SUPPORT_AUTHENTICATED;

        $html = $this->content('educa_contact_form');
        $this->assertStringContainsString('/login/', $html);
        $this->assertStringNotContainsString('contactsitesupport', $html);

        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertStringContainsString('user/contactsitesupport.php', $this->content('educa_contact_form'));

        $CFG->supportavailability = CONTACT_SUPPORT_DISABLED;
        $this->assertStringNotContainsString('btn-primary', $this->content('educa_contact_form'));
    }

    /**
     * A teacher is offered the participants of the course, and never loses a saved person.
     */
    public function test_teacher_is_offered_the_participants(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $student = $generator->create_and_enrol($course, 'student');
        $saved = $generator->create_user();
        $stranger = $generator->create_user();
        $this->setUser($teacher);

        $choices = people::choices(\context_course::instance($course->id), [$saved->id]);
        $this->assertArrayHasKey($teacher->id, $choices);
        $this->assertArrayHasKey($student->id, $choices);
        $this->assertArrayHasKey($saved->id, $choices);
        $this->assertArrayNotHasKey($stranger->id, $choices);

        // Outside a course nobody else is listed.
        $outside = people::choices(\context_system::instance(), []);
        $this->assertSame([(int) $teacher->id], array_map('intval', array_keys($outside)));
    }

    /**
     * Courses rated alike keep one order, the newer one first, on every database.
     */
    public function test_equal_ratings_keep_one_order(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        foreach (['Older course', 'Newer course'] as $name) {
            $course = $generator->create_course(['fullname' => $name]);
            $rating = ['courseid' => $course->id, 'userid' => $generator->create_user()->id, 'rating' => 4];
            $DB->insert_record('block_educa_course_rating', (object) ($rating + ['timecreated' => 1, 'timemodified' => 1]));
        }

        $html = $this->content('educa_cf_rating');
        $this->assertStringContainsString('Older course', $html);
        $this->assertLessThan(strpos($html, 'Older course'), strpos($html, 'Newer course'));
    }

    /**
     * Content of a new instance of a block on the site page.
     *
     * @param string $name Block name.
     * @return string
     */
    private function content(string $name): string {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => \context_system::instance()->id]);
        $block = block_instance($name, $record, $page);
        $block->config = (object) ['title' => 'Title'];
        return $block->get_content()->text;
    }
}
