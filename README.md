# QuarterMaster

QuarterMaster is a modular WordPress plugin for project-wide defaults that should not live in a theme. It collects small, theme-agnostic modules for cleanup, security hardening, development helpers, environment switching, admin simplification, search URL handling, and operational helpers.

Modules are opt-in. Enable the features you need with `add_theme_support()`, and QuarterMaster loads only those modules during `after_setup_theme`.

## Requirements

- WordPress 5.0 or newer.
- PHP 8.0 or newer.

## Installation

When using Composer to manage WordPress plugins, add the Studio Lemon package repository to your project and require the package:

```json
{
  "type": "composer",
  "url": "https://packagist.studiolemon.nl/satispress/"
}
```

```bash
composer require satispress/quartermaster
wp plugin activate quartermaster
```

## Enabling Modules

Enable modules from your theme, usually in `functions.php` or the theme setup file:

```php
add_action('after_setup_theme', function () {
	add_theme_support('quartermaster-clean-up');
	add_theme_support('quartermaster-security');
	add_theme_support('quartermaster-theme-helpers');
});
```

Available module keys are listed below. Some modules also accept options or constants.

## Global Behavior

QuarterMaster registers a GitHub update checker for this plugin. On activation, it gives the `editor` role a few operational capabilities, including theme options, Site Health access, general options access, and WP Rocket cache purge capabilities. On deactivation, those capabilities are removed again.

## Modules

### Allow SVG

```php
add_theme_support('quartermaster-allow-svg');
```

Allows SVG files in the WordPress media uploader by adding `image/svg+xml` to the allowed upload MIME types.

### Clean Up

```php
add_theme_support('quartermaster-clean-up');
```

Cleans up common front-end WordPress output such as generator tags, shortlinks, feed links, emoji scripts/styles, oEmbed discovery links, REST discovery links, default gallery styles, and recent comments widget styles. It also removes a few noisy body classes and changes the login logo text and URL to use the current site.

This module also disables SearchWP email summaries and enables several Rank Math cleanup/whitelabel filters.

### Content Lock

```php
add_theme_support('quartermaster-content-lock');
```

Locks wp-admin when `CONTENT_LOCK` is set to `true`. AJAX requests still work. The lock screen can use a custom message through `CONTENT_LOCK_MESSAGE`.

```php
define('CONTENT_LOCK', true);
define('CONTENT_LOCK_MESSAGE', 'Custom message shown on the lock screen.');
```

Filters:

- `quartermaster/content-lock/bypass` lets specific email addresses or domains bypass the lock.

```php
add_filter('quartermaster/content-lock/bypass', function (): array {
	return [
		'person@example.com',
		'example.com',
		'@studiolemon.nl',
	];
});
```

### Development Helpers

```php
add_theme_support('quartermaster-development-helpers');
```

Enqueues the WP Migrate DB helper script in wp-admin. When `WP_ENV` is `development`, it also loads the front-end grid helper and tota11y accessibility helper.

### Disable Feeds

```php
add_theme_support('quartermaster-disable-feeds');
```

Removes feed links from the document head and disables RSS, RDF, RSS2, and Atom feed endpoints.

### Disable Posts and Comments

```php
add_theme_support('quartermaster-disable-posts-comments');
```

Removes Posts and Comments UI from wp-admin and the admin bar. With no options, both are removed. Pass options to disable only posts or only comments.

```php
add_theme_support('quartermaster-disable-posts-comments', ['posts']);
add_theme_support('quartermaster-disable-posts-comments', ['comments']);
add_theme_support('quartermaster-disable-posts-comments', ['posts', 'comments']);
```

### Disable REST API

```php
add_theme_support('quartermaster-disable-rest-api');
```

Restricts selected REST API routes to logged-in users and removes REST discovery output outside wp-admin. By default, unauthenticated requests to `/` and `/wp/v2/*` are blocked.

Filters:

- `quartermaster/disable-rest-api/allowed-routes` keeps specific REST routes available to logged-out users.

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

