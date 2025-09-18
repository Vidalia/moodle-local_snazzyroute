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

namespace local_snazzyroute;

use core\exception\coding_exception;
use core\hook\di_configuration;
use core\router\route_loader_interface;
use RuntimeException;
use Sqids\Sqids;
use Sqids\SqidsInterface;
use function DI\get;
use local_snazzyroute\route_loader as snazzy_route_loader;

/**
 * Snazzy URL rewriter
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class di {

    /**
     * Configure dependencies
     *
     * @param di_configuration $hook
     * @return void
     */
    public static function configure(di_configuration $hook): void {
        global $CFG;
        require_once("$CFG->dirroot/local/snazzyroute/vendor/autoload.php");

        $hook->add_definition(
            id: route_loader_interface::class,
            definition: get(snazzy_route_loader::class)
        );

        $hook->add_definition(
            id: \core\router::class,
            definition: get(snazzy_router::class)
        );

        if (empty($CFG->local_snazzyroute_id_alphabet)) {
            $CFG->local_snazzyroute_id_alphabet = 'RBXpuHSA0JTmxOfdb8yZgPIQrc6zG1LDowNUhaistl7F9nvK2j3eE4qWkM5YVC';
        }
        if (str_contains($CFG->local_snazzyroute_id_alphabet, '-')) {
            throw new coding_exception('Sqids alphabet must not include the \'-\' hyphen character');
        }

        $hook->add_definition(
            id: SqidsInterface::class,
            definition: function() use ($CFG) {
                try {
                    return new Sqids($CFG->local_snazzyroute_id_alphabet, 4, []);
                } catch (RuntimeException) {
                    return new class implements SqidsInterface {

                        /**
                         * Simple, dumb encoding
                         *
                         * @param int[] $numbers
                         * @return string
                         */
                        public function encode(array $numbers): string {
                            $id = implode(',', $numbers);
                            return rtrim(strtr(base64_encode($id), '+/', '-_'), '=');
                        }

                        /**
                         * Dumb, simple decoding
                         *
                         * @param string $id
                         * @return int[]
                         */
                        public function decode(string $id): array {
                            $ids = base64_decode(str_pad(strtr($id, '-_', '+/'), strlen($id) % 4, '=', STR_PAD_RIGHT));
                            return array_map(intval(...), explode(',', $ids));
                        }
                    };
                }
            }
        );

    }

}
