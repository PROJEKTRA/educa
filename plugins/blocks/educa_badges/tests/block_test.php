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

namespace block_educa_badges;

/**
 * Tests of the Badges block.
 *
 * @package    block_educa_badges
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
        $record = $this->getDataGenerator()->create_block('educa_badges', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_badges', $record, $page)->get_content()->text;
    }

    /**
     * Earned badges come first, drafts are left out, and the choice can be limited to one's own.
     */
    public function test_earned_badges(): void {
        global $CFG, $DB;

        require_once($CFG->libdir . '/badgeslib.php');
        $generator = $this->getDataGenerator()->get_plugin_generator('core_badges');
        $generator->create_badge(['name' => 'Another badge']);
        $earned = $generator->create_badge(['name' => 'Earned badge']);
        $generator->create_badge(['name' => 'Draft badge', 'status' => BADGE_STATUS_INACTIVE]);
        $user = $this->getDataGenerator()->create_user();
        $DB->insert_record('badge_issued', (object) [
            'badgeid' => $earned->id,
            'userid' => $user->id,
            'uniquehash' => 'abc123',
            'dateissued' => time(),
            'visible' => 1,
        ]);
        $this->setUser($user);

        $html = $this->render_block([]);
        $this->assertMatchesRegularExpression('/hash=abc123.*Earned badge.*Another badge/s', $html);
        $this->assertSame(1, substr_count($html, 'educa-badges__item--earned'));
        $this->assertStringNotContainsString('Draft badge', $html);
        $this->assertStringNotContainsString('Another badge', $this->render_block(['source' => '1']));
        set_config('enablebadges', 0);
        $this->assertSame('', $this->render_block([]));
    }
}
