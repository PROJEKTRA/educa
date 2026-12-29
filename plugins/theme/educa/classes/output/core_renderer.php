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

/**
 * Adds the regions above and below the main content.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /** @var array Regions already written to the page. */
    private $educaregions = [];

    /** @var bool The header lies on the opening picture of the page. */
    private $educaover = false;

    /** @var bool The page opens with a hero or a slider. */
    private $educahero = false;

    /**
     * Tell whether the page opens with a hero or a slider, which takes the place of the title band.
     *
     * @param bool $hero
     */
    public function educa_hero(bool $hero): void {
        $this->educahero = $hero;
    }

    /**
     * Let the header lie on the opening picture of the page, if its style knows that.
     *
     * @param bool $over
     */
    public function educa_header_over(bool $over): void {
        $this->educaover = $over;
    }

    /**
     * Attributes of the html element, with the colour mode where Moodle has none itself.
     *
     * @return string
     */
    public function htmlattributes() {
        $mode = theme_educa_colour_mode($this->page->theme);
        if ($mode === '') {
            return parent::htmlattributes();
        }
        $theme = $mode === 'dark' ? 'dark' : 'light';
        return parent::htmlattributes() . " data-bs-theme=\"{$theme}\" data-educa-colourmode=\"{$mode}\"";
    }

    /**
     * The head of the page. Only the browser knows the colours of the device, so a script asks before anything is painted.
     *
     * @return string
     */
    public function standard_head_html() {
        $html = parent::standard_head_html() . theme_educa_page_meta_html($this->page) . theme_educa_prefetch_html($this->page);
        if (theme_educa_colour_mode($this->page->theme) === '') {
            return $html;
        }
        return $html . \html_writer::script(<<<'JS'
(function() {
    var root = document.documentElement;
    var device = window.matchMedia('(prefers-color-scheme: dark)');
    var follow = function() {
        if (root.getAttribute('data-educa-colourmode') === 'auto') {
            root.setAttribute('data-bs-theme', device.matches ? 'dark' : 'light');
        }
    };
    follow();
    device.addEventListener('change', follow);
})();
JS);
    }

    /**
     * Attributes of the body, with the classes of the header style.
     *
     * @param array|string $additionalclasses
     * @return string
     */
    public function body_attributes($additionalclasses = []) {
        if (!is_array($additionalclasses)) {
            $additionalclasses = explode(' ', $additionalclasses);
        }
        $classes = theme_educa_header_classes($this->page->theme, $this->educaover);
        $classes = array_merge($classes, theme_educa_effect_classes($this->page->theme));
        $classes = array_merge($additionalclasses, $classes, theme_educa_page_classes($this->page, $this->educahero));
        $attributes = parent::body_attributes($classes);
        $picture = theme_educa_course_picture($this->page);
        if ($picture !== '') {
            // Moodle writes the id and the class only; the picture of the course belongs to this page alone.
            $attributes .= ' style="' . s("--educa-band-picture: url('{$picture}');") . '"';
        }
        return $attributes;
    }

    /**
     * The end of the page, with the scripts of the theme deferred.
     *
     * Moodle writes them right before the drawer of the messages and starts the messages without waiting for that drawer. As
     * long as such a script loads, the drawer is not in the page yet and the messages stay dead.
     *
     * @return string
     */
    public function footer() {
        $footer = parent::footer();
        $url = $this->page->theme->javascript_url(false);
        if (!$url) {
            return $footer;
        }
        return str_replace('<script src="' . $url->out() . '"', '<script defer src="' . $url->out() . '"', $footer);
    }

    /**
     * The heading of the page: catalogue, search and blog get their own name instead of the name of the site.
     *
     * @param array|null $headerinfo Heading, user and context, as Boost takes them.
     * @param int $headinglevel Level of the heading.
     * @return string
     */
    public function context_header($headerinfo = null, $headinglevel = 1): string {
        $title = isset($headerinfo['heading']) ? '' : theme_educa_band_title($this->page);
        if ($title !== '') {
            $headerinfo = ['heading' => $title] + (array) $headerinfo;
        }
        return parent::context_header($headerinfo, $headinglevel);
    }

    /**
     * Course content header preceded by the "above content" region.
     *
     * @param bool $onlyifnotcalledbefore Output only on the first call.
     * @return string
     */
    public function course_content_header($onlyifnotcalledbefore = false) {
        // Written once, together with the region.
        $meta = isset($this->educaregions['above-content']) ? '' : theme_educa_course_meta($this->page);
        return $meta . $this->educa_region_once('above-content') . parent::course_content_header($onlyifnotcalledbefore);
    }

    /**
     * Course content footer followed by the "below content" region.
     *
     * @param bool $onlyifnotcalledbefore Output only on the first call.
     * @return string
     */
    public function course_content_footer($onlyifnotcalledbefore = false) {
        return parent::course_content_footer($onlyifnotcalledbefore) . $this->educa_region_once('below-content');
    }

    /**
     * Previous and next activity. Core leaves them out when the course index is available; a setting brings them back.
     *
     * @return string
     */
    public function activity_navigation() {
        $theme = $this->page->theme;
        if (empty($theme->settings->activitynavigation)) {
            return parent::activity_navigation();
        }
        $usescourseindex = $theme->usescourseindex;
        $theme->usescourseindex = false;
        try {
            return parent::activity_navigation();
        } finally {
            $theme->usescourseindex = $usescourseindex;
        }
    }

    /**
     * Contact links, the button of the settings and the colour modes, ahead of the icons of the top bar.
     *
     * @return string
     */
    public function navbar_plugin_output() {
        return theme_educa_contacts_html($this->page->theme, 'header') . theme_educa_colour_mode_menu($this->page)
            . parent::navbar_plugin_output();
    }

    /**
     * The menu of an Educa block also offers the live editor: its settings with a preview that follows them.
     *
     * @param array $actions The entries of the menu.
     * @param string|null $blockid The id of the block element.
     * @return string
     */
    public function block_controls($actions, $blockid = null) {
        $on = !empty($this->page->theme->settings->liveeditor);
        if ($actions && $on && preg_match('/^inst(\d+)$/', (string) $blockid, $id)) {
            $block = $this->page->blocks->find_instance((int) $id[1]);
            if ($block instanceof \local_educacore\block\base) {
                $url = new \moodle_url($this->page->url, ['bui_editid' => (int) $id[1], 'sesskey' => sesskey()]);
                $text = get_string('liveedit_open', 'theme_educa');
                $icon = new \pix_icon('i/preview', '', 'moodle', ['class' => 'iconsmall']);
                $actions[] = new \action_menu_link_secondary($url, $icon, $text, ['class' => 'editing_liveedit']);
                $label = get_string('liveedit_button', 'theme_educa', $block->get_title());
                $button = \html_writer::link($url, $text, ['class' => 'btn btn-sm educa-liveedit-open', 'aria-label' => $label]);
                return $button . parent::block_controls($actions, $blockid);
            }
        }
        return parent::block_controls($actions, $blockid);
    }

    /**
     * A region the first time it is asked for.
     *
     * @param string $region Region name.
     * @return string
     */
    private function educa_region_once(string $region): string {
        if (isset($this->educaregions[$region])) {
            return '';
        }
        $this->educaregions[$region] = true;
        return theme_educa_region_html($this, $this->page, $region);
    }
}
