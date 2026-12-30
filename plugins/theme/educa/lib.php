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
    // Between the two, as if Boost had these rules itself: the styles of Educa replace them where they need to.
    return theme_boost_get_main_scss_content($theme) . theme_educa_dark_scss($theme) . theme_educa_get_styles();
}

/**
 * Whether Moodle brings light and dark colour modes of its own, as it does since version 5.3.
 *
 * @return bool
 */
function theme_educa_core_has_colour_modes(): bool {
    return class_exists('\theme_boost\colour_mode');
}

/**
 * The colour mode of the page on a Moodle without colour modes of its own.
 *
 * @param theme_config $theme The theme.
 * @return string One of light, dark and auto; empty when the setting is off or Moodle has colour modes itself.
 */
function theme_educa_colour_mode($theme): string {
    $modes = ['light', 'dark', 'auto'];
    $mode = (string) ($theme->settings->darkmode ?? '');
    if (!in_array($mode, $modes, true) || theme_educa_core_has_colour_modes()) {
        return '';
    }
    $chosen = isloggedin() && !isguestuser() ? get_user_preferences('theme_educa_colourmode') : null;
    return in_array($chosen, $modes, true) ? $chosen : $mode;
}

/**
 * The styles that make the pages of Moodle dark, for a Moodle that has none itself.
 *
 * @param theme_config $theme The theme.
 * @return string Empty when the setting is off.
 */
function theme_educa_dark_scss($theme): string {
    if (empty($theme->settings->darkmode) || theme_educa_core_has_colour_modes()) {
        return '';
    }
    return file_get_contents(__DIR__ . '/scss/educa/dark.scss') . "\n";
}

/**
 * Called by Moodle with the complete stylesheet: the colours of Moodle and its plugins follow the colour mode.
 *
 * @param string $css The stylesheet.
 * @param theme_config $theme The theme.
 * @return string Unchanged when the setting is off.
 */
function theme_educa_dark_css($css, $theme) {
    return theme_educa_dark_scss($theme) === '' ? $css : (new \theme_educa\dark_styles())->convert($css);
}

/**
 * The menu with the colour modes, for people who can keep their choice.
 *
 * @param moodle_page $page The page.
 * @return string
 */
