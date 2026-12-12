=== QuarterMaster ===
Contributors: levdbas
Requires at least: 5.0
Tested up to: 7.0
Requires PHP: 8.2
Stable tag: 2.2.1 // x-release-please-version

A collection of modules to apply theme-agnostic front-end modifications to WordPress.

== Description ==
* **Cleaner WordPress markup**

  `add_theme_support('quartermaster-clean-up');`

* **Adds a toggleble Bootstrap overlay and adds tota11y.js**

  `add_theme_support('quartermaster-development-helpers');`

* **Disable RSS feeds**

`add_theme_support('quartermaster-disable-feeds');`

* **Disable default posts and comments in WP backend**

  `add_theme_support('quartermaster-disable-posts-comments');`

* **Disable REST API**

  `add_theme_support('quartermaster-disable-rest-api');`

* **Disable trackbacks**

  `add_theme_support('quartermaster-disable-trackbacks');`

* **Environment switcher**

`add_theme_support('quartermaster-env-switcher');`


/**
 * Environments
 * Add these lines to config/application.php and change the URL\'s.
 */
$envs = [
    'development' => 'http://example.dev',
    'staging'     => 'http://example-staging.com',
    'production'  => 'http://example.com'
];

Config::define('ENVIRONMENTS', $envs);


* **Move all JS to the footer**

  `add_theme_support('quartermaster-js-to-footer');`

* **Convert search results from `/?s=query` to `/search/query/`**

  `add_theme_support('quartermaster-nice-search');`

* **Enhance security**

`add_theme_support('quartermaster-security');`

* **Theme helpers**

`add_theme_support('quartermaster-security');`

And in a format you can copy & paste into your theme:

/**
 * Enable features from QuarterMaster when plugin is activated
 */
add_theme_support('quartermaster-clean-up');
add_theme_support('quartermaster-development-helpers');
add_theme_support('quartermaster-disable-feeds');
add_theme_support('quartermaster-disable-posts-comments');
add_theme_support('quartermaster-disable-rest-api');
add_theme_support('quartermaster-disable-trackbacks');
add_theme_support('quartermaster-env-switcher');
add_theme_support('quartermaster-js-to-footer');
add_theme_support('quartermaster-nice-search');
add_theme_support('quartermaster-security');
add_theme_support('quartermaster-theme-helpers');


== Installation ==
You can install this plugin via the command-line

===  via Command-line ===

If you\'re using Composer to manage WordPress, add QuarterMaster to your project\'s dependencies.

1. Add our custom repo to your composer.json

{
    \"type\": \"composer\",
    \"url\": \"https://packagist.studiolemon.nl/satispress/\"
}


2. Add the plugin with the following command

composer require satispress/quartermaster


Then activate the plugin via [wp-cli](http://wp-cli.org/commands/plugin/activate/).

wp plugin activate quartermaster
