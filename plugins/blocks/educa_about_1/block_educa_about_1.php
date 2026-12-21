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

defined('MOODLE_INTERNAL') || die();

use local_educacore\spacing;

/**
 * About block.
 *
 * @package    block_educa_about_1
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_about_1 extends \local_educacore\block\base {
    /**
     * Sets the block title.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_educa_about_1');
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
        $title = $config->title ?? get_string('defaulttitle', 'block_educa_about_1');
        $body = $config->body['text'] ?? get_string('defaultbody', 'block_educa_about_1');
        $body = file_rewrite_pluginfile_urls($body, 'pluginfile.php', $this->context->id,
            'block_educa_about_1', 'body', null);

        $imageurl = '';
        $files = get_file_storage()->get_area_files($this->context->id, 'block_educa_about_1', 'content', 0,
            'itemid', false);
        if ($file = reset($files)) {
            $imageurl = \moodle_url::make_pluginfile_url($this->context->id, 'block_educa_about_1', 'content',
                null, $file->get_filepath(), $file->get_filename())->out(false);
        }

        $this->content = new \stdClass();
        $this->content->footer = '';
        $this->content->text = $OUTPUT->render_from_template('block_educa_about_1/content', [
            'title' => format_string($title, true, ['context' => $this->context]),
            'body' => format_text($body, $config->body['format'] ?? FORMAT_HTML,
                ['context' => $this->context, 'noclean' => $this->content_is_trusted()]),
            'imageurl' => $imageurl,
            'imagealt' => (string) ($config->imagealt ?? ''),
            // As in the original block, the image is on the left unless "image right" is chosen.
            'imageleft' => empty($config->style),
            'cssclass' => spacing::css_class($config),
            'style' => spacing::margin_style($config),
        ]);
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

        if (isset($config->image)) {
            file_save_draft_area_files($config->image, $this->context->id, 'block_educa_about_1', 'content', 0,
                ['subdirs' => 0, 'maxfiles' => 1]);
            unset($config->image);
        }
        if (isset($config->body['itemid'])) {
            $config->body = [
                'text' => file_save_draft_area_files($config->body['itemid'], $this->context->id,
                    'block_educa_about_1', 'body', 0, ['subdirs' => true], $config->body['text']),
                'format' => $config->body['format'],
            ];
        }
        parent::instance_config_save($config, $nolongerused);
    }

    /**
     * Removes the uploaded files with the block.
     *
     * @return bool
     */
    public function instance_delete() {
        get_file_storage()->delete_area_files($this->context->id, 'block_educa_about_1');
        return true;
    }

    /**
     * Copies the uploaded files when the block is duplicated.
     *
     * @param int $fromid Instance copied from.
     * @return bool
     */
    public function instance_copy($fromid) {
        $fromcontext = \context_block::instance($fromid);
        $storage = get_file_storage();
        foreach (['content', 'body'] as $area) {
            foreach ($storage->get_area_files($fromcontext->id, 'block_educa_about_1', $area, 0, 'itemid', false) as $file) {
                $storage->create_file_from_storedfile(['contextid' => $this->context->id], $file);
            }
        }
        return true;
    }
}
