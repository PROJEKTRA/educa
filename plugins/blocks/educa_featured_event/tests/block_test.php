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

namespace block_educa_featured_event;

/**
 * Integration test of the featured_event block.
 *
 * @package    block_educa_featured_event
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
        $record = $this->getDataGenerator()->create_block('educa_featured_event', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_featured_event', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);

        $empty = $this->getDataGenerator()->create_block('educa_featured_event');
        $this->assertIsString(block_instance('educa_featured_event', $empty, $page)->get_content()->text);
    }

    /**
     * The event is described as structured data where the setting of the theme asks for it, and only with a date.
     */
    public function test_structured_data(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $page = new \moodle_page();
        $page->set_url('/');
        $render = function (array $config) use ($page): string {
            $record = $this->getDataGenerator()->create_block('educa_featured_event', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize((object) $config)),
            ]);
            return block_instance('educa_featured_event', $record, $page)->get_content()->text;
        };
        $start = time() + WEEKSECS;
        $config = ['title' => 'Open day & tour', 'date' => $start, 'location' => 'Main hall'];
        $this->assertStringNotContainsString('ld+json', $render($config));

        set_config('pagemeta', 1, 'theme_educa');
        $this->assertStringNotContainsString('ld+json', $render(['title' => 'Without a date']));
        $html = $render($config);
        $this->assertSame(1, substr_count($html, '</script>'));
        $data = json_decode(preg_replace('~^.*<script type="application/ld\+json">(.*)</script>.*$~s', '$1', $html), true);
        $this->assertSame('Event', $data['@graph'][0]['@type']);
        $this->assertSame('Open day & tour', $data['@graph'][0]['name']);
        $this->assertSame(date('c', $start), $data['@graph'][0]['startDate']);
        $this->assertSame('Main hall', $data['@graph'][0]['location']['name']);
    }

    /**
     * The choice of picture beside the text is a class of the block; without it, or with a value that is not offered,
     * the block stays as it was.
     */
    public function test_picture_beside_the_text(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $render = function (array $config) use ($page): string {
            $record = $this->getDataGenerator()->create_block('educa_featured_event', [
                'parentcontextid' => \context_system::instance()->id,
                'configdata' => base64_encode(serialize((object) (['title' => 'Open day'] + $config))),
            ]);
            return block_instance('educa_featured_event', $record, $page)->get_content()->text;
        };
        $this->assertStringContainsString('educa-featured-event educa-featured-event--side ', $render(['layout' => 'side']));
        foreach ([[], ['layout' => ''], ['layout' => 'wide'], ['layout' => 'side" onload="x']] as $config) {
            $html = $render($config);
            $this->assertStringNotContainsString('educa-featured-event--', $html);
            $this->assertStringNotContainsString('onload', $html);
        }
    }
}
