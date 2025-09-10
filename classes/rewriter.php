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

use core\output\url_rewriter;
use dml_exception;
use moodle_url;
use Throwable;

/**
 * Snazzy URL rewriter
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class rewriter implements url_rewriter {

    /**
     * @var route_dispatcher|null URL mapper singleton
     */
    private static ?route_dispatcher $mapper = null;

    /**
     * Set the url_mapper singleton
     *
     * @param route_dispatcher $mapper
     * @return void
     */
    public static function set_mapper(route_dispatcher $mapper): void {
        self::$mapper = $mapper;
    }

    /**
     * Get an instance of the URL mapper
     *
     * @return route_dispatcher
     */
    private static function get_mapper(): route_dispatcher {
        if (is_null(self::$mapper)) {
            self::set_mapper(new route_dispatcher());
        }

        return self::$mapper;
    }

    /**
     * Returns the rewritten URL, if one exists
     *
     * @param moodle_url $url
     * @return moodle_url
     */
    public static function url_rewrite(moodle_url $url): moodle_url {
        try {
            $mapper = self::get_mapper();

            return $mapper->dispatch($url);
        } catch (Throwable $e) {
            debugging($e->getMessage(), backtrace: $e->getTrace());
            return $url;
        }
    }

    /**
     * We don't need to set anything up in the HTML header.
     *
     * @return void
     */
    public static function html_head_setup() {
        // No-op.
    }
}
