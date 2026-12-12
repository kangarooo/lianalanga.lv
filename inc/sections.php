<?php
/**
 * Sadaļu renderētāji. Tos izsauc Elementor logrīki un sākumlapa bez Elementor.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Inline HTML allowed in short fields (titles, list values). */
function ll_inline( $html ) {
	return wp_kses( (string) $html, array(
		'em' => array(), 'i' => array(), 'cite' => array(), 'strong' => array(), 'b' => array(), 'br' => array(),
		'a'  => array( 'href' => true, 'target' => true, 'rel' => true ),
	) );
}

/** href/target/rel from an Elementor URL control value (or a plain string). */
function ll_link_attrs( $url ) {
	if ( is_string( $url ) ) { $url = array( 'url' => $url ); }
	$href = isset( $url['url'] ) ? $url['url'] : '';
	if ( '' === $href ) { return ''; }
	if ( 0 === strpos( $href, '/' ) && 0 !== strpos( $href, '//' ) ) { $href = home_url( $href ); }
	$out = ' href="' . esc_url( $href ) . '"';
	if ( ! empty( $url['is_external'] ) ) { $out .= ' target="_blank"'; }
	$rel = array();
	if ( ! empty( $url['is_external'] ) ) { $rel[] = 'noopener'; }
	if ( ! empty( $url['nofollow'] ) ) { $rel[] = 'nofollow'; }
	if ( $rel ) { $out .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"'; }
	return $out;
}

function ll_anchor( $a ) {
	return ! empty( $a['anchor'] ) ? ' id="' . esc_attr( $a['anchor'] ) . '"' : '';
}

function ll_head( $a, $with_button = true ) {
	$btn = $with_button && ! empty( $a['btn_text'] ) ? ll_link_attrs( isset( $a['btn_url'] ) ? $a['btn_url'] : '' ) : '';
	if ( $with_button && ! empty( $a['btn_text'] ) && '' === $btn && 'essays' === ( $a['_section'] ?? '' ) ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		$btn = ' href="' . esc_url( $posts_page ? get_permalink( $posts_page ) : home_url( '/blogs/' ) ) . '"';
	}
	echo '<div class="head-row"><div>';
	if ( ! empty( $a['kicker'] ) ) { echo '<p class="kicker">' . esc_html( $a['kicker'] ) . '</p>'; }
	echo '<h2 data-scramble>' . esc_html( $a['title'] ) . '</h2></div>';
	if ( $btn ) { echo '<a class="btn btn-line"' . $btn . ' data-magnet>' . esc_html( $a['btn_text'] ) . '</a>'; } // phpcs:ignore
	echo '</div>';
}

function ll_rows( $rows ) {
	echo '<ul class="rows">';
	foreach ( (array) $rows as $r ) {
		echo '<li><b>' . ll_inline( $r['label'] ?? '' ) . '</b><span>' . ll_inline( $r['value'] ?? '' ) . '</span></li>'; // phpcs:ignore
	}
	echo '</ul>';
}

/** Default portrait shipped with the theme: assets/img/liana_langa.jpg (empty if the file is missing). */
function ll_default_portrait() {
	foreach ( array( 'liana_langa.jpg', 'liana_langa.webp', 'liana_langa.png' ) as $f ) {
		if ( file_exists( LL_DIR . '/assets/img/' . $f ) ) {
			return LL_URI . '/assets/img/' . $f;
		}
	}
	return '';
}

/* ---------- Hero ---------- */
function ll_render_hero( $s = array() ) {
	$a = ll_args( 'hero', $s );
	$name = trim( str_replace( "\r", '', (string) $a['name'] ) );
	if ( '' === $name ) { $d = ll_defaults(); $name = $d['hero']['name']; }
	$img = is_array( $a['image'] ) && ! empty( $a['image']['url'] ) ? $a['image']['url'] : '';
	if ( ! $img ) { $img = get_theme_mod( 'll_portrait', '' ); }
	if ( ! $img ) { $img = ll_default_portrait(); }
	?>
	<section class="hero ll-hero" id="top" data-name="<?php echo esc_attr( $name ); ?>">
		<canvas class="hero-canvas" aria-hidden="true"></canvas>
		<div class="wrap hero-grid">
			<div class="hero-text">
				<?php if ( $a['eyebrow'] ) : ?><p class="eyebrow"><span class="dot"></span><?php echo esc_html( $a['eyebrow'] ); ?></p><?php endif; ?>
				<h1 class="sr-only"><?php echo esc_html( str_replace( "\n", ' ', $name ) ); ?></h1>
				<div class="hero-space" aria-hidden="true"></div>
				<?php if ( $a['lead'] ) : ?><p class="hero-lead"><?php echo esc_html( $a['lead'] ); ?></p><?php endif; ?>
				<?php if ( 'yes' === $a['show_form'] ) : $fid = 'word-' . wp_rand( 100, 999 ); ?>
				<form class="word-form" autocomplete="off">
					<label for="<?php echo esc_attr( $fid ); ?>" class="word-label"><?php echo esc_html( $a['form_label'] ); ?></label>
					<div class="word-row">
						<textarea id="<?php echo esc_attr( $fid ); ?>" class="word-input" rows="1" maxlength="60" placeholder="<?php echo esc_attr( $a['placeholder'] ); ?>" spellcheck="false" aria-describedby="<?php echo esc_attr( $fid ); ?>-hint"></textarea>
						<button class="btn btn-solid" type="submit" data-magnet><?php echo esc_html( $a['btn_make'] ); ?></button>
						<button class="btn btn-line word-save" type="button" data-magnet><?php echo esc_html( $a['btn_save'] ); ?></button>
					</div>
					<?php if ( ! empty( $a['hint'] ) ) : ?><p class="word-hint" id="<?php echo esc_attr( $fid ); ?>-hint"><?php echo esc_html( $a['hint'] ); ?></p><?php endif; ?>
				</form>
				<?php endif; ?>
				<?php if ( 'yes' === ( $a['show_wotd'] ?? '' ) ) { ll_render_wotd( $a['wotd'] ?? '' ); } ?>
			</div>
			<div class="portrait<?php echo $img ? '' : ' no-photo'; ?>" data-tilt>
				<div class="portrait-frame spot">
					<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( str_replace( "\n", ' ', $name ) ); ?>" width="720" height="900" fetchpriority="high"><?php endif; ?>
				</div>
			</div>
		</div>
		<?php if ( ! empty( $a['facts'] ) ) : ?>
		<div class="wrap"><ul class="facts">
			<?php foreach ( $a['facts'] as $f ) : ?>
				<li><strong data-count="<?php echo esc_attr( (int) $f['num'] ); ?>" data-suffix="<?php echo esc_attr( $f['suffix'] ); ?>"><?php echo esc_html( $f['num'] . $f['suffix'] ); ?></strong><span><?php echo esc_html( $f['label'] ); ?></span></li>
			<?php endforeach; ?>
		</ul></div>
		<?php endif; ?>
		<div class="band" aria-hidden="true"></div>
	</section>
	<?php
}

/* ---------- About ---------- */
function ll_render_about( $s = array() ) {
	$a = ll_args( 'about', $s );
	?>
	<section class="section about"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<div class="split">
				<div>
					<p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p>
					<h2 data-scramble><?php echo esc_html( $a['title'] ); ?></h2>
					<?php if ( $a['quote'] ) : ?>
					<blockquote class="pull"><p><?php echo esc_html( $a['quote'] ); ?></p><footer><?php echo ll_inline( $a['quote_source'] ); // phpcs:ignore ?></footer></blockquote>
					<?php endif; ?>
				</div>
				<div class="prose"><?php echo wp_kses_post( $a['body'] ); ?></div>
			</div>
			<?php if ( ! empty( $a['works'] ) ) : ?>
			<ul class="works">
				<?php foreach ( $a['works'] as $w ) : ?>
					<li class="spot"><span class="year"><?php echo esc_html( $w['year'] ); ?></span><strong><?php echo ll_inline( $w['title'] ); // phpcs:ignore ?></strong><span><?php echo esc_html( $w['text'] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/* ---------- Books ---------- */
/**
 * Book cover image: the one chosen in Elementor, otherwise a file in the theme's assets/img/gramatas/
 * named after the title (“Iepūt taurītē, Skorpion!” → ieput_taurite_skorpion.jpeg), otherwise none (coloured cover).
 */
function ll_book_cover( $b ) {
	$c = $b['cover'] ?? '';
	$c = is_array( $c ) ? ( $c['url'] ?? '' ) : (string) $c;
	if ( $c ) { return $c; }
	$slug = trim( preg_replace( '/[^a-z0-9]+/', '_', strtolower( remove_accents( (string) ( $b['title'] ?? '' ) ) ) ), '_' );
	if ( '' === $slug ) { return ''; }
	foreach ( array( 'jpeg', 'jpg', 'webp', 'png' ) as $ext ) {
		if ( file_exists( LL_DIR . "/assets/img/gramatas/$slug.$ext" ) ) { return LL_URI . "/assets/img/gramatas/$slug.$ext"; }
	}
	return '';
}

function ll_render_books( $s = array() ) {
	$a = ll_args( 'books', $s );
	?>
	<section class="section books"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<?php ll_head( $a ); ?>
			<ol class="shelf">
				<?php foreach ( (array) $a['books'] as $b ) :
					$style = '--c1:' . sanitize_hex_color( $b['c1'] ) . ';--c2:' . sanitize_hex_color( $b['c2'] ) . ';';
					if ( ! empty( $b['ink'] ) ) { $style .= '--cink:' . sanitize_hex_color( $b['ink'] ) . ';'; }
					$cover = ll_book_cover( $b );
					?>
					<li class="book" style="<?php echo esc_attr( $style ); ?>" data-tilt data-title="<?php echo esc_attr( $b['title'] ); ?>" data-meta="<?php echo esc_attr( trim( $b['year'] . ' · ' . $b['publisher'], ' ·' ) ); ?>" data-about="<?php echo esc_attr( $b['about'] ?? '' ); ?>" data-excerpt="<?php echo esc_attr( $b['excerpt'] ?? '' ); ?>" data-link="<?php echo esc_url( is_array( $b['link'] ?? '' ) ? ( $b['link']['url'] ?? '' ) : ( $b['link'] ?? '' ) ); ?>" data-cover="<?php echo esc_url( $cover ); ?>">
						<?php if ( $cover ) : ?>
						<div class="cover has-img"><span class="cover-bg" style="background-image:url('<?php echo esc_url( $cover ); ?>')"></span><img class="cover-img" src="<?php echo esc_url( $cover ); ?>" alt="<?php echo esc_attr( 'Grāmatas “' . $b['title'] . '” vāks' ); ?>" loading="lazy" decoding="async"></div>
						<?php else : ?>
						<div class="cover"><span class="cover-title"><?php echo esc_html( $b['title'] ); ?></span><span class="cover-author">Liāna Langa</span></div>
						<?php endif; ?>
						<p class="book-meta"><b><?php echo esc_html( $b['year'] ); ?></b> <?php echo esc_html( $b['publisher'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
			<?php if ( ! empty( $a['list1'] ) || ! empty( $a['list2'] ) ) : ?>
			<div class="split split--even">
				<?php if ( ! empty( $a['list1'] ) ) : ?><div><h3 class="sub"><?php echo esc_html( $a['list1_title'] ); ?></h3><?php ll_rows( $a['list1'] ); ?></div><?php endif; ?>
				<?php if ( ! empty( $a['list2'] ) ) : ?><div><h3 class="sub"><?php echo esc_html( $a['list2_title'] ); ?></h3><?php ll_rows( $a['list2'] ); ?></div><?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Card data for a post: source label, clean title, short excerpt.
 * Her articles begin with a source line such as
 *   "Avots: TELOS.LV …"  or  "Avots: LA.LV Liāna Langa, “Latvijas Avīze”, AS “Latvijas Mediji” …".
 * That line becomes the card's source label and is removed from the excerpt.
 */
function ll_post_card( $post, $words = 34 ) {
	$post = get_post( $post );
	$raw  = has_excerpt( $post ) ? $post->post_excerpt : $post->post_content;
	$raw  = preg_replace( '~</?(p|br|div|h[1-6]|li|ul|ol|blockquote|figure|figcaption|tr|td)\b[^>]*>~i', ' ', strip_shortcodes( $raw ) );
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $raw ) ) );
	$text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
	$src  = '';
	if ( preg_match( '/^Avots:\s*(\S+)\s*/u', $text, $m ) ) {
		$text = substr( $text, strlen( $m[0] ) );
		$map  = array( 'TELOS.LV' => 'Telos', 'LA.LV' => 'Latvijas Avīze', 'LSM.LV' => 'LSM', 'DELFI.LV' => 'Delfi', 'TVNET.LV' => 'TVNET', 'LVPORTALS.LV' => 'LV portāls' );
		$src  = isset( $map[ strtoupper( $m[1] ) ] ) ? $map[ strtoupper( $m[1] ) ] : rtrim( $m[1], '.:' );
		// "Liāna Langa, “Kultūrzīmes”, AS “Latvijas Mediji”" → publication name, then drop the byline
		if ( preg_match( '/^Liāna Langa,\s*[„“"]([^”"]+)[”"](?:,\s*AS\s*[„“"][^”"]+[”"])?\s*/u', $text, $b ) ) {
			$src  = $b[1];
			$text = substr( $text, strlen( $b[0] ) );
		}
	}
	if ( ! $src ) {
		$cat = get_the_category( $post->ID );
		$src = ( $cat && 'uncategorized' !== $cat[0]->slug ) ? $cat[0]->name : '';
	}
	/* Image: the featured image, or else the first image in the article. */
	$img = get_the_post_thumbnail_url( $post, 'medium_large' );
	$alt = $img ? get_post_meta( get_post_thumbnail_id( $post ), '_wp_attachment_image_alt', true ) : '';
	if ( ! $img && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $post->post_content, $im ) ) {
		$img = $im[1];
	}
	return array(
		'src'     => $src,
		'img'     => $img,
		'alt'     => $alt,
		'date'    => get_the_date( 'j. F Y', $post ),
		'title'   => preg_replace( '/^Liāna Langa:\s*/u', '', get_the_title( $post ) ),
		'excerpt' => wp_trim_words( $text, $img ? $words : max( $words, 110 ), '…' ),
		'href'    => get_permalink( $post ),
	);
}

/** One article card (used by the news page and the Essays widget). */
function ll_essay_card( $c, $link_text = 'Lasīt rakstu', $show_excerpt = true ) {
	$has_img = $show_excerpt && ! empty( $c['img'] );
	echo '<li><a class="essay spot' . ( $has_img ? ' has-img' : '' ) . '" href="' . esc_url( $c['href'] ) . '">';
	if ( $has_img ) {
		echo '<span class="thumb"><img src="' . esc_url( $c['img'] ) . '" alt="' . esc_attr( $c['alt'] ?? '' ) . '" loading="lazy" decoding="async"></span>';
	}
	$meta = array_filter( array( $c['src'] ?? '', $show_excerpt ? ( $c['date'] ?? '' ) : '' ) );
	echo '<span class="src">' . esc_html( implode( ' · ', $meta ) ) . '</span>';
	echo '<span class="t">' . esc_html( $c['title'] ) . '</span>';
	if ( $show_excerpt && ! empty( $c['excerpt'] ) ) { echo '<span class="ex"><span>' . esc_html( $c['excerpt'] ) . '</span></span>'; }
	echo '<span class="go">' . esc_html( $link_text ) . '</span></a></li>';
}

/* ---------- Essays (latest posts or manual list) ---------- */
function ll_render_essays( $s = array() ) {
	$a = ll_args( 'essays', $s );
	$a['_section'] = 'essays';
	$cards = array();
	if ( 'posts' === $a['source'] ) {
		$q = new WP_Query( array(
			'posts_per_page'      => max( 1, (int) $a['count'] ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'cat'                 => $a['category'] ? (int) $a['category'] : 0,
		) );
		foreach ( $q->posts as $p ) {
			$cards[] = ll_post_card( $p, 22 );
		}
		wp_reset_postdata();
	}
	if ( ! $cards ) {
		foreach ( (array) $a['items'] as $i ) {
			$u = is_array( $i['url'] ) ? $i['url']['url'] : $i['url'];
			$cards[] = array( 'src' => $i['src'], 'title' => $i['title'], 'href' => 0 === strpos( $u, '/' ) ? home_url( $u ) : $u );
		}
	}
	?>
	<section class="section essays"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<?php ll_head( $a ); ?>
			<ul class="essay-grid">
				<?php foreach ( $cards as $c ) { ll_essay_card( $c, $a['link_text'], 'yes' === $a['show_excerpt'] ); } ?>
			</ul>
		</div>
	</section>
	<?php
}

/* ---------- Quiz ---------- */
function ll_render_quiz( $s = array() ) {
	$a = ll_args( 'quiz', $s );
	$data = array();
	foreach ( (array) $a['items'] as $i ) {
		$x = array_values( array_filter( array_map( 'trim', preg_split( '/\r?\n|,/', (string) $i['x'] ) ) ) );
		if ( $i['w'] && $i['a'] && $x ) { $data[] = array( 'w' => $i['w'], 'a' => $i['a'], 'x' => $x ); }
	}
	?>
	<section class="section game"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap split">
			<div>
				<p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p>
				<h2 data-scramble><?php echo esc_html( $a['title'] ); ?></h2>
				<?php if ( $a['intro'] ) : ?><p class="game-intro"><?php echo esc_html( $a['intro'] ); ?></p><?php endif; ?>
			</div>
			<div class="quiz spot ll-quiz" aria-live="polite" data-quiz="<?php echo esc_attr( wp_json_encode( $data ) ); ?>" data-share="<?php echo esc_attr( $a['share_text'] ); ?>">
				<div class="quiz-top"><span class="q-step">1 / <?php echo count( $data ); ?></span><span class="q-score">0 punkti</span></div>
				<p class="quiz-word q-word"><?php echo $data ? esc_html( $data[0]['w'] ) : ''; ?></p>
				<p class="quiz-hint"><?php echo esc_html( $a['hint'] ); ?></p>
				<div class="quiz-options q-options"></div>
				<div class="quiz-end q-end" hidden>
					<p class="quiz-result q-result"></p>
					<div class="quiz-actions">
						<button class="btn btn-solid q-share" type="button" data-magnet>Dalīties ar rezultātu</button>
						<button class="btn btn-line q-again" type="button" data-magnet>Spēlēt vēlreiz</button>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/* ---------- Civic ---------- */
function ll_render_civic( $s = array() ) {
	$a = ll_args( 'civic', $s );
	?>
	<section class="section civic"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap split">
			<div>
				<p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p>
				<h2 data-scramble><?php echo esc_html( $a['title'] ); ?></h2>
			</div>
			<div>
				<?php if ( $a['lead'] ) : ?><p class="civic-lead"><?php echo esc_html( $a['lead'] ); ?></p><?php endif; ?>
				<?php ll_rows( $a['rows'] ); ?>
			</div>
		</div>
	</section>
	<?php
}

/* ---------- Videos ---------- */
function ll_render_videos( $s = array() ) {
	$a = ll_args( 'videos', $s );
	$data = array();
	foreach ( (array) $a['items'] as $v ) {
		$id = trim( (string) $v['id'] );
		if ( preg_match( '~(?:v=|youtu\.be/|embed/|shorts/)([\w-]{11})~', $id, $m ) ) { $id = $m[1]; }
		if ( preg_match( '/^[\w-]{11}$/', $id ) ) { $data[] = array( 'id' => $id, 'title' => (string) $v['title'] ); }
	}
	?>
	<section class="section video"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<?php ll_head( $a ); ?>
			<div class="video-grid ll-videos" data-videos="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
				<?php foreach ( $data as $v ) : ?>
					<a class="vcard" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $v['id'] ); ?>" data-id="<?php echo esc_attr( $v['id'] ); ?>">
						<span class="vthumb"><img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $v['id'] . '/hqdefault.jpg' ); ?>" alt="" loading="lazy" width="480" height="270"><span class="vplay"></span></span>
						<span class="vtitle"><?php echo esc_html( $v['title'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/* ---------- Contact ---------- */
function ll_render_contact( $s = array() ) {
	$a = ll_args( 'contact', $s );
	$email = sanitize_email( $a['email'] );
	?>
	<section class="section contact"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p>
			<h2 data-scramble><?php echo esc_html( $a['title'] ); ?></h2>
			<?php if ( $email ) : list( $u, $dmn ) = array_pad( explode( '@', $email ), 2, '' ); ?>
				<a class="contact-mail" href="<?php echo esc_url( 'mailto:' . $email ); ?>" data-magnet><?php echo esc_html( $u ); ?>@<wbr><?php echo esc_html( $dmn ); ?></a>
			<?php endif; ?>
			<?php if ( ! empty( $a['links'] ) ) : ?>
			<ul class="social">
				<?php foreach ( $a['links'] as $l ) : $attrs = ll_link_attrs( $l['url'] ); if ( ! $attrs ) { continue; } ?>
					<li><a<?php echo $attrs; // phpcs:ignore ?> data-magnet><?php echo esc_html( $l['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/** The whole front page without Elementor. */
function ll_render_front_defaults() {
	ll_render_hero();
	ll_render_about();
	ll_render_books();
	ll_render_essays();
	ll_render_quiz();
	ll_render_poem();
	ll_render_civic();
	ll_render_timeline();
	ll_render_videos();
	ll_render_contact();
}

/* ---------- Word of the day (in the hero) ---------- */
function ll_wotd_pairs( $text ) {
	$out = array();
	foreach ( preg_split( '/\r?\n/', (string) $text ) as $line ) {
		$parts = preg_split( '/\s+[—–-]\s+|:\s+/u', trim( $line ), 2 );
		if ( '' !== $parts[0] ) { $out[] = array( $parts[0], $parts[1] ?? '' ); }
	}
	return $out;
}
function ll_render_wotd( $text ) {
	$pairs = ll_wotd_pairs( $text );
	if ( ! $pairs ) { return; }
	$day   = (int) floor( ( time() + (int) wp_date( 'Z' ) ) / DAY_IN_SECONDS );
	$today = $pairs[ $day % count( $pairs ) ];
	?>
	<p class="wotd ll-wotd" data-words="<?php echo esc_attr( wp_json_encode( $pairs ) ); ?>"><span class="wotd-k">Vārds dienai</span><b class="wotd-w" data-dia><?php echo esc_html( $today[0] ); ?></b><span class="wotd-m"><?php echo esc_html( $today[1] ); ?></span><button type="button" class="wotd-share">Dalīties</button></p>
	<?php
}

/* ---------- Fridge poetry ---------- */
function ll_render_poem( $s = array() ) {
	$a = ll_args( 'poem', $s );
	?>
	<section class="section poem"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<div class="head-row"><div><p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p><h2><?php echo esc_html( $a['title'] ); ?></h2></div></div>
			<?php if ( $a['intro'] ) : ?><p class="poem-intro"><?php echo esc_html( $a['intro'] ); ?></p><?php endif; ?>
			<div class="ll-poem" data-words="<?php echo esc_attr( $a['words'] ); ?>">
				<div class="poem-board" data-empty="<?php echo esc_attr( $a['empty'] ); ?>" aria-label="Tavs dzejolis"></div>
				<div class="poem-side">
					<div class="poem-tray" aria-label="Vārdi"></div>
					<div class="poem-actions">
						<button class="btn btn-solid btn-sm poem-save" type="button" data-magnet>Lejupielādēt attēlu</button>
						<button class="btn btn-line btn-sm poem-share" type="button" data-magnet>Dalīties ar saiti</button>
						<button class="btn btn-line btn-sm poem-new" type="button">Citi vārdi</button>
						<button class="btn btn-line btn-sm poem-clear" type="button">Notīrīt</button>
					</div>
					<p class="poem-hint">Velc vārdu uz lapas vai pieskaries tam. Pieskāriens vārdam uz lapas to noņem.</p>
				</div>
			</div>
		</div>
	</section>
	<?php
}

/* ---------- Council timeline ---------- */
function ll_render_timeline( $s = array() ) {
	$a = ll_args( 'timeline', $s );
	$items = array();
	if ( 'posts' === ( $a['source'] ?? '' ) ) {
		$q = new WP_Query( array(
			'posts_per_page'      => max( 1, (int) $a['count'] ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'cat'                 => $a['category'] ? (int) $a['category'] : 0,
			'order'               => 'DESC',
		) );
		foreach ( array_reverse( $q->posts ) as $p ) {
			$c = ll_post_card( $p, 22 );
			$items[] = array( 'date' => $c['date'], 'title' => $c['title'], 'text' => $c['excerpt'], 'video' => '', 'url' => $c['href'], 'img' => $c['img'] );
		}
		wp_reset_postdata();
	}
	if ( ! $items ) {
		foreach ( (array) $a['items'] as $i ) {
			$u = $i['url'] ?? '';
			$u = is_array( $u ) ? ( $u['url'] ?? '' ) : $u;
			$items[] = array( 'date' => $i['date'], 'title' => $i['title'], 'text' => $i['text'], 'video' => $i['video'] ?? '', 'url' => $u, 'img' => '' );
		}
	}
	?>
	<section class="section timeline"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap">
			<div class="head-row">
				<div><p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p><h2><?php echo esc_html( $a['title'] ); ?></h2></div>
				<div class="tl-nav"><button class="btn btn-line btn-sm tl-prev" type="button" aria-label="Iepriekšējais">←</button><button class="btn btn-line btn-sm tl-next" type="button" aria-label="Nākamais">→</button></div>
			</div>
		</div>
		<div class="ll-timeline">
			<div class="tl-line" aria-hidden="true"><i></i></div>
			<ol class="tl-track" tabindex="0" aria-label="Laika līnija">
				<?php foreach ( $items as $i ) :
					$vid = trim( (string) $i['video'] );
					if ( preg_match( '~(?:v=|youtu\.be/|embed/|shorts/)([\w-]{11})~', $vid, $m ) ) { $vid = $m[1]; }
					if ( ! preg_match( '/^[\w-]{11}$/', $vid ) ) { $vid = ''; }
					?>
					<li class="tl-item">
						<span class="tl-date"><?php echo esc_html( $i['date'] ); ?></span>
						<h3><?php echo esc_html( $i['title'] ); ?></h3>
						<?php if ( $i['text'] ) : ?><p><?php echo esc_html( $i['text'] ); ?></p><?php endif; ?>
						<?php if ( $vid ) : ?>
							<a class="tl-video" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $vid ); ?>" data-id="<?php echo esc_attr( $vid ); ?>" aria-label="<?php echo esc_attr( 'Video: ' . $i['title'] ); ?>"><img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $vid . '/hqdefault.jpg' ); ?>" alt="" loading="lazy" width="480" height="270"></a>
						<?php elseif ( ! empty( $i['img'] ) ) : ?>
							<a class="tl-video tl-img" href="<?php echo esc_url( $i['url'] ); ?>"><img src="<?php echo esc_url( $i['img'] ); ?>" alt="" loading="lazy"></a>
						<?php endif; ?>
						<?php if ( $i['url'] ) : ?><a href="<?php echo esc_url( $i['url'] ); ?>">Lasīt vairāk →</a><?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
	<?php
}

/* ---------- Poem with audio ---------- */
function ll_render_audio( $s = array() ) {
	$a   = ll_args( 'audio', $s );
	$src = is_array( $a['audio'] ) ? ( $a['audio']['url'] ?? '' ) : (string) $a['audio'];
	$txt = trim( (string) $a['text'] );
	$editor = function_exists( 'll_is_elementor_preview' ) && ll_is_elementor_preview();
	if ( ( ! $src || '' === $txt ) && ! $editor ) { return; }
	?>
	<section class="section audio-poem"<?php echo ll_anchor( $a ); // phpcs:ignore ?>>
		<div class="wrap split">
			<div>
				<p class="kicker"><?php echo esc_html( $a['kicker'] ); ?></p>
				<?php if ( $a['title'] ) : ?><h2><?php echo esc_html( $a['title'] ); ?></h2><?php endif; ?>
				<?php if ( $a['source'] ) : ?><p class="audio-source"><?php echo esc_html( $a['source'] ); ?></p><?php endif; ?>
			</div>
			<?php if ( $src && '' !== $txt ) : ?>
			<div class="ll-audio" data-src="<?php echo esc_url( $src ); ?>">
				<div class="audio-top"><button class="audio-play" type="button" aria-label="Atskaņot" aria-pressed="false"></button><div class="audio-bar"><i></i></div></div>
				<p class="poem-text"><?php echo esc_html( $txt ); ?></p>
			</div>
			<?php else : ?>
			<p class="audio-empty">Pievieno audio ierakstu un dzejoļa tekstu logrīka iestatījumos. Lapā sadaļa parādīsies, kad būs abi.</p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}
