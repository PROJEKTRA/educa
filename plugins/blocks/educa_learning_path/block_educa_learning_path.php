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
 * Learning path block.
 *
 * @package    block_educa_learning_path
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Courses in the order in which they are taken, with the progress of the person who looks at them.
 *
 * @package    block_educa_learning_path
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_learning_path extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 10,
            'count' => 'items',
            'defaultcount' => 3,
            'block' => [
                'title' => ['type' => 'text'],
                'subtitle' => ['type' => 'text'],
                'show_progress' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_subtitle' => ['type' => 'colour'],
            ],
            'item' => [
                'course' => ['type' => 'course'],
                'title' => ['type' => 'text'],
                'body' => ['type' => 'textarea'],
            ],
        ];
    }

    /**
     * Adds the steps with the progress of the current user.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $courses = array_filter(array_column($data['items'], 'course'));
        $progress = [];
        if (($this->config->show_progress ?? '1') === '1') {
            $progress = self::course_progress(array_column($courses, 'id'));
        }
        $data['steps'] = [];
        foreach ($data['items'] as $item) {
            $name = $item['course']['name'] ?? '';
            if ($item['title'] === '' && $name === '') {
                continue;
            }
            $percent = $progress[$item['course']['id'] ?? 0] ?? 0;
            $data['steps'][] = [
                'number' => count($data['steps']) + 1,
                'heading' => $item['title'] === '' ? $name : $item['title'],
                // With a heading of its own the step names the course below it.
                'coursename' => $item['title'] === '' ? '' : $name,
                'url' => $item['course']['url'] ?? '',
                'body' => $item['body'],
                'done' => $percent === 100,
                'percent' => $percent > 0 && $percent < 100 ? $percent : '',
            ];
        }
        $data['hassteps'] = !empty($data['steps']);
        return $data;
    }
}
