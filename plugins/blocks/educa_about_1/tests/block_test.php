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

namespace block_educa_about_1;

/**
 * Integration test of the About block.
 *
 * @package    block_educa_about_1
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders an About block placed in the given context.
     *
     * @param array $config Block configuration.
     * @param \context $context Parent context.
     * @return string
     */
    private function render_block(array $config, \context $context): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_about_1', [
            'parentcontextid' => $context->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_about_1', $record, $page)->get_content()->text;
    }

    /**
     * Title, margins and classes are made safe.
     */
    public function test_output_is_safe(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $html = $this->render_block([
            'title' => 'Hello<script>alert(1)</script>',
            'css_class' => 'x" onmouseover="alert(1)',
            'margin_top' => '10;position:fixed',
            'margin_bottom' => '20',
        ], \context_system::instance());

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onmouseover="', $html);
        $this->assertStringNotContainsString('position:fixed', $html);
        $this->assertStringContainsString('margin-bottom:20px', $html);
    }

    /**
     * HTML on a personal page is cleaned because any user may edit it.
     */
    public function test_body_is_cleaned_on_personal_pages(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->setUser($user);

        $body = ['text' => '<p>ok</p><script>alert(1)</script>', 'format' => FORMAT_HTML];
        $html = $this->render_block(['body' => $body], \context_user::instance($user->id));

        $this->assertStringContainsString('<p>ok</p>', $html);
        $this->assertStringNotContainsString('<script', $html);
    }
}
