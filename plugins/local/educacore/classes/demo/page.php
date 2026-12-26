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
 * A demo home page: its blocks, texts and pictures, and the settings of the theme that go with it.
 *
 * @package    local_educacore
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class page {
    /** @var string Language of the texts, en or bs. */
    protected string $lang;

    /** @var int[] Ids of categories of the site, for the blocks that show categories. */
    protected array $categories;

    /**
     * Prepares the page in one language.
     *
     * @param string $lang Language code; every language but Bosnian gets the English texts.
     * @param int[] $categories Ids of categories of the site.
     */
    final public function __construct(string $lang, array $categories = []) {
        $this->lang = $lang === 'bs' ? 'bs' : 'en';
        $this->categories = array_values($categories);
    }

    /**
     * The blocks in their order.
     *
     * A picture is given by the name of a file in the folder demo.
     *
     * @return array List of [block name without its prefix, settings].
     */
    abstract public function blocks(): array;

    /**
     * Settings of the Educa theme that go with the page.
     *
     * @return array Setting name => value.
     */
    abstract public function theme(): array;

    /**
     * The text in the language of the page.
     *
     * @param string $en English text.
     * @param string $bs Bosnian text.
     * @return string
     */
    protected function t(string $en, string $bs): string {
        return $this->lang === 'bs' ? $bs : $en;
    }

    /**
     * Address of a page of this site.
     *
     * @param string $path Path from the root of the site.
     * @return string
     */
    protected function url(string $path): string {
        return (new \moodle_url($path))->out(false);
    }

    /**
     * Settings of the items of a block, numbered as the blocks store them. An empty value is a field without a setting.
     *
     * @param array $fields Field names.
     * @param array $rows A list of values for each item, in the order of the fields.
     * @return array For example title1, body1, title2 and body2.
     */
    protected function items(array $fields, array $rows): array {
        $settings = [];
        foreach (array_values($rows) as $i => $row) {
            foreach (array_combine($fields, $row) as $field => $value) {
                if ($value !== '') {
                    $settings[$field . ($i + 1)] = $value;
                }
            }
        }
        return $settings;
    }

    /**
     * Block with the categories of the site, or nothing when the site has none.
     *
     * @param string $block Block name without its prefix.
     * @param array $settings Texts of the block.
     * @param string[] $icons Icons in their order.
     * @return array List with no or one block.
     */
    protected function category_block(string $block, array $settings, array $icons): array {
        $rows = [];
        foreach (array_slice($this->categories, 0, count($icons)) as $i => $id) {
            $rows[] = [$id, $icons[$i]];
        }
        return $rows ? [[$block, $settings + ['items' => count($rows)] + $this->items(['category', 'icon'], $rows)]] : [];
    }
}
