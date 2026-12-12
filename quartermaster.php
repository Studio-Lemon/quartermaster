<?php

/**
 * Plugin Name:        QuarterMaster
 * Plugin URI:         https://github.com/Studio-Lemon/quartermaster
 * Description:        A collection of modules to apply theme-agnostic front-end modifications to WordPress.
 * x-release-please-start-version
 * Version:            3.0.0
 * x-release-please-end-version
 * Requires at least:  6.0
 * Requires PHP:       8.2
 * Author:             Studio Lemon
 * Author URI:         https://studiolemon.nl
 * Text Domain:        quartermaster
 * Domain Path:        /languages
 * License:            MIT
 * License URI:        https://opensource.org/licenses/MIT
 * Update URI:         https://github.com/Studio-Lemon/quartermaster
 *
 * @package quartermaster
 */

namespace quartermaster;

use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

if (! defined('ABSPATH')) {
	exit;
}

define('QUARTERMASTER_VERSION', '3.0.0'); // x-release-please-version
define('QUARTERMASTER_FILE', __FILE__);

define('QUARTERMASTER_FOLDER', plugin_dir_path(QUARTERMASTER_FILE));
define('QUARTERMASTER_URL', plugin_dir_url(QUARTERMASTER_FILE));

/**
 * Check GitHub releases of Studio-Lemon/quartermaster for updates.
 *
 * Define QUARTERMASTER_DISABLE_UPDATES as true to switch this off, for example
 * when you install the plugin through Composer.
 *
 * @return void
 */
function register_update_checker(): void
{
	if (defined('QUARTERMASTER_DISABLE_UPDATES') && QUARTERMASTER_DISABLE_UPDATES) {
		return;
	}

	require_once __DIR__ . '/plugin-update-checker/plugin-update-checker.php';

	$update_checker = PucFactory::buildUpdateChecker(
		'https://github.com/Studio-Lemon/quartermaster/',
		QUARTERMASTER_FILE,
		'quartermaster'
	);

	$update_checker->setBranch('main');

	$api = $update_checker->getVcsApi();
	if (is_object($api) && method_exists($api, 'enableReleaseAssets')) {
		$api->enableReleaseAssets('/quartermaster\.zip($|[?&#])/i');
	}

	$update_checker->addFilter(
		'first_check_time',
		function ($unused_timestamp) {
			// Always check for updates 1 hour after the first activation.
			return time() + 3600;
		}
	);
}

register_update_checker();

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

/**
 * Capabilities Quartermaster gives to the editor role.
 *
 * Change the list with the `quartermaster/editor-capabilities` filter.
 *
 * @return array<int, string>
 */
function editor_capabilities(): array
{
	$capabilities = [
		'edit_theme_options',
		'view_site_health_checks',
		'rocket_purge_posts',
		'rocket_purge_cache',
	];

	$capabilities = apply_filters('quartermaster/editor-capabilities', $capabilities);

	return array_values(array_filter((array) $capabilities, 'is_string'));
}

/**
 * Give the editor role the Quartermaster capabilities.
 *
 * @return void
 */
function add_editor_capabilities(): void
{
	$role = get_role('editor');
	if (null === $role) {
		return;
	}
	foreach (editor_capabilities() as $capability) {
		$role->add_cap($capability);
	}
}

/**
 * Remove the Quartermaster capabilities from the editor role.
 *
 * @return void
 */
function remove_editor_capabilities(): void
{
	$role = get_role('editor');
	if (null === $role) {
		return;
	}
	foreach (editor_capabilities() as $capability) {
		$role->remove_cap($capability);
	}
}

/**
 * Run once per site after the plugin version changes.
 *
 * Versions before 3.0.0 gave editors `manage_options`, which lets them change
 * every site setting, including the default role for new users. This takes it
 * away again, unless the `quartermaster/editor-capabilities` filter adds it.
 *
 * @return void
 */
function maybe_upgrade(): void
{
	$installed = (string) get_option('quartermaster_version', '0');
	if (QUARTERMASTER_VERSION === $installed) {
		return;
	}

	if (version_compare($installed, '3.0.0', '<')) {
		$role = get_role('editor');
		if (null !== $role && ! in_array('manage_options', editor_capabilities(), true)) {
			$role->remove_cap('manage_options');
		}
	}

	add_editor_capabilities();
	update_option('quartermaster_version', QUARTERMASTER_VERSION);
}

add_action('init', __NAMESPACE__ . '\\maybe_upgrade', 1);

register_activation_hook(
	__FILE__,
	function () {
		add_editor_capabilities();
		update_option('quartermaster_version', QUARTERMASTER_VERSION);
	}
);

register_deactivation_hook(
	__FILE__,
	function () {
		remove_editor_capabilities();
		delete_option('quartermaster_version');
	}
);
