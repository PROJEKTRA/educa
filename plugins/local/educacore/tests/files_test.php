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

use local_educacore\block\files;
use local_educacore\block\items_block;

/**
 * Every picture address a block writes must lead to the uploaded file.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\block\files
 */
final class files_test extends \advanced_testcase {
    /**
     * Pictures of the blocks with described settings, block-wide and per item.
     */
    public function test_pictures_of_every_block_are_found(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $checked = 0;
        foreach (array_keys(\core_component::get_plugin_list('block')) as $name) {
            if (strpos($name, 'educa_') !== 0) {
                continue;
            }
            $block = $this->instance($name);
            if (!$block instanceof items_block || !$block->image_fields()) {
                continue;
            }
            $schema = $block->schema();
            $config = ['title' => 'Sample'];
            foreach ($schema['item'] ?? [] as $field => $def) {
                for ($i = 1; $i <= 3 && in_array($def['type'], ['text', 'textarea']); $i++) {
                    $config[$field . $i] = 'Sample';
                }
            }
            if (!empty($schema['count'])) {
                $config[$schema['count']] = 3;
            }
            foreach ($block->image_fields() as [$area, , $itemid]) {
                $this->add_file($block, $area, $itemid);
            }
            $block->config = (object) $config;
            $html = $block->get_content()->text ?? '';
            $checked += $this->assert_all_found($name, $html);
        }
        $this->assertGreaterThan(20, $checked, 'Picture addresses were written and checked');
    }

    /**
     * Pictures uploaded into text fields and the picture of the blocks without described settings.
     */
    public function test_files_of_text_fields_are_found(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $text = ['text' => '<p><img src="@@PLUGINFILE@@/sample.png" alt="x"></p>', 'format' => FORMAT_HTML];

        foreach (['educa_about_1' => ['body', 0], 'educa_custom_html' => ['body', 0]] as $name => [$area, $itemid]) {
            $block = $this->instance($name);
            $this->add_file($block, $area, $itemid);
            if ($name === 'educa_about_1') {
                $this->add_file($block, 'content', 0);
            }
            $block->config = (object) ['title' => 'Sample', 'body' => $text];
            $found = $this->assert_all_found($name, $block->get_content()->text);
            $this->assertSame($name === 'educa_about_1' ? 2 : 1, $found, $name);
        }

        $block = $this->instance('educa_accordion');
        $this->add_file($block, 'content', 2);
        $block->config = (object) ['slidesnumber' => 2, 'title1' => 'One', 'title2' => 'Two', 'text2' => $text];
        $this->assertSame(1, $this->assert_all_found('educa_accordion', $block->get_content()->text));
    }

    /**
     * A new instance of a block on the site page.
     *
     * @param string $name Block name.
     * @return \block_base
     */
    private function instance(string $name): \block_base {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => \context_system::instance()->id]);
        return block_instance($name, $record, $page);
    }

    /**
     * Stores a picture in an area of a block.
     *
     * @param \block_base $block The block.
     * @param string $area File area.
     * @param int $itemid Item number.
     */
    private function add_file(\block_base $block, string $area, int $itemid): void {
        get_file_storage()->create_file_from_string([
            'contextid' => $block->context->id,
            'component' => 'block_' . $block->name(),
            'filearea' => $area,
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => 'sample.png',
        ], 'picture');
    }

    /**
     * Fails when an address of a block file in the HTML does not lead to a file.
     *
     * @param string $name Block name, for the message.
     * @param string $html Content of the block.
     * @return int Number of addresses checked.
     */
    private function assert_all_found(string $name, string $html): int {
        $pattern = '~pluginfile\.php/(\d+)/(block_educa_[a-z0-9_]+)/([a-z0-9_]+)/([^"\'()<>\s?&]+)~';
        preg_match_all($pattern, $html, $addresses, PREG_SET_ORDER);
        foreach ($addresses as [$address, $contextid, $component, $area, $rest]) {
            $args = array_map('rawurldecode', explode('/', $rest));
            $this->assertNotNull(files::find($component, (int) $contextid, $area, $args), "{$name}: {$address}");
        }
        return count($addresses);
    }
}
