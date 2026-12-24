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
 * Receipt of one payment of the current user, ready to print.
 *
 * @package    block_educa_myorders
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
require_once($CFG->dirroot . '/blocks/educa_myorders/block_educa_myorders.php');

$id = required_param('id', PARAM_INT);

require_login(null, false);
if (isguestuser()) {
    throw new moodle_exception('noguest');
}
$PAGE->set_context(context_system::instance());
$PAGE->set_url('/blocks/educa_myorders/receipt.php', ['id' => $id]);
$PAGE->set_pagelayout('popup');
$PAGE->set_title(get_string('receipt', 'block_educa_myorders'));

$data = block_educa_myorders::receipt_data($id);
$PAGE->requires->js_amd_inline("document.querySelector('[data-educa-print]').addEventListener('click', () => window.print());");

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('block_educa_myorders/receipt', $data);
echo $OUTPUT->footer();
