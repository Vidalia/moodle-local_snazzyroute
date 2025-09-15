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

namespace local_snazzyroute\routes\course;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\fragment\course_fragment;
use local_snazzyroute\routes\snazzy_route;
use local_snazzyroute\params\context_param;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\sqid_param;
use local_snazzyroute\route_definition;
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
    moodleurl: '/course/edit.php',
    snazzyurls: [
        '/[[course_fragment]]/-/settings',
        '/-/create_course',
    ]
)]
class edit_route_definition extends route_definition {

    /**
     * Constructor.
     *
     * @param course_fragment $coursefragment
     */
    public function __construct(
        /** @var course_fragment $coursefragment */
        private readonly course_fragment $coursefragment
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

        // If we have an ID, we're editing an existing course.
        if ($url->param('id') !== null) {
            $courseid = (int) $url->param('id');
            $fragment = $this->coursefragment->get_fragment($courseid);

            return new moodle_url("/$fragment/-/settings", $this->get_params($url, 'id'));
        }

        return new moodle_url("/-/create_course", $this->get_params($url, 'id'));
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

        $params = $request->getQueryParams();

        if (!str_starts_with($request->getUri()->getPath(), '/-/')) {
            [ $courseid ] = $this->coursefragment->get_ids($request);
            $params['id'] = $courseid;
        }

        return new moodle_url(
            '/course/edit.php',
            $params
        );
    }

}
