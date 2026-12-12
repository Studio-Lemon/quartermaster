=== QuarterMaster ===
Contributors: studiolemon, levdbas
Tags: cleanup, security, rest-api, svg, search
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 8.2
Stable tag: 2.2.1 // x-release-please-version
License: MIT
License URI: https://opensource.org/licenses/MIT

A collection of modules to apply theme-agnostic front-end modifications to WordPress.

== Description ==

QuarterMaster collects small, theme-agnostic modules for cleanup, security hardening, development helpers, environment switching, admin simplification and search URLs. Modules are opt-in: enable the ones you need with add_theme_support() in your theme.

* Clean up WordPress markup: `quartermaster-clean-up`
* Sanitised SVG uploads: `quartermaster-allow-svg`
* Lock wp-admin during large updates: `quartermaster-content-lock`
* Grid overlay and tota11y in development: `quartermaster-development-helpers`
* Disable feeds: `quartermaster-disable-feeds`
* Disable posts and/or comments: `quartermaster-disable-posts-comments`
* Restrict the REST API to logged-in users: `quartermaster-disable-rest-api`
* Disable trackbacks and pingbacks: `quartermaster-disable-trackbacks`
* Environment switcher in the admin bar: `quartermaster-env-switcher`
* Move scripts to the footer: `quartermaster-js-to-footer`
* Pretty search URLs (`/search/query/`): `quartermaster-nice-search`
* Security hardening: `quartermaster-security`
* WP Rocket, Action Scheduler and staging helpers: `quartermaster-theme-helpers`

Example:

    add_action('after_setup_theme', function () {
        add_theme_support('quartermaster-clean-up');
        add_theme_support('quartermaster-security');
        add_theme_support('quartermaster-theme-helpers');
    });

Full documentation, options and filters: https://github.com/Studio-Lemon/quartermaster

== Installation ==

1. Download quartermaster.zip from https://github.com/Studio-Lemon/quartermaster/releases/latest
2. Upload it under Plugins > Add New > Upload Plugin and activate it.
3. Enable the modules you need in your theme.

The plugin updates itself from the GitHub releases. With Composer, require studiolemon/quartermaster from the GitHub repository and define QUARTERMASTER_DISABLE_UPDATES as true.

== Upgrade Notice ==

= 3.0.0 =
Editors no longer get the manage_options capability. Use the quartermaster/editor-capabilities filter to add it back.
