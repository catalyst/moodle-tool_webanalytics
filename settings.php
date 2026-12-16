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
 * Settings
 *
 * @package   tool_webanalytics
 * @author    Dmitrii Metelkin (dmitriim@catalyst-au.net)
 * @copyright 2018 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if (is_siteadmin()) {
    $ADMIN->add('tools', new admin_category('tool_webanalytics_category', get_string('pluginname', 'tool_webanalytics')));

    $ADMIN->add('tool_webanalytics_category', new admin_externalpage(
        'tool_webanalytics_manage',
        get_string('manage', 'tool_webanalytics'),
        new moodle_url('/admin/tool/webanalytics/manage.php')
    ));

    // List every configured tracker so they can be found and opened from the admin tree and search.
    $manager = new \tool_webanalytics\records_manager();
    foreach ($manager->get_all() as $record) {
        $id = $record->get_property('id');
        $name = $record->get_property('name');
        if ($name === '' || $name === null) {
            $name = $record->get_property('type');
        }
        $title = s($name);
        if (!$record->is_enabled()) {
            $title .= ' ' . get_string('disabledsuffix', 'tool_webanalytics');
        }

        $ADMIN->add('tool_webanalytics_category', new admin_externalpage(
            'tool_webanalytics_record_' . $id,
            $title,
            new moodle_url('/admin/tool/webanalytics/edit.php', ['edit' => $id, 'type' => $record->get_property('type')])
        ));
    }
}
