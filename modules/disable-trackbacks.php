<?php

/**
 * Disable Trackbacks module
 *
 * You can enable/disable this feature in functions.php (or app/setup.php if you're using Sage):
 * add_theme_support('quartermaster-disable-trackbacks');
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Disables trackbacks and pingbacks. */
class DisableTrackbacks extends Module
{
	/** Module slug. */
	public function name(): string
	{
		return 'disable-trackbacks';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->filter('xmlrpc_methods', 'filter_xmlrpc_method');
		$this->filter('wp_headers', 'filter_headers');
		$this->filter('rewrite_rules_array', 'filter_rewrites');
		$this->filter('bloginfo_url', 'kill_pingback_url', 10, 2);
		$this->action('xmlrpc_call', 'kill_xmlrpc');
	}

	/**
	 * Removes the pingback.ping method from allowed XMLRPC methods.
	 *
	 * @param array<string, string> $methods Registered XMLRPC methods.
	 * @return array<string, string>
	 */
	public function filter_xmlrpc_method(array $methods): array
	{
		unset($methods['pingback.ping']);
		return $methods;
	}

	/**
	 * Strips the X-Pingback header from responses.
	 *
	 * @param array<string, string> $headers Response headers.
	 * @return array<string, string>
	 */
	public function filter_headers(array $headers): array
	{
		if (isset($headers['X-Pingback'])) {
			unset($headers['X-Pingback']);
		}
		return $headers;
	}

	/**
	 * Removes trackback rewrite rules.
	 *
	 * @param array<string, string> $rules Rewrite rules.
	 * @return array<string, string>
	 */
	public function filter_rewrites(array $rules): array
	{
		foreach ($rules as $rule => $rewrite) {
			if (preg_match('/trackback\/\?\$$/i', $rule)) {
				unset($rules[$rule]);
			}
		}
		return $rules;
	}

	/**
	 * Returns an empty string for the pingback URL.
	 *
	 * @param string $output Bloginfo output.
	 * @param string $show   Requested info type.
	 */
	public function kill_pingback_url(string $output, string $show): string
	{
		if ('pingback_url' === $show) {
			$output = '';
		}
		return $output;
	}

	/**
	 * Kills the request if a pingback XMLRPC call is made.
	 *
	 * @param string $action XMLRPC action being called.
	 */
	public function kill_xmlrpc(string $action): void
	{
		if ('pingback.ping' === $action) {
			wp_die('Pingbacks are not supported', 'Not Allowed!', ['response' => 403]);
		}
	}
}
