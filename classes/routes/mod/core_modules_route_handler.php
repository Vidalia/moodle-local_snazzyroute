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

namespace local_snazzyroute\routes\mod;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\handler\snazzy_route;
use local_snazzyroute\params\context_param;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\module_param;
use local_snazzyroute\params\section_param;
use local_snazzyroute\route_handler;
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
    moodleurl: '/mod/{module}/view.php',
    snazzyurls: [
        "/{course:course}/{section:section}/{module}",
    ]
)]
class core_modules_route_handler extends route_handler {

    /**
     * Constructor.
     *
     * @param section_param $sectionparam
     * @param module_param $moduleparam
     */
    public function __construct(
        /** @var section_param $sectionparam */
        private readonly section_param $sectionparam,
        /** @var module_param $moduleparam */
        private readonly module_param $moduleparam,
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
        $cmid = (int) $url->param('id');
        $module = $this->moduleparam->module_to_param($vars['module'], $cmid);
        [ , $sectionid ] = $this->moduleparam->cmid_to_courseid_sectionid($cmid);
        [ $course, $section ] = $this->sectionparam->sectionid_to_params($sectionid);

        return new moodle_url(
            "/$course/$section/$module",
            $this->get_params($url, [ 'id' ])
        );
    }

    /**
     * Convert a request for a snazzy route back into a moodle_url
     *
     * @param ServerRequestInterface $request
     * @return moodle_url
     * @throws dml_exception
     * @throws moodle_exception
     */
    public function to_moodleurl(ServerRequestInterface $request): moodle_url {
        [ $module, $instanceid ] = $this->moduleparam->param_to_module($request->getAttribute('module'));

        return new moodle_url(
            "/mod/$module/view.php",
            array_merge($request->getQueryParams(), [ 'id' => $instanceid ])
        );
    }
}
