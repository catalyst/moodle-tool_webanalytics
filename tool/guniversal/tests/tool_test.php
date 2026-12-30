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
 * Tests for the Google Universal Analytics tool.
 *
 * @package    watool_guniversal
 * @author     Brendan Heywood <brendan@catalyst-au.net>
 * @copyright  2026 Catalyst IT
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace watool_guniversal;

use PHPUnit\Framework\Attributes\CoversClass;
use tool_webanalytics\record;
use watool_guniversal\tool\tool;

// PHPUnit attributes are plain comments on PHP < 8.0, so the PHPCompatibility warning is safe to ignore.
// phpcs:disable PHPCompatibility.Attributes.NewAttributes

/**
 * Tests for the Google Universal Analytics tool.
 *
 * @copyright  2026 Catalyst IT
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(tool::class)]
final class tool_test extends \advanced_testcase {
    /**
     * Page headings cannot break out of the JavaScript string or the script element.
     */
    public function test_get_tracking_code_encodes_page_title(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->set_url('/');
        $PAGE->set_context(\context_system::instance());
        $PAGE->set_heading("It's \"quoted\"\n</script><script>alert(1)</script>");

        $tool = new tool(new record((object) [
            'name' => 'GA',
            'enabled' => true,
            'type' => 'guniversal',
            'trackadmin' => 1,
            'cleanurl' => 1,
            'settings' => ['siteid' => 'UA-1', 'userid' => 0, 'anonymizeip' => 0],
        ]));
        $output = $tool->get_tracking_code();

        // Tags are stripped, so only the real closing script tag remains.
        $this->assertSame(1, substr_count($output, '</script>'));
        $this->assertStringContainsString('It\u0027s \u0022quoted\u0022\nalert(1)', $output);
    }
}
