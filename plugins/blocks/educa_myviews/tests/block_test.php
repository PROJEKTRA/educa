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

namespace block_educa_myviews;

/**
 * Integration test of the My profile views block.
 *
 * @package    block_educa_myviews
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
        $record = $this->getDataGenerator()->create_block('educa_myviews', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_myviews', $record, $page)->get_content()->text;
    }

    /**
     * Only views of the own profile in the last seven days are counted.
     */
    public function test_only_own_recent_views_are_counted(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_myviews/block_educa_myviews.php');
        $generator = $this->getDataGenerator();
        $me = $generator->create_user();
        $other = $generator->create_user();
        $base = [
            'eventname' => '\\core\\event\\user_profile_viewed',
            'component' => 'core',
            'action' => 'viewed',
            'target' => 'user_profile',
            'crud' => 'r',
            'edulevel' => 2,
            'contextid' => 1,
            'contextlevel' => 10,
            'contextinstanceid' => 0,
            'userid' => $other->id,
            'courseid' => 0,
            'anonymous' => 0,
            'timecreated' => time(),
            'origin' => 'web',
            'ip' => '127.0.0.1',
        ];
        $views = [
            [$me->id, time(), $other->id],
            [$me->id, time(), $me->id],
            [$me->id, time() - 30 * DAYSECS, $other->id],
            [$other->id, time(), $me->id],
        ];
        foreach ($views as [$related, $when, $viewer]) {
            $row = ['relateduserid' => $related, 'timecreated' => $when, 'userid' => $viewer];
            $DB->insert_record('logstore_standard_log', (object) ($row + $base), false);
        }

        $this->setUser($me);
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $generator->create_block('educa_myviews', [
            'parentcontextid' => \context_system::instance()->id,
        ]);
        $html = block_instance('educa_myviews', $record, $page)->get_content()->text;
        $this->assertSame(7, substr_count($html, 'data-educa-item'));
        $this->assertStringContainsString(': 1', $html);
    }
}
