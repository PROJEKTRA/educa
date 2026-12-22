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

    /** @var array Ids of the test data: course, category and user. */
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
        $variants = 1;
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

        $good = $this->config($first, $schema, 0, false);
        if (trim($this->render($first, $good)) === '') {
            // A block that shows nothing has not been checked at all.
            $problems[] = 'renders nothing';
        }
        $ids = $this->ids($this->render($first, $good));
        $shared = array_intersect($ids, $this->ids($this->render($second, $this->config($second, $schema, 0, false))));
        foreach (array_unique($shared) as $id) {
            $problems[] = "two instances share the id '{$id}'";
        }

        $this->setUser(0);
        $problems = array_merge($problems, $this->inspect($this->render($first, $good)));
        return $problems;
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
        return (object) $config;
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
        $storage = get_file_storage();
        foreach ($block->image_fields() as [$area, , $itemid]) {
            $file = [
                'contextid' => $block->context->id,
                'component' => $block->component(),
                'filearea' => $area,
                'itemid' => $itemid,
                'filepath' => '/',
                'filename' => 'sample.png',
            ];
            $path = [$file['contextid'], $file['component'], $area, $itemid, '/', 'sample.png'];
            if (!$storage->file_exists(...$path)) {
                $storage->create_file_from_string($file, 'picture');
            }
        }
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
        $ids = $this->ids($html);
        foreach (array_unique(array_diff_assoc($ids, array_unique($ids))) as $id) {
            $problems[] = "id '{$id}' used twice";
        }
        return $problems;
    }
}
