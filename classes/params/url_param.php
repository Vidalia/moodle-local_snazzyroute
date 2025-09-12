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

use cache;
use context_system;
use core\attribute_helper;
use core\context;
use core_component;
use dml_exception;
use local_snazzyroute\discovery_helper;
use local_snazzyroute\handler\snazzy_route;
use moodle_database;
use ReflectionClass;

/**
 * A URL parameter is a placeholder commonly matched in a snazzy URL. Inheriting classes
 * provide useful methods for:
 * 1. Declaring a snazzy route with a consistent regex for common URL parts (e.g. course and section identifiers)
 * 2. Converting snazzy route placeholders to Moodle ID's
 * 3. Converting Moodle ID's to a snazzy route placeholder
 *
 * For example, the {@see course_param} implementation replaces any URL placeholder with the 'course' format:
 *     #[snazzyroute(
 *         moodleurl: '/course/view.php',
 *         snazzyurls: '/{course:course}'
 *     )]
 * becomes equivalent to:
 *     #[snazzyroute(
 *         moodleurl: '/course/view.php',
 *         snazzyurls: '/{course:[A-Za-z0-9-_]+}'
 *     )]
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[snazzy_placeholder(name: 'plugin', value: '[a-z](?:[a-z0-9_](?!__))*[a-z0-9]+')]
abstract class url_param {

    /**
     * URL parameters map Moodle ID's to URL slugs and back again, which
     * always benefit from caching. In many cases, when the cache is empty
     * it can be pre-warmed to improve perceived performance and reduce
     * the strain on the database.
     *
     * @param moodle_database $database
     * @return void
     */
    public static function prewarm_cache(moodle_database $database): void {
        // No-op.
    }

    /**
     * Get the cache store for this param.
     *
     * @return cache
     */
    final protected static function get_cache(): cache {
        return cache::make('core', 'routes', [ get_called_class() ]);
    }

    /**
     * Search for all instances of the snazzy_placeholder attribute
     *
     * @return array{string: string}
     */
    final public static function discover_placeholders(): array {

        $components = discovery_helper::get_components_with_snazzy_references();

        return array_merge(
            ...array_map(
                self::discover_placeholders_in_component(...),
                $components
            )
        );
    }

    /**
     * Given a plugin component, discover any {@see snazzy_placeholder} instances
     *
     * @param string $component
     * @return array
     * @throws \ReflectionException
     */
    private static function discover_placeholders_in_component(string $component): array {
        $classes = core_component::get_component_classes_in_namespace($component, '');

        $placeholders = [];

        foreach (array_keys($classes) as $classname) {
            $class = new ReflectionClass($classname);

            if ($class->isAbstract()) {
                continue;
            }

            // Does it have a route attribute?
            if (($attribute = attribute_helper::instance($classname, snazzy_placeholder::class)) === null) {
                continue;
            }

            // Shouldn't happen, but this keeps the linter happy.
            if (!($attribute instanceof snazzy_placeholder)) {
                continue;
            }

            $placeholders[$attribute->name] = $attribute->value;
        }

        return $placeholders;
    }
}
