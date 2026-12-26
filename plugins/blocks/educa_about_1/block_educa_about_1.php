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
 * About block: heading and text next to an image.
 *
 * @package    block_educa_about_1
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_educacore\spacing;

/**
 * About block.
 *
 * @package    block_educa_about_1
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_about_1 extends \local_educacore\block\base {
    /** @var string Component that owns the files of the block. */
    private const COMPONENT = 'block_educa_about_1';

    /**
     * Sets the block title.
     */
    public function init() {
        $this->title = get_string('pluginname', self::COMPONENT);
    }

    /**
     * Builds the block.
     *
     * @return stdClass
     */
    public function get_content() {
        global $CFG, $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }
        require_once($CFG->libdir . '/filelib.php');

        $config = $this->config;
        $contextid = $this->context->id;
        $title = $config->title ?? get_string('defaulttitle', self::COMPONENT);
        $body = $config->body['text'] ?? get_string('defaultbody', self::COMPONENT);
        $body = file_rewrite_pluginfile_urls($body, 'pluginfile.php', $contextid, self::COMPONENT, 'body', 0);
        $format = $config->body['format'] ?? FORMAT_HTML;
        $options = ['context' => $this->context, 'noclean' => $this->content_is_trusted()];

        $imageurl = '';
        $files = get_file_storage()->get_area_files($contextid, self::COMPONENT, 'content', 0, 'itemid', false);
        if ($file = reset($files)) {
            $path = $file->get_filepath();
            $name = $file->get_filename();
            $imageurl = \moodle_url::make_pluginfile_url($contextid, self::COMPONENT, 'content', 0, $path, $name);
            $imageurl = $imageurl->out(false);
        }
        if (isset($config->image)) {
            // Only a preview holds this setting: the picture as it waits in the form, in the draft area of the editor.
            global $USER;
            $usercontextid = \context_user::instance($USER->id)->id;
            $drafts = get_file_storage()->get_area_files($usercontextid, 'user', 'draft', (int) $config->image, 'id', false);
            $draft = reset($drafts);
            $imageurl = $draft
                ? \moodle_url::make_draftfile_url($draft->get_itemid(), $draft->get_filepath(), $draft->get_filename())->out(false)
                : '';
        }

        $data = [
            'title' => format_string($title, true, ['context' => $this->context]),
            'body' => format_text($body, $format, $options),
            'imageurl' => $imageurl,
            'imagealt' => (string) ($config->imagealt ?? ''),
            // As in the original block, the image is on the left unless "image right" is chosen.
            'imageleft' => empty($config->style),
            'cssclass' => spacing::css_class($config),
            'style' => spacing::margin_style($config),
        ];

        $this->content = new \stdClass();
        $this->content->footer = '';
        $this->content->text = $OUTPUT->render_from_template('block_educa_about_1/content', $data);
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

    /**
     * The image is stored in the "content" area, as in the original block.
     *
     * @return array
     */
    public function file_areas(): array {
        return array_merge(parent::file_areas(), ['content']);
    }

    /**
     * Saves the uploaded image.
     *
     * @param stdClass $config Configuration about to be stored.
     */
    protected function save_files(\stdClass $config): void {
        if (isset($config->image)) {
            $options = ['subdirs' => 0, 'maxfiles' => 1];
            file_save_draft_area_files($config->image, $this->context->id, self::COMPONENT, 'content', 0, $options);
            unset($config->image);
        }
    }
}
