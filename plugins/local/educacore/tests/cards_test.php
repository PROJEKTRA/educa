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
 * The facts on the course cards, the pictures of the blog entries, forms in blocks, colours and empty blocks.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\block\courses_block
 * @covers     \local_educacore\block\items_block
 * @covers     \local_educacore\safe
 */
final class cards_test extends \advanced_testcase {
    /** @var string A picture of one pixel. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    /**
     * Every card shows the values of its own course, and nothing for a course without them.
     */
    public function test_facts_belong_to_their_course(): void {
        global $DB;

        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $busy = $generator->create_course(['fullname' => 'Busy course']);
        $empty = $generator->create_course(['fullname' => 'Empty course']);
        $teacher = $generator->create_user(['firstname' => 'Tea', 'lastname' => 'Cher']);
        $generator->enrol_user($teacher->id, $busy->id, 'editingteacher');
        $students = [$generator->create_user(), $generator->create_user(), $generator->create_user()];
        foreach ($students as $student) {
            $generator->enrol_user($student->id, $busy->id, 'student');
        }
        // A suspended enrolment and a hidden activity do not count.
        $DB->set_field('user_enrolments', 'status', ENROL_USER_SUSPENDED, ['userid' => $students[2]->id]);
        $generator->create_module('page', ['course' => $busy->id]);
        $generator->create_module('page', ['course' => $busy->id]);
        $generator->create_module('page', ['course' => $busy->id, 'visible' => 0]);
        $generator->create_module('label', ['course' => $busy->id]);
        \block_educa_course_rating\rating::save($busy->id, $students[0]->id, 5);
        \block_educa_course_rating\rating::save($busy->id, $students[1]->id, 4);
        $this->setAdminUser();

        $cards = explode('<article', $this->render('educa_course_grid', ['courses' => [$busy->id, $empty->id]]));
        $this->assertCount(3, $cards);
        $this->assertStringContainsString('Busy course', $cards[1]);
        $this->assertStringContainsString('4.5 (2)', $cards[1]);
        $this->assertStringContainsString('Participants: 3', $cards[1]);
        $this->assertStringContainsString('Activities: 2', $cards[1]);
        $this->assertStringContainsString('Tea Cher', $cards[1]);
        $this->assertStringContainsString('Empty course', $cards[2]);
        $this->assertStringNotContainsString('educa-course__facts', $cards[2]);
        $this->assertStringNotContainsString('educa-course__teacher', $cards[2]);

        // A course without a picture gets a stock photo only where the site asks for stock photos, and never
        // where the block shows no pictures.
        $this->assertStringNotContainsString('/local/educacore/demo/', $cards[2]);
        set_config('stockphotos', 1, 'theme_educa');
        $stocked = $this->render('educa_course_grid', ['courses' => [$empty->id]]);
        $this->assertSame(1, substr_count($stocked, '/local/educacore/demo/'));
        $hidden = $this->render('educa_course_grid', ['courses' => [$empty->id], 'course_image' => '0']);
        $this->assertStringNotContainsString('/local/educacore/demo/', $hidden);
        set_config('stockphotos', 0, 'theme_educa');

        $off = array_fill_keys(['card_rating', 'card_participants', 'card_activities', 'card_teacher'], '0');
        $html = $this->render('educa_course_grid', ['courses' => [$busy->id]] + $off);
        $this->assertStringContainsString('Busy course', $html);
        $this->assertStringNotContainsString('educa-course__facts', $html);
        $this->assertStringNotContainsString('Tea Cher', $html);
    }

    /**
     * A block whose picture is its content shows a stock photo when the picture is left empty and the site asks for
     * stock photos. A block that changes its layout without a picture stays without one.
     */
    public function test_stock_photo_for_an_empty_picture_of_a_block(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $hero = ['title' => 'Welcome'];
        $this->assertStringNotContainsString('/local/educacore/demo/', $this->render('educa_hero_1', $hero));
        set_config('stockphotos', 1, 'theme_educa');
        $this->assertSame(1, substr_count($this->render('educa_hero_1', $hero), '/local/educacore/demo/'));
        $this->assertStringNotContainsString('/local/educacore/demo/', $this->render('educa_hero_4', $hero));
    }