function theme_educa_colour_mode_menu($page): string {
    global $CFG;
    $current = theme_educa_colour_mode($page->theme);
    if ($current === '' || !isloggedin() || isguestuser()) {
        return '';
    }
    $entries = '';
    $icons = ['light' => 'fa-sun', 'dark' => 'fa-moon', 'auto' => 'fa-circle-half-stroke'];
    foreach ($icons as $mode => $icon) {
        $glyph = html_writer::tag('i', '', ['class' => "icon fa {$icon} fa-fw me-2", 'aria-hidden' => 'true']);
        $entries .= html_writer::tag('button', $glyph . get_string('colourmode_' . $mode, 'theme_educa'), [
            'type' => 'button',
            'class' => 'dropdown-item' . ($mode === $current ? ' active' : ''),
            'role' => 'menuitemradio',
            'aria-checked' => $mode === $current ? 'true' : 'false',
            'data-educa-mode' => $mode,
            'data-educa-icon' => $icon,
        ]);
    }
    // Moodle 4.5 has Bootstrap 4, which knows other names.
    [$toggle, $end] = (int) $CFG->branch < 500 ? ['data-toggle', 'right'] : ['data-bs-toggle', 'end'];
    $glyph = html_writer::tag('i', '', ['class' => "icon fa {$icons[$current]} fa-fw m-0", 'aria-hidden' => 'true']);
    $button = html_writer::tag('button', $glyph, [
        'type' => 'button',
        'id' => 'educa-colourmode-toggle',
        'class' => 'btn dropdown-toggle',
        'aria-haspopup' => 'true',
        'aria-expanded' => 'false',
        'aria-label' => get_string('colourmode', 'theme_educa'),
        'title' => get_string('colourmode', 'theme_educa'),
        $toggle => 'dropdown',
    ]);
    $menu = html_writer::div($entries, 'dropdown-menu dropdown-menu-' . $end, [
        'role' => 'menu',
        'aria-labelledby' => 'educa-colourmode-toggle',
    ]);
    $page->requires->js_amd_inline(<<<'JS'
require(['core_user/repository'], function(repository) {
    var root = document.documentElement;
    var menu = document.querySelector('.educa-colourmode');
    if (!menu) {
        return;
    }
    menu.addEventListener('click', function(event) {
        var chosen = event.target.closest('[data-educa-mode]');
        if (!chosen) {
            return;
        }
        var mode = chosen.getAttribute('data-educa-mode');
        var dark = mode === 'dark' || (mode === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        root.setAttribute('data-educa-colourmode', mode);
        root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
        menu.querySelectorAll('[data-educa-mode]').forEach(function(entry) {
            entry.classList.toggle('active', entry === chosen);
            entry.setAttribute('aria-checked', entry === chosen ? 'true' : 'false');
        });
        menu.querySelector('.dropdown-toggle .icon').className = 'icon fa ' + chosen.getAttribute('data-educa-icon') + ' fa-fw m-0';
        repository.setUserPreference('theme_educa_colourmode', mode);
    });
});
JS);
    return html_writer::div($button . $menu, 'dropdown educa-colourmode d-flex align-items-center');
}

/**
 * The preferences of a user that this theme keeps.
 *
 * @return array[]
 */
function theme_educa_user_preferences(): array {
    return [
        'theme_educa_colourmode' => [
            'type' => PARAM_ALPHA,
            'null' => NULL_NOT_ALLOWED,
            'default' => 'light',
            'choices' => ['light', 'dark', 'auto'],
            'permissioncallback' => [core_user::class, 'is_current_user'],
        ],
    ];
}

/**
 * The styles of Educa. The design comes after the structure, because its rules replace those of the blocks.
 *
 * @return string
 */
function theme_educa_get_styles(): string {
    $scss = '';
    foreach (['post', 'design', 'courses', 'showcase', 'blocks', 'extras', 'pages', 'frame'] as $file) {
        $folder = $file === 'post' ? 'scss' : 'scss/educa';
        $scss .= file_get_contents(__DIR__ . "/{$folder}/{$file}.scss") . "\n";
    }
    return $scss;
}

/**
 * The values of the design that Boost builds its own styles from. Settings and own fonts are set before and win.
 *
 * @return string
 */
function theme_educa_get_default_scss(): string {
    return <<<'SCSS'
$primary: #005eff !default;
$body-color: #414c61 !default;
$font-family-sans-serif: "Figtree", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !default;
$font-size-base: 1rem !default;
$headings-font-weight: 800 !default;
$border-radius: 0.625rem !default;
$border-radius-lg: 0.875rem !default;
$border-radius-sm: 0.5rem !default;
$btn-border-radius: 50rem !default;
$btn-border-radius-lg: 50rem !default;
$btn-border-radius-sm: 50rem !default;
$btn-font-weight: 700 !default;

SCSS;
}

/**
 * Initial SCSS of the Educa settings: secondary colour and own fonts. Boost adds its variables before this.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_get_pre_scss($theme): string {
    $scss = '';
    $colour = trim((string) ($theme->settings->secondarycolor ?? ''));
    if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $colour)) {
        // The second colour also leads the gradients of the design.
        $scss .= '$secondary: ' . $colour . ";\n" . '$educa-accent: ' . $colour . ";\n"
            . '$educa-accent-deep: mix(#000012, ' . $colour . ", 58%);\n"
            . '$educa-on-accent: ' . theme_educa_text_on($colour) . ";\n";
    } else {
        $scss .= '$educa-accent: #85ced1; $educa-accent-deep: #0a5866; $educa-on-accent: #06122b;' . "\n";
    }
    // White text stands on the gradients, so a light colour is darkened until it can be read.
    foreach (['gradientstart' => '$educa-start', 'gradientend' => '$educa-end'] as $setting => $variable) {
        $colour = trim((string) ($theme->settings->$setting ?? ''));
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $colour)) {
            $scss .= $variable . ': ' . theme_educa_readable_colour($colour) . ";\n";
        }
    }
    $brand = trim((string) ($theme->settings->brandcolor ?? ''));
    $brand = preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $brand) ? $brand : '#005eff';
    $readable = theme_educa_readable_colour($brand);
    $scss .= '$educa-on-brand: ' . theme_educa_text_on($brand) . '; $educa-brand-readable: ' . $readable . ";\n";
    // A light main colour would give links nobody can read.
    $scss .= $readable === $brand ? '' : '$link-color: ' . $readable . ";\n";
    $scss .= '$navbar-height: ' . theme_educa_header_height($theme) . "px !default;\n";
    $fallback = 'system-ui, -apple-system, "Segoe UI", sans-serif';
    foreach (['text' => '$font-family-sans-serif', 'heading' => '$headings-font-family'] as $place => $variable) {
        $family = theme_educa_chosen_font($theme, $place)[1];
        $scss .= $family === '' ? '' : $variable . ': "' . $family . '", ' . $fallback . ";\n";
    }
    return $scss . theme_educa_get_default_scss();
}

/**
 * CSS names of the fonts an administrator may upload: setting name => font family.
 *
 * @return array
 */
function theme_educa_font_families(): array {
    return ['fontbody' => 'Educa Text', 'fontheading' => 'Educa Heading'];
}

/**
 * The fonts delivered with the theme: name of the files => family and weights, as a range or as single files.
 *
 * @return array[]
 */
function theme_educa_fonts(): array {
    return [
        'atkinson-hyperlegible-next' => ['Atkinson Hyperlegible Next', '200 800'],
        'dm-sans' => ['DM Sans', '100 1000'],
        'dosis' => ['Dosis', '200 800'],
        'figtree' => ['Figtree', '300 900'],
        'inter' => ['Inter', '100 900'],
        'lato' => ['Lato', [400, 700, 900]],
        'lexend' => ['Lexend', '100 900'],
        'lora' => ['Lora', '400 700'],
        'manrope' => ['Manrope', '200 800'],
        'maven-pro' => ['Maven Pro', '400 900'],
        'montserrat' => ['Montserrat', '100 900'],
        'nunito' => ['Nunito', '200 1000'],
        'onest' => ['Onest', '100 900'],
        'open-sans' => ['Open Sans', '300 800'],
        'oxygen' => ['Oxygen', [400, 700]],
        'playfair-display' => ['Playfair Display', '400 900'],
        'plus-jakarta-sans' => ['Plus Jakarta Sans', '200 800'],
        'poppins' => ['Poppins', [400, 700, 900]],
        'raleway' => ['Raleway', '100 900'],
        'roboto' => ['Roboto', '100 900'],
    ];
}

/**
 * The font an administrator has chosen: an uploaded file, then a font from Google, then one of the theme.
 *
 * @param theme_config|stdClass $theme The theme.
 * @param string $place Either text or heading.
 * @return string[] Source (own, google, theme or empty for the standard font), family, and name of the files.
 */
function theme_educa_chosen_font($theme, string $place): array {
    $settings = $theme->settings;
    if (!empty($settings->{'font' . ($place === 'text' ? 'body' : 'heading')})) {
        return ['own', theme_educa_font_families()['font' . ($place === 'text' ? 'body' : 'heading')], ''];
    }
    $google = trim((string) ($settings->{'google' . $place . 'font'} ?? ''));
    if (!empty($settings->googlefonts) && preg_match('/^[a-z0-9 ]{2,60}$/i', $google)) {
        return ['google', $google, ''];
    }
    $files = (string) ($settings->{$place . 'font'} ?? '');
    $font = theme_educa_fonts()[$files] ?? null;
    return $font ? ['theme', $font[0], $files] : ['', '', ''];
}

/**
 * Address of the stylesheet with the chosen fonts at Google, or null when nothing may be loaded from there.
 *
 * @param theme_config|stdClass $theme The theme.
 * @return moodle_url|null
 */
function theme_educa_google_fonts_url($theme): ?moodle_url {
    $families = [];
    foreach (['text', 'heading'] as $place) {
        [$source, $family] = theme_educa_chosen_font($theme, $place);
        if ($source === 'google') {
            // This version of the service leaves out weights a font does not have, the newer one answers with an error.
            $families[$family] = $family . ':400,400i,600,700,800,900';
        }
    }
    if (!$families) {
        return null;
    }
    return new moodle_url('https://fonts.googleapis.com/css', ['family' => implode('|', $families), 'display' => 'swap']);
}

/**
 * Rules that load the chosen fonts of the theme from this site.
 *
 * @param theme_config|stdClass $theme The theme.
 * @return string
 */
function theme_educa_get_font_scss($theme): string {
    $ranges = [
        'latin-ext' => 'U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+1E00-1E9F, U+20A0-20AB, U+20AD-20C4',
        'latin' => 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2212',
    ];
    $chosen = [];
    foreach (['text', 'heading'] as $place) {
        [$source, , $files] = theme_educa_chosen_font($theme, $place);
        // The standard font is part of the design.
        if ($source === 'theme' && $files !== 'figtree') {
            $chosen[$files] = theme_educa_fonts()[$files];
        }
    }
    $scss = '';
    foreach ($chosen as $files => [$family, $weights]) {
        foreach ((array) $weights as $weight) {
            foreach ($ranges as $subset => $range) {
                $file = $files . '-' . $subset . (is_array($weights) ? '-' . $weight : '') . '.woff2';
                $scss .= '@font-face { font-family: "' . $family . '"; font-weight: ' . $weight . '; font-display: swap; '
                    . 'src: url("[[font:theme|' . $file . ']]") format("woff2"); unicode-range: ' . $range . "; }\n";
            }
        }
    }
    return $scss;
}

/**
 * Whether a WOFF2 file holds a variable font, one file with all weights. Its list of tables then names "fvar".
 *
 * @param string $content Content of the file.
 * @return bool
 */
function theme_educa_is_variable_font(string $content): bool {
    if (strlen($content) < 48 || substr($content, 0, 4) !== 'wOF2') {
        return false;
    }
    $tables = unpack('n', $content, 12)[1];
    $position = 48;
    $number = function () use ($content, &$position): void {
        // A length takes one to five bytes, the highest bit says that another one follows.
        do {
            $byte = ord($content[$position++] ?? "\0");
        } while ($byte & 0x80);
    };
    for ($i = 0; $i < $tables && $position < strlen($content); $i++) {
        $flags = ord($content[$position++]);
        $tag = $flags & 0x3f;
        if ($tag === 47) {
            return true;
        }
        $position += $tag === 63 ? 4 : 0;
        $number();
        // The outlines (10 and 11) are packed unless marked with 3, all other tables only when marked at all.
        if (in_array($tag, [10, 11]) ? $flags >> 6 !== 3 : $flags >> 6 !== 0) {
            $number();
        }
    }
    return false;
}

/**
 * Hides the breadcrumb when set, and loads the uploaded fonts from this site, so no data goes to a font provider.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_get_extra_scss($theme): string {
    $scss = theme_educa_get_setting_scss($theme);
    $scss .= empty($theme->settings->hidebreadcrumb) ? '' : "#page-navbar { display: none !important; }\n";
    foreach (theme_educa_font_families() as $setting => $family) {
        $url = $theme->setting_file_url($setting, $setting);
        if (!empty($url)) {
            $files = get_file_storage()->get_area_files(
                context_system::instance()->id,
                'theme_educa',
                $setting,
                0,
                'itemid, filename',
                false
            );
            $file = reset($files);
            // Without the range a browser would only thicken the normal weight of a variable font.
            $weights = $file && theme_educa_is_variable_font($file->get_content()) ? 'font-weight: 100 1000; ' : '';
            $scss .= '@font-face { font-family: "' . $family . '"; ' . $weights . 'src: url("' . $url . '") format("woff2"); '
                . "font-display: swap; }\n";
        }
    }
    return $scss . theme_educa_get_font_scss($theme);
}

/**
 * Serves the files uploaded in the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_educa_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    $images = ['backgroundimage', 'loginbackgroundimage', 'headingimage', 'footerlogo', 'logolight'];
    $areas = array_merge($images, array_keys(theme_educa_font_families()));
    if ($context->contextlevel != CONTEXT_SYSTEM || !in_array($filearea, $areas, true)) {
        send_file_not_found();
    }
    if (!array_key_exists('cacheability', $options)) {
        $options['cacheability'] = 'public';
    }
    return theme_config::load('educa')->setting_file_serve($filearea, $args, $forcedownload, $options);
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
 * The messages that wait for the user, such as the answer after a form was sent.
 *
 * Moodle shows every message once, so its own place in the content stays empty after this.
 *
 * @param core_renderer $output Renderer of the page.
 * @return string Empty without a message.
 */
function theme_educa_messages_html($output): string {
    $html = '';
    foreach (\core\notification::fetch() as $message) {
        $html .= $output->render_from_template($message->get_template_name(), $message->export_for_template($output));
    }
    return $html === '' ? '' : html_writer::div($html, 'educa-messages');
}

/**
 * Places the full width regions into the page built by Boost.
 *
 * The Boost templates differ between Moodle versions, so they are not copied.
 * The elements used as anchors exist in all supported versions.
 *
 * @param string $html Page HTML.
 * @param string $top Region shown above the page content.
 * @param string $bottom Region shown above the footer.
 * @param string $content Shown between the title band and the page content.
 * @param bool $titlefirst Whether the title of the page stands above the top region, as on pages with a title band.
 * @param string $left Region shown beside the main region, as the first element of the page content.
 * @return string
 */
function theme_educa_insert_regions(
    string $html,
    string $top,
    string $bottom,
    string $content = '',
    bool $titlefirst = false,
    string $left = ''
): string {
    if ($titlefirst && $top !== '') {
        // The title band opens the page and the full width blocks follow it, not the other way round.
        $start = strpos($html, '<header id="page-header"');
        $end = $start === false ? false : strpos($html, '</header>', $start);
        if ($end !== false) {
            $length = $end + strlen('</header>') - $start;
            $top = html_writer::div(substr($html, $start, $length), 'main-inner educa-title-first') . $top;
            $html = substr_replace($html, '', $start, $length);
        }
    }
    $places = [
        '<div id="topofscroll"' => $top,
        '<div id="page-content"' => $content,
        '<div id="region-main-box"' => $left,
        '<footer id="page-footer"' => $bottom,
    ];
    foreach ($places as $anchor => $region) {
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
        'pinterest' => ['fa-brands fa-pinterest', 'Pinterest'],
        'dribbble' => ['fa-brands fa-dribbble', 'Dribbble'],
        'google' => ['fa-brands fa-google', 'Google'],
        'vk' => ['fa-brands fa-vk', 'VK'],
        '500px' => ['fa-brands fa-500px', '500px'],
        'behance' => ['fa-brands fa-behance', 'Behance'],
        'digg' => ['fa-brands fa-digg', 'Digg'],
        'flickr' => ['fa-brands fa-flickr', 'Flickr'],
        'foursquare' => ['fa-brands fa-foursquare', 'Foursquare'],
        'medium' => ['fa-brands fa-medium', 'Medium'],
        'meetup' => ['fa-brands fa-meetup', 'Meetup'],
        'snapchat' => ['fa-brands fa-snapchat', 'Snapchat'],
        'tumblr' => ['fa-brands fa-tumblr', 'Tumblr'],
        'vimeo' => ['fa-brands fa-vimeo-v', 'Vimeo'],
        'wechat' => ['fa-brands fa-weixin', 'WeChat'],
        'wordpress' => ['fa-brands fa-wordpress', 'WordPress'],
        'weibo' => ['fa-brands fa-weibo', 'Weibo'],
        'moodle' => ['fa-solid fa-graduation-cap', 'Moodle'],
        'amazon' => ['fa-brands fa-amazon', 'Amazon'],
        'slideshare' => ['fa-brands fa-slideshare', 'SlideShare'],
        'soundcloud' => ['fa-brands fa-soundcloud', 'SoundCloud'],
        'leanpub' => ['fa-brands fa-leanpub', 'Leanpub'],
        'xing' => ['fa-brands fa-xing', 'XING'],
        'bitcoin' => ['fa-brands fa-btc', 'Bitcoin'],
        'twitch' => ['fa-brands fa-twitch', 'Twitch'],
        'gitlab' => ['fa-brands fa-gitlab', 'GitLab'],
        'forumbee' => ['fa-solid fa-comments', 'Forumbee'],
        'trello' => ['fa-brands fa-trello', 'Trello'],
        'slack' => ['fa-brands fa-slack', 'Slack'],
    ];
}

/**
 * Visible footer: the columns, text and social links of the theme settings. Only https addresses become links.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when nothing is set.
 */
function theme_educa_footer_html($theme): string {
    $text = trim((string) ($theme->settings->footertext ?? ''));
    $links = theme_educa_social_links($theme);
    $columns = theme_educa_footer_columns($theme);
    $menu = theme_educa_footer_menu($theme);
    $backtotop = !empty($theme->settings->backtotop);
    $contacts = theme_educa_contacts_html($theme, 'footer');
    $logo = theme_educa_footer_logo($theme);
    $call = theme_educa_footer_call($theme);
    if ($call . $logo . $text . $links . $columns . $menu . $contacts === '' && !$backtotop) {
        return '';
    }
    $brand = $logo . $contacts . $links;
    $bar = $text === '' ? '' : html_writer::tag('p', nl2br(s($text)), ['class' => 'educa-footer__text']);
    $bar .= $menu;
    if ($backtotop) {
        // The anchor is the element of Boost that marks the top of the scrolling area.
        $bar .= html_writer::link('#topofscroll', get_string('backtotop', 'theme_educa'), ['class' => 'educa-footer__top']);
    }
    $only = $call . $brand . $columns . $bar === $contacts;
    $html = $call;
    $brand = $brand === '' ? '' : html_writer::div($brand, 'educa-footer__brand');
    // Footer 8 has the logo and the links below the columns: the Tab key and screen readers follow the same order.
    $main = theme_educa_footer_style($theme) === 8 ? $columns . $brand : $brand . $columns;
    $html .= $main === '' ? '' : html_writer::div($main, 'educa-footer__main');
    $html .= $bar === '' ? '' : html_writer::div($bar, 'educa-footer__bar');
    $class = 'educa-footer educa-footer--' . theme_educa_footer_style($theme) . ' container-fluid';
    return html_writer::div($html, $class . ($only ? ' educa-footer--contacts-only' : ''));
}

/**
 * The logo of the footer, named after the site.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when no logo is uploaded.
 */
function theme_educa_footer_logo($theme): string {
    global $SITE;

    $url = $theme->setting_file_url('footerlogo', 'footerlogo');
    if (empty($url)) {
        return '';
    }
    $name = format_string($SITE->fullname, true, ['context' => context_system::instance()]);
    $attributes = ['src' => $url, 'alt' => html_entity_decode($name, ENT_QUOTES), 'class' => 'educa-footer__logo'];
    return html_writer::empty_tag('img', $attributes);
}

/**
 * The styles of a coloured top bar. The text colour is computed, and the menus that open from the bar keep their own.
 *
 * @param string $colour Colour chosen by the administrator.
 * @return string Empty when it is not a hex colour.
 */
function theme_educa_header_scss(string $colour): string {
    if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $colour)) {
        return '';
    }
    $text = theme_educa_text_colour($colour);
    $stroke = rawurlencode($text);
    $icon = "data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='{$stroke}' "
        . "stroke-linecap='round' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e";
    return <<<SCSS
