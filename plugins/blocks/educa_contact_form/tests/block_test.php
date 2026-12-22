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
}
