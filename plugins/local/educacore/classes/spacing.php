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
 * Turns the appearance settings of an Educa block into safe output.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class spacing {
    /** @var int Largest margin, in pixels, in either direction. */
    private const LIMIT = 200;

    /** @var int Difference between two neighbouring margin choices. */
    private const STEP = 5;

    /**
     * Choices offered for a margin setting.
     *
     * The value '0' keeps the theme default and 'zero' forces no margin.
     *
     * @param string $defaultlabel Label of the default choice.
     * @return array
     */
    public static function options(string $defaultlabel): array {
        $options = [];
        for ($px = -self::LIMIT; $px <= self::LIMIT; $px += self::STEP) {
            if ($px === 0) {
                $options['0'] = $defaultlabel;
                $options['zero'] = '0';
            } else {
                $options[(string) $px] = (string) $px;
            }
        }
        return $options;
    }

    /**
     * Inline style for the margins. Anything the form does not offer is ignored.
     *
     * @param \stdClass|null $config Block configuration.
     * @return string
     */
    public static function margin_style(?\stdClass $config): string {
        $style = '';
        foreach (['margin_top' => 'margin-top', 'margin_bottom' => 'margin-bottom'] as $key => $property) {
            $value = (string) ($config->$key ?? '0');
            if ($value === 'zero') {
                $style .= $property . ':0px;';
                continue;
            }
            $px = (int) $value;
            if ((string) $px === $value && $px !== 0 && abs($px) <= self::LIMIT && $px % self::STEP === 0) {
                $style .= $property . ':' . $px . 'px;';
            }
        }
        return $style;
    }

    /**
     * Custom CSS classes, reduced to characters allowed in class names.
     *
     * @param \stdClass|null $config Block configuration.
     * @return string
     */
    public static function css_class(?\stdClass $config): string {
        return trim(preg_replace('/[^A-Za-z0-9_ -]+/', '', (string) ($config->css_class ?? '')));
    }
}
