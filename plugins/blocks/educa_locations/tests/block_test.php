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

namespace block_educa_locations;

/**
 * Tests of the Locations block.
 *
 * @package    block_educa_locations
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Loads the class of all blocks and logs in as administrator.
     */
    protected function setUp(): void {
        global $CFG;

        parent::setUp();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $this->resetAfterTest();
        $this->setAdminUser();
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
        $record = $this->getDataGenerator()->create_block('educa_locations', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_locations', $record, $page)->get_content()->text;
    }

    /**
     * Phone numbers and email addresses become links, anything else stays a text.
     */
    public function test_contact_links(): void {
        $html = $this->render_block([
            'items' => '2',
            'title1' => 'Sarajevo<script>x</script>',
            'phone1' => '+387 33 123-456',
            'email1' => 'info@example.com',
            'map_url1' => 'javascript:alert(1)',
            'address1' => 'First street',
            'title2' => 'Tuzla',
            'phone2' => 'ask at the desk',
            'email2' => 'no address',
            'title3' => 'Mostar',
        ]);
        $this->assertStringContainsString('href="tel:+38733123456"', $html);
        $this->assertStringContainsString('href="mailto:info@example.com"', $html);
        $this->assertSame(2, substr_count($html, '<a '));
        $this->assertStringContainsString('no address', $html);
        $this->assertStringNotContainsString('Mostar', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }
}
