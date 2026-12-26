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

namespace local_projektra_formbuilder;

/**
 * Tests of the definition parser and the validation of submitted values.
 *
 * @package    local_projektra_formbuilder
 * @copyright  2026 PROJEKTRA
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_projektra_formbuilder\definition
 */
final class definition_test extends \advanced_testcase {
    /**
     * Valid lines become fields; unknown types, empty names, duplicates and selects without options are skipped.
     */
    public function test_parse_keeps_only_valid_lines(): void {
        $text = "text|name|Your name|1\nbogus|x|Bad type|0\nemail||No name|0\ntext|name|Duplicate|0\n"
            . "select|topic|Topic|0|\nselect|kind|Kind|1|a, b\ncheckbox|agree|I agree|1";
        $fields = definition::parse($text);
        $this->assertSame(['name', 'kind', 'agree'], array_column($fields, 'name'));
        $this->assertSame(['a', 'b'], $fields[1]['options']);
        $this->assertTrue($fields[0]['required']);
    }

    /**
     * Names that differ only after the thirtieth character are one field, not two with the same name.
     */
    public function test_long_names_do_not_collide(): void {
        $long = str_repeat('a', 30);
        $fields = definition::parse("text|{$long}x|First|0\ntext|{$long}y|Second|0");
        $this->assertCount(1, $fields);
        $this->assertSame($long, $fields[0]['name']);
    }

    /**
     * Labels are made safe.
     */
    public function test_labels_are_cleaned(): void {
        $fields = definition::parse('text|name|Hello<script>x</script>|0');
        $this->assertStringNotContainsString('<script', $fields[0]['label']);
    }

    /**
     * Required fields, e-mail addresses and select options are checked.
     */
    public function test_validate(): void {
        $fields = definition::parse("text|name|Name|1\nemail|mail|Mail|0\nselect|kind|Kind|0|a,b\ncheckbox|agree|Agree|1");
        [$values, $errors] = definition::validate($fields, [
            'name' => '',
            'mail' => 'not-an-address',
            'kind' => 'c',
            'agree' => '0',
        ]);
        $this->assertArrayHasKey('name', $errors);
        $this->assertSame('invalidemail', $errors['mail']);
        $this->assertArrayHasKey('agree', $errors);
        $this->assertSame('', $values['kind']);

        [$values, $errors] = definition::validate($fields, [
            'name' => 'Ann<script>x</script>',
            'mail' => 'ann@example.com',
            'kind' => 'b',
            'agree' => '1',
        ]);
        $this->assertSame([], $errors);
        $this->assertStringNotContainsString('<script', $values['name']);
        $this->assertSame('b', $values['kind']);
    }

    /**
     * A value that is not a string, such as an array, counts as empty.
     */
    public function test_array_value_is_empty(): void {
        $fields = definition::parse('text|name|Name|1');
        [, $errors] = definition::validate($fields, ['name' => ['x']]);
        $this->assertArrayHasKey('name', $errors);
    }

    /**
     * A wrong address in a required field is called wrong, not missing.
     */
    public function test_wrong_address_in_a_required_field(): void {
        $fields = definition::parse('email|mail|Mail|1');
        [, $errors] = definition::validate($fields, ['mail' => 'ana@firma']);
        $this->assertSame(['mail' => 'invalidemail'], $errors);
        [, $errors] = definition::validate($fields, ['mail' => '']);
        $this->assertSame(['mail' => 'required'], $errors);
    }
}
