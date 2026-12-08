<?php
/**
 * Effect asset registration and loading.
 *
 * @package ls-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns a cache-busting version for a local theme asset.
 *
 * @param string $path Relative asset path inside the theme.
 * @return string
 */
function ls_theme_get_local_asset_version( $path ) {
	$file_path = get_theme_file_path( $path );

	if ( file_exists( $file_path ) ) {
		return (string) filemtime( $file_path );
	}

	return wp_get_theme()->get( 'Version' );
}

/**
 * Returns, per structural bundle, the block names and/or CSS classes that indicate its styles
 * are actually needed on the current page.
 *
 * The `condition` callbacks on ls_theme_get_effect_styles() cover the common, expected
 * placement of each pattern cheaply and correctly (e.g. `is_front_page()` for the homepage
 * hero) — but every one of these patterns is individually insertable via the block inserter
 * (`Inserter: true`), so an editor can place any of them on a page those conditions don't
 * anticipate. This table backs a `render_block`-based safety net (see
 * ls_theme_detect_bundles_via_render_block() below) that catches that case by inspecting what
 * actually rendered — the same mechanism already used for the FAQ accordion script, and for
 * the same reason: it sees blocks wherever they came from (post content, a `wp:pattern`
 * reference, a template part, a synced pattern), unlike a template check or a raw
 * post_content string search.
 *
 * `homepage-why-lightspeed` has no entry: its only defined CSS selector,
 * `.ls-why-lightspeed-checklist`, isn't present anywhere in the pattern's current markup
 * (pre-existing, unrelated to this fix), so there's no reliable marker to detect — it relies
 * on its `is_front_page()` condition alone, which matches its one real usage today.
 *
 * `card-shells`, `cta-buttons`, and `faq` also have no entry, deliberately: they have no head-
 * time condition at all (see ls_theme_get_effect_styles()), so every use of them would always
 * go through this safety net's footer fallback, not just the rare off-template case — a
 * guaranteed, not edge-case, flash of unstyled content. Given their small compressed size
 * (~10 KB, ~5 KB, ~3 KB), they're loaded unconditionally instead, same as `links`/`effects`.
 *
 * @return array<string, array{blocks?: string[], classes?: string[]}>
 */
function ls_theme_get_bundle_render_markers() {
	return array(
		'taxonomy-filter'           => array( 'blocks' => array( 'ls-plugin/taxonomy-filter' ) ),
		'work-project-card'         => array(
			'classes' => array( 'is-style-card-case-study', 'ls-tag-pills', 'ls-card-banner-tint', 'ls-platform-tag-brand', 'ls-platform-tag-woocommerce' ),
		),
		'work-archive-sections'     => array(
			'classes' => array(
				'ls-icon-well-accent',
				'ls-icon-well-brand',
				'ls-icon-well-commerce',
				'is-style-card-category',
				'is-style-card-link-row',
				'is-style-stat-segment',
				'ls-card-divider-both',
			),
		),
		'home-hero'                 => array( 'classes' => array( 'ls-home-hero-section' ) ),
		'phase-hero'                => array( 'classes' => array( 'ls-phase-hero' ) ),
		'hero-gradient-title'       => array( 'classes' => array( 'ls-hero-gradient-title' ) ),
		'phase-link-card-grid'      => array( 'classes' => array( 'ls-phase-link-card' ) ),
		'services-hero'             => array( 'classes' => array( 'ls-service-pill' ) ),
		'solutions-hero'            => array( 'classes' => array( 'ls-specimen-card' ) ),
		'services-linked-decisions' => array( 'classes' => array( 'ls-process-pill' ) ),
		'services-service-clusters' => array( 'classes' => array( 'ls-cluster-tag' ) ),
		'services-service-tiles'    => array( 'classes' => array( 'is-style-card-service-tile' ) ),
		'solutions-route-tiles'     => array( 'classes' => array( 'ls-route-tile' ) ),
		'stat-feature-bento'        => array( 'classes' => array( 'ls-stat-feature-card' ) ),
		'about-culture'             => array( 'classes' => array( 'ls-rhythm-ticks', 'ls-statement-word', 'ls-sticky-intro', 'ls-outline-year', 'ls-chips', 'ls-steps', 'ls-lanes', 'ls-col-rule', 'ls-divided-col', 'ls-cta-centered', 'ls-accent-card' ) ),
		'services-delivery-numbers' => array( 'classes' => array( 'ls-delivery-stats-row' ) ),
		'corner-glow'               => array( 'classes' => array( 'ls-corner-glow' ) ),
		'snapshot-card'             => array( 'classes' => array( 'ls-snapshot-card' ) ),
		'work-hero'                 => array( 'classes' => array( 'ls-work-hero' ) ),
		'work-single-hero'          => array( 'classes' => array( 'ls-work-single-meta' ) ),
		'blog-hero'                 => array( 'classes' => array( 'ls-blog-hero' ) ),
		'blog-all-articles'         => array( 'classes' => array( 'is-style-card-post', 'ls-post-card-cta' ) ),
		'blog-writing-cta'          => array( 'classes' => array( 'ls-writing-cta', 'ls-code-panel' ) ),
		'button-secondary'          => array( 'classes' => array( 'is-style-button-secondary' ) ),
		'button-phase'              => array( 'classes' => array( 'is-style-button-phase-primary', 'is-style-button-phase-outline' ) ),
		// Besides the journey nav itself, this bundle defines the --ls-phase-accent and
		// --ls-phase-accent-on-dark custom properties (and their Discover defaults on `body`) that
		// every phase-coloured pattern reads. The individual service patterns use them without
		// fallbacks, so load it whenever one of them renders on a page the head-time condition does
		// not cover (e.g. a new service page before its slug is set, or a landing page).
		'phase-journey-nav'         => array( 'classes' => array( 'ls-phase-journey-nav', 'ls-phase-hero', 'is-style-tick-phase', 'is-style-card-plain', 'ls-service-faq' ) ),
		'phase-faq'                 => array( 'classes' => array( 'ls-service-faq', 'ls-solutions-faq' ) ),
		'solutions-split-faq'       => array( 'classes' => array( 'ls-solutions-faq' ) ),
		'phase-where-to-go-next'    => array( 'classes' => array( 'ls-phase-where-to-go-next' ) ),
		'tick-phase'                => array( 'classes' => array( 'is-style-tick-phase' ) ),
		'service-case-study'        => array( 'classes' => array( 'ls-service-case-study' ) ),
		'solutions-case-study'      => array( 'classes' => array( 'ls-solutions-case-study' ) ),
		'split-icon-cards'          => array( 'classes' => array( 'ls-icon-card-grid', 'ls-icon-card' ) ),
		'featured-work'             => array( 'classes' => array( 'ls-featured-work-grid', 'ls-featured-work-card__divider' ) ),
		'where-to-fit'              => array( 'classes' => array( 'ls-package-card' ) ),
		'homepage-cta'              => array( 'classes' => array( 'ls-homepage-cta' ) ),
		'stats-bar'                 => array( 'classes' => array( 'ls-stats-row', 'ls-stat-item' ) ),
		'homepage-card-rows'        => array( 'classes' => array( 'ls-homepage-card-row', 'ls-what-we-build-row' ) ),
		'search-hero'               => array( 'classes' => array( 'ls-search-hero', 'ls-optical-trim' ) ),
		'search-results'            => array( 'classes' => array( 'ls-search-result' ) ),
		'legal-page'                => array( 'classes' => array( 'ls-page-hero', 'ls-legal-toc', 'ls-legal-body', 'ls-related-trust-grid' ) ),
		'hero-split-form'           => array( 'classes' => array( 'ls-hero-form-intro' ) ),
		'scroll-timeline'           => array( 'classes' => array( 'ls-scroll-timeline' ) ),
		'about-careers'             => array( 'classes' => array( 'ls-careers-statement', 'ls-careers-goal', 'ls-bento', 'ls-loop', 'ls-role-card', 'ls-role-actions' ) ),
		'details-card-grid'         => array( 'classes' => array( 'ls-year-card' ) ),
		'about-team'                => array( 'classes' => array( 'ls-index-hero', 'ls-profile-group', 'ls-profile-grid', 'ls-text-stack', 'ls-team-cta' ) ),
		'testimonial-cards'         => array( 'classes' => array( 'ls-quote-mark', 'ls-testimonial-featured', 'ls-card-masonry' ) ),
		'logo-marquee'              => array( 'classes' => array( 'ls-logo-marquee' ) ),
		'referral-sections'         => array( 'classes' => array( 'ls-referral-mark', 'ls-referral-network', 'ls-referral-steps', 'ls-referral-reasons', 'ls-referral-form-card', 'ls-case-study-card' ) ),
	);
}

