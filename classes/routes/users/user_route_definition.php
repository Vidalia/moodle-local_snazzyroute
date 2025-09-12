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
use local_snazzyroute\params\sqid_param;
use local_snazzyroute\params\user_param;
use local_snazzyroute\route_definition;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;

/**
 * A basic route handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_route(
    moodleurl: '/user/{file:(?:view|profile)}.php',
    snazzyurls: [
        '/-/profile',
        '/-/users/{userid:user}',
        '/{sqid:sqid}/{course:course}/-/participants/{userid:user}',
    ]
)]
class user_route_definition extends route_definition {

    /**
     * Constructor.
     *
     * @param sqid_param $sqid
     * @param course_param $courseparam
     * @param user_param $userparam
     */
    public function __construct(
        /** @var sqid_param $sqid */
        private readonly sqid_param $sqid,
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

        $courseid = false;
        $courseparam = '';
        if ($url->get_param('course') !== null) {
            $courseid = (int) $url->get_param('course');
            $courseparam = $this->courseparam->courseid_to_param($courseid);
        }

        // There's no user ID, so we only care about the current user.
        if ($url->get_param('id') === null) {

            // No course, so we just want our own profile page
            if ($courseid === false) {
                return new moodle_url(
                    "/-/profile",
                    $this->get_params($url, 'id')
                );
            } else {
                // Else we want our profile in the context of a course.
                $sqid = $this->sqid->ids_to_param($courseid);
                return new moodle_url(
                    "/$sqid/$courseparam/-/participants/me"
                );
            }
        }

        $userid = (int) $url->get_param('id');
        $userparam = $this->userparam->userid_to_param($userid);

        // An individual global user profile
        if ($courseid === false) {
            return new moodle_url(
                "/-/users/$userparam",
                $this->get_params($url, 'id', 'course')
            );
        }

        // A user profile in the context of a course
        $sqid = $this->sqid->ids_to_param($courseid, $userid);
        return new moodle_url(
            "/$sqid/$courseparam/-/participants/$userparam",
            $this->get_params($url, 'id', 'course')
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
        global $USER;

        $hasuserid = $request->getAttribute('userid', false) !== false;
        $hascourseid = $request->getAttribute('course', false) !== false;

        $params = $request->getQueryParams();

        // No user or course id, we're looking at our own profile.
        if (!$hasuserid && !$hascourseid) {
            $params['id'] = $USER->id;
            return new moodle_url("/user/profile.php", $params);
        } else if (!$hasuserid && $hascourseid) {
            // Viewing our profile in a course.
            [ $courseid ] = $this->sqid->param_to_ids($request->getAttribute('sqid'));

            $params['course'] = $courseid;
            $params['id'] = $USER->id;

            return new moodle_url("/user/view.php", $params);
        } else if ($hasuserid && $hascourseid) {
            // Viewing another user in a course.
            [ $courseid, $userid ] = $this->sqid->param_to_ids($request->getAttribute('sqid'));

            $params['course'] = $courseid;
            $params['id'] = $userid;

            return new moodle_url("/user/view.php", $params);
        } else if ($hasuserid && !$hascourseid) {
            // Viewing another user's global profile.
            $userid = $this->userparam->userid_to_param((int) $request->getAttribute('userid'));
            $params['id'] = $userid;

            return new moodle_url("/user/profile.php", $params);
        }

        throw new HttpNotFoundException($request);
    }

}
