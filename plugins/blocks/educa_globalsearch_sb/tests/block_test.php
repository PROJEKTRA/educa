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

namespace block_educa_globalsearch_sb;

/**
 * Integration test of the Global search (sb) block.
 *
 * @package    block_educa_globalsearch_sb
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
        $record = $this->getDataGenerator()->create_block('educa_globalsearch_sb', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_globalsearch_sb', $record, $page)->get_content()->text;
    }

    /**
     * The form appears only when global search is enabled, and it posts to the core search page.
     */
    public function test_form_needs_global_search(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_globalsearch_sb/block_educa_globalsearch_sb.php');

        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_globalsearch_sb', [
            'parentcontextid' => \context_system::instance()->id,
        ]);
        $html = block_instance('educa_globalsearch_sb', $record, $page)->get_content()->text;
        $enabled = \core_search\manager::is_global_search_enabled();
        $this->assertSame($enabled, str_contains($html, '/search/index.php'));
    }
}
