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
 * Cleaning of values typed into block settings before they reach a page.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class safe {
    /**
     * An address that may be placed in a link: web, mail and phone addresses and addresses on this site.
     *
     * @param mixed $value Typed value.
     * @return string The address, or an empty string when it is not allowed.
     */
    public static function url($value): string {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        $allowed = preg_match('~^(https?://|mailto:|tel:|/(?!/)|#)~i', $value) === 1;
        return $allowed ? clean_param($value, PARAM_URL) : '';
    }

    /**
     * A CSS colour written as #rgb, #rrggbb, #rrggbbaa, rgb(1, 2, 3) or rgba(1, 2, 3, 0.4).
     *
     * @param mixed $value Typed value.
     * @return string The colour, or an empty string.
     */
    public static function colour($value): string {
        $value = trim((string) $value);
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value) === 1) {
            return $value;
        }
        $number = '\s*(25[0-5]|2[0-4]\d|1?\d?\d)\s*';
        $alpha = '\s*(0|1|0?\.\d{1,3})\s*';
        $pattern = "/^(rgb\({$number},{$number},{$number}\)|rgba\({$number},{$number},{$number},{$alpha}\))$/i";
        return preg_match($pattern, $value) === 1 ? $value : '';
    }

    /**
     * How light a colour is, from 0 (black) to 1 (white). A colour that lets the ground through is seen on white.
     *
     * @param string $colour Colour accepted by colour().
     * @return float Relative luminance as in WCAG.
     */
    public static function luminance(string $colour): float {
        if ($colour[0] === '#') {
            $hex = substr($colour, 1);
            $hex = strlen($hex) === 3 ? preg_replace('/./', '$0$0', $hex) : $hex;
            $parts = array_map('hexdec', str_split($hex, 2));
            $alpha = ($parts[3] ?? 255) / 255;
        } else {
            preg_match_all('/[0-9.]+/', $colour, $matches);
            $parts = array_map('floatval', $matches[0]);
            $alpha = $parts[3] ?? 1;
        }
        $light = 0;
        foreach ([0.2126, 0.7152, 0.0722] as $i => $weight) {
            $value = ($parts[$i] * $alpha + 255 * (1 - $alpha)) / 255;
            $light += $weight * ($value <= 0.04045 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4));
        }
        return $light;
    }

    /**
     * The colour mode whose text can be read on a chosen background.
     *
     * @param string $colour Colour accepted by colour(), or an empty string.
     * @return array Empty without a colour, otherwise 'scheme' (light or dark) and 'strong': only plain black or white will do.
     */
    public static function ground(string $colour): array {
        if ($colour === '') {
            return [];
        }
        $light = self::luminance($colour);
        // White has the better contrast below 0.179. The softer text of the two modes needs a darker or a lighter ground.
        return ['scheme' => $light > 0.179 ? 'light' : 'dark', 'strong' => $light > 0.09 && $light < 0.56];
    }

    /**
     * The icons drawn for Educa: the names of the pictures in pix/icons.
     *
     * @return string[]
     */
    public static function own_icons(): array {
        return [
            'apple', 'bell', 'book', 'calendar', 'camera', 'cap', 'certificate', 'chart', 'chat', 'check', 'clock',
            'compass', 'drop', 'flag', 'flask', 'folder', 'gift', 'globe', 'headphones', 'heart', 'home', 'laptop',
            'leaf', 'lightbulb', 'mail', 'map-pin', 'music', 'open-book', 'pencil', 'people', 'person', 'phone',
            'play', 'search', 'shield', 'star', 'sun', 'target', 'trophy', 'video',
        ];
    }

    /**
     * Icons offered to editors. The key is stored, the value is the class of the icon: one of Font Awesome,
     * or one of the icons drawn for Educa (their keys begin with educa-).
     *
     * @return array
     */
    public static function icons(): array {
        $names = [
            'graduation-cap', 'book', 'users', 'user', 'trophy', 'star', 'heart', 'globe', 'envelope', 'phone',
            'map-marker', 'calendar', 'comments', 'certificate', 'check', 'cog', 'video-camera', 'laptop', 'bell',
            'bookmark', 'briefcase', 'camera', 'pencil', 'search', 'shield', 'thumbs-up', 'tags', 'home',
            'award', 'medal', 'lightbulb', 'rocket', 'code', 'database', 'chart-line', 'chart-pie', 'chart-simple',
            'palette', 'music', 'flask', 'microscope', 'atom', 'calculator', 'language', 'school', 'building-columns',
            'chalkboard', 'chalkboard-user', 'address-card', 'clock', 'hourglass-half', 'infinity', 'gift', 'handshake',
            'headphones', 'microphone', 'mobile-screen', 'desktop', 'wifi', 'cloud', 'lock', 'key', 'leaf', 'seedling',
            'heart-pulse', 'stethoscope', 'scale-balanced', 'gavel', 'truck', 'utensils', 'person-running', 'futbol',
            'dumbbell', 'car', 'plane', 'ship', 'hammer', 'wrench', 'gears', 'puzzle-piece', 'brain', 'robot',
            'file-lines', 'clipboard-check', 'list-check', 'credit-card', 'coins', 'percent', 'headset',
            'circle-question', 'circle-info', 'circle-play', 'newspaper', 'quote-left',
        ];
        $icons = [];
        foreach ($names as $name) {
            $icons[$name] = 'fa fa-' . $name;
        }
        foreach (self::own_icons() as $name) {
            // The class fa-fw gives the icon the fixed width the styles of the blocks expect of an icon.
            $icons['educa-' . $name] = 'educa-icon fa-fw educa-icon-' . $name;
        }
        return $icons;
    }
}
