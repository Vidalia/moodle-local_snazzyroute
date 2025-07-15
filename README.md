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
- **TODO**: Some routes are matched based on URL parameters (see "_/user/view.php?id=1[&course=2]_"). Fastroute only takes the URL path into account

## Configuring

```php
// /path/to/moodle/config.php
$CFG->urlrewriteclass = "\\local_snazzyroute\\rewriter"

// Snazzy routes doesn't do anything unless the router is configured.
// There are additional steps involved in configuring Moodle's router, check the docs.
$CFG->routerconfigured = true;
```

## Implementing custom routes in plugins

Some kind of hook listener probably IDK yet.
