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

use local_educacore\safe;

/**
 * Settings form of a block described by a schema, see {@see items_block}.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block helpers by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class items_edit_form extends edit_form {
    /** @var bool Whether the colour picker has been asked for on this page. */
    private $colourpicker = false;

    /**
     * Label of a field: the string of the block when it has one, else the shared one.
     *
     * @param string $name Field name.
     * @return string
     */
    protected function label(string $name): string {
        $component = $this->block->component();
        if (get_string_manager()->string_exists($name, $component)) {
            return get_string($name, $component);
        }
        return get_string('field_' . $name, 'local_educacore');
    }

    /**
     * Adds the element of one field.
     *
     * @param \MoodleQuickForm $mform The form.
     * @param array $def Field definition.
     * @param string $name Field name.
     * @param string $key Name of the setting.
     */
    protected function add_field($mform, array $def, string $name, string $key): void {
        $label = $this->label($name);
        $element = 'config_' . $key;
        switch ($def['type']) {
            case 'editor':
                $options = ['maxfiles' => EDITOR_UNLIMITED_FILES, 'context' => $this->block->context];
                $mform->addElement('editor', $element, $label, null, $options);
                $mform->setType($element, PARAM_RAW); // Cleaned when the block is displayed.
                break;
            case 'image':
            case 'images':
                $maxfiles = $def['type'] === 'images' ? -1 : 1;
                $options = ['subdirs' => 0, 'maxfiles' => $maxfiles, 'accepted_types' => ['web_image']];
                $mform->addElement('filemanager', $element, $label, null, $options);
                break;
            case 'category':
                $mform->addElement('select', $element, $label, [0 => ''] + \core_course_category::make_categories_list());
                break;
            case 'categories':
                $list = \core_course_category::make_categories_list();
                $mform->addElement('autocomplete', $element, $label, $list, ['multiple' => true]);
                $mform->setType($element, PARAM_INT);
                break;
            case 'date':
                $mform->addElement('date_selector', $element, $label, ['optional' => true]);
                break;
            case 'datetime':
                $mform->addElement('date_time_selector', $element, $label, ['optional' => true]);
                break;
            case 'user':
            case 'users':
                $options = [
                    'multiple' => $def['type'] === 'users',
                    'ajax' => 'core_user/form_user_selector',
                    'valuehtmlcallback' => function ($userid) {
                        $user = \core_user::get_user($userid);
                        return $user ? s(fullname($user)) : '';
                    },
                ];
                $choices = [];
                if (!has_capability('moodle/user:viewalldetails', \context_system::instance())) {
                    // The search of core would answer them with an error: offer the people they may see.
                    unset($options['ajax'], $options['valuehtmlcallback']);
                    $choices = people::choices($this->block->context, (array) ($this->block->config->$key ?? []));
                    if (!$options['multiple']) {
                        // Without an empty entry the first person would be chosen, and saved, unasked.
                        $choices = ['' => ''] + $choices;
                    }
                }
                $mform->addElement('autocomplete', $element, $label, $choices, $options);
                $mform->setType($element, PARAM_INT);
                break;
            case 'course':
                $mform->addElement('course', $element, $label, ['multiple' => false, 'includefrontpage' => false]);
                $mform->setType($element, PARAM_INT);
                break;
            case 'courses':
                $mform->addElement('course', $element, $label, ['multiple' => true, 'includefrontpage' => false]);
                $mform->setType($element, PARAM_INT);
                break;
            case 'events':
            case 'posts':
                $choices = $def['type'] === 'events' ? $this->event_choices() : $this->post_choices();
                $mform->addElement('autocomplete', $element, $label, $choices, ['multiple' => true]);
                $mform->setType($element, PARAM_INT);
                break;
            case 'target':
                $targets = [
                    '_self' => get_string('field_targetself', 'local_educacore'),
                    '_blank' => get_string('field_targetblank', 'local_educacore'),
                ];
                $mform->addElement('select', $element, $label, $targets);
                break;
            case 'select':
                $mform->addElement('select', $element, $label, $def['options'] ?? []);
                break;
            case 'icon':
                $own = [];
                foreach (safe::own_icons() as $name) {
                    $own['educa-' . $name] = get_string('field_iconown', 'local_educacore', $name);
                }
                $names = array_keys(array_diff_key(safe::icons(), $own));
                $mform->addElement('select', $element, $label, ['' => ''] + $own + array_combine($names, $names));
                break;
            case 'textarea':
                $mform->addElement('textarea', $element, $label, ['rows' => 3]);
                $mform->setType($element, PARAM_TEXT);
                break;
            case 'url':
                $mform->addElement('text', $element, $label);
                $mform->setType($element, PARAM_TEXT);
                break;
            case 'colour':
                $mform->addElement('text', $element, $label, ['placeholder' => '#336699', 'data-educa-colour' => 1]);
                $mform->setType($element, PARAM_TEXT);
                $this->colourpicker = true;
                break;
            default:
                $mform->addElement('text', $element, $label);
                $mform->setType($element, PARAM_TEXT);
        }
        if (isset($def['default']) && !in_array($def['type'], ['editor', 'image', 'images'])) {
            $mform->setDefault($element, $def['default']);
        }
    }

    /**
     * Shows the form. The script of the colour pickers is asked for here and not while the form is built: a form in
     * a dialog is built before Moodle starts to collect the scripts it sends with it.
     */
    public function display() {
        if ($this->colourpicker) {
            $this->colour_picker();
        }
        parent::display();
    }

    /**
     * Puts a colour picker of the browser beside every colour field; the field itself stays, for values typed by hand.
     */
    private function colour_picker(): void {
        global $PAGE;

        $label = json_encode(get_string('colourpick', 'local_educacore'));
        $PAGE->requires->js_amd_inline(<<<JS
var educaColourPickers = function() {
document.querySelectorAll('input[data-educa-colour]').forEach(function(field) {
    if (field.dataset.educaColour === 'set') {
        return;
    }
    field.dataset.educaColour = 'set';
    var hex = function(value) {
        value = value.trim();
        var short = value.match(/^#([0-9a-f])([0-9a-f])([0-9a-f])$/i);
        if (short) {
            return ('#' + short[1] + short[1] + short[2] + short[2] + short[3] + short[3]).toLowerCase();
        }
        var rgb = value.match(/^rgb\\(\\s*(\\d{1,3})\\s*,\\s*(\\d{1,3})\\s*,\\s*(\\d{1,3})\\s*\\)$/i);
        if (rgb) {
            return '#' + rgb.slice(1).map(function(part) {
                return ('0' + Math.min(255, Number(part)).toString(16)).slice(-2);
            }).join('');
        }
        return /^#[0-9a-f]{6}$/i.test(value) ? value.toLowerCase() : '';
    };
    var picker = document.createElement('input');
    picker.type = 'color';
    picker.className = 'educa-colourpick';
    picker.setAttribute('aria-label', {$label});
    picker.value = hex(field.value) || '#336699';
    picker.addEventListener('input', function() {
        field.value = picker.value;
        field.dispatchEvent(new Event('change', {bubbles: true}));
    });
    field.addEventListener('input', function() {
        var value = hex(field.value);
        if (value) {
            picker.value = value;
        }
    });
    field.after(picker);
});
};
educaColourPickers();
// A form in a dialog may reach the page after this script has run: the fields that come later get their picker too.
new MutationObserver(educaColourPickers).observe(document.body, {childList: true, subtree: true});
JS);
    }

    /**
     * The site events to come, for a choice.
     *
     * @return string[] Date and name by event id.
     */
    private function event_choices(): array {
        global $DB;

        $select = "eventtype = 'site' AND visible = 1 AND timestart + timeduration >= :now";
        $rows = $DB->get_records_select('event', $select, ['now' => time()], 'timestart ASC', 'id, name, timestart', 0, 200);
        $choices = [];
        foreach ($rows as $row) {
            $date = userdate($row->timestart, get_string('strftimedatefullshort', 'langconfig'));
            $choices[$row->id] = $date . ' ' . format_string($row->name);
        }
        return $choices;
    }

    /**
     * The newest blog entries published to the site or to the world, for a choice.
     *
     * @return string[] Subject by entry id.
     */
    private function post_choices(): array {
        global $CFG, $DB;

        if (empty($CFG->enableblogs) || !has_capability('moodle/blog:view', \context_system::instance())) {
            return [];
        }
        $select = "module = 'blog' AND publishstate IN ('site', 'public')";
        $rows = $DB->get_records_select_menu('post', $select, [], 'created DESC, id DESC', 'id, subject', 0, 200);
        return array_map('format_string', $rows);
    }

    /**
     * Settings of the block, the number of items and the items.
     *
     * @param \MoodleQuickForm $mform The form.
     */
    protected function content_definition($mform): void {
        $schema = $this->block->schema();
        foreach ($schema['block'] ?? [] as $name => $def) {
            $this->add_field($mform, $def, $name, $name);
        }
        if (!empty($schema['count'])) {
            $max = $this->block->max_items();
            $element = 'config_' . $schema['count'];
            $counts = array_combine(range(1, $max), range(1, $max));
            $mform->addElement('select', $element, get_string('field_itemcount', 'local_educacore'), $counts);
            $mform->setDefault($element, $schema['defaultcount'] ?? 4);
        }
        for ($i = 1; $i <= $this->block->max_items(); $i++) {
            $mform->addElement('header', 'config_item' . $i, get_string('field_item', 'local_educacore', $i));
            foreach ($schema['item'] ?? [] as $name => $def) {
                $this->add_field($mform, $def, $name, $name . $i);
            }
        }
    }

    /**
     * Prepares the draft areas of the images.
     *
     * @param \stdClass $defaults Block instance data.
     */
    protected function prepare_files($defaults): void {
        foreach ($this->block->image_fields() as [$name, $key, $itemid, $def]) {
            $element = 'config_' . $key;
            $draftid = file_get_submitted_draft_itemid($element);
            $options = ['subdirs' => 0, 'maxfiles' => $def['type'] === 'images' ? -1 : 1];
            file_prepare_draft_area($draftid, $this->block->context->id, $this->block->component(), $name, $itemid, $options);
            $defaults->$element = $draftid;
        }
    }
}
