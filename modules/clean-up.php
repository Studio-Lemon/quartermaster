<?php

/**
 * Clean Up module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Removes unnecessary wp_head output and cleans body classes. */
class CleanUp extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'clean-up';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('init', 'head_cleanup');
		add_filter('the_generator', '__return_false');
		$this->filter('body_class', 'body_class');
		add_filter('searchwp/email_summaries/disabled', '__return_true');

		foreach (
			[
				'rank_math/whitelabel',
				'rank_math/link/remove_class',
				'rank_math/sitemap/remove_credit',
				'rank_math/frontend/remove_credit_notice',
			] as $hook
		) {
			add_filter($hook, '__return_true');
		}
	}

	/** Removes unnecessary items from wp_head. */
	public function head_cleanup(): void
	{
		if ($this->is_admin_request()) {
			return;
		}

		remove_action('wp_head', 'feed_links_extra', 3);
		remove_action('wp_head', 'rsd_link');
		remove_action('wp_head', 'wlwmanifest_link');
		remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
		remove_action('wp_head', 'wp_generator');
		remove_action('wp_head', 'wp_shortlink_wp_head', 10);
		remove_action('wp_head', 'print_emoji_detection_script', 7);
		remove_action('admin_print_scripts', 'print_emoji_detection_script');
		remove_action('wp_print_styles', 'print_emoji_styles');
		remove_action('admin_print_styles', 'print_emoji_styles');
		remove_action('wp_head', 'wp_oembed_add_discovery_links');
		remove_action('wp_head', 'wp_oembed_add_host_js');
		remove_action('wp_head', 'rest_output_link_wp_head', 10);
		remove_filter('the_content_feed', 'wp_staticize_emoji');
		remove_filter('comment_text_rss', 'wp_staticize_emoji');
		remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
		add_filter('use_default_gallery_style', '__return_false');
		add_filter('emoji_svg_url', '__return_false');
		add_filter('show_recent_comments_widget_style', '__return_false');
	}

	/**
	 * Removes default page template and home ID body classes.
	 *
	 * @param array<string> $classes Body classes.
	 * @return array<string>
	 */
	public function body_class(array $classes): array
	{
		$home_id_class  = 'page-id-' . get_option('page_on_front');
		$remove_classes = [
			'page-template-default',
			$home_id_class,
		];
		$classes        = array_diff($classes, $remove_classes);
		return $classes;
	}
}


/**
 * Change the WordPress login header to the blog name
 *
 * @return string
 */
add_filter(
	'login_headertext',
	function () {
		return get_bloginfo('name');
	}
);

/**
 * Change the WordPress login header URL to the home URL
 *
 * @return string
 */
add_filter(
	'login_headerurl',
	function () {
		return get_home_url();
	}
);
