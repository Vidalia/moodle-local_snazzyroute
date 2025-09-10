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

use context_system;
use core\context;
use dml_exception;

/**
 * Request handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class context_param extends url_param {

    /**
     * Constructor.
     *
     * @param course_param $courseparam
     */
    public function __construct(
        /** @var course_param $courseparam */
        private readonly course_param $courseparam
    ) {
    }

    /**
     * Convert a contextid to a URL param
     *
     * @param int|string $contextid
     * @return string
     * @throws dml_exception
     */
    public function contextid_to_param(int|string $contextid): string {
        $context = context::instance_by_id($contextid);

        return match ($context->contextlevel) {
            CONTEXT_SYSTEM => '-',
            CONTEXT_COURSE => $this->courseparam->courseid_to_param($context->instanceid),
            default => $context->instanceid
        };
    }

    /**
     * Convert a context param back into a context ID
     *
     * @param string $contextparam
     * @return int
     * @throws dml_exception
     */
    public function param_to_contextid(string $contextparam): int {

        return match (true) {
            $contextparam === '-' => context_system::instance()->id,
            is_numeric($contextparam) => context::instance_by_id((int) $contextparam)->id,
            default => $this->courseparam->param_to_courseid($contextparam),
        };
    }
}
