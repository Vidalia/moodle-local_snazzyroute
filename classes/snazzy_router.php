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

use core\router;
use local_snazzyroute\middleware\forbidden_error_middleware;
use local_snazzyroute\middleware\notfound_error_middleware;

/**
 * Snazzy router
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class snazzy_router extends router {

    /**
     * Add our own middleware for better 404 and 401 handling.
     *
     * @return void
     */
    protected function add_middleware(): void {
        $this->app->add(\core\di::get(forbidden_error_middleware::class));
        $this->app->add(\core\di::get(notfound_error_middleware::class));

        parent::add_middleware();
    }
}
