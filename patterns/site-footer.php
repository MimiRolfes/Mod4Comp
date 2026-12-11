<?php
/**
 * Title: Site Footer
 * Slug: mod4comp/site-footer
 * Categories: mod4comp
 * Inserter: no
 *
 * Fußbereich auf jeder Seite (parts/footer.html). Rechtstexte kommen aus dem
 * Menü "rrze-tos-menu" (Plugin RRZE Legal), ohne Plugin feste Links.
 */

$m4c_pages = array(
	array( '/mission/', 'Mission', 'Mission' ),
	array( '/subprojects/', 'Subprojects', 'Teilprojekte' ),
	array( '/publications/', 'Publications', 'Publikationen' ),
	array( '/news/', 'News', 'Neuigkeiten' ),
	array( '/contact/', 'Contact', 'Kontakt' ),
);
$m4c_partners = array(
	array( 'https://www.fau.de/', 'FAU Erlangen-Nürnberg' ),
	array( 'https://tu-dresden.de/', 'TU Dresden' ),
	array( 'https://www.fz-juelich.de/', 'Forschungszentrum Jülich' ),
);

$m4c_legal = array();
$m4c_tos   = wp_get_nav_menu_items( 'rrze-tos-menu' );
if ( $m4c_tos ) {
	foreach ( $m4c_tos as $m4c_item ) {
		$m4c_legal[] = array( $m4c_item->url, $m4c_item->title, $m4c_item->title );
	}
} else {
	$m4c_legal = array(
		array( home_url( '/imprint/' ), 'Imprint', 'Impressum' ),
		array( home_url( '/privacy/' ), 'Data protection', 'Datenschutz' ),
		array( home_url( '/accessibility/' ), 'Accessibility', 'Barrierefreiheit' ),
	);
}

/** Link-Absatz je Sprache. */
function m4c_footer_link( $url, $en, $de = null ) {
	if ( null === $de ) {
		m4c_block( '<a href="' . esc_url( $url ) . '">' . esc_html( $en ) . '</a>', 'p' );
		return;
	}
	m4c_block( '<a href="' . esc_url( $url ) . '">' . esc_html( $en ) . '</a>', 'p', 'lang-en' );
	m4c_block( '<a href="' . esc_url( $url ) . '">' . esc_html( $de ) . '</a>', 'p', 'lang-de' );
}

m4c_open( 'site-footer section--dark' );
m4c_open( 'container footer-grid' );

m4c_open( 'footer-brand' );
m4c_image( 'images/logo.svg', 'footer-logo' );
m4c_open( 'footer-brand-text' );
?>
<!-- wp:site-title {"level":0,"className":"footer-title"} /-->
<?php
m4c_i18n( 'Holistic Energy and Performance Modeling<br>for Sustainable Computing — DFG FOR 5880', 'Ganzheitliche Energie- und Performance-Modellierung<br>für nachhaltiges Rechnen — DFG FOR 5880', 'p', 'footer-tagline' );
m4c_close();
m4c_close();

m4c_open( 'footer-col' );
m4c_i18n( '/ Pages', '/ Seiten', 'p', 'label label--leaf' );
foreach ( $m4c_pages as $m4c_p ) {
	m4c_footer_link( home_url( $m4c_p[0] ), $m4c_p[1], $m4c_p[2] );
}
m4c_close();

m4c_open( 'footer-col' );
m4c_i18n( '/ Partners', '/ Partner', 'p', 'label label--leaf' );
foreach ( $m4c_partners as $m4c_p ) {
	m4c_footer_link( $m4c_p[0], $m4c_p[1] );
}
m4c_close();

m4c_close();

m4c_open( 'container footer-bottom' );
m4c_block( '© ' . gmdate( 'Y' ) . ' Mod4Comp', 'p', 'footer-copy' );

m4c_open( 'footer-credit-row' );
m4c_i18n( 'Design by Milena Rolfes', 'Design von Milena Rolfes', 'p', 'footer-credit' );
?>
<!-- wp:social-links {"openInNewTab":true,"className":"is-style-logos-only footer-social"} -->
<ul class="wp-block-social-links is-style-logos-only footer-social"><!-- wp:social-link {"url":"https://github.com/MimiRolfes","service":"github","label":"GitHub"} /-->

<!-- wp:social-link {"url":"https://milenarolfes.framer.website","service":"chain","label":"Portfolio"} /-->

<!-- wp:social-link {"url":"mailto:milena.rolfes@web.de","service":"mail","label":"E-Mail"} /--></ul>
<!-- /wp:social-links -->
<?php
m4c_close();
m4c_open( 'footer-legal' );
foreach ( $m4c_legal as $m4c_l ) {
	m4c_footer_link( $m4c_l[0], $m4c_l[1], $m4c_l[2] );
}
m4c_close();
m4c_close();

m4c_close();
