<?php

/**
 * SVG sanitiser
 *
 * @package quartermaster
 */

// The DOM extension uses camelCase property names.
// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase

namespace quartermaster;

/**
 * Cleans SVG markup with an allowlist of elements and attributes.
 *
 * Removes scripts, event handlers, foreignObject, external references and
 * anything else that is not on the list. Rejects files that declare entities,
 * so XXE and entity expansion never reach the parser.
 */
class SvgSanitizer
{
	/** The SVG namespace. Elements in any other namespace are removed. */
	private const SVG_NAMESPACE = 'http://www.w3.org/2000/svg';

	/** Elements that are kept. Compared in lowercase. */
	private const ELEMENTS = [
		'a',
		'circle',
		'clippath',
		'defs',
		'desc',
		'ellipse',
		'feblend',
		'fecolormatrix',
		'fecomponenttransfer',
		'fecomposite',
		'feconvolvematrix',
		'fediffuselighting',
		'fedisplacementmap',
		'fedistantlight',
		'fedropshadow',
		'feflood',
		'fefunca',
		'fefuncb',
		'fefuncg',
		'fefuncr',
		'fegaussianblur',
		'feimage',
		'femerge',
		'femergenode',
		'femorphology',
		'feoffset',
		'fepointlight',
		'fespecularlighting',
		'fespotlight',
		'fetile',
		'feturbulence',
		'filter',
		'g',
		'image',
		'line',
		'lineargradient',
		'marker',
		'mask',
		'metadata',
		'path',
		'pattern',
		'polygon',
		'polyline',
		'radialgradient',
		'rect',
		'stop',
		'style',
		'svg',
		'switch',
		'symbol',
		'text',
		'textpath',
		'title',
		'tspan',
		'use',
		'view',
	];

	/** Attributes that are kept. Compared in lowercase, with namespace prefix. */
	private const ATTRIBUTES = [
		'accent-height',
		'accumulate',
		'additive',
		'alignment-baseline',
		'amplitude',
		'ascent',
		'azimuth',
		'basefrequency',
		'baseline-shift',
		'begin',
		'bias',
		'by',
		'class',
		'clip',
		'clip-path',
		'clip-rule',
		'clippathunits',
		'color',
		'color-interpolation',
		'color-interpolation-filters',
		'color-profile',
		'color-rendering',
		'cx',
		'cy',
		'd',
		'dx',
		'dy',
		'diffuseconstant',
		'direction',
		'display',
		'divisor',
		'dominant-baseline',
		'dur',
		'edgemode',
		'elevation',
		'end',
		'exponent',
		'fill',
		'fill-opacity',
		'fill-rule',
		'filter',
		'filterunits',
		'flood-color',
		'flood-opacity',
		'font-family',
		'font-size',
		'font-size-adjust',
		'font-stretch',
		'font-style',
		'font-variant',
		'font-weight',
		'fx',
		'fy',
		'g1',
		'g2',
		'glyph-name',
		'glyphref',
		'gradienttransform',
		'gradientunits',
		'height',
		'href',
		'id',
		'image-rendering',
		'in',
		'in2',
		'intercept',
		'k',
		'k1',
		'k2',
		'k3',
		'k4',
		'kernelmatrix',
		'kernelunitlength',
		'kerning',
		'keypoints',
		'keysplines',
		'keytimes',
		'lang',
		'lengthadjust',
		'letter-spacing',
		'lighting-color',
		'limitingconeangle',
		'local',
		'marker-end',
		'marker-mid',
		'marker-start',
		'markerheight',
		'markerunits',
		'markerwidth',
		'mask',
		'maskcontentunits',
		'maskunits',
		'max',
		'media',
		'method',
		'min',
		'mode',
		'name',
		'numoctaves',
		'offset',
		'opacity',
		'operator',
		'order',
		'orient',
		'orientation',
		'origin',
		'overflow',
		'paint-order',
		'path',
		'pathlength',
		'patterncontentunits',
		'patterntransform',
		'patternunits',
		'points',
		'pointsatx',
		'pointsaty',
		'pointsatz',
		'preservealpha',
		'preserveaspectratio',
		'primitiveunits',
		'r',
		'radius',
		'refx',
		'refy',
		'repeatcount',
		'repeatdur',
		'requiredfeatures',
		'restart',
		'result',
		'role',
		'rotate',
		'rx',
		'ry',
		'scale',
		'seed',
		'shape-rendering',
		'specularconstant',
		'specularexponent',
		'spreadmethod',
		'startoffset',
		'stddeviation',
		'stitchtiles',
		'stop-color',
		'stop-opacity',
		'stroke',
		'stroke-dasharray',
		'stroke-dashoffset',
		'stroke-linecap',
		'stroke-linejoin',
		'stroke-miterlimit',
		'stroke-opacity',
		'stroke-width',
		'style',
		'surfacescale',
		'systemlanguage',
		'tabindex',
		'tablevalues',
		'targetx',
		'targety',
		'text-anchor',
		'text-decoration',
		'text-rendering',
		'textlength',
		'transform',
		'transform-origin',
		'type',
		'u1',
		'u2',
		'unicode',
		'values',
		'vector-effect',
		'version',
		'vert-adv-y',
		'vert-origin-x',
		'vert-origin-y',
		'viewbox',
		'visibility',
		'width',
		'word-spacing',
		'wrap',
		'writing-mode',
		'x',
		'x1',
		'x2',
		'xchannelselector',
		'xlink:href',
		'xlink:title',
		'xml:space',
		'xmlns',
		'xmlns:xlink',
		'y',
		'y1',
		'y2',
		'ychannelselector',
		'z',
		'zoomandpan',
		'aria-hidden',
		'aria-label',
		'aria-labelledby',
		'aria-describedby',
	];

