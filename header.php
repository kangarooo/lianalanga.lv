<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php ll_preloader(); ?>
<a class="skip" href="#saturs"><?php echo esc_html( ll_t( 'Pāriet uz saturu' ) ); ?></a>
<canvas id="bg" aria-hidden="true"></canvas>
<div class="glow" aria-hidden="true"></div>
<div class="cursor" aria-hidden="true"></div>
<div class="progress" aria-hidden="true"><span></span></div>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<header class="site-header">
	<div class="wrap header-inner">
		<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
			<a class="wordmark" href="<?php echo esc_url( is_front_page() ? '#top' : ( ll_is_en() && ! ll_polylang() ? add_query_arg( 'lang', 'en', home_url( '/' ) ) : home_url( '/' ) ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Liāna Langa' ); ?></a>
		<?php endif; ?>
		<nav id="nav" class="nav" aria-label="<?php echo esc_attr( ll_t( 'Galvenā izvēlne' ) ); ?>">
			<?php if ( ! ll_nav_links( 'primary' ) ) { ll_fallback_menu(); } ?>
			<?php
			$cta_text = ll_t( get_theme_mod( 'll_cta', 'Rakstīt e-pastu' ) );
			$cta_url  = get_theme_mod( 'll_cta_url', '' );
			if ( ! $cta_url ) { $mail = get_theme_mod( 'll_email', 'pasts@lianalanga.lv' ); $cta_url = $mail ? 'mailto:' . $mail : ''; }
			if ( $cta_text && $cta_url ) :
				?>
				<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn-solid btn-sm" data-magnet><?php echo esc_html( $cta_text ); ?></a>
			<?php endif; ?>
		</nav>
		<div class="header-actions">
			<?php ll_lang_switch(); ?>
			<button class="theme-toggle" type="button" id="theme-toggle" aria-label="<?php echo esc_attr( ll_t( 'Ieslēgt gaišo režīmu' ) ); ?>" aria-pressed="false" data-magnet>
				<svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>
				<svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
			</button>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav" aria-label="<?php echo esc_attr( ll_t( 'Atvērt izvēlni' ) ); ?>"><span></span><span></span></button>
		</div>
	</div>
</header>
<?php endif; ?>
