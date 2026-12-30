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
 * Tests for records manager class.
 *
 * @package   tool_webanalytics
 * @author    Dmitrii Metelkin (dmitriim@catalyst-au.net)
 * @copyright 2021 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_webanalytics;

use PHPUnit\Framework\Attributes\CoversClass;
use tool_webanalytics\record;
use tool_webanalytics\records_manager;

// PHPUnit attributes are plain comments on PHP < 8.0, so the PHPCompatibility warning is safe to ignore.
// phpcs:disable PHPCompatibility.Attributes.NewAttributes

/**
 * Tests for record class.
 *
 * @copyright  2021 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(records_manager::class)]
final class records_manager_test extends \advanced_testcase {
    /**
     * A helper function for setting some test records to a config.
     */
    protected function set_test_records() {
        global $CFG;

        $CFG->tool_webanalytics_records = serialize([
            'test1' => (object) [
                'id' => 'test1',
                'name' => '',
                'enabled' => false,
                'type' => 'test 1',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
            'test2' => (object) [
                'id' => 'test2',
                'name' => '',
                'enabled' => true,
                'type' => 'test 2',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
            'test3' => (object) [
                'id' => 'test3',
                'name' => '',
                'enabled' => false,
                'type' => 'test 3',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
        ]);
    }

    /**
     * Test expected global config name.
     */
    public function test_config_name(): void {
        $this->assertSame('tool_webanalytics_records', records_manager::CONFIG_NAME);
    }

    /**
     * Test check that the manager is ready to serve records.
     */
    public function test_is_ready(): void {
        global $CFG;
        $this->resetAfterTest();

        unset($CFG->tool_webanalytics_records);
        $manager = new records_manager();
        $this->assertFalse($manager->is_ready());
        $this->assertFalse(isset($CFG->tool_webanalytics_records));

        $manager->save(new record((object) ['id' => 'test1', 'type' => 'test 1']));
        $this->assertTrue($manager->is_ready());
    }

    /**
     * Test can get all records.
     */
    public function test_get_all_records(): void {
        $this->resetAfterTest();

        $manager = new records_manager();
        $this->assertCount(0, $manager->get_all());

        $this->set_test_records();

        $manager = new records_manager();
        $this->assertCount(3, $manager->get_all());
    }

    /**
     * Test can get enabled records.
     */
    public function test_get_enabled(): void {
        $this->resetAfterTest();

        $manager = new records_manager();
        $this->assertCount(0, $manager->get_enabled());

        $this->set_test_records();
        $manager = new records_manager();
        $records = $manager->get_enabled();
        $this->assertCount(1, $records);
        $record = reset($records);
        $this->assertSame($record->get_property('id'), 'test2');
    }

    /**
     * Test we can retrieve specific record by id.
     */
    public function test_get(): void {
        $this->resetAfterTest();

        $manager = new records_manager();
        $this->assertNull($manager->get('test1'));
        $this->assertNull($manager->get('test2'));
        $this->assertNull($manager->get('test3'));

        $this->set_test_records();

        $manager = new records_manager();
        $this->assertSame($manager->get('test1')->get_property('id'), 'test1');
        $this->assertSame($manager->get('test2')->get_property('id'), 'test2');
        $this->assertSame($manager->get('test3')->get_property('id'), 'test3');
        $this->assertNull($manager->get('test4'));
    }

    /**
     * Test we can insert a new record.
     */
    public function test_insert_record(): void {
        global $CFG;

        $this->resetAfterTest();
        $manager = new records_manager();
        $this->assertCount(0, $manager->get_all());

        $record1 = new record((object)[
            'id' => 'test1',
            'enabled' => false,
            'type' => 'test 1',
        ]);

        $manager->save($record1);
        $this->assertCount(1, $manager->get_all());

        $record2 = new record((object)[
            'id' => 'test2',
            'enabled' => true,
            'type' => 'test 2',
            'settings' => [],
        ]);

        $manager->save($record2);
        $this->assertCount(2, $manager->get_all());

        $this->assertEquals([
            'test1' => (object) [
                'id' => 'test1',
                'name' => '',
                'enabled' => false,
                'type' => 'test 1',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],

            ],
            'test2' => (object) [
                'id' => 'test2',
                'name' => '',
                'enabled' => true,
                'type' => 'test 2',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
        ], (array) unserialize_object($CFG->tool_webanalytics_records));
    }

    /**
     * Test we can update record.
     */
    public function test_update_record(): void {
        global $CFG;

        $this->resetAfterTest();
        $this->set_test_records();

        $manager = new records_manager();
        $record = $manager->get('test2');
        $this->assertSame('', $record->get_property('name'));

        $newrecord = new record((object) [
            'id' => 'test2',
            'name' => 'Test 2',
            'enabled' => false,
            'type' => 'test 2 updated',
            'trackadmin' => 1,
            'cleanurl' => 1,
            'settings' => ['setting1' => 1],
        ]);
        $manager->save($newrecord);
        $this->assertSame('test2', $manager->get('test2')->get_property('id'));
        $this->assertSame('Test 2', $manager->get('test2')->get_property('name'));
        $this->assertSame(false, $manager->get('test2')->get_property('enabled'));
        $this->assertSame('test 2 updated', $manager->get('test2')->get_property('type'));
        $this->assertSame(1, $manager->get('test2')->get_property('trackadmin'));
        $this->assertSame(1, $manager->get('test2')->get_property('cleanurl'));
        $this->assertSame(['setting1' => 1], $manager->get('test2')->get_property('settings'));

        $this->assertEquals([
            'test1' => (object) [
                'id' => 'test1',
                'name' => '',
                'enabled' => false,
                'type' => 'test 1',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
            'test2' => (object) [
                'id' => 'test2',
                'name' => 'Test 2',
                'enabled' => false,
                'type' => 'test 2 updated',
                'trackadmin' => 1,
                'cleanurl' => 1,
                'settings' => ['setting1' => 1],
            ],
            'test3' => (object) [
                'id' => 'test3',
                'name' => '',
                'enabled' => false,
                'type' => 'test 3',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
        ], (array) unserialize_object($CFG->tool_webanalytics_records));
    }

    /**
     * Test we can delete record.
     */
    public function test_delete_record(): void {
        global $CFG;

        $this->resetAfterTest();
        $this->set_test_records();

        $manager = new records_manager();
        $manager->delete('test1');

        $this->assertEquals([
            'test2' => (object) [
                'id' => 'test2',
                'name' => '',
                'enabled' => true,
                'type' => 'test 2',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
            'test3' => (object) [
                'id' => 'test3',
                'name' => '',
                'enabled' => false,
                'type' => 'test 3',
                'trackadmin' => 0,
                'cleanurl' => 0,
                'settings' => [],
            ],
        ], (array) unserialize_object($CFG->tool_webanalytics_records));
    }

    /**
     * Test create, update and delete each trigger an event.
     */
    public function test_events(): void {
        $this->resetAfterTest();
        $sink = $this->redirectEvents();

        $manager = new records_manager();
        $id = $manager->save(new record((object) ['name' => 'A', 'enabled' => 1, 'type' => 'matomo']));
        $manager->save(new record((object) ['id' => $id, 'name' => 'A', 'enabled' => 0, 'type' => 'matomo']));
        $manager->delete($id);

        $events = $sink->get_events();
        $this->assertCount(3, $events);
        $this->assertInstanceOf(\tool_webanalytics\event\record_created::class, $events[0]);
        $this->assertInstanceOf(\tool_webanalytics\event\record_updated::class, $events[1]);
        $this->assertInstanceOf(\tool_webanalytics\event\record_deleted::class, $events[2]);
        $this->assertSame($id, $events[1]->other['recordid']);
        $this->assertSame(0, $events[1]->other['enabled']);
    }
}
