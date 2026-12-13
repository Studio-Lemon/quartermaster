# QuarterMaster

QuarterMaster is a modular WordPress plugin for project-wide defaults that do not belong in a theme: cleanup, security hardening, development helpers, environment switching, admin simplification and search URLs.

Every module is opt-in. You enable a module with `add_theme_support()`, and QuarterMaster loads only the enabled modules during `after_setup_theme`.

## Requirements

- WordPress 6.0 or newer
- PHP 8.3 or newer

## Installation

### From a GitHub release

1. Download `quartermaster.zip` from the [latest release](https://github.com/Studio-Lemon/quartermaster/releases/latest).
2. Upload it under **Plugins > Add New > Upload Plugin**, or unzip it into `wp-content/plugins/`.
3. Activate the plugin.

The plugin then updates itself from this repository's [GitHub releases](https://github.com/Studio-Lemon/quartermaster/releases). No token or account is needed.

### With Composer

Add the repository to your project's `composer.json`:

```json
{
	"repositories": [
		{
			"type": "vcs",
			"url": "https://github.com/Studio-Lemon/quartermaster"
		}
	]
}
```

Then require and activate the package:

```bash
composer require studiolemon/quartermaster
wp plugin activate quartermaster
```

When Composer manages your plugins, turn off the built-in update checker in `wp-config.php` (or `config/application.php` on Bedrock):

```php
define('QUARTERMASTER_DISABLE_UPDATES', true);
```

## Usage

Enable modules from your theme, usually in `functions.php` or the theme setup file:

```php
add_action('after_setup_theme', function () {
	add_theme_support('quartermaster-clean-up');
	add_theme_support('quartermaster-security');
	add_theme_support('quartermaster-theme-helpers');
});
```

### Available modules

| Module                                                  | Theme support key                      | What it does                                                    |
| ------------------------------------------------------- | -------------------------------------- | --------------------------------------------------------------- |
| [Allow SVG](#allow-svg)                                 | `quartermaster-allow-svg`              | Allows sanitised SVG uploads.                                   |
| [Clean Up](#clean-up)                                   | `quartermaster-clean-up`               | Removes default WordPress output and third-party noise.         |
| [Content Lock](#content-lock)                           | `quartermaster-content-lock`           | Locks wp-admin while `CONTENT_LOCK` is `true`.                  |
| [Development Helpers](#development-helpers)             | `quartermaster-development-helpers`    | Adds a migration helper and development-only front-end tools.   |
| [Disable Feeds](#disable-feeds)                         | `quartermaster-disable-feeds`          | Disables feed links and feed endpoints.                         |
| [Disable Posts and Comments](#disable-posts-and-comments) | `quartermaster-disable-posts-comments` | Removes the Posts and/or Comments UI.                           |
| [Disable REST API](#disable-rest-api)                   | `quartermaster-disable-rest-api`       | Restricts selected REST routes to logged-in users.              |
| [Disable Trackbacks](#disable-trackbacks)               | `quartermaster-disable-trackbacks`     | Disables pingbacks and trackbacks.                              |
| [Environment Switcher](#environment-switcher)           | `quartermaster-env-switcher`           | Adds admin bar links between environments.                      |
| [JS to Footer](#js-to-footer)                           | `quartermaster-js-to-footer`           | Moves front-end scripts from the head to the footer.            |
| [Nice Search](#nice-search)                             | `quartermaster-nice-search`            | Turns search URLs into pretty permalinks.                       |
| [Security](#security)                                   | `quartermaster-security`               | Applies hardening and admin restrictions.                       |
| [Theme Helpers](#theme-helpers)                         | `quartermaster-theme-helpers`          | Adds WP Rocket, Action Scheduler and staging helpers.           |

## Modules

### Allow SVG

```php
add_theme_support('quartermaster-allow-svg');
```

Allows SVG files in the media uploader by adding `image/svg+xml` to the allowed MIME types.

Every uploaded SVG is sanitised before WordPress stores it. An allowlist keeps drawing elements and attributes, and removes scripts, event handlers, `foreignObject`, animation elements, external references and unsafe CSS. Files that declare entities, cannot be parsed or are compressed (`.svgz`) are rejected with an error.

### Clean Up

```php
add_theme_support('quartermaster-clean-up');
```

Removes common front-end WordPress output: generator tags, shortlinks, feed links, emoji scripts and styles, oEmbed and REST discovery links, default gallery styles and the Recent Comments widget styles. It also removes a few noisy body classes and points the login logo text and URL to the current site.

It also turns off SearchWP email summaries and applies several Rank Math cleanup and white-label filters.

### Content Lock

```php
add_theme_support('quartermaster-content-lock');
```

Locks wp-admin while `CONTENT_LOCK` is `true`, for example during a large content migration. AJAX requests keep working.

| Constant               | Description                               |
| ---------------------- | ----------------------------------------- |
| `CONTENT_LOCK`         | Set to `true` to lock wp-admin.           |
| `CONTENT_LOCK_MESSAGE` | Optional message shown on the lock screen. |

```php
define('CONTENT_LOCK', true);
define('CONTENT_LOCK_MESSAGE', 'We are updating the site. Please check back later.');
```

| Filter                             | Description                                                      |
| ---------------------------------- | ---------------------------------------------------------------- |
| `quartermaster/content-lock/bypass` | Email addresses or domains that can still use wp-admin. Default: `[]`. |

```php
add_filter('quartermaster/content-lock/bypass', function (): array {
	return [
		'person@example.com',
		'example.com',
		'@example.org',
	];
});
```

### Development Helpers

```php
add_theme_support('quartermaster-development-helpers');
```

Loads the WP Migrate DB helper script in wp-admin. When `WP_ENV` is `development`, it also adds a grid overlay and the [tota11y](https://github.com/Khan/tota11y) accessibility toolkit to the front end.

### Disable Feeds

```php
add_theme_support('quartermaster-disable-feeds');
```

Removes feed links from the document head and disables the RSS, RDF, RSS2 and Atom feed endpoints.

### Disable Posts and Comments

```php
add_theme_support('quartermaster-disable-posts-comments');
```

Removes the Posts and Comments UI from wp-admin and the admin bar. Without options, both are removed. Pass an option to remove only one of them:

```php
add_theme_support('quartermaster-disable-posts-comments', ['posts']);
add_theme_support('quartermaster-disable-posts-comments', ['comments']);
```

### Disable REST API

```php
add_theme_support('quartermaster-disable-rest-api');
```

Restricts REST API routes to logged-in users and removes REST discovery output outside wp-admin. By default, unauthenticated requests to `/` and `/wp/v2/*` are blocked. Routes are matched the same way the REST server matches them: case-insensitive, with duplicate and trailing slashes removed.

| Filter                                          | Description                                                  |
| ----------------------------------------------- | ------------------------------------------------------------ |
| `quartermaster/disable-rest-api/allowed-routes` | Routes that stay available to logged-out users. Default: `[]`. |

```php
add_filter('quartermaster/disable-rest-api/allowed-routes', function (): array {
	return [
		'/contact-form-7/v1/contact-forms/123/feedback',
		'/wp/v2/search',
	];
});
```

### Disable Trackbacks

```php
add_theme_support('quartermaster-disable-trackbacks');
```

Disables trackbacks and pingbacks. It removes XML-RPC pingback support, the `X-Pingback` header and pingback URL, and the trackback rewrite rules, and blocks pingback XML-RPC calls.

### Environment Switcher

```php
add_theme_support('quartermaster-env-switcher');
```

Adds a switcher to the admin bar to jump between environments. Links keep the current path where possible.

| Constant       | Description                                                   |
| -------------- | ------------------------------------------------------------- |
| `ENVIRONMENTS` | Serialized array of environment names and their URLs.         |
| `WP_ENV`       | The current environment. Must match a key in `ENVIRONMENTS`. |

```php
define('ENVIRONMENTS', serialize([
	'development' => 'https://example.test',
	'staging'     => 'https://staging.example.com',
	'production'  => 'https://example.com',
]));
define('WP_ENV', 'development');
```

### JS to Footer

```php
add_theme_support('quartermaster-js-to-footer');
```

Moves front-end scripts out of `wp_head`, so WordPress prints them in the footer.

### Nice Search

```php
add_theme_support('quartermaster-nice-search');
```

Rewrites search URLs from `/?s=query` to `/search/query/`, including paged results. It also adjusts the Yoast and Rank Math search output, and excludes content that Rank Math marks as `noindex` from the results.

| Filter                                         | Description                                                    |
| ---------------------------------------------- | -------------------------------------------------------------- |
| `quartermaster/nice-search/base`               | The search URL base. Default: `search`.                        |
| `quartermaster/nice-search/add-s-param`        | Keeps the original `s` query argument on redirects. Default: `false`. |
| `quartermaster/nice-search/skip-exclude-noindex` | Keeps Rank Math `noindex` content in the results. Default: `false`. |

```php
add_filter('quartermaster/nice-search/base', function (): string {
	return 'zoeken';
});

add_filter('quartermaster/nice-search/add-s-param', '__return_true');
add_filter('quartermaster/nice-search/skip-exclude-noindex', '__return_true');
```

After changing the search base, flush the rewrite rules: visit **Settings > Permalinks** or run `wp rewrite flush`.

### Security

```php
add_theme_support('quartermaster-security');
```

Applies a set of hardening measures and admin restrictions:

- Hides selected admin pages from non-administrators.
- Disables XML-RPC.
- Hides the user REST endpoints from unauthenticated requests.
- Restricts ACF field group editing outside development.
- Removes selected Site Health tests.
- Redirects author archives when the theme has no author template.
- Removes the Llar stats dashboard widget.
- Replaces "invalid username" and "invalid password" login errors with a generic message.

### Theme Helpers

```php
add_theme_support('quartermaster-theme-helpers');
```

Adds operational helpers for WP Rocket, Action Scheduler and staging sites:

- Logged-in users with the `rocket_purge_cache` capability can clear and preload the WP Rocket cache by visiting `https://example.com/?clearthecache`.
- Tunes the WP Rocket preload batch size and timing.
- Includes failed actions in the Action Scheduler cleanup and slows down its async requests.
- Shows an orange staging notice in the admin bar when `WP_ENV` is `staging`.

| Filter                                               | Description                                                     |
| ---------------------------------------------------- | --------------------------------------------------------------- |
| `quartermaster/theme-helpers/clear-cache-capability` | Capability needed for `?clearthecache`. Default: `rocket_purge_cache`. |

## Editor capabilities

On activation, QuarterMaster gives the `editor` role these capabilities, and removes them again on deactivation:

- `edit_theme_options` (menus, widgets, Customizer)
- `view_site_health_checks`
- `rocket_purge_posts` and `rocket_purge_cache` (WP Rocket)

Change the list with the `quartermaster/editor-capabilities` filter. Add the filter in a plugin or mu-plugin, not in your theme, so it also runs when QuarterMaster is activated or deactivated.

```php
add_filter('quartermaster/editor-capabilities', function (array $capabilities): array {
	$capabilities[] = 'edit_users';
	return $capabilities;
});
```

## Upgrading to 3.0

3.0 is the first release from this repository. It requires PHP 8.2 or newer and gets its updates from the GitHub releases here.

## Reporting security issues

Please report security issues privately. See [SECURITY.md](SECURITY.md).

## License

QuarterMaster is released under the [MIT License](LICENSE). It bundles:

- [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker) by Yahnis Elsts, MIT License (`plugin-update-checker/`)
- [tota11y](https://github.com/Khan/tota11y) by Khan Academy, MIT License (`js/tota11y.min.js`)
