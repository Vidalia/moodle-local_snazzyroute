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

namespace local_snazzyroute\params;

use cache;
use dml_exception;

/**
 * Request handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait course_param {

    /**
     * Convert a courseid to a URL param
     *
     * @param int|string $courseid
     * @return string
     * @throws dml_exception
     */
    public function courseid_to_param(int|string $courseid): string {
        global $DB;

        $cache = cache::make('core', 'routes', [ self::class ]);

        if ($slug = $cache->get("id$courseid")) {
            return $slug;
        }

        $slug = $DB->get_field('course', 'shortname', [ 'id' => $courseid ]);
        $cache->set("id$courseid", $slug);
        return $slug;
    }

    /**
     * Convert a course param / shortname to a course ID.
     *
     * @param string $courseparam
     * @return int
     * @throws dml_exception
     */
    public function param_to_courseid(string $courseparam): int {
        global $DB;

        $cache = cache::make('core', 'routes', [ self::class ]);

        if ($id = $cache->get("slug$courseparam")) {
            return (int) $id;
        }

        $id = (int) $DB->get_field('course', 'id', [ 'shortname' => $courseparam ]);
        $cache->set("slug$courseparam", $id);
        return $id;
    }
}
