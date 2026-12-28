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

namespace local_educacore\migration;

use local_educacore\block\items_block;
use local_educacore\safe;

/**
 * Turns the blocks of a site that was built with the Edumy theme into Educa blocks, in place.
 *
 * A block keeps its page, its place and its order. Its settings are carried over by name; names that differ are
 * translated, colours and icons are brought into the form Educa accepts, and what has no place is listed in the report.
 * Nothing is changed unless the caller asks for it.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class edumy {
    /** @var string Prefix of the block names of the other theme. */
    private const PREFIX = 'cocoon_';

    /** @var string[] Regions of the Educa layouts; a block in any other region goes to the side. */
    private const REGIONS = ['fullwidth-top', 'above-content', 'below-content', 'fullwidth-bottom', 'side-pre', 'left'];

    /** @var array Layout choices that were numbers: block => [old value => new value]. */
    private const STYLES = [
        'course_categories' => ['1' => 'arrow'],
        'users' => ['1' => 'compact'],
        'tablets' => ['1' => 'left'],
        'parallax' => ['0' => 'light', '1' => ''],
        'parallax_counters' => ['0' => 'light', '1' => ''],
        'courses_slider' => ['1' => 'ground'],
        'slider_2' => ['1' => 'full'],
    ];

    /** @var array Colours of single programmes that were class names. */
    private const PROGRAMMECOLOURS = ['box1' => 'warm', 'box2' => 'green', 'box3' => 'blue', 'box4' => 'teal'];

    /** @var array Words in the icon names of the other theme, by the Educa icon that stands for them. */
    private const ICONWORDS = [
        'graduation-cap' => 'student|graduat|cap|school',
        'users' => 'group|team|people|users',
        'user' => 'account|user|profile|teacher',
        'book' => 'book|read|elearning',
        'trophy' => 'medal|trophy|award|cup',
        'star' => 'star',
        'heart' => 'heart',
        'globe' => 'global|world|globe|online',
        'envelope' => 'mail|envelope|email',
        'phone' => 'phone|call',
        'map-marker' => 'placeholder|location|map|pin',
        'calendar' => 'calendar|date',
        'comments' => 'chat|comment|speech',
        'certificate' => 'certificate|diploma',
        'check' => 'check|tick',
        'cog' => 'setting|gear|cog',
        'video-camera' => 'video|play|film',
        'laptop' => 'computer|laptop|monitor|responsive|web|app',
        'bell' => 'bell|alarm',
        'bookmark' => 'bookmark',
        'briefcase' => 'briefcase|business|suitcase',
        'camera' => 'camera|photo',
        'pencil' => 'pencil|pen|design|edit',
        'search' => 'search|magnif',
        'shield' => 'shield|lock|secur',
        'thumbs-up' => 'like|thumb',
        'tags' => 'tag|price',
        'home' => 'home|house',
    ];

    /**
     * The blocks of the other theme that stand on this site.
     *
     * @return \stdClass[] Rows of block_instances.
     */
    public static function candidates(): array {
        global $DB;

        $like = $DB->sql_like('blockname', ':prefix');
        return $DB->get_records_select('block_instances', $like, ['prefix' => self::PREFIX . '%'], 'id');
    }

    /**
     * Goes through all blocks of the other theme and says what becomes of each; with $execute it also does it.
     *
     * @param bool $execute Whether the blocks are really changed. Without it the site is only read.
     * @return array One entry per block: id, from, to, done, reason, matched, unmatched, notes, files, filesunmatched.
     */
    public static function migrate(bool $execute): array {
        global $CFG, $DB;

        require_once($CFG->libdir . '/blocklib.php');
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $report = [];
        foreach (self::candidates() as $record) {
            $type = substr($record->blockname, strlen(self::PREFIX));
            $name = 'educa_' . $type;
            $entry = ['id' => (int) $record->id, 'from' => $record->blockname, 'to' => $name, 'done' => false, 'reason' => ''];
            $block = $DB->record_exists('block', ['name' => $name]) ? block_instance($name) : null;
            if (!$block instanceof items_block) {
                $entry['reason'] = 'no Educa block of this name';
                $report[] = $entry;
                continue;
            }
            $config = $record->configdata ? (array) unserialize_object(base64_decode($record->configdata)) : [];
            $schema = $block->schema();
            [$config, $notes] = self::convert($type, $config, $schema, $block->max_items());
            $entry['notes'] = $notes;
            [$entry['matched'], $entry['unmatched']] = self::tally($config, $schema);
            $moves = self::file_moves($record, $block);
            $entry['files'] = count(array_filter($moves));
            $entry['filesunmatched'] = count($moves) - $entry['files'];
            if ($execute) {
                self::apply($record, $name, $config, $moves);
                $entry['done'] = true;
            }
            $report[] = $entry;
        }
        if ($execute && $report) {
            purge_all_caches();
        }
        return $report;
    }

    /**
     * The settings of one block as Educa reads them.
     *
     * @param string $type Block name without its prefix, for example "boxes".
     * @param array $config Stored settings of the block.
     * @param array $schema Schema of the Educa block.
     * @param int $max Highest number of items of the Educa block.
     * @return array [settings, notes]; notes has the lists renamed, gaps, colourconverted, colourlost and iconchosen.
     */
    public static function convert(string $type, array $config, array $schema, int $max): array {
        $notes = [];
        $blockfields = $schema['block'] ?? [];
        $itemfields = $schema['item'] ?? [];
        $known = fn(string $key) => isset($blockfields[$key]) || self::item_field($key, $itemfields) !== null;
        $move = function (string $from, string $to) use (&$config, &$notes) {
            if (isset($config[$from]) && $config[$from] !== '' && empty($config[$to])) {
                $config[$to] = $config[$from];
                $notes['renamed'][] = $from . '>' . $to;
                unset($config[$from]);
            }
        };

        // Spacing and the class of the block had a prefix.
        foreach (['margin_top', 'margin_bottom', 'css_class'] as $spacing) {
            $move('ccn_' . $spacing, $spacing);
        }

        // Settings that mean something else in single blocks.
        switch ($type) {
            case 'hero_4':
                if (!empty($config['title_2'])) {
                    $config['title'] = trim(($config['title'] ?? '') . ' ' . $config['title_2']);
                    unset($config['title_2']);
                }
                $move('form_button_text', 'button_text');
                $move('color_form_button', 'color_btn');
                $move('form_subtitle', 'form_text');
                $notes['gaps'][] = 'the form itself: choose one of the form builder';
                break;
            case 'subscribe':
            case 'parallax_subscribe':
            case 'parallax_subscribe_2':
                $move('countdown_date', 'date');
                $move('form_subtitle', 'form_text');
                $notes['gaps'][] = 'the form itself: choose one of the form builder';
                break;
            case 'slider_1_v':
                if (!empty($config['youtube'])) {
                    $config['video_url'] = 'https://www.youtube.com/watch?v=' . $config['youtube'];
                    unset($config['youtube'], $config['video']);
                }
                break;
            case 'course_intro':
                if (!empty($config['video'])) {
                    $config['video_url'] = preg_replace('#^//#', 'https://', (string) $config['video']);
                    unset($config['video']);
                }
                break;
            case 'course_instructor':
                $move('name', 'display_name');
                break;
            case 'course_details':
                $move('includes_title', 'title');
                $move('buy_now_text', 'button_text');
                break;
            case 'slider_1':
            case 'slider_2':
                for ($n = 1; $n <= 4; $n++) {
                    foreach (['title', 'icon', 'url'] as $part) {
                        if (isset($blockfields["link_{$n}_{$part}"])) {
                            $move("feature_{$n}_{$part}", "link_{$n}_{$part}");
                        }
                    }
                }
                break;
            case 'blog_recent':
            case 'blog_recent_list':
            case 'blog_recent_slider':
                $move('numberofrecentblogentries', 'posts_number');
                break;
            case 'featured_posts':
                $move('slidesnumber', 'posts_number');
                break;
            case 'event_list':
            case 'event_list_2':
                $move('items', 'events_number');
                break;
            case 'faqs':
                foreach ($config as $key => $value) {
                    if (preg_match('/^faq_body(\d+)$/', $key, $found)) {
                        $text = is_array($value) ? ($value['text'] ?? '') : (string) $value;
                        $config['faq_html' . $found[1]] = ['text' => $text, 'format' => FORMAT_HTML];
                        unset($config[$key]);
                    }
                }
                break;
            case 'gallery':
                // The original stores the position of the choice, not the number of pictures side by side.
                if (isset($config['columns'])) {
                    $position = is_scalar($config['columns']) ? (string) $config['columns'] : '';
                    $config['columns'] = ['0' => '1', '1' => '2', '2' => '3', '3' => '4', '4' => '6'][$position] ?? '';
                }
                break;
            case 'simple_counters':
                // The original has the numbers at the start of the line (0) or in the middle (1).
                if (isset($config['style'])) {
                    $config['align'] = (string) (is_scalar($config['style']) ? $config['style'] : '') === '1' ? 'center' : '';
                    unset($config['style']);
                }
                break;
            case 'featured_event':
                // The original always puts the picture beside the text.
                $config['layout'] = 'side';
                break;
            case 'contact_form':
                $move('feature_1_subtitle', 'address');
                $move('feature_2_subtitle', 'phone');
                $move('feature_3_subtitle', 'email');
                $notes['gaps'][] = 'the form itself: choose one of the form builder';
                break;
            case 'programs':
                foreach ($config as $key => $value) {
                    if (preg_match('/^style\d+$/', $key)) {
                        $config[$key] = self::PROGRAMMECOLOURS[(string) $value] ?? '';
                    }
                }
                break;
        }
        if (isset(self::STYLES[$type]) && isset($config['style'])) {
            $config['style'] = self::STYLES[$type][(string) $config['style']] ?? '';
        }
        $renamed = [
            'c_ccn_it' => 'color_item_title',
            'c_ccn_ib' => 'color_item_body',
            'c_ccn_ic' => 'color_item_icon',
            'c_ccn_i' => 'color_item_icon',
            'c_ccn_i_c' => 'color_item_icon',
            'color_course_enrol_btn' => 'color_button',
            'color_btn' => 'color_button',
        ];
        foreach ($renamed as $from => $to) {
            if (isset($blockfields[$to]) && !isset($blockfields[$from])) {
                $move($from, $to);
            }
        }

        // Names written with another place for the number of the item.
        foreach (array_keys($config) as $key) {
            $key = (string) $key;
            if ($known($key) || $key === ($schema['count'] ?? '')) {
                continue;
            }
            $to = null;
            $number = 0;
            if (preg_match('/^feature_(\d+)_(title|subtitle|icon|url)$/', $key, $found)) {
                $field = $found[2] === 'url' ? 'link' : $found[2];
                $to = isset($itemfields[$field]) ? $field . $found[1] : null;
                $number = (int) $found[1];
            } else if (preg_match('/^(.+)_(\d+)$/', $key, $found) && isset($itemfields[$found[1]])) {
                $to = $found[1] . $found[2];
                $number = (int) $found[2];
            }
            if ($to !== null && $number <= max(1, $max)) {
                $move($key, $to);
            }
        }

        // The number of items.
        $count = $schema['count'] ?? '';
        if ($count !== '' && empty($config[$count])) {
            foreach (['slidesnumber', 'items'] as $other) {
                if (!empty($config[$other])) {
                    $config[$count] = $config[$other];
                }
            }
            if (empty($config[$count])) {
                $highest = 0;
                foreach ($config as $key => $value) {
                    if (self::item_field((string) $key, $itemfields) !== null && $value !== '') {
                        $highest = max($highest, (int) preg_replace('/^.*?(\d+)$/', '$1', (string) $key));
                    }
                }
                if ($highest > 0) {
                    $config[$count] = min($highest, $max);
                }
            }
        }

        // Colours and icons in the form Educa accepts.
        $fields = [];
        foreach ($blockfields as $field => $def) {
            $fields[$field] = $def;
        }
        foreach ($itemfields as $field => $def) {
            for ($i = 1; $i <= $max; $i++) {
                $fields[$field . $i] = $def;
            }
        }
        foreach ($fields as $key => $def) {
            if (!isset($config[$key]) || $config[$key] === '' || is_array($config[$key])) {
                continue;
            }
            if ($def['type'] === 'colour') {
                $hex = self::hex($config[$key]);
                if ($hex !== $config[$key]) {
                    $notes[$hex === '' ? 'colourlost' : 'colourconverted'][] = $key;
                }
                $config[$key] = $hex;
            } else if ($def['type'] === 'icon') {
                $icon = self::icon($config[$key]);
                if ($icon !== $config[$key]) {
                    $notes['iconchosen'][] = $key;
                }
                $config[$key] = $icon;
            }
        }
        return [$config, $notes];
    }

    /**
     * A colour as six or eight hexadecimal digits, or an empty string when the value is no colour.
     *
     * @param mixed $value Stored colour, for example "rgba(255, 0, 0, .5)".
     * @return string
     */
    public static function hex($value): string {
        $value = trim((string) $value);
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value) === 1) {
            return $value;
        }
        $pattern = '/^rgba?\(\s*([\d.]+)\s*,\s*([\d.]+)\s*,\s*([\d.]+)\s*(?:,\s*([\d.]+)\s*)?\)$/i';
        if (preg_match($pattern, $value, $found)) {
            $hex = sprintf('#%02x%02x%02x', min(255, (int) $found[1]), min(255, (int) $found[2]), min(255, (int) $found[3]));
            if (isset($found[4]) && $found[4] !== '' && (float) $found[4] < 1) {
                $hex .= sprintf('%02x', (int) round(min(1, (float) $found[4]) * 255));
            }
            return $hex;
        }
        return '';
    }

    /**
     * The Educa icon that stands for an icon name of the other theme; a star when none fits.
     *
     * @param mixed $value Stored icon, for example "flaticon-student-3".
     * @return string
     */
    public static function icon($value): string {
        $value = strtolower((string) $value);
        $offered = safe::icons();
        if (isset($offered[$value])) {
            return $value;
        }
        foreach (self::ICONWORDS as $icon => $pattern) {
            if (isset($offered[$icon]) && preg_match('/' . $pattern . '/', $value)) {
                return $icon;
            }
        }
        return isset($offered['star']) ? 'star' : (string) array_key_first($offered);
    }

    /**
     * The item field a stored key belongs to, for example "title" for "title3".
     *
     * @param string $key Stored key.
     * @param array $itemfields Item fields of the schema.
     * @return string|null
     */
    private static function item_field(string $key, array $itemfields): ?string {
        foreach (array_keys($itemfields) as $field) {
            if (preg_match('/^' . preg_quote((string) $field, '/') . '\d+$/', $key)) {
                return (string) $field;
            }
        }
        return null;
    }

    /**
     * How many filled settings Educa reads, and which ones it does not.
     *
     * @param array $config Converted settings.
     * @param array $schema Schema of the Educa block.
     * @return array [number of settings with a place, names of the settings without one]
     */
    private static function tally(array $config, array $schema): array {
        $known = array_merge(array_keys($schema['block'] ?? []), ['title', 'margin_top', 'margin_bottom', 'css_class']);
        if (!empty($schema['count'])) {
            $known[] = $schema['count'];
        }
        $matched = 0;
        $unmatched = [];
        foreach ($config as $key => $value) {
            $key = (string) $key;
            if ($value === '' || $value === null || $value === '0' || strpos($key, 'ccn_') === 0) {
                continue;
            }
            if (in_array($key, $known, true) || self::item_field($key, $schema['item'] ?? []) !== null) {
                $matched++;
            } else {
                $unmatched[] = $key;
            }
        }
        return [$matched, $unmatched];
    }

    /**
     * Where each file of the block goes: file id => file area of the Educa block, or null when no area fits.
     *
     * A file goes to the area of the same name, or to the only picture setting of its kind that the Educa block has.
     *
     * @param \stdClass $record Row of block_instances.
     * @param items_block $block An Educa block of the new kind.
     * @return array
     */
    private static function file_moves(\stdClass $record, items_block $block): array {
        global $DB;

        $context = \context_block::instance($record->id);
        $areas = $block->file_areas();
        $images = $block->image_fields();
        $ofitems = array_values(array_unique(array_column(array_filter($images, fn($field) => $field[2] > 0), 0)));
        $ofblock = array_values(array_unique(array_column(array_filter($images, fn($field) => $field[2] == 0), 0)));
        $moves = [];
        $storage = get_file_storage();
        $rows = $DB->get_records('files', ['contextid' => $context->id, 'component' => 'block_' . $record->blockname], 'id');
        foreach ($rows as $row) {
            if ($row->filename === '.') {
                continue;
            }
            $file = $storage->get_file_instance($row);
            $area = null;
            if (in_array($file->get_filearea(), $areas, true)) {
                $area = $file->get_filearea();
            } else if ($file->get_itemid() > 0 && count($ofitems) === 1) {
                $area = $ofitems[0];
            } else if ($file->get_itemid() == 0 && count($ofblock) === 1) {
                $area = $ofblock[0];
            }
            $moves[$file->get_id()] = $area;
        }
        return $moves;
    }

    /**
     * Changes one block: its kind, its settings, its region where Educa has no such region, and its files.
     *
     * @param \stdClass $record Row of block_instances.
     * @param string $name New block name.
     * @param array $config Converted settings.
     * @param array $moves File id => new file area or null.
     */
    private static function apply(\stdClass $record, string $name, array $config, array $moves): void {
        global $DB;

        $transaction = $DB->start_delegated_transaction();
        $storage = get_file_storage();
        $context = \context_block::instance($record->id);
        foreach ($moves as $fileid => $area) {
            $file = $storage->get_file_by_id($fileid);
            if (!$file || $area === null) {
                continue;
            }
            $new = ['component' => 'block_' . $name, 'filearea' => $area];
            $path = [$context->id, $new['component'], $area, $file->get_itemid(), $file->get_filepath(), $file->get_filename()];
            if (!$storage->file_exists(...$path)) {
                $storage->create_file_from_storedfile($new, $file);
            }
            $file->delete();
        }
        $update = (object) [
            'id' => $record->id,
            'blockname' => $name,
            'configdata' => base64_encode(serialize((object) $config)),
            'timemodified' => time(),
        ];
        if (!in_array($record->defaultregion, self::REGIONS, true)) {
            $update->defaultregion = 'side-pre';
        }
        $DB->update_record('block_instances', $update);
        foreach ($DB->get_records('block_positions', ['blockinstanceid' => $record->id]) as $position) {
            if (!in_array($position->region, self::REGIONS, true)) {
                $DB->set_field('block_positions', 'region', 'side-pre', ['id' => $position->id]);
            }
        }
        $transaction->allow_commit();
    }
}
