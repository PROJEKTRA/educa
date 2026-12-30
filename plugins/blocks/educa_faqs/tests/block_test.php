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

namespace block_educa_faqs;

/**
 * Integration test of the FAQs block.
 *
 * @package    block_educa_faqs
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
        $record = $this->getDataGenerator()->create_block('educa_faqs', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_faqs', $record, $page)->get_content()->text;
    }

    /**
     * Only the chosen number of items is shown and typed values are made safe.
     */
    public function test_items_and_safety(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_faqs/block_educa_faqs.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $schema = (new \block_educa_faqs())->schema();
        $config = ['faq_title1' => 'First<script>x</script>', 'faq_title2' => 'Second', 'faq_title3' => 'Third'];
        if (!empty($schema['count'])) {
            $config[$schema['count']] = '2';
        }
        $html = $this->render_block($config);

        $expected = empty($schema['count']) ? 3 : 2;
        $this->assertSame($expected, substr_count($html, 'data-educa-item'));
        $this->assertStringContainsString('First', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    /**
     * The questions are described as structured data only where the setting of the theme asks for it, and no text
     * of the block can end the script.
     */
    public function test_structured_data(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_faqs/block_educa_faqs.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $config = [
            'slidesnumber' => '2',
            'faq_title1' => 'Who may enrol & when?',
            'faq_html1' => ['text' => '<p>Anyone, <b>any</b> time.</p><p>Really.</p>', 'format' => FORMAT_HTML],
            'faq_title2' => 'A question without an answer',
        ];
        $this->assertStringNotContainsString('ld+json', $this->render_block($config));

        set_config('pagemeta', 1, 'theme_educa');
        $html = $this->render_block($config);
        $this->assertSame(1, substr_count($html, '<script type="application/ld+json">'));
        $this->assertSame(1, substr_count($html, '</script>'));
        $data = json_decode(preg_replace('~^.*<script type="application/ld\+json">(.*)</script>.*$~s', '$1', $html), true);
        $this->assertSame('FAQPage', $data['@graph'][0]['@type']);
        $this->assertCount(1, $data['@graph'][0]['mainEntity']);
        $this->assertSame('Who may enrol & when?', $data['@graph'][0]['mainEntity'][0]['name']);
        $this->assertSame('Anyone, any time. Really.', $data['@graph'][0]['mainEntity'][0]['acceptedAnswer']['text']);
    }

    /**
     * A block that was never set up shows visitors nothing, in place of numbered placeholders.
     */
    public function test_a_block_without_settings_is_empty(): void {
        $this->resetAfterTest();
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_faqs', [
            'parentcontextid' => \context_system::instance()->id,
        ]);
        $this->assertSame('', block_instance('educa_faqs', $record, $page)->get_content()->text);
    }

    /**
     * An item count above the maximum is limited.
     */
    public function test_count_is_limited(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_faqs/block_educa_faqs.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $schema = (new \block_educa_faqs())->schema();
        if (empty($schema['count'])) {
            $this->assertGreaterThan(0, (new \block_educa_faqs())->max_items());
            return;
        }
        $html = $this->render_block([$schema['count'] => '99999']);
        $this->assertSame((new \block_educa_faqs())->max_items(), substr_count($html, 'data-educa-item'));
    }

    /**
     * All questions are closed until the setting opens the first one or all of them; another value opens none.
     */
    public function test_open_questions(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_faqs/block_educa_faqs.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $config = ['slidesnumber' => '3', 'faq_title1' => 'First', 'faq_title2' => 'Second', 'faq_title3' => 'Third'];
        $open = 'data-educa-item open>';
        $this->assertSame(0, substr_count($this->render_block($config), $open));
        $this->assertSame(0, substr_count($this->render_block($config + ['open_items' => 'second']), $open));
        $this->assertSame(3, substr_count($this->render_block($config + ['open_items' => 'all']), $open));

        $html = $this->render_block($config + ['open_items' => 'first']);
        $this->assertSame(1, substr_count($html, $open));
        $this->assertLessThan(strpos($html, 'First'), strpos($html, $open));
        $this->assertSame(3, substr_count($html, 'data-educa-item'));
    }
}
