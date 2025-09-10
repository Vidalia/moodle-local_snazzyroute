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

use cache;
use context_system;
use core\router\route_loader as base_route_loader;
use core\router\route_loader_interface;
use core_component;
use DirectoryIterator;
use FilesystemIterator;
use local_snazzyroute\params\url_param;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Slim\App;
use Slim\Interfaces\RouteInterface;
use SplFileInfo;

/**
 * We can't always rely on the {@see \core_component} helper to find us classes -- some classes in third party
 * libraries exist in files with extra code, so trying to load that class directly to reflect on it causes
 * runtime errors.
 * It would be silly to expect even plugin developers who haven't supported local_snazzyroute to update their plugins
 * to improve compatibility. Instead we can focus on the plugins that do support snazzyroute. Rather than querying
 * all loaded classes, we can instead only query classes from components that reference \local_snazzyroute\ somewhere
 * in their codebase.
 *
 * @package    local_snazzyroute
 * @copyright  2025 University of Essex
 * @author     John Maydew {@email jdmayd@essex.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class discovery_helper {

    /**
     * Return an array of names of components that reference local_snazzyroute somewhere in their codebase.
     *
     * @return string[]
     */
    public static function get_components_with_snazzy_references(): array {

        $allcomponents = core_component::get_component_names();
        $components = [];

        foreach ($allcomponents as $component) {

            $directory = core_component::get_component_directory($component);
            if ($directory && self::directory_contains_snazzyroute_reference($directory)) {
                $components[] = $component;
            }

        }

        return $components;

    }

    /**
     * Test if a given directory contains a reference to \local_snazzyroute\
     *
     * @param string $directory
     * @return bool
     */
    private static function directory_contains_snazzyroute_reference(string $directory): bool {

        $directoryiterator = new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS);
        $iterator = new RecursiveIteratorIterator($directoryiterator);

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {

            // Ignore non-php files.
            if (!str_ends_with($file->getBasename(), '.php')) {
                continue;
            }

            // Search for the usage of the local_snazzyroute namespace as a magic string.
            if (str_contains(file_get_contents($file->getRealPath()), '\local_snazzyroute\\')) {
                return true;
            }
        }

        return false;

    }

}
