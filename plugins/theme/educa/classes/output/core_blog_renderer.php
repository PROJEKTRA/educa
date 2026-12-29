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

namespace theme_educa\output;

use html_writer;

/**
 * The blog entries of Moodle's own blog pages.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_blog_renderer extends \core_blog_renderer {
    /**
     * A blog entry. An entry without a picture gets a stock photo, where the setting asks for stock photos. The photo
     * stands where Moodle puts the pictures of an entry, so the styles of the blog apply to it unchanged.
     *
     * @param \blog_entry $entry The entry.
     * @return string
     */
    public function render_blog_entry(\blog_entry $entry) {
        $html = parent::render_blog_entry($entry);
        if (strpos($html, 'class="attachedimages"') !== false) {
            return $html;
        }
        $picture = theme_educa_stock_picture($this->page->theme, (int) $entry->id, 6);
        if ($picture === '') {
            return $html;
        }
        $photo = html_writer::div(html_writer::empty_tag('img', ['src' => $picture, 'alt' => '']), 'attachedimages');
        return preg_replace('~<div class="audience">[^<]*</div>~', '$0' . $photo, $html, 1);
    }
}
