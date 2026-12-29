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

namespace local_projektra_formbuilder\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider: submissions of logged-in users are personal data in the system context.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describes the stored data.
     *
     * @param collection $collection Collection to extend.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_projektra_formsubs', [
            'formid' => 'privacy:metadata:formid',
            'userid' => 'privacy:metadata:userid',
            'data' => 'privacy:metadata:data',
            'timecreated' => 'privacy:metadata:timecreated',
        ], 'privacy:metadata');
        $collection->add_external_location_link('captcha', [
            'answer' => 'privacy:metadata:captcha:answer',
            'address' => 'privacy:metadata:captcha:address',
        ], 'privacy:metadata:captcha');
        return $collection;
    }

    /**
     * The system context when the user has submitted a form.
     *
     * @param int $userid User id.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        $sql = 'SELECT ctx.id FROM {context} ctx
                  WHERE ctx.contextlevel = :level
                    AND EXISTS (SELECT 1 FROM {local_projektra_formsubs} s WHERE s.userid = :userid)';
        $contextlist->add_from_sql($sql, ['level' => CONTEXT_SYSTEM, 'userid' => $userid]);
        return $contextlist;
    }

    /**
     * Users that have submitted a form.
     *
     * @param userlist $userlist Userlist to extend.
     */
    public static function get_users_in_context(userlist $userlist): void {
        if ($userlist->get_context()->contextlevel == CONTEXT_SYSTEM) {
            $userlist->add_from_sql('userid', 'SELECT userid FROM {local_projektra_formsubs} WHERE userid <> 0', []);
        }
    }

    /**
     * Exports the submissions of the user.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $userid = $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel != CONTEXT_SYSTEM) {
                continue;
            }
            $export = [];
            foreach ($DB->get_records('local_projektra_formsubs', ['userid' => $userid], 'timecreated ASC') as $row) {
                $export[] = (object) [
                    'formid' => $row->formid,
                    'data' => json_decode($row->data, true),
                    'timecreated' => \core_privacy\local\request\transform::datetime($row->timecreated),
                ];
            }
            if ($export) {
                writer::with_context($context)->export_data(['local_projektra_formbuilder'], (object) ['submissions' => $export]);
            }
        }
    }

    /**
     * Deletes all submissions.
     *
     * @param \context $context Context.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        global $DB;

        if ($context->contextlevel == CONTEXT_SYSTEM) {
            $DB->delete_records('local_projektra_formsubs');
        }
    }

    /**
     * Deletes the submissions of the user.
     *
     * @param approved_contextlist $contextlist Approved contexts.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;

        foreach ($contextlist->get_contexts() as $context) {
            if ($context->contextlevel == CONTEXT_SYSTEM) {
                $DB->delete_records('local_projektra_formsubs', ['userid' => $contextlist->get_user()->id]);
            }
        }
    }

    /**
     * Deletes the submissions of the approved users.
     *
     * @param approved_userlist $userlist Approved users.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;

        if ($userlist->get_context()->contextlevel != CONTEXT_SYSTEM || !$userlist->get_userids()) {
            return;
        }
        [$insql, $params] = $DB->get_in_or_equal($userlist->get_userids(), SQL_PARAMS_NAMED);
        $DB->delete_records_select('local_projektra_formsubs', "userid $insql", $params);
    }
}
