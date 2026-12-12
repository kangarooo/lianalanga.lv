<?php
/**
 * Elementor integrācija: kategorija, 11 logrīki, Theme Builder vietas.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

use Elementor\Controls_Manager as CM;
use Elementor\Repeater;

add_action( 'elementor/elements/categories_registered', function ( $m ) {
	$m->add_category( 'liana-langa', array( 'title' => 'Liāna Langa', 'icon' => 'eicon-star' ) );
} );

add_action( 'elementor/theme/register_locations', function ( $m ) {
	$m->register_all_core_location();
} );

add_action( 'elementor/widgets/register', function ( $wm ) {
	foreach ( array( 'Hero', 'About', 'Books', 'Essays', 'Quiz', 'Poem', 'Civic', 'Timeline', 'Videos', 'Contact', 'Audio' ) as $n ) {
		$c = 'LL_Widget_' . $n;
		$wm->register( new $c() );
	}
} );

abstract class LL_Widget_Base extends \Elementor\Widget_Base {
	protected $section = '';
	public function get_categories(): array { return array( 'liana-langa' ); }
	public function get_script_depends(): array { return array( 'liana-langa', 'liana-langa-extras' ); }
	public function get_style_depends(): array { return array( 'liana-langa', 'liana-langa-extras' ); }
	public function get_keywords(): array { return array( 'liana', 'langa', 'll' ); }
	public function has_widget_inner_wrapper(): bool { return false; }

	protected function d( $key ) {
		$d = ll_defaults();
		return isset( $d[ $this->section ][ $key ] ) ? $d[ $this->section ][ $key ] : '';
	}
	protected function open( $label = 'Saturs' ) {
		$this->start_controls_section( 'sec_' . sanitize_key( $label ), array( 'label' => $label, 'tab' => CM::TAB_CONTENT ) );
	}
	protected function close() { $this->end_controls_section(); }
	protected function field( $id, $label, $type = CM::TEXT, $extra = array() ) {
		$this->add_control( $id, array_merge( array( 'label' => $label, 'type' => $type, 'default' => $this->d( $id ), 'label_block' => true ), $extra ) );
	}
	protected function heading_fields( $button = false ) {
		$this->field( 'anchor', 'Enkurs (ID sadaļai, piem. gramatas)' );
		$this->field( 'kicker', 'Virsraksta virslīnija' );
		$this->field( 'title', 'Virsraksts' );
		if ( $button ) {
			$this->field( 'btn_text', 'Pogas teksts' );
			$this->field( 'btn_url', 'Pogas saite', CM::URL );
		}
	}
	/** $fields: [id, label, type, default] */
	protected function rep( $id, $label, $fields, $title_field ) {
		$r = new Repeater();
		foreach ( $fields as $f ) {
			$r->add_control( $f[0], array( 'label' => $f[1], 'type' => $f[2] ?? CM::TEXT, 'default' => $f[3] ?? '', 'label_block' => true ) );
		}
		$this->add_control( $id, array(
			'label'       => $label,
			'type'        => CM::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $this->d( $id ),
			'title_field' => $title_field,
		) );
	}
}

