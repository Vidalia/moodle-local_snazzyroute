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
use Sqids\SqidsInterface;

/**
 * Request handler
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_placeholder(name: 'sqid', value: '[^/-]+')]
class sqid_param extends url_param {

    /**
     * Constructor.
     *
     * @param SqidsInterface $sqids
     */
    public function __construct(
        /** @var SqidsInterface $sqids */
        private readonly SqidsInterface $sqids
    ) {
    }

    /**
     * Encodes numbers as a parameter
     *
     * @param int ...$id
     * @return string
     */
    public function ids_to_param(int ...$id): string {
        return $this->sqids->encode($id);
    }

    /**
     * Decodes a param into numbers
     *
     * @param string $param
     * @return array
     */
    public function param_to_ids(string $param): array {
        return $this->sqids->decode($param);
    }
}
