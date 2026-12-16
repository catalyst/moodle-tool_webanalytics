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
 * Web analytics tool interface.
 *
 * @package   watool_matomo
 * @author    Dmitrii Metelkin (dmitriim@catalyst-au.net)
 * @copyright 2018 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace watool_matomo\tool;

use tool_webanalytics\tool\tool_base;

/**
 * Web analytics tool.
 *
 * @copyright  2020 Catalyst IT
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tool extends tool_base {
    /** Default Matomo tracker endpoint. */
    public const TRACKER_ENDPOINT = 'piwik.php';

    /** Default Matomo script endpoint. */
    public const SCRIPT_ENDPOINT = 'piwik.js';

    /**
     * Get tracking code to insert.
     *
     * @return string
     */
    public function get_tracking_code(): string {
        global $OUTPUT, $USER;

        $settings = $this->record->get_property('settings');

        $template = new \stdClass();
        $template->siteid = $settings['siteid'];
        $template->siteurl = $settings['siteurl'];
        $custompiwikjs = (isset($settings['piwikjsurl']) && !empty($settings['piwikjsurl']));
        $template->piwikjsurl = $custompiwikjs ? $settings['piwikjsurl'] : $settings['siteurl'];
        $template->trackerendpoint = !empty($settings['trackerendpoint']) ?
            $settings['trackerendpoint'] : self::TRACKER_ENDPOINT;
        $template->scriptendpoint = !empty($settings['scriptendpoint']) ?
            $settings['scriptendpoint'] : self::SCRIPT_ENDPOINT;
        $template->imagetrack = $settings['imagetrack'];
        $template->disablecookies = !empty($settings['disablecookies']);

        $template->userid = false;

        if (!empty($settings['userid']) && !empty($settings['usefield']) && !empty($USER->{$settings['usefield']})) {
            $template->userid = $USER->{$settings['usefield']};
        }

        $template->doctitle = "";

        if (!empty($this->record->get_property('cleanurl'))) {
            $template->doctitle = "_paq.push(['setDocumentTitle', " . json_encode($this->trackurl()) . "]);\n";
        }

        return $OUTPUT->render_from_template('watool_matomo/tracking_code', $template);
    }

    /**
     * Add settings elements to Web Analytics Tool form.
     *
     * @param \MoodleQuickForm $mform Web Analytics Tool form.
     *
     * @return void
     */
    public function form_add_settings_elements(\MoodleQuickForm &$mform) {
        $mform->addElement(
            'text',
            'siteurl',
            get_string('siteurl', 'watool_matomo'),
            ['size' => 60, 'placeholder' => 'matomo.example.com']
        );
        $mform->addHelpButton('siteurl', 'siteurl', 'watool_matomo');
        $mform->setType('siteurl', PARAM_TEXT);
        $mform->addRule('siteurl', get_string('required'), 'required', null, 'client');

        $mform->addElement('text', 'siteid', get_string('siteid', 'watool_matomo'));
        $mform->addHelpButton('siteid', 'siteid', 'watool_matomo');
        $mform->setType('siteid', PARAM_TEXT);
        $mform->addRule('siteid', get_string('required'), 'required', null, 'client');

        $mform->addElement('checkbox', 'imagetrack', get_string('imagetrack', 'watool_matomo'));
        $mform->addHelpButton('imagetrack', 'imagetrack', 'watool_matomo');

        $mform->addElement('checkbox', 'disablecookies', get_string('disablecookies', 'watool_matomo'));
        $mform->addHelpButton('disablecookies', 'disablecookies', 'watool_matomo');
        $mform->setDefault('disablecookies', 0);

        $mform->addElement('checkbox', 'userid', get_string('userid', 'watool_matomo'));
        $mform->addHelpButton('userid', 'userid', 'watool_matomo');
        $mform->setDefault('userid', 1);

        $radios = [
            $mform->createElement('radio', 'usefield', '', 'id', 'id', ['id' => 'id_usefield_id']),
            $mform->createElement('radio', 'usefield', '', 'username', 'username', ['id' => 'id_usefield_username']),
        ];

        $mform->addGroup($radios, 'usefieldgroup', get_string('usefield', 'watool_matomo'), '<br>', false);
        $mform->addHelpButton('usefieldgroup', 'usefield', 'watool_matomo');
        $mform->setType('usefield', PARAM_TEXT);
        $mform->setDefault('usefield', 'id');

        $mform->disabledIf('usefield', 'userid');

        $mform->addElement('header', 'urloverridesheader', get_string('urloverridesheader', 'watool_matomo'));
        $mform->addElement('static', 'urloverridesdesc', '', get_string('urloverridesdesc', 'watool_matomo'));

        $mform->addElement(
            'text',
            'piwikjsurl',
            get_string('piwikjsurl', 'watool_matomo'),
            ['size' => 60, 'placeholder' => 'cdn.example.com/matomo']
        );
        $mform->addHelpButton('piwikjsurl', 'piwikjsurl', 'watool_matomo');
        $mform->setType('piwikjsurl', PARAM_URL);
        $mform->setDefault('piwikjsurl', '');

        $mform->addElement(
            'text',
            'trackerendpoint',
            get_string('trackerendpoint', 'watool_matomo'),
            ['placeholder' => self::TRACKER_ENDPOINT]
        );
        $mform->addHelpButton('trackerendpoint', 'trackerendpoint', 'watool_matomo');
        $mform->setType('trackerendpoint', PARAM_FILE);

        $mform->addElement(
            'text',
            'scriptendpoint',
            get_string('scriptendpoint', 'watool_matomo'),
            ['placeholder' => self::SCRIPT_ENDPOINT]
        );
        $mform->addHelpButton('scriptendpoint', 'scriptendpoint', 'watool_matomo');
        $mform->setType('scriptendpoint', PARAM_FILE);

        // Collapse the overrides unless something has been customised.
        $settings = $this->record->get_property('settings');
        $customised = !empty($settings['piwikjsurl'])
            || (!empty($settings['trackerendpoint']) && $settings['trackerendpoint'] !== self::TRACKER_ENDPOINT)
            || (!empty($settings['scriptendpoint']) && $settings['scriptendpoint'] !== self::SCRIPT_ENDPOINT);
        $mform->setExpanded('urloverridesheader', $customised);
    }

    /**
     * Validate submitted data to Web Analytics Tool form.
     *
     * @param array $data array of ("fieldname"=>value) of submitted data
     * @param array $files array of uploaded files "element_name"=>tmp_file_path
     * @param array $errors array of ("fieldname"=>error message)
     *
     * @return void
     */
    public function form_validate(&$data, &$files, &$errors) {
        if (empty($data['siteid'])) {
            $errors['siteid'] = get_string('error:siteid', 'watool_matomo');
        }

        if (!isset($data['siteurl']) || empty($data['siteurl'])) {
            $errors['siteurl'] = get_string('error:siteurl', 'watool_matomo');
        } else {
            if (empty(clean_param($data['siteurl'], PARAM_URL))) {
                $errors['siteurl'] = get_string('error:siteurlinvalid', 'watool_matomo');
            }

            if (preg_match("/^(http|https):\/\//", $data['siteurl'])) {
                $errors['siteurl'] = get_string('error:siteurlhttps', 'watool_matomo');
            }

            if (substr(trim($data['siteurl']), -1) == '/') {
                $errors['siteurl'] = get_string('error:siteurltrailingslash', 'watool_matomo');
            }
        }

        if (!empty($data['piwikjsurl']) && preg_match("/^(http|https):\/\//", $data['piwikjsurl'])) {
            $errors['piwikjsurl'] = get_string('error:siteurlhttps', 'watool_matomo');
        }

        if (!empty($data['piwikjsurl']) && substr(trim($data['piwikjsurl']), -1) == '/') {
            $errors['piwikjsurl'] = get_string('error:siteurltrailingslash', 'watool_matomo');
        }
    }

    /**
     * Build settings array from submitted form data.
     *
     * @param \stdClass $data
     *
     * @return array
     */
    public function form_build_settings(\stdClass $data): array {
        $settings = [];
        $settings['siteid']  = isset($data->siteid) ? $data->siteid : '';
        $settings['siteurl'] = isset($data->siteurl) ? $data->siteurl : '';
        $settings['piwikjsurl'] = isset($data->piwikjsurl) ? $data->piwikjsurl : '';
        $settings['trackerendpoint'] = isset($data->trackerendpoint) ? $data->trackerendpoint : self::TRACKER_ENDPOINT;
        $settings['scriptendpoint'] = isset($data->scriptendpoint) ? $data->scriptendpoint : self::SCRIPT_ENDPOINT;
        $settings['imagetrack'] = isset($data->imagetrack) ? $data->imagetrack : 0;
        $settings['disablecookies'] = isset($data->disablecookies) ? $data->disablecookies : 0;
        $settings['userid'] = isset($data->userid) ? $data->userid : 0;
        $settings['usefield'] = isset($data->usefield) ? $data->usefield : 'id';

        return $settings;
    }

    /**
     * Set form data.
     *
     * @param \stdClass $data Form data.
     *
     * @return void
     */
    public function form_set_data(\stdClass &$data) {
        $data->siteid = isset($data->settings['siteid']) ? $data->settings['siteid'] : '';
        $data->siteurl = isset($data->settings['siteurl']) ? $data->settings['siteurl'] : '';
        $data->piwikjsurl = isset($data->settings['piwikjsurl']) ? $data->settings['piwikjsurl'] : '';
        $data->trackerendpoint = isset($data->settings['trackerendpoint']) ?
            $data->settings['trackerendpoint'] : self::TRACKER_ENDPOINT;
        $data->scriptendpoint = isset($data->settings['scriptendpoint']) ?
            $data->settings['scriptendpoint'] : self::SCRIPT_ENDPOINT;
        $data->imagetrack = isset($data->settings['imagetrack']) ? $data->settings['imagetrack'] : 0;
        $data->disablecookies = isset($data->settings['disablecookies']) ? $data->settings['disablecookies'] : 0;
        $data->userid = isset($data->settings['userid']) ? $data->settings['userid'] : 1;
        $data->usefield = isset($data->settings['usefield']) ? $data->settings['usefield'] : 'id';
    }
}
