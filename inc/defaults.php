<?php
/**
 * Noklusējuma saturs. Izmanto gan Elementor logrīku sākumvērtībām,
 * gan sākumlapai bez Elementor.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ll_defaults() {
	static $d = null;
	if ( null !== $d ) { return $d; }
	$email = get_theme_mod( 'll_email', 'pasts@lianalanga.lv' );
	/* Hero name: the Site Title (Settings → General), first word on line one, the rest on line two. */
	$site  = trim( wp_strip_all_tags( get_bloginfo( 'name' ) ) );
	$name  = $site ? preg_replace( '/\s+/u', "\n", $site, 1 ) : "Liāna\nLanga";
	$d = array(
		'hero' => array(
			'eyebrow'     => 'Dzejniece · Publiciste · Rīgas domes deputāte',
			'name'        => $name,
			'lead'        => 'Latviešu dzejniece un publiciste, sešu grāmatu autore: pieci dzejoļu krājumi un ceļojumu eseju grāmata. Rīgas domes deputāte, kas iestājas par latviešu valodu publiskajā telpā.',
			'show_form'   => 'yes',
			'form_label'  => 'Ieraksti savu mīļāko latviešu vārdu vai vārdus',
			'hint'        => 'Enter — uzburt · Ctrl+Enter — jauna rinda · līdz 4 rindām',
			'placeholder' => 'piemēram, dzintars',
			'btn_make'    => 'Uzburt vārdu',
			'btn_save'    => 'Lejupielādēt attēlu',
			'image'       => array( 'url' => '' ),
			'show_wotd'   => 'yes',
			'wotd'        => "veldze — patīkams vēsums, atspirdzinājums\natvasara — silts, saulains laiks rudenī\nmijkrēslis — pustumsa starp dienu un nakti\nvakarblāzma — debesu sārtums pēc saulrieta\nausma — rīta gaisma pirms saullēkta\nrasa — sīki ūdens pilieni uz zāles agrā rītā\nsarma — ledus kristāli uz kokiem un vadiem salā\ndzintars — sacietējuši senu koku sveķi, Baltijas zelts\nvelēna — zemes virskārta, ko satur zāles saknes\nšalkoņa — koku vai jūras troksnis vējā\nčaukstēt — sausi un klusi skanēt, kā lapām zem kājām\npūpols — pūkains kārkla pumpurs pavasarī\nvizbulīte — agrs pavasara zieds mežā\nsmilga — gara, tieva zāle\nvārpa — graudaugu stiebra galotne ar graudiem\nkamene — liela, pūkaina bite\ndzērve — liels gājputns ar tālu skanošu balsi\npavards — vieta mājā, kur kurina uguni\ndzija — vērpts pavediens adīšanai\nklēts — ēka graudu un mantu glabāšanai\nlāsteka — ledus vārpsta, kas karājas pie jumta malas\nputenis — sniegs, ko nes stiprs vējš\nzīle — ozola auglis; arī neliels meža putns\npaegle — kadiķis, mūžzaļš skujkoku krūms",
			'facts'       => array(
				array( 'num' => '6', 'suffix' => '', 'label' => 'grāmatas: dzeja un proza, 1997–2018' ),
				array( 'num' => '10', 'suffix' => '+', 'label' => 'valodas, kurās tulkota dzeja' ),
				array( 'num' => '5', 'suffix' => '', 'label' => 'literatūras balvas' ),
				array( 'num' => '2025', 'suffix' => '', 'label' => 'ievēlēta Rīgas domē' ),
			),
		),
		'about' => array(
			'anchor'       => 'par',
			'kicker'       => '01 / Par Liānu',
			'title'        => 'Dzejniece, publiciste, aktīviste',
			'quote'        => '“Svarīga ir valoda.”',
			'quote_source' => 'Intervija laikrakstam <cite>Diena</cite>, 2018',
			'body'         => '<p>Liāna Langa ir dzimusi Rīgā 1960. gadā. Mācījusies Birutas Delles gleznošanas studijā, studējusi latviešu valodu un literatūru Latvijas Universitātē, bet vēlāk filozofiju un 20. gadsimta literatūru Ņujorkas New School.</p><p>Debijas krājums <cite>Te debesis, te ciparnīca</cite> (1997) saņēma Dzejas dienu balvu. Kopumā iznākušas sešas grāmatas: pieci dzejoļu krājumi un ceļojumu eseju proza <cite>Es varēju nesteigties</cite> (2008). Latvijas Rakstnieku savienībā kopš 2001. gada.</p><p>Strādājusi par skolotāju, kino foruma <em>Arsenāls</em> programmu koordinatori, žurnāla <em>Latvju Teksti</em> redaktori un LTV raidījuma <em>Melns uz balta</em> vadītāju. Raksta kultūras un valodas publicistiku izdevumiem <em>Latvijas Avīze</em>, <em>Kultūrzīmes</em> un <em>Telos</em>.</p>',
			'works'        => array(
				array( 'year' => '2014', 'title' => 'Opera <em>Valentīna</em>', 'text' => 'Libreta autore. Latvijas Nacionālā opera un balets.' ),
				array( 'year' => '2010', 'title' => 'Mūzikls <em>Leo. Pēdējā bohēma</em>', 'text' => 'Dziesmu teksti Raimonda Paula mūziklam.' ),
				array( 'year' => '2004', 'title' => '<em>Tramvajs vārdā Kalpotājs</em>', 'text' => 'Dokumentālās filmas ideja un scenārijs.' ),
				array( 'year' => '2003–2005', 'title' => '<em>Melns uz balta</em>', 'text' => 'Literatūras raidījums Latvijas Televīzijā.' ),
			),
		),
		'books' => array(
			'anchor'   => 'gramatas',
			'kicker'   => '02 / Grāmatas',
			'title'    => 'Sešas grāmatas: dzeja un proza',
			'btn_text' => 'Skatīt literatura.lv',
			'btn_url'  => array( 'url' => 'https://www.literatura.lv/personas/liana-langa', 'is_external' => 'on' ),
			'books'    => array(
				array( 'title' => 'Velēnu kleita', 'year' => '2018', 'publisher' => 'Neputns', 'about' => 'Dzejoļu krājums.', 'excerpt' => '', 'link' => 'https://www.literatura.lv/personas/liana-langa', 'c1' => '#9e3039', 'c2' => '#5e1a20', 'ink' => '' ),
				array( 'title' => 'Vilkogas', 'year' => '2010', 'publisher' => 'Neputns', 'about' => 'Dzejoļu krājums. Latvijas Literatūras gada balva un Dienas Kultūras gada balva, 2010.', 'excerpt' => '', 'link' => 'https://www.literatura.lv/personas/liana-langa', 'c1' => '#5e1a20', 'c2' => '#9e3039', 'ink' => '' ),
				array( 'title' => 'Es varēju nesteigties', 'year' => '2008', 'publisher' => 'Lietusdārzs, proza', 'about' => 'Ceļojumu eseju grāmata, prozā.', 'excerpt' => '', 'link' => 'https://www.literatura.lv/personas/liana-langa', 'c1' => '#ffffff', 'c2' => '#9e3039', 'ink' => '#161616' ),
				array( 'title' => 'Antenu burtnīca', 'year' => '2006', 'publisher' => 'Neputns', 'about' => 'Dzejoļu krājums. Dzejas dienu balva, 2006. Čehiski: Sešit antén, Prāga, 2010.', 'excerpt' => '', 'link' => 'https://www.literatura.lv/personas/liana-langa', 'c1' => '#7a2129', 'c2' => '#161616', 'ink' => '' ),
				array( 'title' => 'Iepūt taurītē, Skorpion!', 'year' => '2001', 'publisher' => 'Jaunā Daugava', 'about' => 'Dzejoļu krājums. Latvijas Literatūras gada balva, 2002.', 'excerpt' => '', 'link' => 'https://www.literatura.lv/personas/liana-langa', 'c1' => '#161616', 'c2' => '#9e3039', 'ink' => '' ),
				array( 'title' => 'Te debesis, te ciparnīca', 'year' => '1997', 'publisher' => 'Daugava', 'about' => 'Debijas dzejoļu krājums. Dzejas dienu balva, 1997.', 'excerpt' => '', 'link' => 'https://www.literatura.lv/personas/liana-langa', 'c1' => '#ffffff', 'c2' => '#5e1a20', 'ink' => '#5e1a20' ),
			),
			'list1_title' => 'Balvas',
			'list1' => array(
				array( 'label' => 'Dzejas dienu balva', 'value' => '<cite>Te debesis, te ciparnīca</cite>, 1997' ),
				array( 'label' => 'Latvijas Literatūras gada balva', 'value' => '<cite>Iepūt taurītē, Skorpion!</cite>, 2002' ),
				array( 'label' => 'Dzejas dienu balva', 'value' => '<cite>Antenu burtnīca</cite>, 2006' ),
				array( 'label' => 'Latvijas Literatūras gada balva', 'value' => '<cite>Vilkogas</cite>, 2010' ),
				array( 'label' => 'Dienas Kultūras gada balva', 'value' => '<cite>Vilkogas</cite>, 2010' ),
			),
			'list2_title' => 'Tulkojumi',
			'list2' => array(
				array( 'label' => 'Angliski', 'value' => '<cite>Deadly Nightshade</cite>, Toronto, 2015' ),
				array( 'label' => 'Zviedriski', 'value' => '<cite>De obehöriga</cite>, Upsala, 2016' ),
				array( 'label' => 'Čehiski', 'value' => '<cite>Sešit antén</cite>, Prāga, 2010' ),
				array( 'label' => 'Lietuviski', 'value' => '<cite>Vienišieji</cite>, Kauņa, 2008' ),
				array( 'label' => 'Krieviski', 'value' => '<cite>Вещество взгляда</cite>, dzejoļu izlase, 2012' ),
			),
		),
		'essays' => array(
			'anchor'   => 'raksti',
			'kicker'   => '03 / Publicistika',
			'title'    => 'Raksti par valodu un kultūru',
			'btn_text' => 'Lasīt visus rakstus',
			'btn_url'  => array( 'url' => '' ),
			'source'   => 'posts',
			'count'    => 6,
			'category' => '',
			'link_text'=> 'Lasīt rakstu',
			'show_excerpt' => '',
			'items'    => array(
				array( 'src' => 'Viedoklis', 'title' => 'Termins “krievvalodīgie” ir jāizņem no saziņas aprites', 'url' => array( 'url' => '/liana-langa-termins-krievvalodigie-ir-jaiznem-no-sazinas-aprites/' ) ),
				array( 'src' => 'Telos', 'title' => 'Okupeklim nebija nākotnes', 'url' => array( 'url' => '/okupeklim-nebija-nakotnes/' ) ),
				array( 'src' => 'Latvijas Avīze', 'title' => 'Krievijas karš Ukrainā paātrinājis procesus sabiedrībā un daudziem atvēris acis', 'url' => array( 'url' => '/liana-langa-krievijas-kars-ukraina-paatrinajis-procesus-sabiedriba-un-daudziem-atveris-acis/' ) ),
				array( 'src' => 'Kultūrzīmes', 'title' => 'Kāpēc esam bijuši tik nīki rusifikācijas novēršanā?', 'url' => array( 'url' => '/liana-langa-kapec-esam-bijusi-tik-niki-rusifikacijas-noversana/' ) ),
				array( 'src' => 'Telos', 'title' => 'Valodas vērsis iekāpis mūžībā. Uldis Bērziņš', 'url' => array( 'url' => '/valodas-versis-iekapis-muziba-uldis-berzins-17-05-1944-24-03-2021/' ) ),
				array( 'src' => 'Telos', 'title' => 'Knuts Skujenieks, 1936–2022', 'url' => array( 'url' => '/knuts-skujenieks-05-09-1936-25-07-2022/' ) ),
			),
		),
		'quiz' => array(
			'anchor' => 'spele',
			'kicker' => '04 / Spēle',
			'title'  => 'Runā latviski! Vārdu spēle',
			'intro'  => 'Desmit vārdi, ko dzirdam ikdienā. Atrodi latvisko. Pārbaudi sevi un izaicini draugus.',
			'hint'   => 'Kā to pateikt latviski?',
			'share_text' => 'Es ieguvu {score}/{total} spēlē “Runā latviski!”. Pamēģini arī tu:',
			'items'  => array(
				array( 'w' => 'Okei', 'a' => 'Labi', 'x' => "Okejs\nOukei\nNormuļ" ),
				array( 'w' => 'Sorry', 'a' => 'Atvainojiet', 'x' => "Sorrī\nIzviņi\nPardon" ),
				array( 'w' => 'Deadline', 'a' => 'Termiņš', 'x' => "Dedlains\nGalalīnija\nBeiglaiks" ),
				array( 'w' => 'Feedback', 'a' => 'Atgriezeniskā saite', 'x' => "Fīdbeks\nAtbarojums\nBarība atpakaļ" ),
				array( 'w' => 'Davai!', 'a' => 'Aiziet!', 'x' => "Dovai!\nDavaj!\nNu, davai!" ),
				array( 'w' => 'Šopings', 'a' => 'Iepirkšanās', 'x' => "Šopošana\nPirkings\nŠopinga gājiens" ),
				array( 'w' => 'Noutbuks', 'a' => 'Klēpjdators', 'x' => "Laptopis\nLepis\nNouts" ),
				array( 'w' => 'Brauzeris', 'a' => 'Pārlūkprogramma', 'x' => "Brauzers\nPārlaidējs\nSkatītājs" ),
				array( 'w' => 'Meilis', 'a' => 'E-pasts', 'x' => "Imeils\nMeils\nPastiņš" ),
				array( 'w' => 'Vīkends', 'a' => 'Nedēļas nogale', 'x' => "Nedēļgals\nVīkendiņš\nBrīvdeņi" ),
			),
		),
		'poem' => array(
			'anchor' => 'dzejolis',
			'kicker' => '05 / Dzejolis',
			'title'  => 'Dzejolis no taviem vārdiem',
			'intro'  => 'Velc vārdus uz lapas un saliec savu dzejoli. Tad lejupielādē to kā attēlu vai dalies ar saiti.',
			'empty'  => 'Velc vārdus šeit vai pieskaries vārdam',
			'words'  => 'valoda, vārds, dzintars, jūra, zeme, debesis, sirds, gaisma, ēna, nakts, rīts, vakars, mežs, upe, akmens, putns, vējš, lietus, sniegs, uguns, maize, māja, ceļš, logs, zvaigzne, saule, mēness, liepa, ozols, rasa, atmiņa, klusums, dziesma, brīvība, laiks, sapnis, balss, māte, pilsēta, Rīga, dzimtene, vasara, ziema, rudens, ir, būs, bija, dzied, deg, zied, aug, gaida, sauc, atceras, klusē, lido, krīt, mirdz, elpo, runā, sargā, mīl, nāk, es, tu, mēs, mans, tava, mūsu, un, bet, kā, kur, kad, vēl, jau, nekad, vienmēr, šodien, klusi, tālu, tuvu, viss, balts, sarkans, silts, jauns, tikai, bez, ar, pār, zem',
		),
		'civic' => array(
			'anchor' => 'sabiedriba',
			'kicker' => '06 / Sabiedriskā darbība',
			'title'  => 'Rīgas dome un latviešu valoda',
			'lead'   => 'Rīgas domes deputāte no Nacionālās apvienības “Visu Latvijai!”–“Tēvzemei un Brīvībai/LNNK”. Iestājas par latviešu valodas un kultūras saglabāšanu un stiprināšanu.',
			'rows'   => array(
				array( 'label' => 'Rīgas dome', 'value' => 'Deputāte, ievēlēta 2025. gada pašvaldību vēlēšanās.' ),
				array( 'label' => '“Par latviešu valodu”', 'value' => 'Biedrības valdes priekšsēdētāja.' ),
				array( 'label' => 'Atkrievisko Latviju', 'value' => 'Kampaņa sociālajos tīklos kopš 2022. gada.' ),
				array( 'label' => 'Runā latviski!', 'value' => '<a href="https://runalatviski.latvijai.lv/" target="_blank" rel="noopener">runalatviski.latvijai.lv</a>' ),
			),
		),
		'timeline' => array(
			'anchor' => 'dome',
			'kicker' => '07 / Rīgas dome',
			'title'  => 'Darbs Rīgas domē: laika līnija',
			'source' => 'manual',
			'count'  => 10,
			'category' => '',
			'items'  => array(
				array( 'date' => '2022', 'title' => '“Atkrievisko Latviju”', 'text' => 'Kampaņa sociālajos tīklos kopš 2022. gada.', 'video' => '', 'url' => array( 'url' => '' ) ),
				array( 'date' => '2025', 'title' => 'Ievēlēta Rīgas domē', 'text' => 'Deputāte no Nacionālās apvienības, ievēlēta 2025. gada pašvaldību vēlēšanās.', 'video' => '', 'url' => array( 'url' => '' ) ),
				array( 'date' => '08.07.2026', 'title' => 'Debašu runa Rīgas domē', 'text' => '', 'video' => 'I8fNrfTlUH8', 'url' => array( 'url' => '' ) ),
				array( 'date' => '25.11.2026', 'title' => '“Latvijai jābūt latviskai”', 'text' => 'Rīgas domes sēde.', 'video' => 'IhUmh_cnf6o', 'url' => array( 'url' => '' ) ),
			),
		),
		'audio' => array(
			'anchor' => 'dzeja',
			'kicker' => 'Dzeja ar balsi',
			'title'  => '',
			'source' => '',
			'audio'  => array( 'url' => '' ),
			'text'   => '',
		),
		'videos' => array(
			'anchor'   => 'video',
			'kicker'   => '08 / Video',
			'title'    => 'Runas Rīgas domē un intervijas',
			'btn_text' => 'Atvērt YouTube kanālu',
			'btn_url'  => array( 'url' => get_theme_mod( 'll_youtube', 'https://www.youtube.com/@Liana_Langa' ), 'is_external' => 'on' ),
			'items'    => array(
				array( 'id' => 'IhUmh_cnf6o', 'title' => '“Latvijai jābūt latviskai”. Rīgas domes sēde, 25.11.2026' ),
				array( 'id' => '3puEof_E7HY', 'title' => '“Publiskajā telpā — tikai latviešu valoda”. Replika Rīgas domē' ),
				array( 'id' => 'I8fNrfTlUH8', 'title' => 'Debašu runa Rīgas domē, 08.07.2026' ),
				array( 'id' => 'T9M_BxzsvMk', 'title' => '“Notikumu kaleidoskopā”. Radio Marija Latvija' ),
				array( 'id' => 'b2wqN8yQL90', 'title' => 'Paneļdiskusija “Kas ir cieņa pret valsts valodu?”' ),
				array( 'id' => 'QV0aZw7TW74', 'title' => 'Saruna ar Edvardu Ratnieku' ),
			),
		),
		'contact' => array(
			'anchor' => 'kontakti',
			'kicker' => '09 / Kontakti',
			'title'  => 'Uzaicinājumi, intervijas un jautājumi',
			'email'  => $email,
			'links'  => array(
				array( 'label' => 'Facebook', 'url' => array( 'url' => get_theme_mod( 'll_facebook', 'https://www.facebook.com/liana.langa' ), 'is_external' => 'on' ) ),
				array( 'label' => 'X', 'url' => array( 'url' => get_theme_mod( 'll_x', 'https://x.com/liana_langa' ), 'is_external' => 'on' ) ),
				array( 'label' => 'YouTube', 'url' => array( 'url' => get_theme_mod( 'll_youtube', 'https://www.youtube.com/@Liana_Langa' ), 'is_external' => 'on' ) ),
				array( 'label' => 'literatura.lv', 'url' => array( 'url' => 'https://www.literatura.lv/personas/liana-langa', 'is_external' => 'on' ) ),
			),
		),
	);
	return $d;
}

/** Merge settings over defaults (empty strings fall back only for missing keys). */
function ll_args( $section, $settings = array() ) {
	$d = ll_defaults();
	$base = isset( $d[ $section ] ) ? $d[ $section ] : array();
	foreach ( (array) $settings as $k => $v ) {
		if ( null !== $v ) { $base[ $k ] = $v; }
	}
	return $base;
}
