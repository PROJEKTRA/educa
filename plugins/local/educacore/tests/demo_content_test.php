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

use local_educacore\demo\academy;
use local_educacore\demo\content;

/**
 * The sample content of a demo site: what is created, that nobody can log in with it, and that it goes away again.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\demo\content
 */
final class demo_content_test extends \advanced_testcase {
    /**
     * Logs in as administrator.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();
    }

    /**
     * Categories, courses with a picture and named sections, teachers and learners are created, once.
     */
    public function test_content_is_created_once(): void {
        global $DB;

        $this->assertFalse(content::exists());
        $numbers = content::install('en');
        $this->assertSame(['categories' => 4, 'courses' => 12, 'teachers' => 3, 'learners' => 6], $numbers);
        $this->assertTrue(content::exists());
        $like = $DB->sql_like('idnumber', '?');
        $mark = content::MARK . '%';
        $this->assertSame(4, $DB->count_records_select('course_categories', $like, [$mark]));
        $this->assertSame(9, $DB->count_records_select('user', $like . ' AND deleted = 0', [$mark]));

        $courses = $DB->get_records_select('course', $like, [$mark], 'idnumber');
        $this->assertCount(12, $courses);
        $files = get_file_storage();
        foreach ($courses as $course) {
            $context = \context_course::instance($course->id);
            $pictures = $files->get_area_files($context->id, 'course', 'overviewfiles', 0, 'id', false);
            $this->assertCount(1, $pictures, $course->shortname);
            $this->assertSame('Start here', $DB->get_field('course_sections', 'name', ['course' => $course->id, 'section' => 1]));
            $this->assertCount(1, get_enrolled_users($context, 'moodle/course:update'), $course->shortname);
            $this->assertCount(5, get_enrolled_users($context), $course->shortname);
        }
        $this->assertSame('Leading a small team', reset($courses)->fullname);

        // A second call adds nothing.
        $this->assertSame($numbers, content::install('en'));
        $this->assertSame(12, $DB->count_records_select('course', $like, [$mark]));
    }

    /**
     * The start page of the academy gives every sample category an icon that goes with its subject.
     */
    public function test_icons_go_with_the_categories(): void {
        global $DB;

        content::install('en');
        $like = $DB->sql_like('idnumber', '?');
        $categories = $DB->get_records_select_menu('course_categories', $like, [content::MARK . '%'], 'sortorder', 'id, name');
        $blocks = array_column((new academy('en', array_keys($categories)))->blocks(), 1, 0);
        $icons = [];
        for ($i = 1; $i <= 4; $i++) {
            $icons[$categories[$blocks['course_categories_3']['category' . $i]]] = $blocks['course_categories_3']['icon' . $i];
        }
        $expected = [
            'Business and management' => 'briefcase',
            'Digital skills' => 'code',
            'Languages and communication' => 'language',
            'Health and wellbeing' => 'heart-pulse',
        ];
        $this->assertSame($expected, $icons);
    }

    /**
     * The texts exist in Bosnian, and every picture named exists in the folder.
     */
    public function test_bosnian_texts_and_pictures(): void {
        global $CFG, $DB;

        content::install('bs');
        $like = $DB->sql_like('idnumber', '?');
        $courses = $DB->get_records_select('course', $like, [content::MARK . '%'], 'idnumber');
        $this->assertSame('Vođenje malog tima', reset($courses)->fullname);
        $first = ['course' => reset($courses)->id, 'section' => 1];
        $this->assertSame('Počnite ovdje', $DB->get_field('course_sections', 'name', $first));
        $this->assertTrue($DB->record_exists('course_categories', ['name' => 'Digitalne vještine']));
        foreach ($courses as $course) {
            $contextid = \context_course::instance($course->id)->id;
            foreach (get_file_storage()->get_area_files($contextid, 'course', 'overviewfiles') as $file) {
                if (!$file->is_directory()) {
                    $this->assertFileExists($CFG->dirroot . '/local/educacore/demo/' . $file->get_filename());
                }
            }
        }
    }

    /**
     * Nobody can log in as one of the sample people.
     */
    public function test_people_cannot_log_in(): void {
        global $DB;

        content::install('en');
        $users = $DB->get_records_select('user', $DB->sql_like('idnumber', '?'), [content::MARK . '%']);
        $this->assertCount(9, $users);
        // Moodle 5.3 writes the browser of a refused login into its log; a test has no browser.
        $_SERVER['HTTP_USER_AGENT'] = 'phpunit';
        foreach ($users as $user) {
            $this->assertSame('nologin', $user->auth);
            $this->assertStringEndsWith('@example.com', $user->email);
            $this->assertFalse(authenticate_user_login($user->username, 'not cached'), $user->username);
            $this->assertFalse(authenticate_user_login($user->username, ''), $user->username);
        }
    }

    /**
     * Removing takes everything away, but a category that got another course in the meantime stays with that course.
     */
    public function test_content_is_removed(): void {
        global $DB;

        content::install('en');
        $like = $DB->sql_like('idnumber', '?');
        $mark = content::MARK . '%';
        $kept = $DB->get_field('course_categories', 'id', ['idnumber' => content::MARK . 'cat2']);
        $own = $this->getDataGenerator()->create_course(['category' => $kept]);
        $person = $this->getDataGenerator()->create_user();

        content::remove();
        $this->assertFalse(content::exists());
        $this->assertSame(0, $DB->count_records_select('course', $like, [$mark]));
        $this->assertSame(0, $DB->count_records_select('user', $like . ' AND deleted = 0', [$mark]));
        $left = $DB->get_fieldset_select('course_categories', 'id', $like, [$mark]);
        $this->assertSame([(int) $kept], array_map('intval', $left));
        $this->assertTrue($DB->record_exists('course', ['id' => $own->id]));
        $this->assertTrue($DB->record_exists('user', ['id' => $person->id, 'deleted' => 0]));

        // Removing again does nothing, and the content can be set up again.
        content::remove();
        $this->assertSame(12, content::install('en')['courses']);
        $this->assertSame(4, $DB->count_records_select('course_categories', $like, [$mark]));
    }
}
