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

use core\output\core_renderer;
use core\output\renderer_base;
use dml_exception;
use moodle_page;

/**
 * Error page renderer
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class error_page {

    /**
     * Constructor.
     *
     * @param renderer_base|core_renderer $renderer
     * @param moodle_page $page
     */
    public function __construct(
        /** @var renderer_base|core_renderer $renderer */
        protected readonly object $renderer,
        /** @var moodle_page $page */
        protected readonly moodle_page $page
    ) {
    }

    /**
     * Invoke the page by rendering it to a response
     *
     * @param int $httpstatus
     * @return string
     * @throws dml_exception
     */
    public function __invoke(int $httpstatus): string {
        $this->page->add_body_class('limitedwidth');
        $result = $this->renderer->header();
        $result .= get_config('local_snazzyroute', "{$httpstatus}error");
        $result .= $this->renderer->footer();

        return $result;
    }

}
