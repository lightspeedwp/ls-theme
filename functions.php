<?php
/**
 * LightSpeed Theme functions and definitions.
 *
 * @package ls-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Loads effect file */
require get_template_directory() . '/inc/animations.php';

/** Loads GSAP integration file */
require get_template_directory() . '/inc/gsap.php';

/** Loads the presets integration files */
require get_template_directory() . '/inc/presets.php';

/** Loads site header assets */
require get_template_directory() . '/inc/header.php';

/** Loads Portfolio card platform-colour swapping */
require get_template_directory() . '/inc/portfolio-card-colors.php';

/** Loads Blog card category-colour swapping */
require get_template_directory() . '/inc/blog-card-colors.php';

/** Loads breadcrumb separator customisation */
require get_template_directory() . '/inc/breadcrumbs.php';

/** Loads Homepage Featured Work query filtering */
require get_template_directory() . '/inc/featured-work-query.php';

/** Loads Work Single hero "View site" button resolution */
require get_template_directory() . '/inc/work-single-hero.php';

/** Loads Blog Single "Related Reading" query filtering */
require get_template_directory() . '/inc/blog-single-related-query.php';

/** Loads the service-slug => phase-slug map used to recolour the 14 individual service pages */
require get_template_directory() . '/inc/service-phase-map.php';

/** Loads the query filter that points the service pages' case-study section at the project tagged with that service */
require get_template_directory() . '/inc/service-case-study-query.php';

/** Loads the query filter that points the Solutions pages' case-study section at the project tagged with that page */
require get_template_directory() . '/inc/solutions-case-study-query.php';

/** Loads the nine-per-page size for the archive and taxonomy listings */
require get_template_directory() . '/inc/archive-query.php';

/** Loads the phase-page body class used to drive the Journey Phases nav's active state */
require get_template_directory() . '/inc/phase-page-body-class.php';

/** Loads the noindex rule for taxonomy-filter URLs (Work and Blog filters) */
require get_template_directory() . '/inc/filter-urls-noindex.php';

/**
 * Sets up theme supports.
 */
