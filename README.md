# Snazzy, readable routes for Moodle

Moodle's `url_rewriter` interface can be used to intercept instances of `moodle_url` and rewrite them.
We can combine this functionality with Moodle 4.5's optional router to create SEO optimised, readable
and sensible URL paths for Moodle.

| Original URL style                    | 'Clean' URL style                             |
|:--------------------------------------|-----------------------------------------------|
| `/course/view.php?id=<id>`            | `/course/<shortname:id>`                      |
| `/course/edit.php?id=<id>`            | `/course/<shortname:id>/edit`                 |
| `/course/section.php?id=<sid>`        | `/course/<shortname:id>/<num>-<section-slug>` | 
| `/user/index.php?id=<id>`             | `/course/<shortname:id>/users`                |
| `/user/view.php?id=<uid>&course=<id>` | `/course/<shortname:id>/users/<username:uid>` |
| `/user/view.php?id=<uid>`             | `/users/<username:uid>`                       |
| `/report/view.php?courseid=<id>`      | `/course/<shortname:id>/reports`              |
| `/report/<plugin>/index.php?id=<id>`  | `/course/<shortname:id>/report/<plugin>`      |

This plugin provides a `url_rewriter` to match `moodle_url` paths to a clean URL, and extends Moodle's
`route_loader` interface to match the rewritten URL back to a traditional file path style URL.

Rather than writing our own logic to match a traditional url "_/course/view.php?id=1_" to a clean url "_/course/EG101_"
we can make use of the nikic/FastRoute dispatcher which is now bundled within Moodle to match against a
`moodle_url`.

## Configuring

```php
// /path/to/moodle/config.php
$CFG->urlrewriteclass = "\\local_snazzyroute\\rewriter"

// Snazzy routes doesn't do anything unless the router is configured.
// There are additional steps involved in configuring Moodle's router, check the docs.
$CFG->routerconfigured = true;
```

## Implementing custom routes in plugins

Create a `snazzyroute` class namespace in your plugin:
```
plugin/path/
├─ classes/
│  ├─ snazzyroute/
│  │  ├─ my_route_handler.php
│  │  ├─ another_route_handler.php
```

This namespace should contain at least one class that extends `\local_snazzyroute\route_handler`. It should also have
the `\local_snazzyroute\handler\snazyroute` attribute:

```php
<?php

namespace my_plugin\snazzyroute;

#[\local_snazzyroute\handler\snazzyroute(
    // FastRoute URL patten that matches 'original' moodle_url's. 
    moodleurl: "/plugin/path/index.php"
    // A list of FastRoute patterns that this handler can convert
    // back to 'original' moodle URL's.
    // Can be an array of patterns to match multiple
    snazzyroutes: '/course/{course}/my_plugin/'
)]
class my_route_handler extends \local_snazzyroute\route_handler {
    // Optional helper trait for converting common URL parameters to ID's and back again.
    use \local_snazzyroute\params\course_param;
    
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
