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
 * Custom HTML block.
 *
 * @package    block_educa_custom_html
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_educacore\spacing;

/**
 * Custom HTML block: a title and free text, optionally in a box.
 *
 * @package    block_educa_custom_html
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_custom_html extends \local_educacore\block\base {
    /** @var string The block keeps the region it is added to. */
    protected $preferredregion = '';

    /**
     * Sets the block title.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_educa_custom_html');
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
        $body = $config->body['text'] ?? '';
        $body = file_rewrite_pluginfile_urls($body, 'pluginfile.php', $this->context->id, $this->component(), 'body', null);
        $options = ['context' => $this->context, 'noclean' => $this->content_is_trusted()];
        $style = (int) ($config->style ?? 0);

        $data = [
            'title' => format_string($config->title ?? '', true, ['context' => $this->context]),
            'body' => format_text($body, $config->body['format'] ?? FORMAT_HTML, $options),
            'border' => $style === 1,
            'shadow' => $style === 2,
            'cssclass' => spacing::css_class($config),
            'style' => spacing::margin_style($config),
        ];

        $this->content = new \stdClass();
        $this->content->footer = '';
        $this->content->text = $OUTPUT->render_from_template('block_educa_custom_html/content', $data);
        return $this->content;
    }

    /**
     * The text is an editor field, so it can contain files.
     *
     * @return array
     */
    public function editors(): array {
        return ['body' => ['area' => 'body', 'itemid' => 0]];
    }
}
