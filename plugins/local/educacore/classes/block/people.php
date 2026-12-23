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
 * The people a person field offers to someone who may not search all users.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class people {
    /** @var int Highest number of participants listed. */
    private const MAXPEOPLE = 500;

    /**
     * The saved people, the current user and, in a course, the participants the current user may see.
     *
     * @param \context $context Context of the block.
     * @param array $saved Ids already chosen; they must stay, or saving the form would drop them.
     * @return array User id => name, ready for a form.
     */
    public static function choices(\context $context, array $saved): array {
        global $DB, $USER;

        $ids = array_filter(array_map('intval', $saved));
        $ids[] = (int) $USER->id;
        $coursecontext = $context->get_course_context(false);
        if (
            $coursecontext && $coursecontext->instanceid != SITEID
            && has_capability('moodle/course:viewparticipants', $coursecontext)
        ) {
            $groups = 0;
            $course = get_course($coursecontext->instanceid);
            if (
                groups_get_course_groupmode($course) == SEPARATEGROUPS
                && !has_capability('moodle/site:accessallgroups', $coursecontext)
            ) {
                $groups = array_keys(groups_get_all_groups($course->id, $USER->id));
            }
            if ($groups !== []) {
                $enrolled = get_enrolled_users($coursecontext, '', $groups, 'u.id', 'u.id', 0, self::MAXPEOPLE, true);
                $ids = array_merge($ids, array_keys($enrolled));
            }
        }

        $choices = [];
        foreach ($DB->get_records_list('user', 'id', array_unique($ids)) as $user) {
            if (!$user->deleted) {
                $choices[$user->id] = s(fullname($user));
            }
        }
        \core_collator::asort($choices);
        return $choices;
    }
}
