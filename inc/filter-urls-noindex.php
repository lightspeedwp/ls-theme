<?php
/**
 * Tells search engines not to index taxonomy-filter result URLs.
 *
 * The ls-plugin taxonomy filter (Work and Blog) links to URLs such as
 * `/work/?query-0-page=1&filter-0-project-group=woocommerce`. Those URLs show the same listing as the
 * clean page with some cards hidden, so they add nothing to search. Yoast already points their
 * canonical at the clean page; this adds `noindex` as a second safety net. `follow` stays, so links
 * on the page are still crawled.
 *
 * Only the query-string KEYS are read (never the values), and nothing is output, so there is nothing
 * to sanitise or escape. If Yoast SEO is not active the filter never runs.
 *
 * @package ls-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checks whether the current request is a taxonomy-filter URL.
 *
 * @return bool True when any query-string key looks like `filter-{n}-{taxonomy}`.
 */
function ls_theme_is_filter_url() {
	// Read-only check of the key names on a front-end GET request; no form is processed here.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	foreach ( array_keys( $_GET ) as $ls_param ) {
		if ( is_string( $ls_param ) && preg_match( '/^filter-\d+-/', $ls_param ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Sets the robots directive to noindex on taxonomy-filter URLs.
 *
 * Mirrors what Yoast does for its own noindex pages: the directives that only apply to indexable
 * pages (snippet and image preview limits) are dropped.
 *
 * @param array $robots The meta robots values, keyed by directive.
 * @return array
 */
function ls_theme_noindex_filter_urls( $robots ) {
	if ( ! is_array( $robots ) || is_admin() || ! ls_theme_is_filter_url() ) {
		return $robots;
	}

	$robots['index'] = 'noindex';

	unset(
		$robots['imageindex'],
		$robots['archive'],
		$robots['snippet'],
		$robots['max-snippet'],
		$robots['max-image-preview'],
		$robots['max-video-preview']
	);

	return $robots;
}
add_filter( 'wpseo_robots_array', 'ls_theme_noindex_filter_urls' );
