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
 * Admin settings
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $ADMIN, $CFG;

$settings = new admin_settingpage('local_snazzyroute', get_string('pluginname', 'local_snazzyroute'));
$ADMIN->add('localplugins', $settings);

if ($hassiteconfig) {

    $settings->add(new admin_setting_confightmleditor(
        'local_snazzyroute/404error',
        get_string('setting:404page', 'local_snazzyroute'),
        get_string('setting:404page:description', 'local_snazzyroute'),
        <<<HTML
<h1>Page not found</h1>
<p>
You're seeing this message because you've tried to view a page or resource that doesn't exist.
This could be because it was deleted, or you followed a link that was typed incorrectly.
</p>
<p>
You can try using the search feature to find what you're looking for.
If you were sent this link in an email or message, make sure it was copied correctly.
Otherwise, get in touch with your course leader, administrative team, or IT helpdesk for more help.
</p>
HTML
    ));

    $settings->add(new admin_setting_confightmleditor(
        'local_snazzyroute/403error',
        get_string('setting:403page', 'local_snazzyroute'),
        get_string('setting:403page:description', 'local_snazzyroute'),
        <<<HTML
<h1>Not allowed</h1>
<p>You're seeing this message because you've tried to view a page or perform an action that you don't have permission to.</p>
<p>Get in touch with your course leader, administrative team, or IT Helpdesk</p>
HTML

    ));

}