.navbar.fixed-top {
    background-color: {$colour} !important;
    color: {$text};
    .navbar-brand,
    .primary-navigation .nav-link:not(.dropdown-item),
    .primary-navigation .mds-nav-pill:not(.dropdown-item),
    #usernavigation .nav-link:not(.dropdown-item),
    .usermenu > .login a,
    .usermenu .dropdown-toggle,
    .editmode-switch-form label,
    .editmode-switch-form .mds-switch-label,
    .educa-contacts__link,
    .divider {
        color: {$text} !important;
    }
    .primary-navigation .nav-link:not(.dropdown-item),
    .primary-navigation .mds-nav-pill:not(.dropdown-item),
    #usernavigation .nav-link:not(.dropdown-item) {
        background-color: transparent !important;
        &:hover { text-decoration: underline; }
        &:focus-visible { outline: 2px solid {$text}; outline-offset: -2px; box-shadow: none; }
        &.active, &[aria-current] { border-bottom-color: {$text}; }
        &.active:not(:hover), &[aria-current]:not(:hover) { text-decoration: none; }
    }
    .primary-navigation .mds-nav-pill__indicator { background-color: {$text}; }
    .navbar-toggler-icon { background-image: url("{$icon}"); }
    .educa-contacts__button { border-color: {$text}; }
    .dropdown-menu, .popover-region-container { color: var(--bs-body-color, #{\$body-color}); }
}

SCSS;
}

/**
 * The contact links and the button of the top bar, as set by the administrator.
 *
 * @param theme_config $theme The theme.
 * @param string $place "header", "strip" (the links alone) or "footer" (repeats them for screens too narrow for the top bar).
 * @return string HTML, empty when nothing usable is set.
 */
function theme_educa_contacts_html($theme, string $place): string {
    $links = '';
    // A header with a line for the contacts keeps only the button in the bar.
    $bar = $place === 'header' && in_array('strip', theme_educa_header_style($theme)['parts']);
    $email = $bar ? '' : trim((string) ($theme->settings->headeremail ?? ''));
    if (validate_email($email)) {
        $links .= theme_educa_contact_link('mailto:' . $email, 'fa fa-envelope', $email, 'email');
    }
    $phone = $bar ? '' : trim((string) ($theme->settings->headerphone ?? ''));
    $number = preg_replace('/[^0-9+]/', '', $phone);
    if ($number !== '') {
        $links .= theme_educa_contact_link('tel:' . $number, 'fa fa-phone', $phone, 'phone');
    }
    $text = trim((string) ($theme->settings->headerctatext ?? ''));
    $url = theme_educa_safe_url((string) ($theme->settings->headerctaurl ?? ''));
    if ($place !== 'strip' && $text !== '' && $url !== '') {
        $links .= html_writer::link($url, format_string($text), ['class' => 'btn btn-primary btn-sm educa-contacts__button']);
    }
    return $links === '' ? '' : html_writer::div($links, 'educa-contacts educa-contacts--' . $place);
}

/**
 * One contact link: an icon and its text, which narrow top bars show to screen readers only.
 *
 * @param string $href Address.
 * @param string $icon Icon classes.
 * @param string $text Visible text.
 * @param string $kind Kind of contact.
 * @return string
 */
function theme_educa_contact_link(string $href, string $icon, string $text, string $kind): string {
    $glyph = html_writer::tag('i', '', ['class' => $icon, 'aria-hidden' => 'true']);
    $label = html_writer::span(s($text), 'educa-contacts__text');
    $attributes = ['href' => $href, 'class' => 'educa-contacts__link educa-contacts__link--' . $kind, 'title' => $text];
    return html_writer::tag('a', $glyph . $label, $attributes);
}

/**
 * The picture of the login page: the one of the settings, a stock photo where the setting asks for one, or the
 * artwork of the theme.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_login_scss($theme): string {
    $image = $theme->setting_file_url('loginbackgroundimage', 'loginbackgroundimage');
    $image = empty($image) ? theme_educa_stock_picture($theme, 10) : $image;
    $image = empty($image) ? '[[pix:theme|login]]' : $image;
    return ".pagelayout-login { --educa-login-picture: url(\"{$image}\"); }\n";
}

/**
 * A short cross-fade from one page to the next, where the setting asks for it. The top bar stays in its place.
 * Browsers that do not know the rule, and visitors who ask for less motion, change pages as before.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_transition_scss($theme): string {
    if (empty($theme->settings->pagetransitions)) {
        return '';
    }
    return <<<SCSS
@media (prefers-reduced-motion: no-preference) {
    @view-transition { navigation: auto; }
    ::view-transition-old(root),
    ::view-transition-new(root) { animation-duration: 0.22s; }
    .navbar.fixed-top { view-transition-name: educa-bar; }
}

SCSS;
}

/**
 * What a page says about itself to search engines, link previews and AI tools, where the setting asks for it:
 * its title, a short description and a picture (Open Graph), and the same as structured data (schema.org).
 *
 * Only what the page shows anyway is described: the site on the front page, the course on its pages, a public blog
 * entry on its page, and the path of the page.
 *
 * @param moodle_page $page The page.
 * @return string Tags for the head of the page; empty without the setting.
 */
function theme_educa_page_meta_html($page): string {
    global $DB, $SITE;

    if (empty($page->theme->settings->pagemeta)) {
        return '';
    }
    $plain = function ($html): string {
        // Not html_to_text(): it writes bold words in capitals. Blocks of the text stay apart as words.
        $spaced = preg_replace('~<(/?(?:p|div|br|li|h[1-6]|tr|td)\b)~i', ' <$1', (string) $html);
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($spaced), ENT_QUOTES)));
        return core_text::strlen($text) > 300 ? core_text::substr($text, 0, 297) . '...' : $text;
    };
    // Names come escaped for a page; the tags and the script below escape for themselves.
    $name = function (string $text, $context): string {
        return html_entity_decode(format_string($text, true, ['context' => $context]), ENT_QUOTES);
    };
    $sitename = $name($SITE->fullname, context_system::instance());
    $home = (new moodle_url('/'))->out(false);
    $organisation = ['@type' => 'Organization', 'name' => $sitename, 'url' => $home];
    $logo = $page->get_renderer('core')->get_logo_url();
    if ($logo) {
        $organisation['logo'] = $logo->out(false);
    }
    $meta = [];
    $things = [];
    $entryid = $page->pagetype === 'blog-index' ? optional_param('entryid', 0, PARAM_INT) : 0;
    if ($page->pagetype === 'site-index') {
        $meta = ['type' => 'website', 'title' => $sitename, 'description' => $plain($SITE->summary), 'image' => $logo];
        $things[] = ['@type' => 'WebSite', 'name' => $sitename, 'url' => $home];
        $things[] = $organisation;
    } else if ($page->course->id != SITEID && $page->course->visible && $page->context->get_course_context(false)) {
        $course = $page->course;
        $context = context_course::instance($course->id);
        $title = $name($course->fullname, $context);
        $description = $plain(format_text((string) $course->summary, $course->summaryformat, ['context' => $context]));
        $url = (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false);
        $image = \core_course\external\course_summary_exporter::get_course_image($course)
            ?: theme_educa_stock_picture($page->theme, (int) $course->id, 3);
        $meta = ['type' => 'website', 'title' => $title, 'description' => $description, 'image' => $image, 'url' => $url];
        $thing = ['@type' => 'Course', 'name' => $title, 'description' => $description, 'url' => $url];
        $things[] = array_filter($thing + ['image' => (string) $image, 'provider' => $organisation]);
    } else if ($entryid) {
        $entry = $DB->get_record('post', ['id' => $entryid, 'module' => 'blog', 'publishstate' => 'public']);
        if ($entry) {
            $title = $name($entry->subject, context_system::instance());
            $description = $plain(format_text($entry->summary, $entry->summaryformat));
            $url = (new moodle_url('/blog/index.php', ['entryid' => $entry->id]))->out(false);
            $meta = ['type' => 'article', 'title' => $title, 'description' => $description, 'url' => $url];
            $thing = ['@type' => 'BlogPosting', 'headline' => $title, 'description' => $description, 'url' => $url];
            $thing['datePublished'] = date('c', (int) $entry->created);
            $thing['dateModified'] = date('c', (int) $entry->lastmodified);
            $things[] = array_filter($thing + ['publisher' => $organisation]);
        }
    }
    $path = [];
    foreach ($page->navbar->get_items() as $item) {
        if ($item->has_action() && $item->action instanceof moodle_url) {
            $step = ['@type' => 'ListItem', 'position' => count($path) + 1, 'name' => $plain($item->get_content())];
            $path[] = $step + ['item' => $item->action->out(false)];
        }
    }
    if (count($path) > 1) {
        $things[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $path];
    }

    $html = '';
    if ($meta) {
        $meta += ['url' => $page->url->out(false)];
        $tags = ['og:site_name' => $sitename, 'og:type' => $meta['type'], 'og:title' => $meta['title'], 'og:url' => $meta['url']];
        if ($meta['description'] !== '') {
            $tags['og:description'] = $meta['description'];
            $html .= html_writer::empty_tag('meta', ['name' => 'description', 'content' => $meta['description']]) . "\n";
        }
        if (!empty($meta['image'])) {
            $tags['og:image'] = (string) (is_object($meta['image']) ? $meta['image']->out(false) : $meta['image']);
        }
        foreach ($tags as $property => $content) {
            $html .= html_writer::empty_tag('meta', ['property' => $property, 'content' => $content]) . "\n";
        }
        $card = empty($tags['og:image']) || $page->pagetype === 'site-index' ? 'summary' : 'summary_large_image';
        $html .= html_writer::empty_tag('meta', ['name' => 'twitter:card', 'content' => $card]) . "\n";
    }
    if ($things) {
        // The flags keep any text of the site from ending the script.
        $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $things], $flags);
        $html .= html_writer::tag('script', $json, ['type' => 'application/ld+json']) . "\n";
    }
    return $html;
}

