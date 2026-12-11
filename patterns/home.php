<?php
/**
 * Title: Mod4Comp – Startseite
 * Slug: mod4comp/home
 * Categories: mod4comp
 * Description: Hero, About und Teilprojekte-Karussell.
 *
 * Inhalt der Startseite. Wird per "Create pages" (Design → Themes) zur Seite
 * "Home"; danach alles im Block-Editor bearbeitbar.
 */

/* ───────────── HERO ───────────── */
m4c_open( 'hero', 'section', 'top' );
m4c_image( 'images/hero.jpg', 'hero-bg' );
m4c_open( 'hero-card glass' );
m4c_image( 'images/logo.svg', 'hero-logo', 'Mod4Comp logo' );
m4c_open( 'hero-text' );
m4c_i18n( 'Holistic Energy and<br>Performance Modeling<br>for Sustainable<br>Computing', 'Ganzheitliche<br>Energie- und Performance-<br>Modellierung für<br>nachhaltiges Rechnen', 'h1', 'hero-title' );
m4c_i18n( 'A DFG Research Unit', 'Eine DFG-Forschungsgruppe', 'p', 'hero-sub' );
m4c_button( 'Explore subprojects  →', 'Teilprojekte entdecken  →', home_url( '/#subprojects' ), 'btn btn--leaf' );
m4c_close();
m4c_close();
m4c_close( 'section' );

/* ───────────── ABOUT ───────────── */
m4c_open( 'section about', 'section', 'about' );
m4c_open( 'container about-grid' );
m4c_open( 'about-text' );
m4c_i18n( '/ About', '/ Über uns', 'p', 'label label--green' );
m4c_i18n( 'Predicting energy and performance — from chip to network level.', 'Energie und Performance vorhersagen – von der Chip- bis zur Netzwerkebene.', 'h2', 'heading' );
m4c_i18n(
	'Mod4Comp takes a holistic view of the interaction between hardware and software. Mathematical models predict the energy consumption of complex scientific simulations, so that software and hardware can be developed that need far less energy.',
	'Mod4Comp betrachtet das Zusammenspiel von Hardware und Software ganzheitlich. Mathematische Modelle sagen den Energieverbrauch komplexer wissenschaftlicher Simulationen voraus, damit Software und Hardware entstehen, die deutlich weniger Energie benötigen.',
	'p',
	'lead'
);
m4c_button( 'Our mission  →', 'Unsere Mission  →', home_url( '/mission/' ), 'btn btn--green' );
m4c_close();
m4c_image( 'images/about.jpg', 'about-img' );
m4c_close();

m4c_open( 'container metrics' );
foreach ( array(
	array( '7', 'Subprojects', 'Teilprojekte', 'green' ),
	array( '3', 'Research institutions', 'Forschungseinrichtungen', 'blue' ),
	array( '4', 'Application domains', 'Anwendungsfelder', 'green' ),
) as $m4c_m ) {
	m4c_open( 'metric' );
	m4c_block( $m4c_m[0], 'p', 'metric-n metric-n--' . $m4c_m[3] );
	m4c_i18n( $m4c_m[1], $m4c_m[2], 'p', 'metric-l' );
	m4c_close();
}
m4c_close();
m4c_close( 'section' );

/* ───────────── TEILPROJEKTE (Karussell) ───────────── */
m4c_open( 'section section--dark subprojects', 'section', 'subprojects' );
m4c_open( 'container sp-head' );
m4c_i18n( 'Get to know our <span class="accent">subprojects</span>', 'Lerne unsere <span class="accent">Teilprojekte</span> kennen', 'h2', 'heading' );
m4c_close();

m4c_open( 'sp-carousel' );
m4c_open( 'sp-track' );
foreach ( m4c_subprojects() as $m4c_n => $m4c_sp ) {
	m4c_open( 'sp-card' );
	m4c_open( 'sp-card-inner' );

	m4c_open( 'sp-face sp-front glass' );
	m4c_image( 'images/sp/sp' . $m4c_n . '.jpg', 'sp-img' );
	m4c_block( 'SP' . $m4c_n, 'p', 'sp-id' );
	m4c_i18n( $m4c_sp['title'][0], $m4c_sp['title'][1], 'h3', 'sp-title' );
	m4c_close();

	m4c_open( 'sp-face sp-back glass' );
	m4c_block( 'SP' . $m4c_n . '  ·  ' . $m4c_sp['inst'], 'p', 'sp-id' );
	m4c_i18n( $m4c_sp['title'][0], $m4c_sp['title'][1], 'h3', 'sp-title' );
	m4c_i18n( $m4c_sp['short'][0], $m4c_sp['short'][1], 'p', 'sp-short' );
	m4c_button( 'Learn more  →', 'Mehr erfahren  →', m4c_subproject_url( $m4c_n ), 'sp-more' );
	m4c_close();

	m4c_close();
	m4c_close();
}
m4c_close();
m4c_close();
m4c_close( 'section' );