    /**
     * Every stock photo that can be chosen is a file of the plugin and is named with its source.
     */
    public function test_stock_photos_exist(): void {
        global $CFG;

        $folder = $CFG->dirroot . '/local/educacore/demo/';
        $sources = file_get_contents($folder . 'README.txt');
        $names = [];
        for ($id = 0; $id < 60; $id++) {
            $names[basename(\local_educacore\block\items_block::stock_picture($id))] = true;
        }
        $this->assertCount(20, $names);
        foreach (array_keys($names) as $name) {
            $this->assertFileExists($folder . $name);
            $this->assertStringContainsString("\n" . $name . "\n    Author: ", $sources);
        }
    }

    /**
     * An entry shows its own picture, other attachments are not shown, and the number of entries can be chosen.
     */
    public function test_blog_entries_show_their_picture(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enableblogs', 1);
        $ids = [];
        foreach (['First', 'Second', 'Third'] as $i => $subject) {
            $ids[] = $DB->insert_record('post', (object) [
                'module' => 'blog',
                'userid' => get_admin()->id,
                'subject' => $subject,
                'summary' => '<p>Text</p>',
                'summaryformat' => FORMAT_HTML,
                'publishstate' => 'site',
                'created' => time() - $i,
                'lastmodified' => time(),
            ]);
        }
        $this->attach($ids[0], 'notes.txt', 'Only text');
        $this->attach($ids[1], 'photo.png', base64_decode(self::PNG));

        $posts = explode('<article', $this->render('educa_blog_recent', []));
        $this->assertCount(4, $posts);
        $this->assertStringNotContainsString('<img', $posts[1]);
        $this->assertStringContainsString("/blog/attachment/{$ids[1]}/photo.png", $posts[2]);
        $this->assertStringNotContainsString('<img', $posts[3]);
        $this->assertSame(2, substr_count($this->render('educa_blog_recent', ['posts_number' => '2']), '<article'));

        // With stock photos an entry without a picture gets one, and the entry with a picture keeps its own.
        set_config('stockphotos', 1, 'theme_educa');
        $stocked = explode('<article', $this->render('educa_blog_recent', []));
        $this->assertStringContainsString('/local/educacore/demo/', $stocked[1]);
        $this->assertStringContainsString("/blog/attachment/{$ids[1]}/photo.png", $stocked[2]);
        $this->assertStringNotContainsString('/local/educacore/demo/', $stocked[2]);
        $this->assertStringContainsString('/local/educacore/demo/', $stocked[3]);
        set_config('stockphotos', 0, 'theme_educa');

        // An old entry is left out when the block is limited to the last days, also when it is chosen by hand.
        $DB->set_field('post', 'created', time() - 40 * DAYSECS, ['id' => $ids[2]]);
        $this->assertSame(3, substr_count($this->render('educa_blog_recent', []), '<article'));
        $this->assertSame(2, substr_count($this->render('educa_blog_recent', ['posts_age' => '30']), '<article'));
        $this->assertSame(3, substr_count($this->render('educa_blog_recent', ['posts_age' => '90']), '<article'));
        $chosen = ['posts_age' => '90', 'chosen_posts' => [$ids[2]]];
        $this->assertSame(1, substr_count($this->render('educa_blog_recent', $chosen), '<article'));
        $chosen = ['posts_age' => '30', 'chosen_posts' => [$ids[2]]];
        $this->assertSame(0, substr_count($this->render('educa_blog_recent', $chosen), '<article'));
        $this->assertSame(3, substr_count($this->render('educa_blog_recent', ['posts_age' => '31']), '<article'));
    }

    /**
     * Chosen events and blog entries are shown alone, but never one the visitor may not see.
     */
    public function test_chosen_events_and_entries(): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/calendar/lib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enableblogs', 1);
        $events = [];
        $posts = [];
        foreach (['First', 'Second', 'Hidden'] as $i => $name) {
            $events[] = (int) \calendar_event::create((object) [
                'name' => $name . ' event',
                'eventtype' => 'site',
                'courseid' => SITEID,
                'userid' => get_admin()->id,
                'timestart' => time() + ($i + 1) * DAYSECS,
                'visible' => $name === 'Hidden' ? 0 : 1,
            ], false)->id;
            $posts[] = (int) $DB->insert_record('post', (object) [
                'module' => 'blog',
                'userid' => get_admin()->id,
                'subject' => $name . ' entry',
                'summary' => '<p>Text</p>',
                'summaryformat' => FORMAT_HTML,
                'publishstate' => $name === 'Hidden' ? 'draft' : 'site',
                'created' => time() - $i,
                'lastmodified' => time(),
            ]);
        }

