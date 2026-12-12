<?php

/**
 * Environment Switcher module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Adds an environment switcher to the admin bar. */
class EnvSwitcher extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'env-switcher';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('admin_bar_menu', 'admin_bar_stage_switcher');
		$this->action('wp_before_admin_bar_render', 'admin_css');
	}

	/**
	 * Add environment switcher to admin bar.
	 *
	 * @param \WP_Admin_Bar $admin_bar WP_Admin_Bar instance.
	 * @return void
	 */
	public function admin_bar_stage_switcher(\WP_Admin_Bar $admin_bar): void
	{
		if (! defined('ENVIRONMENTS') || ! defined('WP_ENV')) {
			return;
		}

		$stages        = maybe_unserialize(ENVIRONMENTS);
		$current_stage = WP_ENV;

		foreach ($stages as $stage => $url) {
			if ($stage === $current_stage) {
				continue;
			}

			$request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';

			if (is_multisite() && is_subdomain_install() && ! is_main_site()) {
				$url = $this->multisite_url($url) . $request_uri;
			} else {
				$url .= $request_uri;
			}

			$admin_bar->add_menu(
				[
					'id'     => 'environment',
					'parent' => 'top-secondary',
					'title'  => ucwords($current_stage),
					'href'   => '#',
					'meta'   => [
						'class' => 'environment-' . sanitize_html_class(strtolower($current_stage)),
					],
				]
			);

			$admin_bar->add_menu(
				[
					'id'     => "stage_$stage",
					'parent' => 'environment',
					'title'  => ucwords($stage),
					'href'   => $url,
				]
			);
		}
	}

	/**
	 * Add custom CSS for environment switcher.
	 *
	 * @return void
	 */
	public function admin_css()
	{
?>
		<style>
			#wp-admin-bar-environment>a:before {
				content: "\f177";
				top: 2px;
			}
		</style>
<?php
	}

	/**
	 * Get multisite URL with proper host replacement.
	 *
	 * @param string $url The target environment URL.
	 * @return string Modified URL with current subsite path.
	 */
	private function multisite_url(string $url): string
	{
		$stage_host   = wp_parse_url($url, PHP_URL_HOST);
		$current_url  = get_home_url(get_current_blog_id());
		$current_host = wp_parse_url($current_url, PHP_URL_HOST);

		if (! is_string($stage_host) || ! is_string($current_host)) {
			return $url;
		}

		$current_url  = str_replace($current_host, $stage_host, $current_url);

		$request_uri = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';

		return rtrim($current_url, '/') . $request_uri;
	}
}
