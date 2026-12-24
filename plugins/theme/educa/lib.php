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
 * Initial SCSS of the Educa settings: secondary colour and own fonts. Boost adds its variables before this.
 *
 * @param theme_config $theme The theme.
 * @return string
 */
function theme_educa_get_pre_scss($theme): string {
    $scss = '';
    $colour = trim((string) ($theme->settings->secondarycolor ?? ''));
    if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $colour)) {
        $scss .= '$secondary: ' . $colour . ";\n";
    }
    $fallback = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
    foreach (['fontbody' => '$font-family-sans-serif', 'fontheading' => '$headings-font-family'] as $setting => $variable) {
        if (!empty($theme->settings->$setting)) {
            $scss .= $variable . ': "' . theme_educa_font_families()[$setting] . '", ' . $fallback . ";\n";
        }
    }
    return $scss;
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
            $scss .= '@font-face { font-family: "' . $family . '"; src: url("' . $url . '") format("woff2"); '
                . "font-display: swap; }\n";
        }
    }
    return $scss;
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
    $images = ['backgroundimage', 'loginbackgroundimage', 'headingimage', 'footerlogo'];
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
    $columns = theme_educa_footer_columns($theme);
    $menu = theme_educa_footer_menu($theme);
    $backtotop = !empty($theme->settings->backtotop);
    $contacts = theme_educa_contacts_html($theme, 'footer');
    $logo = theme_educa_footer_logo($theme);
    if ($logo === '' && $text === '' && $links === '' && $columns === '' && $menu === '' && $contacts === '' && !$backtotop) {
        return '';
    }
    $html = $logo . $columns . $menu . $contacts;
    $html .= $text === '' ? '' : html_writer::tag('p', nl2br(s($text)), ['class' => 'educa-footer__text']);
    $html .= $links === '' ? '' : html_writer::tag('ul', $links, ['class' => 'educa-footer__social list-unstyled']);
    if ($backtotop) {
        // The anchor is the element of Boost that marks the top of the scrolling area.
        $html .= html_writer::link('#topofscroll', get_string('backtotop', 'theme_educa'), ['class' => 'educa-footer__top']);
    }
    $class = 'educa-footer container-fluid' . ($html === $contacts ? ' educa-footer--contacts-only' : '');
    return html_writer::div($html, $class);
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
        &.active, &[aria-current] { border-bottom-color: {$text}; text-decoration: underline; }
    }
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
 * @param string $place "header" or "footer": the footer repeats them for screens too narrow for the top bar.
 * @return string HTML, empty when nothing usable is set.
 */
function theme_educa_contacts_html($theme, string $place): string {
    $links = '';
    $email = trim((string) ($theme->settings->headeremail ?? ''));
    if (validate_email($email)) {
        $links .= theme_educa_contact_link('mailto:' . $email, 'fa fa-envelope', $email, 'email');
    }
    $phone = trim((string) ($theme->settings->headerphone ?? ''));
    $number = preg_replace('/[^0-9+]/', '', $phone);
    if ($number !== '') {
        $links .= theme_educa_contact_link('tel:' . $number, 'fa fa-phone', $phone, 'phone');
    }
    $text = trim((string) ($theme->settings->headerctatext ?? ''));
    $url = theme_educa_safe_url((string) ($theme->settings->headerctaurl ?? ''));
    if ($text !== '' && $url !== '') {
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
 * The position of the login form. Moodle up to 5.1 centres a box, from 5.2 it has a panel on the left and the form
 * on the right: both markups are styled.
 *
 * @param string $position "left", "center", "right" or empty for the arrangement of Moodle.
 * @return string
 */
function theme_educa_login_scss(string $position): string {
    $wrapper = '.pagelayout-login .login-wrapper';
    if ($position === 'left') {
        return "{$wrapper} { justify-content: flex-start; }\n"
            . ".pagelayout-login .login-layout-right { order: -1; }\n";
    }
    if ($position === 'right') {
        return "{$wrapper} { justify-content: flex-end; }\n";
    }
    if ($position === 'center') {
        return ".pagelayout-login .login-layout-left { display: none !important; }\n"
            . ".pagelayout-login .login-layout-right { flex: 0 0 100%; max-width: 100%; }\n"
            // From 5.2 the instructions of the site stand in that panel on wide screens; show those of the form instead.
            . ".pagelayout-login .loginform .d-lg-none { display: block !important; }\n";
    }
    return '';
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
    gap: 1rem;
    > .coursebox {
        margin: 0;
        padding: 1rem;
        border: 1px solid \$border-color;
        border-radius: \$border-radius;
        .content > .d-flex { flex-direction: column; }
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
 * The four tiles of the Dashboard.
 *
 * @param theme_config $theme The theme.
 * @return string HTML, empty when no tile has a title.
 */
function theme_educa_dashboard_tiles($theme): string {
    $tiles = '';
    for ($i = 1; $i <= 4; $i++) {
        $title = trim((string) ($theme->settings->{'tiletitle' . $i} ?? ''));
        if ($title === '') {
            continue;
        }
        $text = trim((string) ($theme->settings->{'tiletext' . $i} ?? ''));
        $url = theme_educa_safe_url((string) ($theme->settings->{'tileurl' . $i} ?? ''));
        $body = html_writer::tag('span', format_string($title), ['class' => 'h5 d-block']);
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
 * Black or white, whichever reads better on a background colour.
 *
 * @param string $colour Hex colour with three or six digits.
 * @return string
 */
function theme_educa_text_colour(string $colour): string {
    $hex = ltrim($colour, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    $channels = [];
    foreach (str_split($hex, 2) as $part) {
        $value = hexdec($part) / 255;
        $channels[] = $value <= 0.04045 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4);
    }
    $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    // The contrast with black is higher than with white above this luminance.
    return $luminance > 0.179 ? '#000000' : '#ffffff';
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
        $scss .= ".educa-footer { background-color: {$footer}; color: {$text}; }\n";
        $scss .= ".educa-footer a:not(.btn), .educa-footer a:not(.btn):hover { color: {$text}; "
            . "text-decoration: underline; }\n";
    }
    $image = $theme->setting_file_url('headingimage', 'headingimage');
    if (!empty($image)) {
        // The dark layer keeps white text readable on any picture.
        $scss .= "#page-header { padding: 2rem 1rem; color: #fff; background: linear-gradient(rgba(0, 0, 0, 0.55), "
            . "rgba(0, 0, 0, 0.55)), url(\"{$image}\") center / cover; }\n";
        $scss .= "#page-header h1, #page-header a:not(.dropdown-item), #page-header .breadcrumb-item { color: #fff; }\n";
    }
    $scss .= theme_educa_header_scss(trim((string) ($theme->settings->headercolour ?? '')));
    $scss .= theme_educa_login_scss((string) ($theme->settings->loginposition ?? ''));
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
 * The top level course categories as one entry of the main menu, in the format of the custom menu items.
 *
 * @return string Empty when there is no category the user may see.
 */
function theme_educa_category_menu(): string {
    $lines = '';
    foreach (array_slice(core_course_category::get(0)->get_children(), 0, 20) as $category) {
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
