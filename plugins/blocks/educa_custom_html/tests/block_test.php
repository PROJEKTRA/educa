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

namespace block_educa_custom_html;

/**
 * Integration test of the Custom HTML block.
 *
 * @package    block_educa_custom_html
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders a Custom HTML block placed in the given context.
     *
     * @param array $config Block configuration.
     * @param \context $context Parent context.
     * @return string
     */
    private function render_block(array $config, \context $context): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_custom_html', [
            'parentcontextid' => $context->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_custom_html', $record, $page)->get_content()->text;
    }

    /**
     * The chosen style becomes a class and the title is made safe.
     */
    public function test_style_and_title(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = $this->render_block(['title' => 'Hi<script>x</script>', 'style' => 2], \context_system::instance());

        $this->assertStringContainsString('educa-html--shadow', $html);
        $this->assertStringNotContainsString('educa-html--border', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    /**
     * Administrators may publish scripts site wide, ordinary users on their own page may not.
     */
    public function test_scripts_only_where_the_editor_is_trusted(): void {
        $this->resetAfterTest();
        $body = ['text' => '<p>ok</p><script>alert(1)</script>', 'format' => FORMAT_HTML];

        $this->setAdminUser();
        $trusted = $this->render_block(['body' => $body], \context_system::instance());
        $this->assertStringContainsString('<script', $trusted);

        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);
        $cleaned = $this->render_block(['body' => $body], \context_user::instance($user->id));
        $this->assertStringContainsString('<p>ok</p>', $cleaned);
        $this->assertStringNotContainsString('<script', $cleaned);
    }
}
