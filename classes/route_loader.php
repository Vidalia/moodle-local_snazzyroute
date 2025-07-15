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

use cache;
use core\router\route_loader as base_route_loader;
use core\router\route_loader_interface;
use Slim\App;
use Slim\Interfaces\RouteInterface;
use Slim\Routing\RouteCollectorProxy;

/**
 * Snazzy URL rewriter
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class route_loader extends base_route_loader implements route_loader_interface {

    /**
     * @var cache Route cache
     */
    private cache $cache;

    /**
     * Constructor.
     */
    public function __construct() {
        $this->cache = cache::make('core', 'routes');
    }

    /**
     * Configure routes
     *
     * @param App $app
     * @return array|RouteInterface[]
     */
    #[\Override]
    public function configure_routes(App $app): array {
        $routes = parent::configure_routes($app);

        $discoveredroutes = route_handler::discover_routes();

        foreach ($discoveredroutes as [ $handler, $moodleurl, $snazzyurls ]) {
            foreach ($snazzyurls as $snazzyurl) {
                $routes[$snazzyurl] = $app->any($snazzyurl, new handler($handler));
            }
        }

        return $routes;
    }

}
