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
 * The section param is any URL section that uses the :section format name.
 * A snazzy section is the section's ordinal number, followed by a URL slug of the section name.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_placeholder(name: 'section', value: '[0-9a-z]+(?:-[a-z0-9-]+)?')]
class section_param extends url_param {

    /**
     * Constructor.
     *
     * @param course_param $courseparam
     */
    public function __construct(
        /** @var course_param $courseparam */
        private readonly course_param $courseparam,
    ) {
    }

    /**
     * Convert a sectionid to a course and section URL param
     *
     * @param int|string $sectionid
     * @return array{string, string} Course param, section param.
     * @throws dml_exception
     */
    public function sectionid_to_params(int|string $sectionid): array {
        global $DB;

        $cache = $this->get_cache();

        if ($slugs = $cache->get("slugs$sectionid")) {
            return $slugs;
        }

        // Otherwise, grab section information.
        $section = $DB->get_record('course_sections', [ 'id' => $sectionid ]);
        $course = $DB->get_record('course', [ 'id' => $section->course ]);
        $sectionname = get_section_name($course, $section);

        $nameslug = strtolower(preg_replace(
            pattern: [ '/\s+/', '/[^A-Za-z0-9-]+/', '/-+/' ],
            replacement: [ '-', '', '-' ],
            subject: $sectionname
        ));

        $sectionidurl = base_convert("$section->id", 10, 36);
        $slug = "$nameslug-$sectionidurl";
        $courseslug = $this->courseparam->courseid_to_param((int) $course->id);

        $slugs = [ $courseslug, $slug ];

        $cache->set("slugs$sectionid", $slugs);

        return $slugs;
    }

    /**
     * Convert a section param back into a section id.
     *
     * @param string $sectionslug
     * @return int
     */
    public function params_to_sectionid(string $sectionslug): int {
        $sectionidurl = substr($sectionslug, strrpos($sectionslug, '-') + 1);

        return (int) base_convert($sectionidurl, 36, 10);
    }
}
