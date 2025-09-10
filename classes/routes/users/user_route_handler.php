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

declare(strict_types=1);

namespace local_snazzyroute\routes\users;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\handler\snazzy_route;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\user_param;
use local_snazzyroute\route_handler;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;

/**
 * A basic route handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_route(
    moodleurl: '/user/{file:(?:index|view|profile)}.php',
    snazzyurls: [
        '/-/users/{userid:user}',
        '/{course:course}/-/participants[/{userid:user}]',
    ]
)]
class user_route_handler extends route_handler {

    /**
     * Constructor.
     *
     * @param course_param $courseparam
     * @param user_param $userparam
     */
    public function __construct(
        /** @var course_param $courseparam */
        private readonly course_param $courseparam,
        /** @var user_param $userparam */
        private readonly user_param $userparam
    ) {
    }

    /**
     * Convert a moodle_url to a snazzy route
     *
     * @param moodle_url $url
     * @param array $vars
     * @return moodle_url
     * @throws dml_exception
     * @throws moodle_exception
     */
    public function to_snazzyroute(moodle_url $url, array $vars = []): moodle_url {

        // Course participants index.
        if (($url->get_param('course') !== null || $vars['file'] === 'index') && $url->get_param('contextid') === null) {

            $courseid = (int) ($url->get_param('course') ?? $url->get_param('id'));
            $userid = $vars['file'] === 'index' ? '' : $url->get_param('id');

            return new moodle_url(
                "/" . $this->courseparam->courseid_to_param($courseid)
                . "/-/participants"
                . $this->userparam->userid_to_param($userid),
                $this->get_params($url, [ 'id', 'course' ])
            );
        }

        return new moodle_url(
            "/-/users/"
            . $this->userparam->userid_to_param(),
            $this->get_params($url, [ 'id' ])
        );
    }

    /**
     * Convert a request for a snazzy route back into a moodle_url
     *
     * @param ServerRequestInterface $request
     * @return moodle_url
     * @throws moodle_exception
     * @throws dml_exception
     */
    public function to_moodleurl(ServerRequestInterface $request): moodle_url {

        // Fetch attributes.
        $course = $request->getAttribute('course', false);
        $userid = $request->getAttribute('userid', false);

        // Userid but no course, just show the user profile.
        if ($userid && !$course) {
            $params = $request->getQueryParams();

            if ($userid !== 'me') {
                $params['id'] = $userid;
            }

            return new moodle_url(
                "/user/profile.php",
                $params
            );
        } else if ($course && !$userid) {
            // Course index.
            return new moodle_url(
                "/user/index.php",
                array_merge(
                    [ 'id' => $this->courseparam->param_to_courseid($course) ],
                    $request->getQueryParams()
                )
            );
        } else {
            $params = [];

            if ($userid !== false) {
                $params['id'] = $this->userparam->param_to_userid($userid);
            }
            if ($course !== false) {
                $params['course'] = $this->courseparam->param_to_courseid($course);
            }

            return new moodle_url(
                "/user/view.php",
                array_merge(
                    $params,
                    $request->getQueryParams()
                )
            );
        }
    }

}
