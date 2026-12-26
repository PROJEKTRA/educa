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

namespace block_educa_myorders;

/**
 * Integration test of the My orders block.
 *
 * @package    block_educa_myorders
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class block_test extends \advanced_testcase {
    /**
     * Renders the block with the given configuration.
     *
     * @param array $config Block configuration.
     * @return string
     */
    private function render_block(array $config): string {
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_myorders', [
            'parentcontextid' => \context_system::instance()->id,
            'configdata' => base64_encode(serialize((object) $config)),
        ]);
        return block_instance('educa_myorders', $record, $page)->get_content()->text;
    }

    /**
     * A user sees only their own payments, with a safe course name.
     */
    public function test_only_own_payments_are_shown(): void {
        global $CFG, $DB;
        $this->resetAfterTest();
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->dirroot . '/blocks/educa_myorders/block_educa_myorders.php');
        $generator = $this->getDataGenerator();
        $course = $generator->create_course(['fullname' => 'Paid<script>x</script> course']);
        $instanceid = $DB->get_field('enrol', 'id', ['courseid' => $course->id, 'enrol' => 'manual']);
        $account = $generator->get_plugin_generator('core_payment')->create_payment_account(['name' => 'Account']);
        $mine = $generator->create_user();
        $other = $generator->create_user();
        foreach ([[$mine, '123.00'], [$other, '777.00']] as [$user, $amount]) {
            $DB->insert_record('payments', (object) [
                'component' => 'enrol_fee',
                'paymentarea' => 'fee',
                'itemid' => $instanceid,
                'userid' => $user->id,
                'amount' => $amount,
                'currency' => 'EUR',
                'accountid' => $account->get('id'),
                'gateway' => 'paypal',
                'timecreated' => time(),
                'timemodified' => time(),
            ]);
        }

        $this->setUser($mine);
        $page = new \moodle_page();
        $page->set_url('/');
        $record = $this->getDataGenerator()->create_block('educa_myorders', [
            'parentcontextid' => \context_system::instance()->id,
        ]);
        $html = block_instance('educa_myorders', $record, $page)->get_content()->text;
        $this->assertStringContainsString('123', $html);
        $this->assertStringContainsString('Paid', $html);
        $this->assertStringNotContainsString('777', $html);
        $this->assertStringNotContainsString('<script', $html);

        // The receipt names the seller of the settings; the one of somebody else cannot be opened.
        set_config('seller', "Academy Ltd\n\n1 <b>Sample</b> Street", 'block_educa_myorders');
        $payment = $DB->get_field('payments', 'id', ['userid' => $mine->id]);
        $this->assertStringContainsString('receipt.php?id=' . $payment, $html);
        $data = \block_educa_myorders::receipt_data((int) $payment);
        $this->assertSame(['Academy Ltd', '1 <b>Sample</b> Street'], $data['seller']);
        $receipt = $page->get_renderer('core')->render_from_template('block_educa_myorders/receipt', $data);
        $this->assertStringContainsString('123', $receipt);
        $this->assertStringContainsString(fullname($mine), $receipt);
        $this->assertStringNotContainsString('<b>Sample', $receipt);
        $this->assertStringNotContainsString('<script', $receipt);
        $foreign = (int) $DB->get_field('payments', 'id', ['userid' => $other->id]);
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('noreceipt', 'block_educa_myorders'));
        \block_educa_myorders::receipt_data($foreign);
    }
}