        $cases = ['educa_event_list' => ['chosen_events', $events], 'educa_blog_recent' => ['chosen_posts', $posts]];
        foreach ($cases as $name => [$field, $ids]) {
            $html = $this->render($name, []);
            $this->assertStringContainsString('First', $html, $name);
            $this->assertStringContainsString('Second', $html, $name);

            $html = $this->render($name, [$field => [$ids[1], $ids[2]]]);
            $this->assertStringNotContainsString('First', $html, $name);
            $this->assertStringContainsString('Second', $html, $name);
            $this->assertStringNotContainsString('Hidden', $html, $name);
        }
    }

    /**
     * A block with a form shows it in place of its button, and the button again when the form is gone.
     */
    public function test_form_takes_the_place_of_the_button(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $form = \local_projektra_formbuilder\manager::create_form('Newsletter', 'email|mail|Your <b>mail</b>|1');
        $config = ['form' => (string) $form, 'button_text' => 'Join & learn', 'button_url' => 'https://example.com/join'];
        foreach (['subscribe', 'parallax_subscribe', 'parallax_subscribe_2', 'hero_4', 'contact_form'] as $name) {
            $html = $this->render('educa_' . $name, $config);
            $this->assertStringContainsString('name="f_mail"', $html, $name);
            $this->assertStringContainsString('name="sesskey"', $html, $name);
            $this->assertStringContainsString('educa-form__form--short', $html, $name);
            $this->assertStringContainsString('>Join &amp; learn</button>', $html, $name);
            $this->assertStringNotContainsString('https://example.com/join', $html, $name);
            $this->assertStringNotContainsString('<b>', $html, $name);
        }
        \local_projektra_formbuilder\manager::delete_form($form);
        $html = $this->render('educa_subscribe', $config);
        $this->assertStringNotContainsString('<form', $html);
        $this->assertStringContainsString('https://example.com/join', $html);
    }

    /**
     * Colours are taken in the usual notations; anything that could add another style is refused.
     */
    public function test_colour_notations(): void {
        foreach (['#fff', '#85ced1', '#85ced180', 'rgb(1, 20, 255)', 'rgba(1,20,255,0.45)', 'rgba(1, 2, 3, .5)'] as $colour) {
            $this->assertSame($colour, safe::colour($colour));
        }
        foreach (['red', 'rgb(1, 2, 300)', 'rgba(1, 2, 3)', 'rgb(1, 2, 3); position: fixed', 'url(x)', '#ffff'] as $colour) {
            $this->assertSame('', safe::colour($colour));
        }
    }

    /**
     * A block without content is empty for visitors, so that Moodle leaves it out, and explains itself to editors.
     */
    public function test_empty_block(): void {
        global $USER;

        $this->resetAfterTest();
        $this->setAdminUser();
        $this->assertSame('', $this->render('educa_blog_recent', []));
        $USER->editing = 1;
        $this->assertStringContainsString(get_string('emptyblock', 'local_educacore'), $this->render('educa_blog_recent', []));
    }

    /**
     * Attaches a file to a blog entry.
     *
     * @param int $postid Id of the entry.
     * @param string $name File name.
     * @param string $content File content.
     */
    private function attach(int $postid, string $name, string $content): void {
        get_file_storage()->create_file_from_string([
            'contextid' => \context_system::instance()->id,
            'component' => 'blog',
            'filearea' => 'attachment',
            'itemid' => $postid,
            'filepath' => '/',
            'filename' => $name,
        ], $content);
    }

    /**
     * The content of a new block with the given settings.
     *
     * @param string $name Block name.
     * @param array $config Settings.
     * @return string
     */
    private function render(string $name, array $config): string {
        $page = new \moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => \context_system::instance()->id]);
        $block = block_instance($name, $record, $page);
        $block->config = (object) $config;
        return $block->get_content()->text;
    }
}
