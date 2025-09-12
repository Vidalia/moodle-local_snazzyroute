# Snazzy, readable routes for Moodle

Moodle's `url_rewriter` interface can be used to intercept instances of `moodle_url` and rewrite them.
We can combine this functionality with Moodle 4.5's optional router to create SEO optimised, readable
and sensible URL paths for Moodle.

This plugin provides a `url_rewriter` to match `moodle_url` paths to a clean URL, and extends Moodle's
`route_loader` interface to match the rewritten URL back to a traditional file path style URL.

Rather than writing our own logic to match a traditional url "_/course/view.php?id=1_" to a clean url "_/course/EG101_"
we can make use of the nikic/FastRoute dispatcher which is now bundled within Moodle to match against a
`moodle_url`.

## Configuring

Add the following configuration values to config.php:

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

Create a route definition

```php
<?php

namespace my_plugin\snazzyroute;

#[\local_snazzyroute\handler\snazzyroute(
    // FastRoute URL patten that matches 'original' moodle_url's. 
    moodleurl: "/plugin/path/index.php"
    // A list of FastRoute patterns that this handler can convert
    // back to 'original' moodle URL's.
    // Can be an array of patterns to match multiple
    snazzyroutes: '/course/{course:course}/my_plugin/'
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

These parameter types can be used in the `\local_snazzyroute\handler\snazzyroute` attribute like so:
```php
#[\local_snazzyroute\handler\snazzyroute(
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
