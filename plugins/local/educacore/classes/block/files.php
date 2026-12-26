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
 * Serves the files uploaded to Educa blocks.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on block_html_pluginfile() from Moodle
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class files {
    /**
     * The file a pluginfile address points to. The first part of the path is the item id, as in every address of the blocks.
     *
     * @param string $component Component of the block.
     * @param int $contextid Block context.
     * @param string $filearea File area.
     * @param array $args Item id, folders and file name.
     * @return \stored_file|null
     */
    public static function find(string $component, int $contextid, string $filearea, array $args): ?\stored_file {
        $itemid = (int) array_shift($args);
        $filename = (string) array_pop($args);
        $filepath = $args ? '/' . implode('/', $args) . '/' : '/';
        $file = get_file_storage()->get_file($contextid, $component, $filearea, $itemid, $filepath, $filename);
        return $file && !$file->is_directory() ? $file : null;
    }

    /**
     * Checks access and sends a block file.
     *
     * @param string $component Component of the block.
     * @param array $areas File areas the block owns.
     * @param \stdClass $course Course.
     * @param \stdClass $birecord Block instance record.
     * @param \context $context Block context.
     * @param string $filearea Requested file area.
     * @param array $args Path and file name.
     * @param bool $forcedownload Whether to force the download.
     * @param array $options Send options.
     */
    public static function serve(
        string $component,
        array $areas,
        $course,
        $birecord,
        $context,
        $filearea,
        $args,
        $forcedownload,
        array $options = []
    ): void {
        global $CFG, $USER;

        if ($context->contextlevel != CONTEXT_BLOCK) {
            send_file_not_found();
        }
        if ($context->get_course_context(false)) {
            require_course_login($course);
        } else if ($CFG->forcelogin) {
            require_login();
        } else {
            $parent = $context->get_parent_context();
            $missingcategory = $parent->contextlevel == CONTEXT_COURSECAT
                && !\core_course_category::get($parent->instanceid, IGNORE_MISSING);
            if ($missingcategory) {
                send_file_not_found();
            } else if ($parent->contextlevel == CONTEXT_USER && $parent->instanceid != $USER->id) {
                send_file_not_found();
            }
        }
        if (!in_array($filearea, $areas, true)) {
            send_file_not_found();
        }

        $file = self::find($component, (int) $context->id, $filearea, $args);
        if (!$file) {
            send_file_not_found();
        }

        $parent = \context::instance_by_id($birecord->parentcontextid, IGNORE_MISSING);
        if (!$parent || $parent->contextlevel == CONTEXT_USER) {
            $forcedownload = true;
        }

        \core\session\manager::write_close();
        send_stored_file($file, null, 0, $forcedownload, $options);
    }
}
