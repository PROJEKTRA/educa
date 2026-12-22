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
 * Course categories list block.
 *
 * @package    block_educa_course_list
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Course categories list block, described by a schema.
 *
 * @package    block_educa_course_list
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_course_list extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 0,
            'block' => [
                'title' => ['type' => 'text'],
                'child_categories' => ['type' => 'select', 'options' => $this->yesno_options(), 'default' => '1'],
            ],
        ];
    }

    /**
     * Data for the template: the categories the viewer may see, with their sub-categories on request.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        $withchildren = ($this->config->child_categories ?? '1') === '1';
        $data['categories'] = [];
        $categories = \core_course_category::top()->get_children();
        $subcategories = $withchildren ? $this->visible_children(array_keys($categories)) : [];
        foreach ($categories as $id => $category) {
            $item = $this->category_item($category);
            if ($withchildren) {
                $children = array_map([$this, 'category_item'], $subcategories[$id] ?? []);
                $item['children'] = $children;
                $item['haschildren'] = !empty($children);
            }
            $data['categories'][] = $item;
        }
        $data['hascategories'] = !empty($data['categories']);
        return $data;
    }

    /**
     * The sub-categories the viewer may see, of all the given categories at once.
     *
     * get_children() of each category would cost a query per category on every page view.
     *
     * @param array $parentids Ids of the parent categories.
     * @return array Parent id => categories in their sort order.
     */
    private function visible_children(array $parentids): array {
        global $DB;

        if (!$parentids) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal($parentids, SQL_PARAMS_NAMED);
        $ids = array_keys($DB->get_records_select('course_categories', "parent $insql", $params, 'sortorder ASC', 'id'));
        $children = [];
        foreach ($ids ? \core_course_category::get_many($ids) : [] as $category) {
            if ($category && $category->is_uservisible()) {
                $children[$category->parent][] = $category;
            }
        }
        return $children;
    }

    /**
     * Name, address and number of courses of a category.
     *
     * @param \core_course_category $category Category.
     * @return array
     */
    protected function category_item(\core_course_category $category): array {
        return [
            'name' => $category->get_formatted_name(),
            'url' => (new \moodle_url('/course/index.php', ['categoryid' => $category->id]))->out(false),
            'count' => $category->get_courses_count(['recursive' => true]),
        ];
    }
}
