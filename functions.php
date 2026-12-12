<?php
/**
 * Liāna Langa — tēmas funkcijas.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'LL_VERSION', '1.4.0' );
define( 'LL_DIR', get_template_directory() );
define( 'LL_URI', get_template_directory_uri() );

require_once LL_DIR . '/inc/i18n.php';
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
		'primary' => 'Galvenā izvēlne (augšā)',
		'footer'  => 'Kājenes izvēlne (apakšā)',
	) );
	$GLOBALS['content_width'] = 760;
} );

/* Theme choice before paint, to avoid a flash of the wrong colours. */
add_action( 'wp_head', function () {
	echo "<script>try{var t=localStorage.getItem('theme')||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark');document.documentElement.dataset.theme=t;}catch(e){document.documentElement.dataset.theme='dark';}</script>\n";
	echo '<meta name="theme-color" content="#0d0507">' . "\n";
	/* Preloader and letter roll: hide the text before first paint (reveal.js shows it). Failsafe after 9 s. */
	if ( ! ll_is_elementor_preview() ) {
		$classes = array();
		if ( get_theme_mod( 'll_roll', true ) ) { $classes[] = "'ll-pre','ll-roll'"; }
		if ( 'off' !== get_theme_mod( 'll_preloader', 'dots' ) ) { $classes[] = "'ll-loading'"; }
		if ( $classes ) {
			echo "<script>(function(d){try{if(matchMedia('(prefers-reduced-motion: reduce)').matches||/[?&]elementor-preview=/.test(location.search))return;d.classList.add(" . implode( ',', $classes ) . ");setTimeout(function(){d.classList.remove('ll-pre','ll-loading');},9000);}catch(e){}})(document.documentElement);</script>\n";
		}
	}
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( LL_URI . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	}
}, 0 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'liana-langa-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap&subset=latin-ext', array(), null );
	wp_enqueue_style( 'liana-langa', LL_URI . '/assets/css/theme.css', array( 'liana-langa-fonts' ), LL_VERSION );
	wp_enqueue_style( 'liana-langa-wp', LL_URI . '/assets/css/wp.css', array( 'liana-langa' ), LL_VERSION );
	wp_enqueue_style( 'liana-langa-reveal', LL_URI . '/assets/css/reveal.css', array( 'liana-langa' ), LL_VERSION );
	if ( ! ll_is_elementor_preview() ) {
		wp_enqueue_script( 'liana-langa-reveal', LL_URI . '/assets/js/reveal.js', array(), LL_VERSION, array( 'in_footer' => false, 'strategy' => 'defer' ) );
	}
	wp_enqueue_script( 'liana-langa', LL_URI . '/assets/js/theme.js', array(), LL_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_enqueue_style( 'liana-langa-extras', LL_URI . '/assets/css/extras.css', array( 'liana-langa' ), LL_VERSION );
	wp_enqueue_script( 'liana-langa-extras', LL_URI . '/assets/js/extras.js', array( 'liana-langa' ), LL_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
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

/** Is this request Elementor's editor preview? */
function ll_is_elementor_preview() {
	if ( ! did_action( 'elementor/loaded' ) ) { return false; }
	if ( isset( $_GET['elementor-preview'] ) ) { return true; } // phpcs:ignore WordPress.Security.NonceVerification
	$plugin = \Elementor\Plugin::$instance;
	return isset( $plugin->preview ) && $plugin->preview->is_preview_mode();
}

/** Menu link to a front-page section. */
function ll_section_url( $id ) {
	if ( is_front_page() ) { return '#' . $id; }
	return ( ll_is_en() && ! ll_polylang() ? add_query_arg( 'lang', 'en', home_url( '/' ) ) : home_url( '/' ) ) . '#' . $id;
}

/** Fallback menu when none is assigned. */
function ll_fallback_menu() {
	foreach ( ll_menu_items() as $id => $label ) {
		echo '<a href="' . esc_url( ll_section_url( $id ) ) . '">' . esc_html( ll_t( $label ) ) . '</a>';
	}
}

/** Strip <ul>/<li> from wp_nav_menu so links sit directly in the flex nav. */
function ll_nav_links( $location ) {
	if ( ! has_nav_menu( $location ) ) { return false; }
	$html = wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'echo' => false, 'depth' => 1, 'items_wrap' => '%3$s' ) );
	echo wp_kses_post( preg_replace( array( '~<li[^>]*>~', '~</li>~' ), '', $html ) );
	return true;
}

/**
 * Menu items keep their CSS classes on the link itself (the <li> is removed above).
 * Give an item the class "poga" (or "button") to show it as a solid button, "poga-line" for an outlined one.
 * Appearance → Menus → Screen Options → tick "CSS Classes" to see the field.
 */
add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	$classes = array_filter( (array) $item->classes, function ( $c ) {
		return $c && ! preg_match( '/^(menu-item|menu_item|current|page[-_]item)/', $c );
	} );
	$extra   = array();
	foreach ( $classes as $c ) {
		if ( in_array( $c, array( 'poga', 'button', 'btn' ), true ) ) { $extra[] = 'btn btn-solid btn-sm'; }
		elseif ( in_array( $c, array( 'poga-line', 'button-line', 'btn-line' ), true ) ) { $extra[] = 'btn btn-line btn-sm'; }
		else { $extra[] = sanitize_html_class( $c ); }
	}
	if ( $extra ) {
		$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] . ' ' : '' ) . implode( ' ', array_unique( $extra ) ) );
		if ( false !== strpos( $atts['class'], 'btn' ) ) { $atts['data-magnet'] = '1'; }
	}
	return $atts;
}, 10, 2 );

