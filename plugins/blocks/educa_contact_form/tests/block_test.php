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

namespace block_educa_contact_form;

/**
 * Integration test of the Contact block.
 *
 * @package    block_educa_contact_form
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
        $record = $this->getDataGenerator()->create_block('educa_contact_form', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_contact_form', $record, $page)->get_content()->text;
    }

    /**
     * Text is made safe and the link leads to the core site support form; an empty block survives.
     */
    public function test_output_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $page = new \moodle_page();
        $page->set_url('/');
        $config = (object) ['title' => 'Hello<script>x</script>'];
        $record = $this->getDataGenerator()->create_block('educa_contact_form', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize($config)),
        ]);
        $html = block_instance('educa_contact_form', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringContainsString('/user/contactsitesupport.php', $html);

        $empty = $this->getDataGenerator()->create_block('educa_contact_form');
        $this->assertIsString(block_instance('educa_contact_form', $empty, $page)->get_content()->text);
    }

    /**
     * With a position the block offers the map, but does not load it; a position that is none gives no map.
     */
    public function test_map_is_offered_not_loaded(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $html = $this->render_block(['title' => 'Find us', 'map_lat' => '43.8563', 'map_lng' => '18.4131', 'zoom' => '14']);
        $this->assertStringContainsString('data-educa-map="https://www.openstreetmap.org/export/embed.html?bbox=', $html);
        $this->assertStringContainsString('marker=43.8563%2C18.4131', $html);
        $this->assertStringContainsString('#map=14/43.8563/18.4131', $html);
        $this->assertStringNotContainsString('<iframe', $html);

        foreach ([['x', '18'], ['99', '18'], ['43', '181'], ['43', '']] as [$lat, $lng]) {
            $html = $this->render_block(['title' => 'Find us', 'map_lat' => $lat, 'map_lng' => $lng]);
            $this->assertStringNotContainsString('data-educa-map', $html);
        }
    }

    /**
     * Further ways of contact are shown with their icon; one without title and text is left out.
     */
    public function test_further_ways_of_contact(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $html = $this->render_block([
            'title' => 'Find us',
            'title1' => 'Opening hours',
            'body1' => 'Monday to Friday <script>alert(1)</script>',
            'icon1' => 'clock',
            'icon2' => 'headset',
            'body3' => 'Second floor',
        ]);
        $this->assertStringContainsString('educa-contact__ways', $html);
        $this->assertStringContainsString('Opening hours', $html);
        $this->assertStringContainsString('fa-clock', $html);
        $this->assertStringContainsString('Second floor', $html);
        $this->assertStringNotContainsString('fa-headset', $html);
        $this->assertStringNotContainsString('<script>', $html);

        $html = $this->render_block(['title' => 'Find us', 'icon1' => 'headset']);
        $this->assertStringNotContainsString('educa-contact__ways', $html);
    }
}
