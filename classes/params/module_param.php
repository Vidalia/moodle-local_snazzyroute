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
 * For completeness, to prevent user information being leaked out of URL's, just use the user's ID.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class module_param extends url_param {

    /**
     * Userid to URL param
     *
     * @param string $module
     * @param string|int $cmid
     * @return string
     * @throws dml_exception
     */
    public function module_to_param(string $module, string|int $cmid): string {
        global $DB;

        $cache = cache::make('core', 'routes', [ self::class ]);

        if ($slug = $cache->get("slug$module$cmid")) {
            return $slug;
        }

        $instanceid = $DB->get_field(
            'course_modules',
            'instance',
            [ 'id' => $cmid ]
        );

        $name = $DB->get_field(
            $module,
            'name',
            [ 'id' => $instanceid ]
        );

        $name = preg_replace(
            [ '/\s+/', '/[^A-Za-z0-9-]+/' ],
            [ '-', '' ],
            $name ?: ""
        );
        $name = shorten_text($name, 40, true, '');

        $cache->set("slug$module$instanceid", "$name-$cmid");
        $cache->set("mod$cmid", $module);

        return "$name-$cmid";
    }

    /**
     * Module parameter to module name and cmid
     *
     * @param string $moduleparam
     * @return array{string, int}
     * @throws dml_exception
     */
    public function param_to_module(string $moduleparam): array {
        $cache = cache::make('core', 'routes', [ self::class ]);

        $cmid = (int) substr($moduleparam, strrpos($moduleparam, '-') + 1);

        if ($modname = $cache->get("mod$cmid")) {
            return [ $modname, $cmid ];
        }

        global $DB;
        $moduleid = (int) $DB->get_field('course_modules', 'module', [ 'id' => $cmid ]);
        $modname = $DB->get_field('modules', 'name', [ 'id' => $moduleid ]);

        $cache->set("mod$cmid", $modname);

        return [ $modname, $cmid ];
    }

    /**
     * Given a CMID, return the ID of the course and section the module is in.
     *
     * @param int|string $cmid
     * @return array{int, int}
     * @throws dml_exception
     */
    public function cmid_to_courseid_sectionid(int|string $cmid): array {
        $cache = cache::make('core', 'routes', [ self::class ]);

        if ($parts = $cache->get("path$cmid")) {
            return $parts;
        }

        global $DB;
        $record = $DB->get_record('course_modules', [ 'id' => $cmid ], 'id,course,section');

        $parts = [ $record->course, $record->section ];
        $cache->set("path$cmid", $parts);

        return $parts;
    }
}
