<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'll_contacts', array( 'title' => 'Liāna Langa: portrets un kontakti', 'priority' => 30 ) );
	$fields = array(
		'll_email'    => array( 'E-pasts', 'pasts@lianalanga.lv', 'sanitize_email' ),
		'll_facebook' => array( 'Facebook saite', 'https://www.facebook.com/liana.langa', 'esc_url_raw' ),
		'll_x'        => array( 'X saite', 'https://x.com/liana_langa', 'esc_url_raw' ),
		'll_youtube'  => array( 'YouTube kanāls', 'https://www.youtube.com/@Liana_Langa', 'esc_url_raw' ),
		'll_cta'      => array( 'Galvenes pogas teksts (tukšs = bez pogas)', 'Rakstīt e-pastu', 'sanitize_text_field' ),
		'll_cta_url'  => array( 'Galvenes pogas saite (tukšs = e-pasts)', '', 'esc_url_raw' ),
		'll_year_from' => array( 'Kājene: sākuma gads (© 2025–šis gads)', '2025', 'absint' ),
		'll_copyright' => array( 'Kājene: teksts pēc nosaukuma', 'Visas tiesības aizsargātas.', 'sanitize_text_field' ),
	);
	foreach ( $fields as $id => $f ) {
		$wp->add_setting( $id, array( 'default' => $f[1], 'sanitize_callback' => $f[2] ) );
		$wp->add_control( $id, array( 'label' => $f[0], 'section' => 'll_contacts', 'type' => 'text' ) );
	}
	$wp->add_setting( 'll_portrait', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp->add_control( new WP_Customize_Image_Control( $wp, 'll_portrait', array( 'label' => 'Portrets uz karoga (4:5). Izmanto, ja Elementor galvenē nav izvēlēts cits. Ja tukšs: tēmas assets/img/liana_langa.jpg.', 'section' => 'll_contacts' ) ) );
} );
