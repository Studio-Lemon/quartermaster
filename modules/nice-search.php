<?php

/**
 * Nice Search module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Rewrites search URLs to pretty /{base}/{query}/ permalinks. */
class NiceSearch extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'nice-search';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->action('template_redirect', 'redirect');
		$this->filter('wpseo_json_ld_search_url', 'rewrite');
		$this->action('pre_get_posts', 'rankmath_exclude_noindex_from_search');
		$this->action('init', 'custom_search_base', 0);
		$this->action('init', 'custom_search_rewrite_rules', 1);
		$this->filter('rank_math/frontend/title', 'filter_rankmath_title', 11);
	}

	/** Redirects default ?s= searches to the pretty search URL. */
	public function redirect(): void
	{
		global $wp_rewrite, $wp_query;

		if (! isset($wp_rewrite) || ! ($wp_rewrite instanceof \WP_Rewrite)) {
			return;
		}

		if (! $wp_rewrite->get_search_permastruct()) {
			return;
		}

		$search_base = $wp_rewrite->search_base;
		if (empty($search_base)) {
			return;
		}
		$request_uri             = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';
		$has_nice_search_url     = strpos($request_uri, "/{$search_base}/") !== false;
		$starts_with_search_base = strpos($request_uri, "/{$search_base}/") === 0;

		if (is_search() && ! is_admin() && ! $has_nice_search_url) {
			$query_args  = [];
			$add_s_param = (bool) apply_filters('quartermaster/nice-search/add-s-param', false);

			if (isset($_GET['orderby'])) {
				$query_args['orderby'] = sanitize_text_field(wp_unslash($_GET['orderby']));
			}

			if (true === $add_s_param) {
				$query_args['s'] = get_query_var('s');
			}

			$link = add_query_arg($query_args, get_search_link());
			wp_redirect($link);
			exit();
		} elseif (is_404()) {
			$request_uri_check = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])) : '';
			if (strpos($request_uri_check, "/{$search_base}/") === 0) {
				status_header(200);
				$template = locate_template('/search.php');
				load_template($template);
				exit();
			}
		}

		if (! $starts_with_search_base) {
			return;
		}

		$pattern = "#/{$search_base}/([^/]+)(?:/page/(\\d+))?/?#";
		if (! preg_match($pattern, $request_uri, $matches)) {
			return;
		}

		$search_query        = urldecode($matches[1]);
		$paged               = isset($matches[2]) ? intval($matches[2]) : 1;
		$wp_query->is_search = true;
		$wp_query->is_404    = false;
		$wp_query->set('s', $search_query);
		$wp_query->set('paged', $paged);

		status_header(200);
		$template = locate_template('/search.php');
		load_template($template);
		exit();
	}

	/**
	 * Rewrites the Yoast search URL to the pretty format.
	 *
	 * @param string $url Original search URL.
	 */
	public function rewrite(string $url): string
	{
		return str_replace('/?s=', '/search/', $url);
	}

	/**
	 * Excludes noindex posts from search results.
	 *
	 * @param \WP_Query $query Current query.
	 */
	public function rankmath_exclude_noindex_from_search(\WP_Query $query): void
	{

		$skip = (bool)  apply_filters('quartermaster/nice-search/skip-exclude-noindex', false);

		if ($skip) {
			return;
		}

		if ($query->is_main_query() && $query->is_search()) {
			$meta_query   = is_array($query->meta_query) ? $query->meta_query : [];
			$meta_query[] = [
				'relation' => 'OR',
				[
					'key'     => 'rank_math_robots',
					'value'   => 'noindex',
					'compare' => 'NOT LIKE',
				],
				[
					'key'     => 'rank_math_robots',
					'compare' => 'NOT EXISTS',
				],
			];
			$query->set('meta_query', $meta_query);
		}
	}

	/** Sets a custom search base slug via the quartermaster/nice-search/base filter. */
	public function custom_search_base(): void
	{
		$GLOBALS['wp_rewrite']->search_base = apply_filters('quartermaster/nice-search/base', 'search');
	}

	/** Registers the pretty search rewrite rules. */
	public function custom_search_rewrite_rules(): void
	{
		$search_base = apply_filters('quartermaster/nice-search/base', 'search');
		add_rewrite_rule(
			$search_base . '/(.+)/page/?([0-9]{1,})/?$',
			'index.php?s=$matches[1]&paged=$matches[2]',
			'top'
		);
		add_rewrite_rule(
			$search_base . '/(.+)/?$',
			'index.php?s=$matches[1]',
			'top'
		);
	}

	/**
	 * Returns the correct page title on pretty search result pages.
	 *
	 * @param string $title Current page title.
	 */
	public function filter_rankmath_title(string $title): string
	{
		if (is_404() || is_search()) {
			global $wp;

			$search_base = apply_filters('quartermaster/nice-search/base', 'search');

			if (
				isset($wp->request) &&
				($search_base === $wp->request ||
					strpos($wp->request, $search_base . '/') === 0)
			) {
				status_header(200);

				$search_query = get_search_query();
				if (! empty($search_query)) {
					return sprintf(esc_html__('Search results for "%s"', 'quartermaster'), $search_query) . ' - ' . get_bloginfo('name');
				}
				return sprintf(esc_html__('Search', 'quartermaster') . ' - %s', get_bloginfo('name'));
			}
		}
		return $title;
	}
}
