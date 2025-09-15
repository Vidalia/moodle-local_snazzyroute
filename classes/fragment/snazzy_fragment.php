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

use Attribute;
use core\attribute_helper;
use core_component;
use local_snazzyroute\discovery_helper;
use ReflectionClass;

/**
 * A reusable URL fragment
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[Attribute(Attribute::TARGET_CLASS)]
class snazzy_fragment {

    /**
     * Constructor
     *
     * @param string $name The fragment name
     * @param string $value The replacement value
     */
    public function __construct(
        /** @var string $name */
        public readonly string $name,
        /** @var string $value */
        public readonly string $value
    ) {
    }


    /**
     * Search for all instances of the snazzy_fragment attribute
     *
     * @return snazzy_fragment[]
     */
    final public static function discover_fragments(): array {

        $components = discovery_helper::get_components_with_snazzy_references();

        return array_merge(
            ...array_map(
                self::discover_fragments_in_component(...),
                $components
            )
        );
    }

    /**
     * Given a plugin component, discover any {@see snazzy_fragment} instances
     *
     * @param string $component
     * @return snazzy_fragment[]
     * @throws \ReflectionException
     */
    private static function discover_fragments_in_component(string $component): array {
        $classes = core_component::get_component_classes_in_namespace($component, '');

        $placeholders = [];

        foreach (array_keys($classes) as $classname) {
            $class = new ReflectionClass($classname);

            if ($class->isAbstract()) {
                continue;
            }

            // Does it have a route attribute?
            if (($attribute = attribute_helper::instance($classname, self::class)) === null) {
                continue;
            }

            // Shouldn't happen, but this keeps the linter happy.
            if (!($attribute instanceof snazzy_fragment)) {
                continue;
            }

            $placeholders[] = $attribute;
        }

        return $placeholders;
    }
}