/**
 * Enqueues a bundle's stylesheet (if not already queued) and marks it for a footer print pass.
 *
 * Called once a render_block pass confirms a bundle's markers are actually present. Safe to
 * call more than once per request for the same bundle, or after the bundle was already
 * enqueued via its head-time condition — wp_enqueue_style() and the dedup below are both
 * idempotent, and WP_Styles::do_items() skips handles already printed, so this never produces
 * a duplicate <link>.
 *
 * @param string $key Bundle key, matching ls_theme_get_effect_styles()'s array keys.
 */
function ls_theme_register_late_bundle_style( $key ) {
	static $registered = array();

	if ( isset( $registered[ $key ] ) ) {
		return;
	}

	$effects = ls_theme_get_effect_styles( 'front' );
	$effect  = $effects[ $key ] ?? null;

	if ( ! $effect || empty( $effect['handle'] ) || empty( $effect['path'] ) ) {
		return;
	}

	$registered[ $key ] = true;

	wp_enqueue_style(
		$effect['handle'],
		get_theme_file_uri( $effect['path'] ),
		array(),
		ls_theme_get_local_asset_version( $effect['path'] )
	);

	global $ls_theme_late_style_handles;

	if ( ! isset( $ls_theme_late_style_handles ) ) {
		$ls_theme_late_style_handles = array();
	}

	$ls_theme_late_style_handles[] = $effect['handle'];
}

/**
 * Detects structural bundles actually rendered on the page and queues their styles.
 *
 * Runs on every block render (matching the FAQ accordion script's existing precedent) so it
 * sees patterns regardless of how they reached the page — post content, a `wp:pattern`
 * reference, a template part, or a synced pattern — none of which a template conditional tag
 * or a raw post_content string search can reliably cover for an individually-insertable
 * pattern. See ls_theme_get_bundle_render_markers() for why this exists.
 *
 * Skips a bundle's markers entirely once it's already been detected once this request — on a
 * page with many blocks, there's no reason to keep running strpos() against every one of its
 * classes on every subsequent block after the first match.
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block data.
 * @return string
 */
