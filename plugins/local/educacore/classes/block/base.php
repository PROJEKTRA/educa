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
     * Moves a new block from the default (side) region to the preferred one, as the original theme did.
     *
     * A block added to any other region stays there.
     *
     * @return bool
     */
    public function instance_create() {
        global $DB, $PAGE;

        if ($PAGE->blocks->is_known_region($this->preferredregion)
                && $this->instance->defaultregion === $PAGE->blocks->get_default_region()) {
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
