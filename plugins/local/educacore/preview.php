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
 * Shows one block alone, with its stored settings or with the settings of the form as they are being filled in.
 *
 * The live editor of the theme shows this page in a frame beside the settings form. Nothing is stored here.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/blocklib.php');
require_once($CFG->libdir . '/filelib.php');

$id = required_param('id', PARAM_INT);
$record = $DB->get_record('block_instances', ['id' => $id], '*', MUST_EXIST);
$parent = context::instance_by_id($record->parentcontextid);
$coursecontext = $parent->get_course_context(false);
if ($coursecontext) {
    require_login($coursecontext->instanceid, false);
} else {
    require_login(null, false);
}

$PAGE->set_url('/local/educacore/preview.php', ['id' => $id]);
$PAGE->set_context($parent);
$PAGE->set_pagelayout('embedded');
$PAGE->set_title(get_string('preview_title', 'local_educacore'));
$PAGE->add_body_class('educa-preview');

$block = block_instance($record->blockname, $record, $PAGE);
if (!$block instanceof \local_educacore\block\base) {
    throw new moodle_exception('preview_notsupported', 'local_educacore');
}
if (!$block->user_can_edit()) {
    throw new required_capability_exception($block->context, 'moodle/block:edit', 'nopermissions', '');
}

if (data_submitted() && confirm_sesskey()) {
    $values = [];
    foreach ((array) data_submitted() as $name => $value) {
        if (strpos($name, 'config_') === 0) {
            $values[substr($name, strlen('config_'))] = $value;
        }
    }
    $block->preview($values);
} else if ($block instanceof \local_educacore\block\items_block) {
    // The settings form of a block that was never configured holds its example content: the preview shows the same.
    $block->use_sample();
}
// The next preview must not wait for this one: nothing below writes to the session.
\core\session\manager::write_close();

$region = clean_param($record->defaultregion, PARAM_ALPHANUMEXT);
$contents = new block_contents([
    'id' => 'inst' . $id,
    'class' => 'block_' . $record->blockname . ' block',
    'data-block' => $record->blockname,
    'data-instance-id' => $id,
]);
$contents->blockinstanceid = $id;
$contents->content = $block->get_content()->text ?? '';

echo $OUTPUT->header();
$attributes = ['class' => 'block-region', 'data-blockregion' => $region];
$html = html_writer::tag('aside', $OUTPUT->block($contents, $region), $attributes);
echo html_writer::div($html, 'educa-region educa-region--' . $region);
echo $OUTPUT->footer();