	/** Attributes that may point somewhere. Only local fragments (#id) and raster data URIs pass. */
	private const URL_ATTRIBUTES = ['href', 'xlink:href'];

	/** Values that are never allowed in attributes or style sheets. */
	private const BLOCKED_VALUE = '/(?:java|vb)script\s*:|data\s*:\s*(?!image\/(?:png|jpe?g|gif|webp)[;,])|expression\s*\(|@import|-moz-binding|behavior\s*:/i';

	/** Matches url(...) references that are not local fragments. */
	private const EXTERNAL_URL = '/url\(\s*(?![\'"]?#)/i';

	/**
	 * Sanitises SVG markup.
	 *
	 * @param string $svg Raw SVG markup.
	 * @return string|null Clean markup, or null when the file is not a usable SVG.
	 */
	public static function sanitize(string $svg): ?string
	{
		// Compressed SVG (svgz) is not supported.
		if (str_starts_with($svg, "\x1f\x8b")) {
			return null;
		}

		// Editors such as Illustrator add a plain public DOCTYPE; drop it. A DOCTYPE
		// with an internal subset can declare entities (XXE, entity expansion), so
		// any file that still has one, or declares an entity, is rejected.
		$svg = (string) preg_replace('/<!DOCTYPE[^>\[]*>/i', '', $svg, 1);
		if (false !== stripos($svg, '<!DOCTYPE') || false !== stripos($svg, '<!ENTITY')) {
			return null;
		}

		$document = new \DOMDocument();
		$document->preserveWhiteSpace = true;
		$document->strictErrorChecking = false;

		$previous = libxml_use_internal_errors(true);
		$loaded   = $document->loadXML($svg, LIBXML_NONET | LIBXML_COMPACT);
		libxml_clear_errors();
		libxml_use_internal_errors($previous);

		if (! $loaded || null === $document->documentElement || 'svg' !== strtolower($document->documentElement->localName ?? '')
			|| ! self::is_allowed_element($document->documentElement)) {
			return null;
		}

		self::clean_node($document->documentElement);

		$output = $document->saveXML($document->documentElement);

		return false === $output ? null : '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $output . "\n";
	}

