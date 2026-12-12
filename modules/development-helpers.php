<?php

/**
 * Development Helpers module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Enqueues development tools and the migrate-DB helper script. */
class DevelopmentHelpers extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'development-helpers';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('admin_enqueue_scripts', 'migrate_db_helper');

		if (! defined('WP_ENV') || WP_ENV !== 'development') {
			return;
		}

		$this->action('wp_enqueue_scripts', 'helper_assets');
		$this->action('wp_footer', 'helper_grid');
	}

	/** Renders the CSS grid overlay in the footer. */
	public function helper_grid(): void
	{
		include_once QUARTERMASTER_FOLDER . 'views/helper-grid.php';
	}

	/** Enqueues the WP Migrate DB helper script in the admin. */
	public function migrate_db_helper(): void
	{
		wp_enqueue_script(
			'quartermaster-migrate-db-helper',
			QUARTERMASTER_URL . 'js/migrate-db-helper.js',
			[],
			QUARTERMASTER_VERSION,
			true
		);
	}

	/** Enqueues tota11y and the grid helper scripts on the front end. */
	public function helper_assets(): void
	{
		wp_enqueue_script('quartermaster', QUARTERMASTER_URL . 'js/tota11y.min.js', [], QUARTERMASTER_VERSION, true);
		wp_enqueue_script('quartermasters-grid', QUARTERMASTER_URL . 'js/helper-grid.js', [], QUARTERMASTER_VERSION, true);
	}
}
