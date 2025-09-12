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

namespace local_snazzyroute\routes\reports;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\handler\snazzy_route;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\sqid_param;
use local_snazzyroute\route_definition;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Route handler for course and site reports.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_route(
    moodleurl: '/report/{report}/index.php',
    snazzyurls: [
        '/-/reports/{report}',
        '/{sqid:sqid}/{course:course}/-/reports/{report}',
    ]
)]
class reports_route_definition extends route_definition {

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

        if ($courseid = $url->get_param('id')) {
            $courseid = (int) $courseid;
            $sqid = $this->sqid->ids_to_param($courseid);
            $course = $this->courseparam->courseid_to_param($courseid);

            return new moodle_url(
                "/$sqid/$course/-/reports/{$vars['report']}",
                $this->get_params($url, 'id')
            );
        }

        return new moodle_url(
            "/-/reports/{$vars['report']}",
            $this->get_params($url)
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

        $params = $request->getQueryParams();
        [ $courseid ] = $this->sqid->param_to_ids($request->getAttribute('sqid'));
        $report = $request->getAttribute('report');
        $params['id'] = $courseid;

        return new moodle_url(
            "/report/$report/index.php",
            $params
        );
    }

}
