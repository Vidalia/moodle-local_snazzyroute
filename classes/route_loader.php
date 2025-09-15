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
use local_snazzyroute\fragment\fragment_expander;
use local_snazzyroute\fragment\snazzy_fragment;
use local_snazzyroute\params\placeholder_expander;
use local_snazzyroute\params\snazzy_placeholder;
use local_snazzyroute\params\url_param;
use Slim\App;
use Slim\Interfaces\RouteInterface;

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
     * Configure routes
     *
     * @param App $app
     * @return array|RouteInterface[]
     */
    #[\Override]
    public function configure_routes(App $app): array {
        $routes = parent::configure_routes($app);

        $paramexpander = new placeholder_expander(self::get_all_placeholders());
        $fragmentexpander = new fragment_expander(self::get_all_fragments());

        foreach ($this->get_all_app_routes() as $handlerclass => [ $moodleurl, $snazzyurls ]) {
            foreach ($snazzyurls as $snazzyurl) {

                $snazzyurl = $fragmentexpander->expand_fragments($snazzyurl);
                $snazzyurl = $paramexpander->expand_placeholders($snazzyurl);

                $routes[$snazzyurl] = $app->any($snazzyurl, new handler(\core\di::get($handlerclass)));
            }
        }

        return $routes;
    }

    /**
     * Get all configured application routes.
     *
     * @return array
     */
    protected function get_all_app_routes(): array {
        $cache = cache::make('core', 'routes');

        if (!($routes = $cache->get('app_routes'))) {
            $routes = route_definition::discover_routes();
            $cache->set('app_routes', $routes);
        }

        return $routes;
    }

    /**
     * Get an array of placeholder names => replacement values
     *
     * @return snazzy_placeholder[]
     */
    protected function get_all_placeholders(): array {
        $cache = cache::make('core', 'routes');

        if (!($placeholders = $cache->get('placeholders'))) {
            $placeholders = url_param::discover_placeholders();
            $cache->set('placeholders', $placeholders);
        }

        return $placeholders;
    }

    /**
     * Get all fragments
     *
     * @return snazzy_fragment[]
     */
    protected function get_all_fragments(): array {
        $cache = cache::make('core', 'routes');

        if (!($fragments = $cache->get('fragments'))) {
            $fragments = snazzy_fragment::discover_fragments();
            $cache->set('fragments', $fragments);
        }

        return $fragments;
    }
}
