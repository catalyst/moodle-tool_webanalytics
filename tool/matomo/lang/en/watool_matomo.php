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
 * Lang strings
 *
 * @package   watool_matomo
 * @author    Dmitrii Metelkin (dmitriim@catalyst-au.net)
 * @copyright 2018 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

$string['disablecookies'] = 'Disable cookies';
$string['disablecookies_help'] = 'If enabled, the Matomo tracker does not set any first-party cookie (_paq.push([\'disableCookies\'])). Visits are still counted, but returning visitors are recognised less accurately. In many jurisdictions cookieless tracking can be used without a consent banner, depending on the rest of the Matomo configuration.';
$string['error:siteid'] = 'You must provide Site ID';
$string['error:siteurl'] = 'You must provide site URL';
$string['error:siteurlhttps'] = 'Please provide URL without http(s)';
$string['error:siteurlinvalid'] = 'You must provide valid site URL';
$string['error:siteurltrailingslash'] = 'Please provide URL without a trailing slash';
$string['imagetrack'] = 'Image Tracking';
$string['imagetrack_help'] = 'Enable Image Tracking for Moodle for browsers with JavaScript disabled';
$string['piwikjsurl'] = 'Alternative piwik.js URL';
$string['piwikjsurl_help'] = 'Enter alternative piwik.js URL (optional) without http(s), piwik.js or a trailing slash, used when you host your own version of piwik.js';
$string['pluginname'] = 'Matomo Analytics (formerly Piwik)';
$string['privacy:metadata:watool_matomo'] = 'The Matomo tracking code in every page sends visitor activity from the browser to the Matomo server.';
$string['privacy:metadata:watool_matomo:ipaddress'] = 'The IP address of the visitor is sent to the Matomo server when a page is viewed.';
$string['privacy:metadata:watool_matomo:pageurl'] = 'The URL of each page viewed is sent to the Matomo server to record page views.';
$string['privacy:metadata:watool_matomo:userid'] = 'The user id is sent from Moodle to personalise user activity, when the User ID field is set to id.';
$string['privacy:metadata:watool_matomo:username'] = 'The username is sent from Moodle to personalise user activity, when the User ID field is set to username.';
$string['scriptendpoint'] = 'Alternative script endpoint filename';
$string['scriptendpoint_help'] = 'Enter alternative script endpoint filename (optional), such as piwik.js or matomo.js. If left blank, piwik.js is used.';
$string['siteid'] = 'Matomo Site ID';
$string['siteid_help'] = 'Enter your Matomo Site ID';
$string['siteurl'] = 'Analytics URL';
$string['siteurl_help'] = 'Enter your Matomo URL without http(s) or a trailing slash';
$string['trackerendpoint'] = 'Alternative tracker endpoint filename';
$string['trackerendpoint_help'] = 'Enter alternative tracker endpoint filename (optional), such as piwik.php or matomo.php. If left blank, piwik.php is used.';
$string['urloverridesdesc'] = 'Override the default Matomo URLs and endpoint filenames. Leave these blank to use the defaults.';
$string['urloverridesheader'] = 'URL overrides';
$string['usefield'] = 'User ID field';
$string['usefield_help'] = 'Select a user field to be used as User ID when sending for tracking';
$string['userid'] = 'Track User ID';
$string['userid_help'] = 'If enabled userId parameter will be sent for tracking';