/* ───────────── TEAM ───────────── */
m4c_open( 'section team', 'section', 'team' );
m4c_open( 'container' );
m4c_i18n( 'The people behind <span class="accent">Mod4Comp</span>', 'Die Menschen hinter <span class="accent">Mod4Comp</span>', 'h2', 'heading' );
/* Leitung: etwas größere Karten mit Position, danach Mitglieder ohne Position.
   Neue Karte im Editor: vorhandene Karte duplizieren oder Muster „Teamkarte“ einfügen. */
$m4c_people = array(
	'lead'    => array(
		array( 'fey', 'Prof. Dr. Dietmar Fey', 'FAU', 'https://www.esi.fau.de/faudir/prof-dr-ing-dietmar-fey/', array( 'Spokesperson · PI SP1', 'Sprecher · PI SP1' ) ),
		array( 'hager', 'Dr. Georg Hager', 'NHR@FAU', 'https://hpc.fau.de/person/georg-hager/', array( 'PI SP2', 'PI SP2' ) ),
		array( 'kunkel', 'Dr. Susanne Kunkel', 'FZ Jülich', 'https://www.fz-juelich.de/profile/kunkel_su', array( 'PI SP4', 'PI SP4' ) ),
		array( 'nagel', 'Prof. Dr. Wolfgang Nagel', 'TU Dresden', 'https://tu-dresden.de/cids/center/kontakt/wolfgang_nagel', array( 'PI SP5', 'PI SP5' ) ),
	),
	'members' => array(
		array( 'wellein', 'Prof. Gerhard Wellein', 'FAU', 'https://hpc.fau.de/faudir/prof-dr-gerhard-wellein/' ),
		array( 'afzal', 'Dr. Ayesha Afzal', 'FAU', 'https://hpc.fau.de/faudir/ayesha-afzal' ),
		array( 'diesmann', 'Prof. Dr. Markus Diesmann', 'FZ Jülich', 'https://www.fz-juelich.de/profile/diesmann_m' ),
		array( 'schoene', 'Dr. Robert Schöne', 'TU Dresden', 'https://tu-dresden.de/zih/das-department/struktur/robert-schoene' ),
		array( 'mayr', 'Prof. Dr. Christian Mayr', 'TU Dresden', 'https://tu-dresden.de/ing/elektrotechnik/iee/hpsn/die-professur/inhaber' ),
		array( 'partzsch', 'Dr. Johannes Partzsch', 'TU Dresden', 'https://tu-dresden.de/ing/elektrotechnik/iee/hpsn/die-professur/beschaeftigte#ck_partzsch' ),
		array( 'goehringer', 'Prof. Dr. Diana Göhringer', 'TU Dresden', 'https://tu-dresden.de/ing/informatik/ti/ads/die-professur/Team/prof-dr-ing-diana-goehringer' ),
	),
);
foreach ( $m4c_people as $m4c_group => $m4c_list ) {
	m4c_open( 'team-grid team-grid--' . $m4c_group );
	foreach ( $m4c_list as $m4c_p ) {
		m4c_team_card( $m4c_p[0], $m4c_p[1], $m4c_p[2], $m4c_p[3], $m4c_p[4] ?? null );
	}
	m4c_close();
}

m4c_close();
m4c_close( 'section' );

/* ───────────── FORSCHUNGSEINRICHTUNGEN ───────────── */
m4c_open( 'section institutions', 'section', 'institutions' );
m4c_open( 'container' );
m4c_i18n( 'Research <span class="accent">institutions</span>', 'Beteiligte <span class="accent">Forschungseinrichtungen</span>', 'h2', 'heading' );
m4c_open( 'inst-grid' );
foreach ( array(
	array( 'fau', 'FAU Erlangen-Nürnberg', 'https://www.fau.de/' ),
	array( 'tud', 'TU Dresden', 'https://tu-dresden.de/' ),
	array( 'fzj', 'Forschungszentrum Jülich', 'https://www.fz-juelich.de/' ),
) as $m4c_i ) {
	m4c_open( 'inst-card' );
	m4c_image( 'images/partners/' . $m4c_i[0] . '.svg', 'inst-logo' );
	m4c_block( '<a href="' . esc_url( $m4c_i[2] ) . '">' . esc_html( $m4c_i[1] ) . '</a>', 'h3', 'inst-name' );
	m4c_close();
}
m4c_close();
m4c_close();
m4c_close( 'section' );
