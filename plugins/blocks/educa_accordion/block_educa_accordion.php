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

/**
 * Accordion block.
 *
 * @package    block_educa_accordion
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_educacore\spacing;

/**
 * Accordion block: headings that open to show a text.
 *
 * @package    block_educa_accordion
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_accordion extends \local_educacore\block\base {
    /** @var int Highest number of items. */
    public const MAXITEMS = 10;

    /**
     * Sets the block title.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_educa_accordion');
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
     * Builds the block.
     *
     * @return stdClass
     */
    public function get_content() {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $config = $this->config;
        $count = max(0, min(self::MAXITEMS, (int) ($config->slidesnumber ?? 0)));
        $items = [];
        for ($i = 1; $i <= $count; $i++) {
            $field = 'text' . $i;
            $text = $config->$field['text'] ?? '';
            $text = file_rewrite_pluginfile_urls($text, 'pluginfile.php', $this->context->id, $this->component(), 'content', $i);
            $options = ['context' => $this->context, 'noclean' => $this->content_is_trusted()];
            $items[] = [
                'number' => $i,
                'title' => format_string($config->{'title' . $i} ?? '', true, ['context' => $this->context]),
                'body' => format_text($text, $config->$field['format'] ?? FORMAT_HTML, $options),
            ];
        }

        $data = [
            'title' => format_string($config->title ?? '', true, ['context' => $this->context]),
            'name' => 'educa-accordion-' . $this->instance->id,
            'items' => $items,
            'hasitems' => !empty($items),
            'cssclass' => spacing::css_class($config),
            'style' => spacing::margin_style($config),
        ];

        $this->content = new \stdClass();
        $this->content->footer = '';
        $this->content->text = $data['hasitems'] ? $OUTPUT->render_from_template('block_educa_accordion/content', $data) : '';
        return $this->content;
    }

    /**
     * The text of every item is an editor field, so it can contain files.
     *
     * @return array
     */
    public function editors(): array {
        $editors = [];
        for ($i = 1; $i <= self::MAXITEMS; $i++) {
            $editors['text' . $i] = ['area' => 'content', 'itemid' => $i];
        }
        return $editors;
    }
}
