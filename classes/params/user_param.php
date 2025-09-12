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

/**
 * A user url parameter uses the :user format name.
 * It can either be the magic value 'me', which maps to the currently logged in user, if available,
 * or an anonymised identifier that mangles the user's ID.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_placeholder(name: 'user', value: '(?:me|[^/-]+)')]
class user_param extends sqid_param {

    /**
     * Userid to URL param
     *
     * @param int|string $userid
     * @return string
     */
    public function userid_to_param(int|string $userid = -1): string {
        global $USER;

        if ($userid === -1 || $userid == $USER->id) {
            return 'me';
        }

        return $this->ids_to_param($userid);
    }

    /**
     * User URL param to userid
     *
     * @param string $userparam
     * @return int
     */
    public function param_to_userid(string $userparam): int {
        global $USER;

        if ($userparam === 'me') {
            return (int) $USER->id;
        }

        return $this->param_to_ids($userparam)[0];
    }
}