function ls_theme_setup() {
	// Make theme available for translation.
	load_theme_textdomain( 'ls-theme', get_template_directory() . '/languages' );

	// Add support for block styles.
	add_theme_support( 'wp-block-styles' );

	// Add support for editor styles.
	add_theme_support( 'editor-styles' );

	// Required for core/site-logo to render (used by the mobile menu's logo row); without this,
	// the block outputs nothing even when a Site Logo is set via the Site Editor.
	add_theme_support( 'custom-logo' );

	// Enqueue editor styles. These must be listed here (not just enqueued via
	// enqueue_block_editor_assets) so the interactive-control CSS — the collapsed search field,
	// the icon-toggle button shell — reliably reaches the Site Editor's iframed canvas. Every
	// structural bundle is listed unconditionally here (not just the ones with a front-end
	// condition) since the Site Editor's iframed canvas can be editing any page or pattern
	// regardless of which template it's viewed through.
	add_editor_style( 'style.css' );
	add_editor_style( 'assets/css/animations.css' );
	add_editor_style( 'assets/css/taxonomy-filter.css' );
	add_editor_style( 'assets/css/work-project-card.css' );
	add_editor_style( 'assets/css/work-archive-sections.css' );
	add_editor_style( 'assets/css/card-shells.css' );
	add_editor_style( 'assets/css/cta-buttons.css' );
	add_editor_style( 'assets/css/home-hero.css' );
	add_editor_style( 'assets/css/phase-hero.css' );
	add_editor_style( 'assets/css/hero-gradient-title.css' );
	add_editor_style( 'assets/css/phase-link-card-grid.css' );
	add_editor_style( 'assets/css/services-hero.css' );
	add_editor_style( 'assets/css/solutions-hero.css' );
	add_editor_style( 'assets/css/solutions-case-study.css' );
	add_editor_style( 'assets/css/split-header-icon-card-grid.css' );
	add_editor_style( 'assets/css/solutions-split-faq.css' );
	add_editor_style( 'assets/css/services-linked-decisions.css' );
	add_editor_style( 'assets/css/services-service-clusters.css' );
	add_editor_style( 'assets/css/services-service-tiles.css' );
	add_editor_style( 'assets/css/solutions-route-tiles.css' );
	add_editor_style( 'assets/css/stat-feature-bento.css' );
	add_editor_style( 'assets/css/about-culture.css' );
	add_editor_style( 'assets/css/services-delivery-numbers.css' );
	add_editor_style( 'assets/css/corner-glow.css' );
	add_editor_style( 'assets/css/snapshot-card.css' );
	add_editor_style( 'assets/css/work-hero.css' );
	add_editor_style( 'assets/css/work-single-hero.css' );
	add_editor_style( 'assets/css/blog-hero.css' );
	add_editor_style( 'assets/css/blog-all-articles.css' );
	add_editor_style( 'assets/css/blog-writing-cta.css' );
	add_editor_style( 'assets/css/faq.css' );
	add_editor_style( 'assets/css/links.css' );
	add_editor_style( 'assets/css/button-secondary.css' );
	add_editor_style( 'assets/css/button-phase.css' );
	add_editor_style( 'assets/css/phase-journey-nav.css' );
	add_editor_style( 'assets/css/tick-phase.css' );
	add_editor_style( 'assets/css/phase-services-in-phase.css' );
	add_editor_style( 'assets/css/phase-cta.css' );
	add_editor_style( 'assets/css/phase-delivery-numbers.css' );
	add_editor_style( 'assets/css/phase-common-services.css' );
	add_editor_style( 'assets/css/phase-support-focus.css' );
	add_editor_style( 'assets/css/phase-faq.css' );
	add_editor_style( 'assets/css/phase-where-to-go-next.css' );
	add_editor_style( 'assets/css/featured-work.css' );
	add_editor_style( 'assets/css/where-to-fit.css' );
	add_editor_style( 'assets/css/homepage-cta.css' );
	add_editor_style( 'assets/css/stats-bar.css' );
	add_editor_style( 'assets/css/homepage-card-rows.css' );
	add_editor_style( 'assets/css/homepage-why-lightspeed.css' );
	add_editor_style( 'assets/css/search-results.css' );
	add_editor_style( 'assets/css/search-hero.css' );
	add_editor_style( 'assets/css/legal-page.css' );
	add_editor_style( 'assets/css/hero-split-form.css' );
	add_editor_style( 'assets/css/scroll-timeline.css' );
	add_editor_style( 'assets/css/details-card-grid.css' );
	add_editor_style( 'assets/css/about-careers.css' );
	add_editor_style( 'assets/css/about-team.css' );
	add_editor_style( 'assets/css/gravity-forms-popup.css' );
	add_editor_style( 'assets/css/testimonial-cards.css' );
	add_editor_style( 'assets/css/logo-marquee.css' );
	add_editor_style( 'assets/css/referral-sections.css' );
	add_editor_style( 'assets/css/font-fallbacks.css' );
}
add_action( 'after_setup_theme', 'ls_theme_setup' );

/**
 * Enqueues front-end assets.
 *
 * Add CSS and JS files to assets/css/ and assets/js/ and uncomment
 * the relevant lines below once those files exist.
 */
function ls_theme_enqueue_assets() {
	/*
	 * Main stylesheet (the theme header stylesheet is loaded automatically).
	 * Uncomment when assets/css/main.css exists:
	 *
	 * wp_enqueue_style(
	 *     'ls-theme-main',
	 *     get_template_directory_uri() . '/assets/css/main.css',
	 *     array(),
	 *     wp_get_theme()->get( 'Version' )
	 * );
	 *
	 * Main JavaScript. Uncomment when assets/js/main.js exists:
	 *
	 * wp_enqueue_script(
	 *     'ls-theme-main',
	 *     get_template_directory_uri() . '/assets/js/main.js',
	 *     array(),
	 *     wp_get_theme()->get( 'Version' ),
	 *     true
	 * );
	 */
}
add_action( 'wp_enqueue_scripts', 'ls_theme_enqueue_assets' );
