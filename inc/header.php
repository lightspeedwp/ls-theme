<?php
/**
 * Site header asset registration.
 *
 * @package ls-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues the header search expand-on-click script.
 */
function ls_theme_enqueue_header_search_script() {
	$path = 'assets/js/header-search.js';

	wp_enqueue_script(
		'ls-theme-header-search',
		get_theme_file_uri( $path ),
		array(),
		ls_theme_get_local_asset_version( $path ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ls_theme_enqueue_header_search_script' );

/**
 * Resolves the header's Navigation block to a valid wp_navigation post on this environment.
 *
 * The block's `ref` attribute is a wp_navigation post ID, which is not portable — each
 * environment (local/dev/live) has its own numeric ID for the same logical "Main Navigation"
 * menu. If the ref baked into the pattern markup doesn't resolve to a published wp_navigation
 * post here, look one up by title instead, so the header keeps working without a manual
 * per-environment ref update or reattachment in the Site Editor.
 *
 * Scoped to only the header's Navigation block via its `mobileMenuSlug` attribute (set solely
 * in patterns/header.php) — render_block_data fires for every core/navigation block site-wide,
 * so without this an authored, inline navigation block (no `ref` at all, e.g. a future footer
 * nav) would get hijacked into rendering "Main Navigation" instead of its own content. A block
 * with no `ref` key isn't this one, so it's left untouched before the scoping check even runs.
 *
 * @param array $parsed_block The block being rendered.
 * @return array The (possibly modified) block.
 */
function ls_theme_resolve_portable_navigation_ref( $parsed_block ) {
	if ( 'core/navigation' !== ( $parsed_block['blockName'] ?? '' ) ) {
		return $parsed_block;
	}

	if ( ! array_key_exists( 'ref', $parsed_block['attrs'] ?? array() ) ) {
		return $parsed_block;
	}

	if ( 'mobile-menu' !== ( $parsed_block['attrs']['mobileMenuSlug'] ?? '' ) ) {
		return $parsed_block;
	}

	$ref = $parsed_block['attrs']['ref'];

	if ( $ref && 'wp_navigation' === get_post_type( $ref ) && 'publish' === get_post_status( $ref ) ) {
		return $parsed_block;
	}

	$fallback = get_posts(
		array(
			'post_type'      => 'wp_navigation',
			'post_status'    => 'publish',
			'title'          => 'Main Navigation',
			'posts_per_page' => 1,
		)
	);

	if ( $fallback ) {
		$parsed_block['attrs']['ref'] = $fallback[0]->ID;
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'ls_theme_resolve_portable_navigation_ref' );

/**
 * Makes each header mega-menu label a link to its section's landing page.
 *
 * Ollie Menu Designer's mega-menu block renders its label as a plain toggle button unless the item
 * has a `url` attribute. With a URL, the label becomes a link to that page and a separate chevron
 * button opens the panel (for keyboard and touch users), while hover still opens it as before.
 * The items live in the "Main Navigation" wp_navigation post (database, one copy per environment),
 * so the URLs are filled in here, keyed by each item's template-part slug, instead of by a manual
 * edit on every site. A URL set on an item in the Site Editor is left as it is.
 *
 * @param array $parsed_block The block being rendered.
 * @return array The (possibly modified) block.
 */
function ls_theme_link_mega_menu_labels( $parsed_block ) {
	if ( 'ollie/mega-menu' !== ( $parsed_block['blockName'] ?? '' ) ) {
		return $parsed_block;
	}

	if ( ! empty( $parsed_block['attrs']['url'] ) ) {
		return $parsed_block;
	}

	$landing_pages = array(
		'work-mega-menu'      => '/work/',
		'services-mega-menu'  => '/services/',
		'solutions-mega-menu' => '/solutions/',
		'insights-mega-menu'  => '/blog/',
		'about-mega-menu'     => '/about/',
	);

	$slug = $parsed_block['attrs']['menuSlug'] ?? '';

	if ( isset( $landing_pages[ $slug ] ) ) {
		$parsed_block['attrs']['url'] = home_url( $landing_pages[ $slug ] );
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'ls_theme_link_mega_menu_labels' );

/**
 * Hides the "Pricing" mega menu from the header navigation until the pricing pages are ready.
 *
 * The item lives in the "Main Navigation" wp_navigation post (database, one copy per environment),
 * so removing it there would need the same manual edit on every site. Dropping its rendered output
 * here keeps it hidden everywhere from one place; the post, the `pricing-mega-menu` template part
 * and the pricing pages are left intact. Delete this function and its hook to bring the menu back.
 * The mobile menu's Pricing accordion was removed from parts/mobile-menu.html separately.
 *
 * @param string $block_content The rendered block HTML.
 * @param array  $block         The parsed block.
 * @return string An empty string for the Pricing mega menu, otherwise the unchanged HTML.
 */
function ls_theme_hide_pricing_mega_menu( $block_content, $block ) {
	if (
		'ollie/mega-menu' === ( $block['blockName'] ?? '' )
		&& 'pricing-mega-menu' === ( $block['attrs']['menuSlug'] ?? '' )
	) {
		return '';
	}

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_hide_pricing_mega_menu', 10, 2 );
