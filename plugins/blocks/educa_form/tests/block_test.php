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

namespace block_educa_form;

/**
 * Integration test of the Form block.
 *
 * @package    block_educa_form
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
        $record = $this->getDataGenerator()->create_block('educa_form', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_form', $record, $page)->get_content()->text;
    }

    /**
     * The chosen form is shown with safe labels and a protected address; no form is shown when none is chosen.
     */
    public function test_chosen_form_is_shown(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_form/block_educa_form.php');
        $formid = \local_projektra_formbuilder\manager::create_form(
            'Contact',
            "text|name|Hello<script>x</script> name|1\nemail|mail|Your mail|0"
        );

        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_form', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) ['form' => (string) $formid])),
        ]);
        $html = block_instance('educa_form', $record, $page)->get_content()->text;
        $this->assertStringContainsString('Hello', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringContainsString('/local/projektra_formbuilder/submit.php', $html);
        $this->assertStringContainsString('name="sesskey"', $html);
        $this->assertStringContainsString('name="f_mail"', $html);

        $empty = $this->getDataGenerator()->create_block('educa_form');
        $this->assertStringNotContainsString('<form', block_instance('educa_form', $empty, $page)->get_content()->text);
    }
}
