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

namespace local_projektra_formbuilder;

/**
 * Tests of storing forms and submissions.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_projektra_formbuilder\manager
 * @covers     \local_projektra_formbuilder\privacy\provider
 */
final class manager_test extends \advanced_testcase {
    /**
     * A valid submission is stored, an invalid one is not.
     */
    public function test_submit(): void {
        global $DB;
        $this->resetAfterTest();
        $id = manager::create_form('Contact', "text|name|Name|1\nemail|mail|Mail|1");
        $form = $DB->get_record('local_projektra_forms', ['id' => $id], '*', MUST_EXIST);

        $this->assertNotEmpty(manager::submit($form, ['name' => '', 'mail' => 'a@example.com'], 0));
        $this->assertSame(0, $DB->count_records('local_projektra_formsubs'));

        $this->assertSame([], manager::submit($form, ['name' => 'Ann', 'mail' => 'a@example.com'], 0));
        $row = $DB->get_record('local_projektra_formsubs', ['formid' => $id], '*', MUST_EXIST);
        $this->assertSame('Ann', json_decode($row->data, true)['name']);
    }

    /**
     * After the hourly limit no further submission is stored.
     */
    public function test_hourly_limit(): void {
        global $DB;
        $this->resetAfterTest();
        $id = manager::create_form('Contact', 'text|name|Name|1');
        $form = $DB->get_record('local_projektra_forms', ['id' => $id], '*', MUST_EXIST);
        for ($i = 0; $i < manager::HOURLYLIMIT; $i++) {
            $DB->insert_record('local_projektra_formsubs', (object) [
                'formid' => $id,
                'userid' => 0,
                'data' => '{}',
                'timecreated' => time(),
            ]);
        }
        $this->assertSame(['form' => 'toomany'], manager::submit($form, ['name' => 'Ann'], 0));
        $this->assertSame(manager::HOURLYLIMIT, $DB->count_records('local_projektra_formsubs'));
    }

    /**
     * Deleting a form deletes its submissions.
     */
    public function test_delete_form(): void {
        global $DB;
        $this->resetAfterTest();
        $id = manager::create_form('Contact', 'text|name|Name|1');
        $form = $DB->get_record('local_projektra_forms', ['id' => $id], '*', MUST_EXIST);
        manager::submit($form, ['name' => 'Ann'], 0);
        manager::delete_form($id);
        $this->assertSame(0, $DB->count_records('local_projektra_forms'));
        $this->assertSame(0, $DB->count_records('local_projektra_formsubs'));
    }

    /**
     * The submissions of a user are found and deleted through the privacy provider; those of others stay.
     */
    public function test_privacy_provider(): void {
        global $DB;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $id = manager::create_form('Contact', 'text|name|Name|1');
        $form = $DB->get_record('local_projektra_forms', ['id' => $id], '*', MUST_EXIST);
        manager::submit($form, ['name' => 'Ann'], (int) $user->id);
        manager::submit($form, ['name' => 'Bob'], (int) $other->id);

        $context = \context_system::instance();
        $list = privacy\provider::get_contexts_for_userid($user->id);
        $this->assertSame([$context->id], array_map('intval', $list->get_contextids()));

        $approved = new \core_privacy\local\request\approved_contextlist($user, 'local_projektra_formbuilder', [$context->id]);
        privacy\provider::delete_data_for_user($approved);
        $this->assertFalse($DB->record_exists('local_projektra_formsubs', ['userid' => $user->id]));
        $this->assertTrue($DB->record_exists('local_projektra_formsubs', ['userid' => $other->id]));
    }
}
