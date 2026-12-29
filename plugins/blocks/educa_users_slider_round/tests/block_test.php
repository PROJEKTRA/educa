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

namespace block_educa_users_slider_round;

/**
 * Integration test of the Users Slider Round block.
 *
 * @package    block_educa_users_slider_round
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
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_users_slider_round/block_educa_users_slider_round.php');
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_users_slider_round', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_users_slider_round', $record, $page)->get_content()->text;
    }

    /**
     * Chosen users are shown with an escaped name; suspended and deleted accounts are not shown.
     */
    public function test_users_are_shown_safely(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $shown = $generator->create_user(['firstname' => 'Ana', 'lastname' => 'Vidic']);
        // The generator refuses tags in a name, so the unsafe name is written directly.
        $DB->set_field('user', 'firstname', 'Ana<script>x</script>', ['id' => $shown->id]);
        $suspended = $generator->create_user(['firstname' => 'Suspendovan', 'suspended' => 1]);
        $deleted = $generator->create_user(['firstname' => 'Obrisan']);
        delete_user($deleted);

        $html = $this->render_block(['users' => [$shown->id, $suspended->id, $deleted->id]]);

        $this->assertSame(1, substr_count($html, 'data-educa-item'));
        $this->assertStringContainsString('Vidic', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Suspendovan', $html);
    }

    /**
     * The number of views of a profile is shown only where the block asks for it.
     */
    public function test_profile_views(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $seen = $generator->create_user();
        $unseen = $generator->create_user();
        set_user_preference('theme_educa_profileviews', 7, $seen->id);

        $html = $this->render_block(['users' => [$seen->id, $unseen->id]]);
        $this->assertStringNotContainsString('educa-users__views', $html);

        $html = $this->render_block(['users' => [$seen->id, $unseen->id], 'profile_views' => '1']);
        $this->assertSame(2, substr_count($html, 'educa-users__views'));
        $this->assertStringContainsString('>7 profile views<', $html);
        $this->assertStringContainsString('>0 profile views<', $html);
    }

    /**
     * Without chosen users nothing is shown.
     */
    public function test_empty_configuration_shows_nothing(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->assertStringNotContainsString('data-educa-item', $this->render_block([]));
    }
}
