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
 * Turns the blocks of a site built with the Edumy theme into Educa blocks, or only reports what would happen.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');

use local_educacore\migration\edumy;

[$options, $unknown] = cli_get_params(['execute' => false, 'json' => '', 'help' => false], ['h' => 'help']);
if ($unknown) {
    cli_error(get_string('cliunknowoption', 'core_admin', implode("\n  ", $unknown)));
}
if ($options['help']) {
    cli_writeln('Turns the blocks of the Edumy theme on this site into Educa blocks.

Every block keeps its page, its place and its order. Settings are carried over by name; what has no place in
Educa is listed. Without --execute nothing is changed: the script only reports.

Run it while the blocks of the old theme are still installed, and make a backup of the database and of the
files first: the change cannot be undone by this script.

Options:
  --execute      Change the blocks. Without it the site is only read.
  --json=FILE    Also write the full report to this file.
  -h, --help     This text');
    exit(0);
}

\core\session\manager::set_user(get_admin());
$report = edumy::migrate((bool) $options['execute']);
$done = 0;
$skipped = 0;
foreach ($report as $entry) {
    if ($entry['reason'] !== '') {
        $skipped++;
        cli_writeln("#{$entry['id']} {$entry['from']}: skipped, {$entry['reason']}");
        continue;
    }
    $done++;
    $line = "#{$entry['id']} {$entry['from']} -> {$entry['to']}: {$entry['matched']} settings, {$entry['files']} files";
    if ($entry['unmatched']) {
        $line .= ', without a place: ' . implode(', ', $entry['unmatched']);
    }
    if ($entry['filesunmatched']) {
        $line .= ", {$entry['filesunmatched']} files left where they are";
    }
    foreach ($entry['notes']['gaps'] ?? [] as $gap) {
        $line .= ', to do by hand: ' . $gap;
    }
    cli_writeln($line);
}
if ($options['json'] !== '') {
    file_put_contents($options['json'], json_encode($report, JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE));
}
cli_writeln('');
cli_writeln($options['execute']
    ? "{$done} blocks changed, {$skipped} skipped."
    : "{$done} blocks can be changed, {$skipped} would be skipped. Nothing was changed; add --execute to change them.");
