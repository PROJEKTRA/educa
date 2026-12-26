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

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

use local_educacore\demo\content;
use local_educacore\demo\installer;

$defaults = [
    'page' => '',
    'lang' => 'en',
    'keep-settings' => false,
    'remove' => false,
    'content' => false,
    'remove-content' => false,
    'help' => false,
];
[$options, $unknown] = cli_get_params($defaults, ['h' => 'help']);
if ($unknown) {
    cli_error(get_string('cliunknowoption', 'core_admin', implode("\n  ", $unknown)));
}
if ($options['remove']) {
    installer::remove();
    cli_writeln('The demo home page has been removed.');
    exit(0);
}
if ($options['remove-content']) {
    \core\session\manager::set_user(get_admin());
    content::remove();
    cli_writeln('The sample categories, courses and people have been removed.');
    exit(0);
}
if ($options['content'] && !$options['help']) {
    // Before the page, so that its blocks find categories and courses.
    \core\session\manager::set_user(get_admin());
    $numbers = content::install($options['lang']);
    cli_writeln("Sample content: {$numbers['categories']} categories, {$numbers['courses']} courses, "
        . "{$numbers['teachers']} teachers and {$numbers['learners']} learners.");
    if ($options['page'] === '') {
        exit(0);
    }
}
if ($options['help'] || !isset(installer::PAGES[$options['page']])) {
    cli_writeln('Puts a demo home page on the front page of the site.

Options:
  --page=NAME       ' . implode(', ', array_keys(installer::PAGES)) . '
  --lang=CODE       en or bs, English by default
  --keep-settings   Leave the settings of the theme and of the front page alone
  --remove          Remove the demo page and put the settings back
  --content         Add sample categories, courses with pictures, teachers and learners (they cannot log in);
                    with --page the content comes first, alone it is all that is added
  --remove-content  Remove the sample categories, courses and people
  -h, --help        This text');
    exit($options['help'] ? 0 : 1);
}
\core\session\manager::set_user(get_admin());
$count = installer::install($options['page'], $options['lang'], !$options['keep-settings']);
cli_writeln($count . ' blocks added.');