class LL_Widget_Hero extends LL_Widget_Base {
	protected $section = 'hero';
	public function get_name(): string { return 'll-hero'; }
	public function get_title(): string { return 'LL · Galvene ar daļiņu vārdu'; }
	public function get_icon(): string { return 'eicon-header'; }
	protected function register_controls(): void {
		$this->open();
		$this->field( 'eyebrow', 'Virslīnija' );
		$this->field( 'name', 'Vārds daļiņās (jauna rinda = otrā rinda)', CM::TEXTAREA, array( 'rows' => 2, 'description' => 'Tukšs = vietnes nosaukums no Iestatījumi → Vispārīgi.' ) );
		$this->field( 'lead', 'Ievadteksts', CM::TEXTAREA );
		$this->field( 'image', 'Portrets (4:5). Bez attēla rāda karogu', CM::MEDIA );
		$this->add_responsive_control( 'flag_edge', array(
			'label'      => 'Karoga rāmja platums',
			'type'       => CM::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
			'default'    => array( 'unit' => 'px', 'size' => 8 ),
			'selectors'  => array( '{{WRAPPER}} .portrait-frame' => '--flag-edge: {{SIZE}}{{UNIT}};' ),
		) );
		$this->close();
		$this->open( 'Vārda forma' );
		$this->field( 'show_form', 'Rādīt “ieraksti vārdu” formu', CM::SWITCHER, array( 'return_value' => 'yes' ) );
		$this->field( 'form_label', 'Formas virsraksts' );
		$this->field( 'placeholder', 'Vietturis' );
		$this->field( 'hint', 'Padoms zem lauka' );
		$this->field( 'btn_make', 'Pogas teksts' );
		$this->field( 'btn_save', 'Lejupielādes pogas teksts' );
		$this->close();
		$this->open( 'Vārds dienai' );
		$this->field( 'show_wotd', 'Rādīt “Vārds dienai”', CM::SWITCHER, array( 'return_value' => 'yes' ) );
		$this->field( 'wotd', 'Vārdi (katrs savā rindā: vārds — nozīme). Katru dienu rāda nākamo.', CM::TEXTAREA, array( 'rows' => 10 ) );
		$this->close();
		$this->open( 'Fakti' );
		$this->rep( 'facts', 'Fakti', array(
			array( 'num', 'Skaitlis', CM::NUMBER ),
			array( 'suffix', 'Piedēklis (piem. +)' ),
			array( 'label', 'Paskaidrojums' ),
		), '{{{ num }}}{{{ suffix }}} {{{ label }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_hero( $this->get_settings_for_display() ); }
}

class LL_Widget_About extends LL_Widget_Base {
	protected $section = 'about';
	public function get_name(): string { return 'll-about'; }
	public function get_title(): string { return 'LL · Par mani'; }
	public function get_icon(): string { return 'eicon-person'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'quote', 'Citāts' );
		$this->field( 'quote_source', 'Citāta avots' );
		$this->field( 'body', 'Teksts', CM::WYSIWYG );
		$this->close();
		$this->open( 'Darbi skatuvei un ekrānam' );
		$this->rep( 'works', 'Darbi', array(
			array( 'year', 'Gads' ),
			array( 'title', 'Nosaukums (var lietot <em>)' ),
			array( 'text', 'Apraksts', CM::TEXTAREA ),
		), '{{{ year }}} — {{{ title }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_about( $this->get_settings_for_display() ); }
}

class LL_Widget_Books extends LL_Widget_Base {
	protected $section = 'books';
	public function get_name(): string { return 'll-books'; }
	public function get_title(): string { return 'LL · Grāmatas'; }
	public function get_icon(): string { return 'eicon-library-open'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields( true );
		$this->rep( 'books', 'Grāmatas', array(
			array( 'title', 'Nosaukums' ),
			array( 'cover', 'Vāka attēls (tukšs = attēls no tēmas mapes assets/img/gramatas, ja ir; citādi krāsains vāks)', CM::MEDIA, array( 'url' => '' ) ),
			array( 'year', 'Gads' ),
			array( 'publisher', 'Izdevējs / žanrs' ),
			array( 'c1', 'Vāka krāsa', CM::COLOR, '#9e3039' ),
			array( 'c2', 'Joslas krāsa', CM::COLOR, '#5e1a20' ),
			array( 'ink', 'Teksta krāsa (tukšs = balts)', CM::COLOR ),
			array( 'about', 'Apraksts (logā, kas atveras, uzklikšķinot grāmatai)', CM::TEXTAREA ),
			array( 'excerpt', 'Fragments no grāmatas (nav obligāts)', CM::TEXTAREA ),
			array( 'link', 'Saite “Vairāk par grāmatu”' ),
		), '{{{ year }}} — {{{ title }}}' );
		$this->close();
		$this->open( 'Saraksti' );
		$this->field( 'list1_title', 'Pirmā saraksta virsraksts' );
		$this->rep( 'list1', 'Pirmais saraksts', array( array( 'label', 'Nosaukums' ), array( 'value', 'Vērtība (var lietot <cite>)' ) ), '{{{ label }}}' );
		$this->field( 'list2_title', 'Otrā saraksta virsraksts' );
		$this->rep( 'list2', 'Otrais saraksts', array( array( 'label', 'Nosaukums' ), array( 'value', 'Vērtība (var lietot <cite>)' ) ), '{{{ label }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_books( $this->get_settings_for_display() ); }
}

class LL_Widget_Essays extends LL_Widget_Base {
	protected $section = 'essays';
	public function get_name(): string { return 'll-essays'; }
	public function get_title(): string { return 'LL · Raksti'; }
	public function get_icon(): string { return 'eicon-posts-grid'; }
	protected function is_dynamic_content(): bool { return true; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields( true );
		$this->field( 'source', 'Avots', CM::SELECT, array( 'options' => array( 'posts' => 'Jaunākie ieraksti', 'manual' => 'Saraksts zemāk' ) ) );
		$this->field( 'count', 'Ierakstu skaits', CM::NUMBER, array( 'min' => 1, 'max' => 12, 'condition' => array( 'source' => 'posts' ) ) );
		$cats = array( '' => 'Visas kategorijas' );
		foreach ( get_categories( array( 'hide_empty' => false ) ) as $c ) { $cats[ $c->term_id ] = $c->name; }
		$this->field( 'category', 'Kategorija', CM::SELECT, array( 'options' => $cats, 'condition' => array( 'source' => 'posts' ) ) );
		$this->field( 'link_text', 'Saites teksts kartītē' );
		$this->field( 'show_excerpt', 'Rādīt attēlu, datumu un ievadu (3 rindas)', CM::SWITCHER, array( 'return_value' => 'yes', 'condition' => array( 'source' => 'posts' ) ) );
		$this->rep( 'items', 'Raksti (ja nav ierakstu vai izvēlēts saraksts)', array(
			array( 'src', 'Izdevums' ),
			array( 'title', 'Virsraksts' ),
			array( 'url', 'Saite', CM::URL ),
		), '{{{ title }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_essays( $this->get_settings_for_display() ); }
}

class LL_Widget_Quiz extends LL_Widget_Base {
	protected $section = 'quiz';
	public function get_name(): string { return 'll-quiz'; }
	public function get_title(): string { return 'LL · Spēle “Runā latviski!”'; }
	public function get_icon(): string { return 'eicon-check-circle'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'intro', 'Ievads', CM::TEXTAREA );
		$this->field( 'hint', 'Jautājuma teksts' );
		$this->field( 'share_text', 'Dalīšanās teksts ({score}, {total})', CM::TEXTAREA );
		$this->close();
		$this->open( 'Jautājumi' );
		$this->rep( 'items', 'Jautājumi', array(
			array( 'w', 'Vārds' ),
			array( 'a', 'Pareizā atbilde' ),
			array( 'x', 'Nepareizās atbildes (katra savā rindā)', CM::TEXTAREA ),
		), '{{{ w }}} → {{{ a }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_quiz( $this->get_settings_for_display() ); }
}

class LL_Widget_Civic extends LL_Widget_Base {
	protected $section = 'civic';
	public function get_name(): string { return 'll-civic'; }
	public function get_title(): string { return 'LL · Sabiedriskā darbība'; }
	public function get_icon(): string { return 'eicon-bullet-list'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'lead', 'Ievads', CM::TEXTAREA );
		$this->rep( 'rows', 'Rindas', array( array( 'label', 'Nosaukums' ), array( 'value', 'Teksts (var lietot saiti)' ) ), '{{{ label }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_civic( $this->get_settings_for_display() ); }
}

class LL_Widget_Videos extends LL_Widget_Base {
	protected $section = 'videos';
	public function get_name(): string { return 'll-videos'; }
	public function get_title(): string { return 'LL · Video'; }
	public function get_icon(): string { return 'eicon-youtube'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields( true );
		$this->rep( 'items', 'Video', array(
			array( 'id', 'YouTube saite vai ID' ),
			array( 'title', 'Virsraksts' ),
		), '{{{ title }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_videos( $this->get_settings_for_display() ); }
}

class LL_Widget_Contact extends LL_Widget_Base {
	protected $section = 'contact';
	public function get_name(): string { return 'll-contact'; }
	public function get_title(): string { return 'LL · Kontakti'; }
	public function get_icon(): string { return 'eicon-mail'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'email', 'E-pasts' );
		$this->rep( 'links', 'Saites', array( array( 'label', 'Nosaukums' ), array( 'url', 'Saite', CM::URL ) ), '{{{ label }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_contact( $this->get_settings_for_display() ); }
}

class LL_Widget_Poem extends LL_Widget_Base {
	protected $section = 'poem';
	public function get_name(): string { return 'll-poem'; }
	public function get_title(): string { return 'LL · Dzejolis no taviem vārdiem'; }
	public function get_icon(): string { return 'eicon-text'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'intro', 'Ievads', CM::TEXTAREA );
		$this->field( 'empty', 'Teksts uz tukšas lapas' );
		$this->field( 'words', 'Vārdi (atdalīti ar komatu vai jaunu rindu). Ieteicams: vārdi no Liānas dzejoļiem.', CM::TEXTAREA, array( 'rows' => 8 ) );
		$this->close();
	}
	protected function render(): void { ll_render_poem( $this->get_settings_for_display() ); }
}

class LL_Widget_Timeline extends LL_Widget_Base {
	protected $section = 'timeline';
	public function get_name(): string { return 'll-timeline'; }
	public function get_title(): string { return 'LL · Laika līnija (Rīgas dome)'; }
	public function get_icon(): string { return 'eicon-time-line'; }
	protected function is_dynamic_content(): bool { return true; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'source', 'Avots', CM::SELECT, array( 'options' => array( 'manual' => 'Saraksts zemāk', 'posts' => 'Ieraksti no kategorijas' ) ) );
		$cats = array( '' => 'Visas kategorijas' );
		foreach ( get_categories( array( 'hide_empty' => false ) ) as $c ) { $cats[ $c->term_id ] = $c->name; }
		$this->field( 'category', 'Kategorija (piem. “Dome”)', CM::SELECT, array( 'options' => $cats, 'condition' => array( 'source' => 'posts' ) ) );
		$this->field( 'count', 'Ierakstu skaits', CM::NUMBER, array( 'min' => 2, 'max' => 30, 'condition' => array( 'source' => 'posts' ) ) );
		$this->rep( 'items', 'Notikumi (no vecākā uz jaunāko)', array(
			array( 'date', 'Datums' ),
			array( 'title', 'Virsraksts' ),
			array( 'text', 'Teksts', CM::TEXTAREA ),
			array( 'video', 'YouTube saite vai ID (nav obligāts)' ),
			array( 'url', 'Saite (nav obligāta)', CM::URL ),
		), '{{{ date }}} — {{{ title }}}' );
		$this->close();
	}
	protected function render(): void { ll_render_timeline( $this->get_settings_for_display() ); }
}

class LL_Widget_Audio extends LL_Widget_Base {
	protected $section = 'audio';
	public function get_name(): string { return 'll-audio'; }
	public function get_title(): string { return 'LL · Dzejolis ar audio'; }
	public function get_icon(): string { return 'eicon-headphones'; }
	protected function register_controls(): void {
		$this->open();
		$this->heading_fields();
		$this->field( 'source', 'Avots (piem. krājums un gads)' );
		$this->field( 'audio', 'Audio ieraksts (mp3, m4a)', CM::MEDIA, array( 'media_types' => array( 'audio' ) ) );
		$this->field( 'text', 'Dzejoļa teksts (vārdi iedegas, kamēr skan ieraksts)', CM::TEXTAREA, array( 'rows' => 12 ) );
		$this->close();
	}
	protected function render(): void { ll_render_audio( $this->get_settings_for_display() ); }
}
