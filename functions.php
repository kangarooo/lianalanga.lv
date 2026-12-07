<?php
/**
 * Liāna Langa — tēmas funkcijas.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'LL_VERSION', '1.0.1' );
define( 'LL_DIR', get_template_directory() );
define( 'LL_URI', get_template_directory_uri() );

require_once LL_DIR . '/inc/defaults.php';
require_once LL_DIR . '/inc/sections.php';
require_once LL_DIR . '/inc/customizer.php';
require_once LL_DIR . '/inc/setup.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'liana-langa', LL_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	register_nav_menus( array(
		'primary' => 'Galvenā izvēlne',
		'footer'  => 'Kājenes izvēlne',
	) );
	$GLOBALS['content_width'] = 760;
} );

/* Theme choice before paint, to avoid a flash of the wrong colours. */
add_action( 'wp_head', function () {
	echo "<script>try{var t=localStorage.getItem('theme')||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark');document.documentElement.dataset.theme=t;}catch(e){document.documentElement.dataset.theme='dark';}</script>\n";
	echo '<meta name="theme-color" content="#0d0507">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( LL_URI . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	}
}, 0 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'liana-langa-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap&subset=latin-ext', array(), null );
	wp_enqueue_style( 'liana-langa', LL_URI . '/assets/css/theme.css', array( 'liana-langa-fonts' ), LL_VERSION );
	wp_enqueue_style( 'liana-langa-wp', LL_URI . '/assets/css/wp.css', array( 'liana-langa' ), LL_VERSION );
	wp_enqueue_script( 'liana-langa', LL_URI . '/assets/js/theme.js', array(), LL_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) { wp_enqueue_script( 'comment-reply' ); }
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* Elementor (optional). */
add_action( 'elementor/loaded', function () {
	require_once LL_DIR . '/inc/elementor.php';
} );
if ( did_action( 'elementor/loaded' ) ) { require_once LL_DIR . '/inc/elementor.php'; }

/** Is the current singular page built with Elementor? */
function ll_is_elementor_page( $post_id = null ) {
	if ( ! did_action( 'elementor/loaded' ) ) { return false; }
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id ) { return false; }
	$doc = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $doc && $doc->is_built_with_elementor();
}

/** Menu link to a front-page section. */
function ll_section_url( $id ) {
	return is_front_page() ? '#' . $id : home_url( '/#' . $id );
}

/** Fallback menu when none is assigned. */
function ll_fallback_menu() {
	$items = array( 'par' => 'Par Liānu', 'gramatas' => 'Grāmatas', 'raksti' => 'Raksti', 'spele' => 'Spēle', 'video' => 'Video' );
	foreach ( $items as $id => $label ) {
		echo '<a href="' . esc_url( ll_section_url( $id ) ) . '">' . esc_html( $label ) . '</a>';
	}
}

/** Strip <ul>/<li> from wp_nav_menu so links sit directly in the flex nav. */
function ll_nav_links( $location ) {
	if ( ! has_nav_menu( $location ) ) { return false; }
	$html = wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'echo' => false, 'depth' => 1, 'items_wrap' => '%3$s' ) );
	echo wp_kses_post( preg_replace( array( '~<li[^>]*>~', '~</li>~' ), '', $html ) );
	return true;
}

add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/* Archive titles without the "Category:" prefix. */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
