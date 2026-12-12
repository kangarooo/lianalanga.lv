<?php
/**
 * English version.
 *
 * Without a translation plugin: “?lang=en” on any address shows the theme in English (front page sections,
 * menu, buttons, footer, game, 404, search). Links to posts and pages keep “?lang=en”, so visitors stay in English.
 * Posts and pages themselves stay in the language they were written in.
 * With Polylang active, its language is used instead (and its own language links).
 *
 * Translations: exact Latvian text → English. Texts typed into Elementor are translated too when they are
 * the same as the theme's default texts; other custom texts stay as typed.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ll_polylang() { return function_exists( 'pll_current_language' ); }

function ll_lang() {
	static $lang = null;
	if ( null !== $lang ) { return $lang; }
	if ( ll_polylang() ) {
		$l = pll_current_language( 'slug' );
		$lang = ( $l && 0 === strpos( $l, 'en' ) ) ? 'en' : 'lv';
		return $lang;
	}
	$q = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$lang = ( 'en' === $q ) ? 'en' : 'lv';
	return $lang;
}
function ll_is_en() { return 'en' === ll_lang(); }

function ll_t( $s ) {
	if ( ! ll_is_en() || ! is_string( $s ) ) { return $s; }
	$d = ll_en_strings();
	return isset( $d[ $s ] ) ? $d[ $s ] : $s;
}
function ll_tr_deep( $v ) {
	if ( is_array( $v ) ) { return array_map( 'll_tr_deep', $v ); }
	return ll_t( $v );
}

/** Address of the current page in the other language. */
function ll_lang_url( $lang ) {
	$here = ( is_ssl() ? 'https://' : 'http://' ) . ( isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '' ) . ( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/' );
	return 'en' === $lang ? add_query_arg( 'lang', 'en', $here ) : remove_query_arg( 'lang', $here );
}

/** LV | EN switch in the header. */
function ll_lang_switch() {
	$items = array();
	if ( ll_polylang() && function_exists( 'pll_the_languages' ) ) {
		foreach ( (array) pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) ) as $l ) {
			$items[] = array( strtoupper( substr( $l['slug'], 0, 2 ) ), $l['url'], ! empty( $l['current_lang'] ), $l['slug'] );
		}
	} else {
		$items = array( array( 'LV', ll_lang_url( 'lv' ), ! ll_is_en(), 'lv' ), array( 'EN', ll_lang_url( 'en' ), ll_is_en(), 'en' ) );
	}
	if ( count( $items ) < 2 ) { return; }
	echo '<nav class="lang-switch" aria-label="Valoda / Language">';
	foreach ( $items as $i ) {
		printf( '<a href="%s" hreflang="%s" lang="%s"%s>%s</a>', esc_url( $i[1] ), esc_attr( $i[3] ), esc_attr( $i[3] ), $i[2] ? ' aria-current="true"' : '', esc_html( $i[0] ) );
	}
	echo '</nav>';
}

if ( ! ll_polylang() ) {
	/* <html lang="en-GB"> in English */
	add_filter( 'language_attributes', function ( $out ) {
		return ll_is_en() ? preg_replace( '/lang="[^"]*"/', 'lang="en-GB"', $out ) : $out;
	} );
	/* keep visitors in English: links to posts, pages, categories carry ?lang=en */
	$ll_keep = function ( $url ) { return ( ll_is_en() && ! is_admin() ) ? add_query_arg( 'lang', 'en', $url ) : $url; };
	foreach ( array( 'post_link', 'page_link', 'post_type_link', 'term_link', 'post_type_archive_link', 'day_link', 'month_link', 'year_link' ) as $f ) {
		add_filter( $f, $ll_keep );
	}
	/* search engines: the two language versions of each page */
	add_action( 'wp_head', function () {
		printf( '<link rel="alternate" hreflang="lv" href="%s">' . "\n", esc_url( ll_lang_url( 'lv' ) ) );
		printf( '<link rel="alternate" hreflang="en" href="%s">' . "\n", esc_url( ll_lang_url( 'en' ) ) );
	}, 2 );
}
/* menu item labels (Par Liānu → About …) */
add_filter( 'nav_menu_item_title', function ( $title ) { return ll_t( $title ); } );

