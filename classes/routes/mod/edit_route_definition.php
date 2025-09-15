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

namespace local_snazzyroute\routes\mod;

use core\exception\moodle_exception;
use dml_exception;
use local_snazzyroute\fragment\module_fragment;
use local_snazzyroute\fragment\section_fragment;
use local_snazzyroute\routes\snazzy_route;
use local_snazzyroute\params\context_param;
use local_snazzyroute\params\course_param;
use local_snazzyroute\params\module_param;
use local_snazzyroute\params\section_param;
use local_snazzyroute\params\sqid_param;
use local_snazzyroute\route_definition;
use moodle_url;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Course module settings page
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_route(
    moodleurl: '/course/modedit.php',
    snazzyurls: [
        "/[[section_fragment]]/-/create_activity",
        "/[[module_fragment]]/settings",
    ]
)]
class edit_route_definition extends route_definition {

    /**
     * Constructor.
     *
     * @param section_fragment $sectionfragment
     * @param module_fragment $modulefragment
     */
    public function __construct(
        /** @var section_fragment $sectionfragment */
        private readonly section_fragment $sectionfragment,
        /** @var module_fragment $modulefragment */
        private readonly module_fragment $modulefragment
    ) {
    }

    /**
     * Convert a moodle_url to a snazzy route
     *
     * @param moodle_url $url
     * @param array $vars
     * @return moodle_url
     * @throws dml_exception
     * @throws moodle_exception
     */
    public function to_snazzyroute(moodle_url $url, array $vars = []): moodle_url {

        // Adding a new module.
        if ($url->get_param('add') !== null) {
            $sectionid = (int) $url->get_param('section');
            $fragment = $this->sectionfragment->get_fragment($sectionid);
            return new moodle_url(
                "/$fragment/-/create_activity",
                $this->get_params($url, 'section', 'course')
            );
        }

        // Updating an existing module.
        if (($id = $url->get_param('update')) !== null) {
            $fragment = $this->modulefragment->get_fragment((int) $id);
            return new moodle_url(
                "/$fragment/settings",
                $this->get_params($url, 'update')
            );
        }

        return $url;
    }

    /**
     * Convert a request for a snazzy route back into a moodle_url
     *
     * @param ServerRequestInterface $request
     * @return moodle_url
     * @throws dml_exception
     * @throws moodle_exception
     */
    public function to_moodleurl(ServerRequestInterface $request): moodle_url {

        $params = $request->getQueryParams();
        $this->modulefragment->get_ids($request);
        [ , , $moduleid, $id ] = $this->modulefragment->get_ids($request);

        $params['update'] = $id;
        return new moodle_url("/course/modedit.php", $params);
    }
}
