<?php

/**
 * Plugin Name:        QuarterMaster
 * Plugin URI:         https://studiolemon.nl
 * Description:        A collection of modules to apply theme-agnostic front-end modifications to WordPress.
 * x-release-please-start-version
 * Version:            2.2.1
 * x-release-please-end-version
 * Author:             Studio Lemon
 * Author URI:         https://studiolemon.nl
 * Text Domain:        quartermaster
 * Domain Path:        /languages
 * License:            MIT License
 * License URI:        https://opensource.org/licenses/MIT
 *
 * @package quartermaster
 */

namespace quartermaster;

require 'plugin-update-checker/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

define('QUARTERMASTER_VERSION', '2.2.1'); // x-release-please-version
define('QUARTERMASTER_FILE', __FILE__);

define('QUARTERMASTER_FOLDER', plugin_dir_path(QUARTERMASTER_FILE));
define('QUARTERMASTER_URL', plugin_dir_url(QUARTERMASTER_FILE));

$update_checker = PucFactory::buildUpdateChecker(
	'https://github.com/Levdbas/quartermaster/',
	__FILE__,
	'quartermaster'
);


// Optional: Set the branch that contains the stable release.
$update_checker->setBranch('master');

$update_checker->addFilter(
	'first_check_time',
	function ($unused_timestamp) {
		// Always check for updates 1 hour after the first activation.
		return time() + 3600;
	}
);

require_once __DIR__ . '/modules/Module.php';

/**
 * Load plugin modules.
 *
 * @return void
 */
function load_modules(): void
{
	global $_wp_theme_features;
	$files = glob(__DIR__ . '/modules/*.php');
	if (false === $files) {
		return;
	}
	foreach ($files as $file) {
		$module = 'quartermaster-' . basename($file, '.php');
		if (isset($_wp_theme_features[$module])) {
			Module::store($module, $_wp_theme_features[$module]);
			require_once $file;
			$class = __NAMESPACE__ . '\\' . implode('', array_map('ucfirst', explode('-', basename($file, '.php'))));
			if (class_exists($class)) {
				$instance = new $class();
				if ($instance instanceof Module) {
					$instance->register();
				}
			}
		}
	}
}

add_action('after_setup_theme', __NAMESPACE__ . '\\load_modules', 100);


register_activation_hook(
	__FILE__,
	function () {

		$role = get_role('editor');
		if (null === $role) {
			return;
		}
		$role->add_cap('edit_theme_options');
		$role->add_cap('edit_theme_options');
		$role->add_cap('view_site_health_checks');
		$role->add_cap('manage_options');
		$role->add_cap('rocket_purge_posts', true);
		$role->add_cap('rocket_purge_cache', true);
	}
);


register_deactivation_hook(
	__FILE__,
	function () {

		$role = get_role('editor');
		if (null === $role) {
			return;
		}
		$role->remove_cap('edit_theme_options');
		$role->remove_cap('edit_theme_options');
		$role->remove_cap('view_site_health_checks');
		$role->remove_cap('manage_options');
		$role->remove_cap('rocket_purge_posts');
		$role->remove_cap('rocket_purge_cache');
	}
);
