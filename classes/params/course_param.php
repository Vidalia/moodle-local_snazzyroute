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
#[snazzy_placeholder(name: 'course', value: '[A-Za-z0-9_][A-Za-z0-9_-]+')]
class course_param extends url_param {

    /**
     * Allow the matched course field to be configured
     */
    public function __construct() {
        global $CFG;

        if (empty($CFG->local_snazzyroute_course_field)) {
            $CFG->local_snazzyroute_course_field = 'shortname';
        }

        assert(in_array($CFG->local_snazzyroute_course_field, [ 'id', 'shortname', 'idnumber', 'fullname' ]));
    }

    /**
     * Convert a courseid to a URL param
     *
     * @param int|string $courseid
     * @return string
     * @throws dml_exception
     */
    public function courseid_to_param(int|string $courseid): string {
        global $DB, $CFG;

        if ($courseid == 0) {
            return "0";
        }

        $cache = self::get_cache();

        if ($slug = $cache->get("id$courseid")) {
            return $slug;
        }

        $courseidurl = base_convert("$courseid", 10, 36);
        $slug = $DB->get_field('course', $CFG->local_snazzyroute_course_field, [ 'id' => $courseid ]);

        $slug = strtolower(preg_replace(
            pattern: [ '/\s+/', '/[^A-Za-z0-9_-]/', '/-+/' ],
            replacement: [ '-', '', '-' ],
            subject: $slug
        ));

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
        $courseidurl = substr($courseparam, strrpos($courseparam, '-') + 1);
        return (int) base_convert($courseidurl, 36, 10);
    }
}
