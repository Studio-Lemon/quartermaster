<?php

/**
 * Security module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Hardens WordPress by restricting admin access and disabling unnecessary endpoints. */
class Security extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'security';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('admin_init', 'disable_acf_field_editing');
		$this->action('admin_menu', 'hide_admin_pages');
		$this->action('template_redirect', 'maybe_disable_author_page');
		$this->action('wp_dashboard_setup', 'remove_dashboard_widgets');
		$this->filter('rest_endpoints', 'disable_user_rest_endpoint');
		add_filter('xmlrpc_enabled', '__return_false');
		$this->filter('site_status_tests', 'disable_status_tests');
		$this->filter('acf/settings/show_admin', 'edit_acf_admins_capabilities');
		$this->filter('login_errors', 'generic_login_error_message');
	}

	/** Hides admin menu items for non-administrators. */
	public function hide_admin_pages(): void
	{
		$current_user = wp_get_current_user();
		if (! in_array('administrator', $current_user->roles)) {
			remove_submenu_page('themes.php', 'themes.php');
			remove_submenu_page('tools.php', 'export-personal-data.php');
			remove_submenu_page('tools.php', 'erase-personal-data.php');
			remove_submenu_page('options-general.php', 'options-permalink.php');
			remove_submenu_page('options-general.php', 'options-discussion.php');
			remove_submenu_page('options-general.php', 'options-reading.php');
			remove_submenu_page('options-general.php', 'options-writing.php');
			remove_submenu_page('options-general.php', 'options-media.php');
			remove_submenu_page('options-general.php', 'options-media.php');
		}
	}

	/** Restricts ACF field editing to environments where file modifications are allowed. */
	public function edit_acf_admins_capabilities(): bool
	{
		return 'development' == wp_get_environment_type() ? true : false;
	}

	/** Redirects away from ACF field group edit screens when file modification is disallowed. */
	public function disable_acf_field_editing(): void
	{
		if ('development' == wp_get_environment_type()) {
			return;
		}

		$post_id   = isset($_GET['post']) ? absint(wp_unslash($_GET['post'])) : null;
		$post_type = get_post_type($post_id);
		if ('acf-field-group' === $post_type) {
			wp_safe_redirect(admin_url());
			exit;
		}
	}

	/**
	 * Removes theme version and background update checks from Site Health.
	 *
	 * @param array<string, array<string, mixed>> $tests Site Health tests.
	 * @return array<string, array<string, mixed>>
	 */
	public function disable_status_tests(array $tests): array
	{
		unset($tests['direct']['theme_version']);
		unset($tests['async']['background_updates']);
		return $tests;
	}

	/**
	 * Removes the /wp/v2/users endpoint for unauthenticated requests.
	 *
	 * @param array<string, mixed> $endpoints Registered REST endpoints.
	 * @return array<string, mixed>
	 */
	public function disable_user_rest_endpoint(array $endpoints): array
	{
		if (is_user_logged_in()) {
			return $endpoints;
		}
		if (isset($endpoints['/wp/v2/users'])) {
			unset($endpoints['/wp/v2/users']);
		}
		if (isset($endpoints['/wp/v2/users/(?P<id>[\\d]+)'])) {
			unset($endpoints['/wp/v2/users/(?P<id>[\\d]+)']);
		}
		return $endpoints;
	}

	/** Redirects author archive pages to the homepage when no author template exists. */
	public function maybe_disable_author_page(): void
	{
		if (! is_author()) {
			return;
		}
		if (file_exists(get_stylesheet_directory() . '/author.php')) {
			return;
		}
		wp_redirect(get_home_url(), 301);
		exit;
	}

	/** Removes the Llar stats dashboard widget. */
	public function remove_dashboard_widgets(): void
	{
		global $wp_meta_boxes;
		unset($wp_meta_boxes['dashboard']['normal']['high']['llar_stats_widget']);
	}

	/**
	 * Returns a generic error message for invalid username or password attempts.
	 *
	 * @param string $error Default login error message.
	 */
	public function generic_login_error_message(string $error): string
	{
		global $errors;

		if (! $errors instanceof \WP_Error) {
			return $error;
		}

		$err_codes = $errors->get_error_codes();
		if (in_array('invalid_username', $err_codes) || in_array('incorrect_password', $err_codes)) {
			return esc_html__('The username or password is incorrect.', 'quartermaster');
		}
		return $error;
	}
}