Disables trackbacks and pingbacks by removing XML-RPC pingback support, hiding the `X-Pingback` header and pingback URL, removing trackback rewrite rules, and blocking pingback XML-RPC calls.

### Environment Switcher

```php
add_theme_support('quartermaster-env-switcher');
```

Adds an admin bar switcher between configured environments. It uses `ENVIRONMENTS` for the available targets and `WP_ENV` for the current environment. Links keep the current request path where possible.

```php
$envs = [
	'development' => 'https://example.test',
	'staging'     => 'https://staging.example.com',
	'production'  => 'https://example.com',
];

define('ENVIRONMENTS', serialize($envs));
define('WP_ENV', 'development');
```

### JS to Footer

```php
add_theme_support('quartermaster-js-to-footer');
```

Moves front-end scripts out of `wp_head` so WordPress prints them in the footer instead.

### Nice Search

```php
add_theme_support('quartermaster-nice-search');
```

Rewrites search URLs from `/?s=query` to `/{search-base}/query/`, supports paged search URLs, adjusts Yoast and Rank Math search output, and excludes Rank Math `noindex` content from search results.

Filters:

- `quartermaster/nice-search/base` changes the search URL base. Default: `search`.
- `quartermaster/nice-search/add-s-param` keeps the original `s` query argument on redirects. Default: `false`.

```php
add_filter('quartermaster/nice-search/base', function (): string {
	return 'zoeken';
});

add_filter('quartermaster/nice-search/add-s-param', '__return_true');
```

After changing the search base, flush rewrite rules by visiting Settings > Permalinks or running `wp rewrite flush`.

### Security

```php
add_theme_support('quartermaster-security');
```

Applies a collection of hardening and admin restrictions: hides selected admin pages for non-administrators, disables XML-RPC, hides unauthenticated user REST endpoints, restricts ACF field group editing outside development, removes selected Site Health tests, redirects author archives when no author template exists, removes the Llar stats dashboard widget, and replaces invalid username/password login errors with a generic message.

### Theme Helpers

```php
add_theme_support('quartermaster-theme-helpers');
```

Adds operational helpers for WP Rocket, Action Scheduler, and staging environments. It can clear and preload WP Rocket cache through `?clearthecache`, adjusts WP Rocket preload batch size/timing, includes failed actions in Action Scheduler cleanup, slows Action Scheduler async requests, and adds an orange staging notice to the admin bar when `WP_ENV` is `staging`.

```text
https://example.com/?clearthecache
```

## Quick Reference

| Module                     | Theme support key                      | Main behavior                                                     |
| -------------------------- | -------------------------------------- | ----------------------------------------------------------------- |
| Allow SVG                  | `quartermaster-allow-svg`              | Allows SVG uploads.                                               |
| Clean Up                   | `quartermaster-clean-up`               | Removes default WordPress output and selected third-party noise.  |
| Content Lock               | `quartermaster-content-lock`           | Locks wp-admin while `CONTENT_LOCK` is true.                      |
| Development Helpers        | `quartermaster-development-helpers`    | Adds admin migration helper and development-only front-end tools. |
| Disable Feeds              | `quartermaster-disable-feeds`          | Disables feed links and feed endpoints.                           |
| Disable Posts and Comments | `quartermaster-disable-posts-comments` | Removes Posts and/or Comments UI.                                 |
| Disable REST API           | `quartermaster-disable-rest-api`       | Restricts selected REST routes to authenticated users.            |
| Disable Trackbacks         | `quartermaster-disable-trackbacks`     | Disables pingbacks and trackbacks.                                |
| Environment Switcher       | `quartermaster-env-switcher`           | Adds admin bar links between environments.                        |
| JS to Footer               | `quartermaster-js-to-footer`           | Moves front-end scripts from the head to the footer.              |
| Nice Search                | `quartermaster-nice-search`            | Converts search URLs to pretty permalinks.                        |
| Security                   | `quartermaster-security`               | Applies hardening and admin restrictions.                         |
| Theme Helpers              | `quartermaster-theme-helpers`          | Adds WP Rocket, Action Scheduler, and staging helpers.            |
