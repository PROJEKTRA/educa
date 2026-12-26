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

namespace block_educa_slider_1;

/**
 * Integration test of the Slider style 1 block.
 *
 * @package    block_educa_slider_1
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
        $record = $this->getDataGenerator()->create_block('educa_slider_1', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_slider_1', $record, $page)->get_content()->text;
    }

    /**
     * Only the chosen number of items is shown and typed values are made safe.
     */
    public function test_items_and_safety(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_slider_1/block_educa_slider_1.php');
        $schema = (new \block_educa_slider_1())->schema();
        $config = [
            'slide_title1' => 'First<script>x</script>',
            'slide_title2' => 'Second',
            'slide_title3' => 'Third',
            'slide_btn_url1' => 'javascript:alert(1)',
        ];
        if (!empty($schema['count'])) {
            $config[$schema['count']] = '2';
        }
        $html = $this->render_block($config);

        $expected = empty($schema['count']) ? 3 : 2;
        $this->assertSame($expected, substr_count($html, 'data-educa-item'));
        $this->assertStringContainsString('First', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }

    /**
     * An item count above the maximum is limited.
     */
    public function test_count_is_limited(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_slider_1/block_educa_slider_1.php');
        $schema = (new \block_educa_slider_1())->schema();
        if (empty($schema['count'])) {
            $this->assertGreaterThan(0, (new \block_educa_slider_1())->max_items());
            return;
        }
        $html = $this->render_block([$schema['count'] => '99999']);
        $this->assertSame((new \block_educa_slider_1())->max_items(), substr_count($html, 'data-educa-item'));
    }

    /**
     * Own texts for the arrows reach the row as safe attributes.
     */
    public function test_arrow_texts(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $html = $this->render_block(['slide_title1' => 'One', 'prev' => 'Back" onload="x', 'next' => 'Onward']);
        $this->assertStringContainsString('data-educa-next="Onward"', $html);
        $this->assertStringContainsString('data-educa-prev=', $html);
        $this->assertStringNotContainsString('" onload="x', $html);
    }
}
