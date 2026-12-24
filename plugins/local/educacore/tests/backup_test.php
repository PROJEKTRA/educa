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

namespace local_educacore;

/**
 * Backup, restore and course copy keep the pictures and files of the blocks.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class backup_test extends \advanced_testcase {
    /**
     * Without its own tasks a block is backed up without any file.
     */
    public function test_every_block_with_files_has_backup_tasks(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once($CFG->libdir . '/blocklib.php');

        $checked = 0;
        foreach (array_keys(\core_component::get_plugin_list('block')) as $name) {
            if (strpos($name, 'educa_') !== 0) {
                continue;
            }
            $block = block_instance($name);
            if (!$block instanceof block\base) {
                continue;
            }
            // Files must travel with the block, and ids must be emptied on another site.
            $ids = $block instanceof block\items_block && $block->id_fields();
            if (!$block->file_areas() && !$ids) {
                continue;
            }
            $folder = \core_component::get_component_directory('block_' . $name);
            $serves = $block->file_areas() ? file_get_contents("{$folder}/lib.php") : '';
            foreach ($block->file_areas() as $area) {
                // Moodle asks this function for every picture; an area it does not name is not shown.
                $this->assertStringContainsString("function block_{$name}_pluginfile(", $serves);
                $this->assertStringContainsString("'{$area}'", $serves, $name);
            }
            $folder .= '/backup/moodle2';
            $this->assertFileExists("{$folder}/backup_{$name}_block_task.class.php");
            $this->assertFileExists("{$folder}/restore_{$name}_block_task.class.php");
            $checked++;
        }
        $this->assertGreaterThan(70, $checked);
    }

    /**
     * A course with blocks is backed up and restored into a new one.
     */
    public function test_files_survive_backup_and_restore(): void {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $coursecontext = \context_course::instance($course->id);
        $files = [
            'educa_hero_1' => ['image', 0],
            'educa_slider_1' => ['file_slide', 2],
            'educa_accordion' => ['content', 3],
        ];
        $storage = get_file_storage();
        foreach ($files as $name => [$area, $itemid]) {
            $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => $coursecontext->id]);
            $storage->create_file_from_string([
                'contextid' => \context_block::instance($record->id)->id,
                'component' => 'block_' . $name,
                'filearea' => $area,
                'itemid' => $itemid,
                'filepath' => '/',
                'filename' => 'sample.png',
            ], 'picture');
        }

        $target = $this->copy_course($course);

        $targetcontext = \context_course::instance($target);
        foreach ($files as $name => [$area, $itemid]) {
            $params = ['blockname' => $name, 'parentcontextid' => $targetcontext->id];
            $record = $DB->get_record('block_instances', $params, '*', MUST_EXIST);
            $context = \context_block::instance($record->id);
            $this->assertTrue($storage->file_exists($context->id, 'block_' . $name, $area, $itemid, '/', 'sample.png'), $name);
        }
    }

    /**
     * Blocks with equal settings and different pictures are two blocks, also after a restore.
     */
    public function test_blocks_that_differ_in_pictures_are_both_restored(): void {
        global $CFG, $DB, $USER;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $coursecontext = \context_course::instance($course->id);
        $page = new \moodle_page();
        $page->set_url('/');
        $page->set_course($course);
        foreach (['first picture', 'second picture'] as $content) {
            $record = $this->getDataGenerator()->create_block('educa_hero_1', ['parentcontextid' => $coursecontext->id]);
            $draft = file_get_unused_draft_itemid();
            get_file_storage()->create_file_from_string([
                'contextid' => \context_user::instance($USER->id)->id,
                'component' => 'user',
                'filearea' => 'draft',
                'itemid' => $draft,
                'filepath' => '/',
                'filename' => 'sample.png',
            ], $content);
            block_instance('educa_hero_1', $record, $page)->instance_config_save((object) ['title' => 'Same', 'image' => $draft]);
        }

        $target = $this->copy_course($course);
        $params = ['blockname' => 'educa_hero_1', 'parentcontextid' => \context_course::instance($target)->id];
        $this->assertSame(2, $DB->count_records('block_instances', $params));
    }

    /**
     * Chosen people and courses stay on the same site and are emptied on another one.
     */
    public function test_choices_are_emptied_only_on_another_site(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $coursecontext = \context_course::instance($course->id);
        $choices = [
            'educa_course_instructor' => 'user',
            'educa_course_grid' => 'courses',
            'educa_form' => 'form',
            'educa_event_list' => 'chosen_events',
            'educa_blog_recent' => 'chosen_posts',
        ];
        foreach ($choices as $name => $field) {
            $record = $this->getDataGenerator()->create_block($name, ['parentcontextid' => $coursecontext->id]);
            $config = (object) ['title' => 'Kept', $field => in_array($field, ['user', 'form']) ? 2 : [$course->id]];
            $DB->set_field('block_instances', 'configdata', base64_encode(serialize($config)), ['id' => $record->id]);
        }

        foreach (['' => true, 'another-site' => false] as $identifier => $kept) {
            $target = $this->copy_course($course, $identifier);
            foreach ($choices as $name => $field) {
                $params = ['blockname' => $name, 'parentcontextid' => \context_course::instance($target)->id];
                $record = $DB->get_record('block_instances', $params, '*', MUST_EXIST);
                $config = unserialize_object(base64_decode($record->configdata));
                $this->assertSame('Kept', $config->title, $name);
                $this->assertSame($kept, isset($config->$field), "{$name} {$identifier}");
            }
        }
    }

    /**
     * The same backup of another site restored twice into a course adds each block once.
     */
    public function test_a_second_restore_from_another_site_adds_nothing(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();

        $course = $this->getDataGenerator()->create_course();
        $coursecontext = \context_course::instance($course->id);
        // Two blocks that differ only in the chosen person: after a restore elsewhere both must still be there.
        foreach ([2, 3] as $userid) {
            $record = $this->getDataGenerator()->create_block('educa_course_instructor', [
                'parentcontextid' => $coursecontext->id,
            ]);
            $config = base64_encode(serialize((object) ['title' => 'Same', 'user' => $userid]));
            $DB->set_field('block_instances', 'configdata', $config, ['id' => $record->id]);
        }

        $target = $this->copy_course($course, 'another-site');
        $this->copy_course($course, 'another-site', $target);

        $params = ['blockname' => 'educa_course_instructor', 'parentcontextid' => \context_course::instance($target)->id];
        $this->assertSame(2, $DB->count_records('block_instances', $params));
    }

    /**
     * Backs a course up and restores it into a new one.
     *
     * @param \stdClass $course The course.
     * @param string $identifier Site identifier to take on while restoring, to restore as another site.
     * @param int $into Course to add to, instead of a new one.
     * @return int Id of the course restored into.
     */
    private function copy_course(\stdClass $course, string $identifier = '', int $into = 0): int {
        global $CFG, $USER;
        require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
        require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

        $backup = new \backup_controller(
            \backup::TYPE_1COURSE,
            $course->id,
            \backup::FORMAT_MOODLE,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id
        );
        $backup->execute_plan();
        $archive = $backup->get_results()['backup_destination'];
        $backup->destroy();
        $folder = 'educa_backup_' . random_string(8);
        $own = get_site_identifier();
        if ($identifier !== '') {
            set_config('siteidentifier', $identifier);
        }
        $archive->extract_to_pathname(get_file_packer('application/vnd.moodle.backup'), make_backup_temp_directory($folder));

        $target = $into ?: \restore_dbops::create_new_course('Restored', $folder, $course->category);
        $restore = new \restore_controller(
            $folder,
            $target,
            \backup::INTERACTIVE_NO,
            \backup::MODE_GENERAL,
            $USER->id,
            $into ? \backup::TARGET_EXISTING_ADDING : \backup::TARGET_NEW_COURSE
        );
        $restore->execute_precheck();
        $restore->execute_plan();
        $restore->destroy();
        set_config('siteidentifier', $own);

        return $target;
    }
}