/** Section anchors used for the starter menu and the fallback menu. */
function ll_menu_items() {
	return array( 'par' => 'Par Liānu', 'gramatas' => 'Grāmatas', 'raksti' => 'Raksti', 'spele' => 'Spēle', 'video' => 'Video' );
}

/** Create the "Galvenā izvēlne" menu with the section links and assign it, if no menu is assigned yet. */
function ll_create_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) { return 0; }
	$menu_id = wp_create_nav_menu( 'Galvenā izvēlne' );
	if ( is_wp_error( $menu_id ) ) {
		$existing = wp_get_nav_menu_object( 'Galvenā izvēlne' );
		if ( ! $existing ) { return 0; }
		$menu_id = $existing->term_id;
	} else {
		foreach ( ll_menu_items() as $id => $label ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'  => $label,
				'menu-item-url'    => home_url( '/#' . $id ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			) );
		}
	}
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return (int) $menu_id;
}
add_action( 'after_switch_theme', 'll_create_primary_menu' );

/** Footer links: terms, privacy and cookies pages. */
function ll_footer_menu_items() {
	return array(
		'/lietosanas-noteikumi/' => 'Lietošanas noteikumi',
		'/privatuma-politika/'   => 'Privātuma politika',
		'/sikdatnu-politika/'    => 'Cookies',
	);
}

/** Create the "Kājenes izvēlne" menu with the footer links and assign it, if no footer menu is assigned yet. */
function ll_create_footer_menu() {
	if ( has_nav_menu( 'footer' ) ) { return 0; }
	$menu_id = wp_create_nav_menu( 'Kājenes izvēlne' );
	if ( is_wp_error( $menu_id ) ) {
		$existing = wp_get_nav_menu_object( 'Kājenes izvēlne' );
		if ( ! $existing ) { return 0; }
		$menu_id = $existing->term_id;
	} else {
		foreach ( ll_footer_menu_items() as $path => $label ) {
			$page = get_page_by_path( trim( $path, '/' ) );
			$args = $page
				? array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID )
				: array( 'menu-item-type' => 'custom', 'menu-item-url' => home_url( $path ) );
			wp_update_nav_menu_item( $menu_id, 0, array_merge( $args, array( 'menu-item-title' => $label, 'menu-item-status' => 'publish' ) ) );
		}
	}
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations['footer'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return (int) $menu_id;
}
add_action( 'after_switch_theme', 'll_create_footer_menu' );

/** On the front page, turn /#section menu links into #section so they scroll without reloading. */
add_filter( 'nav_menu_link_attributes', function ( $atts ) {
	if ( is_front_page() && ! empty( $atts['href'] ) ) {
		$home = trailingslashit( home_url( '/' ) );
		if ( 0 === strpos( $atts['href'], $home . '#' ) ) { $atts['href'] = substr( $atts['href'], strlen( $home ) ); }
	}
	/* Section links are not separate pages: never mark them as the current page. */
	if ( ! empty( $atts['href'] ) && false !== strpos( $atts['href'], '#' ) ) { unset( $atts['aria-current'] ); }
	return $atts;
}, 20 );

add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/* Archive titles without the "Category:" prefix. */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/** Preloader markup (Appearance → Customize → Liāna Langa: ielāde un animācija). */
function ll_preloader() {
	$mode = get_theme_mod( 'll_preloader', 'dots' );
	if ( 'off' === $mode || ll_is_elementor_preview() ) { return; }
	$img = get_theme_mod( 'll_preloader_image', '' );
	if ( 'image' === $mode && ! $img ) { $mode = 'dots'; }
	$text = trim( (string) get_theme_mod( 'll_preloader_text', '' ) );
	if ( '' === $text ) { $text = get_bloginfo( 'name' ) ?: 'Liāna Langa'; }
	echo '<div id="ll-preloader" data-mode="' . esc_attr( $mode ) . '" data-text="' . esc_attr( $text ) . '" aria-hidden="true">';
	if ( 'image' === $mode ) {
		echo '<div class="pl-img"><img src="' . esc_url( $img ) . '" alt=""></div>';
	} else {
		echo '<canvas></canvas>';
	}
	echo '<span class="pl-bar"><i></i></span></div>' . "\n";
}

/**
 * After a theme update, clear page caches once (LiteSpeed Cache, WP Rocket, W3TC, WP Super Cache, object cache),
 * so visitors get pages built with the new theme instead of saved copies of the old ones.
 */
add_action( 'init', function () {
	if ( get_option( 'll_theme_version' ) === LL_VERSION ) { return; }
	update_option( 'll_theme_version', LL_VERSION, true );
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'rocket_clean_domain' ) ) { rocket_clean_domain(); }
	if ( function_exists( 'w3tc_flush_all' ) ) { w3tc_flush_all(); }
	if ( function_exists( 'wp_cache_clear_cache' ) ) { wp_cache_clear_cache(); }
	wp_cache_flush();
}, 20 );
