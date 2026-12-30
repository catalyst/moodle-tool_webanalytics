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
 * Tests for record class.
 *
 * @package   tool_webanalytics
 * @author    Dmitrii Metelkin (dmitriim@catalyst-au.net)
 * @copyright 2018 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_webanalytics;

use PHPUnit\Framework\Attributes\CoversClass;
use tool_webanalytics\record;

// PHPUnit attributes are plain comments on PHP < 8.0, so the PHPCompatibility warning is safe to ignore.
// phpcs:disable PHPCompatibility.Attributes.NewAttributes

/**
 * Tests for record class.
 *
 * @copyright  2020 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(record::class)]
final class record_test extends \advanced_testcase {
    /**
     * Test data
     *
     * @var object
     */
    protected $data;

    /**
     * Test record.
     * @var \tool_webanalytics\record
     */
    protected $record;

    /**
     * Initial set up.
     */
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->data = new \stdClass();
        $this->record = new record($this->data);
    }

    /**
     * Teardown unit tests.
     */
    public function tearDown(): void {
        $this->data = null;
        $this->record = null;
        parent::tearDown();
    }

    /**
     * Test implements required interface.
     */
    public function test_implements_required_interface(): void {
        $this->assertInstanceOf('tool_webanalytics\record_interface', $this->record);
    }

    /**
     * Data provider for test_has_correct_default_values.
     *
     * @return array
     */
    public static function default_values_data_provider(): array {
        return [
            ['id', null],
            ['enabled', 0],
            ['name', ''],
            ['type', null],
            ['trackadmin', 0],
            ['cleanurl', 0],
            ['settings', []],
        ];
    }

    /**
     * Test correct default data.
     *
     * Iterates the provider cases directly so they run on PHPUnit 9.6 (Moodle 4.x) as well.
     */
    public function test_has_correct_default_values(): void {
        foreach (self::default_values_data_provider() as $index => [$name, $value]) {
            $this->assertEquals($value, $this->record->get_property($name), 'Case ' . $index . ' (' . $name . ')');
        }
    }

    /**
     * Test can return  values.
     */
    public function test_can_get_values(): void {
        $this->data->id = 2;
        $this->data->enabled = 1;
        $this->data->name = "Test name";
        $this->data->type = 'Test type';
        $this->data->trackadmin = 1;
        $this->data->cleanurl = 1;
        $this->data->settings = [
            'test' => 'test',
            'record' => 'record',
        ];

        $this->record = new record($this->data);

        foreach ($this->data as $name => $value) {
            $this->assertEquals($value, $this->record->get_property($name));
        }
    }

    /**
     * Test throw coding exception if request invalid property.
     */
    public function test_throw_exception_on_incorrect_property(): void {
        $this->expectException('coding_exception');
        $this->expectExceptionMessage('Requested invalid property.');
        $this->record->get_property('test random property');
    }

    /**
     * Test we can check status.
     */
    public function test_is_enabled(): void {
        $this->assertFalse($this->record->is_enabled());

        $this->data->enabled = 'not empty';
        $this->record = new record($this->data);
        $this->assertTrue($this->record->is_enabled());

        $this->data->enabled = 1;
        $this->record = new record($this->data);
        $this->assertTrue($this->record->is_enabled());

        $this->data->enabled = [1];
        $this->record = new record($this->data);
        $this->assertTrue($this->record->is_enabled());
    }

    /**
     * Test we can export empty record as required.
     */
    public function test_export_empty_record(): void {
        $expected = new \stdClass();
        $expected->id = null;
        $expected->enabled = 0;
        $expected->name = '';
        $expected->type = '';
        $expected->trackadmin = 0;
        $expected->cleanurl = 0;
        $expected->settings = [];

        $this->assertEquals($expected, $this->record->export());
    }

    /**
     * Test we can export not empty record as required.
     */
    public function test_export_not_empty_record(): void {
        $expected = new \stdClass();
        $expected->id = 1;
        $expected->enabled = 1;
        $expected->name = 'Test';
        $expected->type = 'Type';
        $expected->trackadmin = 1;
        $expected->cleanurl = 1;
        $expected->settings = [1, 2, 3, 4];

        $this->record = new record($expected);

        $this->assertEquals($expected, $this->record->export());
    }

    /**
     * Data provider for not array settings.
     *
     * @return array
     */
    public static function not_array_settings_data_provider(): array {
        return [
            ['string'],
            [new \stdClass()],
            [1],
            ['1'],
            [true],
            [null],
        ];
    }

    /**
     * Test that return empty array of invalid settings set.
     *
     * Iterates the provider cases directly so they run on PHPUnit 9.6 (Moodle 4.x) as well.
     */
    public function test_return_empty_settings_if_they_are_not_array(): void {
        foreach (self::not_array_settings_data_provider() as $index => [$settings]) {
            $this->data->settings = $settings;
            $this->record = new record($this->data);

            $this->assertEquals([], $this->record->get_property('settings'), 'Case ' . $index);
        }
    }

    /**
     * Test that return empty array of invalid settings set.
     *
     * Iterates the provider cases directly so they run on PHPUnit 9.6 (Moodle 4.x) as well.
     */
    public function test_export_empty_settings_if_they_are_not_array(): void {
        foreach (self::not_array_settings_data_provider() as $index => [$settings]) {
            $this->data->settings = $settings;

            $expected = new \stdClass();
            $expected->id = null;
            $expected->enabled = 0;
            $expected->name = '';
            $expected->type = '';
            $expected->trackadmin = 0;
            $expected->cleanurl = 0;
            $expected->settings = [];

            $this->record = new record($this->data);
            $this->assertEquals($expected, $this->record->export(), 'Case ' . $index);
        }
    }
}
