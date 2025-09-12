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

namespace local_snazzyroute\routes;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\handler\snazzy_route;
use local_snazzyroute\params\course_param;
use local_snazzyroute\route_definition;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;

/**
 * Route handler for the site index
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_route(
    moodleurl: '/[index.php]',
    snazzyurls: [
        '/-/{home:(?:home)}',
        '/[index.php]',
    ]
)]
class index_route_definition extends route_definition {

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

        if (array_key_exists('redirect', $url->params()) && $url->param('redirect') == '0') {
            return new moodle_url('/-/home', $url->remove_params('redirect'));
        }

        return new moodle_url('/', $url->params());
    }

    /**
     * Convert a request for a snazzy route back into a moodle_url
     *
     * @param ServerRequestInterface $request
     * @return moodle_url
     */
    public function to_moodleurl(ServerRequestInterface $request): moodle_url {

        if ($request->getAttribute('home', false)) {
            return new moodle_url(
                '/index.php',
                array_merge(
                    [ 'redirect' => 0 ],
                    $request->getQueryParams()
                )
            );
        }

        $homepage = get_home_page();
        return match ($homepage) {
            HOMEPAGE_MY => new moodle_url('/my/index.php', $request->getQueryParams()),
            HOMEPAGE_SITE => new moodle_url('/index.php', $request->getQueryParams()),
            HOMEPAGE_MYCOURSES => new moodle_url('/my/courses.php', $request->getQueryParams()),
            default => throw new HttpNotFoundException($request, 'Unknown homepage'),
        };

    }

}
