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

namespace local_educacore\block;

use local_educacore\safe;
use local_educacore\spacing;

/**
 * A block made of a few settings and a list of items, described by a schema.
 *
 * Fields have the types text, textarea, editor, image, url, colour, select and icon.
 * The options of a select are given in "options" (value => label), icons come from local_educacore\safe::icons().
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class items_block extends base {
    /**
     * Describes the block.
     *
     * Keys: block (fields of the block), item (fields of every item), max (highest number of items),
     * count (setting that holds the number of items, empty when all items are shown) and defaultcount.
     *
     * @return array
     */
    abstract public function schema(): array;

    /**
     * Sets the block title.
     */
    public function init() {
        $this->title = get_string('pluginname', $this->component());
    }

    /**
     * The block may be added to every kind of page.
     *
     * @return array
     */
    public function applicable_formats() {
        return ['all' => true, 'my' => true, 'admin' => true, 'course-view' => true, 'course' => true];
    }

    /**
     * The two layouts offered by blocks that have a style setting.
     *
     * @return array
     */
    protected function style_options(): array {
        return [
            '0' => get_string('field_stylestandard', 'local_educacore'),
            '1' => get_string('field_stylewide', 'local_educacore'),
        ];
    }

    /**
     * Choice between a link and a video button.
     *
     * @return array
     */
    protected function button_options(): array {
        return [
            '0' => get_string('field_buttonlink', 'local_educacore'),
            '1' => get_string('field_buttonvideo', 'local_educacore'),
        ];
    }

    /**
     * No or yes.
     *
     * @return array
     */
    protected function yesno_options(): array {
        return ['0' => get_string('no'), '1' => get_string('yes')];
    }

    /**
     * Highest number of items.
     *
     * @return int
     */
    public function max_items(): int {
        return (int) ($this->schema()['max'] ?? 0);
    }

    /**
     * Editor fields: field name => [file area, item id].
     *
     * @return array
     */
    public function editors(): array {
        $editors = [];
        $schema = $this->schema();
        foreach ($schema['block'] ?? [] as $name => $def) {
            if ($def['type'] === 'editor') {
                $editors[$name] = ['area' => $name, 'itemid' => 0];
            }
        }
        foreach ($schema['item'] ?? [] as $name => $def) {
            if ($def['type'] !== 'editor') {
                continue;
            }
            for ($i = 1; $i <= $this->max_items(); $i++) {
                $editors[$name . $i] = ['area' => $name, 'itemid' => $i];
            }
        }
        return $editors;
    }

    /**
     * Areas of all files: editors and images.
     *
     * @return array
     */
    public function file_areas(): array {
        $areas = parent::file_areas();
        $schema = $this->schema();
        foreach (array_merge($schema['block'] ?? [], $schema['item'] ?? []) as $name => $def) {
            if (in_array($def['type'], ['image', 'images'])) {
                $areas[] = $name;
            }
        }
        return array_values(array_unique($areas));
    }

    /**
     * Saves the uploaded images.
     *
     * @param \stdClass $config Configuration about to be stored.
     */
    protected function save_files(\stdClass $config): void {
        foreach ($this->image_fields() as [$name, $key, $itemid, $def]) {
            if (isset($config->$key)) {
                $options = ['subdirs' => 0, 'maxfiles' => $def['type'] === 'images' ? -1 : 1];
                file_save_draft_area_files($config->$key, $this->context->id, $this->component(), $name, $itemid, $options);
                unset($config->$key);
            }
        }
    }

    /**
     * Every image setting: [field name, setting name, item id, field definition].
     *
     * @return array
     */
    public function image_fields(): array {
        $fields = [];
        $schema = $this->schema();
        foreach ($schema['block'] ?? [] as $name => $def) {
            if (in_array($def['type'], ['image', 'images'])) {
                $fields[] = [$name, $name, 0, $def];
            }
        }
        foreach ($schema['item'] ?? [] as $name => $def) {
            if (!in_array($def['type'], ['image', 'images'])) {
                continue;
            }
            for ($i = 1; $i <= $this->max_items(); $i++) {
                $fields[] = [$name, $name . $i, $i, $def];
            }
        }
        return $fields;
    }

    /**
     * Number of items to show.
     *
     * @return int
     */
    protected function item_count(): int {
        $schema = $this->schema();
        if (empty($schema['count'])) {
            return $this->max_items();
        }
        $count = $this->config->{$schema['count']} ?? ($schema['defaultcount'] ?? 0);
        return max(0, min($this->max_items(), (int) $count));
    }

    /**
     * Turns one stored value into a value that is safe for the template.
     *
     * @param array $def Field definition.
     * @param string $name Field name.
     * @param string $key Name of the stored setting.
     * @param int $itemid Item number, 0 for the block.
     * @return string|array Text, or a list for an images or courses field.
     */
    protected function value(array $def, string $name, string $key, int $itemid) {
        $raw = $this->config->$key ?? ($def['default'] ?? '');
        switch ($def['type']) {
            case 'text':
                return format_string((string) $raw, true, ['context' => $this->context]);
            case 'textarea':
                return format_text((string) $raw, FORMAT_PLAIN, ['context' => $this->context]);
            case 'editor':
                $text = is_array($raw) ? (string) ($raw['text'] ?? '') : '';
                $format = is_array($raw) ? ($raw['format'] ?? FORMAT_HTML) : FORMAT_HTML;
                $contextid = $this->context->id;
                $text = file_rewrite_pluginfile_urls($text, 'pluginfile.php', $contextid, $this->component(), $name, $itemid);
                $options = ['context' => $this->context, 'noclean' => $this->content_is_trusted()];
                return format_text($text, $format, $options);
            case 'url':
                return safe::url($raw);
            case 'colour':
                return safe::colour($raw);
            case 'select':
                return array_key_exists((string) $raw, $def['options'] ?? []) ? (string) $raw : '';
            case 'icon':
                return safe::icons()[(string) $raw] ?? '';
            case 'courses':
                $ids = is_array($raw) ? $raw : [];
                return array_values(array_unique(array_filter(array_map('intval', $ids))));
            case 'target':
                return (string) $raw === '_blank' ? 'target="_blank" rel="noopener noreferrer"' : '';
            case 'images':
                $contextid = $this->context->id;
                $component = $this->component();
                $files = get_file_storage()->get_area_files($contextid, $component, $name, $itemid, 'sortorder, filename', false);
                $images = [];
                foreach ($files as $file) {
                    $url = \moodle_url::make_pluginfile_url($contextid, $component, $name, $itemid, '/', $file->get_filename());
                    $images[] = ['url' => $url->out(false), 'name' => s($file->get_filename())];
                }
                return $images;
            case 'image':
                $contextid = $this->context->id;
                $files = get_file_storage()->get_area_files($contextid, $this->component(), $name, $itemid, 'itemid', false);
                $file = reset($files);
                if (!$file) {
                    return '';
                }
                $url = \moodle_url::make_pluginfile_url($contextid, $this->component(), $name, $itemid, '/', $file->get_filename());
                return $url->out(false);
        }
        return '';
    }

    /**
     * Data for the template.
     *
     * @return array
     */
    protected function template_data(): array {
        $schema = $this->schema();
        $data = [];
        $colours = [];
        foreach ($schema['block'] ?? [] as $name => $def) {
            $data[$name] = $this->value($def, $name, $name, 0);
            if ($def['type'] === 'colour' && $data[$name] !== '') {
                $colours[$name] = $data[$name];
            }
        }
        $items = [];
        for ($i = 1; $i <= $this->item_count(); $i++) {
            $item = ['number' => $i];
            $itemcolours = [];
            foreach ($schema['item'] ?? [] as $name => $def) {
                $item[$name] = $this->value($def, $name, $name . $i, $i);
                if ($def['type'] === 'colour' && $item[$name] !== '') {
                    $itemcolours[$name] = $item[$name];
                }
            }
            $item['inlinestyle'] = self::colour_style($itemcolours);
            if (empty($schema['count']) && !self::has_content($item)) {
                continue;
            }
            $items[] = $item;
        }
        $data['items'] = $items;
        $data['hasitems'] = !empty($items);
        $data['name'] = str_replace('_', '-', $this->component()) . '-' . $this->instance->id;
        $data['cssclass'] = spacing::css_class($this->config);
        $data['inlinestyle'] = trim(spacing::margin_style($this->config) . ' ' . self::colour_style($colours));
        return $data;
    }

    /**
     * Whether any field of an item has a value.
     *
     * @param array $item Item data.
     * @return bool
     */
    protected static function has_content(array $item): bool {
        unset($item['number'], $item['inlinestyle']);
        return !empty(array_filter($item));
    }

    /**
     * Colours as CSS custom properties, for example --educa-color-bg.
     *
     * @param array $colours Field name => validated colour.
     * @return string
     */
    protected static function colour_style(array $colours): string {
        $css = '';
        foreach ($colours as $name => $colour) {
            $css .= '--educa-' . str_replace('_', '-', preg_replace('/[^a-z0-9_]/', '', strtolower($name))) . ': ' . $colour . '; ';
        }
        return trim($css);
    }

    /**
     * Builds the block.
     *
     * @return \stdClass
     */
    public function get_content() {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }
        $data = $this->template_data();
        $this->content = new \stdClass();
        $this->content->footer = '';
        $this->content->text = $OUTPUT->render_from_template($this->component() . '/content', $data);
        return $this->content;
    }
}
