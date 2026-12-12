<?php

/**
 * Disable Posts and Comments module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Removes posts and/or comments UI from the admin. */
class DisablePostsComments extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'disable-posts-comments';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->filter('manage_pages_columns', 'remove_pages_count_columns');
		$this->action('admin_bar_menu', 'clean_admin_bar', 999);
		$this->action('admin_menu', 'clean_admin_menu');
	}

	/** Removes posts and/or comments menu pages based on options. */
	public function clean_admin_menu(): void
	{
		$options = $this->options();
		if (empty($options) || in_array('comments', $options, true)) {
			remove_menu_page('edit-comments.php');
		}
		if (empty($options) || in_array('posts', $options, true)) {
			remove_menu_page('edit.php');
		}
	}

	/**
	 * Removes the comments column from the pages list table.
	 *
	 * @param array<string, string> $defaults Column definitions.
	 * @return array<string, string>
	 */
	public function remove_pages_count_columns(array $defaults): array
	{
		$options = $this->options();
		if (empty($options) || in_array('comments', $options, true)) {
			unset($defaults['comments']);
		}
		return $defaults;
	}

	/**
	 * Removes posts and/or comments nodes from the admin bar.
	 *
	 * @param \WP_Admin_Bar $admin_bar Admin bar instance.
	 */
	public function clean_admin_bar(\WP_Admin_Bar $admin_bar): void
	{
		$options = $this->options();
		if (empty($options) || in_array('comments', $options, true)) {
			$admin_bar->remove_node('comments');
		}
		if (empty($options) || in_array('posts', $options, true)) {
			$admin_bar->remove_node('new-post');
		}
	}
}
