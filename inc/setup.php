<?php
/**
 * Izskats → Liāna Langa: viena klikšķa sākumlapas izveide ar Elementor.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	add_theme_page( 'Liāna Langa', 'Liāna Langa', 'edit_theme_options', 'liana-langa', 'll_setup_page' );
} );

add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'edit_theme_options' ) || get_option( 'll_front_page_id' ) ) { return; }
	$screen = get_current_screen();
	if ( $screen && 'appearance_page_liana-langa' === $screen->id ) { return; }
	echo '<div class="notice notice-info"><p><strong>Liāna Langa:</strong> izveido sākumlapu ar visām sadaļām vienā klikšķī. <a href="' . esc_url( admin_url( 'themes.php?page=liana-langa' ) ) . '">Atvērt iestatīšanu</a></p></div>';
} );

/** Elementor data for the front page: one full-width container per widget. */
function ll_elementor_front_data() {
	$out = array();
	foreach ( array( 'll-hero', 'll-about', 'll-books', 'll-essays', 'll-quiz', 'll-civic', 'll-videos', 'll-contact' ) as $w ) {
		$out[] = array(
			'id'       => substr( md5( 'c' . $w ), 0, 7 ),
			'elType'   => 'container',
			'isInner'  => false,
			'settings' => array(
				'content_width' => 'full',
				'flex_gap'      => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
				'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			),
			'elements' => array( array(
				'id'         => substr( md5( 'w' . $w ), 0, 7 ),
				'elType'     => 'widget',
				'widgetType' => $w,
				'settings'   => new stdClass(),
				'elements'   => array(),
			) ),
		);
	}
	return $out;
}

add_action( 'admin_post_ll_create_front', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) { wp_die( 'Nav atļaujas.' ); }
	check_admin_referer( 'll_create_front' );
	$id = wp_insert_post( array(
		'post_title'  => 'Sākums',
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_content'=> '',
	), true );
	if ( is_wp_error( $id ) ) { wp_die( esc_html( $id->get_error_message() ) ); }
	if ( did_action( 'elementor/loaded' ) ) {
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) { update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION ); }
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( ll_elementor_front_data() ) ) );
	}
	if ( ! empty( $_POST['set_front'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id );
	}
	update_option( 'll_front_page_id', $id );
	wp_safe_redirect( admin_url( 'themes.php?page=liana-langa&created=' . $id ) );
	exit;
} );

function ll_setup_page() {
	$created = isset( $_GET['created'] ) ? absint( $_GET['created'] ) : 0; // phpcs:ignore
	$has_el  = did_action( 'elementor/loaded' );
	?>
	<div class="wrap">
		<h1>Liāna Langa</h1>
		<?php if ( $created ) : ?>
			<div class="notice notice-success"><p>Sākumlapa izveidota.
				<?php if ( $has_el ) : ?><a href="<?php echo esc_url( admin_url( 'post.php?post=' . $created . '&action=elementor' ) ); ?>">Rediģēt ar Elementor</a> · <?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Skatīt vietni</a></p></div>
		<?php endif; ?>
		<p>Sākumlapa sastāv no astoņām sadaļām. Katra ir atsevišķs Elementor logrīks kategorijā <strong>Liāna Langa</strong>: galvene ar daļiņu vārdu, Par mani, Grāmatas, Raksti, Spēle, Sabiedriskā darbība, Video, Kontakti.</p>
		<?php if ( ! $has_el ) : ?>
			<p><em>Elementor nav aktivizēts.</em> Lapa tiks izveidota bez Elementor, un sākumlapā tiks rādītas visas sadaļas ar noklusējuma saturu. Kad aktivizēsi Elementor, izveido lapu vēlreiz.</p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'll_create_front' ); ?>
			<input type="hidden" name="action" value="ll_create_front">
			<p><label><input type="checkbox" name="set_front" value="1" checked> Iestatīt kā vietnes sākumlapu (Iestatījumi → Lasīšana)</label></p>
			<p><button class="button button-primary">Izveidot sākumlapu</button></p>
		</form>
		<h2>Portrets uz karoga</h2>
		<p>Foto tiek rādīts virs Latvijas karoga, karogs paliek redzams kā rāmis ap to. Izvēlies attēlu vienā no divām vietām:</p>
		<ol>
			<li><strong>Elementor:</strong> sākumlapā noklikšķini uz galvenes logrīka “LL · Galvene ar daļiņu vārdu” → lauks <em>Portrets (4:5)</em> → izvēlies no Multivides bibliotēkas. Tur ir arī slīdnis karoga rāmja platumam.</li>
			<li><strong>Bez Elementor:</strong> <a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[control]=ll_portrait' ) ); ?>">Izskats → Pielāgot → Liāna Langa: portrets un kontakti → Portrets</a>.</li>
			<li><strong>Noklusējums:</strong> ja nekur nav izvēlēts attēls, tiek rādīts tēmas fails <code>assets/img/liana_langa.jpg</code>. Ja tā nav, rāda karogu.</li>
		</ol>
		<h2>Kontakti</h2>
		<p><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=ll_contacts' ) ); ?>">Izskats → Pielāgot → Liāna Langa: portrets un kontakti</a></p>
		<h2>Izvēlne</h2>
		<p>Ja izvēlne nav piešķirta, galvenē rāda saites uz sadaļām: <code>#par</code>, <code>#gramatas</code>, <code>#raksti</code>, <code>#spele</code>, <code>#video</code>. Pievieno tās kā pielāgotas saites izvēlnē “Galvenā izvēlne”, lai mainītu.</p>
	</div>
	<?php
}
