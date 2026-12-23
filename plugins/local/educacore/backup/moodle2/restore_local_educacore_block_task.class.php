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
 * Base of the block restore tasks of Educa.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Brings back an Educa block together with the files of its settings.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class restore_local_educacore_block_task extends restore_block_task {
    /**
     * The blocks have no settings of their own.
     */
    protected function define_my_settings() {
    }

    /**
     * The blocks have no data besides their settings and files.
     */
    protected function define_my_steps() {
    }

    /**
     * File areas of the block, as the block itself declares them.
     *
     * @return array
     */
    public function get_fileareas() {
        return block_instance($this->get_blockname())->file_areas();
    }

    /**
     * Settings holding links that need rewriting: none.
     *
     * @return array
     */
    public function get_configdata_encoded_attributes() {
        return [];
    }

    /**
     * No content to decode.
     *
     * @return array
     */
    public static function define_decode_contents() {
        return [];
    }

    /**
     * No rules to decode.
     *
     * @return array
     */
    public static function define_decode_rules() {
        return [];
    }
}
