<?php

/**
 * Disable Feeds module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Disables RSS and Atom feeds. */
class DisableFeeds extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'disable-feeds';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('init', 'disable_wp_feeds');
	}

	/** Removes feed links from wp_head and registers the feed disable hook. */
	public function disable_wp_feeds(): void
	{
		remove_action('wp_head', 'feed_links', 2);
		remove_action('wp_head', 'feed_links_extra', 3);
		$this->action('do_feed', 'disable_feeds', 1);
		$this->action('do_feed_rdf', 'disable_feeds', 1);
		$this->action('do_feed_rss', 'disable_feeds', 1);
		$this->action('do_feed_rss2', 'disable_feeds', 1);
		$this->action('do_feed_atom', 'disable_feeds', 1);
	}

	/** Terminates the request for any feed URL. */
	public function disable_feeds(): void
	{
		if ($this->is_admin_request()) {
			return;
		}
		die();
	}
}
