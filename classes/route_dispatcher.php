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

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use moodle_url;
use function FastRoute\cachedDispatcher;
use function FastRoute\simpleDispatcher;

defined('MOODLE_INTERNAL') || die();
global $CFG;
require_once("$CFG->libdir/nikic/fast-route/src/functions.php");

/**
 * Route dispatcher.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class route_dispatcher {

    /**
     * @var Dispatcher URL dispatcher.
     */
    private Dispatcher $dispatcher;

    /**
     * Constructor.
     */
    public function __construct() {
        $cachefile = $this->get_cache_file();

        if (file_exists($cachefile)) {
            $this->dispatcher = cachedDispatcher($this->configure_routes(...), [ 'cacheFile' => $cachefile ]);
        } else {
            $this->dispatcher = simpleDispatcher($this->configure_routes(...));
        }
    }

    /**
     * A path to the route cache file.
     *
     * @return string
     */
    private function get_cache_file(): string {
        return make_cache_directory('local_snazzyroute') . '/' . 'route.cache';
    }

    /**
     * Configure the route collector.
     *
     * @param RouteCollector $r
     * @return void
     */
    protected function configure_routes(RouteCollector $r): void {

        $discovered = route_handler::discover_routes();

        foreach ($discovered as [ $handler, $moodleurl, $snazzyurl ]) {
            $r->addRoute('ANY', $moodleurl, $handler->to_snazzyroute(...));
        }
    }

    /**
     * Dispatch a moodle_url
     *
     * @param moodle_url $url
     * @return moodle_url
     */
    public function dispatch(moodle_url $url): moodle_url {

        $result = $this->dispatcher->dispatch('ANY', $url->get_path());

        // Don't modify the URL at all if no routes matched.
        if ($result[0] !== Dispatcher::FOUND) {
            return $url;
        }

        $handler = $result[1];
        $vars = $result[2];

        return $handler($url, $vars);
    }
}
