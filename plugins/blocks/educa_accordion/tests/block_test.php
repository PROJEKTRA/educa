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

namespace block_educa_accordion;

/**
 * Integration test of the Accordion block.
 *
 * @package    block_educa_accordion
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders an Accordion block with the given configuration.
     *
     * @param array $config Block configuration.
     * @return string
     */
    private function render_block(array $config): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_accordion', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_accordion', $record, $page)->get_content()->text;
    }

    /**
     * Only the chosen number of items is shown.
     */
    public function test_item_count(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = $this->render_block([
            'slidesnumber' => '2',
            'title1' => 'One', 'text1' => ['text' => '<p>a</p>', 'format' => FORMAT_HTML],
            'title2' => 'Two', 'text2' => ['text' => '<p>b</p>', 'format' => FORMAT_HTML],
            'title3' => 'Three', 'text3' => ['text' => '<p>c</p>', 'format' => FORMAT_HTML],
        ]);

        $this->assertSame(2, substr_count($html, '<details'));
        $this->assertStringContainsString('One', $html);
        $this->assertStringNotContainsString('Three', $html);
    }

    /**
     * A huge or negative count is limited and an empty block shows nothing.
     */
    public function test_count_is_limited(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $this->assertSame('', $this->render_block(['slidesnumber' => '-5']));
        $html = $this->render_block(['slidesnumber' => '99999']);
        $this->assertSame(\block_educa_accordion::MAXITEMS, substr_count($html, '<details'));
    }

    /**
     * Headings are made safe.
     */
    public function test_titles_are_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = $this->render_block(['slidesnumber' => '1', 'title1' => 'A<script>x</script>']);
        $this->assertStringNotContainsString('<script', $html);
    }
}
