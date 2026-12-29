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

namespace block_educa_event_list;

/**
 * Integration test of the Event list block.
 *
 * @package    block_educa_event_list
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
        $record = $this->getDataGenerator()->create_block('educa_event_list', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_event_list', $record, $page)->get_content()->text;
    }

    /**
     * An upcoming site event is described as structured data only where the setting of the theme asks for it.
     */
    public function test_structured_data(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_event_list/block_educa_event_list.php');
        $start = time() + DAYSECS;
        $DB->insert_record('event', (object) [
            'name' => 'Open day & tour', 'description' => '', 'format' => 1, 'courseid' => 0, 'groupid' => 0, 'userid' => 2,
            'modulename' => '', 'instance' => 0, 'timeduration' => 0, 'visible' => 1, 'timemodified' => time(),
            'eventtype' => 'site', 'timestart' => $start,
        ]);
        $this->assertStringNotContainsString('ld+json', $this->render_block([]));

        set_config('pagemeta', 1, 'theme_educa');
        // One event written by hand with a date and one without: only the first can be described.
        $html = $this->render_block(['items' => '2', 'title1' => 'By hand', 'date1' => $start + DAYSECS, 'title2' => 'No date']);
        $data = json_decode(preg_replace('~^.*<script type="application/ld\+json">(.*)</script>.*$~s', '$1', $html), true);
        $this->assertSame('Event', $data['@graph'][0]['@type']);
        $this->assertSame('Open day & tour', $data['@graph'][0]['name']);
        $this->assertSame(date('c', $start), $data['@graph'][0]['startDate']);
        $this->assertSame(['Open day & tour', 'By hand'], array_column($data['@graph'], 'name'));
    }

    /**
     * Upcoming site events are shown with a safe name; past events and other event types are not.
     */
    public function test_only_upcoming_site_events_are_shown(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_event_list/block_educa_event_list.php');

        $base = [
            'description' => '',
            'format' => 1,
            'courseid' => 0,
            'groupid' => 0,
            'userid' => 2,
            'modulename' => '',
            'instance' => 0,
            'timeduration' => 0,
            'visible' => 1,
            'timemodified' => time(),
        ];
        $DB->insert_record('event', (object) ($base + [
            'name' => 'Hello<script>x</script> party',
            'eventtype' => 'site',
            'timestart' => time() + DAYSECS,
        ]));
        $DB->insert_record('event', (object) ($base + [
            'name' => 'Old party',
            'eventtype' => 'site',
            'timestart' => time() - 10 * DAYSECS,
        ]));
        $DB->insert_record('event', (object) ($base + [
            'name' => 'User event',
            'eventtype' => 'user',
            'timestart' => time() + DAYSECS,
        ]));

        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_event_list', [
            'parentcontextid' => \context_system::instance()->id,
        ]);
        $html = block_instance('educa_event_list', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Old party', $html);
        $this->assertStringNotContainsString('User event', $html);
    }

    /**
     * An event written by hand is shown without any event in the calendar, with its day, its colour and a safe title.
     */
    public function test_events_written_by_hand(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $config = (object) [
            'title1' => 'Open<script>x</script> day',
            'date1' => mktime(12, 0, 0, 3, 14, 2030),
            'link1' => 'https://example.com/',
            'color1' => '#aa3300',
            'color2' => 'red; x',
        ];
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_event_list', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_event_list', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Open', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringContainsString('<span>14</span>', $html);
        $this->assertStringContainsString('--educa-color: #aa3300', $html);
        $this->assertStringNotContainsString('red; x', $html);
        $this->assertSame(1, substr_count($html, 'educa-event-list__item'));
    }
}
