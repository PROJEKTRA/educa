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
 * Library functions of the theme.
 *
 * @package    theme_educa
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 theme by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * The Boost preset followed by the Educa styles.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_get_main_scss_content($theme) {
    return theme_boost_get_main_scss_content($theme) . file_get_contents(__DIR__ . '/scss/post.scss');
}

/**
 * Initial SCSS: the Boost variables followed by the secondary colour of the Educa settings.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_get_pre_scss($theme): string {
    $scss = theme_boost_get_pre_scss($theme);
    $colour = trim((string) ($theme->settings->secondarycolor ?? ''));
    if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $colour)) {
        $scss .= '$secondary: ' . $colour . ";\n";
    }
    return $scss;
}

/**
 * HTML of one block region, or an empty string when there is nothing to show.
 *
 * @param core_renderer $output Page renderer.
 * @param moodle_page $page The page.
 * @param string $region Region name.
 * @return string
 */
function theme_educa_region_html($output, $page, string $region): string {
    if (!$page->blocks->is_known_region($region)) {
        return '';
    }
    $blocks = $output->blocks($region);
    $button = $page->user_is_editing() ? $output->addblockbutton($region) : '';
    if ($button === '' && strpos($blocks, 'data-block=') === false) {
        return '';
    }
    return html_writer::div($button . $blocks, 'educa-region educa-region--' . $region);
}

/**
 * Places the full width regions into the page built by Boost.
 *
 * The Boost templates differ between Moodle versions, so they are not copied.
 * The two elements used as anchors exist in all supported versions.
 *
 * @param string $html Page HTML.
 * @param string $top Region shown above the page content.
 * @param string $bottom Region shown above the footer.
 * @return string
 */
function theme_educa_insert_regions(string $html, string $top, string $bottom): string {
    foreach (['<div id="topofscroll"' => $top, '<footer id="page-footer"' => $bottom] as $anchor => $region) {
        if ($region === '') {
            continue;
        }
        $position = strpos($html, $anchor);
        if ($position === false) {
            // Keep the blocks reachable even if a future version renames the anchor.
            debugging('Educa: page anchor not found: ' . $anchor, DEBUG_DEVELOPER);
            $position = strripos($html, '</body>');
        }
        $html = $position === false ? $html . $region : substr_replace($html, $region, $position, 0);
    }
    return $html;
}

/**
 * The social networks of the footer: setting name => [Font Awesome icon, name].
 *
 * @return array
 */
function theme_educa_social_networks(): array {
    return [
        'facebook' => ['fa-brands fa-facebook', 'Facebook'],
        'instagram' => ['fa-brands fa-instagram', 'Instagram'],
        'linkedin' => ['fa-brands fa-linkedin', 'LinkedIn'],
        'youtube' => ['fa-brands fa-youtube', 'YouTube'],
        'x' => ['fa-brands fa-x-twitter', 'X'],
        'github' => ['fa-brands fa-github', 'GitHub'],
        'telegram' => ['fa-brands fa-telegram', 'Telegram'],
        'whatsapp' => ['fa-brands fa-whatsapp', 'WhatsApp'],
    ];
}

/**
 * Extra footer: the text and the social links set in the theme settings. Only https addresses become links.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when nothing is set.
 */
function theme_educa_footer_html($theme): string {
    $text = trim((string) ($theme->settings->footertext ?? ''));
    $links = '';
    foreach (theme_educa_social_networks() as $key => [$icon, $name]) {
        $url = clean_param(trim((string) ($theme->settings->{'social_' . $key} ?? '')), PARAM_URL);
        if (strpos($url, 'https://') !== 0) {
            continue;
        }
        $label = html_writer::span($name, 'sr-only visually-hidden');
        $glyph = html_writer::tag('i', '', ['class' => $icon, 'aria-hidden' => 'true']);
        $links .= html_writer::tag('li', html_writer::link($url, $glyph . $label, [
            'rel' => 'noopener noreferrer',
            'target' => '_blank',
        ]));
    }
    if ($text === '' && $links === '') {
        return '';
    }
    $html = $text === '' ? '' : html_writer::tag('p', nl2br(s($text)), ['class' => 'educa-footer__text']);
    $html .= $links === '' ? '' : html_writer::tag('ul', $links, ['class' => 'educa-footer__social list-unstyled']);
    return html_writer::div($html, 'educa-footer container-fluid');
}
