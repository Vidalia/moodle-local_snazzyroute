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

use core\hook\di_configuration;
use core\router\route_loader_interface;
use Sqids\Sqids;
use Sqids\SqidsInterface;
use function DI\get;
use local_snazzyroute\route_loader as snazzy_route_loader;

/**
 * Snazzy URL rewriter
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class di {

    /**
     * Configure dependencies
     *
     * @param di_configuration $hook
     * @return void
     */
    public static function configure(di_configuration $hook): void {
        global $CFG;
        require_once("$CFG->dirroot/local/snazzyroute/vendor/autoload.php");

        $hook->add_definition(
            id: route_loader_interface::class,
            definition: get(snazzy_route_loader::class)
        );

        $hook->add_definition(
            id: SqidsInterface::class,
            definition: get(Sqids::class)
        );

    }

}
