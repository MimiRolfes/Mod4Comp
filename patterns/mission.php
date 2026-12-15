<?php
/**
 * Title: Mod4Comp – Mission
 * Slug: mod4comp/mission
 * Categories: mod4comp
 * Description: Seitenkopf, Mission-Text, Anwendungsfelder.
 */

m4c_page_head( array( 'Mission', 'Mission' ), array( 'Our mission', 'Unsere Mission' ), 'images/mission.jpg' );

m4c_open( 'page-body', 'section' );
m4c_open( 'container' );

m4c_open( 'mission-intro' );
m4c_i18n(
	'Mod4Comp advances performance and energy modeling and uses it to devise efficient architectures and applications for sustainable future computing.',
	'Mod4Comp entwickelt Performance- und Energiemodelle weiter und nutzt sie für effiziente Architekturen und Anwendungen für das nachhaltige Rechnen der Zukunft.',
	'p',
	'mission-lead'
);
m4c_i18n(
	'We see this research as a contribution by computer science to reduce the energy hunger of compute resources in times of climate change. The modeling covers classical von Neumann architectures in data centers as well as embedded HPC architectures, e.g. for autonomous driving. Accelerator cores for neuromorphic computing and new compute principles like near- and in-memory computing are also in focus.',
	'Wir sehen diese Forschung als Beitrag der Informatik, den Energiehunger von Rechenressourcen in Zeiten des Klimawandels zu verringern. Die Modellierung umfasst klassische Von-Neumann-Architekturen in Rechenzentren ebenso wie eingebettete HPC-Architekturen, z. B. für autonomes Fahren. Auch Beschleunigerkerne für neuromorphes Rechnen und neue Rechenprinzipien wie Near- und In-Memory-Computing stehen im Fokus.',
	'p',
	'mission-text'
);
m4c_close();

m4c_open( 'mission-apps' );
m4c_open( 'apps-head' );
m4c_i18n( 'Four applications, <span class="accent">four architectures</span>', 'Vier Anwendungen, <span class="accent">vier Architekturen</span>', 'h2', 'heading' );
m4c_i18n(
	'The applications cover a representative spectrum of computational patterns — each one typical for a certain architecture.',
	'Die Anwendungen decken ein repräsentatives Spektrum an Rechenmustern ab – jede ist typisch für eine bestimmte Architektur.',
	'p',
	'apps-intro'
);
m4c_close();

/* Anwendung → typische Architektur → beteiligte Teilprojekte (Fakten aus den SP-Abstracts) */
$m4c_apps = array(
	array(
		array( 'AI and Machine Learning', 'KI und Machine Learning' ),
		array( 'Neuromorphic & embedded AI', 'Neuromorph & Embedded AI' ),
		array( 'The computing demand of AI, especially deep learning, is rising steeply. Neuromorphic architectures promise far more energy-efficient AI.', 'Der Rechenbedarf der KI, besonders im Deep Learning, steigt stark. Neuromorphe Architekturen versprechen deutlich energieeffizientere KI.' ),
		array( 6, 7 ),
	),
	array(
		array( 'Autonomous driving', 'Autonomes Fahren' ),
		array( 'Embedded HPC', 'Eingebettetes HPC' ),
		array( 'Video processing for autonomous driving runs on embedded HPC architectures.', 'Die Videoverarbeitung für autonomes Fahren läuft auf eingebetteten HPC-Architekturen.' ),
		array( 1, 7 ),
	),
	array(
		array( 'Computer vision', 'Computer Vision' ),
		array( 'Near-memory computing', 'Near-Memory-Computing' ),
		array( 'Compute units sit next to the memory and cut the energy spent on moving data.', 'Recheneinheiten sitzen direkt neben dem Speicher und senken den Energiebedarf für den Datentransport.' ),
		array( 7 ),
	),
	array(
		array( 'Spiking neural network simulation', 'Simulation gepulster neuronaler Netze' ),
		array( 'Classical HPC ± neuromorphic', 'Klassisches HPC ± neuromorph' ),
		array( 'Brain-scale simulations with NEST on supercomputers and on the neuromorphic SpiNNcloud.', 'Gehirnsimulationen in natürlicher Größe mit NEST auf Supercomputern und auf der neuromorphen SpiNNcloud.' ),
		array( 4, 6 ),
	),
);
m4c_open( 'apps-grid' );
foreach ( $m4c_apps as $m4c_i => $m4c_app ) {
	m4c_open( 'app' );
	m4c_block( sprintf( '%02d', $m4c_i + 1 ), 'p', 'app-n' );
	m4c_i18n( $m4c_app[0][0], $m4c_app[0][1], 'h3', 'app-title' );
	m4c_i18n( '→ ' . $m4c_app[1][0], '→ ' . $m4c_app[1][1], 'p', 'app-arch' );
	m4c_i18n( $m4c_app[2][0], $m4c_app[2][1], 'p', 'app-text' );
	$m4c_links = array();
	foreach ( $m4c_app[3] as $m4c_n ) {
		$m4c_links[] = '<a href="' . esc_url( m4c_subproject_url( $m4c_n ) ) . '">SP' . $m4c_n . '</a>';
	}
	m4c_block( implode( ' ', $m4c_links ), 'p', 'app-sps' );
	m4c_close();
}
m4c_close();
m4c_close();

m4c_button( 'Explore subprojects  →', 'Teilprojekte entdecken  →', home_url( '/subprojects/' ), 'btn btn--green mission-more' );

m4c_close();
m4c_close( 'section' );
