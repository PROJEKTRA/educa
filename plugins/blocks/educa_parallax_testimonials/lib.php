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
 * Library functions of the block.
 *
 * @package    block_educa_parallax_testimonials
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Serves the files of the block.
 *
 * @param stdClass $course Course.
 * @param stdClass $birecord Block instance record.
 * @param context $context Block context.
 * @param string $filearea File area.
 * @param array $args Path and file name.
 * @param bool $forcedownload Whether to force the download.
 * @param array $options Send options.
 */
function block_educa_parallax_testimonials_pluginfile(
    $course,
    $birecord,
    $context,
    $filearea,
    $args,
    $forcedownload,
    array $options = []
) {
    $serve = '\local_educacore\block\files::serve';
    $serve(
        'block_educa_parallax_testimonials',
        ['image', 'avatar'],
        $course,
        $birecord,
        $context,
        $filearea,
        $args,
        $forcedownload,
        $options
    );
}