function ll_en_strings() {
	static $d = null;
	if ( null !== $d ) { return $d; }
	$d = array(
		/* header, footer, templates */
		'Pāriet uz saturu' => 'Skip to content',
		'Galvenā izvēlne' => 'Main menu',
		'Kājenes izvēlne' => 'Footer menu',
		'Rakstīt e-pastu' => 'Send an email',
		'Ieslēgt gaišo režīmu' => 'Switch to light mode',
		'Ieslēgt tumšo režīmu' => 'Switch to dark mode',
		'Atvērt izvēlni' => 'Open menu',
		'Aizvērt izvēlni' => 'Close menu',
		'Visas tiesības aizsargātas.' => 'All rights reserved.',
		'Meklēšana' => 'Search',
		'Publicistika' => 'Writing',
		'Rezultāti: %s' => 'Results: %s',
		'Meklēt' => 'Search',
		'Meklēt rakstos…' => 'Search articles…',
		'Nekas netika atrasts.' => 'Nothing was found.',
		'Lapa nav atrasta' => 'Page not found',
		'Iespējams, tā ir pārvietota. Atgriezies sākumlapā vai meklē rakstu.' => 'It may have moved. Go back to the home page or search for an article.',
		'Uz sākumlapu' => 'Go to the home page',
		'Komentāri (%d)' => 'Comments (%d)',
		'Lasīt rakstu' => 'Read the article',
		'Lasīt vairāk →' => 'Read more →',
		'Dalīties ar rezultātu' => 'Share your score',
		'Spēlēt vēlreiz' => 'Play again',
		'Vārds dienai' => 'Word of the day',
		'Dalīties' => 'Share',
		'Iepriekšējais' => 'Previous',
		'Nākamais' => 'Next',
		'Laika līnija' => 'Timeline',
		'Atskaņot' => 'Play',
		'Grāmatas “%s” vāks' => 'Cover of “%s”',
		/* menu labels */
		'Par Liānu' => 'About', 'Par mani' => 'About me', 'Grāmatas' => 'Books', 'Raksti' => 'Writing', 'Spēle' => 'Game',
		'Ziedot' => 'Donate', 'Sazināties' => 'Contact', 'Kontakti' => 'Contact', 'Sākums' => 'Home',
		'Sabiedriskā darbība' => 'Public work', 'Rīgas dome' => 'Riga City Council',
		'Lietošanas noteikumi' => 'Terms of use', 'Privātuma politika' => 'Privacy policy', 'Sīkdatņu politika' => 'Cookie policy',
		/* hero */
		'Dzejniece · Publiciste · Rīgas domes deputāte' => 'Poet · Essayist · Riga City Council member',
		'Latviešu dzejniece un publiciste, sešu grāmatu autore: pieci dzejoļu krājumi un ceļojumu eseju grāmata. Rīgas domes deputāte, kas iestājas par latviešu valodu publiskajā telpā.' => 'Latvian poet and essayist, author of six books: five poetry collections and a book of travel essays. A member of Riga City Council who stands up for the Latvian language in public life.',
		'Ieraksti savu mīļāko latviešu vārdu vai vārdus' => 'Type your favourite Latvian word or words',
		'Enter — uzburt · Ctrl+Enter — jauna rinda · līdz 4 rindām' => 'Enter — create · Ctrl+Enter — new line · up to 4 lines',
		'piemēram, dzintars' => 'for example, dzintars',
		'Uzburt vārdu' => 'Create the word',
		'Lejupielādēt attēlu' => 'Download image',
		"veldze — patīkams vēsums, atspirdzinājums\natvasara — silts, saulains laiks rudenī\nmijkrēslis — pustumsa starp dienu un nakti\nvakarblāzma — debesu sārtums pēc saulrieta\nausma — rīta gaisma pirms saullēkta\nrasa — sīki ūdens pilieni uz zāles agrā rītā\nsarma — ledus kristāli uz kokiem un vadiem salā\ndzintars — sacietējuši senu koku sveķi, Baltijas zelts\nvelēna — zemes virskārta, ko satur zāles saknes\nšalkoņa — koku vai jūras troksnis vējā\nčaukstēt — sausi un klusi skanēt, kā lapām zem kājām\npūpols — pūkains kārkla pumpurs pavasarī\nvizbulīte — agrs pavasara zieds mežā\nsmilga — gara, tieva zāle\nvārpa — graudaugu stiebra galotne ar graudiem\nkamene — liela, pūkaina bite\ndzērve — liels gājputns ar tālu skanošu balsi\npavards — vieta mājā, kur kurina uguni\ndzija — vērpts pavediens adīšanai\nklēts — ēka graudu un mantu glabāšanai\nlāsteka — ledus vārpsta, kas karājas pie jumta malas\nputenis — sniegs, ko nes stiprs vējš\nzīle — ozola auglis; arī neliels meža putns\npaegle — kadiķis, mūžzaļš skujkoku krūms"
			=> "veldze — a pleasant coolness, refreshment\natvasara — warm, sunny weather in autumn\nmijkrēslis — the half-dark between day and night\nvakarblāzma — the red glow of the sky after sunset\nausma — the morning light before sunrise\nrasa — dew: tiny drops of water on the grass in the early morning\nsarma — hoarfrost: ice crystals on trees and wires in the cold\ndzintars — amber: hardened resin of ancient trees, the gold of the Baltic\nvelēna — turf: the top layer of soil held together by grass roots\nšalkoņa — the rustling of trees or the sea in the wind\nčaukstēt — to rustle softly and dryly, like leaves underfoot\npūpols — a fluffy pussy-willow bud in spring\nvizbulīte — an early spring flower in the woods\nsmilga — a tall, thin grass\nvārpa — an ear of grain\nkamene — a bumblebee\ndzērve — a crane, a large migratory bird with a far-carrying call\npavards — the hearth, where the fire is kept in a house\ndzija — yarn for knitting\nklēts — a granary, a building for storing grain and goods\nlāsteka — an icicle hanging from the edge of a roof\nputenis — a blizzard: snow driven by a strong wind\nzīle — an acorn; also a small woodland bird, the tit\npaegle — juniper, an evergreen shrub",
		'grāmatas: dzeja un proza, 1997–2018' => 'books: poetry and prose, 1997–2018',
		'valodas, kurās tulkota dzeja' => 'languages her poetry is translated into',
		'literatūras balvas' => 'literary awards',
		'ievēlēta Rīgas domē' => 'elected to Riga City Council',
		/* about */
		'01 / Par Liānu' => '01 / About',
		'Dzejniece, publiciste, aktīviste' => 'Poet, essayist, activist',
		'“Svarīga ir valoda.”' => '“Language matters.”',
		'Intervija laikrakstam <cite>Diena</cite>, 2018' => 'Interview with the newspaper <cite>Diena</cite>, 2018',
		'<p>Liāna Langa ir dzimusi Rīgā 1960. gadā. Mācījusies Birutas Delles gleznošanas studijā, studējusi latviešu valodu un literatūru Latvijas Universitātē, bet vēlāk filozofiju un 20. gadsimta literatūru Ņujorkas New School.</p><p>Debijas krājums <cite>Te debesis, te ciparnīca</cite> (1997) saņēma Dzejas dienu balvu. Kopumā iznākušas sešas grāmatas: pieci dzejoļu krājumi un ceļojumu eseju proza <cite>Es varēju nesteigties</cite> (2008). Latvijas Rakstnieku savienībā kopš 2001. gada.</p><p>Strādājusi par skolotāju, kino foruma <em>Arsenāls</em> programmu koordinatori, žurnāla <em>Latvju Teksti</em> redaktori un LTV raidījuma <em>Melns uz balta</em> vadītāju. Raksta kultūras un valodas publicistiku izdevumiem <em>Latvijas Avīze</em>, <em>Kultūrzīmes</em> un <em>Telos</em>.</p>'
			=> '<p>Liāna Langa was born in Riga in 1960. She studied at Biruta Delle’s painting studio, read Latvian language and literature at the University of Latvia, and later studied philosophy and 20th-century literature at The New School in New York.</p><p>Her debut collection <cite>Te debesis, te ciparnīca</cite> (1997) won the Poetry Days Award. Six books have been published in all: five poetry collections and the travel essays <cite>Es varēju nesteigties</cite> (2008). She has been a member of the Latvian Writers’ Union since 2001.</p><p>She has worked as a teacher, as programme coordinator of the film forum <em>Arsenāls</em>, as editor of the magazine <em>Latvju Teksti</em> and as host of the Latvian Television programme <em>Melns uz balta</em>. She writes on culture and language for <em>Latvijas Avīze</em>, <em>Kultūrzīmes</em> and <em>Telos</em>.</p>',
		'Opera <em>Valentīna</em>' => 'Opera <em>Valentīna</em>',
		'Libreta autore. Latvijas Nacionālā opera un balets.' => 'Librettist. Latvian National Opera and Ballet.',
		'Mūzikls <em>Leo. Pēdējā bohēma</em>' => 'Musical <em>Leo. Pēdējā bohēma</em>',
		'Dziesmu teksti Raimonda Paula mūziklam.' => 'Song lyrics for Raimonds Pauls’s musical.',
		'Dokumentālās filmas ideja un scenārijs.' => 'Idea and script for a documentary film.',
		'Literatūras raidījums Latvijas Televīzijā.' => 'Literature programme on Latvian Television.',
		/* books */
		'02 / Grāmatas' => '02 / Books',
		'Sešas grāmatas: dzeja un proza' => 'Six books: poetry and prose',
		'Skatīt literatura.lv' => 'View on literatura.lv',
		'Lietusdārzs, proza' => 'Lietusdārzs, prose',
		'Dzejoļu krājums.' => 'Poetry collection.',
		'Dzejoļu krājums. Latvijas Literatūras gada balva un Dienas Kultūras gada balva, 2010.' => 'Poetry collection. Latvian Literature Award and Diena Annual Culture Award, 2010.',
		'Ceļojumu eseju grāmata, prozā.' => 'A book of travel essays, in prose.',
		'Dzejoļu krājums. Dzejas dienu balva, 2006. Čehiski: Sešit antén, Prāga, 2010.' => 'Poetry collection. Poetry Days Award, 2006. In Czech: Sešit antén, Prague, 2010.',
		'Dzejoļu krājums. Latvijas Literatūras gada balva, 2002.' => 'Poetry collection. Latvian Literature Award, 2002.',
		'Debijas dzejoļu krājums. Dzejas dienu balva, 1997.' => 'Debut poetry collection. Poetry Days Award, 1997.',
		'Vairāk par grāmatu' => 'More about the book',
		'Balvas' => 'Awards',
		'Dzejas dienu balva' => 'Poetry Days Award',
		'Latvijas Literatūras gada balva' => 'Latvian Literature Award',
		'Dienas Kultūras gada balva' => 'Diena Annual Culture Award',
		'Tulkojumi' => 'Translations',
		'Angliski' => 'English', 'Zviedriski' => 'Swedish', 'Čehiski' => 'Czech', 'Lietuviski' => 'Lithuanian', 'Krieviski' => 'Russian',
		'<cite>De obehöriga</cite>, Upsala, 2016' => '<cite>De obehöriga</cite>, Uppsala, 2016',
		'<cite>Sešit antén</cite>, Prāga, 2010' => '<cite>Sešit antén</cite>, Prague, 2010',
		'<cite>Vienišieji</cite>, Kauņa, 2008' => '<cite>Vienišieji</cite>, Kaunas, 2008',
		'<cite>Вещество взгляда</cite>, dzejoļu izlase, 2012' => '<cite>Вещество взгляда</cite>, selected poems, 2012',
		/* essays */
		'03 / Publicistika' => '03 / Writing',
		'Raksti par valodu un kultūru' => 'Essays on language and culture',
		'Lasīt visus rakstus' => 'Read all articles',
		'Viedoklis' => 'Opinion',
		/* quiz */
		'04 / Spēle' => '04 / Game',
		'Runā latviski! Vārdu spēle' => 'Runā latviski! A word game',
		'Desmit vārdi, ko dzirdam ikdienā. Atrodi latvisko. Pārbaudi sevi un izaicini draugus.' => 'Ten loanwords heard every day in Latvia. Find the proper Latvian word. Test yourself and challenge your friends.',
		'Kā to pateikt latviski?' => 'How do you say it in Latvian?',
		'Es ieguvu {score}/{total} spēlē “Runā latviski!”. Pamēģini arī tu:' => 'I scored {score}/{total} in the “Runā latviski!” game. Try it too:',
		/* civic */
		'05 / Sabiedriskā darbība' => '05 / Public work',
		'Rīgas dome un latviešu valoda' => 'Riga City Council and the Latvian language',
		'Rīgas domes deputāte no Nacionālās apvienības “Visu Latvijai!”–“Tēvzemei un Brīvībai/LNNK”. Iestājas par latviešu valodas un kultūras saglabāšanu un stiprināšanu.' => 'Member of Riga City Council for the National Alliance “All for Latvia!”–“For Fatherland and Freedom/LNNK”. She works to preserve and strengthen the Latvian language and culture.',
		'Deputāte, ievēlēta 2025. gada pašvaldību vēlēšanās.' => 'Council member, elected in the 2025 municipal elections.',
		'Biedrības valdes priekšsēdētāja.' => 'Chair of the association’s board.',
		'Kampaņa sociālajos tīklos kopš 2022. gada.' => 'Social media campaign since 2022.',
		/* timeline */
		'06 / Rīgas dome' => '06 / Riga City Council',
		'Darbs Rīgas domē: laika līnija' => 'Work in Riga City Council: timeline',
		'Ievēlēta Rīgas domē' => 'Elected to Riga City Council',
		'Deputāte no Nacionālās apvienības, ievēlēta 2025. gada pašvaldību vēlēšanās.' => 'Council member for the National Alliance, elected in the 2025 municipal elections.',
		'Debašu runa Rīgas domē' => 'Debate speech in Riga City Council',
		'“Latvijai jābūt latviskai”' => '“Latvia must be Latvian”',
		'Rīgas domes sēde.' => 'Riga City Council session.',
		'Dzeja ar balsi' => 'Poetry read aloud',
		/* videos */
		'Runas Rīgas domē un intervijas' => 'Speeches in Riga City Council and interviews',
		'Atvērt YouTube kanālu' => 'Open the YouTube channel',
		'“Latvijai jābūt latviskai”. Rīgas domes sēde, 25.11.2026' => '“Latvia must be Latvian”. Riga City Council session, 25.11.2026',
		'“Publiskajā telpā — tikai latviešu valoda”. Replika Rīgas domē' => '“Only Latvian in public spaces”. A remark in Riga City Council',
		'Debašu runa Rīgas domē, 08.07.2026' => 'Debate speech in Riga City Council, 08.07.2026',
		'Paneļdiskusija “Kas ir cieņa pret valsts valodu?”' => 'Panel discussion “What is respect for the state language?”',
		'Saruna ar Edvardu Ratnieku' => 'A conversation with Edvards Ratnieks',
		/* contact */
		'08 / Kontakti' => '08 / Contact',
		'Uzaicinājumi, intervijas un jautājumi' => 'Invitations, interviews and questions',
	);
	return $d;
}

/* menu links to other pages keep ?lang=en */
add_filter( 'nav_menu_link_attributes', function ( $atts ) {
	if ( ! ll_is_en() || ll_polylang() || empty( $atts['href'] ) ) { return $atts; }
	$h = $atts['href'];
	if ( '#' === $h[0] ) { return $atts; }
	$home = home_url();
	if ( 0 === strpos( $h, $home ) || ( '/' === $h[0] && '/' !== ( $h[1] ?? '' ) ) ) {
		$hash = '';
		if ( false !== ( $p = strpos( $h, '#' ) ) ) { $hash = substr( $h, $p ); $h = substr( $h, 0, $p ); }
		$atts['href'] = add_query_arg( 'lang', 'en', $h ) . $hash;
	}
	return $atts;
}, 20 );
