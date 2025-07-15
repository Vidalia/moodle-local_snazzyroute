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
use core_cache\application_cache;
use core_cache\session_cache;
use core_cache\store;
use dml_exception;

/**
 * Request handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
trait section_param {
    use course_param;

    /**
     * Convert a sectionid to a course and section URL param
     *
     * @param int|string $sectionid
     * @return array{string, string} Course param, section param.
     * @throws dml_exception
     */
    public function sectionid_to_params(int|string $sectionid): array {
        global $DB;

        $cache = cache::make('core', 'routes', [ self::class ]);

        if ($slugs = $cache->get("slugs$sectionid")) {
            return $slugs;
        }

        // Otherwise, grab section information.
        $section = $DB->get_record('course_sections', [ 'id' => $sectionid ]);
        $course = $DB->get_record('course', [ 'id' => $section->course ]);
        $sectionname = get_section_name($course, $section);

        $nameslug = '-' . preg_replace(
                pattern: [ '/\s+/', '/[^A-Za-z0-9-]+/' ],
                replacement: [ '-', '' ],
                subject: $sectionname
            );

        $slug = "$section->section$nameslug";
        $courseslug = $this->courseid_to_param((int) $course->id);

        $slugs = [ $courseslug, $slug ];

        $cache->set("slugs$sectionid", $slugs);
        $cache->set("id{$courseslug}_$section->section", $sectionid);

        return $slugs;
    }

    /**
     * Convert a course param and section param back into a section id.
     *
     * @param string $courseslug
     * @param string $sectionslug
     * @return int
     * @throws dml_exception
     */
    public function params_to_sectionid(string $courseslug, string $sectionslug): int {
        global $DB;

        $cache = cache::make('core', 'routes', [ self::class ]);

        $sectionnum = (int) substr($sectionslug, strrpos($sectionslug, '-'));

        if ($sectionid = $cache->get("id{$courseslug}_$sectionnum")) {
            return $sectionid;
        }

        $sectionid = $DB->get_field(
            'course_sections',
            'id',
            [ 'course' => $this->param_to_courseid($courseslug), 'section' => $sectionnum ]
        );

        $cache->set("id{$courseslug}_$sectionnum", $sectionid);

        return $sectionid;
    }
}
