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

namespace local_snazzyroute\output;

use local_snazzyroute\rewriter;
use moodle_page;
use moodle_url;
use Override;

/**
 * Some page UI elements are broken because the Moodle URL rewriter isn't used when
 * we do things like $PAGE->set_url. For instance, the tertiary navigation jump menu on the
 * course participants page won't set the active item correctly because it's comparing the
 * snazzy url with the matched original url.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class snazzy_page extends moodle_page {

    /**
     * Ensure the page URL's are the new canonical rewritten URL.
     *
     * @param string|moodle_url $url
     * @param array|null $params
     * @return void
     */
    #[Override]
    public function set_url($url, ?array $params = null): void {
        parent::set_url($url, $params);

        $this->_url = rewriter::url_rewrite($this->_url);
    }

}
