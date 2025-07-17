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
use core\attribute_helper;
use core_component;
use local_snazzyroute\handler\snazzyroute;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;
use ReflectionClass;
use ReflectionException;

/**
 * A basic route handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class route_handler {

    /**
     * Convert moodle_url to a snazzy route
     *
     * @param moodle_url $url
     * @param array $vars Mapped route variables.
     * @return moodle_url
     */
    abstract public function to_snazzyroute(moodle_url $url, array $vars = []): moodle_url;

    /**
     * Convert a request for a snazzy route back into a moodle_url
     *
     * @param ServerRequestInterface $request
     * @return moodle_url
     */
    abstract public function to_moodleurl(ServerRequestInterface $request): moodle_url;

    /**
     * Get the params from a moodle_url, with an optional list of params to ignore
     *
     * @param moodle_url $url
     * @param string[] $ignoreparams List of params to ignore
     * @return array
     */
    protected function get_params(moodle_url $url, array $ignoreparams = []): array {
        return array_diff_key($url->params(), array_flip($ignoreparams));
    }

    /**
     * Search and discover routes to handle.
     *
     * @return array{string: array{string, string[]}} Handler class: moodleurl, snazzyurls
     */
    public static function discover_routes(): array {
        $cache = cache::make('core', 'routes', [ 'discovered_handlers' ]);

        if ($handlers = $cache->get('discovered_handlers')) {
            return $handlers;
        }

        $handlers = array_merge(
            ...array_map(
                self::discover_routes_in_component(...),
                core_component::get_component_names(includecore: true)
            )
        );

        $cache->set('discovered_handlers', $handlers);

        return $handlers;
    }

    /**
     * Find all declared routes in a component.
     *
     * @param string $component
     * @return array{string: array{ string, string[] }}
     * @throws ReflectionException
     */
    private static function discover_routes_in_component(string $component): array {
        $classes = core_component::get_component_classes_in_namespace($component, 'snazzyroutes');

        $routes = [];

        foreach (array_keys($classes) as $classname) {
            $class = new ReflectionClass($classname);

            if ($class->isAbstract()) {
                continue;
            }

            // Does it have a route attribute?
            if (($routeattribute = attribute_helper::instance($classname, snazzyroute::class)) === null) {
                continue;
            }

            // Shouldn't happen, but this keeps the linter happy.
            if (!($routeattribute instanceof snazzyroute)) {
                continue;
            }

            $routes[$classname] = [
                $routeattribute->moodleurl,
                $routeattribute->snazzyurls,
            ];
        }

        return $routes;
    }
}
