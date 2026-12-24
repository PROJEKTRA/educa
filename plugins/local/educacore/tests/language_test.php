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

namespace local_educacore;

/**
 * Educa speaks English and Bosnian: every text exists in both languages.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class language_test extends \advanced_testcase {
    /** @var string Names and loanwords that are the same in both languages. */
    private const SAME = '/^(\[Educa\] )?(Educa|Hero( \d)?|Parallax|Slider|Video)$/';

    /**
     * No text is missing in Bosnian, left in English, or uses other placeholders.
     */
    public function test_english_and_bosnian_are_complete(): void {
        $problems = [];
        $checked = 0;
        foreach ($this->folders() as $component => $folder) {
            $english = $this->strings("{$folder}/lang/en/{$component}.php");
            $bosnian = $this->strings("{$folder}/lang/bs/{$component}.php");
            foreach (array_keys(array_diff_key($english, $bosnian) + array_diff_key($bosnian, $english)) as $key) {
                $problems[] = "{$component}: {$key} exists in one language only";
            }
            foreach (array_intersect_key($english, $bosnian) as $key => $text) {
                $checked++;
                if ($text === $bosnian[$key] && preg_match('/[a-z]{4}/i', $text) && !preg_match(self::SAME, $text)) {
                    $problems[] = "{$component}: {$key} is not translated";
                }
                if ($this->placeholders($text) !== $this->placeholders($bosnian[$key])) {
                    $problems[] = "{$component}: {$key} has other placeholders";
                }
            }
        }
        $this->assertGreaterThan(0, $checked);
        $this->assertSame('', implode("\n", $problems), count($problems) . ' problems found');
    }

    /**
     * The folders of all installed Educa plugins.
     *
     * @return string[] Folders by component.
     */
    private function folders(): array {
        $folders = [];
        foreach (['block' => 'educa_', 'local' => 'educacore', 'theme' => 'educa'] as $type => $prefix) {
            foreach (\core_component::get_plugin_list($type) as $name => $folder) {
                if (strpos($name, $prefix) === 0) {
                    $folders["{$type}_{$name}"] = $folder;
                }
            }
        }
        $builder = \core_component::get_plugin_directory('local', 'projektra_formbuilder');
        return $builder ? $folders + ['local_projektra_formbuilder' => $builder] : $folders;
    }

    /**
     * The texts of one language file.
     *
     * @param string $file Path of the file.
     * @return string[] Texts by key, empty when there is no such file.
     */
    private function strings(string $file): array {
        $string = [];
        if (is_readable($file)) {
            include($file);
        }
        return $string;
    }

    /**
     * The placeholders of a text in alphabetical order.
     *
     * @param string $text The text.
     * @return string[]
     */
    private function placeholders(string $text): array {
        preg_match_all('/\{\$a[^}]*\}/', $text, $matches);
        $found = $matches[0];
        sort($found);
        return $found;
    }
}