/**
 * Whether the blocks at the side stand open as a column on this page: with the setting, on the pages that visitors
 * read before they learn (list of courses, category, search, information about a course, blog, calendar). Inside a
 * course the content keeps the full width and the blocks stay in their drawer.
 *
 * @param moodle_page $page The page.
 * @return bool
 */
function theme_educa_has_side_column($page): bool {
    if (empty($page->theme->settings->sidecolumn)) {
        return false;
    }
    $type = (string) $page->pagetype;
    $types = ['course-index', 'course-index-category', 'course-search', 'course-info', 'enrol-index', 'calendar-view'];
    return in_array($type, $types, true) || strpos($type, 'blog-') === 0;
}

/**
 * Opens the drawer of the blocks as a column before the page is drawn, on a screen that is wide enough for both.
 * It is opened the way Moodle opens it for a user who has left it open, so its button, the keyboard and screen
 * readers work as always; nothing is stored for the user. On narrower screens it stays a drawer.
 *
 * @param moodle_page $page The page.
 * @return string A script; empty where the blocks stay in their drawer.
 */
function theme_educa_side_column_html($page): string {
    if (!theme_educa_has_side_column($page)) {
        return '';
    }
    return html_writer::script("(function() {
        var drawer = document.getElementById('theme_boost-drawers-blocks'), page = document.getElementById('page');
        if (drawer && page && window.matchMedia('(min-width: 1200px)').matches) {
            drawer.dataset.forceopen = '1';
            drawer.classList.add('show');
            page.classList.add('show-drawer-right');
        }
    })();");
}

/**
 * Lets the browser fetch a page of the site as soon as the visitor aims at its link, where the setting asks for it.
 * Links that change something (log out, delete, anything with a session key) and the administration are left out.
 * Browsers that do not know the rules ignore them.
 *
 * @param moodle_page $page The page.
 * @return string A script with the rules; empty without the setting.
 */
