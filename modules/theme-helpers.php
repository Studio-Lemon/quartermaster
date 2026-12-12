<?php

/**
 * Theme Helpers module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Provides WP Rocket cache helpers and staging environment notifications. */
class ThemeHelpers extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'theme-helpers';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('init', 'clear_cache_listener');
		$this->filter('rocket_preload_cache_pending_jobs_cron_rows_count', 'preload_batch_size');
		$this->filter('rocket_preload_pending_jobs_cron_interval', 'preload_cron_interval');
		$this->filter('rocket_preload_delay_between_requests', 'preload_requests_delay');
		$this->action('admin_bar_menu', 'notify_staging_message', 999);

		add_filter(
			'action_scheduler_default_cleaner_statuses',
			function ($statuses) {
				$statuses[] = 'failed';
				return $statuses;
			}
		);

		add_filter(
			'action_scheduler_pastdue_actions_min',
			function () {
				return 5;
			}
		);

		add_filter(
			'action_scheduler_async_request_sleep_seconds',
			function ($sleep) {
				return 10;
			}
		);
	}

	/**
	 * Clears WP Rocket cache and triggers a sitemap preload when ?clearthecache is present.
	 *
	 * Only users with the `rocket_purge_cache` capability can do this. Change the
	 * capability with the `quartermaster/theme-helpers/clear-cache-capability` filter.
	 */
	public function clear_cache_listener(): void
	{
		if (! isset($_GET['clearthecache'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$capability = (string) apply_filters('quartermaster/theme-helpers/clear-cache-capability', 'rocket_purge_cache');
		if (! current_user_can($capability)) {
			return;
		}

		if (function_exists('rocket_clean_domain')) {
			\rocket_clean_domain();
		}

		if (function_exists('run_rocket_sitemap_preload')) {
			\run_rocket_sitemap_preload();
		}
	}

	/**
	 * Returns the number of URLs WP Rocket preloads per batch.
	 *
	 * @param int $value Current batch size.
	 */
	public function preload_batch_size(int $value): int
	{
		return 30;
	}

	/**
	 * Returns the WP Rocket preload cron interval in seconds.
	 *
	 * @param int $interval Current interval in seconds.
	 */
	public function preload_cron_interval(int $interval): int
	{
		return 120;
	}

	/**
	 * Returns the delay between WP Rocket preload requests in microseconds.
	 *
	 * @param int $delay_between Current delay in microseconds.
	 */
	public function preload_requests_delay(int $delay_between): int
	{
		$seconds       = 0.6;
		$delay_between = (int) ($seconds * 1000000);
		return $delay_between;
	}

	/**
	 * Adds a staging environment notice to the admin bar.
	 *
	 * @param \WP_Admin_Bar $wp_adminbar Admin bar instance.
	 */
	public function notify_staging_message(\WP_Admin_Bar $wp_adminbar): void
	{
		if (! defined('WP_ENV') || WP_ENV !== 'staging') {
			return;
		}

		$wp_adminbar->add_node(
			[
				'id'    => 'staging',
				'title' => __('NB! Staging environment.', 'quartermaster'),
			]
		);
		?>
		<style>
			#wpadminbar {
				background: #d27e00 !important;
			}
		</style>
		<?php
	}
}
