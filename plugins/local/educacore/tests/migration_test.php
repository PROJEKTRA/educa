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

use local_educacore\migration\edumy;

/**
 * Tests of the tool that turns the blocks of the Edumy theme into Educa blocks.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_educacore\migration\edumy
 */
final class migration_test extends \advanced_testcase {
    /**
     * A block of the other theme as it lies in the database, with one picture of its first item.
     *
     * @param string $name Block name.
     * @param array $config Its settings.
     * @param string $region Its region.
     * @return int Id of the block instance.
     */
    private function old_block(string $name, array $config, string $region = 'above-content'): int {
        global $DB;

        $id = $DB->insert_record('block_instances', (object) [
            'blockname' => $name,
            'parentcontextid' => \context_system::instance()->id,
            'showinsubcontexts' => 0,
            'requiredbytheme' => 0,
            'pagetypepattern' => 'site-index',
            'defaultregion' => $region,
            'defaultweight' => 3,
            'configdata' => base64_encode(serialize((object) $config)),
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
        get_file_storage()->create_file_from_string([
            'contextid' => \context_block::instance($id)->id,
            'component' => 'block_' . $name,
            'filearea' => 'image',
            'itemid' => 1,
            'filepath' => '/',
            'filename' => 'picture.txt',
        ], 'picture');
        return (int) $id;
    }

    /**
     * Names, colours, icons and the number of items are translated; what has no place is named.
     */
    public function test_settings_are_translated(): void {
        $schema = [
            'max' => 4,
            'count' => 'items',
            'block' => ['title' => ['type' => 'text'], 'color_bg' => ['type' => 'colour'], 'color_title' => ['type' => 'colour']],
            'item' => ['title' => ['type' => 'text'], 'icon' => ['type' => 'icon'], 'link' => ['type' => 'url']],
        ];
        $config = [
            'title' => 'Hello',
            'color_bg' => 'rgba(255, 0, 0, 0.5)',
            'color_title' => 'javascript:alert(1)',
            'feature_1_title' => 'First',
            'feature_2_title' => 'Second',
            'feature_2_url' => 'https://example.com/',
            'feature_1_icon' => 'flaticon-student-3',
            'feature_9_title' => 'Too far',
            'ccn_margin_top' => '20',
            'nowhere' => 'x',
        ];
        [$new, $notes] = edumy::convert('boxes', $config, $schema, 4);

        $this->assertSame('#ff000080', $new['color_bg']);
        $this->assertSame('', $new['color_title']);
        $this->assertSame('First', $new['title1']);
        $this->assertSame('Second', $new['title2']);
        $this->assertSame('https://example.com/', $new['link2']);
        $this->assertSame('graduation-cap', $new['icon1']);
        $this->assertArrayNotHasKey('title9', $new);
        $this->assertSame(2, $new['items']);
        $this->assertSame('20', $new['margin_top']);
        $this->assertSame('x', $new['nowhere']);
        $this->assertContains('color_title', $notes['colourlost']);
        $this->assertContains('color_bg', $notes['colourconverted']);

        // Choices that were numbers or class names.
        $style = ['block' => ['style' => ['type' => 'select']], 'item' => []];
        $this->assertSame('compact', edumy::convert('users', ['style' => '1'], $style, 0)[0]['style']);
        $this->assertSame('light', edumy::convert('parallax', ['style' => '0'], $style, 0)[0]['style']);
        $this->assertSame('', edumy::convert('parallax', ['style' => '1'], $style, 0)[0]['style']);
        $this->assertSame('teal', edumy::convert('programs', ['style2' => 'box4'], $style, 0)[0]['style2']);
        $this->assertSame('', edumy::convert('programs', ['style2' => 'x" onload="y'], $style, 0)[0]['style2']);

        // The gallery of the original stores the position of the choice, Educa the number of pictures side by side.
        $columns = ['block' => ['columns' => ['type' => 'select']], 'item' => []];
        $positions = ['0' => '1', '1' => '2', '2' => '3', '3' => '4', '4' => '6', '5' => '', 'x' => '', '' => ''];
        foreach ($positions as $position => $pictures) {
            $converted = edumy::convert('gallery', ['columns' => (string) $position], $columns, 0)[0];
            $this->assertSame($pictures, $converted['columns']);
        }

        // The counters of the original have their numbers at the start of the line or in the middle.
        $align = ['block' => ['align' => ['type' => 'select']], 'item' => []];
        $this->assertSame('center', edumy::convert('simple_counters', ['style' => '1'], $align, 0)[0]['align']);
        $this->assertSame('', edumy::convert('simple_counters', ['style' => '0'], $align, 0)[0]['align']);
        $this->assertArrayNotHasKey('style', edumy::convert('simple_counters', ['style' => '1'], $align, 0)[0]);

        // The featured event of the original always has the picture beside the text.
        $layout = ['block' => ['title' => ['type' => 'text'], 'layout' => ['type' => 'select']], 'item' => []];
        $this->assertSame('side', edumy::convert('featured_event', ['title' => 'Open day'], $layout, 0)[0]['layout']);
    }

    /**
     * A block in the left region of the original stays in the left region.
     */
    public function test_left_region_is_kept(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $id = $this->old_block('cocoon_boxes', ['title' => 'On the left'], 'left');
        edumy::migrate(true);
        $record = $DB->get_record('block_instances', ['id' => $id]);
        $this->assertSame('educa_boxes', $record->blockname);
        $this->assertSame('left', $record->defaultregion);
    }

    /**
     * Without the order to change, nothing changes; with it the block becomes an Educa block that shows its content.
     */
    public function test_blocks_are_changed_only_when_asked(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $config = ['title' => 'Carried<script>x</script> over', 'feature_1_title' => 'First box', 'color_bg' => 'rgb(10, 20, 30)'];
        // A region that Educa does not have: the block goes to the drawer.
        $id = $this->old_block('cocoon_boxes', $config, 'user-notif');
        $unknown = $this->old_block('cocoon_no_such_block', ['title' => 'Stays']);
        $before = $DB->get_record('block_instances', ['id' => $id]);

        $report = edumy::migrate(false);
        $this->assertCount(2, $report);
        $this->assertFalse($report[0]['done']);
        $this->assertSame('educa_boxes', $report[0]['to']);
        // The boxes of Educa have no picture, so the picture has no place and stays where it is.
        $this->assertSame(0, $report[0]['files']);
        $this->assertSame(1, $report[0]['filesunmatched']);
        $this->assertSame('no Educa block of this name', $report[1]['reason']);
        $this->assertEquals($before, $DB->get_record('block_instances', ['id' => $id]));

        $report = edumy::migrate(true);
        $this->assertTrue($report[0]['done']);
        $this->assertFalse($report[1]['done']);
        $record = $DB->get_record('block_instances', ['id' => $id]);
        $this->assertSame('educa_boxes', $record->blockname);
        $this->assertSame('side-pre', $record->defaultregion);
        $this->assertSame('3', (string) $record->defaultweight);
        $this->assertSame('cocoon_no_such_block', $DB->get_field('block_instances', 'blockname', ['id' => $unknown]));

        $context = \context_block::instance($id);
        $storage = get_file_storage();
        $this->assertTrue($storage->file_exists($context->id, 'block_cocoon_boxes', 'image', 1, '/', 'picture.txt'));

        $page = new \moodle_page();
        $page->set_url('/');
        $html = block_instance('educa_boxes', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Carried', $html);
        $this->assertStringContainsString('First box', $html);
        $this->assertStringContainsString('#0a141e', $html);
        $this->assertStringNotContainsString('<script', $html);

        // A second run finds nothing left of the first block.
        $this->assertCount(1, edumy::migrate(true));
    }
}