function theme_educa_prefetch_html($page): string {
    global $CFG;

    if (empty($page->theme->settings->prefetch)) {
        return '';
    }
    $skip = 'a[href*="sesskey"], a[href*="logout"], a[href*="delete"], a[href*="action="], a[href*="/admin/"], '
        . 'a[href*="pluginfile.php"], a[download], a[target="_blank"]';
    $rules = ['prefetch' => [[
        'where' => ['and' => [
            ['href_matches' => $CFG->wwwroot . '/*'],
            ['not' => ['selector_matches' => $skip]],
        ]],
        'eagerness' => 'moderate',
    ]]];
    $json = json_encode($rules, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    return html_writer::tag('script', $json, ['type' => 'speculationrules']) . "\n";
}

/**
 * Class of the page that carries the arrangement of the login form.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_login_class($theme): string {
    $position = (string) ($theme->settings->loginposition ?? '');
    return 'educa-login-' . (in_array($position, ['left', 'center', 'right'], true) ? $position : 'split');
}

/**
 * Number of a style chosen in the settings.
 *
 * @param theme_config $theme The theme.
 * @param string $name Setting name.
 * @param int $count How many styles there are.
 * @return int
 */
function theme_educa_style_number($theme, string $name, int $count): int {
    $number = (int) ($theme->settings->$name ?? 1);
    return $number >= 1 && $number <= $count ? $number : 1;
}

/**
 * The classes of the page that carry the styles of the login page, the title band, the blog and the course page.
 *
 * @param moodle_page $page The page.
 * @param bool $hero Whether the page opens with a hero or a slider.
 * @return string[]
 */
function theme_educa_page_classes($page, bool $hero = false): array {
    $theme = $page->theme;
    if ($page->pagelayout === 'login') {
        return [theme_educa_login_class($theme)];
    }
    $classes = [];
    $band = (string) ($theme->settings->titleband ?? 'large');
    // The front page and the administration have a heading of their own or need the room.
    $layouts = ['standard', 'course', 'coursecategory', 'incourse', 'mypublic', 'mycourses', 'mydashboard'];
    // A hero takes the place of the band. The band of a course page shows the picture of the course and stays.
    $replaced = $hero && $page->pagelayout !== 'course';
    if (in_array($band, ['large', 'small'], true) && in_array($page->pagelayout, $layouts, true) && !$replaced) {
        // In an activity and on the dashboard the work comes first, so the band is always small there.
        $band = in_array($page->pagelayout, ['incourse', 'mydashboard'], true) ? 'small' : $band;
        $classes = ['educa-band', 'educa-band-' . $band];
        $plain = $page->pagelayout === 'course' && theme_educa_style_number($theme, 'coursestyle', 3) === 3;
        $picture = theme_educa_course_picture($page) !== '' || $theme->setting_file_url('headingimage', 'headingimage')
            || theme_educa_stock_picture($theme, 2) !== '';
        if ($picture && !$plain) {
            $classes[] = 'educa-band-pictured';
        }
    }
    if (theme_educa_is_quiet($page)) {
        $classes[] = 'educa-quiet';
    }
    if (theme_educa_is_workspace($page)) {
        $classes[] = 'educa-work';
        if (in_array($page->pagelayout, ['course', 'incourse'], true)) {
            $classes[] = 'educa-work--course';
        }
    }
    if (strpos((string) $page->pagetype, 'blog-') === 0) {
        $single = optional_param('entryid', 0, PARAM_INT) || $page->pagetype !== 'blog-index';
        $classes[] = $single ? 'educa-blog-single' : 'educa-blog-' . theme_educa_style_number($theme, 'blogstyle', 6);
    }
    if ($page->pagelayout === 'course' && $page->course->id != SITEID) {
        $classes[] = 'educa-coursepage-' . theme_educa_style_number($theme, 'coursestyle', 3);
    }
    if (theme_educa_has_side_column($page)) {
        $classes[] = 'educa-sidecolumn';
    }
    return $classes;
}

/**
 * The effects that are switches: the names of their settings.
 *
 * @return string[]
 */
function theme_educa_effects(): array {
    return ['effectframe', 'effectveil', 'effectcardglow', 'effectglow', 'effectloadline', 'effectcount'];
}

/**
 * The animations a button can have. One of them is chosen in the settings.
 *
 * @return string[]
 */
function theme_educa_button_effects(): array {
    return ['rise', 'press', 'shine', 'swipe', 'curtain', 'circle', 'flow', 'sheen', 'glow', 'pulse', 'ring'];
}

/**
 * The classes of the page for the effects that are switched on.
 *
 * @param theme_config $theme The theme.
 * @return string[]
 */
function theme_educa_effect_classes($theme): array {
    $classes = [];
    foreach (theme_educa_effects() as $name) {
        if (!empty($theme->settings->$name)) {
            $classes[] = 'educa-fx-' . substr($name, strlen('effect'));
        }
    }
    $button = (string) ($theme->settings->effectbutton ?? '');
    if (in_array($button, theme_educa_button_effects(), true)) {
        $classes[] = 'educa-fx-button-' . $button;
    }
    // The shape of the buttons and the shadow of the cards; an empty choice keeps the design of the theme.
    foreach (['buttonshape' => ['square', 'soft', 'pill'], 'cardshadow' => ['none', 'strong']] as $name => $choices) {
        $value = (string) ($theme->settings->$name ?? '');
        if (in_array($value, $choices, true)) {
            $classes[] = 'educa-' . $name . '-' . $value;
        }
    }
    return $classes;
}

/**
 * Whether the page is an activity that is shown without the footer, the menu and the full width blocks.
 *
 * @param moodle_page $page The page.
 * @return bool
 */
function theme_educa_is_quiet($page): bool {
    $setting = (string) ($page->theme->settings->quietactivities ?? '');
    if (!in_array($setting, ['learners', 'all'], true) || $page->pagelayout !== 'incourse' || $page->user_is_editing()) {
        return false;
    }
    return $setting === 'all' || !has_capability('moodle/course:manageactivities', $page->context);
}

/**
 * The name of the page for the title band, where Moodle would show the name of the site.
 *
 * @param moodle_page $page The page.
 * @return string HTML, empty when the heading of Moodle stays.
 */
function theme_educa_band_title($page): string {
    global $SITE;

    $site = format_string($SITE->fullname, true, ['context' => context_system::instance()]);
    if (!in_array('educa-band', theme_educa_page_classes($page), true) || (string) $page->heading !== $site) {
        return '';
    }
    $title = trim(explode(moodle_page::TITLE_SEPARATOR, (string) $page->title)[0]);
    $names = [$site, format_string($SITE->shortname, true, ['context' => context_system::instance()])];
    return in_array($title, $names, true) ? '' : format_string($title);
}

/**
 * Address of the picture of the course for the title band of the course page.
 *
 * @param moodle_page $page The page.
 * @return string Empty on other pages and for courses without a picture.
 */
function theme_educa_course_picture($page): string {
    if ($page->pagelayout !== 'course' || $page->course->id == SITEID) {
        return '';
    }
    $picture = \core_course\external\course_summary_exporter::get_course_image($page->course);
    $picture = $picture ?: theme_educa_stock_picture($page->theme, (int) $page->course->id, 3);
    return $picture ? str_replace(["'", '\\'], ['%27', '%5C'], (string) $picture) : '';
}

/**
 * A stock photo for a place that has no picture of its own, where the setting asks for stock photos.
 *
 * @param theme_config $theme The theme.
 * @param int $id Number of the thing the photo is for; the same number always gives the same photo.
 * @param int $shift Moves the choice on, so that a course and a category with the same number differ.
 * @return string Address of the photo; empty without the setting or without the photos of local_educacore.
 */
function theme_educa_stock_picture($theme, int $id, int $shift = 0): string {
    global $CFG;

    if (empty($theme->settings->stockphotos)) {
        return '';
    }
    require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
    $source = '\local_educacore\block\items_block';
    return is_callable([$source, 'stock_picture']) ? $source::stock_picture($id, $shift) : '';
}

/**
 * The courses of the catalogue as cards side by side.
 *
 * @return string
 */
function theme_educa_course_grid_scss(): string {
    $list = '.courses:is(.category-browse, .frontpage-course-list-all, .frontpage-course-list-enrolled, .course-search-result)';
    return <<<SCSS
{$list} {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(#{"min(18rem, 100%)"}, 1fr));
    gap: 1.75rem;
    > .coursebox { margin: 0 !important; }
    // The picture stands on top of the card; a course without a picture gets a part of the artwork.
    > .coursebox:not(.collapsed) {
        overflow: hidden;
        > .content, > .content > .d-flex { display: contents !important; }
        .courseimage, &:not(:has(.courseimage))::before { order: 1; margin: -1.5rem -1.5rem 1.25rem; }
        .courseimage img { display: block; width: 100%; border-radius: 0; }
        .courseimage ~ .courseimage { display: none; }
        &:not(:has(.courseimage))::before {
            flex: none;
            aspect-ratio: 16 / 10;
            background: var(--educa-art) 0 0 / 60rem;
            content: "";
        }
        &:nth-of-type(3n + 1)::before { background-position: -13.7rem -8.6rem; }
        &:nth-of-type(3n + 2)::before { background-position: -27.4rem -17.2rem; }
        > .info { order: 2; align-items: flex-start; justify-content: space-between; }
        .coursefile { order: 3; }
        .content .flex-grow-1 { order: 4; flex-grow: 1; }
    }
    > :not(.coursebox) { grid-column: 1 / -1; }
}

SCSS;
}

/**
 * The footer columns that have a title or a text.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when no column is filled.
 */
function theme_educa_footer_columns($theme): string {
    $columns = '';
    for ($i = 1; $i <= 4; $i++) {
        $title = trim((string) ($theme->settings->{'footertitle' . $i} ?? ''));
        $body = trim((string) ($theme->settings->{'footerbody' . $i} ?? ''));
        if ($title === '' && $body === '') {
            continue;
        }
        $column = $title === '' ? '' : html_writer::tag('h2', format_string($title), ['class' => 'h5']);
        $column .= $body === '' ? '' : format_text($body, FORMAT_HTML, ['context' => context_system::instance()]);
        $columns .= html_writer::div($column, 'col-sm-6 col-lg');
    }
    return $columns === '' ? '' : html_writer::div($columns, 'row educa-footer__columns text-start');
}

/**
 * An address an administrator may link to: https or a path on this site.
 *
 * @param string $address Stored address.
 * @return string Empty when the address is not acceptable.
 */
function theme_educa_safe_url(string $address): string {
    $address = trim($address);
    if (strpos($address, 'https://') !== 0 && !preg_match('~^/(?!/)~', $address)) {
        return '';
    }
    $address = clean_param($address, PARAM_URL);
    if ($address === '') {
        return '';
    }
    try {
        return (new moodle_url($address))->out(false);
    } catch (moodle_exception $e) {
        // Incomplete addresses such as "https://" pass the cleaning; they must not break the page.
        return '';
    }
}

/**
 * The links of the footer menu, one "Name|address" per line.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when there is no usable line.
 */
function theme_educa_footer_menu($theme): string {
    $links = '';
    foreach (preg_split('/\R/', (string) ($theme->settings->footermenu ?? '')) as $line) {
        [$name, $address] = array_map('trim', explode('|', $line, 2) + ['', '']);
        $url = theme_educa_safe_url($address);
        if ($name === '' || $url === '') {
            continue;
        }
        $links .= html_writer::tag('li', html_writer::link($url, format_string($name)));
    }
    if ($links === '') {
        return '';
    }
    $list = html_writer::tag('ul', $links, ['class' => 'educa-footer__menu list-unstyled']);
    return html_writer::tag('nav', $list, ['aria-label' => get_string('footermenu', 'theme_educa')]);
}

/**
 * The tabs of the settings page and the settings on them, in this order.
 *
 * @return array[] Tab => names of the settings.
 */
function theme_educa_setting_tabs(): array {
    $columns = $tiles = [];
    for ($i = 1; $i <= 4; $i++) {
        array_push($columns, 'footertitle' . $i, 'footerbody' . $i);
        array_push($tiles, 'tiletitle' . $i, 'tiletext' . $i, 'tileurl' . $i, 'tileicon' . $i, 'tilecolour' . $i);
    }
    return [
        'general' => array_merge(
            ['brandcolor', 'secondarycolor', 'gradientstart', 'gradientend', 'backgroundimage', 'backtotop', 'pagetransitions',
                'prefetch', 'pagemeta', 'sidecolumn'],
            // From Moodle 5.3 on the colour modes are a setting of Boost.
            theme_educa_core_has_colour_modes() ? [] : ['darkmode'],
            theme_educa_effects(),
            ['effectbutton', 'buttonshape', 'cardshadow']
        ),
        'fonts' => [
            'textfont', 'headingfont', 'googlefonts', 'googletextfont', 'googleheadingfont', 'fontbody', 'fontheading',
        ],
        'header' => [
            'headerstyle', 'headercolour', 'logolight', 'logoheight', 'primarymenu', 'categorymenu', 'headeremail',
            'headerphone', 'headerctatext', 'headerctaurl', 'titleband', 'headingimage', 'stockphotos', 'hidebreadcrumb',
            'breadcrumbcaps',
        ],
        'footer' => array_merge(
            ['footerstyle', 'footercolour', 'footerlogo', 'footercall'],
            $columns,
            ['footermenu', 'footertext']
        ),
        'social' => array_map(fn($name) => 'social_' . $name, array_keys(theme_educa_social_networks())),
        'courses' => [
            'coursestyle', 'coursegrid', 'categorycards', 'cardprice', 'cardrating', 'cardparticipants', 'cardupdated',
            'showcoursecategory', 'showcoursestart', 'activitynavigation', 'quietactivities',
        ],
        'pages' => array_merge(
            [
                'loginposition', 'loginpopup', 'liveeditor', 'loginbackgroundimage', 'blogstyle', 'blogbyline',
                'profilecourses', 'profileviews', 'workdashboard', 'workprofile', 'workcourse', 'workenrolled',
                'worksticky', 'workhead',
            ],
            $tiles
        ),
        'advanced' => ['exposeblocks', 'scsspre', 'scss'],
    ];
}

/**
 * The four tiles of the Dashboard.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when no tile has a title.
 */
function theme_educa_dashboard_tiles($theme): string {
    // The icons are those of the blocks, the ones drawn for Educa among them.
    $known = class_exists('\local_educacore\safe') ? \local_educacore\safe::icons() : [];
    $tiles = '';
    for ($i = 1; $i <= 4; $i++) {
        $title = trim((string) ($theme->settings->{'tiletitle' . $i} ?? ''));
        if ($title === '') {
            continue;
        }
        $text = trim((string) ($theme->settings->{'tiletext' . $i} ?? ''));
        $url = theme_educa_safe_url((string) ($theme->settings->{'tileurl' . $i} ?? ''));
        $icon = (string) ($theme->settings->{'tileicon' . $i} ?? '');
        $class = $known[$icon] ?? (preg_match('/^[a-z-]+$/', $icon) ? 'fa fa-' . $icon : '');
        $body = $class === '' ? '' : html_writer::tag('i', '', ['class' => 'educa-tile__icon ' . $class, 'aria-hidden' => 'true']);
        $body .= html_writer::tag('span', format_string($title), ['class' => 'h5 d-block']);
        $body .= $text === '' ? '' : html_writer::tag('span', format_string($text), ['class' => 'd-block']);
        $attributes = ['class' => 'educa-tile educa-tile--' . $i];
        $tile = $url === '' ? html_writer::div($body, $attributes['class']) : html_writer::link($url, $body, $attributes);
        $tiles .= html_writer::div($tile, 'col-sm-6 col-xl');
    }
    return $tiles === '' ? '' : html_writer::div($tiles, 'row educa-tiles container-fluid');
}

/**
 * Category and start date of the course, for the course page.
 *
 * @param moodle_page $page The page.
 * @return string HTML, empty when both are switched off or the page is not a course.
 */
function theme_educa_course_meta($page): string {
    $course = $page->course;
    if ($page->pagelayout !== 'course' || $course->id == SITEID) {
        return '';
    }
    $items = '';
    if (!empty($page->theme->settings->showcoursecategory)) {
        $category = core_course_category::get($course->category, IGNORE_MISSING);
        if ($category) {
            $label = get_string('category') . ': ' . $category->get_formatted_name();
            $items .= html_writer::tag('li', $label, ['class' => 'list-inline-item']);
        }
    }
    if (!empty($page->theme->settings->showcoursestart) && !empty($course->startdate)) {
        $date = userdate($course->startdate, get_string('strftimedate', 'langconfig'));
        $items .= html_writer::tag('li', get_string('startdate') . ': ' . $date, ['class' => 'list-inline-item']);
    }
    return $items === '' ? '' : html_writer::tag('ul', $items, ['class' => 'educa-coursemeta list-inline']);
}

/**
 * Relative luminance of a colour as defined by WCAG.
 *
 * @param string $colour Colour as #rgb or #rrggbb.
 * @return float
 */
function theme_educa_luminance(string $colour): float {
    $hex = ltrim($colour, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    $channels = [];
    foreach (str_split($hex, 2) as $part) {
        $value = hexdec($part) / 255;
        $channels[] = $value <= 0.04045 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4);
    }
    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Black or white, whichever reads better on a background colour.
 *
 * @param string $colour Hex colour with three or six digits.
 * @return string
 */
function theme_educa_text_colour(string $colour): string {
    // The contrast with black is higher than with white above this luminance.
    return theme_educa_luminance($colour) > 0.179 ? '#000000' : '#ffffff';
}

/**
 * Text colour for a surface of the design: white, the navy of the theme, or black where navy is not dark enough.
 *
 * @param string $colour Colour of the surface as #rgb or #rrggbb.
 * @return string
 */
function theme_educa_text_on(string $colour): string {
    $text = theme_educa_text_colour($colour);
    $contrast = (theme_educa_luminance($colour) + 0.05) / (theme_educa_luminance('#06122b') + 0.05);
    return $text === '#000000' && $contrast >= 4.5 ? '#06122b' : $text;
}

/**
 * The colour itself when it can be read on white, otherwise the lightest darker form of it that can.
 *
 * @param string $colour Colour as #rgb or #rrggbb.
 * @return string
 */
function theme_educa_readable_colour(string $colour): string {
    $hex = ltrim($colour, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    // Five to one leaves room for the lightly tinted surfaces.
    for ($share = 100; 1.05 / (theme_educa_luminance($colour) + 0.05) < 5; $share -= 4) {
        $parts = array_map(fn($part) => (int) round(hexdec($part) * ($share - 4) / 100), str_split($hex, 2));
        $colour = sprintf('#%02x%02x%02x', ...$parts);
    }
    return $colour;
}

/**
 * Styles of the settings that change colours, the page header, the breadcrumb and the main menu.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_get_setting_scss($theme): string {
    $scss = '';
    $footer = trim((string) ($theme->settings->footercolour ?? ''));
    if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $footer)) {
        $text = theme_educa_text_colour($footer);
        $scss .= ".educa-footer { background-color: {$footer}; color: {$text}; background-image: none; "
            . "--educa-heading: {$text}; --educa-line: currentcolor; }\n";
        $scss .= ".educa-footer a:not(.btn), .educa-footer a:not(.btn):hover { color: {$text}; "
            . "text-decoration: underline; }\n";
    }
    // Without a picture of its own the band gets a stock photo, where the setting asks for stock photos.
    $image = $theme->setting_file_url('headingimage', 'headingimage') ?: theme_educa_stock_picture($theme, 2);
    if (!empty($image)) {
        // Read by the title band, which lays a dark layer over it. Pages without a band stay as they are.
        $scss .= "body { --educa-band-picture: url(\"{$image}\"); }\n";
    }
    $colour = trim((string) ($theme->settings->headercolour ?? ''));
    $style = theme_educa_header_style($theme);
    $scss .= theme_educa_header_scss($colour === '' ? $style['colour'] : $colour);
    if ($colour !== '') {
        // A colour of the settings replaces the gradient of the style.
        $scss .= ".navbar.fixed-top { background-image: none !important; }\n";
    }
    $scss .= theme_educa_logo_scss($theme, $colour === '' ? $style['colour'] : $colour);
    $scss .= theme_educa_login_scss($theme);
    $scss .= theme_educa_transition_scss($theme);
    for ($i = 1; $i <= 4; $i++) {
        $tile = trim((string) ($theme->settings->{'tilecolour' . $i} ?? ''));
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $tile)) {
            $scss .= ".educa-tile--{$i} { --educa-tile: {$tile}; --educa-tile-text: " . theme_educa_text_colour($tile) . "; }\n";
        }
    }
    if (isset($theme->settings->blogbyline) && empty($theme->settings->blogbyline)) {
        $scss .= ".path-blog .blog_entry .author { display: none; }\n";
    }
    $scss .= empty($theme->settings->coursegrid) ? '' : theme_educa_course_grid_scss();
    if (!empty($theme->settings->breadcrumbcaps)) {
        $scss .= ".breadcrumb { text-transform: uppercase; }\n";
    }
    // The menu of the top bar, and on small screens the button that opens it in a drawer.
    $menu = (string) ($theme->settings->primarymenu ?? '');
    $toggler = '.navbar-toggler[data-target="theme_boost-drawers-primary"]';
    if ($menu === 'none') {
        $scss .= ".primary-navigation, {$toggler} { display: none !important; }\n";
    } else if ($menu === 'loggedin') {
        $scss .= "body.notloggedin .primary-navigation, body.notloggedin {$toggler} { display: none !important; }\n";
    }
    return $scss;
}

/**
 * The logo of the top bar: a light version for dark bars, and its height on wide screens.
 *
 * @param theme_config $theme The theme.
 * @param string $colour Colour of the bar, empty when it follows the colour mode.
 * @return string
 */
function theme_educa_logo_scss($theme, string $colour): string {
    $scss = '';
    $image = $theme->setting_file_url('logolight', 'logolight');
    if (!empty($image)) {
        // Only the picture is exchanged; its name for screen readers stays that of the site.
        $rule = "{ content: url(\"{$image}\"); }\n";
        if ($colour === '') {
            $scss .= "[data-bs-theme=\"dark\"] .navbar.fixed-top .logo {$rule}";
        } else if (theme_educa_text_colour($colour) === '#ffffff') {
            $scss .= ".navbar.fixed-top .logo {$rule}";
        }
        $scss .= "[data-bs-theme=\"dark\"] .drawer-primary .logo {$rule}";
        // The light footers become dark in the dark mode.
        $scss .= "[data-bs-theme=\"dark\"] :is(.educa-footer--3, .educa-footer--4, .educa-footer--7, .educa-footer--9) "
            . ".educa-footer__logo {$rule}";
    }
    $height = (int) ($theme->settings->logoheight ?? 0);
    if ($height >= 20 && $height <= 120) {
        $scss .= "@media (min-width: 992px) { .navbar.fixed-top .navbar-brand .logo { height: {$height}px !important; } }\n";
    }
    return $scss;
}

/**
 * The top level course categories as one entry of the main menu, in the format of the custom menu items.
 *
 * @return string Empty when there is no category the user may see.
 */
function theme_educa_category_menu(): string {
    $lines = '';
    // The top is asked for directly: get(0) stops the page for visitors who may not browse the courses.
    foreach (array_slice(core_course_category::top()->get_children(), 0, 20) as $category) {
        // In a custom menu line "|" separates the parts and leading hyphens give the depth.
        $name = trim(str_replace(['|', "\r", "\n"], ' ', $category->name), ' -');
        if ($name !== '') {
            $url = new moodle_url('/course/index.php', ['categoryid' => $category->id]);
            $lines .= "\n-{$name}|" . $url->out(false);
        }
    }
    return $lines === '' ? '' : get_string('categories') . $lines;
}

/**
 * The courses in which a user is listed as a course contact (teacher) and which the viewer may see.
 *
 * @param int $userid The user.
 * @return array Course id => formatted name.
 */
function theme_educa_taught_courses(int $userid): array {
    global $CFG, $DB;

    if (empty($CFG->coursecontact)) {
        return [];
    }
    [$insql, $params] = $DB->get_in_or_equal(explode(',', $CFG->coursecontact), SQL_PARAMS_NAMED);
    $sql = "SELECT DISTINCT c.id, c.fullname, c.category, c.visible, c.sortorder
              FROM {course} c
              JOIN {context} ctx ON ctx.instanceid = c.id AND ctx.contextlevel = :level
              JOIN {role_assignments} ra ON ra.contextid = ctx.id
             WHERE ra.userid = :userid AND ra.roleid $insql
          ORDER BY c.sortorder";
    $params += ['level' => CONTEXT_COURSE, 'userid' => $userid];
    $courses = [];
    foreach ($DB->get_records_sql($sql, $params, 0, 50) as $course) {
        if (core_course_category::can_view_course_info($course)) {
            $courses[$course->id] = format_string($course->fullname, true, ['context' => context_course::instance($course->id)]);
        }
    }
    return $courses;
}

/**
 * Counts a view of a profile, once per session of the viewer. No address of the viewer is stored.
 *
 * @param int $userid Owner of the profile.
 * @return int Number of views.
 */
function theme_educa_count_profile_view(int $userid): int {
    global $SESSION, $USER;

    $views = (int) get_user_preferences('theme_educa_profileviews', 0, $userid);
    if (isloggedin() && !isguestuser() && $USER->id != $userid && empty($SESSION->theme_educa_viewed[$userid])) {
        $SESSION->theme_educa_viewed[$userid] = true;
        set_user_preference('theme_educa_profileviews', ++$views, $userid);
    }
    return $views;
}

/**
 * Adds the taught courses and the number of views to the profile, when the theme settings ask for them.
 *
 * @param \core_user\output\myprofile\tree $tree Profile tree.
 * @param stdClass $user Owner of the profile.
 * @param bool $iscurrentuser Whether the viewer looks at the own profile.
 * @param stdClass|null $course Course of the profile page.
 */
function theme_educa_myprofile_navigation(\core_user\output\myprofile\tree $tree, $user, $iscurrentuser, $course): void {
    $items = [];
    if (get_config('theme_educa', 'profilecourses')) {
        $links = '';
        foreach (theme_educa_taught_courses((int) $user->id) as $id => $name) {
            $links .= html_writer::tag('li', html_writer::link(new moodle_url('/course/view.php', ['id' => $id]), $name));
        }
        if ($links !== '') {
            $items['taughtcourses'] = html_writer::tag('ul', $links, ['class' => 'list-unstyled']);
        }
    }
    if (get_config('theme_educa', 'profileviews')) {
        $items['profileviews'] = (string) theme_educa_count_profile_view((int) $user->id);
    }
    if (!$items) {
        return;
    }
    $category = 'theme_educa';
    $tree->add_category(new \core_user\output\myprofile\category($category, get_string('pluginname', 'theme_educa')));
    foreach ($items as $name => $content) {
        $tree->add_node(new \core_user\output\myprofile\node(
            $category,
            'theme_educa_' . $name,
            get_string($name === 'profileviews' ? 'profileviewcount' : $name, 'theme_educa'),
            null,
            null,
            $content
        ));
    }
}

/**
 * The styles of the header: height on wide screens in pixels, colour of a dark bar and the parts it is made of.
 *
 * Parts: over (transparent above the opening picture of the front page), strip (line with the contacts), cats (button
 * with the course categories), search (search field), find (round search button), row (menu in a row of its own),
 * center and end (place of the menu), brand (logo in the middle), boxed, slim, float, caps and tabs (bar at the bottom
 * of phones).
 *
 * @return array[] Number of the style => [height, colour, parts].
 */
function theme_educa_header_styles(): array {
    return [
        1 => [84, '#000012', 'over'],
        2 => [80, '', 'cats search'],
        3 => [80, '#0039a0', 'paint cats end'],
        4 => [84, '#000012', 'over center'],
        5 => [132, '', 'cats search row rowdark'],
        6 => [118, '', 'strip end'],
        7 => [128, '', 'brand row center'],
        8 => [84, '#050b1f', 'boxed'],
        9 => [60, '', 'slim'],
        10 => [84, '#000012', 'over find'],
        11 => [92, '', 'float center'],
        12 => [76, '#050b1f', 'end'],
        13 => [118, '', 'strip strippaint caps end'],
        14 => [132, '', 'wide search row'],
        15 => [64, '', 'slim center find tabs'],
    ];
}

/**
 * The chosen style of the header.
 *
 * @param theme_config $theme The theme.
 * @return array With number, height, colour and parts.
 */
function theme_educa_header_style($theme): array {
    $styles = theme_educa_header_styles();
    $number = (int) ($theme->settings->headerstyle ?? 1);
    $number = isset($styles[$number]) ? $number : 1;
    [$height, $colour, $parts] = $styles[$number];
    return ['number' => $number, 'height' => $height, 'colour' => $colour, 'parts' => explode(' ', $parts)];
}

/**
 * Height of the header in pixels. A line for the contacts takes no space while there are none.
 *
 * @param theme_config $theme The theme.
 * @return int
 */
function theme_educa_header_height($theme): int {
    $style = theme_educa_header_style($theme);
    $empty = in_array('strip', $style['parts']) && theme_educa_strip_html($theme) === '';
    return $style['height'] - ($empty ? 42 : 0);
}

/**
 * The classes of the page that carry the style of the header.
 *
 * @param theme_config $theme The theme.
 * @param bool $over The page opens with a picture the header may lie on.
 * @return string[]
 */
function theme_educa_header_classes($theme, bool $over): array {
    $style = theme_educa_header_style($theme);
    $classes = ['educa-header-' . $style['number']];
    foreach ($style['parts'] as $part) {
        if ($part === 'over' ? $over : ($part !== 'strip' || theme_educa_strip_html($theme) !== '')) {
            $classes[] = 'educa-bar-' . $part;
        }
    }
    return $classes;
}

/**
 * Whether the full width region starts with a dark picture block, on which a transparent header stays readable.
 *
 * @param string $region HTML of the region.
 * @return bool
 */
function theme_educa_opens_dark(string $region): bool {
    if (!preg_match('/data-block="([a-z0-9_]+)"/', $region, $match)) {
        return false;
    }
    return (bool) preg_match('/^educa_(slider_[1-8](_v)?|hero_[1345]|parallax(_apps|_counters|_features)?)$/', $match[1]);
}

/**
 * Whether the full width region starts with a hero or a slider.
 *
 * @param string $region HTML of the region.
 * @return bool
 */
function theme_educa_opens_hero(string $region): bool {
    return (bool) preg_match('/^data-block="educa_(slider|hero)_/', (string) strstr($region, 'data-block="'));
}

/**
 * The line above the bar: contacts and the social networks.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when the style has no line or there is nothing to show.
 */
function theme_educa_strip_html($theme): string {
    if (!in_array('strip', theme_educa_header_style($theme)['parts'])) {
        return '';
    }
    $html = theme_educa_contacts_html($theme, 'strip') . theme_educa_social_links($theme);
    return $html === '' ? '' : html_writer::div(html_writer::div($html, 'educa-strip__inner'), 'educa-strip');
}

/**
 * The parts of the bar next to the menu: button with the categories and search for courses.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_header_tools($theme): string {
    $parts = theme_educa_header_style($theme)['parts'];
    $html = '';
    if (in_array('cats', $parts)) {
        $links = '';
        foreach (theme_educa_categories() as [$name, $url]) {
            $links .= html_writer::tag('li', html_writer::link($url, $name));
        }
        if ($links !== '') {
            $glyph = html_writer::tag('i', '', ['class' => 'fa fa-th-large', 'aria-hidden' => 'true']);
            $summary = html_writer::tag('summary', $glyph . html_writer::span(get_string('categories')));
            $list = html_writer::tag('ul', $links, ['class' => 'list-unstyled']);
            $html .= html_writer::tag('details', $summary . $list, ['class' => 'educa-cats']);
        }
    }
    $search = (new moodle_url('/course/search.php'))->out(false);
    $label = get_string('searchcourses');
    $glyph = html_writer::tag('i', '', ['class' => 'fa fa-search', 'aria-hidden' => 'true']);
    if (in_array('search', $parts)) {
        $field = html_writer::empty_tag('input', [
            'type' => 'search',
            'name' => 'search',
            'class' => 'form-control',
            'placeholder' => $label,
            'aria-label' => $label,
            'required' => 'required',
        ]);
        $button = html_writer::tag('button', $glyph, ['type' => 'submit', 'class' => 'btn', 'aria-label' => get_string('search')]);
        $html .= html_writer::tag('form', $field . $button, [
            'action' => $search,
            'method' => 'get',
            'role' => 'search',
            'class' => 'educa-find-field',
        ]);
    }
    if (in_array('search', $parts) || in_array('find', $parts)) {
        $html .= html_writer::link($search, $glyph, ['class' => 'educa-find', 'aria-label' => $label, 'title' => $label]);
    }
    return $html === '' ? '' : html_writer::div($html, 'educa-tools');
}

/**
 * Whether the page is shown as a workspace, with the menu of the person at the side: the dashboard, the profile, and the
 * pages of a course and its activities.
 *
 * @param moodle_page $page The page.
 * @return bool
 */
function theme_educa_is_workspace($page): bool {
    if (!isloggedin() || isguestuser()) {
        return false;
    }
    $settings = $page->theme->settings;
    if (in_array($page->pagelayout, ['mydashboard', 'mycourses'], true)) {
        return !empty($settings->workdashboard);
    }
    if (in_array($page->pagelayout, ['course', 'incourse'], true)) {
        // The pages of the site itself are no course, and a quiet activity leaves out everything beside the work.
        if (empty($settings->workcourse) || $page->course->id == SITEID || theme_educa_is_quiet($page)) {
            return false;
        }
        // Where the setting asks for it, only people enrolled in the course get the menu.
        return empty($settings->workenrolled) || is_enrolled(context_course::instance($page->course->id), null, '', true);
    }
    return $page->pagelayout === 'mypublic' && !empty($settings->workprofile);
}

/**
 * The menu of the workspace: the person and their own pages. Empty where the page is no workspace.
 *
 * @param moodle_page $page The page.
 * @return string
 */
function theme_educa_work_html($page): string {
    global $CFG, $OUTPUT, $USER;

    if (!theme_educa_is_workspace($page)) {
        return '';
    }
    // Older versions have no switch for these two pages: there they always exist.
    $on = fn(string $name) => !isset($CFG->$name) || !empty($CFG->$name);
    $entries = [];
    if ($on('enabledashboard')) {
        $entries[] = ['/my/', 'fa-home', get_string('myhome'), []];
    }
    if ($on('enablemycourses')) {
        $entries[] = ['/my/courses.php', 'fa-graduation-cap', get_string('mycourses'), []];
    }
    $entries[] = ['/user/profile.php', 'fa-user', get_string('profile'), ['id' => $USER->id]];
    $entries[] = ['/grade/report/overview/index.php', 'fa-table', get_string('grades', 'grades'), []];
    if (!empty($CFG->messaging)) {
        $entries[] = ['/message/index.php', 'fa-comments', get_string('messages', 'message'), []];
    }
    $entries[] = ['/calendar/view.php', 'fa-calendar', get_string('calendar', 'calendar'), ['view' => 'month']];
    if (has_capability('moodle/user:manageownfiles', context_user::instance($USER->id))) {
        $entries[] = ['/user/files.php', 'fa-file', get_string('privatefiles'), []];
    }
    $entries[] = ['/user/preferences.php', 'fa-cog', get_string('preferences'), []];
    $entries[] = ['/login/logout.php', 'fa-sign-out', get_string('logout'), ['sesskey' => sesskey()]];
    $items = '';
    foreach ($entries as [$path, $icon, $text, $params]) {
        $url = new moodle_url($path, $params);
        $attributes = ['class' => 'educa-work__link'];
        if ($page->has_set_url() && $page->url->compare($url, URL_MATCH_BASE)) {
            $attributes['aria-current'] = 'page';
        }
        $label = html_writer::span('', 'fa ' . $icon, ['aria-hidden' => 'true']) . html_writer::span($text);
        $items .= html_writer::tag('li', html_writer::link($url, $label, $attributes));
    }
    $picture = $OUTPUT->user_picture($USER, ['size' => 64, 'link' => false, 'alttext' => false]);
    $me = html_writer::div($picture . html_writer::tag('strong', fullname($USER)), 'educa-work__me');
    $settings = $page->theme->settings;
    $class = 'educa-work__rail educa-work__rail--' . (($settings->workhead ?? '') === 'plain' ? 'plain' : 'gradient');
    $class .= !isset($settings->worksticky) || !empty($settings->worksticky) ? ' educa-work__rail--sticky' : '';
    $list = html_writer::tag('ul', $items, ['class' => 'list-unstyled']);
    return html_writer::tag('nav', $me . $list, ['class' => $class, 'aria-label' => get_string('workmenu', 'theme_educa')]);
}

/**
 * The live editor: a workspace over the whole window, with the preview of an Educa block at one side and its settings
 * form at the other. The preview follows the form while it is filled in. Empty on every other page, and when the
 * setting is off.
 *
 * @param moodle_page $page The page.
 * @return string
 */
function theme_educa_liveedit_html($page): string {
    global $DB;

    $id = optional_param('bui_editid', 0, PARAM_INT);
    if (!$id || empty($page->theme->settings->liveeditor)) {
        return '';
    }
    $name = (string) $DB->get_field('block_instances', 'blockname', ['id' => $id]);
    if (strpos($name, 'educa_') !== 0) {
        return '';
    }
    $s = fn(string $key) => get_string($key, 'theme_educa');
    $widths = '';
    foreach (['' => 'liveedit_desktop', '768' => 'liveedit_tablet', '390' => 'liveedit_phone'] as $width => $key) {
        $widths .= html_writer::tag('button', $s($key), [
            'type' => 'button',
            'class' => 'btn btn-sm btn-outline-secondary',
            'data-educa-width' => $width,
            'aria-pressed' => $width === '' ? 'true' : 'false',
        ]);
    }
    $bar = html_writer::tag('strong', $s('liveedit_open'), ['class' => 'educa-liveedit__name']);
    $bar .= theme_educa_liveedit_blocks($id, format_string(get_string('pluginname', 'block_' . $name)));
    $bar .= html_writer::span('', 'educa-liveedit__state', ['role' => 'status', 'data-educa-updating' => $s('liveedit_updating')]);
    $bar .= html_writer::div($widths, 'educa-liveedit__widths', ['role' => 'group', 'aria-label' => $s('liveedit_width')]);
    $steps = '';
    foreach (['undo', 'redo'] as $step) {
        $steps .= html_writer::tag('button', $s('liveedit_' . $step), [
            'type' => 'button',
            'class' => 'btn btn-sm btn-outline-secondary',
            'data-educa-liveedit-step' => $step,
            'disabled' => 'disabled',
        ]);
    }
    $bar .= html_writer::div($steps, 'educa-liveedit__steps');
    $bar .= html_writer::tag('button', $s('liveedit_panel_hide'), [
        'type' => 'button',
        'class' => 'btn btn-sm btn-outline-secondary',
        'data-educa-liveedit-panel' => $s('liveedit_panel_show'),
        'aria-expanded' => 'true',
    ]);
    $bar .= html_writer::tag('button', $s('liveedit_close'), [
        'type' => 'button',
        'class' => 'btn btn-sm btn-outline-secondary',
        'data-educa-liveedit-close' => 1,
    ]);
    // The settings are in three parts, as in a page builder: what the block says, how it looks, and where it stands.
    $tabs = '';
    foreach (['content', 'style', 'advanced'] as $tab) {
        $tabs .= html_writer::tag('button', $s('liveedit_tab_' . $tab), [
            'type' => 'button',
            'class' => 'educa-liveedit__tab',
            'data-educa-tab' => $tab,
            'aria-pressed' => $tab === 'content' ? 'true' : 'false',
        ]);
    }
    $tabs = html_writer::div($tabs, 'educa-liveedit__tabs', ['role' => 'group', 'aria-label' => $s('liveedit_tabs')]);
    $search = html_writer::empty_tag('input', [
        'type' => 'search',
        'class' => 'form-control educa-liveedit__search',
        'placeholder' => $s('liveedit_search'),
        'aria-label' => $s('liveedit_search'),
        'autocomplete' => 'off',
    ]);
    $tabs = html_writer::div($search . $tabs, 'educa-liveedit__head', ['data-educa-canvas-hint' => $s('liveedit_canvas')]);
    $url = (new moodle_url('/local/educacore/preview.php', ['id' => $id]))->out(false);
    $frame = html_writer::tag('iframe', '', ['name' => 'educa-liveedit-frame', 'title' => $s('liveedit_frame'), 'src' => $url]);
    $html = html_writer::div($bar, 'educa-liveedit__bar') . html_writer::div($frame, 'educa-liveedit__stage') . $tabs;
    return html_writer::div($html, 'educa-liveedit', ['data-educa-liveedit' => $url, 'hidden' => 'hidden']);
}

/**
 * The block in the live editor, as a choice among the Educa blocks of the page: the editor goes from block to block
 * of the page without leaving the workspace. A page with one such block shows its name only.
 *
 * @param int $id Instance of the block in the editor.
 * @param string $name Name of that block.
 * @return string
 */
function theme_educa_liveedit_blocks(int $id, string $name): string {
    global $CFG;

    $options = [];
    $chosen = '';
    $source = theme_educa_first_page();
    foreach ($source ? $source->blocks->get_regions() : [] as $region) {
        foreach ($source->blocks->get_blocks_for_region($region) as $block) {
            if (!($block instanceof \local_educacore\block\base) || !$block->user_can_edit()) {
                continue;
            }
            $url = new moodle_url($source->url, ['bui_editid' => $block->instance->id, 'sesskey' => sesskey()]);
            $title = format_string(get_string('pluginname', 'block_' . $block->instance->blockname));
            $options[$url->out(false)] = (count($options) + 1) . '. ' . $title;
            if ((int) $block->instance->id === $id) {
                $chosen = $url->out(false);
            }
        }
    }
    if (count($options) < 2 || $chosen === '') {
        return html_writer::span($name, 'educa-liveedit__block');
    }
    return html_writer::select($options, 'educa_liveedit_blocks', $chosen, false, [
        'class' => ($CFG->branch >= 500 ? 'form-select form-select-sm' : 'custom-select custom-select-sm')
            . ' educa-liveedit__blocks',
        'aria-label' => get_string('liveedit_blocks', 'theme_educa'),
        'data-educa-liveedit-blocks' => 1,
    ]);
}

/**
 * The login form in a window over the page, for visitors who are not logged in. Empty when the setting is off.
 *
 * The form is the plain form of Moodle with its login token, so password managers fill it in and every check of
 * the login page still applies. Without the script of the theme the link of the header opens the login page as before.
 *
 * @param moodle_page $page The page.
 * @return string
 */
function theme_educa_login_dialog_html($page): string {
    global $CFG;

    if (
        empty($page->theme->settings->loginpopup) || (isloggedin() && !isguestuser())
            || $page->pagelayout === 'login' || !empty($CFG->alternateloginurl)
    ) {
        return '';
    }
    $s = fn(string $name) => get_string($name, 'theme_educa');
    $field = function (string $name, string $type, string $label, string $complete): string {
        $id = 'educa-login-' . $name;
        $input = ['type' => $type, 'name' => $name, 'id' => $id, 'class' => 'form-control', 'autocomplete' => $complete];
        $html = html_writer::label($label, $id, false, ['class' => 'form-label']);
        $html .= html_writer::empty_tag('input', $input + ['required' => 'required']);
        return html_writer::div($html, 'educa-login-dialog__field');
    };
    $loginurl = get_login_url();
    $form = html_writer::empty_tag('input', [
        'type' => 'hidden',
        'name' => 'logintoken',
        'value' => \core\session\manager::get_login_token(),
    ]);
    $form .= $field('username', 'text', get_string('username'), 'username');
    $form .= $field('password', 'password', get_string('password'), 'current-password');
    $form .= html_writer::tag('button', get_string('login'), ['type' => 'submit', 'class' => 'btn btn-primary']);
    $links = html_writer::link(new moodle_url('/login/forgot_password.php'), get_string('forgotten'));
    $links .= html_writer::link($loginurl, $s('loginpopup_more'));
    $close = html_writer::tag('button', html_writer::span('', 'fa fa-xmark', ['aria-hidden' => 'true']), [
        'type' => 'submit',
        'class' => 'educa-login-dialog__close',
        'aria-label' => get_string('closebuttontitle'),
    ]);
    $html = html_writer::tag('form', $close, ['method' => 'dialog']);
    $html .= html_writer::tag('h2', get_string('login'), ['id' => 'educa-login-title', 'class' => 'h4']);
    $html .= html_writer::tag('form', $form, ['method' => 'post', 'action' => $loginurl, 'class' => 'educa-login-dialog__form']);
    $html .= html_writer::div($links, 'educa-login-dialog__links');
    $attributes = ['class' => 'educa-login-dialog', 'id' => 'educa-login-dialog', 'aria-labelledby' => 'educa-login-title'];
    return html_writer::tag('dialog', $html, $attributes + ['data-educa-login' => $loginurl]);
}

/**
 * The bar at the bottom of phones.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_tabbar_html($theme): string {
    if (!in_array('tabs', theme_educa_header_style($theme)['parts'])) {
        return '';
    }
    $entries = [
        ['/?redirect=0', 'fa fa-home', get_string('home')],
        ['/course/index.php', 'fa fa-th-large', get_string('courses')],
        ['/course/search.php', 'fa fa-search', get_string('search')],
    ];
    if (isloggedin() && !isguestuser()) {
        $entries[] = ['/my/courses.php', 'fa fa-graduation-cap', get_string('mycourses')];
        $entries[] = ['/my/', 'fa fa-dashboard', get_string('myhome')];
    } else {
        $entries[] = ['/login/index.php', 'fa fa-sign-in', get_string('login')];
    }
    $html = '';
    foreach ($entries as [$path, $icon, $text]) {
        $glyph = html_writer::tag('i', '', ['class' => $icon, 'aria-hidden' => 'true']);
        $html .= html_writer::link(new moodle_url($path), $glyph . html_writer::span($text));
    }
    return html_writer::tag('nav', $html, ['class' => 'educa-tabbar', 'aria-label' => get_string('tabbar', 'theme_educa')]);
}

/**
 * Put the parts of the header style into the bar that Boost has rendered.
 *
 * @param string $html The page.
 * @param string $strip Line above the bar.
 * @param string $tools Parts next to the menu.
 * @return string
 */
function theme_educa_insert_header(string $html, string $strip, string $tools): string {
    $start = strpos($html, '<nav class="navbar fixed-top');
    foreach (['<div id="usernavigation"' => $tools, '<div class="container-fluid"' => $strip] as $anchor => $part) {
        $position = $start === false || $part === '' ? false : strpos($html, $anchor, $start);
        // The bar works without these parts, so a page of a future version is left as it is.
        $html = $position === false ? $html : substr_replace($html, $part, $position, 0);
    }
    return $html;
}

/**
 * The visible categories of the first level.
 *
 * @return array[] Name, ready for output, and address.
 */
function theme_educa_categories(): array {
    $list = [];
    // The top is asked for directly: get(0) stops the page for visitors who may not browse the courses.
    foreach (array_slice(core_course_category::top()->get_children(), 0, 20) as $category) {
        $url = new moodle_url('/course/index.php', ['categoryid' => $category->id]);
        $list[] = [$category->get_formatted_name(), $url->out(false)];
    }
    return $list;
}

/**
 * The number of the chosen footer.
 *
 * @param theme_config $theme The theme.
 * @return int 1 to 10.
 */
function theme_educa_footer_style($theme): int {
    $number = (int) ($theme->settings->footerstyle ?? 1);
    return $number >= 1 && $number <= 10 ? $number : 1;
}

/**
 * The line above the footer that asks visitors to act: a text of the settings with the button of the top bar.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_footer_call($theme): string {
    $text = trim((string) ($theme->settings->footercall ?? ''));
    if ($text === '') {
        return '';
    }
    $html = html_writer::tag('p', format_string($text), ['class' => 'educa-footer__call-text']);
    $button = trim((string) ($theme->settings->headerctatext ?? ''));
    $url = theme_educa_safe_url((string) ($theme->settings->headerctaurl ?? ''));
    if ($button !== '' && $url !== '') {
        $html .= html_writer::link($url, format_string($button), ['class' => 'btn btn-primary']);
    }
    return html_writer::div($html, 'educa-footer__call');
}

/**
 * The social networks of the settings as a list of icons.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_social_links($theme): string {
    $links = '';
    foreach (theme_educa_social_networks() as $key => [$icon, $name]) {
        $url = clean_param(trim((string) ($theme->settings->{'social_' . $key} ?? '')), PARAM_URL);
        if (strpos($url, 'https://') !== 0) {
            continue;
        }
        $label = html_writer::span($name, 'accesshide');
        $glyph = html_writer::tag('i', '', ['class' => $icon, 'aria-hidden' => 'true']);
        $links .= html_writer::tag('li', html_writer::link($url, $glyph . $label, [
            'rel' => 'noopener noreferrer',
            'target' => '_blank',
        ]));
    }
    return $links === '' ? '' : html_writer::tag('ul', $links, ['class' => 'educa-footer__social list-unstyled']);
}

/**
 * The first page of the request that uses the theme. The settings of a block are a page of their own, made by
 * Moodle in place of the page the block is on; that page, with its blocks, is the first one.
 *
 * @param moodle_page|null $page A page that starts to use the theme.
 * @return moodle_page|null
 */
function theme_educa_first_page(?moodle_page $page = null): ?moodle_page {
    static $first = null;
    if ($page && !$first) {
        $first = $page;
    }
    return $first;
}

/**
 * Called for every page that uses the theme: the texts of the script with the arrows.
 *
 * @param moodle_page $page The page.
 */
function theme_educa_page_init(moodle_page $page): void {
    theme_educa_first_page($page);
    $page->requires->strings_for_js(['trackprevious', 'tracknext', 'trackpause', 'trackplay'], 'theme_educa');
    $page->requires->strings_for_js(['blocklib_none', 'blocklib_search'], 'theme_educa');
    $fonts = theme_educa_google_fonts_url($page->theme);
    if ($fonts && !$page->requires->is_head_done()) {
        $page->requires->css($fonts);
    }
}
