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
     * A CSS colour written as #rgb, #rrggbb or #rrggbbaa.
     *
     * @param mixed $value Typed value.
     * @return string The colour, or an empty string.
     */
    public static function colour($value): string {
        $value = trim((string) $value);
        return preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value) === 1 ? $value : '';
    }

    /**
     * Icons offered to editors. The key is stored, the value is the Font Awesome class.
     *
     * @return array
     */
    public static function icons(): array {
        $names = [
            'graduation-cap', 'book', 'users', 'user', 'trophy', 'star', 'heart', 'globe', 'envelope', 'phone',
            'map-marker', 'calendar', 'comments', 'certificate', 'check', 'cog', 'video-camera', 'laptop', 'bell',
            'bookmark', 'briefcase', 'camera', 'pencil', 'search', 'shield', 'thumbs-up', 'tags', 'home',
        ];
        $icons = [];
        foreach ($names as $name) {
            $icons[$name] = 'fa fa-' . $name;
        }
        return $icons;
    }
}
