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

namespace local_snazzyroute\fragment;

use cache;
use dml_exception;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\snazzy_placeholder;
use local_snazzyroute\params\sqid_param;
use local_snazzyroute\params\url_param;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Request handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_fragment(name: 'course_fragment', value: '{sqid:sqid}/{course:course}')]
class course_fragment extends url_fragment {

    /**
     * Allow the matched course field to be configured
     *
     * @param sqid_param $sqidparam
     * @param course_param $courseparam
     */
    public function __construct(
        /** @var sqid_param $sqidparam */
        protected readonly sqid_param $sqidparam,
        /** @var course_param $courseparam */
        protected readonly course_param $courseparam,
    ) {
    }

    /**
     * Return an array containing just the course ID.
     *
     * @param ServerRequestInterface $request
     * @return array{int}
     */
    public function get_ids(ServerRequestInterface $request): array {
        $sqid = $request->getAttribute('sqid');
        return $this->sqidparam->param_to_ids($sqid);
    }

    /**
     * Return the fragment.
     *
     * @param int|string $id
     * @return string
     * @throws dml_exception
     */
    public function get_fragment(int|string $id): string {
        $courseparam = $this->courseparam->courseid_to_param((int) $id);

        $sqid = $this->sqidparam->ids_to_param((int) $id);

        return "$sqid/$courseparam";
    }
}
