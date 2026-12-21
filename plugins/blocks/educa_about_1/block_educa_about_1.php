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
        $body = file_rewrite_pluginfile_urls($body, 'pluginfile.php', $contextid, self::COMPONENT, 'body', null);
        $format = $config->body['format'] ?? FORMAT_HTML;
        $options = ['context' => $this->context, 'noclean' => $this->content_is_trusted()];

        $imageurl = '';
        $files = get_file_storage()->get_area_files($contextid, self::COMPONENT, 'content', 0, 'itemid', false);
        if ($file = reset($files)) {
            $path = $file->get_filepath();
            $name = $file->get_filename();
            $imageurl = \moodle_url::make_pluginfile_url($contextid, self::COMPONENT, 'content', null, $path, $name);
            $imageurl = $imageurl->out(false);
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
     * Saves the settings and the uploaded files.
     *
     * @param stdClass $data Form data.
     * @param bool $nolongerused Unused.
     */
    public function instance_config_save($data, $nolongerused = false) {
        $config = clone $data;
        $contextid = $this->context->id;

        if (isset($config->image)) {
            $options = ['subdirs' => 0, 'maxfiles' => 1];
            file_save_draft_area_files($config->image, $contextid, self::COMPONENT, 'content', 0, $options);
            unset($config->image);
        }
        if (isset($config->body['itemid'])) {
            $options = ['subdirs' => true];
            $itemid = $config->body['itemid'];
            $text = file_save_draft_area_files($itemid, $contextid, self::COMPONENT, 'body', 0, $options, $config->body['text']);
            $config->body = ['text' => $text, 'format' => $config->body['format']];
        }
        parent::instance_config_save($config, $nolongerused);
    }

    /**
     * Removes the uploaded files with the block.
     *
     * @return bool
     */
    public function instance_delete() {
        get_file_storage()->delete_area_files($this->context->id, self::COMPONENT);
        return true;
    }

    /**
     * Copies the uploaded files when the block is duplicated.
     *
     * @param int $fromid Instance copied from.
     * @return bool
     */
    public function instance_copy($fromid) {
        $fromcontextid = \context_block::instance($fromid)->id;
        $storage = get_file_storage();
        foreach (['content', 'body'] as $area) {
            $files = $storage->get_area_files($fromcontextid, self::COMPONENT, $area, 0, 'itemid', false);
            foreach ($files as $file) {
                $storage->create_file_from_storedfile(['contextid' => $this->context->id], $file);
            }
        }
        return true;
    }
}
