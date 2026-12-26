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

use local_educacore\block\items_block;

/**
 * Renders every Educa block with all its settings filled and checks the HTML for safety and accessibility.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class all_blocks_test extends \advanced_testcase {
    /** @var string Text that must never reach the page as markup. */
    private const EVILTEXT = 'Sample <script>alert(1)</script>" onmouseover="alert(2)';

    /** @var string[] Blocks that show something only on the page of a course. */
    private const COURSEPAGE = ['educa_course_details', 'educa_course_rating'];

    /** @var array Ids of the test data: course, category, user and form. */
    private array $data = [];

    /**
     * No block may output markup from a setting, a script address, or an element without an accessible name.
     */
    public function test_every_block_with_filled_settings(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $category = $generator->create_category(['name' => 'Sample category']);
        $this->data = [
            'category' => (int) $category->id,
            'course' => (int) $generator->create_course(['category' => $category->id, 'fullname' => 'Sample course'])->id,
            'user' => (int) $generator->create_user()->id,
        ];
        $this->create_content();

        $problems = [];
        foreach (array_keys(\core_component::get_plugin_list('block')) as $name) {
            if (strpos($name, 'educa_') !== 0) {
                continue;
            }
            $this->setAdminUser();
            try {
                foreach ($this->check_block($name) as $problem) {
                    $problems[$name . ': ' . $problem] = $name . ': ' . $problem;
                }
            } catch (\Throwable $e) {
                $problems[$name] = $name . ': exception ' . get_class($e) . ' ' . $e->getMessage();
            }
            foreach ($this->getDebuggingMessages() as $message) {
                $problems[$name . $message->message] = $name . ': debugging ' . $message->message;
            }
            $this->resetDebugging();
        }
        $this->assertSame('', implode("\n", $problems), count($problems) . ' problems found');
    }

    /**
     * Checks one block in all its select variants, for an administrator and a visitor, and two instances of it.
     *
     * @param string $name Block name.
     * @return array Problems found.
     */
    private function check_block(string $name): array {
        $first = $this->instance($name);
        $second = $this->instance($name);
        $schema = $first instanceof items_block ? $first->schema() : [];
        // Blocks without a schema have style settings of their own, with up to three values.
        $variants = $schema ? 1 : 3;
        foreach (array_merge($schema['block'] ?? [], $schema['item'] ?? []) as $def) {
            if ($def['type'] === 'select') {
                $variants = max($variants, min(8, count($def['options'] ?? [])));
            }
        }

        $problems = [];
        for ($variant = 0; $variant < $variants; $variant++) {
            foreach ([true, false] as $evil) {
                $html = $this->render($first, $this->config($first, $schema, $variant, $evil));
                $problems = array_merge($problems, $this->inspect($html));
            }
        }

        // The first choice of a list may switch a part off, so the first arrangement that shows something counts.
        $variant = 0;
        do {
            $good = $this->config($first, $schema, $variant, false);
        } while (trim($this->render($first, $good)) === '' && ++$variant < $variants);
        if (trim($this->render($first, $good)) === '') {
            // A block that shows nothing has not been checked at all.
            $problems[] = 'renders nothing';
        }
        $ids = $this->ids($this->render($first, $good));
        $shared = array_intersect($ids, $this->ids($this->render($second, $this->config($second, $schema, 0, false))));
        foreach (array_unique($shared) as $id) {
            $problems[] = "two instances share the id '{$id}'";
        }

        // Addresses without any text must not leave links, summaries or headings without a name.
        for ($variant = 0; $variant < $variants; $variant++) {
            $config = $this->without_texts($this->config($first, $schema, $variant, false), $schema);
            $problems = array_merge($problems, $this->inspect($this->render($first, $config)));
        }

        $this->setUser(0);
        $problems = array_merge($problems, $this->inspect($this->render($first, $good)));
        return $problems;
    }

    /**
     * The settings with every text left empty.
     *
     * @param \stdClass $config Filled settings.
     * @param array $schema Schema of the block, empty when it has none.
     * @return \stdClass
     */
    private function without_texts(\stdClass $config, array $schema): \stdClass {
        // Blocks without a schema keep their texts in these settings.
        $keys = $schema ? ['title'] : ['title', 'title1', 'title2', 'title3', 'imagealt'];
        $texts = ['text', 'textarea'];
        foreach ($schema['block'] ?? [] as $field => $def) {
            if (in_array($def['type'], $texts)) {
                $keys[] = $field;
            }
        }
        foreach ($schema['item'] ?? [] as $field => $def) {
            for ($i = 1; in_array($def['type'], $texts) && $i <= $schema['max']; $i++) {
                $keys[] = $field . $i;
            }
        }
        foreach ($keys as $key) {
            $config->$key = '';
        }
        return $config;
    }

    /**
     * A new instance of the block on the site page.
     *
     * @param string $name Block name.
     * @return \block_base
     */
    private function instance(string $name): \block_base {
        $page = new \moodle_page();
        $page->set_url('/');
        if (in_array($name, self::COURSEPAGE)) {
            $page->set_course(get_course($this->data['course']));
        }
        $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => \context_system::instance()->id]);
        return block_instance($name, $record, $page);
    }

    /**
     * The content of the block with the given settings.
     *
     * @param \block_base $block The block.
     * @param \stdClass $config Settings.
     * @return string
     */
    private function render(\block_base $block, \stdClass $config): string {
        $block->config = $config;
        $block->content = null;
        $content = $block->get_content();
        return ($content->text ?? '') . ($content->footer ?? '');
    }

    /**
     * Settings with every field of the schema filled, and a file in every image field.
     *
     * @param \block_base $block The block.
     * @param array $schema Its schema, empty when it has none.
     * @param int $variant Which option of the selects to take.
     * @param bool $evil Whether the values try to break out of the page.
     * @return \stdClass
     */
    private function config(\block_base $block, array $schema, int $variant, bool $evil): \stdClass {
        $config = ['title' => $evil ? self::EVILTEXT : 'Sample title'];
        foreach ($schema['block'] ?? [] as $field => $def) {
            $config[$field] = $this->sample($def, $variant, $evil);
        }
        $max = (int) ($schema['max'] ?? 0);
        foreach ($schema['item'] ?? [] as $field => $def) {
            for ($i = 1; $i <= $max; $i++) {
                $config[$field . $i] = $this->sample($def, $variant, $evil);
            }
        }
        if (!empty($schema['count'])) {
            $config[$schema['count']] = $max;
        }
        if ($block instanceof items_block) {
            $this->add_files($block);
        }
        if (isset($schema['block']['show_until'])) {
            // A notice is only shown until its date.
            $config['show_until'] = 4000000000;
        }
        if (isset($schema['block']['form'])) {
            $config['form'] = (string) $this->data['form'];
        }
        return (object) ($this->own_settings($block, $variant, $evil) + $config);
    }

    /**
     * Settings of the blocks that do not describe them with a schema.
     *
     * @param \block_base $block The block.
     * @param int $variant Which style to take.
     * @param bool $evil Whether the values try to break out of the page.
     * @return array
     */
    private function own_settings(\block_base $block, int $variant, bool $evil): array {
        $text = $evil ? self::EVILTEXT : 'Sample text';
        $editor = ['text' => '<p>Sample paragraph</p>', 'format' => FORMAT_HTML];
        switch ($block->name()) {
            case 'educa_about_1':
                $this->add_file($block->context->id, 'block_educa_about_1', 'content', 0);
                return ['body' => $editor, 'imagealt' => $text, 'style' => (string) ($variant % 2)];
            case 'educa_custom_html':
                return ['body' => $editor, 'style' => (string) ($variant % 3)];
            case 'educa_accordion':
                $settings = ['slidesnumber' => 3];
                for ($i = 1; $i <= 3; $i++) {
                    $settings['title' . $i] = $text;
                    $settings['text' . $i] = $editor;
                }
                return $settings;
        }
        return [];
    }

    /**
     * The content that data blocks read: a paid and rated course with a teacher, news, events, a blog entry and a form.
     */
    private function create_content(): void {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/forum/lib.php');
        require_once($CFG->dirroot . '/calendar/lib.php');
        require_once($CFG->libdir . '/badgeslib.php');
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $admin = (int) get_admin()->id;
        $courseid = $this->data['course'];
        $generator->enrol_user($admin, $courseid);
        $generator->enrol_user($this->data['user'], $courseid, 'editingteacher');

        $manual = ['courseid' => $courseid, 'enrol' => 'manual'];
        $DB->set_field('enrol', 'cost', '25', $manual);
        $DB->set_field('enrol', 'currency', 'EUR', $manual);
        \block_educa_course_rating\rating::save($courseid, $admin, 4);
        $DB->insert_record('user_lastaccess', (object) ['userid' => $admin, 'courseid' => $courseid, 'timeaccess' => time()]);
        $DB->insert_record('payments', (object) [
            'component' => 'enrol_fee',
            'paymentarea' => 'fee',
            'itemid' => $DB->get_field('enrol', 'id', $manual),
            'userid' => $admin,
            'amount' => '25',
            'currency' => 'EUR',
            'accountid' => 1,
            'gateway' => 'paypal',
            'timecreated' => time(),
            'timemodified' => time(),
        ]);

        $generator->create_course([
            'category' => $this->data['category'],
            'fullname' => 'Coming <script>alert(5)</script>course',
            'startdate' => time() + 10 * DAYSECS,
        ]);
        $generator->get_plugin_generator('core_badges')->create_badge(['name' => 'Sample <script>alert(6)</script>badge']);

        set_config('enableglobalsearch', 1);
        set_config('enableblogs', 1);
        $DB->insert_record('post', (object) [
            'module' => 'blog',
            'userid' => $admin,
            'subject' => 'Sample entry',
            'summary' => '<p>Sample entry text</p>',
            'summaryformat' => FORMAT_HTML,
            'publishstate' => 'site',
            'created' => time(),
            'lastmodified' => time(),
        ]);
        \calendar_event::create((object) [
            'name' => 'Sample event',
            'eventtype' => 'site',
            'courseid' => SITEID,
            'userid' => $admin,
            'timestart' => time() + DAYSECS,
        ], false);
        $forum = forum_get_course_forum(SITEID, 'news');
        $generator->get_plugin_generator('mod_forum')->create_discussion([
            'course' => SITEID,
            'forum' => $forum->id,
            'userid' => $admin,
            'name' => 'Sample news',
        ]);
        $definition = "text|fullname|Your name|required\nselect|topic|Topic|optional|One,Two\ncheckbox|agree|I agree|required";
        $this->data['form'] = \local_projektra_formbuilder\manager::create_form('Sample form', $definition);
    }

    /**
     * A value for one field.
     *
     * @param array $def Field definition.
     * @param int $variant Which option of a select to take.
     * @param bool $evil Whether the value tries to break out of the page.
     * @return mixed
     */
    private function sample(array $def, int $variant, bool $evil) {
        switch ($def['type']) {
            case 'text':
            case 'textarea':
                return $evil ? self::EVILTEXT : 'Sample text';
            case 'editor':
                return ['text' => '<p>Sample paragraph</p>', 'format' => FORMAT_HTML];
            case 'url':
                return $evil ? 'javascript:alert(3)' : 'https://example.com/page';
            case 'colour':
                return $evil ? 'red;} .educa-injected {' : '#123456';
            case 'select':
                $options = array_keys($def['options'] ?? []);
                return $options ? (string) $options[$variant % count($options)] : '';
            case 'icon':
                return (string) array_key_first(\local_educacore\safe::icons());
            case 'date':
            case 'datetime':
                return 1790000000;
            case 'decimal':
                return '4.5';
            case 'category':
                return $this->data['category'];
            case 'categories':
                return [$this->data['category']];
            case 'course':
                return $this->data['course'];
            case 'courses':
                return [$this->data['course']];
            case 'user':
                return $this->data['user'];
            case 'users':
                return [$this->data['user']];
            case 'target':
                return '_blank';
        }
        return '';
    }

    /**
     * Stores a picture in every image field that has none yet.
     *
     * @param items_block $block The block.
     */
    private function add_files(items_block $block): void {
        foreach ($block->image_fields() as [$area, , $itemid]) {
            $this->add_file($block->context->id, $block->component(), $area, $itemid);
        }
    }

    /**
     * Stores one picture, unless it is there already.
     *
     * @param int $contextid Context of the block.
     * @param string $component Component of the block.
     * @param string $area File area.
     * @param int $itemid Item number.
     */
    private function add_file(int $contextid, string $component, string $area, int $itemid): void {
        $storage = get_file_storage();
        if ($storage->file_exists($contextid, $component, $area, $itemid, '/', 'sample.png')) {
            return;
        }
        $storage->create_file_from_string([
            'contextid' => $contextid,
            'component' => $component,
            'filearea' => $area,
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => 'sample.png',
        ], 'picture');
    }

    /**
     * The HTML as a document.
     *
     * @param string $html Block content.
     * @return \DOMXPath
     */
    private function xpath(string $html): \DOMXPath {
        $document = new \DOMDocument();
        $document->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_NOERROR | LIBXML_NOWARNING);
        return new \DOMXPath($document);
    }

    /**
     * All ids in the HTML.
     *
     * @param string $html Block content.
     * @return array
     */
    private function ids(string $html): array {
        $ids = [];
        foreach ($this->xpath($html)->query('//@id') as $attribute) {
            $ids[] = $attribute->value;
        }
        return $ids;
    }

    /**
     * Problems of one piece of HTML.
     *
     * @param string $html Block content.
     * @return array
     */
    private function inspect(string $html): array {
        if (trim($html) === '') {
            return [];
        }
        $problems = [];
        $forbidden = ['<script' => 'script element', 'educa-injected' => 'injected style', '{{' => 'unrendered tag'];
        foreach ($forbidden as $needle => $what) {
            if (stripos($html, $needle) !== false) {
                $problems[] = $what;
            }
        }
        if (preg_match('/\[\[[a-z_0-9]+(,[a-z_0-9]+)?\]\]/', $html, $matches)) {
            $problems[] = 'missing string ' . $matches[0];
        }

        $xpath = $this->xpath($html);
        foreach ($xpath->query('//@*') as $attribute) {
            if (strpos($attribute->name, 'on') === 0) {
                $problems[] = "event handler attribute {$attribute->name}";
            }
            if (preg_match('/^\s*javascript:/i', $attribute->value)) {
                $problems[] = "script address in {$attribute->name}";
            }
        }
        foreach ($xpath->query('//img[not(@alt)]') as $node) {
            $problems[] = 'img without alt';
        }
        foreach ($xpath->query('//iframe[not(@title) or @title=""]') as $node) {
            $problems[] = 'iframe without title';
        }
        foreach ($xpath->query('//a[@href=""]') as $node) {
            $problems[] = 'link with an empty address';
        }
        foreach ($xpath->query('//a[@href] | //button | //summary') as $node) {
            $named = trim($node->textContent) !== '' || $node->getAttribute('aria-label') !== ''
                || $node->getAttribute('aria-labelledby') !== '' || $node->getAttribute('title') !== ''
                || $xpath->query('.//img[@alt!=""] | .//*[@aria-label!=""]', $node)->length > 0;
            if (!$named) {
                $problems[] = "{$node->nodeName} without a name, class '{$node->getAttribute('class')}'";
            }
        }
        $fields = '//input[not(@type="hidden" or @type="submit" or @type="button")] | //select | //textarea';
        foreach ($xpath->query($fields) as $node) {
            $id = $node->getAttribute('id');
            $labelled = $node->getAttribute('aria-label') !== '' || $node->getAttribute('aria-labelledby') !== ''
                || $node->getAttribute('title') !== '' || $xpath->query('ancestor::label', $node)->length > 0
                || ($id !== '' && $xpath->query('//label[@for="' . $id . '"]')->length > 0);
            if (!$labelled) {
                $problems[] = "{$node->nodeName} without a label, name '{$node->getAttribute('name')}'";
            }
        }
        $headings = '//*[self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6][not(normalize-space())]';
        foreach ($xpath->query($headings) as $node) {
            $problems[] = "empty {$node->nodeName}";
        }
        $ids = $this->ids($html);
        foreach (array_unique(array_diff_assoc($ids, array_unique($ids))) as $id) {
            $problems[] = "id '{$id}' used twice";
        }
        return $problems;
    }

    /**
     * Colours are chosen for the light mode: a block with a colour of its own keeps that mode, any other follows the page.
     */
    public function test_own_colours_keep_the_light_mode(): void {
        $this->resetAfterTest();
        $page = new \moodle_page();
        $page->set_url('/');
        $cases = [
            ['educa_boxes', [], false],
            ['educa_boxes', ['color_bg' => 'no colour'], false],
            ['educa_boxes', ['color_bg' => '#fff3cd'], true],
            ['educa_tablets', [], false],
            ['educa_tablets', ['color1' => '#fff3cd'], true],
        ];
        foreach ($cases as [$name, $colours, $expected]) {
            $config = (object) (['title' => 'Hello', 'items' => 1, 'title1' => 'First'] + $colours);
            $record = $this->getDataGenerator()->create_block($name, ['configdata' => base64_encode(serialize($config))]);
            $html = block_instance($name, $record, $page)->get_content()->text;
            $this->assertStringContainsString('First', $html);
            $this->assertSame($expected, strpos($html, 'data-bs-theme="light"') !== false, $name . json_encode($colours));
        }
    }

    /**
     * The text of a block follows the lightness of the background an editor chose, unless the editor chose its colour too.
     */
    public function test_text_follows_the_chosen_background(): void {
        $this->resetAfterTest();
        $this->assertSame([], safe::ground(''));
        $this->assertSame(['scheme' => 'dark', 'strong' => false], safe::ground('#10204a'));
        $this->assertSame(['scheme' => 'light', 'strong' => false], safe::ground('#fff'));
        $this->assertSame(['scheme' => 'light', 'strong' => true], safe::ground('rgb(249, 115, 22)'));
        $this->assertSame(['scheme' => 'dark', 'strong' => true], safe::ground('#2563eb'));
        // Black that lets most of a white page through is light.
        $this->assertSame('light', safe::ground('rgba(0, 0, 0, 0.1)')['scheme']);
        $this->assertSame('light', safe::ground('#00000010')['scheme']);
        // Plain black or white reaches the contrast of 4.5 on every grey.
        for ($i = 0; $i < 256; $i++) {
            $colour = sprintf('#%02x%02x%02x', $i, $i, $i);
            $light = safe::luminance($colour);
            $contrast = safe::ground($colour)['scheme'] === 'dark' ? 1.05 / ($light + 0.05) : ($light + 0.05) / 0.05;
            $this->assertGreaterThanOrEqual(4.5, $contrast, $colour);
        }

        $page = new \moodle_page();
        $page->set_url('/');
        $html = function (string $name, array $colours) use ($page): string {
            $config = (object) (['title' => 'Hello', 'items' => 1, 'title1' => 'First', 'panel_1_title' => 'Panel'] + $colours);
            $record = $this->getDataGenerator()->create_block($name, ['configdata' => base64_encode(serialize($config))]);
            return block_instance($name, $record, $page)->get_content()->text;
        };
        $dark = $html('educa_boxes', ['color_bg' => '#10204a']);
        $this->assertStringContainsString('educa-own-ground educa-own-ground--dark" data-bs-theme="dark"', $dark);
        $middle = $html('educa_boxes', ['color_bg' => '#f97316']);
        $this->assertStringContainsString('educa-own-ground--light educa-own-ground--strong" data-bs-theme="light"', $middle);
        $this->assertStringNotContainsString('educa-own-ground', $html('educa_boxes', ['color_title' => '#10204a']));
        $tile = $html('educa_tablets', ['color1' => '#10204a', 'color_hover1' => '#fff3cd']);
        $this->assertStringContainsString('data-bs-theme="dark" data-educa-item', $tile);
        $this->assertStringContainsString('--educa-color-title-hover: #000000', $tile);
        $chosen = $html('educa_tablets', ['color_hover1' => '#fff3cd', 'color_title1' => '#5c1a1a']);
        $this->assertStringNotContainsString('--educa-color-title-hover', $chosen);
        $panel = $html('educa_action_panels', ['panel_1_color_bg' => '#fff3cd', 'panel_1_color_title' => '#5c1a1a']);
        $this->assertStringContainsString('background: #fff3cd; color: #000000;', $panel);
        $this->assertStringContainsString('<h3 style="color: #5c1a1a;">', $panel);
        $cards = $html('educa_faqs', ['faq_title1' => 'Why?', 'color_panel_bg' => '#10204a']);
        $this->assertStringContainsString('educa-own-cards educa-own-cards--dark" data-bs-theme="light"', $cards);
        $gradient = ['color_gradient_start' => '#fff3cd', 'color_gradient_end' => '#ffffff', 'title' => 'Hello', 'body' => 'Text'];
        $this->assertStringContainsString('educa-own-ground--light', $html('educa_hero_1', $gradient));
    }

    /**
     * Heroes without a setting for their background bring a dark one for a light title, unless they show a picture.
     */
    public function test_heroes_bring_a_dark_ground_for_a_light_title(): void {
        $this->resetAfterTest();
        $page = new \moodle_page();
        $page->set_url('/');
        foreach (['educa_hero_4', 'educa_hero_7'] as $name) {
            foreach (['#ffffff' => true, '#10204a' => false, '#c2185b' => false, '' => false] as $colour => $expected) {
                $config = (object) ['title' => 'Hello', 'color_title' => $colour];
                $record = $this->getDataGenerator()->create_block($name, ['configdata' => base64_encode(serialize($config))]);
                $html = block_instance($name, $record, $page)->get_content()->text;
                $this->assertSame($expected, strpos($html, 'educa-hero-dark') !== false, "{$name} {$colour}");
            }
        }
    }
}
