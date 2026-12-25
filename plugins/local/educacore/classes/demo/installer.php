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

namespace local_educacore\demo;

/**
 * Puts a demo home page on the front page of the site and takes it away again.
 *
 * Only the blocks it has added itself are ever removed. The settings it changes are remembered and put back.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class installer {
    /** @var string[] The pages: name => class. */
    public const PAGES = [
        'academy' => academy::class,
        'school' => school::class,
        'company' => company::class,
        'health' => health::class,
    ];

    /** @var string Region of the theme that takes the whole width. */
    private const REGION = 'fullwidth-top';

    /**
     * Name of the page that is there now, or an empty string.
     *
     * @return string
     */
    public static function current(): string {
        return (string) (self::state()['page'] ?? '');
    }

    /**
     * Adds the blocks of a page, in place of those of an earlier demo page.
     *
     * @param string $name Name of the page, a key of PAGES.
     * @param string $lang Language of the texts, en or bs.
     * @param bool $settings Whether the header and footer of the theme and the lists of the front page are set too.
     * @return int Number of blocks added.
     */
    public static function install(string $name, string $lang, bool $settings): int {
        global $DB;

        if (!isset(self::PAGES[$name])) {
            throw new \invalid_parameter_exception('There is no demo page "' . $name . '".');
        }
        self::remove();

        $categories = $DB->get_fieldset_sql(
            'SELECT id FROM {course_categories} WHERE visible = 1 AND parent = 0 AND coursecount > 0 ORDER BY sortorder'
        );
        $class = self::PAGES[$name];
        $page = new $class($lang, array_map('intval', $categories));
        $state = ['page' => $name, 'blocks' => [], 'settings' => []];
        foreach ($page->blocks() as $weight => [$block, $config]) {
            if (\core_component::get_component_directory('block_educa_' . $block) !== null) {
                $state['blocks'][] = self::add_block('educa_' . $block, $config, $weight);
            }
        }
        $new = [];
        if (get_config('core', 'enablemyhome') === '0') {
            // Moodle 5 comes with its front page switched off: nobody would see the blocks.
            $new['enablemyhome'] = ['', '1'];
        }
        if ($settings) {
            $new += ['frontpage' => ['', ''], 'frontpageloggedin' => ['', '']];
            foreach ($page->theme() as $setting => $value) {
                $new[$setting] = ['theme_educa', $value];
            }
        }
        foreach ($new as $setting => [$plugin, $value]) {
            $before = get_config($plugin === '' ? 'core' : $plugin, $setting);
            $state['settings'][] = [$plugin, $setting, $before === false ? null : $before];
            set_config($setting, $value, $plugin === '' ? null : $plugin);
        }
        set_config('demo', json_encode($state), 'local_educacore');
        if ($settings) {
            theme_reset_all_caches();
        }
        return count($state['blocks']);
    }

    /**
     * Removes the blocks of the demo page and puts the settings back.
     */
    public static function remove(): void {
        global $DB;

        $state = self::state();
        if (!$state) {
            return;
        }
        if ($state['blocks']) {
            foreach ($DB->get_records_list('block_instances', 'id', $state['blocks']) as $instance) {
                blocks_delete_instance($instance);
            }
        }
        foreach ($state['settings'] as [$plugin, $setting, $before]) {
            set_config($setting, $before, $plugin === '' ? null : $plugin);
        }
        unset_config('demo', 'local_educacore');
        if ($state['settings']) {
            theme_reset_all_caches();
        }
    }

    /**
     * What the installer has done: page, ids of the blocks and the settings as they were before.
     *
     * @return array Empty when there is no demo page.
     */
    private static function state(): array {
        $state = json_decode((string) get_config('local_educacore', 'demo'), true);
        return is_array($state) ? $state : [];
    }

    /**
     * Adds one block to the front page.
     *
     * @param string $name Block name.
     * @param array $config Its settings; pictures are given by the name of a file in the folder demo.
     * @param int $weight Its place.
     * @return int Id of the block.
     */
    private static function add_block(string $name, array $config, int $weight): int {
        global $DB;

        $record = (object) [
            'blockname' => $name,
            'parentcontextid' => \context_system::instance()->id,
            // The front page is a context below the system, where the block is placed.
            'showinsubcontexts' => 1,
            'requiredbytheme' => 0,
            'pagetypepattern' => 'site-index',
            'subpagepattern' => null,
            'defaultregion' => self::REGION,
            'defaultweight' => $weight,
            'configdata' => '',
            'timecreated' => time(),
            'timemodified' => time(),
        ];
        $record->id = $DB->insert_record('block_instances', $record);
        $context = \context_block::instance($record->id);
        $block = block_instance($name, $record);
        foreach ($block->image_fields() as [$area, $key, $itemid]) {
            if (isset($config[$key])) {
                self::add_picture($context, 'block_' . $name, $area, $itemid, $config[$key]);
                unset($config[$key]);
            }
        }
        $DB->set_field('block_instances', 'configdata', base64_encode(serialize((object) $config)), ['id' => $record->id]);
        return (int) $record->id;
    }

    /**
     * Stores a picture of the demo pages in a file area of a block.
     *
     * @param \context $context Context of the block.
     * @param string $component Component of the block.
     * @param string $area File area.
     * @param int $itemid Item number.
     * @param string $name File name.
     */
    private static function add_picture(\context $context, string $component, string $area, int $itemid, string $name): void {
        get_file_storage()->create_file_from_pathname([
            'contextid' => $context->id,
            'component' => $component,
            'filearea' => $area,
            'itemid' => $itemid,
            'filepath' => '/',
            'filename' => $name,
        ], __DIR__ . '/../../demo/' . $name);
    }
}
