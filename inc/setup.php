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
	foreach ( array( 'll-hero', 'll-about', 'll-books', 'll-essays', 'll-quiz', 'll-poem', 'll-civic', 'll-timeline', 'll-videos', 'll-contact' ) as $w ) {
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

/** Give a page the theme's Elementor sections (only when it has no Elementor data and no content). */
function ll_seed_elementor_page( $id ) {
	if ( ! did_action( 'elementor/loaded' ) || ! $id ) { return false; }
	if ( get_post_meta( $id, '_elementor_data', true ) ) { return false; }
	if ( '' !== trim( (string) get_post_field( 'post_content', $id ) ) ) { return false; }
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
	if ( defined( 'ELEMENTOR_VERSION' ) ) { update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION ); }
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( ll_elementor_front_data() ) ) );
	return true;
}

/* A front page made before Elementor was active gets its sections as soon as Elementor is on. */
add_action( 'admin_init', function () {
	if ( ! current_user_can( 'edit_theme_options' ) || ! did_action( 'elementor/loaded' ) ) { return; }
	$front = (int) get_option( 'page_on_front' );
	if ( $front && (int) get_option( 'll_front_page_id' ) === $front && ! get_post_meta( $front, '_elementor_data', true ) ) {
		ll_seed_elementor_page( $front );
	}
} );

add_action( 'admin_post_ll_seed_front', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) { wp_die( 'Nav atļaujas.' ); }
	check_admin_referer( 'll_seed_front' );
	$front = (int) get_option( 'page_on_front' );
	$ok    = ll_seed_elementor_page( $front );
	wp_safe_redirect( admin_url( 'themes.php?page=liana-langa&seeded=' . ( $ok ? 1 : 0 ) ) );
	exit;
} );

add_action( 'admin_post_ll_create_menu', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) { wp_die( 'Nav atļaujas.' ); }
	check_admin_referer( 'll_create_menu' );
	ll_create_primary_menu();
	ll_create_footer_menu();
	wp_safe_redirect( admin_url( 'nav-menus.php?action=locations' ) );
	exit;
} );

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
	ll_seed_elementor_page( $id );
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
		<?php
		$front    = (int) get_option( 'page_on_front' );
		$is_page  = 'page' === get_option( 'show_on_front' ) && $front;
		$built    = $is_page && function_exists( 'll_is_elementor_page' ) && ll_is_elementor_page( $front );
		$seeded   = isset( $_GET['seeded'] ) ? (int) $_GET['seeded'] : -1; // phpcs:ignore
		$rows     = array(
			array( 'Elementor', $has_el ? 'aktivizēts' : 'nav aktivizēts — Spraudņi → Elementor → Aktivizēt', $has_el ),
			array( 'Sākumlapa', $is_page ? '„' . get_the_title( $front ) . '” (statiska lapa)' : 'rāda jaunākos ierakstus — Elementor to nevar rediģēt', $is_page ),
			array( 'Sākumlapa veidota ar Elementor', $built ? 'jā' : 'nē', $built ),
			array( 'Galvenā izvēlne (augšā)', has_nav_menu( 'primary' ) ? 'piešķirta' : 'nav — galvenē rāda noklusējuma saites', has_nav_menu( 'primary' ) ),
			array( 'Kājenes izvēlne (apakšā)', has_nav_menu( 'footer' ) ? 'piešķirta' : 'nav — kājenē rāda noklusējuma saites', has_nav_menu( 'footer' ) ),
		);
		?>
		<?php if ( 1 === $seeded ) : ?><div class="notice notice-success"><p>Sākumlapai pievienotas visas sadaļas. Tagad to var rediģēt ar Elementor.</p></div><?php endif; ?>
		<?php if ( 0 === $seeded ) : ?><div class="notice notice-warning"><p>Sadaļas netika pievienotas: lapai jau ir saturs vai Elementor dati, vai Elementor nav aktīvs.</p></div><?php endif; ?>
		<table class="widefat striped" style="max-width:760px;margin:16px 0 8px">
			<tbody>
			<?php foreach ( $rows as $r ) : ?>
				<tr><td style="width:240px"><strong><?php echo esc_html( $r[0] ); ?></strong></td><td><?php echo $r[2] ? '✅ ' : '⚠️ '; echo esc_html( $r[1] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p>
			<?php if ( $is_page && $has_el ) : ?>
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post.php?post=' . $front . '&action=elementor' ) ); ?>">Rediģēt sākumlapu ar Elementor</a>
				<?php if ( ! $built ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline">
					<?php wp_nonce_field( 'll_seed_front' ); ?><input type="hidden" name="action" value="ll_seed_front">
					<button class="button">Pievienot sadaļas esošajai sākumlapai</button>
				</form>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( ! has_nav_menu( 'primary' ) || ! has_nav_menu( 'footer' ) ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline">
					<?php wp_nonce_field( 'll_create_menu' ); ?><input type="hidden" name="action" value="ll_create_menu">
					<button class="button">Izveidot trūkstošās izvēlnes</button>
				</form>
			<?php endif; ?>
			<?php if ( has_nav_menu( 'primary' ) || has_nav_menu( 'footer' ) ) : ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php?action=locations' ) ); ?>">Rediģēt izvēlnes</a>
			<?php endif; ?>
		</p>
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
		<h2>Galvenes pogas un izvēlne</h2>
		<p>Saites galvenē nāk no <a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>">Izskats → Izvēlnes</a> (vieta “Galvenā izvēlne”). Pievieno, dzēs vai pārkārto tās kā jebkuru WordPress izvēlni. Saite uz sadaļu: pielāgota saite <code>/#gramatas</code>.</p>
		<p>Lai saite izskatās kā <strong>poga</strong>: Izvēlnes ekrānā augšā “Ekrāna iestatījumi” → atzīmē “CSS klases”, tad saitei ieraksti klasi <code>poga</code> (pilna) vai <code>poga-line</code> (ar apmali).</p>
		<p>Sarkanā poga labajā pusē: <a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=ll_contacts' ) ); ?>">Izskats → Pielāgot → Liāna Langa</a> → “Galvenes pogas teksts” un “saite”. Tukšs teksts = bez pogas.</p>
		<h2>Kājenes saites</h2>
		<p>Saites apakšā nāk no izvēlnes vietā “Kājenes izvēlne (apakšā)”. Tēma to izveido ar saitēm uz <em>Lietošanas noteikumi</em>, <em>Privātuma politika</em> un <em>Cookies</em>. Ja šīs lapas jau ir vietnē, izvēlne saista tieši ar tām.</p>
		<h2>Vārds galvenē un daļiņās</h2>
		<p>Augšējais kreisais nosaukums un daļiņu vārds pēc noklusējuma ņemti no <a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>">Iestatījumi → Vispārīgi → Vietnes nosaukums</a> (pirmais vārds pirmajā rindā, pārējais otrajā). Daļiņu vārdu var mainīt arī Elementor galvenes logrīkā.</p>
	</div>
	<?php
}
