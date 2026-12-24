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
 * My orders block.
 *
 * @package    block_educa_myorders
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * My orders block, described by a schema.
 *
 * @package    block_educa_myorders
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_myorders extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'title' => ['type' => 'text'],
            ],
        ];
    }

    /**
     * The payments of the current user, newest first.
     *
     * @return array
     */
    protected function template_data(): array {
        global $DB, $USER;

        $data = parent::template_data();
        $data['loggedin'] = isloggedin() && !isguestuser();
        $data['orders'] = [];
        if (!$data['loggedin']) {
            return $data;
        }
        $payments = $DB->get_records('payments', ['userid' => $USER->id], 'timecreated DESC', '*', 0, 12);
        $sold = self::describe_payments($payments);
        foreach ($payments as $payment) {
            $data['orders'][] = $sold[$payment->id] + [
                'date' => userdate($payment->timecreated, get_string('strftimedatefullshort', 'langconfig')),
                'amount' => \core_payment\helper::get_cost_as_string((float) $payment->amount, $payment->currency),
                'receipt' => (new \moodle_url('/blocks/educa_myorders/receipt.php', ['id' => $payment->id]))->out(false),
            ];
        }
        $data['hasorders'] = !empty($data['orders']);
        return $data;
    }

    /**
     * What was paid for: the name of the course, with a link if the user may see it, or the kind of payment.
     *
     * @param \stdClass[] $payments Records of the payments.
     * @return array[] Name, ready for output, and address by payment id.
     */
    public static function describe_payments(array $payments): array {
        global $DB;

        // The paid courses are read for all payments together.
        $enrolids = [];
        foreach ($payments as $payment) {
            if ($payment->component === 'enrol_fee') {
                $enrolids[] = $payment->itemid;
            }
        }
        $enrolments = $enrolids ? $DB->get_records_list('enrol', 'id', $enrolids, '', 'id, courseid') : [];
        $courses = self::load_courses(array_column($enrolments, 'courseid'));
        $sold = [];
        foreach ($payments as $payment) {
            $name = get_string('pluginname', $payment->component);
            $url = '';
            if ($payment->component === 'enrol_fee') {
                $courseid = $enrolments[$payment->itemid]->courseid ?? 0;
                $course = $courses[$courseid] ?? null;
                if ($course && \core_course_category::can_view_course_info($course)) {
                    $name = format_string($course->fullname, true, ['context' => \context_course::instance($course->id)]);
                    $url = (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false);
                }
            }
            $sold[$payment->id] = ['name' => $name, 'url' => $url];
        }
        return $sold;
    }

    /**
     * Data of the receipt of a payment of the current user.
     *
     * @param int $id Payment id.
     * @return array
     */
    public static function receipt_data(int $id): array {
        global $DB, $OUTPUT, $SITE, $USER;

        // The payment of somebody else is answered like one that does not exist.
        $payment = $DB->get_record('payments', ['id' => $id, 'userid' => $USER->id]);
        if (!$payment) {
            throw new \moodle_exception('noreceipt', 'block_educa_myorders');
        }
        $config = get_config('block_educa_myorders');
        $lines = function (string $text): array {
            return array_values(array_filter(array_map('trim', preg_split('/\R/', $text)), 'strlen'));
        };
        $logo = $OUTPUT->get_logo_url();
        return [
            'number' => $payment->id,
            'date' => userdate($payment->timecreated, get_string('strftimedate', 'langconfig')),
            'buyer' => fullname($USER),
            'email' => $USER->email,
            'name' => self::describe_payments([$payment->id => $payment])[$payment->id]['name'],
            'amount' => \core_payment\helper::get_cost_as_string((float) $payment->amount, $payment->currency),
            'logo' => $logo ? $logo->out(false) : '',
            'site' => format_string($SITE->fullname, true, ['context' => \context_system::instance()]),
            'seller' => $lines((string) ($config->seller ?? '')),
            'note' => $lines((string) ($config->receiptnote ?? '')),
        ];
    }

    /**
     * The block has settings: the seller and the note on the receipts.
     *
     * @return bool
     */
    public function has_config() {
        return true;
    }
}
