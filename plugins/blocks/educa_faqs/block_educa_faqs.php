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
 * FAQs block.
 *
 * @package    block_educa_faqs
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * FAQs block, described by a schema.
 *
 * @package    block_educa_faqs
 * @copyright  2026 PROJEKTRA; based on the Edumy 4.0.4 block by Cocoon
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_educa_faqs extends \local_educacore\block\items_block {
    /**
     * Fields of the block and of its items.
     *
     * @return array
     */
    public function schema(): array {
        return [
            'max' => 10,
            'count' => 'slidesnumber',
            'defaultcount' => 4,
            'block' => [
                'title' => ['type' => 'text'],
                'open_items' => ['type' => 'select', 'options' => [
                    '' => get_string('open_none', 'block_educa_faqs'),
                    'first' => get_string('open_first', 'block_educa_faqs'),
                    'all' => get_string('open_all', 'block_educa_faqs'),
                ]],
                'color_bg' => ['type' => 'colour'],
                'color_title' => ['type' => 'colour'],
                'color_panel_bg' => ['type' => 'colour'],
                'color_panel_title' => ['type' => 'colour'],
                'color_panel_subtitle' => ['type' => 'colour'],
                'color_panel_body' => ['type' => 'colour'],
            ],
            'item' => [
                'faq_title' => ['type' => 'text'],
                'faq_subtitle' => ['type' => 'text'],
                'faq_html' => ['type' => 'editor'],
            ],
        ];
    }

    /**
     * Data for the template: marks the questions that are open when the page loads.
     *
     * @return array
     */
    protected function template_data(): array {
        $data = parent::template_data();
        if (empty((array) $this->config)) {
            // A block that was never set up has no questions: visitors would read numbered placeholders.
            $data['items'] = [];
            $data['hasitems'] = false;
        }
        foreach ($data['items'] as $index => $item) {
            $first = $data['open_items'] === 'first' && $index === 0;
            $data['items'][$index]['isopen'] = $first || $data['open_items'] === 'all';
        }
        // The questions and answers as structured data, for search engines and AI tools.
        $questions = [];
        foreach ($data['items'] as $item) {
            $question = $this->plain_text((string) ($item['faq_title'] ?? ''));
            $answer = $this->plain_text((string) ($item['faq_html'] ?? ''));
            if ($question !== '' && $answer !== '') {
                $accepted = ['@type' => 'Answer', 'text' => $answer];
                $questions[] = ['@type' => 'Question', 'name' => $question, 'acceptedAnswer' => $accepted];
            }
        }
        $data['structureddata'] = $this->structured_data($questions ? [['@type' => 'FAQPage', 'mainEntity' => $questions]] : []);
        return $data;
    }
}
