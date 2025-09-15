# Snazzy, readable routes for Moodle

Snazzy URL's provides a way of mapping Moodle's traditional .php URL's into more modern,
human-readable URL's.

These cleaner URL's provide a few benefits:
1. Human-readable URL's are easier for people to understand
2. Cleaner URL's improve Search Engine Optimization (SEO)
3. Hierarchical URL's can be manipulated by users for quick navigation.


| Name                | Original URL                     | Snazzy URL                            |
|---------------------|----------------------------------|---------------------------------------|
| Course view         | /course/view.php?id=1            | /APcq/tc101                           |
| View course section | /course/section.php?id=3         | /d5Ef/tc101/general                   |
| View forum          | /mod/forum/view.php?id=1         | /w75fBytg/tc101/general/announcements |
| Course participants | /user/index.php?id=1             | /APcq/tc101/-/participants            |
| Course logs report  | /report/log/index.php?courseid=1 | /APcq/tc101/-/reports/log             |

These routes make use of a [sqid](https://sqids.org/) to encode and decode all the ID's that make up the URL's
hierarchy. In the example above, `w75fBytg` in the view forum URL encodes four different ID's in the same order
they appear in the URL: The course, the section, the module type, and finally the individual module instance.

This means that snazzy URL's can be directly manipulated by the user to some degree with sensible results.
`/w75fBytg/tc101` is also a valid URL for the TC101 course, because the sqid still encodes the course ID.



## Installation

**This plugin is currently offered as an Alpha version, and is not recommended for production sites**.

**Recommended**: You should have either the `bcmath` or `gmp` extension installed to make use of sqids
in the URL's, otherwise a basic fallback will be used.

Install the plugin by cloning this repository into the `local/` directory within Moodle:
```shell
git clone https://github.com/Vidalia/moodle-local_snazzyroute.git /path/to/moodle/local/snazzyroute
```

Don't forget to `chown -R` and `chmod -R` the directory to ensure the webserver can access the files.

You will also need to modify your config.php:

```php
// Tell Moodle to use the snazzy URL rewriter to rewrite outputted URL's
$CFG->urlrewriteclass = "\\local_snazzyroute\\rewriter"

// Snazzy routes doesn't do anything unless the router is configured.
// There are additional steps involved in configuring Moodle's router, check the docs.
$CFG->routerconfigured = true;

// We also need to make sure that the moodle $PAGE URL's are rewritten
$CFG->moodlepageclass = '\local_snazzyroute\output\snazzy_page';
$CFG->moodlepageclassfile = __DIR__ . "/local/snazzyroute/classes/output/snazzy_page.php";
```

Optionally, but recommended, add the following to the top of config.php, **before**
the `global $CFG` declaration:
```php
// Prevent warnings from being emitted when the plugin handles a route that uses
// require('config.php'); rather than require_once('config.php');
if (defined('IN_SNAZZY_HANDLER')) {
    return;
}

global $CFG;
```

## Implementing custom routes in plugins

Snazzyroute uses an auto-discovery system to load routes, placeholders, and URL fragments. 
To extend the plugin, you need to create classes in your plugin's `classes/` directory with
the appropriate annotations.

### Creating route definitions

A route definition maps a single "traditional" Moodle URL with one or more snazzy equivalents,
and vice versa:

```php
<?php

namespace my_plugin\snazzyroute;

#[\local_snazzyroute\routes\snazzyroute(
    // FastRoute URL patten that matches 'original' moodle_url's. 
    moodleurl: "/plugin/path/index.php"
    // A list of FastRoute patterns that this handler can convert
    // back to 'original' moodle URL's.
    // Can be an array of patterns to match multiple
    snazzyroutes: '/{sqid:sqid}/{course:course}/my_plugin/'
)]
class my_route_definition extends \local_snazzyroute\route_definition {

    /**
     * Dependencies in constructors are injected by Moodle's DI framework.
     *
     * @param sqid_param $sqid
     * @param course_param $courseparam
     */
    public function __construct(
        /** @var sqid_param $sqid */
        private readonly sqid_param $sqid,
        /** @var course_param $courseparam */
        private readonly course_param $courseparam
    ) {
    }
    
    /**
     * This function takes an 'original' moodle_url, as well as any matched params,
     * and returns a cleaned URL. This cleaned URL then replaces the original in
     * page output in links, image, and resource URL's
     * 
     * @param moodle_url $url Original URL
     * @param array $vars If the snazzyroute::moodleurl contains URL parameters, any
     *                    matched parameters are provided here
     * @return moodle_url The cleaned URL
     */
    public function to_snazzyroute(moodle_url $url, array $vars = []): moodle_url {
    }

    /**
     * This function takes a ServerRequestInterface when the router matches any of
     * the snazzyroutes defined in the attribute, and turns it back into the
     * 'original' moodle_url.
     *  
     * @param ServerRequestInterface $request The parsed incoming request
     * @return moodle_url An 'original' style Moodle URL.
     */
    public function to_moodleurl(ServerRequestInterface $request): moodle_url {
    }
    
}
```

### Parameters and Fragments

Many URL fragments are repeated. For example the `/{sqid}/{course}` prefix. These fragments can be placed
into URL definitions by surrounding the fragment name with double brackets:
```php
#[\local_snazzyroute\routes\snazzyroute(
    moodleurl: "/plugin/path/index.php"
    snazzyroutes: '/[[course_fragment]]/-/my_plugin/'
)]
```
Fragments don't include leading or trailing slashes.

You can write your own reusable fragments by adding the `\local_snazzyroute\fragment\snazzy_fragment` attribute
to a helper class that extends `\local_snazzyroute\fragment\url_fragment`:
```php
#[\local_snazzyroute\fragment\snazzy_fragment(
    name: 'my_fragment',
    value: '{sqid:sqid}/{course:course}')
]
class course_fragment extends \local_snazzyroute\fragment\url_fragment {

    /**
     * Return the fragment.
     *
     * @param int|string $id
     * @return string
     * @throws dml_exception
     */
    public function get_fragment(int|string $id): string {
        return "my/fragment/path";
    }
```

There are a number of reusable URL parameter types available that can be used in the route
definition strings. When the routes are loaded, these strings are simply replaced with their
regex equivalent.

| Name       | Description                                 |
|------------|---------------------------------------------|
| `:course`  | Matches a course identifier                 |
| `:section` | Matches a section name                      |
| `:module`  | Matches a Module name                       |
| `:user`    | Matches a user identifier                   |
| `:sqid`    | Matches a hashid/[sqid](https://sqids.org/) |

These parameter types can be used in the `\local_snazzyroute\routes\snazzyroute` attribute like so:
```php
#[\local_snazzyroute\routes\snazzyroute(
    moodleurl: "/plugin/path/index.php"
    snazzyroutes: [
        '/{identifier:sqid}/{courseid:course}/{sectionname:section}'
        '/-/{useridentifier:user}'
    ]
)]
```

You can create your own custom parameter by creating a class that uses the
`\local_snazzyroute\params\snazzy_placeholder` attribute, which is autodiscovered.
```php

#[\local_snazzyroute\params\snazzy_placeholder(
    // The name of the placeholder. This is what you provide in the route
    // definition, e.g. {param:placeholder}
    name: "placeholder",
    // This is the replacement value, which should be a regex. The placeholder
    // string in the route definition is replaced with this regex, and uses
    // forward slashes "/" as the regex delimiters.
    value: "[a-z][0-9]+"
)]
final class my_param {

    // You don't need to implement anything in this class, but it's
    // recommended to create some helper methods to convert between
    // your parameter and an internal ID in route definitions that use it.

    public function my_param_to_id(string $param): int { ... }
    public function id_to_my_param(int $id): string { ... }

}

```
