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

/**
 * Handles an editor field of a block together with the files placed in it.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class editor {
    /**
     * Fills the editor of the settings form with the stored text and files.
     *
     * @param \stdClass $defaults Form defaults.
     * @param \stdClass|null $config Stored block configuration.
     * @param string $field Name of the stored field, without the config_ prefix.
     * @param \context $context Block context.
     * @param string $component Component that owns the files.
     * @param string $area File area.
     * @param int $itemid Item id of the files.
     */
    public static function prepare(
        \stdClass $defaults,
        ?\stdClass $config,
        string $field,
        \context $context,
        string $component,
        string $area,
        int $itemid = 0
    ): void {
        $stored = $config->$field ?? null;
        if (!is_array($stored) || !isset($stored['text'])) {
            return;
        }
        $draftid = file_get_submitted_draft_itemid('config_' . $field);
        $options = ['subdirs' => true];
        $text = file_prepare_draft_area($draftid, $context->id, $component, $area, $itemid, $options, $stored['text']);
        $key = 'config_' . $field;
        $defaults->$key = ['text' => $text, 'format' => $stored['format'] ?? FORMAT_HTML, 'itemid' => $draftid];
    }

    /**
     * Replaces the submitted editor value with the text and format to store, and saves the files.
     *
     * @param \stdClass $config Submitted configuration.
     * @param string $field Name of the field.
     * @param \context $context Block context.
     * @param string $component Component that owns the files.
     * @param string $area File area.
     * @param int $itemid Item id of the files.
     */
    public static function save(
        \stdClass $config,
        string $field,
        \context $context,
        string $component,
        string $area,
        int $itemid = 0
    ): void {
        $submitted = $config->$field ?? null;
        if (!is_array($submitted) || !isset($submitted['itemid'])) {
            return;
        }
        $options = ['subdirs' => true];
        $draftid = $submitted['itemid'];
        $text = file_save_draft_area_files($draftid, $context->id, $component, $area, $itemid, $options, $submitted['text']);
        $config->$field = ['text' => $text, 'format' => $submitted['format']];
    }
}
