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
 * Settings form of the About block.
 *
 * @package    block_educa_about_1
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Settings form of the About block.
 *
 * @package    block_educa_about_1
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_about_1_edit_form extends \local_educacore\block\edit_form {
    /**
     * Title, text, image and layout.
     *
     * @param MoodleQuickForm $mform The form.
     */
    protected function content_definition($mform): void {
        $mform->addElement('text', 'config_title', get_string('title', 'block_educa_about_1'));
        $mform->setType('config_title', PARAM_TEXT);
        $mform->setDefault('config_title', get_string('defaulttitle', 'block_educa_about_1'));

        $mform->addElement('editor', 'config_body', get_string('body', 'block_educa_about_1'), null,
            ['maxfiles' => EDITOR_UNLIMITED_FILES, 'context' => $this->block->context]);
        $mform->setType('config_body', PARAM_RAW); // Cleaned when the block is displayed.

        $mform->addElement('filemanager', 'config_image', get_string('image', 'block_educa_about_1'), null,
            ['subdirs' => 0, 'maxfiles' => 1, 'areamaxbytes' => 10485760, 'accepted_types' => ['web_image']]);

        $mform->addElement('text', 'config_imagealt', get_string('imagealt', 'block_educa_about_1'));
        $mform->setType('config_imagealt', PARAM_TEXT);

        $radios = [
            $mform->createElement('radio', 'config_style', '', get_string('imageleft', 'block_educa_about_1'), 0),
            $mform->createElement('radio', 'config_style', '', get_string('imageright', 'block_educa_about_1'), 1),
        ];
        $mform->addGroup($radios, 'stylegroup', get_string('layout', 'block_educa_about_1'), [' '], false);
    }

    /**
     * Fills the draft file areas with the stored files.
     *
     * @param stdClass $defaults Block instance data.
     */
    public function set_data($defaults) {
        $draftid = file_get_submitted_draft_itemid('config_image');
        file_prepare_draft_area($draftid, $this->block->context->id, 'block_educa_about_1', 'content', 0,
            ['subdirs' => 0, 'maxfiles' => 1]);
        $defaults->config_image = $draftid;

        $body = $this->block->config->body ?? null;
        if ($body !== null) {
            $draftid = file_get_submitted_draft_itemid('config_body');
            $defaults->config_body = [
                'text' => file_prepare_draft_area($draftid, $this->block->context->id, 'block_educa_about_1', 'body', 0,
                    ['subdirs' => true], $body['text']),
                'format' => $body['format'],
                'itemid' => $draftid,
            ];
            // The parent would otherwise overwrite the prepared editor value.
            unset($this->block->config->body);
        }

        parent::set_data($defaults);

        if ($body !== null) {
            $this->block->config->body = $body;
        }
    }
}