function ls_theme_detect_bundles_via_render_block( $block_content, $block ) {
	static $detected = array();

	foreach ( ls_theme_get_bundle_render_markers() as $key => $markers ) {
		if ( isset( $detected[ $key ] ) ) {
			continue;
		}

		if ( ! empty( $markers['blocks'] ) && isset( $block['blockName'] ) && in_array( $block['blockName'], $markers['blocks'], true ) ) {
			$detected[ $key ] = true;
			ls_theme_register_late_bundle_style( $key );
			continue;
		}

		if ( ! empty( $markers['classes'] ) ) {
			foreach ( $markers['classes'] as $class ) {
				if ( false !== strpos( $block_content, $class ) ) {
					$detected[ $key ] = true;
					ls_theme_register_late_bundle_style( $key );
					break;
				}
			}
		}
	}

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_detect_bundles_via_render_block', 10, 2 );

/**
 * Prints any bundle stylesheets only discovered via render_block detection.
 *
 * These were enqueued after wp_head() already ran, so they were never printed there.
 * wp_print_styles() skips any handle already printed (e.g. one also matched by its head-time
 * condition), so this only ever outputs the ones that genuinely needed the fallback.
 */
function ls_theme_print_late_effect_styles() {
	global $ls_theme_late_style_handles;

	if ( ! empty( $ls_theme_late_style_handles ) ) {
		wp_print_styles( array_unique( $ls_theme_late_style_handles ) );
	}
}
add_action( 'wp_footer', 'ls_theme_print_late_effect_styles', 1 );

/**
 * Returns effect stylesheet definitions.
 *
 * @param string $context Load context. Accepts 'front' or 'editor'.
 * @return array<string, array<string, mixed>>
 */
function ls_theme_get_effect_styles( $context = 'front' ) {
	$effects = array(
		// Genuinely global, sitewide styling — always loads, no condition.
		'effects'                   => array(
			'handle'   => 'ls-theme-effects',
			'path'     => 'assets/css/animations.css',
			'contexts' => array( 'front', 'editor' ),
		),
		// Structural bundles (LS-2615, gated LS-2922): each `condition` reflects verified actual
		// usage (grepped against every pattern that references the bundle's CSS classes), not an
		// assumed template mapping — some bundles turned out not to be template-exclusive (e.g.
		// work-archive-sections' icon-well classes are also used by three homepage sections).
		// Conditions only apply in the 'front' context; the editor keeps loading every bundle
		// unconditionally so any pattern still looks correct when edited in isolation.
		'taxonomy-filter'           => array(
			'handle'    => 'ls-theme-taxonomy-filter',
			'path'      => 'assets/css/taxonomy-filter.css',
			'contexts'  => array( 'front', 'editor' ),
			// Used by the Work archive's filter and the Blog archive's category filter.
			'condition' => static function () {
				return is_post_type_archive( 'project' ) || is_page_template( 'page-blog-archive' );
			},
		),
		'work-project-card'         => array(
			'handle'    => 'ls-theme-work-project-card',
			'path'      => 'assets/css/work-project-card.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same "project card" component is reused by the homepage's Featured Work section
			// in addition to the Work archive — not archive-exclusive. The individual service pages'
			// case-study section also reuses its tag pills.
			'condition' => static function () {
				return is_front_page() || is_post_type_archive( 'project' ) || ls_theme_is_service_page();
			},
		),
		'work-archive-sections'     => array(
			'handle'    => 'ls-theme-work-archive-sections',
			'path'      => 'assets/css/work-archive-sections.css',
			'contexts'  => array( 'front', 'editor' ),
			// Icon-well classes are also used by 3 homepage sections (what-we-build,
			// where-to-start, where-to-fit) in addition to the Work archive, by the
			// Search template's "Useful destinations" section, by the Solutions pages' icon
			// card grid, and by the Services page's
			// "Service clusters" and "Service tiles" sections (is-style-card-category,
			// ls-icon-well-brand) — without a check for each of these here, that reuse only
			// gets caught by the render_block fallback below, which prints in the footer and
			// visibly restyles the cards after first paint. The Services page has no dedicated
			// template yet (LS-1598 in progress), so this checks its slug directly rather than
			// a template.
			'condition' => static function () {
				return is_front_page() || is_post_type_archive( 'project' ) || is_search() || is_page( 'services' ) || ls_theme_is_service_page() || ls_theme_is_solutions_page();
			},
		),
		'card-shells'               => array(
			'handle'   => 'ls-theme-card-shells',
			'path'     => 'assets/css/card-shells.css',
			'contexts' => array( 'front', 'editor' ),
			// No template reference at all — used by patterns pasted into arbitrary page
			// content, so no head-time condition can reliably cover it. Unlike the other
			// insertable bundles, this one has no fallback condition at all — it would flash
			// unstyled on every single use, not just a rare off-template case — so at ~10 KB
			// compressed it's cheaper to load unconditionally than to risk that.
		),
		'cta-buttons'               => array(
			'handle'   => 'ls-theme-cta-buttons',
			'path'     => 'assets/css/cta-buttons.css',
			'contexts' => array( 'front', 'editor' ),
			// Same reasoning as card-shells above (~5 KB compressed).
		),
		'home-hero'                 => array(
			'handle'    => 'ls-theme-home-hero',
			'path'      => 'assets/css/home-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_front_page',
		),
		'phase-hero'                => array(
			'handle'    => 'ls-theme-phase-hero',
			'path'      => 'assets/css/phase-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			// Load early on all six phase pages and the 14 individual service pages (which reuse
			// this hero's background via service-hero.php); the render-marker fallback also
			// covers this pattern when inserted on any other page.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) ) || ls_theme_is_service_page();
			},
		),
		'hero-gradient-title'       => array(
			'handle'   => 'ls-theme-hero-gradient-title',
			'path'     => 'assets/css/hero-gradient-title.css',
			'contexts' => array( 'front', 'editor' ),
			// Single consumer today (About "Our Process"); relies on render_block marker detection
			// instead of a page condition, same as services-hero below.
		),
		'phase-link-card-grid'      => array(
			'handle'   => 'ls-theme-phase-link-card-grid',
			'path'     => 'assets/css/phase-link-card-grid.css',
			'contexts' => array( 'front', 'editor' ),
			// Same reasoning as hero-gradient-title above.
		),
		'services-hero'             => array(
			'handle'   => 'ls-theme-services-hero',
			'path'     => 'assets/css/services-hero.css',
			'contexts' => array( 'front', 'editor' ),
			// No page template yet (LS-1598 in progress) — same reasoning as card-shells/
			// cta-buttons above, relies on render_block marker detection instead of a condition.
		),
		'solutions-hero'            => array(
			'handle'    => 'ls-theme-solutions-hero',
			'path'      => 'assets/css/solutions-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			// Scoped to the real Solutions landing page slug, same reasoning as services-service-tiles below.
			'condition' => static function () {
				return is_page( 'solutions' );
			},
		),
		'services-linked-decisions' => array(
			'handle'   => 'ls-theme-services-linked-decisions',
			'path'     => 'assets/css/services-linked-decisions.css',
			'contexts' => array( 'front', 'editor' ),
			// Same reasoning as services-hero above.
		),
		'services-service-clusters' => array(
			'handle'   => 'ls-theme-services-service-clusters',
			'path'     => 'assets/css/services-service-clusters.css',
			'contexts' => array( 'front', 'editor' ),
			// Same reasoning as services-hero above.
		),
		'services-service-tiles'    => array(
			'handle'    => 'ls-theme-services-service-tiles',
			'path'      => 'assets/css/services-service-tiles.css',
			'contexts'  => array( 'front', 'editor' ),
			// Unlike services-hero/services-linked-decisions/services-service-clusters above,
			// this bundle is scoped to a real, known page slug rather than deferred — no reason
			// to wait for a dedicated template when the condition is this cheap to add now.
			// Also loads on the Solutions pages, whose related-services grid reuses Card - Service Tile.
			'condition' => static function () {
				return is_page( array( 'services', 'solutions' ) ) || ls_theme_is_solutions_page();
			},
		),
		'solutions-route-tiles'     => array(
			'handle'    => 'ls-theme-solutions-route-tiles',
			'path'      => 'assets/css/solutions-route-tiles.css',
			'contexts'  => array( 'front', 'editor' ),
			// Scoped to the real Solutions landing page slug, same reasoning as solutions-hero above.
			'condition' => static function () {
				return is_page( 'solutions' );
			},
		),
		'stat-feature-bento'        => array(
			'handle'    => 'ls-theme-stat-feature-bento',
			'path'      => 'assets/css/stat-feature-bento.css',
			'contexts'  => array( 'front', 'editor' ),
			// Scoped to the real Solutions landing page slug, same reasoning as solutions-hero above.
			'condition' => static function () {
				return is_page( 'solutions' );
			},
		),
		'about-culture'             => array(
			'handle'    => 'ls-theme-about-culture',
			'path'      => 'assets/css/about-culture.css',
			'contexts'  => array( 'front', 'editor' ),
			// Scoped to the real About Culture page slug, same reasoning as stat-feature-bento
			// above; the render_block marker detection covers the patterns placed elsewhere.
			'condition' => static function () {
				return is_page( 'culture' );
			},
		),
		'services-delivery-numbers' => array(
			'handle'    => 'ls-theme-services-delivery-numbers',
			'path'      => 'assets/css/services-delivery-numbers.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as services-service-tiles above — scoped to a real page slug
			// from the start.
			'condition' => static function () {
				return is_page( 'services' );
			},
		),
		'corner-glow'               => array(
			'handle'   => 'ls-theme-corner-glow',
			'path'     => 'assets/css/corner-glow.css',
			'contexts' => array( 'front', 'editor' ),
			// Same reasoning as card-shells/cta-buttons above: services-cta.php declares
			// Inserter: true, so an editor can place this pattern (and this shared class) on
			// any page, not just Services — a page-specific condition would leave it caught
			// only by the render_block/footer fallback there, a guaranteed flash of unstyled
			// content rather than a rare edge case. At ~400 bytes compressed, cheaper to load
			// unconditionally.
		),
		'snapshot-card'             => array(
			'handle'    => 'ls-theme-snapshot-card',
			'path'      => 'assets/css/snapshot-card.css',
			'contexts'  => array( 'front', 'editor' ),
			// Row layout, measure and wrapping for the Free Consultation hero's snapshot card; the
			// render-marker fallback loads it wherever the pattern renders.
			'condition' => static function () {
				return is_page( 'free-consultation' );
			},
		),
		'work-hero'                 => array(
			'handle'    => 'ls-theme-work-hero',
			'path'      => 'assets/css/work-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_post_type_archive( 'project' );
			},
		),
		'work-single-hero'          => array(
			'handle'    => 'ls-theme-work-single-hero',
			'path'      => 'assets/css/work-single-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_singular( 'project' );
			},
		),
		// Imported (LIVE) case-study and article content: reproduces the old theme's content defaults
		// for Work Single and Blog Single posts (see the SCSS header).
		'legacy-content'            => array(
			'handle'    => 'ls-theme-legacy-content',
			'path'      => 'assets/css/legacy-content.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_singular( array( 'project', 'post' ) );
			},
		),
		'blog-hero'                 => array(
			'handle'    => 'ls-theme-blog-hero',
			'path'      => 'assets/css/blog-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_page_template( 'page-blog-archive' );
			},
		),
		'blog-all-articles'         => array(
			'handle'    => 'ls-theme-blog-all-articles',
			'path'      => 'assets/css/blog-all-articles.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_page_template( 'page-blog-archive' );
			},
		),
		'blog-writing-cta'          => array(
			'handle'    => 'ls-theme-blog-writing-cta',
			'path'      => 'assets/css/blog-writing-cta.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_page_template( 'page-blog-archive' );
			},
		),
		'faq'                       => array(
			'handle'   => 'ls-theme-faq',
			'path'     => 'assets/css/faq.css',
			'contexts' => array( 'front', 'editor' ),
			// The FAQ block can appear anywhere, so no head-time condition can reliably cover
			// it — same reasoning as card-shells above (~3 KB compressed). The FAQ accordion
			// script still uses a render_block-based check (see below), since deferring a
			// script has no FOUC/CLS cost the way deferring CSS would.
		),
		// Not sitewide-exclusive despite appearing in every mega-menu part, the footer, and the
		// mobile menu — both also render in ordinary content patterns (cards, the CTA band, the
		// Work archive's discuss-project section), so per architecture review they were pulled out
		// of animations.css rather than kept there under the header/footer exception. The header
		// and footer template parts render on every page anyway, so a presence condition would
		// never actually skip loading this bundle — left unconditional.
		'links'                     => array(
			'handle'   => 'ls-theme-links',
			'path'     => 'assets/css/links.css',
			'contexts' => array( 'front', 'editor' ),
		),
		'button-secondary'          => array(
			'handle'    => 'ls-theme-button-secondary',
			'path'      => 'assets/css/button-secondary.css',
			'contexts'  => array( 'front', 'editor' ),
			// Fast path for its known, common placements: the homepage's Featured Work section,
			// the Work archive's discuss-project section, and the 404 template. It's also used
			// sitewide in the mobile menu template part (parts/mobile-menu.html) and can be
			// pasted into arbitrary page content — both cases are covered by the render_block
			// safety net below, since a template part's markup never appears in any page's own
			// post_content.
			'condition' => static function () {
				return is_front_page() || is_post_type_archive( 'project' ) || is_404();
			},
		),
		'button-phase'              => array(
			'handle'    => 'ls-theme-button-phase',
			'path'      => 'assets/css/button-phase.css',
			'contexts'  => array( 'front', 'editor' ),
			// Fast path for its only known placement so far (the Discover hero and its CTAs).
			// Also registered in ls_theme_get_bundle_render_markers() below so it still loads once
			// this same button style is reused on the Create/Build/Launch/Grow/Evolve phase pages,
			// without needing this condition updated first.
			// Also loads early on the 14 individual service pages, whose hero uses the same
			// phase buttons.
			'condition' => static function () {
				return is_page( 'discover' ) || ls_theme_is_service_page();
			},
		),
		'phase-journey-nav'         => array(
			'handle'    => 'ls-theme-phase-journey-nav',
			'path'      => 'assets/css/phase-journey-nav.css',
			'contexts'  => array( 'front', 'editor' ),
			// Shared across all six phase pages (this pattern is now reused on all of them, not
			// just Discover), so scoped directly to all six known slugs — matches
			// phase-services-in-phase below — rather than relying on the render_block/footer
			// fallback, which was printing this after first paint on Create/Build/Launch/Grow/
			// Evolve (LS-4179, CodeRabbit PR #64 comment #2). Also loads on the 14 individual
			// service pages: this stylesheet owns the --ls-phase-accent custom properties, which
			// the `ls-service-phase-{phase}` body class points at each service's parent phase
			// (inc/service-phase-map.php), even though those pages have no journey nav.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) ) || ls_theme_is_service_page();
			},
		),
		'service-case-study'        => array(
			'handle'    => 'ls-theme-service-case-study',
			'path'      => 'assets/css/service-case-study.css',
			'contexts'  => array( 'front', 'editor' ),
			// Mobile image-corner override for the individual service pages' featured case study;
			// the render-marker fallback covers it if the pattern is used anywhere else.
			'condition' => 'ls_theme_is_service_page',
		),
		'split-icon-cards'          => array(
			'handle'    => 'ls-theme-split-icon-cards',
			'path'      => 'assets/css/split-header-icon-card-grid.css',
			'contexts'  => array( 'front', 'editor' ),
			// Equal card heights and line clamping for the Solutions pages' icon card grid; the
			// render-marker fallback loads it wherever the pattern renders.
			'condition' => 'ls_theme_is_solutions_page',
		),
		'solutions-case-study'      => array(
			'handle'    => 'ls-theme-solutions-case-study',
			'path'      => 'assets/css/solutions-case-study.css',
			'contexts'  => array( 'front', 'editor' ),
			// Pill, CTA and mobile image-corner styles for the Solutions pages' featured case study;
			// the render-marker fallback loads it wherever the pattern renders.
			'condition' => 'ls_theme_is_solutions_page',
		),
		'tick-phase'                => array(
			'handle'    => 'ls-theme-tick-phase',
			'path'      => 'assets/css/tick-phase.css',
			'contexts'  => array( 'front', 'editor' ),
			// Checklist marker for the individual service pages; the render-marker fallback covers
			// it if the style is used anywhere else.
			'condition' => 'ls_theme_is_service_page',
		),
		'phase-services-in-phase'   => array(
			'handle'    => 'ls-theme-phase-services-in-phase',
			'path'      => 'assets/css/phase-services-in-phase.css',
			'contexts'  => array( 'front', 'editor' ),
			// Shared across all six phase pages from the start (unlike phase-journey-nav/
			// button-phase above, which started Discover-only), so scoped directly to all six
			// known slugs rather than needing a render_block fallback.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) );
			},
		),
		'phase-cta'                 => array(
			'handle'    => 'ls-theme-phase-cta',
			'path'      => 'assets/css/phase-cta.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as phase-services-in-phase above: shared from the start across all
			// six phase pages.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) );
			},
		),
		'phase-delivery-numbers'    => array(
			'handle'    => 'ls-theme-phase-delivery-numbers',
			'path'      => 'assets/css/phase-delivery-numbers.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as phase-services-in-phase/phase-cta above: shared from the start
			// across all six phase pages.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) );
			},
		),
		'phase-common-services'     => array(
			'handle'    => 'ls-theme-phase-common-services',
			'path'      => 'assets/css/phase-common-services.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as phase-delivery-numbers/phase-services-in-phase/phase-cta above:
			// shared from the start across all six phase pages.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) );
			},
		),
		'phase-support-focus'       => array(
			'handle'    => 'ls-theme-phase-support-focus',
			'path'      => 'assets/css/phase-support-focus.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as phase-common-services/phase-delivery-numbers above: shared from
			// the start across all six phase pages.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) );
			},
		),
		'phase-faq'                 => array(
			'handle'    => 'ls-theme-phase-faq',
			'path'      => 'assets/css/phase-faq.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as phase-support-focus/phase-common-services above: shared from the
			// start across all six phase pages.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) ) || ls_theme_is_service_page() || ls_theme_is_solutions_page();
			},
		),
		'solutions-split-faq'       => array(
			'handle'    => 'ls-theme-solutions-split-faq',
			'path'      => 'assets/css/solutions-split-faq.css',
			'contexts'  => array( 'front', 'editor' ),
			// Brand accent for the Solutions pages' FAQ accordion; the render-marker fallback loads it
			// wherever the pattern renders.
			'condition' => 'ls_theme_is_solutions_page',
		),
		'phase-where-to-go-next'    => array(
			'handle'    => 'ls-theme-phase-where-to-go-next',
			'path'      => 'assets/css/phase-where-to-go-next.css',
			'contexts'  => array( 'front', 'editor' ),
			// Same reasoning as phase-faq/phase-support-focus above: shared from the start across
			// all six phase pages.
			'condition' => static function () {
				return is_page( array( 'discover', 'create', 'build', 'launch', 'grow', 'evolve' ) ) || ls_theme_is_service_page();
			},
		),
		'featured-work'             => array(
			'handle'    => 'ls-theme-featured-work',
			'path'      => 'assets/css/featured-work.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_front_page',
		),
		'where-to-fit'              => array(
			'handle'    => 'ls-theme-where-to-fit',
			'path'      => 'assets/css/where-to-fit.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_front_page',
		),
		'homepage-cta'              => array(
			'handle'    => 'ls-theme-homepage-cta',
			'path'      => 'assets/css/homepage-cta.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_front_page',
		),
		'stats-bar'                 => array(
			'handle'    => 'ls-theme-stats-bar',
			'path'      => 'assets/css/stats-bar.css',
			'contexts'  => array( 'front', 'editor' ),
			// The homepage hero's stats strip, plus the Solutions pages' left-aligned stats row,
			// which reuses the same ls-stats-row / ls-stat-item classes.
			'condition' => static function () {
				return is_front_page() || ls_theme_is_solutions_page();
			},
		),
		'homepage-card-rows'        => array(
			'handle'    => 'ls-theme-homepage-card-rows',
			'path'      => 'assets/css/homepage-card-rows.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_front_page',
		),
		'homepage-why-lightspeed'   => array(
			'handle'    => 'ls-theme-homepage-why-lightspeed',
			'path'      => 'assets/css/homepage-why-lightspeed.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_front_page',
		),
		'search-results'            => array(
			'handle'    => 'ls-theme-search-results',
			'path'      => 'assets/css/search-results.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_search',
		),
		'search-hero'               => array(
			'handle'    => 'ls-theme-search-hero',
			'path'      => 'assets/css/search-hero.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => 'is_search',
		),
		'hero-split-form'           => array(
			'handle'    => 'ls-theme-hero-split-form',
			'path'      => 'assets/css/hero-split-form.css',
			'contexts'  => array( 'front', 'editor' ),
			// Sticky intro column and the Gravity Forms colour, size and spacing mapping for the Contact
			// hero and the About page's "Start a project" CTA (CTA - Split Form Card, which reuses
			// the same intro class and form anchor); the render-marker fallback loads it wherever
			// either pattern renders.
			'condition' => static function () {
				return is_page( array( 'contact', 'about' ) );
			},
		),
		// Size-matched system fallbacks for Lexend and Manrope, so the swap to the web font does not
		// re-wrap headings or move content. Needed on every page, so it loads without a condition.
		'font-fallbacks'            => array(
			'handle'   => 'ls-theme-font-fallbacks',
			'path'     => 'assets/css/font-fallbacks.css',
			'contexts' => array( 'front', 'editor' ),
		),
		// The popup form styling (Popup Maker popups render on every page, so this loads without a
		// condition): the Gravity Forms colour, size and spacing mapping, the required-asterisk colour
		// and the scrolling card, scoped to the Popup Form Shell pattern's `.ls-popup-form` class.
		'gravity-forms-popup'       => array(
			'handle'   => 'ls-theme-gravity-forms-popup',
			'path'     => 'assets/css/gravity-forms-popup.css',
			'contexts' => array( 'front', 'editor' ),
		),
		'legal-page'                => array(
			'handle'    => 'ls-theme-legal-page',
			'path'      => 'assets/css/legal-page.css',
			'contexts'  => array( 'front', 'editor' ),
			'condition' => static function () {
				return is_page_template( 'page-legal' );
			},
		),
		'scroll-timeline'           => array(
			'handle'    => 'ls-theme-scroll-timeline',
			'path'      => 'assets/css/scroll-timeline.css',
			'contexts'  => array( 'front', 'editor' ),
			// The About History page's "The LightSpeed Journey" timeline (Section - Scroll Timeline):
			// the connector line, lit dots, reveal and card hover. The render-marker fallback loads it
			// wherever the pattern renders.
			'condition' => static function () {
				return is_page( 'about/history' );
			},
		),
		'details-card-grid'         => array(
			'handle'    => 'ls-theme-details-card-grid',
			'path'      => 'assets/css/details-card-grid.css',
			'contexts'  => array( 'front', 'editor' ),
			// The About History page's "Milestones beyond the headlines" cards (Section - Details Card
			// Grid): the summary weight and the monospace year. The render-marker fallback loads it
			// wherever the pattern renders.
			'condition' => static function () {
				return is_page( 'about/history' );
			},
		),
		'about-careers'             => array(
			'handle'    => 'ls-theme-about-careers',
			'path'      => 'assets/css/about-careers.css',
			'contexts'  => array( 'front', 'editor' ),
			// The About Careers page patterns: the statement measure and the bento reflow on small screens. The render-marker fallback loads it wherever the patterns render.
			'condition' => static function () {
				return is_page( 'about/careers' );
			},
		),
		'about-team'                => array(
			'handle'    => 'ls-theme-about-team',
			'path'      => 'assets/css/about-team.css',
			'contexts'  => array( 'front', 'editor' ),
			// The About Team page patterns: the index row hover, the jump-link offset and smooth scroll,
			// the profile grid measure and the CTA button arrow. The render-marker fallback loads it
			// wherever the patterns render.
			'condition' => static function () {
				return is_page( 'about/team' );
			},
		),
		'testimonial-cards'         => array(
			'handle'    => 'ls-theme-testimonial-cards',
			'path'      => 'assets/css/testimonial-cards.css',
			'contexts'  => array( 'front', 'editor' ),
			// The Testimonials page patterns: the decorative quote mark, the client logo strip, the
			// featured card side swap and the masonry card grid. The render-marker fallback loads it
			// wherever the patterns render.
			'condition' => static function () {
				return is_page( 'testimonials' );
			},
		),
		'logo-marquee'              => array(
			'handle'    => 'ls-theme-logo-marquee',
			'path'      => 'assets/css/logo-marquee.css',
			'contexts'  => array( 'front', 'editor' ),
			// The scrolling client logo strip on the Testimonials and Referrals pages. The render-marker
			// fallback loads it wherever the pattern renders.
			'condition' => static function () {
				return is_page( array( 'testimonials', 'referrals' ) );
			},
		),
		'referral-sections'         => array(
			'handle'    => 'ls-theme-referral-sections',
			'path'      => 'assets/css/referral-sections.css',
			'contexts'  => array( 'front', 'editor' ),
			// The Referrals page: the hero and intro graphics, the list cards, the referral form styles and the
			// case-study cards. The render-marker fallback loads it wherever those patterns render.
			'condition' => static function () {
				return is_page( 'referrals' );
			},
		),
	);

	/**
	 * Filters the registered effect styles.
	 *
	 * @param array  $effects Registered effect styles.
	 * @param string $context Current load context.
	 */
	return apply_filters( 'ls_theme_effect_styles', $effects, $context );
}

