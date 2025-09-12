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

namespace local_snazzyroute\routes\calendar;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\handler\snazzy_route;
use local_snazzyroute\params\context_param;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\sqid_param;
use local_snazzyroute\route_definition;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Route handler for course backups
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_route(
    moodleurl: '/calendar/view.php',
    snazzyurls: [
        '/{sqid:sqid}/{course:course}/-/calendar[/{view:[a-z0-9_-]+}]',
        '/-/calendar[/{view:[a-z0-9_-]+}]',
    ]
)]
class calendar_route_definition extends route_definition {

    /**
     * Constructor.
     *
     * @param sqid_param $sqid
     * @param course_param $courseparam
     */
    public function __construct(
        /** @var sqid_param $sqid */
        private readonly sqid_param $sqid,
        /** @var course_param $courseparam */
        private readonly course_param $courseparam,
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

        $viewparam = $url->get_param('view') !== null
            ? "/" . $url->get_param('view')
            : "";

        if ($url->get_param('course') !== null) {
            $courseid = (int) $url->get_param('course');
            $courseparam = $this->courseparam->courseid_to_param($courseid);
            $sqid = $this->sqid->ids_to_param($courseid);

            return new moodle_url(
                "/$sqid/$courseparam/-/calendar$viewparam",
                $this->get_params($url, 'course', 'view')
            );
        }

        return new moodle_url(
            "/-/calendar$viewparam",
            $this->get_params($url, 'view')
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

        $params = [];
        if ($request->getAttribute('file') === 'restorefile') {
            $params['contextid'] = $this->contextparam->param_to_contextid($request->getAttribute('course'));
        } else {
            $params['id'] = $this->courseparam->param_to_courseid($request->getAttribute('course'));
        }

        return new moodle_url(
            "/backup/{$request->getAttribute('file')}.php",
            array_merge($params, $request->getQueryParams())
        );
    }
}
