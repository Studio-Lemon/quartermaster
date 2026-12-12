<?php

/**
 * Allow SVG module
 *
 * @package quartermaster
 */

namespace quartermaster;

require_once dirname(__DIR__) . '/includes/SvgSanitizer.php';

/**
 * Allows SVG file uploads and sanitises every uploaded SVG.
 *
 * Scripts, event handlers, foreignObject and external references are removed.
 * Files that cannot be parsed or that contain a DOCTYPE are rejected.
 */
class AllowSvg extends Module
{
	/** {@inheritDoc} */
	public function name(): string
	{
		return 'allow-svg';
	}

	/** {@inheritDoc} */
	protected function handle(): void
	{
		$this->filter('upload_mimes', 'allow_svg');
		$this->filter('wp_handle_upload_prefilter', 'sanitize_upload');
		$this->filter('wp_handle_sideload_prefilter', 'sanitize_upload');
	}

	/**
	 * Adds SVG to the list of allowed upload MIME types.
	 *
	 * @param array<string, string> $mimes Allowed MIME types.
	 * @return array<string, string>
	 */
	public function allow_svg(array $mimes): array
	{
		$mimes['svg'] = 'image/svg+xml';
		return $mimes;
	}

	/**
	 * Sanitises an uploaded SVG before WordPress stores it.
	 *
	 * @param array<string, mixed> $file Upload data from $_FILES.
	 * @return array<string, mixed>
	 */
	public function sanitize_upload(array $file): array
	{
		$name = isset($file['name']) && is_string($file['name']) ? $file['name'] : '';
		$type = isset($file['type']) && is_string($file['type']) ? $file['type'] : '';
		$path = isset($file['tmp_name']) && is_string($file['tmp_name']) ? $file['tmp_name'] : '';

		$is_svg = 'image/svg+xml' === $type || 'svg' === strtolower(pathinfo($name, PATHINFO_EXTENSION));
		if (! $is_svg || '' === $path || ! empty($file['error'])) {
			return $file;
		}

		if (! SvgSanitizer::sanitize_file($path)) {
			$file['error'] = __('This SVG file could not be checked for unsafe content and was not uploaded.', 'quartermaster');
		}

		return $file;
	}
}
