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
 * Delete
 *
 * @package   tool_webanalytics
 * @author    Dmitrii Metelkin (dmitriim@catalyst-au.net)
 * @copyright 2018 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use tool_webanalytics\records_manager;

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->libdir . '/formslib.php');

admin_externalpage_setup('tool_webanalytics_manage');

$action = 'delete';
$id = required_param('id', PARAM_ALPHANUM);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

$manageurl = new moodle_url('/admin/tool/webanalytics/manage.php');

$manager = new records_manager();

if (empty($manager->get($id))) {
    throw new moodle_exception('not_found', 'tool_webanalytics', $manageurl);
}

if (!$confirm) {
    $confirmstring = get_string($action . '_confirm', 'tool_webanalytics', [
        'name' => s($manager->get($id)->get_property('name')),
        'id' => $id,
    ]);
    $cinfirmoptions = ['action' => $action, 'id' => $id, 'confirm' => 1];
    $deleteurl = new moodle_url('/admin/tool/webanalytics/delete.php', $cinfirmoptions);

    $PAGE->navbar->add(get_string($action . '_breadcrumb', 'tool_webanalytics'));

    echo $OUTPUT->header();
    echo $OUTPUT->heading(get_string($action . '_heading', 'tool_webanalytics'));
    echo $OUTPUT->confirm($confirmstring, $deleteurl, $manageurl);
    echo $OUTPUT->footer();
} else {
    require_sesskey();
    $manager->delete($id);
    redirect($manageurl);
}
