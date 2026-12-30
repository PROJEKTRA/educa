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
 * Steps for looking at the Educa theme: blocks filled with sample content, and screenshots.
 *
 * @package    theme_educa
 * @category   test
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

/**
 * Steps for looking at the Educa theme.
 *
 * @package    theme_educa
 * @category   test
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_theme_educa extends behat_base {
    /**
     * Fills the front page with a group of Educa blocks, in alphabetical order, each with sample content.
     *
     * @Given /^the front page shows Educa blocks "(?P<from>\d+)" to "(?P<to>\d+)" with (?P<content>[a-z ]+)$/
     *
     * @param string $from First block, counted from 1.
     * @param string $to Last block.
     * @param string $content With chosen colours every colour setting gets a value, with backgrounds the surfaces.
     */
    public function the_front_page_shows_educa_blocks(string $from, string $to, string $content): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');

        $names = array_values(array_filter(
            array_keys(\core_component::get_plugin_list('block')),
            fn(string $name): bool => strpos($name, 'educa_') === 0
        ));
        sort($names);
        $sample = $this->sample_site();
        $context = \context_system::instance();
        $weight = 0;
        foreach (array_slice($names, (int) $from - 1, (int) $to - (int) $from + 1) as $name) {
            $record = testing_util::get_data_generator()->create_block($name, [
                'parentcontextid' => $context->id,
                'pagetypepattern' => 'site-index',
                'defaultregion' => 'fullwidth-top',
                'defaultweight' => $weight++,
            ]);
            $this->configure_block($name, $record, $sample, $content === 'chosen colours');
            $grounds = ['dark backgrounds' => '#10204a', 'bright backgrounds' => '#f97316'];
            if (isset($grounds[$content])) {
                $this->choose_backgrounds($name, $record, $grounds[$content]);
            }
        }
    }

    /**
     * Shows the newsletter block with a form on the front page.
     *
     * @Given /^the front page shows an Educa newsletter form on the background "(?P<colour>#[0-9a-f]{6})"$/
     *
     * @param string $colour Background of the block.
     */
    public function the_front_page_shows_a_newsletter_form(string $colour): void {
        global $DB;

        $form = \local_projektra_formbuilder\manager::create_form('Newsletter', 'email|email|Your email|1');
        $record = testing_util::get_data_generator()->create_block('educa_subscribe', [
            'parentcontextid' => \context_system::instance()->id,
            'pagetypepattern' => 'site-index',
            'defaultregion' => 'fullwidth-top',
        ]);
        $config = (object) ['title' => 'Newsletter', 'form' => $form, 'color_bg' => $colour];
        $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $record->id]);
    }

    /**
     * Shows a counter block with one number on the front page.
     *
     * @Given /^the front page shows an Educa counter of "(?P<number>[^"]+)"$/
     *
     * @param string $number The number as it is typed into the block.
     */
    public function the_front_page_shows_a_counter(string $number): void {
        $config = (object) ['title' => 'In numbers', 'counter_1' => $number, 'counter_1_text' => 'Students'];
        testing_util::get_data_generator()->create_block('educa_simple_counters', [
            'parentcontextid' => \context_system::instance()->id,
            'pagetypepattern' => 'site-index',
            'defaultregion' => 'fullwidth-top',
            'configdata' => base64_encode(serialize($config)),
        ]);
    }

    /**
     * Fails when the counter does not count up to its number, or when a screen reader would not get the real number.
     *
     * @Then /^the Educa counter counts up to "(?P<number>[^"]+)"$/
     *
     * @param string $number The number the counter has to end on.
     */
    public function the_educa_counter_counts_up(string $number): void {
        $figure = "document.querySelector('.educa-simple_counters [data-educa-count]')";
        $real = $this->getSession()->evaluateScript("return $figure.firstElementChild.textContent.trim();");
        if ($real !== $number) {
            throw new \Behat\Mink\Exception\ExpectationException("The real number is '$real'.", $this->getSession());
        }
        $hidden = $this->getSession()->evaluateScript("return $figure.lastElementChild.getAttribute('aria-hidden');");
        if ($hidden !== 'true') {
            throw new \Behat\Mink\Exception\ExpectationException('The counting number is read aloud.', $this->getSession());
        }
        $done = $this->getSession()->wait(6000, "$figure.lastElementChild.textContent === " . json_encode($number));
        if (!$done) {
            $shown = $this->getSession()->evaluateScript("return $figure.lastElementChild.textContent;");
            throw new \Behat\Mink\Exception\ExpectationException("The counter stopped at '$shown'.", $this->getSession());
        }
    }

    /**
     * Shows the heroes without a setting for their background, with a light title and no picture.
     *
     * @Given the front page shows Educa heroes with light titles and no picture
     */
    public function the_front_page_shows_heroes_with_light_titles(): void {
        global $DB;

        $colours = ['color_title' => '#ffffff', 'color_subtitle' => '#ffffff', 'color_features' => '#ffffff'];
        $form = \local_projektra_formbuilder\manager::create_form('Newsletter', 'email|email|Your email|1');
        foreach (['educa_hero_4' => ['form' => $form], 'educa_hero_7' => []] as $name => $settings) {
            $record = testing_util::get_data_generator()->create_block($name, [
                'parentcontextid' => \context_system::instance()->id,
                'pagetypepattern' => 'site-index',
                'defaultregion' => 'fullwidth-top',
            ]);
            $texts = ['title' => 'Learn from anywhere', 'subtitle' => 'At your own pace', 'items' => 1, 'title1' => 'Design'];
            $config = (object) ($settings + $texts + $colours);
            $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $record->id]);
        }
    }

    /**
     * Fails when the edge of a form field does not stand out from the field.
     *
     * @Then /^the fields of the Educa form have a visible edge$/
     */
    public function the_fields_have_a_visible_edge(): void {
        $script = <<<'JS'
return Array.from(document.querySelectorAll('.educa-form__form .form-control')).map(function(field) {
    var style = window.getComputedStyle(field);
    return [style.borderTopColor, style.backgroundColor].map(function(colour) {
        return colour.match(/[\d.]+/g).map(Number);
    });
});
JS;
        $fields = $this->getSession()->evaluateScript($script);
        if (!$fields) {
            throw new \Behat\Mink\Exception\ExpectationException('There is no form field on the page.', $this->getSession());
        }
        foreach ($fields as [$edge, $ground]) {
            if (($edge[3] ?? 1) < 1 || $this->contrast($edge, $ground) < 3) {
                $message = 'Edge of a field: ' . json_encode($edge) . ' on ' . json_encode($ground);
                throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
            }
        }
    }

    /**
     * Saves a picture and the markup of the window, when the environment names a folder for the pictures.
     *
     * @Then /^I save an Educa screenshot "(?P<name>[a-z0-9_]+)" of "(?P<width>\d+)" by "(?P<height>\d+)" pixels$/
     *
     * @param string $name File name without extension.
     * @param string $width Window width.
     * @param string $height Window height.
     */
    public function i_save_an_educa_screenshot(string $name, string $width, string $height): void {
        $folder = getenv('EDUCA_SCREENSHOTS');
        if (!$folder) {
            return;
        }
        check_dir_exists($folder);
        $this->getSession()->getDriver()->resizeWindow((int) $width, (int) $height);
        // Give the page a moment to lay itself out at the new size.
        $this->getSession()->wait(1000);
        // A page longer than the window is photographed whole: the pictures of the library of blocks need every block.
        $whole = (int) $this->evaluate_script('return document.documentElement.scrollHeight;');
        if ($whole > (int) $height) {
            $this->getSession()->getDriver()->resizeWindow((int) $width, min($whole + 200, 12000));
            $this->getSession()->wait(1000);
        }
        file_put_contents($folder . '/' . $name . '.png', $this->getSession()->getDriver()->getScreenshot());
        // Where every block is in the picture: the pictures of the library of blocks are cut from it.
        $script = <<<'JS'
return JSON.stringify({
    width: window.innerWidth,
    height: window.innerHeight,
    blocks: Array.prototype.map.call(document.querySelectorAll('[data-block^="educa_"]'), function(block) {
        var part = block.querySelector('.content') || block;
        var box = part.getBoundingClientRect();
        return {name: block.getAttribute('data-block'), x: box.left, y: box.top, width: box.width, height: box.height};
    })
});
JS;
        file_put_contents($folder . '/' . $name . '.json', (string) $this->evaluate_script($script));
        file_put_contents($folder . '/' . $name . '.html', $this->getSession()->getPage()->getOuterHtml());
    }

    /**
     * Fails, with the markup of the main menu, when the menu does not visibly show an entry.
     *
     * @Then /^the Educa main menu shows "(?P<label>[^"]*)"$/
     *
     * @param string $label Text of the entry.
     */
    public function the_educa_main_menu_shows(string $label): void {
        $script = <<<'JS'
return (function(label) {
    var menu = document.querySelector('.primary-navigation');
    if (!menu) {
        return 'There is no .primary-navigation element.';
    }
    var visible = Array.prototype.some.call(menu.querySelectorAll('*'), function(element) {
        if (element.textContent.trim() !== label || !element.getClientRects().length) {
            return false;
        }
        for (var node = element; node && node.nodeType === 1; node = node.parentNode) {
            var style = window.getComputedStyle(node);
            if (style.opacity === '0' || style.visibility === 'hidden') {
                return false;
            }
        }
        return true;
    });
    return visible ? '' : 'Window ' + window.innerWidth + ', menu: ' + menu.innerHTML.replace(/\s+/g, ' ').substring(0, 3000);
})(LABEL);
JS;
        $script = str_replace('LABEL', json_encode($label), $script);
        for ($try = 0; $try < 10; $try++) {
            $problem = $this->getSession()->evaluateScript($script);
            if (!$problem) {
                return;
            }
            $this->getSession()->wait(1000);
        }
        throw new \Behat\Mink\Exception\ExpectationException("\"{$label}\" is not shown. {$problem}", $this->getSession());
    }

    /**
     * Fails when the entry of the open page in the main menu is underlined, or carries no mark of its own at all.
     *
     * @Then /^the open page has one mark in the Educa main menu$/
     */
    public function the_open_page_has_one_mark_in_the_educa_main_menu(): void {
        $script = <<<'JS'
return (function() {
    // Moodle 5.3 draws the entries as .mds-nav-pill, the versions before it as .nav-link.
    var selector = '.primary-navigation :is(.nav-link, .mds-nav-pill):not(.dropdown-item)';
    var open = document.querySelector(selector + ':is(.active, [aria-current])');
    if (!open) {
        return 'No entry of the main menu is marked as the open page.';
    }
    var style = window.getComputedStyle(open);
    if (style.textDecorationLine !== 'none') {
        return 'The entry of the open page is underlined as well: ' + style.textDecorationLine + '.';
    }
    var other = Array.prototype.filter.call(document.querySelectorAll(selector), function(entry) {
        return entry !== open && !entry.matches('.active, [aria-current]') && entry.getClientRects().length;
    })[0];
    if (!other) {
        return '';
    }
    var plain = window.getComputedStyle(other);
    var names = ['borderBottomColor', 'backgroundColor', 'fontWeight', 'boxShadow'];
    // Moodle 5.3 marks the open page with a dot inside its entry; it counts when it can be told from the bar.
    var dot = open.querySelector('.mds-nav-pill__indicator');
    var bar = window.getComputedStyle(document.querySelector('.navbar.fixed-top')).backgroundColor;
    var marked = names.some(function(name) {
        return style[name] !== plain[name];
    }) || (dot && dot.getClientRects().length > 0 && window.getComputedStyle(dot).backgroundColor !== bar);
    return marked ? '' : 'The entry of the open page looks like the other entries: ' + names.map(function(name) {
        return name + ' ' + style[name];
    }).join(', ') + '.';
})();
JS;
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Adds entries of the site to the main menu, so that a window of medium width moves some into the menu "More".
     *
     * @Given /^the Educa main menu has more entries than fit in the top bar$/
     */
    public function the_educa_main_menu_has_more_entries_than_fit(): void {
        $entries = ['Teachers|/user/index.php?id=1', 'Events|/calendar/view.php', 'About us|/blog/index.php'];
        $entries = array_merge($entries, ['Contact|/user/contactsitesupport.php', 'Help|/admin/index.php']);
        set_config('custommenuitems', implode("\n", array_merge($entries, ['Programmes|/course/index.php'])));
    }

    /**
     * Fails when the course cards do not tighten once their block stands in a narrow region, or when a title of a
     * block does not ask for lines of even length.
     *
     * @Then /^the Educa course cards follow the width of their region$/
     */
    public function the_educa_course_cards_follow_the_width_of_their_region(): void {
        $script = <<<'JS'
return (function() {
    var block = document.querySelector('.educa-courses');
    var body = block && block.querySelector('.educa-course__body');
    if (!body) {
        return 'No Educa course card is on the page.';
    }
    if (!window.CSS || !CSS.supports('container-type', 'inline-size')) {
        return 'This browser knows no container queries, the step proves nothing.';
    }
    var wide = window.getComputedStyle(body).paddingLeft;
    block.style.width = '280px';
    var narrow = window.getComputedStyle(body).paddingLeft;
    block.style.width = '';
    if (parseFloat(narrow) >= parseFloat(wide)) {
        return 'The card keeps a padding of ' + narrow + ' in a region of 280 pixels (' + wide + ' in the wide one).';
    }
    var title = document.querySelector('.educa-section__title');
    if (title && CSS.supports('text-wrap', 'balance') && window.getComputedStyle(title).textWrap.indexOf('balance') < 0) {
        return 'The title of the block does not balance its lines: ' + window.getComputedStyle(title).textWrap + '.';
    }
    return '';
})();
JS;
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Narrows the menu of a course or an activity the way a drawer does, without telling Moodle that the window has
     * changed, and fails when its entries then cover what stands below the menu.
     *
     * @Then /^the entries of the Educa course menu cover nothing below it when it gets narrow$/
     */
    public function the_entries_of_the_educa_course_menu_cover_nothing_below(): void {
        $script = <<<'JS'
return (function() {
    var nav = document.querySelector('.secondary-navigation');
    // Moodle 5.3 draws the menu itself and sorts its entries again whenever its width changes.
    var old = nav && nav.querySelector('.moremenu');
    var menu = old || (nav && nav.querySelector('.navigation'));
    var bottom = menu.getBoundingClientRect().bottom;
    var lowest = 0;
    var rows = {};
    Array.prototype.forEach.call(menu.querySelectorAll('.more-nav > li'), function(entry) {
        var box = entry.getBoundingClientRect();
        if (box.width) {
            lowest = Math.max(lowest, box.bottom);
            rows[Math.round(box.top)] = true;
        }
    });
    nav.style.width = '';
    if (old && Object.keys(rows).length < 2) {
        return 'The entries did not break into a second line, the step proves nothing.';
    }
    return lowest > bottom + 1 ? 'The entries reach ' + Math.round(lowest - bottom) + ' pixels below their menu.' : '';
})();
JS;
        $narrow = "return (function() { var nav = document.querySelector('.secondary-navigation .navigation');"
            . " if (!nav) { return false; } nav.closest('.secondary-navigation').style.width = '260px'; return true; })();";
        if (!$this->getSession()->evaluateScript($narrow)) {
            $missing = 'The page has no menu of a course or an activity.';
            throw new \Behat\Mink\Exception\ExpectationException($missing, $this->getSession());
        }
        // Time for a menu that sorts its entries by itself.
        $this->getSession()->wait(1000);
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Opens the menu "More" of the main menu and fails when its entries stand apart or leave the menu half empty.
     *
     * @Then /^the entries of the Educa menu "More" stand one below the other without gaps$/
     */
    public function the_entries_of_the_educa_menu_more_stand_without_gaps(): void {
        $script = <<<'JS'
return (function() {
    var toggle = document.querySelector('.primary-navigation .dropdownmoremenu > .dropdown-toggle');
    if (!toggle || !toggle.getClientRects().length) {
        return 'The main menu has no menu "More" in a window of ' + window.innerWidth + ' pixels.';
    }
    var menu = toggle.parentNode.querySelector('.dropdown-menu');
    if (!menu.classList.contains('show')) {
        toggle.click();
    }
    var rows = Array.prototype.filter.call(menu.querySelectorAll('.dropdown-item'), function(entry) {
        return entry.getClientRects().length;
    }).map(function(entry) {
        return entry.getBoundingClientRect();
    });
    if (rows.length < 2) {
        return 'The menu "More" shows ' + rows.length + ' entries, two are needed to measure.';
    }
    for (var i = 1; i < rows.length; i++) {
        var gap = Math.round(rows[i].top - rows[i - 1].bottom);
        if (gap > 8) {
            return 'Entry ' + (i + 1) + ' of the menu "More" stands ' + gap + ' pixels below the one before it.';
        }
    }
    var rest = Math.round(menu.getBoundingClientRect().bottom - rows[rows.length - 1].bottom);
    return rest > 24 ? 'The menu "More" is empty for ' + rest + ' pixels below its last entry.' : '';
})();
JS;
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Fails, saying why, when the menu of the top bar or the button that opens it on small screens is displayed.
     *
     * @Then /^the Educa main menu is hidden$/
     */
    public function the_educa_main_menu_is_hidden(): void {
        $script = <<<'JS'
return (function() {
    var shown = ['.primary-navigation', '[data-target="theme_boost-drawers-primary"]'].filter(function(selector) {
        var element = document.querySelector(selector);
        for (var node = element; node && node.nodeType === 1; node = node.parentNode) {
            if (window.getComputedStyle(node).display === 'none') {
                return false;
            }
        }
        return element !== null;
    });
    if (!shown.length) {
        return '';
    }
    var rules = [];
    Array.prototype.forEach.call(document.styleSheets, function(sheet) {
        try {
            Array.prototype.forEach.call(sheet.cssRules, function(rule) {
                if (rule.cssText.indexOf('notloggedin') !== -1 && rule.cssText.indexOf('primary-navigation') !== -1) {
                    rules.push(rule.cssText);
                }
            });
        } catch (error) {
            rules.push('unreadable sheet');
        }
    });
    return 'Shown: ' + shown.join(', ') + '; body: ' + document.body.className + '; rules: ' + rules.join(' ').substring(0, 600);
})();
JS;
        // On another page, such as the login page, there is no menu to hide and the check would prove nothing.
        if (!$this->getSession()->evaluateScript("return document.body.classList.contains('pagelayout-frontpage');")) {
            $message = 'The front page is not shown.';
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
        // The drawer button exists only on small screens; each width is checked with its own elements.
        foreach ([1400, 420] as $width) {
            $this->getSession()->getDriver()->resizeWindow($width, 900);
            $this->getSession()->wait(1000);
            $problem = $this->getSession()->evaluateScript($script);
            if ($problem) {
                $message = "At {$width} pixels. {$problem}";
                throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
            }
        }
    }

    /**
     * Makes the next page use the current theme settings.
     *
     * @Given /^the Educa theme caches are reset$/
     */
    public function the_educa_theme_caches_are_reset(): void {
        global $CFG;
        theme_reset_all_caches();
        // While new CSS is compiled, Moodle answers with the CSS of before. Without it the first page waits for the new one.
        fulldelete($CFG->tempdir . '/theme/educa');
    }

    /**
     * Fails with everything found: a page that scrolls sideways, pictures that did not load, accessibility violations.
     *
     * @Then /^the Educa page has no layout or accessibility defects$/
     */
    public function the_educa_page_has_no_defects(): void {
        // A page without blocks or pictures would pass every check below; say what was looked at.
        $blocks = (int) $this->getSession()->evaluateScript("return document.querySelectorAll('[data-block^=educa_]').length;");
        $pictures = (int) $this->getSession()->evaluateScript("return document.querySelectorAll('.block img[src]').length;");
        echo "Educa blocks on the page: {$blocks}, pictures: {$pictures}\n";
        $this->check_defects($blocks ? [] : ['No Educa block is on the page.']);
    }

    /**
     * Saves the settings of a block and waits for the new page.
     *
     * Moodle closes the dialogue and loads the page again. In between, the old page has no work left and looks ready,
     * so the next step would begin on a page that is about to go.
     *
     * @When /^I save the settings of the Educa block$/
     */
    public function i_save_the_settings_of_the_educa_block(): void {
        $this->getSession()->executeScript('window.educaOldPage = true;');
        $this->execute('behat_forms::press_button', ['Save changes']);
        $this->spin(
            function ($context): bool {
                $script = "return !window.educaOldPage && document.readyState === 'complete';";
                return (bool) $context->getSession()->evaluateScript($script);
            },
            [],
            self::get_extended_timeout(),
            new \Behat\Mink\Exception\ExpectationException('The page did not load again after saving.', $this->getSession())
        );
        $this->wait_for_pending_js();
    }

    /**
     * The same checks for a page of Moodle that shows no block: sideways scrolling and accessibility violations.
     *
     * @Then /^the Educa theme page has no layout or accessibility defects$/
     */
    public function the_educa_theme_page_has_no_defects(): void {
        $this->check_defects([]);
    }

    /**
     * Fails when a button or a picture of the page is without the effects that the settings switch on.
     *
     * @Then /^the Educa (?P<kind>buttons|pictures) carry their effects$/
     * @param string $kind What to look at.
     */
    public function the_educa_parts_carry_their_effects(string $kind): void {
        $script = <<<'JS'
return (function(kind) {
    var found = [];
    var style = function(selector, part) {
        var element = document.querySelector(selector);
        return element ? window.getComputedStyle(element, part || null) : null;
    };
    if (kind === 'buttons') {
        var primary = 'body.educa-fx-button-ring .btn.btn-primary:not(.dropdown-toggle)';
        if (!style(primary)) {
            found.push('no button with the animation on the page');
        } else if (style(primary, '::before').backgroundImage.indexOf('conic-gradient') === -1) {
            found.push('button without the circling light');
        }
        var field = document.querySelector('body.educa-fx-glow input.form-control');
        if (!field) {
            found.push('no field with the glow on the page');
        } else {
            field.focus();
            if (window.getComputedStyle(field).backgroundImage.indexOf('conic-gradient') === -1) {
                found.push('field without the circling light: ' + window.getComputedStyle(field).backgroundImage);
            }
            field.blur();
        }
    } else {
        var picture = 'body.educa-fx-frame.educa-fx-veil .educa-course__media';
        var card = style('body.educa-fx-cardglow .educa-course', '::after');
        if (!card || card.backgroundImage.indexOf('conic-gradient') === -1) {
            found.push('course card without the circling light');
        }
        if (!style(picture)) {
            found.push('no course picture with the effects on the page');
        } else {
            if (style(picture, '::after').borderTopStyle !== 'solid') {
                found.push('picture without a frame: ' + style(picture, '::after').borderTopStyle);
            }
            if (style(picture, '::before').content === 'none' || style(picture, '::before').opacity !== '0') {
                found.push('picture without a layer that waits for the pointer');
            }
        }
    }
    return found;
})('KIND');
JS;
        $found = $this->getSession()->evaluateScript(str_replace('KIND', $kind, $script));
        if ($found) {
            throw new \Behat\Mink\Exception\ExpectationException(implode("\n", $found), $this->getSession());
        }
    }

    /**
     * Fails when the login form is not in the named part of a wide window.
     *
     * @Then /^the Educa login form is on the "(?P<side>left|center|right)" side$/
     *
     * @param string $side Where the form should stand.
     */
    public function the_educa_login_form_is_on_the_side(string $side): void {
        $this->getSession()->getDriver()->resizeWindow(1400, 900);
        $this->getSession()->wait(1000);
        $script = <<<'JS'
return (function() {
    var box = document.querySelector('.login-container').getBoundingClientRect();
    return (box.left + box.right) / 2 / document.documentElement.clientWidth;
})();
JS;
        $centre = (float) $this->getSession()->evaluateScript($script);
        $bounds = ['left' => [0, 0.4], 'center' => [0.45, 0.55], 'right' => [0.6, 1]][$side];
        if ($centre < $bounds[0] || $centre > $bounds[1]) {
            $message = "The centre of the login form is at {$centre} of the width, expected on the {$side}.";
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Fails when the text of the password field is lost while Moodle builds the field anew, as it does when it adds
     * the button that shows the password.
     *
     * @Then /^what is typed into the password field of the Educa login page survives its rebuilding$/
     */
    public function what_is_typed_into_the_password_field_survives_its_rebuilding(): void {
        $script = <<<'JS'
return (function() {
    var field = document.getElementById('password');
    field.value = 'typed before the button';
    field.dispatchEvent(new Event('input', {bubbles: true}));
    field.outerHTML = field.outerHTML;
    field = document.getElementById('password');
    field.dispatchEvent(new CustomEvent('core_form/fieldStructureChanged', {bubbles: true}));
    return field.value;
})();
JS;
        $value = (string) $this->getSession()->evaluateScript($script);
        if ($value !== 'typed before the button') {
            $message = "The password field holds \"{$value}\" after it was built anew: what was typed is lost.";
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Fails when the first two courses of a list do not stand next to each other in a wide window.
     *
     * @Then /^the Educa courses are side by side$/
     */
    public function the_educa_courses_are_side_by_side(): void {
        $this->getSession()->getDriver()->resizeWindow(1400, 900);
        $this->getSession()->wait(1000);
        $script = <<<'JS'
return (function() {
    var boxes = document.querySelectorAll('.courses .coursebox');
    if (boxes.length < 2) {
        return 'Courses found: ' + boxes.length;
    }
    var first = boxes[0].getBoundingClientRect();
    var second = boxes[1].getBoundingClientRect();
    if (Math.abs(first.top - second.top) < 2 && second.left >= first.right) {
        return '';
    }
    return 'First at ' + first.left + ',' + first.top + ', second at ' + second.left + ',' + second.top +
        '; list: ' + boxes[0].parentNode.className;
})();
JS;
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Fails when the page is not in the dark mode: the checks that follow would prove nothing.
     *
     * @Then /^the Educa page is dark$/
     */
    public function the_educa_page_is_dark(): void {
        $script = "return document.documentElement.getAttribute('data-bs-theme') || " .
            "document.body.getAttribute('data-bs-theme') || '';";
        $mode = $this->getSession()->evaluateScript($script);
        if ($mode !== 'dark') {
            $message = "The colour mode of the page is \"{$mode}\".";
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
        // A card in the content has the raised ground of the theme, not the grey of Moodle.
        $script = <<<'JS'
return (function() {
    var card = document.createElement('div');
    card.className = 'card';
    card.style.transition = 'none';
    document.body.appendChild(card);
    var ground = window.getComputedStyle(card).backgroundColor;
    card.remove();
    return ground;
})();
JS;
        $ground = $this->getSession()->evaluateScript($script);
        if ($ground !== 'rgb(24, 37, 76)') {
            $message = "A card in the dark mode has the ground {$ground}.";
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Fails when the page is not in the light mode.
     *
     * @Then /^the Educa page is light$/
     */
    public function the_educa_page_is_light(): void {
        $look = $this->getSession()->evaluateScript("return document.documentElement.getAttribute('data-bs-theme') + ' ' + " .
            "window.getComputedStyle(document.body).backgroundColor;");
        if (!preg_match('/^light rgb\((\d+)/', $look, $match) || (int) $match[1] < 240) {
            throw new \Behat\Mink\Exception\ExpectationException("The page is: {$look}.", $this->getSession());
        }
    }

    /**
     * Chooses a colour mode in the menu of Moodle 5.3 or of Educa.
     *
     * @When /^I choose the colour mode "(light|dark|auto)"$/
     * @param string $mode The mode.
     */
    public function i_choose_the_colour_mode(string $mode): void {
        $entry = ":is([data-educa-mode=\"{$mode}\"], [data-action=\"set-colourmode\"][data-colourmode=\"{$mode}\"])";
        foreach ([':is(.colourmodemenu, .educa-colourmode) .dropdown-toggle', $entry] as $selector) {
            $this->getSession()->executeScript('document.querySelector(' . json_encode($selector) . ').click();');
            $this->getSession()->wait(1000);
        }
        $this->wait_for_pending_js();
    }

    /**
     * Fails when the button of the colour modes has too little contrast to the bar at the top.
     *
     * @Then /^the menu with the colour modes can be seen$/
     */
    public function the_colour_mode_menu_can_be_seen(): void {
        $this->expect_no_problem(<<<'JS'
return (function() {
    var button = document.querySelector('.navbar :is(.colourmodemenu, .educa-colourmode) .dropdown-toggle');
    if (!button) {
        return 'There is no menu with the colour modes.';
    }
    var light = function(colour) {
        return colour.match(/[\d.]+/g).slice(0, 3).map(function(part) {
            part /= 255;
            return part <= 0.04045 ? part / 12.92 : Math.pow((part + 0.055) / 1.055, 2.4);
        }).reduce(function(sum, part, index) {
            return sum + part * [0.2126, 0.7152, 0.0722][index];
        }, 0.05);
    };
    var text = window.getComputedStyle(button).color;
    var ground = window.getComputedStyle(document.querySelector('.navbar.fixed-top')).backgroundColor;
    var contrast = light(text) / light(ground);
    contrast = contrast < 1 ? 1 / contrast : contrast;
    return contrast < 4.5 ? 'The button has the colour ' + text + ' on ' + ground + ', contrast ' + contrast.toFixed(2) : '';
})();
JS);
    }

    /**
     * Fails when the question mark of the help button has the colour of the button.
     *
     * @Then /^the question mark of the help button can be seen$/
     */
    public function the_help_button_can_be_seen(): void {
        $this->expect_no_problem(<<<'JS'
return (function() {
    var button = document.querySelector('.btn-footer-popover');
    if (!button) {
        return 'There is no help button.';
    }
    var parts = function(colour) {
        return colour.match(/[\d.]+/g).slice(0, 3).map(Number);
    };
    var ground = window.getComputedStyle(button).backgroundColor;
    var mark = window.getComputedStyle(button.querySelector('i, svg, img')).color;
    var apart = parts(ground).reduce(function(sum, part, index) {
        return sum + Math.abs(part - parts(mark)[index]);
    }, 0);
    return apart < 300 ? 'The question mark is ' + mark + ' on ' + ground : '';
})();
JS);
    }

    /**
     * Fails when a category that can be opened shows one of the dark arrows of Moodle.
     *
     * @Then /^the arrows of the course categories can be seen$/
     */
    public function the_category_arrows_can_be_seen(): void {
        $this->expect_no_problem(<<<'JS'
return Array.prototype.map.call(document.querySelectorAll('.category.with_children > .info > .categoryname'), function(name) {
    return window.getComputedStyle(name).backgroundImage;
}).filter(function(picture) {
    return picture.indexOf('light-arrow') < 0;
}).join(', ');
JS);
    }

    /**
     * Fails when a block with colours of its own looks different in the dark mode than in the light mode.
     *
     * @Then /^the Educa blocks with chosen colours look the same in both colour modes$/
     */
    public function chosen_colours_look_the_same_in_both_modes(): void {
        $script = <<<'JS'
return (function() {
    var still = document.createElement('style');
    still.textContent = '* { transition: none !important; animation: none !important; }';
    document.head.appendChild(still);
    var root = document.documentElement.hasAttribute('data-bs-theme') ? document.documentElement : document.body;
    var elements = document.querySelectorAll('.educa-own-colours, .educa-own-colours *');
    var look = function() {
        return Array.prototype.map.call(elements, function(element) {
            var style = window.getComputedStyle(element);
            // The outermost element has a background of its own in the dark mode only.
            var background = element.matches('.educa-own-colours') ? '' : style.backgroundColor;
            return ['color ' + style.color, 'background ' + background, 'border ' + style.borderColor].join(', ');
        });
    };
    var dark = look();
    root.setAttribute('data-bs-theme', 'light');
    var light = look();
    root.setAttribute('data-bs-theme', 'dark');
    if (!elements.length) {
        return 'No block has colours of its own.';
    }
    return dark.map(function(value, index) {
        return value === light[index] ? '' : elements[index].closest('.block').getAttribute('data-block') + ': ' +
            elements[index].outerHTML.substring(0, 120) + ' dark: ' + value + ' light: ' + light[index];
    }).filter(Boolean).slice(0, 30).join('\n');
})();
JS;
        $problems = $this->getSession()->evaluateScript($script);
        if ($problems) {
            throw new \Behat\Mink\Exception\ExpectationException($problems, $this->getSession());
        }
    }

    /**
     * Walks through the blocks with the Tab key: every control must be reached and must show that it has the focus.
     *
     * @Then /^every control of the Educa blocks works with the Tab key$/
     */
    public function every_control_is_reached_with_the_tab_key(): void {
        $prepare = <<<'JS'
return (function() {
    var look = function(element) {
        var style = window.getComputedStyle(element);
        // The colours of an outline or a border that is not drawn follow the text and say nothing about the focus.
        var outline = style.outlineStyle === 'none' || style.outlineWidth === '0px' ? '' :
            [style.outlineStyle, style.outlineWidth, style.outlineColor].join(' ');
        var border = style.borderStyle === 'none' || style.borderWidth === '0px' ? '' : style.borderColor;
        return [outline, border, style.boxShadow, style.backgroundColor, style.textDecorationLine].join('|');
    };
    var radios = {};
    var selector = 'a[href], button, input:not([type=hidden]), select, textarea, summary, [tabindex]';
    var controls = Array.prototype.filter.call(document.querySelectorAll('.block[data-block^=educa_] *'), function(element) {
        if (!element.matches(selector) || element.disabled || element.tabIndex < 0 ||
                !element.getClientRects().length || window.getComputedStyle(element).visibility === 'hidden') {
            return false;
        }
        // The Tab key stops once in a group of radio buttons.
        if (element.type === 'radio') {
            var group = element.name + (element.form ? element.form.id + element.form.action : '');
            if (radios[group]) {
                return false;
            }
            radios[group] = true;
        }
        return true;
    });
    window.educaKeys = {controls: controls, before: controls.map(look), seen: [], look: look, unmarked: []};
    var block = document.querySelector('.block[data-block^=educa_]');
    var start = document.createElement('button');
    block.parentNode.insertBefore(start, block);
    start.focus();
    return controls.length;
})();
JS;
        $look = <<<'JS'
return (function() {
    var keys = window.educaKeys;
    var index = keys.controls.indexOf(document.activeElement);
    if (index >= 0 && keys.seen.indexOf(index) < 0) {
        keys.seen.push(index);
        if (keys.look(document.activeElement) === keys.before[index]) {
            keys.unmarked.push(index);
        }
    }
    return keys.seen.length;
})();
JS;
        $report = <<<'JS'
return (function() {
    var keys = window.educaKeys;
    var name = function(index) {
        var element = keys.controls[index];
        return element.closest('.block').getAttribute('data-block') + ': ' + element.outerHTML.substring(0, 160);
    };
    var missed = keys.controls.map(function(element, index) {
        return index;
    }).filter(function(index) {
        return keys.seen.indexOf(index) < 0;
    });
    return missed.map(function(index) {
        return 'Not reached: ' + name(index);
    }).concat(keys.unmarked.map(function(index) {
        return 'No visible focus: ' + name(index);
    })).slice(0, 40).join('\n');
})();
JS;
        $session = $this->getSession();
        $count = (int) $session->evaluateScript($prepare);
        if ($count === 0) {
            // Every group of sample blocks has links, so nothing found means that nothing was checked.
            throw new \Behat\Mink\Exception\ExpectationException('No control found in the blocks.', $session);
        }
        // Scrolling areas are stops of their own in some browsers, so allow for more presses than controls.
        for ($press = 0, $seen = 0; $seen < $count && $press < 2 * $count + 20; $press++) {
            behat_base::type_keys($session, [behat_keys::TAB]);
            $seen = (int) $session->evaluateScript($look);
        }
        $problems = $session->evaluateScript($report);
        if ($problems) {
            throw new \Behat\Mink\Exception\ExpectationException($problems, $session);
        }
    }

    /**
     * Measures the contrast of the texts of the blocks in pictures of the window, with every picture of a block plain white.
     *
     * @Then /^the texts of the Educa blocks can be read on white pictures$/
     */
    public function texts_can_be_read_on_white_pictures(): void {
        $prepare = <<<'JS'
return (function() {
    var picture = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1600' height='1200'%3E" +
        "%3Crect width='1600' height='1200' fill='white'/%3E%3C/svg%3E";
    var blocks = '.block[data-block^="educa_"]';
    document.querySelectorAll(blocks + ' img').forEach(function(image) {
        image.removeAttribute('srcset');
        image.loading = 'eager';
        image.src = picture;
    });
    document.querySelectorAll(blocks + ' [style*="background-image"]').forEach(function(element) {
        element.style.backgroundImage = 'url("' + picture + '")';
    });
    var style = document.createElement('style');
    style.textContent = '* { transition: none !important; animation: none !important; scroll-behavior: auto !important; }' +
        '.navbar, .btn-footer-popover, #goto-top-link { display: none !important; }';
    document.head.appendChild(style);
    window.educaTexts = [];
    document.querySelectorAll(blocks).forEach(function(block) {
        var walker = document.createTreeWalker(block, NodeFilter.SHOW_TEXT);
        while (walker.nextNode()) {
            var element = walker.currentNode.parentElement;
            // Texts that only show under the mouse are transparent now.
            var shown = element.checkVisibility({opacityProperty: true, visibilityProperty: true});
            if (shown && walker.currentNode.data.trim() && !element.closest('.visually-hidden, .accesshide, .sr-only, option')) {
                var look = window.getComputedStyle(element);
                var size = parseFloat(look.fontSize);
                window.educaTexts.push({
                    name: block.getAttribute('data-block') + ' "' + walker.currentNode.data.trim().substring(0, 30) + '"',
                    node: walker.currentNode,
                    colour: look.color.match(/[\d.]+/g).map(Number),
                    contrast: size >= 24 || (size >= 18.6 && look.fontWeight >= 700) ? 3 : 4.5
                });
            }
        }
    });
    var hide = document.createElement('style');
    hide.textContent = blocks + ' * { color: transparent !important; text-shadow: none !important; ' +
        'text-decoration-color: transparent !important; }';
    document.head.appendChild(hide);
})();
JS;
        $look = <<<'JS'
return (function() {
    window.scrollTo(0, POSITION);
    var found = [];
    window.educaTexts.forEach(function(text) {
        var range = document.createRange();
        range.selectNodeContents(text.node);
        Array.prototype.forEach.call(range.getClientRects(), function(box) {
            var points = [];
            for (var step = 0.5; step < 20; step++) {
                var x = box.left + box.width * step / 20;
                var y = box.top + box.height / 2;
                var hit = document.elementFromPoint(x, y);
                // Not outside the window, not cut off by a slider and not covered.
                if (y >= 0 && hit && text.node.parentElement.contains(hit)) {
                    points.push([Math.floor(x), Math.floor(y)]);
                }
            }
            if (points.length) {
                found.push([text.name, text.colour, text.contrast, points]);
            }
        });
    });
    return JSON.stringify({width: window.innerWidth, height: window.innerHeight,
        page: document.documentElement.scrollHeight, texts: found});
})();
JS;
        $session = $this->getSession();
        $problems = [];
        $measured = 0;
        foreach ([1400, 500] as $width) {
            $session->getDriver()->resizeWindow($width, 1000);
            $session->reload();
            $session->wait(10000, "document.readyState === 'complete'");
            $session->executeScript($prepare);
            $session->wait(10000, 'Array.from(document.images).every(function(image) { return image.complete; })');
            $session->wait(1000);
            $position = 0;
            do {
                $script = str_replace('POSITION', (string) $position, $look);
                $texts = $session->evaluateScript($script);
                // A page that moved between the measurement and the picture is measured again.
                for ($try = 0; $try < 5; $try++) {
                    $before = $texts;
                    $picture = imagecreatefromstring($session->getDriver()->getScreenshot());
                    $texts = $session->evaluateScript($script);
                    if ($texts === $before) {
                        break;
                    }
                }
                $view = json_decode($texts);
                $scale = imagesx($picture) / $view->width;
                foreach ($view->texts as [$name, $colour, $contrast, $points]) {
                    $weak = 0;
                    foreach ($points as [$x, $y]) {
                        $across = min(imagesx($picture) - 1, (int) ($x * $scale));
                        $down = min(imagesy($picture) - 1, (int) ($y * $scale));
                        $ground = imagecolorsforindex($picture, imagecolorat($picture, $across, $down));
                        $ground = [$ground['red'], $ground['green'], $ground['blue']];
                        $weak += $this->contrast($colour, $ground) < $contrast ? 1 : 0;
                    }
                    $measured++;
                    if ($weak > count($points) / 5) {
                        $problems[$name . ' at ' . $width] = "{$name} at {$width} pixels: {$weak} of " . count($points) . ' points';
                    }
                }
                $position += $view->height - 100;
            } while ($position < $view->page);
        }
        if ($problems || !$measured) {
            $message = $problems ? "Hard to read on a white picture:\n" . implode("\n", $problems) : 'No text was measured.';
            throw new \Behat\Mink\Exception\ExpectationException($message, $session);
        }
    }

    /**
     * Contrast of a text on a ground as in WCAG.
     *
     * @param array $colour Red, green, blue and possibly the opacity of the text.
     * @param array $ground Red, green and blue of the ground.
     * @return float
     */
    private function contrast(array $colour, array $ground): float {
        $light = [0, 0];
        foreach ([0.2126, 0.7152, 0.0722] as $i => $weight) {
            $opacity = $colour[3] ?? 1;
            foreach ([$colour[$i] * $opacity + $ground[$i] * (1 - $opacity), $ground[$i]] as $which => $value) {
                $value /= 255;
                $light[$which] += $weight * ($value <= 0.04045 ? $value / 12.92 : pow(($value + 0.055) / 1.055, 2.4));
            }
        }
        return (max($light) + 0.05) / (min($light) + 0.05);
    }

    /**
     * Walks through the whole page with the Tab key: every control must be reached, and in the footer from top to bottom.
     *
     * @Then /^the Tab key walks through the whole Educa page$/
     */
    public function the_tab_key_walks_through_the_page(): void {
        $prepare = <<<'JS'
return (function() {
    var radios = {};
    var selector = 'a[href], button, input:not([type=hidden]), select, textarea, summary, [tabindex]';
    var controls = Array.prototype.filter.call(document.querySelectorAll(selector), function(element) {
        if (element.disabled || element.tabIndex < 0 || !element.getClientRects().length ||
                window.getComputedStyle(element).visibility === 'hidden') {
            return false;
        }
        // The Tab key stops once in a group of radio buttons.
        var known = element.type === 'radio' && radios[element.name];
        radios[element.name] = true;
        return !known;
    });
    window.educaWalk = {controls: controls, seen: []};
    var start = document.createElement('button');
    start.style.position = 'absolute';
    document.body.insertBefore(start, document.body.firstChild);
    start.focus();
    return controls.length;
})();
JS;
        $look = <<<'JS'
return (function() {
    var walk = window.educaWalk;
    var index = walk.controls.indexOf(document.activeElement);
    if (index >= 0 && walk.seen.indexOf(index) < 0) {
        walk.seen.push(index);
    }
    return walk.seen.length;
})();
JS;
        $report = <<<'JS'
return (function() {
    var walk = window.educaWalk;
    var name = function(element) {
        return element.outerHTML.substring(0, 140);
    };
    var found = walk.controls.filter(function(element, index) {
        return walk.seen.indexOf(index) < 0;
    }).map(function(element) {
        return 'Not reached: ' + name(element);
    });
    walk.seen.map(function(index) {
        return walk.controls[index];
    }).filter(function(element) {
        return element.closest('.educa-footer');
    }).forEach(function(element, index, links) {
        var last = index ? links[index - 1].getBoundingClientRect() : null;
        var box = element.getBoundingClientRect();
        // The next column begins higher up, but always further to the right.
        if (last && box.bottom <= last.top + 2 && box.left < last.right) {
            found.push('Back up in the footer: ' + name(element));
        }
    });
    return found.slice(0, 20).join('\n');
})();
JS;
        $session = $this->getSession();
        $count = (int) $session->evaluateScript($prepare);
        for ($press = 0, $seen = 0; $seen < $count && $press < $count + 30; $press++) {
            behat_base::type_keys($session, [behat_keys::TAB]);
            $seen = (int) $session->evaluateScript($look);
        }
        $problems = $session->evaluateScript($report);
        if ($problems) {
            throw new \Behat\Mink\Exception\ExpectationException($problems, $session);
        }
    }

    /**
     * Fails when the top bar does not have the given background, or shows no main menu to read on it.
     *
     * @Then /^the Educa top bar has the background "(?P<colour>[^"]*)"$/
     *
     * @param string $colour Colour as the browser writes it, for example rgb(16, 32, 48).
     */
    public function the_educa_top_bar_has_the_background(string $colour): void {
        $this->getSession()->getDriver()->resizeWindow(1400, 900);
        $this->getSession()->wait(1000);
        $script = "return window.getComputedStyle(document.querySelector('.navbar.fixed-top')).backgroundColor;";
        $found = $this->getSession()->evaluateScript($script);
        if ($found !== $colour) {
            $message = "The top bar has the background {$found}.";
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Gives every course of the site a picture.
     *
     * @Given /^the Educa courses have pictures$/
     */
    public function the_educa_courses_have_pictures(): void {
        global $DB;
        $index = 0;
        foreach ($DB->get_fieldset_select('course', 'id', 'id <> ?', [SITEID]) as $courseid) {
            get_file_storage()->create_file_from_string([
                'contextid' => \context_course::instance($courseid)->id,
                'component' => 'course',
                'filearea' => 'overviewfiles',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => 'cover.png',
            ], $this->picture($index++));
        }
    }

    /**
     * Shows the cards of all course categories on the front page, with the picture of each category.
     *
     * @Given the front page shows Educa category cards with pictures
     */
    public function the_front_page_shows_category_cards_with_pictures(): void {
        global $DB;
        $config = (object) [
            'title' => 'Categories',
            'categories' => $DB->get_fieldset_select('course_categories', 'id', '1 = 1'),
            'picture' => 'category',
            'body' => '1',
        ];
        testing_util::get_data_generator()->create_block('educa_course_categories', [
            'parentcontextid' => \context_system::instance()->id,
            'pagetypepattern' => 'site-index',
            'defaultregion' => 'fullwidth-top',
            'configdata' => base64_encode(serialize($config)),
        ]);
    }

    /**
     * Gives a course a price and a rating by the administrator.
     *
     * @Given /^the Educa course "(?P<shortname>[^"]*)" costs "(?P<cost>\d+)" and is rated "(?P<rating>[1-5])"$/
     * @param string $shortname Short name of the course.
     * @param string $cost Price in euros, 0 for a free course.
     * @param string $rating Stars from 1 to 5.
     */
    public function the_educa_course_costs_and_is_rated(string $shortname, string $cost, string $rating): void {
        global $DB;
        $courseid = (int) $DB->get_field('course', 'id', ['shortname' => $shortname], MUST_EXIST);
        $manual = ['courseid' => $courseid, 'enrol' => 'manual'];
        $DB->set_field('enrol', 'cost', $cost, $manual);
        $DB->set_field('enrol', 'currency', 'EUR', $manual);
        \block_educa_course_rating\rating::save($courseid, (int) get_admin()->id, (int) $rating);
    }

    /**
     * Fails when the controls for editing the first block touch the right edge, where a scroll bar may cover them.
     *
     * @Then /^the controls of the Educa block keep clear of the edge of the window$/
     */
    public function the_controls_keep_clear_of_the_edge(): void {
        $script = <<<'JS'
return (function() {
    var controls = document.querySelector('.educa-region .block .block-controls, .educa-region .block .action-menu');
    return controls ? document.documentElement.clientWidth - controls.getBoundingClientRect().right : -1;
})();
JS;
        $space = (float) $this->getSession()->evaluateScript($script);
        if ($space < 12) {
            $message = "The controls of the block end {$space} pixels before the edge of the window.";
            throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
        }
    }

    /**
     * Fails with the text a script finds; an empty text is a pass.
     *
     * @param string $script Script that returns the problems.
     */
    private function expect_no_problem(string $script): void {
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem !== '') {
            throw new \Behat\Mink\Exception\ExpectationException((string) $problem, $this->getSession());
        }
    }

    /**
     * Fails when an open menu at the side lies over the full width blocks, or when one of the two menus is not open.
     *
     * @Then /^the open menus cover no Educa block$/
     */
    public function the_open_menus_cover_no_block(): void {
        $script = <<<'JS'
return (function() {
    var blocks = document.querySelector('.educa-region--fullwidth-top').getBoundingClientRect();
    var found = [];
    var menus = document.querySelectorAll('.drawer.show:not(.drawer-primary)');
    menus.forEach(function(menu) {
        var box = menu.getBoundingClientRect();
        var covered = Math.min(box.right, blocks.right) - Math.max(box.left, blocks.left);
        if (covered > 1) {
            found.push(menu.id + ' covers ' + Math.round(covered) + ' pixels of the blocks at ' + window.innerWidth);
        }
    });
    return menus.length > 1 ? found.join('; ') : menus.length + ' menus are open in place of 2';
})();
JS;
        foreach ([1500, 1920] as $width) {
            $this->getSession()->getDriver()->resizeWindow($width, 900);
            $this->getSession()->wait(1000);
            // Moodle closes one of the two menus when a page loads in a narrow window.
            $this->getSession()->executeScript(<<<'JS'
['left', 'right'].forEach(function(side) {
    var button = document.querySelector('.drawer-' + side + '-toggle button');
    if (button && !document.querySelector('.drawer-' + side + '.show:not(.drawer-primary)')) {
        button.click();
    }
});
JS);
            $this->getSession()->wait(1500);
            $this->expect_no_problem($script);
        }
    }

    /**
     * Fails when the link "Bulk actions" of the course editor does not stand out from the title band.
     *
     * @Then /^the bulk actions can be read on the Educa title band$/
     */
    public function the_bulk_actions_can_be_read(): void {
        $this->expect_no_problem(<<<'JS'
return (function() {
    var link = document.querySelector('.educa-band #page-header .bulkEnable');
    if (!link) {
        return 'no link for bulk actions in the title band';
    }
    var light = function(colour) {
        return colour.match(/[\d.]+/g).slice(0, 3).reduce(function(sum, part, index) {
            var value = part / 255;
            value = value <= 0.04045 ? value / 12.92 : Math.pow((value + 0.055) / 1.055, 2.4);
            return sum + [0.2126, 0.7152, 0.0722][index] * value;
        }, 0.05);
    };
    // The link stands on the artwork of the band, so only a ground of its own makes it readable everywhere.
    var own = window.getComputedStyle(link).backgroundColor;
    if (/^rgba/.test(own)) {
        return 'the bulk actions stand on the artwork without a ground of their own: ' + own;
    }
    var text = light(window.getComputedStyle(link).color);
    var ground = light(own);
    var contrast = Math.max(text, ground) / Math.min(text, ground);
    return contrast < 4.5 ? 'contrast of the bulk actions: ' + contrast.toFixed(2) : '';
})();
JS);
    }

    /**
     * Shows two course sliders on the front page: the plain one, and one on a ground of its own in a chosen colour.
     *
     * @Given /^the front page shows Educa course sliders, one on the ground "(?P<colour>#[0-9a-f]{6})"$/
     *
     * @param string $colour Background of the second block.
     */
    public function the_front_page_shows_course_sliders(string $colour): void {
        global $DB;

        foreach ([[], ['style' => 'ground', 'color_bg' => $colour]] as $settings) {
            $record = testing_util::get_data_generator()->create_block('educa_courses_slider', [
                'parentcontextid' => \context_system::instance()->id,
                'pagetypepattern' => 'site-index',
                'defaultregion' => 'fullwidth-top',
            ]);
            $config = (object) (['title' => 'New courses'] + $settings);
            $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $record->id]);
        }
    }

    /**
     * Fails when the row on a ground of its own starts elsewhere than the plain row, or has not the chosen colour.
     *
     * @Then /^the Educa course sliders share one margin, and the ground is "(?P<colour>rgb\([0-9, ]+\))"$/
     *
     * @param string $colour Expected background.
     */
    public function the_course_sliders_share_one_margin(string $colour): void {
        $script = <<<'JS'
return (function(expected) {
    var ground = document.querySelector('.educa-courses--ground');
    var plain = document.querySelector('.educa-courses:not(.educa-courses--ground)');
    var style = window.getComputedStyle(ground);
    var margin = window.getComputedStyle(plain).paddingLeft;
    var found = [];
    if (style.paddingLeft !== margin) {
        found.push('margin ' + style.paddingLeft + ' in place of ' + margin);
    }
    if (parseFloat(style.borderTopLeftRadius)) {
        found.push('round corners at the edge of the window');
    }
    if (style.backgroundColor !== expected) {
        found.push('background ' + style.backgroundColor + ' in place of ' + expected);
    }
    return found.join('; ');
})
JS;
        $this->expect_no_problem($script . '(' . json_encode($colour) . ');');
    }

    /**
     * Fails when the menu of the workspace does not start below the title of the page.
     *
     * @Then /^the menu of the Educa workspace starts below the title$/
     */
    public function the_workspace_menu_starts_below_the_title(): void {
        $this->getSession()->getDriver()->resizeWindow(1400, 900);
        $this->getSession()->wait(1000);
        $this->expect_no_problem(<<<'JS'
return (function() {
    var rail = document.querySelector('.educa-work__rail');
    var heading = document.querySelector('#page-header h1');
    if (!rail || !heading) {
        return (rail ? 'no title' : 'no menu of the workspace') + ' on ' + window.location.pathname;
    }
    var menu = rail.getBoundingClientRect().left;
    var title = heading.getBoundingClientRect().left;
    return Math.abs(menu - title) > 2 ? 'the menu starts at ' + menu + ', the title at ' + title : '';
})();
JS);
    }

    /**
     * Fails when the menu of the workspace lies under a menu of Moodle, over the content, or leaves too little of it, and
     * when the button of a menu stands on the title.
     *
     * @Then /^the menu of the Educa workspace leaves room for the content$/
     */
    public function the_workspace_menu_leaves_room(): void {
        $open = <<<'JS'
(function(wanted) {
    var button = document.querySelector('.drawer-left-toggle button');
    var menu = document.querySelector('.drawer-left.show:not(.drawer-primary)');
    if (wanted !== !!menu) {
        (wanted ? button : menu.querySelector('.drawertoggle')).click();
    }
})
JS;
        $script = <<<'JS'
return (function(width) {
    var rail = document.querySelector('.educa-work__rail');
    if (!rail) {
        return 'no menu of the workspace on ' + window.location.pathname;
    }
    var place = window.innerWidth + ' pixels: ';
    var box = rail.getBoundingClientRect();
    var content = document.getElementById('region-main').getBoundingClientRect();
    var menu = document.querySelector('.drawer-left.show:not(.drawer-primary)');
    var beside = box.right <= content.left + 1 && box.top < content.bottom;
    var found = [];
    if (!beside && box.bottom > content.top + 1) {
        found.push(place + 'the menu lies over the content');
    }
    if (content.width < width) {
        found.push(place + 'only ' + Math.round(content.width) + ' pixels are left for the content');
    }
    if (menu && menu.getBoundingClientRect().right > box.left + 1) {
        found.push(place + 'the menu of Moodle covers the one of the workspace');
    }
    var range = document.createRange();
    range.selectNodeContents(document.querySelector('#page-header h1'));
    var title = range.getBoundingClientRect();
    document.querySelectorAll('.drawer-toggles button').forEach(function(button) {
        var at = button.getBoundingClientRect();
        if (at.width && at.left < title.right && at.right > title.left && at.top < title.bottom && at.bottom > title.top) {
            found.push(place + 'the button of a menu stands on the title');
        }
    });
    return found.join('; ');
})
JS;
        // Width of the window, whether the index of the course is open, least width of the content.
        foreach ([[1400, false, 640], [1400, true, 560], [1100, false, 560], [1100, true, 560], [420, false, 340]] as $case) {
            [$width, $wanted, $least] = $case;
            $this->getSession()->getDriver()->resizeWindow($width, 900);
            $this->getSession()->wait(1000);
            $this->getSession()->executeScript($open . '(' . json_encode($wanted) . ');');
            $this->getSession()->wait(1500);
            $this->expect_no_problem($script . '(' . $least . ');');
        }
        // Moodle hands the focus to the button of the index it has closed, and Moodle 4.5 shows the tooltip of a button
        // that has the focus. A check of the colours right after this step would read the tooltip while it fades.
        $this->getSession()->executeScript('if (document.activeElement) { document.activeElement.blur(); }');
        $this->getSession()->wait(500);
    }

    /**
     * The live editor is a workspace over the whole window: the preview and the settings form share the window, and
     * the buttons of the form are in view without scrolling.
     *
     * @Then /^the Educa live editor fills the window$/
     */
    public function live_editor_fills_the_window(): void {
        $this->expect_no_problem(<<<'JS'
return (function() {
    var pane = document.querySelector('.educa-liveedit');
    var form = document.querySelector('form.educa-liveedit__form');
    var save = form && form.querySelector('[name="submitbutton"]');
    if (!pane || !form || !save) {
        return 'the workspace, its form or the save button is missing';
    }
    var a = pane.getBoundingClientRect();
    var b = form.getBoundingClientRect();
    var c = save.getBoundingClientRect();
    var wide = window.innerWidth >= 900;
    var covered = wide ? a.width + b.width : a.height + b.height;
    var whole = wide ? window.innerWidth : window.innerHeight;
    if (Math.abs(covered - whole) > 2 || a.top > 1 || b.bottom < window.innerHeight - 1) {
        return 'the preview and the form do not fill the window';
    }
    if (c.bottom > window.innerHeight || c.top < 0) {
        return 'the save button is out of view';
    }
    return '';
})();
JS
        );
    }

    /**
     * A margin chosen in the live editor is on the block in the preview before the server answers.
     *
     * @Then /^a margin chosen in the Educa live editor shows in the preview at once$/
     */
    public function a_margin_shows_in_the_preview_at_once(): void {
        $this->expect_no_problem(<<<'JS'
return (function() {
    var field = document.querySelector('form.educa-liveedit__form [name="config_margin_top"]');
    var frame = document.querySelector('.educa-liveedit iframe');
    if (!field || !frame || !field.querySelector('option[value="zero"]')) {
        return 'the margin field, its choice of no margin or the preview is missing';
    }
    var part = frame.contentDocument.querySelector('[data-block] .content .educa-section')
        || frame.contentDocument.querySelector('[data-block] .content > *');
    if (!part) {
        return 'the preview shows no block';
    }
    field.value = 'zero';
    field.dispatchEvent(new Event('input', {bubbles: true}));
    field.dispatchEvent(new Event('change', {bubbles: true}));
    return part.style.marginTop === '0px' ? '' : 'the block in the preview has the top margin "' + part.style.marginTop + '"';
})();
JS
        );
    }

    /**
     * Goes through the settings form from its end to its start, as with Shift and Tab. Fails when a field that has
     * the focus is behind the preview of the live editor.
     *
     * @Then /^no field that has the focus is behind the Educa preview$/
     */
    public function no_field_is_behind_the_preview(): void {
        $this->expect_no_problem(<<<'JS'
return (function() {
    var preview = document.querySelector('.educa-liveedit');
    var fields = Array.from(document.querySelectorAll('form.mform input, form.mform select, form.mform button'));
    var hidden = [];
    var root = document.documentElement;
    var before = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto';
    window.scrollTo(0, root.scrollHeight);
    fields = fields.filter(function(field) {
        return field.getClientRects().length && !field.disabled;
    }).reverse();
    fields.forEach(function(field) {
        field.focus();
        var box = field.getBoundingClientRect();
        var cover = preview.getBoundingClientRect();
        var beside = box.left >= cover.right || box.right <= cover.left;
        if (document.activeElement === field && !beside && box.top >= cover.top && box.bottom <= cover.bottom) {
            hidden.push(field.name || field.id);
        }
    });
    root.style.scrollBehavior = before;
    return hidden.length ? hidden.length + ' of ' + fields.length + ' fields behind the preview: ' + hidden.slice(0, 5) : '';
})();
JS);
    }

    /**
     * Records a payment of the administrator for a course.
     *
     * @Given /^the administrator has paid "(?P<amount>\d+)" for the Educa course "(?P<shortname>[^"]*)"$/
     * @param string $amount Price in euros.
     * @param string $shortname Short name of the course.
     */
    public function the_administrator_has_paid(string $amount, string $shortname): void {
        global $DB;
        $courseid = $DB->get_field('course', 'id', ['shortname' => $shortname], MUST_EXIST);
        $DB->insert_record('payments', (object) [
            'component' => 'enrol_fee',
            'paymentarea' => 'fee',
            'itemid' => $DB->get_field('enrol', 'id', ['courseid' => $courseid, 'enrol' => 'manual'], MUST_EXIST),
            'userid' => get_admin()->id,
            'amount' => $amount,
            'currency' => 'EUR',
            'accountid' => 0,
            'gateway' => 'paypal',
            'timecreated' => time(),
            'timemodified' => time(),
        ]);
    }

    /**
     * Opens the receipt of the newest payment.
     *
     * @When /^I open the receipt of the last Educa payment$/
     */
    public function i_open_the_receipt(): void {
        global $DB;
        $id = (int) $DB->get_field_sql('SELECT MAX(id) FROM {payments}');
        $this->execute('behat_general::i_visit', ['/blocks/educa_myorders/receipt.php?id=' . $id]);
    }

    /**
     * Uploads a dark logo for the site, a light one for the theme and a picture for the title band.
     *
     * @Given /^the Educa site has logos and a title picture of its own$/
     */
    public function the_site_has_pictures_of_its_own(): void {
        $areas = [
            ['core_admin', 'logocompact', [6, 18, 43]],
            ['theme_educa', 'logolight', [255, 255, 255]],
            ['theme_educa', 'headingimage', [40, 90, 110]],
        ];
        foreach ($areas as [$component, $area, $colour]) {
            $image = imagecreatetruecolor(400, 100);
            imagefill($image, 0, 0, imagecolorallocate($image, ...$colour));
            imagefilledellipse($image, 50, 50, 80, 80, imagecolorallocate($image, 133, 206, 209));
            ob_start();
            imagepng($image);
            get_file_storage()->create_file_from_string([
                'contextid' => context_system::instance()->id,
                'component' => $component,
                'filearea' => $area,
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $area . '.png',
            ], ob_get_clean());
            set_config($area, '/' . $area . '.png', $component);
        }
    }

    /**
     * Uploads a font for the text, one for the headings, and pictures for the login page and behind all pages.
     *
     * @Given /^the Educa site has fonts and backgrounds of its own$/
     */
    public function the_site_has_fonts_of_its_own(): void {
        global $CFG;
        $image = imagecreatetruecolor(1200, 800);
        imagefill($image, 0, 0, imagecolorallocate($image, 200, 225, 235));
        ob_start();
        imagepng($image);
        $picture = ob_get_clean();
        $files = [
            'fontbody' => ['body.woff2', file_get_contents($CFG->dirroot . '/theme/educa/fonts/lexend-latin.woff2')],
            'fontheading' => ['heading.woff2', file_get_contents($CFG->dirroot . '/theme/educa/fonts/lora-latin.woff2')],
            'loginbackgroundimage' => ['login.png', $picture],
            'backgroundimage' => ['background.png', $picture],
        ];
        foreach ($files as $area => [$name, $content]) {
            get_file_storage()->create_file_from_string([
                'contextid' => context_system::instance()->id,
                'component' => 'theme_educa',
                'filearea' => $area,
                'itemid' => 0,
                'filepath' => '/',
                'filename' => $name,
            ], $content);
            set_config($area, '/' . $name, 'theme_educa');
        }
    }

    /**
     * Fails when no part of the page shows the uploaded picture, or the server does not deliver it.
     *
     * @Then /^the Educa page shows the uploaded "(?P<area>[a-z]+)"$/
     *
     * @param string $area File area of the picture.
     */
    public function the_page_shows_the_uploaded(string $area): void {
        $script = <<<'JS'
return (function(area) {
    var address = '';
    document.querySelectorAll('body, body *').forEach(function(element) {
        ['', '::before', '::after'].forEach(function(part) {
            var picture = window.getComputedStyle(element, part || null).backgroundImage;
            var match = picture.match(new RegExp('url\\("([^"]*/theme_educa/' + area + '/[^"]*)"\\)'));
            if (match && element.getBoundingClientRect().width) {
                address = match[1];
            }
        });
    });
    if (!address) {
        return area + ' is not shown.';
    }
    var request = new XMLHttpRequest();
    request.open('GET', address, false);
    request.send();
    return request.status === 200 ? '' : address + ' answers ' + request.status;
})(AREA);
JS;
        $problem = $this->getSession()->evaluateScript(str_replace('AREA', json_encode($area), $script));
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Fails when the light logo is not shown at its height, or a picture of the settings is not delivered.
     *
     * @Then /^the Educa top bar shows the light logo "(?P<height>\d+)" pixels high, and the title its picture$/
     *
     * @param string $height Height of the settings.
     */
    public function the_light_logo_is_shown(string $height): void {
        $script = <<<'JS'
return (function(height) {
    var logo = document.querySelector('.navbar.fixed-top .navbar-brand .logo');
    if (!logo) {
        return 'There is no logo in the top bar.';
    }
    var problems = [];
    if (Math.abs(logo.getBoundingClientRect().height - height) > 1) {
        problems.push('height of the logo: ' + logo.getBoundingClientRect().height);
    }
    var pictures = {
        logolight: window.getComputedStyle(logo).content,
        headingimage: window.getComputedStyle(document.getElementById('page-header'), '::before').backgroundImage
    };
    Object.keys(pictures).forEach(function(area) {
        var address = pictures[area].match(/url\("([^"]*)"\)/);
        if (!address || address[1].indexOf('/theme_educa/' + area + '/') === -1) {
            problems.push(area + ' is not used: ' + pictures[area]);
            return;
        }
        var request = new XMLHttpRequest();
        request.open('GET', address[1], false);
        request.send();
        if (request.status !== 200 || request.getResponseHeader('Content-Type').indexOf('image/') !== 0) {
            problems.push(address[1] + ' answers ' + request.status);
        }
    });
    return problems.join('\n');
})(HEIGHT);
JS;
        $problems = $this->getSession()->evaluateScript(str_replace('HEIGHT', (string) (int) $height, $script));
        if ($problems) {
            throw new \Behat\Mink\Exception\ExpectationException($problems, $this->getSession());
        }
    }

    /**
     * Fails when the receipt would print with a dark ground, pale text, the button or an empty second page.
     *
     * @Then /^the Educa receipt is ready for paper$/
     */
    public function the_receipt_is_ready_for_paper(): void {
        $script = <<<'JS'
return (function() {
    // The rules for paper are applied to the screen, in the dark mode.
    var rules = 0;
    Array.prototype.forEach.call(document.styleSheets, function(sheet) {
        var list = [];
        try {
            list = sheet.cssRules;
        } catch (error) {
            return;
        }
        Array.prototype.forEach.call(list, function(rule) {
            if (rule.media && rule.media.mediaText === 'print') {
                rule.media.mediaText = 'all';
                rules++;
            }
        });
    });
    var still = document.createElement('style');
    still.textContent = '* { transition: none !important; }';
    document.head.appendChild(still);
    document.documentElement.setAttribute('data-bs-theme', 'dark');
    var receipt = document.querySelector('.educa-receipt');
    var problems = rules ? [] : ['no rules for paper'];
    var light = function(colour) {
        var parts = colour.match(/[\d.]+/g).map(Number);
        return (parts[0] + parts[1] + parts[2]) / 3;
    };
    for (var element = receipt; element; element = element.parentElement) {
        var ground = window.getComputedStyle(element).backgroundColor;
        if (!/, 0\)$/.test(ground) && light(ground) < 250) {
            problems.push('ground of ' + element.tagName + '#' + element.id + ': ' + ground);
        }
    }
    receipt.querySelectorAll('strong, address, h2, dt, dd, th, td, p').forEach(function(text) {
        var colour = window.getComputedStyle(text).color;
        if (light(colour) > 90) {
            problems.push('text of ' + text.tagName + ': ' + colour);
        }
    });
    if (receipt.querySelector('[data-educa-print]').offsetHeight) {
        problems.push('the button is printed');
    }
    // Higher than the window means one more page on paper, although the receipt is short.
    var more = document.documentElement.scrollHeight - window.innerHeight;
    if (more > 1 && receipt.offsetHeight < window.innerHeight) {
        problems.push('an empty page follows, too high by ' + more);
    }
    return problems.join('\n');
})();
JS;
        $problems = $this->getSession()->evaluateScript($script);
        if ($problems) {
            throw new \Behat\Mink\Exception\ExpectationException($problems, $this->getSession());
        }
    }

    /**
     * Fails when the picture of the first course card does not stand above its text.
     *
     * @Then /^the Educa course picture stands above its text$/
     */
    public function the_educa_course_picture_stands_above_its_text(): void {
        $script = <<<'JS'
return (function() {
    var box = document.querySelector('.courses .coursebox');
    var image = box && box.querySelector('.content img');
    var summary = box && box.querySelector('.summary');
    if (!image || !summary) {
        return 'No card with a picture and a summary.';
    }
    var above = image.getBoundingClientRect().bottom <= summary.getBoundingClientRect().top + 1;
    return above ? '' : 'The picture stands beside the text: ' + box.querySelector('.content').innerHTML.substring(0, 500);
})();
JS;
        $problem = $this->getSession()->evaluateScript($script);
        if ($problem) {
            throw new \Behat\Mink\Exception\ExpectationException($problem, $this->getSession());
        }
    }

    /**
     * Fails when the contacts of the settings are not in the top bar of a wide window and in the footer of a narrow one.
     *
     * @Then /^the Educa contacts are in the top bar, and in the footer on narrow screens$/
     */
    public function the_educa_contacts_move_with_the_width(): void {
        $script = <<<'JS'
return (function() {
    var shown = ['header', 'footer'].filter(function(place) {
        var element = document.querySelector('.educa-contacts--' + place);
        return element !== null && element.getClientRects().length > 0;
    }).join(',');
    var footer = document.querySelector('.educa-footer');
    if (footer && footer.getClientRects().length && !footer.innerText.trim()) {
        return shown + ', and an empty footer';
    }
    // Since Moodle 5.0 the switch for editing stands right before the contacts.
    var editing = document.querySelector('.navbar.fixed-top .editmode-switch-form');
    var contacts = document.querySelector('.educa-contacts--header');
    if (editing && contacts && editing.getClientRects().length && contacts.getClientRects().length) {
        var room = contacts.getBoundingClientRect().left - editing.getBoundingClientRect().right;
        if (room > -1 && room < 8) {
            return shown + ', ' + Math.round(room) + ' pixels beside the switch for editing';
        }
    }
    // The button keeps its own text colour in a coloured footer.
    var buttons = ['header', 'footer'].map(function(place) {
        var button = document.querySelector('.educa-contacts--' + place + ' .educa-contacts__button');
        return button ? window.getComputedStyle(button).color : '';
    });
    return buttons[0] === buttons[1] ? shown : shown + ', button colours ' + buttons.join(' and ');
})();
JS;
        foreach ([1400 => 'header', 420 => 'footer'] as $width => $expected) {
            $this->getSession()->getDriver()->resizeWindow($width, 900);
            $this->getSession()->wait(1000);
            $shown = $this->getSession()->evaluateScript($script);
            if ($shown !== $expected) {
                $message = "At {$width} pixels the contacts are shown in \"{$shown}\", expected in \"{$expected}\".";
                throw new \Behat\Mink\Exception\ExpectationException($message, $this->getSession());
            }
        }
    }

    /**
     * Fails when the browser has not loaded a font and used it, or when a font or a stylesheet came from another server.
     *
     * Scripts are left out: Moodle itself loads MathJax from a content delivery network.
     *
     * @Then /^the Educa fonts are "(?P<text>[^"]*)" and "(?P<heading>[^"]*)", loaded from this site$/
     *
     * @param string $text Font of the texts.
     * @param string $heading Font of the headings.
     */
    public function the_educa_fonts_are_loaded(string $text, string $heading): void {
        $this->getSession()->wait(10000, "document.fonts.status === 'loaded'");
        $script = <<<'JS'
return (function(expected) {
    var clean = function(name) {
        return name.split(',')[0].replace(/["']/g, '').trim();
    };
    var problems = [];
    [document.body, document.querySelector('h1, h2, h3')].forEach(function(element, index) {
        var used = element ? clean(window.getComputedStyle(element).fontFamily) : 'nothing';
        if (used !== expected[index]) {
            problems.push(used + ' is used in place of ' + expected[index]);
        }
        var loaded = Array.from(document.fonts).some(function(font) {
            return clean(font.family) === expected[index] && font.status === 'loaded';
        });
        if (!loaded) {
            problems.push(expected[index] + ' is not loaded');
        }
    });
    var menu = document.querySelector('.primary-navigation .mds-nav-pill__label, .primary-navigation .nav-link');
    if (menu && clean(window.getComputedStyle(menu).fontFamily) !== expected[0]) {
        problems.push('the main menu uses ' + clean(window.getComputedStyle(menu).fontFamily));
    }
    performance.getEntriesByType('resource').forEach(function(entry) {
        var outside = /^https?:/.test(entry.name) && new URL(entry.name).host !== window.location.host;
        if (outside && entry.initiatorType !== 'script') {
            problems.push('loaded from outside: ' + entry.name);
        }
    });
    return problems.join('; ');
})
JS;
        $problems = $this->getSession()->evaluateScript($script . '(' . json_encode([$text, $heading]) . ');');
        if ($problems) {
            throw new \Behat\Mink\Exception\ExpectationException($problems, $this->getSession());
        }
    }

    /**
     * Checks the page at two widths and with axe, and fails with everything found.
     *
     * @param array $defects Defects already known.
     */
    private function check_defects(array $defects): void {
        $script = <<<'JS'
return (function() {
    var limit = document.documentElement.clientWidth + 1;
    var found = [];
    if (document.documentElement.scrollWidth > limit) {
        document.querySelectorAll('.block *').forEach(function(element) {
            var box = element.getBoundingClientRect();
            if (box.width && box.right > limit && found.length < 12) {
                found.push('too wide: ' + element.closest('.block').className + ' > ' + element.tagName + '.' + element.className);
            }
        });
        found.push('page scrolls sideways: ' + document.documentElement.scrollWidth + ' > ' + (limit - 1));
    }
    // A bar that stays in the window hides what is too wide instead of making the page scroll.
    var person = document.querySelector('.navbar.fixed-top .usermenu');
    if (person && (person.getBoundingClientRect().right > limit || person.getBoundingClientRect().left < -1)) {
        found.push('user menu cut off: ' + Math.round(person.getBoundingClientRect().right) + ' > ' + (limit - 1));
    }
    // Footer 9 is a box with a margin on purpose.
    var wide = '#page .educa-region[class*="--fullwidth"], #page .educa-footer:not(.educa-footer--9)';
    document.querySelectorAll(wide).forEach(function(element) {
        var width = element.getBoundingClientRect().width;
        if (width && width < document.getElementById('page').clientWidth - 1) {
            found.push('not as wide as the page: ' + element.className);
        }
    });
    // The logo, the title and the content share one edge; on a phone the margin is 20 pixels.
    var left = function(selector) {
        var element = document.querySelector(selector);
        return element && element.getBoundingClientRect().width > 1 ? element.getBoundingClientRect().left : null;
    };
    var wide = ['.path-blog', '.pagelayout-coursecategory', '#page-course-search'].map(function(page) {
        return 'body.educa-header-1' + page;
    }).join(', ');
    if (window.innerWidth > 1200 && document.querySelector(wide) && Math.abs(left('.navbar-brand') - left('#page-header h1')) > 2) {
        found.push('title beside the logo: ' + left('#page-header h1') + ' and ' + left('.navbar-brand'));
    }
    if (window.innerWidth < 768 && document.querySelector('body.educa-band') && Math.abs(left('#region-main') - 20) > 2) {
        found.push('margin of the content: ' + left('#region-main'));
    }
    document.querySelectorAll('.coursebox:not(.collapsed) .coursename').forEach(function(name) {
        var room = name.getBoundingClientRect().left - name.closest('.coursebox').getBoundingClientRect().left;
        if (room < 16) {
            found.push('course card without room: ' + room);
        }
    });
    // A row that does not scroll fills its place or stands in the middle of it.
    document.querySelectorAll('.educa-region--fullwidth-top [class*="__track"]:not(.educa-users__track)').forEach(function(track) {
        if (track.children.length && track.scrollWidth <= track.clientWidth + 1) {
            var box = track.getBoundingClientRect();
            var before = track.firstElementChild.getBoundingClientRect().left - box.left;
            var after = box.right - track.lastElementChild.getBoundingClientRect().right;
            if (Math.abs(before - after) > 10) {
                found.push('row not in the middle: ' + track.className + ' ' + before + ' and ' + after);
            }
        }
    });
    // Every entry of the main menu stands in the middle of its line, whatever the header looks like.
    document.querySelectorAll('.primary-navigation .nav-item > a').forEach(function(entry) {
        var link = entry.getBoundingClientRect();
        var line = entry.closest('.primary-navigation').getBoundingClientRect();
        var beside = (link.top + link.bottom - line.top - line.bottom) / 2;
        if (link.height && Math.abs(beside) > 4) {
            found.push('menu entry not in its line: ' + entry.textContent.trim() + ' ' + beside);
        }
    });
    // One main heading tells a screen reader what the page is. The login page of Moodle 5.3 has two of its own.
    var headings = document.querySelectorAll('h1').length;
    if (headings !== 1 && !document.querySelector('body#page-login-index')) {
        found.push('main headings: ' + headings);
    }
    // The title band stands above the full width blocks, and the front page leaves its title to screen readers:
    // neither shows it as a line below the blocks. Without a band the title stays with its content.
    var title = document.getElementById('page-header');
    var blocks = document.querySelector('.educa-region--fullwidth-top');
    if (title && blocks && document.body.matches('.educa-band:not(.editing), .pagelayout-frontpage:not(.editing)')) {
        var line = title.getBoundingClientRect();
        if (line.height > 2 && line.top >= blocks.getBoundingClientRect().bottom - 1) {
            found.push('title of the page below the full width blocks');
        }
    }
    var first = document.querySelector('#page > .educa-title-first');
    if (first && first.getBoundingClientRect().top - document.getElementById('page').getBoundingClientRect().top > 1) {
        found.push('empty room above the title band');
    }
    // Beside an open drawer the title band and the footer still reach the edges of the window. Footer 9 is a box on purpose.
    if (document.querySelector('#page:is(.show-drawer-left, .show-drawer-right)') && window.innerWidth > 991) {
        // The scrollbar of Firefox floats over the edge of the page and would be found there instead of the page.
        var bare = document.createElement('style');
        bare.textContent = '* { scrollbar-width: none !important; }';
        document.head.appendChild(bare);
        var edge = document.documentElement.clientWidth - 2;
        var place = [window.scrollX, window.scrollY];
        document.querySelectorAll('.educa-band #page-header, #page > .educa-footer:not(.educa-footer--9)').forEach(function(part) {
            part.scrollIntoView({block: 'center', behavior: 'instant'});
            var box = part.getBoundingClientRect();
            [2, edge].forEach(function(x) {
                var hit = document.elementFromPoint(x, (Math.max(box.top, 0) + Math.min(box.bottom, window.innerHeight)) / 2);
                if (box.height > 1 && hit && !part.contains(hit) && !hit.closest('.drawer, .drawer-toggles, .btn-footer-popover')) {
                    var other = hit.tagName + '#' + hit.id + '.' + hit.className;
                    found.push('cut off beside the drawer: ' + (part.id || part.className) + ' at ' + x + ', there is ' + other);
                }
            });
        });
        window.scrollTo({left: place[0], top: place[1], behavior: 'instant'});
        bare.remove();
    }
    // The footer: the call begins where the rest begins, and the icons are readable in the light and in the dark mode.
    var call = document.querySelector('.educa-footer:not(.educa-footer--4, .educa-footer--10) .educa-footer__call-text');
    var bar = document.querySelector('.educa-footer__bar');
    if (call && bar && Math.abs(call.getBoundingClientRect().left - bar.getBoundingClientRect().left) > 2) {
        found.push('call of the footer beside its columns: ' + call.getBoundingClientRect().left);
    }
    var root = document.documentElement;
    var mode = root.getAttribute('data-bs-theme');
    var still = document.createElement('style');
    still.textContent = '* { transition: none !important; }';
    document.head.appendChild(still);
    var light = function(colour) {
        return [0.2126, 0.7152, 0.0722].reduce(function(sum, weight, index) {
            var value = colour[index] / 255;
            return sum + weight * (value <= 0.04045 ? value / 12.92 : Math.pow((value + 0.055) / 1.055, 2.4));
        }, 0);
    };
    var parts = function(colour) {
        var numbers = (colour.match(/[\d.]+/g) || [0, 0, 0, 0]).map(Number);
        return numbers.length < 4 ? numbers.concat(1) : numbers;
    };
    (mode === null ? ['light'] : ['light', 'dark']).forEach(function(name) {
        root.setAttribute('data-bs-theme', name);
        document.querySelectorAll('.educa-footer__social a').forEach(function(link, index) {
            var layers = [];
            for (var node = link; node && index === 0; node = node.parentElement) {
                layers.unshift(parts(window.getComputedStyle(node).backgroundColor));
            }
            var ground = layers.reduce(function(below, layer) {
                return below.map(function(value, channel) {
                    return layer[channel] * layer[3] + value * (1 - layer[3]);
                });
            }, [255, 255, 255]);
            var pair = [light(ground), light(parts(window.getComputedStyle(link).color))];
            var contrast = (Math.max.apply(null, pair) + 0.05) / (Math.min.apply(null, pair) + 0.05);
            if (index === 0 && contrast < 3) {
                found.push('icons of the footer in the ' + name + ' mode: contrast ' + contrast.toFixed(1));
            }
        });
    });
    if (mode === null) {
        root.removeAttribute('data-bs-theme');
    } else {
        root.setAttribute('data-bs-theme', mode);
    }
    still.remove();
    // The blue ring of Boost is too weak on a dark bar: control, and the part of it that shows the focus.
    var rings = [
        ['.navbar.fixed-top .navbar-brand', ''],
        ['.navbar.fixed-top .navbar-toggler', ''],
        ['.navbar.fixed-top .usermenu .dropdown-toggle', ''],
        ['.navbar.fixed-top .mds-switch-input', '.mds-switch-focus-ring']
    ];
    var last = document.activeElement;
    rings.forEach(function(pair) {
        var control = Array.prototype.find.call(document.querySelectorAll(pair[0]), function(element) {
            return element.getClientRects().length && window.getComputedStyle(element).visibility !== 'hidden';
        });
        if (!control) {
            return;
        }
        control.focus({preventScroll: true});
        // After a click the browser shows no ring at all.
        if (control.matches(':focus-visible')) {
            var part = pair[1] ? control.parentElement.querySelector(pair[1]) : control;
            var ring = window.getComputedStyle(part);
            if (ring.outlineStyle !== 'solid' || parseFloat(ring.outlineWidth) < 1.5) {
                found.push('weak focus: ' + pair[0]);
            }
        }
        control.blur();
    });
    if (last && last !== document.body) {
        last.focus({preventScroll: true});
    }
    var title = document.querySelector('.path-blog [role="main"] > h2');
    var add = document.querySelector('.path-blog .addbloglink a');
    if (title && add && add.getBoundingClientRect().top - title.getBoundingClientRect().bottom < 8) {
        found.push('title of the blog touches the button');
    }
    // The box of a comparison may scroll, but on a phone nobody would find the hidden columns. The window of a browser
    // does not get as narrow as a phone, so the box does.
    document.querySelectorAll('.educa-compare__scroll').forEach(function(box) {
        if (window.innerWidth < 576) {
            box.style.width = '280px';
        }
        if (box.scrollWidth > box.clientWidth + 1) {
            found.push('comparison cut off: ' + box.scrollWidth + ' > ' + box.clientWidth);
        }
        box.style.width = '';
    });
    document.querySelectorAll('.block img[src]').forEach(function(image) {
        // Ask the server: a picture that waits for scrolling, or is still on its way, says nothing by itself.
        var status = 200;
        if (image.src.indexOf(window.location.origin + '/') === 0) {
            var request = new XMLHttpRequest();
            request.open('GET', image.src, false);
            request.send();
            status = request.status;
        }
        if (status !== 200 || (image.complete && !image.naturalWidth)) {
            found.push('broken picture (' + status + '): ' + image.src);
        }
    });
    return found.join('; ');
})();
JS;
        foreach ([420, 1400] as $width) {
            $this->getSession()->getDriver()->resizeWindow($width, 900);
            $this->getSession()->wait(1000);
            // A browser whose window does not get as narrow as a phone, as Edge, would check another width.
            if ($this->getSession()->evaluateScript('return window.innerWidth;') > $width + 40) {
                continue;
            }
            $found = $this->getSession()->evaluateScript($script);
            if ($found) {
                $defects[] = "At {$width} pixels: {$found}";
            }
        }
        // The script gave the focus back to a control. Its hint fades in, and half faded it has no contrast.
        $this->getSession()->wait(500);
        try {
            $this->execute('behat_accessibility::run_axe_validation_for_tags', ['', '']);
        } catch (\Exception $e) {
            $defects[] = $e->getMessage();
        }
        // The core step does nothing when accessibility testing is switched off; a pass must mean it ran.
        if (!$this->getSession()->evaluateScript("return !!document.querySelector('script[data-purpose=\"axe\"]');")) {
            $defects[] = 'The accessibility check did not run.';
        }
        if ($defects) {
            throw new \Behat\Mink\Exception\ExpectationException(implode("\n", $defects), $this->getSession());
        }
    }

    /**
     * Courses with pictures and prices, a teacher, news, an event and a blog entry for the blocks to show.
     *
     * @return array Ids: category, courses, users.
     */
    private function sample_site(): array {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/mod/forum/lib.php');
        require_once($CFG->dirroot . '/calendar/lib.php');

        $generator = testing_util::get_data_generator();
        $admin = (int) get_admin()->id;
        $category = $generator->create_category(['name' => 'Design and technology']);
        $teacher = $generator->create_user(['firstname' => 'Amina', 'lastname' => 'Hodzic']);
        $second = $generator->create_user(['firstname' => 'Marko', 'lastname' => 'Peric']);
        $courses = [];
        $names = ['Web design basics', 'Data analysis', 'Project management', 'Digital marketing'];
        foreach ($names as $index => $name) {
            $course = $generator->create_course([
                'fullname' => $name,
                'shortname' => 'S' . $index,
                'category' => $category->id,
                'summary' => 'A practical course with short lessons, exercises and a final project.',
            ]);
            $courses[] = (int) $course->id;
            get_file_storage()->create_file_from_string([
                'contextid' => \context_course::instance($course->id)->id,
                'component' => 'course',
                'filearea' => 'overviewfiles',
                'itemid' => 0,
                'filepath' => '/',
                'filename' => 'cover.png',
            ], $this->picture($index));
            $generator->enrol_user($teacher->id, $course->id, 'editingteacher');
            $generator->enrol_user($admin, $course->id);
            $manual = ['courseid' => $course->id, 'enrol' => 'manual'];
            $DB->set_field('enrol', 'cost', (string) (20 + 10 * $index), $manual);
            $DB->set_field('enrol', 'currency', 'EUR', $manual);
        }

        set_config('enableglobalsearch', 1);
        set_config('enableblogs', 1);
        $DB->insert_record('post', (object) [
            'module' => 'blog',
            'userid' => $admin,
            'subject' => 'How to study online',
            'summary' => '<p>Short sessions every day work better than one long evening.</p>',
            'summaryformat' => FORMAT_HTML,
            'publishstate' => 'site',
            'created' => time(),
            'lastmodified' => time(),
        ]);
        \calendar_event::create((object) [
            'name' => 'Open day',
            'eventtype' => 'site',
            'courseid' => SITEID,
            'userid' => $admin,
            'timestart' => time() + DAYSECS,
        ], false);
        $forum = forum_get_course_forum(SITEID, 'news');
        $generator->get_plugin_generator('mod_forum')->create_discussion([
            'course' => SITEID,
            'forum' => $forum->id,
            'userid' => $admin,
            'name' => 'New courses are open',
        ]);
        return [
            'category' => (int) $category->id,
            'courses' => $courses,
            'users' => [(int) $teacher->id, (int) $second->id],
        ];
    }

    /**
     * Saves sample settings and pictures for a block.
     *
     * @param string $name Block name without prefix.
     * @param \stdClass $record Block instance record.
     * @param array $sample Ids of the sample site.
     * @param bool $colours Whether every colour setting gets a value too.
     */
    private function configure_block(string $name, \stdClass $record, array $sample, bool $colours): void {
        global $DB;

        $block = block_instance($name, $record);
        $schema = $block instanceof \local_educacore\block\items_block ? $block->schema() : [];
        $editor = ['text' => '<p>Learn at your own pace with experienced teachers.</p>', 'format' => FORMAT_HTML];
        $config = [];
        foreach ($schema['block'] ?? [] as $field => $def) {
            $config[$field] = $this->value($field, $def, 0, $sample);
        }
        $items = min(3, (int) ($schema['max'] ?? 0));
        foreach ($schema['item'] ?? [] as $field => $def) {
            for ($i = 1; $i <= $items; $i++) {
                $config[$field . $i] = $this->value($field, $def, $i, $sample);
            }
        }
        foreach ($colours ? array_merge($schema['block'] ?? [], $schema['item'] ?? []) : [] as $field => $def) {
            if ($def['type'] === 'colour') {
                $colour = preg_match('/(bg|card|color|overlay)$/', $field) ? '#fff3cd' : '#5c1a1a';
                $config[$field] = $colour;
                for ($i = 1; $i <= $items; $i++) {
                    $config[$field . $i] = $colour;
                }
            }
        }
        if (!empty($schema['count'])) {
            $config[$schema['count']] = $items;
        }
        if ($name === 'educa_accordion') {
            $config['slidesnumber'] = 3;
            for ($i = 1; $i <= 3; $i++) {
                $config['title' . $i] = 'Question number ' . $i;
                $config['text' . $i] = $editor;
            }
        }
        if (in_array($name, ['educa_about_1', 'educa_custom_html'])) {
            $config['body'] = $editor;
        }

        $context = \context_block::instance($record->id);
        $areas = [];
        if ($block instanceof \local_educacore\block\items_block) {
            foreach ($block->image_fields() as [$area, , $itemid, $def]) {
                if ($itemid <= 3) {
                    $areas[] = [$area, $itemid, $def['type'] === 'images' ? 4 : 1];
                }
            }
        }
        if ($name === 'educa_about_1') {
            $areas[] = ['content', 0, 1];
        }
        foreach ($areas as [$area, $itemid, $count]) {
            for ($i = 0; $i < $count; $i++) {
                get_file_storage()->create_file_from_string([
                    'contextid' => $context->id,
                    'component' => 'block_' . $name,
                    'filearea' => $area,
                    'itemid' => $itemid,
                    'filepath' => '/',
                    'filename' => "sample{$i}.png",
                ], $this->picture($itemid + $i));
            }
        }
        $DB->set_field('block_instances', 'configdata', base64_encode(serialize((object) $config)), ['id' => $record->id]);
    }

    /**
     * Gives every surface of a block a background and leaves the colours of the texts to the theme.
     *
     * @param string $name Block name without prefix.
     * @param \stdClass $record Block instance record.
     * @param string $colour The background.
     */
    private function choose_backgrounds(string $name, \stdClass $record, string $colour): void {
        global $DB;

        $block = block_instance($name, $record);
        $schema = $block instanceof \local_educacore\block\items_block ? $block->schema() : [];
        $config = unserialize_object(base64_decode($DB->get_field('block_instances', 'configdata', ['id' => $record->id])));
        foreach (['block' => [''], 'item' => [1, 2, 3]] as $part => $numbers) {
            foreach ($schema[$part] ?? [] as $field => $def) {
                if ($def['type'] === 'colour' && preg_match('/(bg|card|^color|start|end)$/', $field)) {
                    foreach ($numbers as $number) {
                        $config->{$field . $number} = $colour;
                    }
                }
            }
        }
        $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $record->id]);
    }

    /**
     * A sample value for a field.
     *
     * @param string $field Field name.
     * @param array $def Field definition.
     * @param int $item Item number, 0 for the block.
     * @param array $sample Ids of the sample site.
     * @return mixed
     */
    private function value(string $field, array $def, int $item, array $sample) {
        $titles = ['Learning without limits', 'Expert teachers', 'Flexible schedule', 'Recognised certificates'];
        switch ($def['type']) {
            case 'text':
                if (strpos($field, 'button') !== false || strpos($field, 'btn') !== false) {
                    return 'Find out more';
                }
                return strpos($field, 'sub') !== false ? 'Courses for every level' : $titles[$item % 4];
            case 'textarea':
                return 'Short lessons, practical exercises and support whenever you need it.';
            case 'editor':
                return ['text' => '<p>Short lessons and practical exercises.</p>', 'format' => FORMAT_HTML];
            case 'url':
                return 'https://example.com/';
            case 'select':
                return (string) ($def['default'] ?? array_key_first($def['options'] ?? []));
            case 'icon':
                return ['graduation-cap', 'book', 'users', 'trophy'][$item % 4];
            case 'date':
            case 'datetime':
                return time() + 10 * DAYSECS;
            case 'decimal':
                return '4.5';
            case 'category':
                return $sample['category'];
            case 'categories':
                return [$sample['category']];
            case 'course':
                return $sample['courses'][0];
            case 'courses':
                return $sample['courses'];
            case 'user':
                return $sample['users'][0];
            case 'users':
                return $sample['users'];
        }
        return '';
    }

    /**
     * A simple picture, so that pictures are visible in the screenshots.
     *
     * @param int $index Chooses the colour.
     * @return string PNG data.
     */
    private function picture(int $index): string {
        $colours = [[63, 94, 251], [252, 70, 107], [17, 153, 142], [247, 151, 30]];
        [$red, $green, $blue] = $colours[$index % 4];
        $image = imagecreatetruecolor(800, 500);
        imagefill($image, 0, 0, imagecolorallocate($image, $red, $green, $blue));
        imagefilledellipse($image, 600, 130, 260, 260, imagecolorallocatealpha($image, 255, 255, 255, 90));
        imagefilledrectangle($image, 60, 340, 460, 440, imagecolorallocatealpha($image, 0, 0, 0, 100));
        ob_start();
        imagepng($image);
        return ob_get_clean();
    }
}
