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

namespace block_educa_gallery;

/**
 * Integration test of the Gallery block.
 *
 * @package    block_educa_gallery
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Typed text is shown and made safe, and the block survives an empty configuration.
     */
    public function test_output_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['title' => 'Hello<script>x</script>'];
        $record = $this->getDataGenerator()->create_block('educa_gallery', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_gallery', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);

        $empty = $this->getDataGenerator()->create_block('educa_gallery');
        $this->assertIsString(block_instance('educa_gallery', $empty, $page)->get_content()->text);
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
        $record = $this->getDataGenerator()->create_block('educa_gallery', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_gallery', $record, $page)->get_content()->text;
    }

    /**
     * A chosen number of pictures side by side is a class of the grid; without a choice, or with one that is not
     * offered, the mosaic of the theme stays.
     */
    public function test_columns(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        foreach (['1', '2', '3', '4', '6'] as $columns) {
            $this->assertStringContainsString(
                'class="educa-gallery__pictures educa-gallery__pictures--' . $columns . '"',
                $this->render_block(['title' => 'Pictures', 'columns' => $columns])
            );
        }
        foreach ([[], ['columns' => ''], ['columns' => '5'], ['columns' => '3" onload="x']] as $config) {
            $html = $this->render_block(['title' => 'Pictures'] + $config);
            $this->assertStringContainsString('class="educa-gallery__pictures"', $html);
            $this->assertStringNotContainsString('educa-gallery__pictures--', $html);
            $this->assertStringNotContainsString('onload', $html);
        }
    }
}
