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
if (optional_param('install', 0, PARAM_BOOL) && data_submitted() && confirm_sesskey()) {
    $page = required_param('page', PARAM_ALPHA);
    $lang = optional_param('lang', 'en', PARAM_ALPHA) === 'bs' ? 'bs' : 'en';
    $count = installer::install($page, $lang, optional_param('settings', 0, PARAM_BOOL));
    redirect($home, get_string('demo_installed', 'local_educacore', $count));
}

// A picture for each card, from the pictures of the demo pages.
$pictures = ['academy' => 'group.jpg', 'school' => 'library.jpg', 'company' => 'meeting.jpg', 'health' => 'reading.jpg'];
$current = installer::current();
$pages = [];
foreach (array_keys(installer::PAGES) as $name) {
    $pages[] = [
        'name' => $name,
        'title' => get_string('demo_' . $name, 'local_educacore'),
        'text' => get_string('demo_' . $name . '_desc', 'local_educacore'),
        'picture' => (new moodle_url('/local/educacore/demo/' . ($pictures[$name] ?? 'group.jpg')))->out(false),
        'checked' => $name === ($current ?: 'academy'),
        'current' => $name === $current,
    ];
}
$bosnian = strpos(current_language(), 'bs') === 0;
$hascontent = content::exists();
$contentbutton = $hascontent
    ? [new moodle_url($PAGE->url, ['removecontent' => 1]), get_string('demo_content_remove', 'local_educacore')]
    : [new moodle_url($PAGE->url, ['content' => 1]), get_string('demo_content_install', 'local_educacore')];
$removepage = $current === '' ? '' : $OUTPUT->single_button(
    new moodle_url($PAGE->url, ['remove' => 1]),
    get_string('demo_remove', 'local_educacore')
);

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('demo', 'local_educacore'));
echo $OUTPUT->render_from_template('local_educacore/demo', [
    'action' => $PAGE->url->out(false),
    'sesskey' => sesskey(),
    // Moodle 5 has Bootstrap 5 and reports the class of Bootstrap 4 as outdated.
    'selectclass' => $CFG->branch >= 500 ? 'form-select' : 'custom-select',
    'pages' => $pages,
    'languages' => [
        ['code' => 'en', 'name' => 'English', 'selected' => !$bosnian],
        ['code' => 'bs', 'name' => 'Bosanski', 'selected' => $bosnian],
    ],
    'removepage' => $removepage,
    'contentbutton' => $OUTPUT->single_button($contentbutton[0], $contentbutton[1]),
    'hascontent' => $hascontent,
]);
echo $OUTPUT->footer();
