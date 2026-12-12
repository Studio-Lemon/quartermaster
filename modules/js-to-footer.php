<?php

/**
 * JS to Footer module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Moves enqueued scripts from wp_head to the footer. */
class JsToFooter extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'js-to-footer';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('wp_enqueue_scripts', 'js_to_footer');
	}

	/** Dequeues scripts from wp_head so WordPress re-enqueues them in the footer. */
	public function js_to_footer(): void
	{
		if ($this->is_admin_request()) {
			return;
		}
		remove_action('wp_head', 'wp_print_scripts');
		remove_action('wp_head', 'wp_print_head_scripts', 9);
		remove_action('wp_head', 'wp_enqueue_scripts', 1);
	}
}