	/**
	 * Sanitises an SVG file in place.
	 *
	 * @param string $path Path to the file.
	 * @return bool False when the file could not be read, cleaned or written.
	 */
	public static function sanitize_file(string $path): bool
	{
		$svg = file_get_contents($path); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if (false === $svg) {
			return false;
		}

		$clean = self::sanitize($svg);
		if (null === $clean) {
			return false;
		}

		return false !== file_put_contents($path, $clean); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	/**
	 * Removes disallowed children and attributes from a node, recursively.
	 *
	 * @param \DOMElement $element Element to clean.
	 */
	private static function clean_node(\DOMElement $element): void
	{
		self::clean_attributes($element);

		// Copy the list first; removing nodes while iterating a live list skips nodes.
		$children = [];
		foreach ($element->childNodes as $child) {
			$children[] = $child;
		}

		foreach ($children as $child) {
			if ($child instanceof \DOMElement) {
				if (! self::is_allowed_element($child)) {
					$element->removeChild($child);
					continue;
				}
				if ('style' === strtolower($child->localName ?? '') && self::is_blocked_css((string) $child->textContent)) {
					$element->removeChild($child);
					continue;
				}
				self::clean_node($child);
				continue;
			}

			if ($child instanceof \DOMProcessingInstruction || $child instanceof \DOMEntityReference) {
				$element->removeChild($child);
			}
		}
	}

	/**
	 * Whether an element is on the allowlist and in the SVG namespace (or none).
	 *
	 * @param \DOMElement $element Element to check.
	 */
	private static function is_allowed_element(\DOMElement $element): bool
	{
		$namespace = $element->namespaceURI;
		if (null !== $namespace && '' !== $namespace && self::SVG_NAMESPACE !== $namespace) {
			return false;
		}

		return in_array(strtolower((string) $element->localName), self::ELEMENTS, true);
	}

	/**
	 * Removes attributes that are not on the allowlist or carry unsafe values.
	 *
	 * @param \DOMElement $element Element to clean.
	 */
	private static function clean_attributes(\DOMElement $element): void
	{
		$attributes = [];
		foreach ($element->attributes ?? [] as $attribute) {
			$attributes[] = $attribute;
		}

		foreach ($attributes as $attribute) {
			if (! $attribute instanceof \DOMAttr) {
				continue;
			}

			$name  = strtolower($attribute->nodeName);
			$value = (string) $attribute->value;

			$allowed = in_array($name, self::ATTRIBUTES, true) || str_starts_with($name, 'data-');

			if ($allowed && in_array($name, self::URL_ATTRIBUTES, true)) {
				$allowed = self::is_allowed_url($value);
			} elseif ($allowed && ('style' === $name || self::contains_url($value))) {
				$allowed = ! self::is_blocked_css($value);
			} elseif ($allowed) {
				$allowed = ! preg_match(self::BLOCKED_VALUE, self::normalize_value($value));
			}

			if (! $allowed) {
				$element->removeAttributeNode($attribute);
			}
		}
	}

	/**
	 * Whether an href points to a local fragment or an inline raster image.
	 *
	 * @param string $value Attribute value.
	 */
	private static function is_allowed_url(string $value): bool
	{
		$value = self::normalize_value($value);

		if (str_starts_with($value, '#')) {
			return true;
		}

		return (bool) preg_match('/^data:image\/(?:png|jpe?g|gif|webp);base64,[a-z0-9+\/=\s]+$/i', $value);
	}

	/**
	 * Whether a value contains a url() reference.
	 *
	 * @param string $value Attribute value.
	 */
	private static function contains_url(string $value): bool
	{
		return false !== stripos($value, 'url');
	}

	/**
	 * Whether CSS (a style attribute or element) contains anything unsafe or external.
	 *
	 * @param string $css CSS text.
	 */
	private static function is_blocked_css(string $css): bool
	{
		$css = self::normalize_value($css);

		return (bool) preg_match(self::BLOCKED_VALUE, $css) || (bool) preg_match(self::EXTERNAL_URL, $css);
	}

	/**
	 * Decodes CSS escapes and strips whitespace and control characters that
	 * browsers ignore, so obfuscated values are caught.
	 *
	 * @param string $value Raw value.
	 */
	private static function normalize_value(string $value): string
	{
		// CSS escapes such as \6a avascript.
		$value = (string) preg_replace_callback(
			'/\\\\([0-9a-f]{1,6})\s?/i',
			fn ($matches) => mb_chr((int) hexdec($matches[1]), 'UTF-8') ?: '',
			$value
		);
		$value = str_replace('\\', '', $value);

		// CSS comments.
		$value = (string) preg_replace('#/\*.*?\*/#s', '', $value);

		// Control characters and whitespace inside a scheme (java\tscript:).
		$value = (string) preg_replace('/[\x00-\x20\x7f]+/', '', $value);

		return trim($value);
	}
}