/**
 * Enqueues effect styles for the requested context.
 *
 * @param string $context Load context. Accepts 'front' or 'editor'.
 */
function ls_theme_enqueue_effect_styles( $context = 'front' ) {
	$effects = ls_theme_get_effect_styles( $context );

	foreach ( $effects as $effect ) {
		$handle    = $effect['handle'] ?? null;
		$path      = $effect['path'] ?? null;
		$contexts  = $effect['contexts'] ?? array();
		$condition = $effect['condition'] ?? null;

		if ( ! $handle || ! $path || ! in_array( $context, $contexts, true ) ) {
			continue;
		}

		// Presence conditions only gate the front end; the editor always loads every bundle so
		// patterns look correct when edited outside their usual page context.
		if ( 'front' === $context && is_callable( $condition ) && ! call_user_func( $condition ) ) {
			continue;
		}

		wp_enqueue_style(
			$handle,
			get_theme_file_uri( $path ),
			array(),
			ls_theme_get_local_asset_version( $path )
		);
	}
}

/**
 * Enqueues shared effect styles for the front end.
 */
function ls_theme_enqueue_frontend_effect_styles() {
	ls_theme_enqueue_effect_styles( 'front' );
}
add_action( 'wp_enqueue_scripts', 'ls_theme_enqueue_frontend_effect_styles' );

