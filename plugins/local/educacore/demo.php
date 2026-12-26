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
 * Puts one of the demo home pages on the front page, or takes it away.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_educacore\demo\content;
use local_educacore\demo\installer;

admin_externalpage_setup('local_educacore_demo');
require_capability('moodle/site:config', context_system::instance());

$home = new moodle_url('/', ['redirect' => 0]);
if (optional_param('remove', 0, PARAM_BOOL) && data_submitted() && confirm_sesskey()) {
    installer::remove();
    redirect($PAGE->url, get_string('demo_removed', 'local_educacore'));
}
if (optional_param('content', 0, PARAM_BOOL) && data_submitted() && confirm_sesskey()) {
    // Twelve courses with pictures and enrolments take longer than an ordinary page.
    core_php_time_limit::raise(300);
    $counts = content::install(strpos(current_language(), 'bs') === 0 ? 'bs' : 'en');
    redirect($PAGE->url, get_string('demo_content_installed', 'local_educacore', (object) $counts));
}
if (optional_param('removecontent', 0, PARAM_BOOL) && data_submitted() && confirm_sesskey()) {
    core_php_time_limit::raise(300);
    content::remove();
    redirect($PAGE->url, get_string('demo_content_removed', 'local_educacore'));
}
$form = new \local_educacore\form\demo($PAGE->url);
if ($data = $form->get_data()) {
    $count = installer::install($data->page, $data->lang, !empty($data->settings));
    redirect($home, get_string('demo_installed', 'local_educacore', $count));
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('demo', 'local_educacore'));
echo html_writer::tag('p', get_string('demo_intro', 'local_educacore'));
echo html_writer::tag('p', get_string('demo_samples', 'local_educacore'));
$form->display();
if (installer::current() !== '') {
    $remove = new moodle_url($PAGE->url, ['remove' => 1]);
    echo html_writer::tag('p', get_string('demo_removeinfo', 'local_educacore'));
    echo $OUTPUT->single_button($remove, get_string('demo_remove', 'local_educacore'));
}
echo $OUTPUT->heading(get_string('demo_content', 'local_educacore'), 3);
if (content::exists()) {
    echo html_writer::tag('p', get_string('demo_content_removeinfo', 'local_educacore'));
    $button = new moodle_url($PAGE->url, ['removecontent' => 1]);
    echo $OUTPUT->single_button($button, get_string('demo_content_remove', 'local_educacore'));
} else {
    echo html_writer::tag('p', get_string('demo_content_info', 'local_educacore'));
    $button = new moodle_url($PAGE->url, ['content' => 1]);
    echo $OUTPUT->single_button($button, get_string('demo_content_install', 'local_educacore'));
}
echo $OUTPUT->footer();
