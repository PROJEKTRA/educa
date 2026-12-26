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
 * Saves the rating of the current user for a course.
 *
 * @package    block_educa_course_rating
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('courseid', PARAM_INT);
$value = required_param('rating', PARAM_INT);

$course = get_course($courseid);
require_login($course);
require_sesskey();
$context = context_course::instance($course->id);
require_capability('block/educa_course_rating:rate', $context);
if (!is_enrolled($context, $USER, '', true)) {
    throw new \moodle_exception('notenrolled', 'enrol');
}

\block_educa_course_rating\rating::save($course->id, $USER->id, $value);
redirect(
    new moodle_url('/course/view.php', ['id' => $course->id]),
    get_string('ratingsaved', 'block_educa_course_rating'),
    null,
    \core\output\notification::NOTIFY_SUCCESS
);
