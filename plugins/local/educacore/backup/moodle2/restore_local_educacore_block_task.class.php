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
     * On another site the ids of chosen people, courses and categories belong to other records: the choices are
     * emptied, and the block shows what it shows when nothing is chosen.
     */
    public function after_restore() {
        global $DB;

        if ($this->is_samesite() || !$this->get_blockid()) {
            return;
        }
        $block = block_instance($this->get_blockname());
        if (!$block instanceof \local_educacore\block\items_block) {
            return;
        }
        $record = $DB->get_record('block_instances', ['id' => $this->get_blockid()], '*', MUST_EXIST);
        if (empty($record->configdata)) {
            return;
        }
        $config = unserialize_object(base64_decode($record->configdata));
        $chosen = array_filter($block->id_fields(), fn(string $field): bool => !empty($config->$field));
        if (!$chosen) {
            return;
        }
        foreach ($chosen as $field) {
            unset($config->$field);
        }
        // Core leaves out a block that is already there by comparing settings. Ours changed, so the block remembers
        // what it was made from: the same backup restored once more must not add it a second time.
        $config->educa_restored = sha1($record->configdata);
        if ($this->is_there_already($record, $config->educa_restored)) {
            blocks_delete_instance($record);
            return;
        }
        $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $record->id]);
    }

    /**
     * Whether another block in the same place was restored from the same settings.
     *
     * @param \stdClass $record The block just restored.
     * @param string $mark Mark of the settings it was made from.
     * @return bool
     */
    private function is_there_already(\stdClass $record, string $mark): bool {
        global $DB;

        $place = [];
        $columns = ['blockname', 'parentcontextid', 'showinsubcontexts', 'pagetypepattern', 'subpagepattern', 'defaultregion'];
        foreach ($columns as $column) {
            $place[$column] = $record->$column;
        }
        foreach ($DB->get_records('block_instances', $place) as $other) {
            if ($other->id == $record->id || empty($other->configdata)) {
                continue;
            }
            if ((unserialize_object(base64_decode($other->configdata))->educa_restored ?? '') === $mark) {
                return true;
            }
        }
        return false;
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
