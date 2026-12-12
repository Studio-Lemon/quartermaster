<?php

/**
 * Content Lock module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Locks wp-admin to allowlisted users when the CONTENT_LOCK constant is enabled. */
class ContentLock extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'content-lock';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		if (! defined('CONTENT_LOCK') || CONTENT_LOCK !== true) {
			return;
		}

		$this->action('admin_init', 'maintenance');
		$this->action('admin_notices', 'content_lock_notice');
		$this->action('network_admin_notices', 'content_lock_notice');
		$this->filter('login_message', 'content_lock_login_notice');
	}

	/**
	 * Determine if content lock should be bypassed for the current user.
	 *
	 * @since  1.0
	 * @return bool
	 */
	private function should_bypass_content_lock(): bool
	{
		$user = wp_get_current_user();

		if (! is_object($user) || empty($user->user_email)) {
			return false;
		}

		$email      = strtolower(trim((string) $user->user_email));
		$email_parts = explode('@', $email);
		$domain      = $email_parts[1] ?? '';

		/**
		 * Filters the allowlist of email addresses and domains that can bypass content lock.
		 *
		 * @example
		 * ```php
		 * add_filter('quartermaster/content-lock/bypass', function () {
		 *     return ['name@example.com', 'example.com', '@example.org'];
		 * });
		 * ```
		 * @since  2.0
		 * @return string[] Array of allowlisted email addresses and domains.
		 */
		$allowlist  = (array) apply_filters('quartermaster/content-lock/bypass', []);

		foreach ($allowlist as $entry) {
			$entry = strtolower(trim((string) $entry));

			if ('' === $entry) {
				continue;
			}

			if (str_starts_with($entry, '@')) {
				$allowed_domain = ltrim($entry, '@');

				if ('' !== $allowed_domain && $domain === $allowed_domain) {
					return true;
				}

				continue;
			}

			if (! str_contains($entry, '@')) {
				if ($domain === $entry) {
					return true;
				}

				continue;
			}

			if ($email === $entry) {
				return true;
			}
		}

		return false;
	}

	/**
	 *
	 * Display an always-visible admin notice while content lock is active.
	 * This is only shown when the content lock is active and the current user is logged in because their account is on the allowlist.
	 *
	 * @hooked admin_notices
	 * @hooked network_admin_notices
	 *
	 * @since  1.0
	 * @return void
	 */
	public function content_lock_notice(): void
	{
		$title = __('Content lock is active', 'quartermaster');

		printf(
			'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
			esc_html($title),
			esc_html__('Only allowlisted email addresses/domains can access wp-admin right now.', 'quartermaster')
		);
	}

	/**
	 * Prepend a content lock notice to the login screen message.
	 *
	 * Warn users that the content lock is active and only allowlisted email addresses/domains can access wp-admin.
	 *
	 * @since  2.1
	 * @param  string $message Existing login screen message markup.
	 * @return string
	 */
	public function content_lock_login_notice(string $message): string
	{
		$title  = __('Content lock is active', 'quartermaster');

		$active_theme = wp_get_theme();
		$author_url   = esc_url($active_theme->get('AuthorURI'));
		$author       = esc_html($active_theme->get('Author'));

		$body         = defined('CONTENT_LOCK_MESSAGE') ? (string) CONTENT_LOCK_MESSAGE : '';

		if ('' === trim($body)) {
			$body = sprintf(
				__('Your website is currently in content-lock modus. This is probably because of a large feature update. Please contact your webdevelopment partner <a target="_blank" href="%1$s">%2$s</a> for more information.', 'quartermaster'),
				$author_url,
				$author
			);
		}

		$notice = sprintf(
			'<div class="message"><strong>%s</strong> <p>%s</p></div>',
			esc_html($title),
			wp_kses_post($body)
		);

		return $notice . $message;
	}

	/**
	 * Enable maintenance mode to lock content.
	 *
	 * When the content lock is active, this method will short-circuit the request and display a maintenance mode message.
	 * This effectively puts the site into a read-only mode for non-allowlisted users.
	 *
	 * @since  1.0
	 * @return void
	 */
	public function maintenance(): void
	{
		if (wp_doing_ajax()) {
			return;
		}

		if ($this->should_bypass_content_lock()) {
			return;
		}

		$active_theme = wp_get_theme();
		$author_url   = esc_url($active_theme->get('AuthorURI'));
		$author       = esc_html($active_theme->get('Author'));
		$title        = __('Website &rsaquo; Content lock', 'quartermaster');
		$body         = defined('CONTENT_LOCK_MESSAGE') ? (string) CONTENT_LOCK_MESSAGE : '';

		if ('' === trim($body)) {
			$body = sprintf(
				__('Your website is currently in content-lock modus. This is probably because of a large feature update. Please contact your webdevelopment partner <a target="_blank" href="%1$s">%2$s</a> for more information.', 'quartermaster'),
				$author_url,
				$author
			);
		}

		$message = '<h1>' . esc_html($title) . '<br></h1><p>' . $body . '</p>';
		wp_die(wp_kses_post($message), esc_html($title));
	}
}
