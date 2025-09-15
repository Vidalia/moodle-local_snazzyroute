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
use local_snazzyroute\params\module_param;
use local_snazzyroute\params\section_param;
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
#[snazzy_fragment(name: 'module_fragment', value: '[[section_fragment]]/{module:module}')]
class module_fragment extends section_fragment {

    /**
     * Allow the matched course field to be configured
     *
     * @param sqid_param $sqidparam
     * @param course_param $courseparam
     * @param section_param $sectionparam
     * @param module_param $moduleparam
     */
    public function __construct(
        sqid_param $sqidparam,
        course_param $courseparam,
        section_param $sectionparam,
        /** @var module_param $moduleparam */
        protected readonly module_param $moduleparam
    ) {
        parent::__construct($sqidparam, $courseparam, $sectionparam);
    }

    /**
     * Return the fragment.
     *
     * @param int|string $id
     * @return string
     * @throws dml_exception
     */
    public function get_fragment(int|string $id): string {

        [ $moduleid, $courseid, $sectionid ] = $this->moduleparam->cmid_to_moduleid_courseid_sectionid($id);
        $sqid = $this->sqidparam->ids_to_param($courseid, $sectionid, $moduleid, $id);

        [ , $courseparam, $sectionparam ] = $this->sectionparam->sectionid_to_params($sectionid);
        $modname = $this->moduleparam->moduleid_to_modname($moduleid);
        $moduleparam = $this->moduleparam->module_to_param($modname, $id);

        return "$sqid/$courseparam/$sectionparam/$moduleparam";
    }
}
