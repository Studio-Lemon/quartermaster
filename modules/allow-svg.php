<?php

/**
 * Allow SVG module
 *
 * @package quartermaster
 */

namespace quartermaster;

/** Allows SVG file uploads. */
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
}
