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
    moodleurl: '/user/preferences.php',
    snazzyurls: [
        '/-/profile/preferences',
        '/-/users/{user:user}/preferences',
    ]
)]
class user_preferences_route_definition extends route_definition {

    /**
     * Constructor.
     *
     * @param user_param $userparam
     */
    public function __construct(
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
        global $USER;

        $useridparam = $url->get_param('userid');
        if ($useridparam === null || $useridparam == $USER->id) {
            return new moodle_url(
                "/-/profile/preferences",
                $this->get_params($url, 'userid')
            );
        }

        $userparam = $this->userparam->userid_to_param((int) $useridparam);
        return new moodle_url(
            "/-/users/$userparam/preferences",
            $this->get_params($url, 'userid')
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

        $routehasuser = $request->getAttribute('user', false) !== false;

        $params = $request->getQueryParams();

        if ($routehasuser) {
            $userid = $this->userparam->param_to_userid($request->getAttribute('user'));
            $params['userid'] = $userid;
        } else {
            $params['userid'] = $USER->id;
        }

        return new moodle_url(
            "/user/preferences.php",
            $params
        );
    }

}