/**
 * Enqueues shared effect styles for the block editor.
 */
function ls_theme_enqueue_editor_effect_styles() {
	ls_theme_enqueue_effect_styles( 'editor' );
}
add_action( 'enqueue_block_editor_assets', 'ls_theme_enqueue_editor_effect_styles' );

/**
 * Enqueues the FAQ accordion script when the Yoast FAQ block is actually rendered.
 *
 * Uses render_block rather than has_block() so the script still loads when the block is rendered
 * via a template part, query loop, or other context that has_block() can't see (it only inspects
 * the current post's content). The FAQ's CSS is enqueued the same way, via the render_block-based
 * safety net in ls_theme_detect_bundles_via_render_block() above, for the same reason.
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block data.
 * @return string
 */
function ls_theme_enqueue_faq_accordion_script( $block_content, $block ) {
	if ( ! isset( $block['blockName'] ) || 'yoast/faq-block' !== $block['blockName'] ) {
		return $block_content;
	}

	$script_path = 'assets/js/faq-accordion.js';

	wp_enqueue_script(
		'ls-theme-faq-accordion',
		get_theme_file_uri( $script_path ),
		array(),
		ls_theme_get_local_asset_version( $script_path ),
		true
	);

	wp_script_add_data( 'ls-theme-faq-accordion', 'strategy', 'defer' );

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_enqueue_faq_accordion_script', 10, 2 );

/**
 * Enqueues the "On this page" rail script when the contents rail actually renders.
 *
 * Same render_block approach as the FAQ accordion script above, so it loads wherever the rail
 * came from (a template, a pattern, post content). The rail's CSS loads via the legal-page
 * bundle.
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block data.
 * @return string
 */
function ls_theme_enqueue_legal_toc_script( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || false === strpos( $block_content, 'ls-legal-toc' ) ) {
		return $block_content;
	}

	$script_path = 'assets/js/legal-toc.js';

	wp_enqueue_script(
		'ls-theme-legal-toc',
		get_theme_file_uri( $script_path ),
		array(),
		ls_theme_get_local_asset_version( $script_path ),
		true
	);

	wp_script_add_data( 'ls-theme-legal-toc', 'strategy', 'defer' );

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_enqueue_legal_toc_script', 10, 2 );

/**
 * Enqueues the scroll timeline script when the timeline actually renders.
 *
 * Same render_block approach as the FAQ accordion and contents rail scripts above, so it loads
 * wherever the pattern came from. The timeline's CSS loads via the scroll-timeline bundle.
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block data.
 * @return string
 */
function ls_theme_enqueue_scroll_timeline_script( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || false === strpos( $block_content, 'ls-scroll-timeline' ) ) {
		return $block_content;
	}

	$script_path = 'assets/js/scroll-timeline.js';

	wp_enqueue_script(
		'ls-theme-scroll-timeline',
		get_theme_file_uri( $script_path ),
		array(),
		ls_theme_get_local_asset_version( $script_path ),
		true
	);

	wp_script_add_data( 'ls-theme-scroll-timeline', 'strategy', 'defer' );

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_enqueue_scroll_timeline_script', 10, 2 );

/**
 * Enqueues the "Expand all" script when the year-by-year cards actually render.
 *
 * Same render_block approach as the scripts above. The labels are passed in from PHP so the
 * button text stays translatable. The cards' CSS loads via the details-card-grid bundle.
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block data.
 * @return string
 */
function ls_theme_enqueue_details_expand_all_script( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || false === strpos( $block_content, 'ls-year-by-year' ) ) {
		return $block_content;
	}

	$script_path = 'assets/js/details-expand-all.js';

	wp_enqueue_script(
		'ls-theme-details-expand-all',
		get_theme_file_uri( $script_path ),
		array(),
		ls_theme_get_local_asset_version( $script_path ),
		true
	);

	wp_script_add_data( 'ls-theme-details-expand-all', 'strategy', 'defer' );

	wp_add_inline_script(
		'ls-theme-details-expand-all',
		'window.lsExpandAll = ' . wp_json_encode(
			array(
				'expand'   => __( 'Expand all', 'ls-theme' ),
				'collapse' => __( 'Collapse all', 'ls-theme' ),
			)
		) . ';',
		'before'
	);

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_enqueue_details_expand_all_script', 10, 2 );

/**
 * Enqueues the logo marquee script when the scrolling logo strip actually renders.
 *
 * Same render_block approach as the scripts above. The script starts the scroll, repeats the logos
 * for a seamless loop and wires up the pause button, but only when the visitor has not asked for
 * reduced motion. The labels are passed in from PHP so the button text stays translatable. The
 * strip's CSS loads via the logo-marquee bundle.
 *
 * @param string $block_content The block content.
 * @param array  $block         The full block data.
 * @return string
 */
function ls_theme_enqueue_logo_marquee_script( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || false === strpos( $block_content, 'ls-logo-marquee' ) ) {
		return $block_content;
	}

	$script_path = 'assets/js/logo-marquee.js';

	wp_enqueue_script(
		'ls-theme-logo-marquee',
		get_theme_file_uri( $script_path ),
		array(),
		ls_theme_get_local_asset_version( $script_path ),
		true
	);

	wp_script_add_data( 'ls-theme-logo-marquee', 'strategy', 'defer' );

	wp_add_inline_script(
		'ls-theme-logo-marquee',
		'window.lsLogoMarquee = ' . wp_json_encode(
			array(
				'labels' => array(
					'pause' => __( 'Pause animation', 'ls-theme' ),
					'play'  => __( 'Play animation', 'ls-theme' ),
				),
				// Small inline glyphs that take the text colour. The LightSpeed icon collection has a play
				// icon but no pause icon, so both are drawn here to match each other.
				'icons'  => array(
					'pause' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" aria-hidden="true" focusable="false"><rect x="52" y="40" width="52" height="176" rx="14" fill="currentColor"/><rect x="152" y="40" width="52" height="176" rx="14" fill="currentColor"/></svg>',
					'play'  => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" aria-hidden="true" focusable="false"><path d="M84 48l128 80-128 80z" fill="currentColor" stroke="currentColor" stroke-width="24" stroke-linejoin="round"/></svg>',
				),
			)
		) . ';',
		'before'
	);

	return $block_content;
}
add_filter( 'render_block', 'ls_theme_enqueue_logo_marquee_script', 10, 2 );

/*
 * 'card-feature' (core/group) and 'button-arrow-compact' (core/button) used to be
 * hardcoded here via register_block_style(). Both now live as real style-variation
 * JSON files (styles/sections/cards/card-feature.json, styles/blocks/buttons/
 * button-arrow-compact.json) and are registered generically by
 * inc/presets.php::register_block_style_variations() — keeping both meant two
 * register_block_style() calls for the same block+name pair, which WordPress
 * flags via _doing_it_wrong() and silently drops the second call's label.
 */
