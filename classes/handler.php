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

namespace local_snazzyroute;

use dml_exception;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Request handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class handler {

    /**
     * Constructor
     *
     * @param route_definition $routehandler
     */
    public function __construct(
        /** @var route_definition $routehandler */
        private readonly route_definition $routehandler
    ) {
    }

    /**
     * Handle an HTTP request.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return ResponseInterface
     * @throws dml_exception
     */
    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        // We need to make sure all the globals are predeclared before we include the actual page.
        // phpcs:ignore moodle.NamingConventions.ValidVariableName.VariableNameLowerCase
        global $CFG, $DB, $PAGE, $USER, $SESSION, $OUTPUT, $COURSE, $ME, $FULLME, $SITE, $SCRIPT, $FULLSCRIPT;

        $original = $this->routehandler->to_moodleurl($request);

        // Copy the request params into the GET superglobal as that's where Moodle pages expect
        // query parameters to live.
        foreach ($original->params() as $key => $value) {
            $_GET[$key] = $value;
        }

        if (!defined('ABORT_AFTER_CONFIG')) {
            define('ABORT_AFTER_CONFIG', true);
        }

        if (!defined('IN_SNAZZY_HANDLER')) {
            define('IN_SNAZZY_HANDLER', true);
        }

        ob_start();

        $filepath = $CFG->dirroot . '/' . ltrim($original->get_path(), '/');
        chdir(dirname($filepath));
        require($filepath);

        $response->getBody()->write(ob_get_clean());
        return $response;
    }

}
