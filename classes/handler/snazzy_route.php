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

namespace local_snazzyroute\handler;

use Attribute;

/**
 * A basic route handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[Attribute(Attribute::TARGET_CLASS)]
class snazzy_route {

    /**
     * @var string[] Array of snazzy URL's mapped by this handler.
     */
    public readonly array $snazzyurls;

    /**
     * Constructor.
     *
     * @param string $moodleurl
     * @param array|string $snazzyurls
     */
    public function __construct(
        /** @var string $moodleurl The Moodle URL mapped by this handler */
        public readonly string $moodleurl,
        array|string $snazzyurls
    ) {
        $this->snazzyurls = is_array($snazzyurls) ? $snazzyurls : [ $snazzyurls ];
    }
}
