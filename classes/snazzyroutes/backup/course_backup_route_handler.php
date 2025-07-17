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

namespace local_snazzyroute\snazzyroutes\backup;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\handler\snazzyroute;
use local_snazzyroute\params\context_param;
use local_snazzyroute\params\course_param;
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
#[snazzyroute(
    moodleurl: '/backup/{file:(?:import|backup|restorefile|copy)}.php',
    snazzyurls: '/course/{course}/{file:(?:import|backup|restorefile|copy)}'
)]
class course_backup_route_handler extends route_handler {
    use course_param;
    use context_param;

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

        if ($vars['file'] === 'restorefile') {
            return new moodle_url(
                "/course/{$this->contextid_to_param($url->param('contextid'))}/{$vars['file']}",
                $this->get_params($url, [ 'contextid' ])
            );
        }

        return new moodle_url(
            "/course/{$this->courseid_to_param($url->param('id'))}/{$vars['file']}",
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

        $params = [];
        if ($request->getAttribute('file') === 'restorefile') {
            $params['contextid'] = $this->param_to_contextid($request->getAttribute('course'));
        } else {
            $params['id'] = $this->param_to_courseid($request->getAttribute('course'));
        }

        return new moodle_url(
            "/backup/{$request->getAttribute('file')}.php",
            array_merge($params, $request->getQueryParams())
        );
    }
}
