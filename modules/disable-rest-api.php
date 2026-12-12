<?php

/**
 * Disable REST API module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Restricts REST API access to logged-in users. */
class DisableRestApi extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'disable-rest-api';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		if ($this->is_admin_request()) {
			return;
		}

		remove_action('xmlrpc_rsd_apis', 'rest_output_rsd');
		remove_action('template_redirect', 'rest_output_link_header', 11);
		remove_action('wp_head', 'rest_output_link_wp_head', 10);
		$this->filter('rest_authentication_errors', 'restrict_rest_api');
	}

	/**
	 * Blocks unauthenticated REST requests to protected routes.
	 *
	 * @param \WP_Error|bool|null $result Current authentication status.
	 * @return \WP_Error|bool|null
	 */
	public function restrict_rest_api(\WP_Error|bool|null $result): \WP_Error|bool|null
	{
		if (true === $result || is_wp_error($result)) {
			return $result;
		}

		if (is_user_logged_in()) {
			return $result;
		}

		$rest_route = $this->normalize_route($this->requested_route());

		$allowed_routes = (array) apply_filters('quartermaster/disable-rest-api/allowed-routes', []);
		$allowed_routes = array_map(fn ($route) => $this->normalize_route((string) $route), $allowed_routes);

		if (in_array($rest_route, $allowed_routes, true)) {
			return $result;
		}

		$disallowed_routes = ['/', '/wp/v2/*'];

		foreach ($disallowed_routes as $disallowed_route) {
			if ($this->is_disallowed_route($disallowed_route, $rest_route)) {
				return new \WP_Error('rest_not_logged_in', __('Quartermaster - Rest not available due to restrictions.', 'quartermaster'), ['status' => 403]);
			}
		}

		return $result;
	}

	/**
	 * Returns the REST route of the current request.
	 */
	private function requested_route(): string
	{
		$wp = $GLOBALS['wp'] ?? null;
		if ($wp instanceof \WP && isset($wp->query_vars['rest_route']) && is_string($wp->query_vars['rest_route'])) {
			return $wp->query_vars['rest_route'];
		}

		return '/';
	}

	/**
	 * Normalises a route the way the REST server matches it: case-insensitive,
	 * one leading slash, no duplicate or trailing slashes.
	 *
	 * @param string $route Route to normalise.
	 */
	private function normalize_route(string $route): string
	{
		$route = strtolower($route);
		$route = (string) preg_replace('#/+#', '/', '/' . $route);

		return '/' === $route ? $route : untrailingslashit($route);
	}

	/**
	 * Checks whether a requested route matches a disallowed pattern.
	 *
	 * @param string $disallowed_route Disallowed route pattern, supports trailing /*.
	 * @param string $rest_route       Actual requested route.
	 */
	private function is_disallowed_route(string $disallowed_route, string $rest_route): bool
	{
		if (strpos($disallowed_route, '*') !== false) {
			$base_route       = str_replace('/*', '', $disallowed_route);
			$pattern          = str_replace('\\*', '.*', preg_quote($disallowed_route, '#'));
			return (bool) preg_match('#^' . $pattern . '$#i', $rest_route) || $rest_route === $base_route;
		}
		return $rest_route === $disallowed_route;
	}
}
