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

namespace theme_educa\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\writer;

/**
 * Privacy provider: the number of views of a profile is kept as a preference of its owner.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\user_preference_provider {
    /**
     * Describes the stored data.
     *
     * @param collection $collection Collection to add to.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_user_preference('theme_educa_profileviews', 'privacy:metadata:preference:profileviews');
        $collection->add_user_preference('theme_educa_colourmode', 'privacy:metadata:preference:colourmode');
        $collection->add_external_location_link('googlefonts', [
            'ip' => 'privacy:metadata:googlefonts:ip',
        ], 'privacy:metadata:googlefonts');
        return $collection;
    }

    /**
     * Exports the preferences of a user.
     *
     * @param int $userid The user.
     */
    public static function export_user_preferences(int $userid) {
        $views = get_user_preferences('theme_educa_profileviews', null, $userid);
        if ($views !== null) {
            $description = get_string('privacy:metadata:preference:profileviews', 'theme_educa');
            writer::export_user_preference('theme_educa', 'theme_educa_profileviews', $views, $description);
        }
        $mode = get_user_preferences('theme_educa_colourmode', null, $userid);
        if ($mode !== null) {
            $description = get_string('privacy:metadata:preference:colourmode', 'theme_educa');
            writer::export_user_preference('theme_educa', 'theme_educa_colourmode', $mode, $description);
        }
    }
}
