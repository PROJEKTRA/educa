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

namespace local_educacore\block;

/**
 * Behaviour shared by all Educa blocks.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class base extends \block_base {
    /** @var string Region a new block moves to when the page offers it. */
    protected $preferredregion = 'fullwidth-top';

    /**
     * A page may hold several instances.
     *
     * @return bool
     */
    public function instance_allow_multiple() {
        return true;
    }

    /**
     * Page types the block may be added to.
     *
     * @return array
     */
    public function applicable_formats() {
        $expose = (bool) get_config('theme_educa', 'exposeblocks');
        return ['all' => true, 'my' => $expose, 'admin' => $expose, 'course-view' => true, 'course' => true];
    }

    /**
     * The block title is only shown while editing.
     *
     * @return bool
     */
    public function hide_header() {
        return !$this->page || !$this->page->user_is_editing();
    }

    /**
     * Editor fields of the block: field name => [file area, item id].
     *
     * @return array
     */
    public function editors(): array {
        return [];
    }

    /**
     * File areas the block owns.
     *
     * @return array
     */
    public function file_areas(): array {
        return array_values(array_unique(array_column($this->editors(), 'area')));
    }

    /**
     * Component that owns the files of the block.
     *
     * @return string
     */
    public function component(): string {
        return 'block_' . $this->name();
    }

    /**
     * Saves the settings and the files uploaded in editors and file managers.
     *
     * @param \stdClass $data Form data.
     * @param bool $nolongerused Unused.
     */
    public function instance_config_save($data, $nolongerused = false) {
        $config = clone $data;
        foreach ($this->editors() as $field => $info) {
            editor::save($config, $field, $this->context, $this->component(), $info['area'], $info['itemid']);
        }
        $this->save_files($config);
        $this->note_files($config);
        parent::instance_config_save($config, $nolongerused);
    }

    /**
     * Notes in the settings which files the block holds. Restore leaves out a block whose settings equal those
     * of one already there, without looking at files: blocks that differ only in pictures must not be equal.
     *
     * @param \stdClass $config Configuration about to be stored.
     */
    private function note_files(\stdClass $config): void {
        unset($config->educa_files);
        $areas = $this->file_areas();
        if (!$areas) {
            return;
        }
        $sort = 'filearea, itemid, filepath, filename';
        $files = get_file_storage()->get_area_files($this->context->id, $this->component(), $areas, false, $sort, false);
        $list = [];
        foreach ($files as $file) {
            $list[] = implode('|', [
                $file->get_filearea(),
                $file->get_itemid(),
                $file->get_filepath(),
                $file->get_filename(),
                $file->get_contenthash(),
            ]);
        }
        if ($list) {
            $config->educa_files = sha1(implode("\n", $list));
        }
    }

    /**
     * Saves other uploaded files, such as images, and removes them from the configuration.
     *
     * @param \stdClass $config Configuration about to be stored.
     */
    protected function save_files(\stdClass $config): void {
    }

    /**
     * Removes the uploaded files with the block.
     *
     * @return bool
     */
    public function instance_delete() {
        get_file_storage()->delete_area_files($this->context->id, $this->component());
        return true;
    }

    /**
     * Copies the uploaded files when the block is duplicated.
     *
     * @param int $fromid Instance copied from.
     * @return bool
     */
    public function instance_copy($fromid) {
        $fromcontextid = \context_block::instance($fromid)->id;
        $storage = get_file_storage();
        foreach ($this->file_areas() as $area) {
            $files = $storage->get_area_files($fromcontextid, $this->component(), $area, false, 'itemid', false);
            foreach ($files as $file) {
                $storage->create_file_from_storedfile(['contextid' => $this->context->id], $file);
            }
        }
        return true;
    }

    /**
     * Moves a new block from the default (side) region to the preferred one, as the original theme did.
     *
     * A block added to any other region stays there.
     *
     * @return bool
     */
    public function instance_create() {
        global $DB, $PAGE;

        $known = $this->preferredregion !== '' && $PAGE->blocks->is_known_region($this->preferredregion);
        if ($known && $this->instance->defaultregion === $PAGE->blocks->get_default_region()) {
            $this->instance->defaultregion = $this->preferredregion;
            $DB->set_field('block_instances', 'defaultregion', $this->preferredregion, ['id' => $this->instance->id]);
        }
        return true;
    }

    /**
     * Whether editors of this block may publish unfiltered HTML.
     *
     * Blocks on a personal page are edited by ordinary users, so their HTML is always cleaned.
     *
     * @return bool
     */
    protected function content_is_trusted(): bool {
        $parent = \context::instance_by_id($this->instance->parentcontextid, IGNORE_MISSING);
        return $parent && $parent->contextlevel != CONTEXT_USER;
    }
}
