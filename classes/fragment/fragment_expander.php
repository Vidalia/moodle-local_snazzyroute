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

/**
 * A URL fragment
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class fragment_expander {

    /**
     * @var string[]
     */
    private readonly array $regexes;

    /**
     * @var string[]
     */
    private readonly array $replacements;

    /**
     * Constructor
     *
     * @param snazzy_fragment[] $fragments
     */
    public function __construct(array $fragments) {

        $regexes = [];
        $replacements = [];

        foreach ($fragments as $fragment) {
            $regexes[] = '/\[\[' . preg_quote($fragment->name) . '\]\]/';
            $replacements[] = $fragment->value;
        }

        $this->regexes = $regexes;
        $this->replacements = $replacements;
    }

    /**
     * Expands all the fragments in a URL recursively
     *
     * @param string $url
     * @return string
     */
    public function expand_fragments(string $url): string {
        $count = 0;
        do {
            $url = preg_replace(
                pattern: $this->regexes,
                replacement: $this->replacements,
                subject: $url,
                count: $count
            );
        } while ($count > 0);

        return $url;
    }

}
