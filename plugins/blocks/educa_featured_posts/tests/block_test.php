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

namespace block_educa_featured_posts;

/**
 * Integration test of the blog_recent_slider block.
 *
 * @package    block_educa_featured_posts
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Published entries are shown with a safe subject, drafts are not shown.
     */
    public function test_only_published_entries_are_shown(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $CFG->enableblogs = 1;
        $user = $this->getDataGenerator()->create_user();
        $base = [
            'module' => 'blog',
            'userid' => $user->id,
            'courseid' => 0,
            'summary' => 'Summary text',
            'summaryformat' => FORMAT_HTML,
            'created' => time(),
            'lastmodified' => time(),
        ];
        $DB->insert_record('post', (object) ($base + ['subject' => 'Open<script>x</script> entry', 'publishstate' => 'site']));
        $DB->insert_record('post', (object) ($base + ['subject' => 'Private draft', 'publishstate' => 'draft']));

        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_featured_posts', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) ['title' => 'News'])),
        ]);
        $html = block_instance('educa_featured_posts', $record, $page)->get_content()->text;

        $this->assertStringContainsString('Open', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('Private draft', $html);

        // A card written by hand stands beside the entries, and alone it is enough to show the block.
        $config = (object) ['title' => 'News', 'title2' => 'By hand<script>y</script>', 'link2' => 'https://example.com/'];
        $record = $this->getDataGenerator()->create_block('educa_featured_posts', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_featured_posts', $record, $page)->get_content()->text;
        $this->assertStringContainsString('By hand', $html);
        $this->assertStringContainsString('Open', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertSame(2, substr_count($html, '<article'));
        $DB->delete_records('post');
        $html = block_instance('educa_featured_posts', $record, $page)->get_content()->text;
        $this->assertSame(1, substr_count($html, '<article'));
    }
}
