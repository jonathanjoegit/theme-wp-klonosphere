<?php
/**
 * Textes par défaut du site (repris de la maquette).
 * Modifiables ensuite dans le menu « Page d'accueil » de l'administration.
 * Pour ajouter un champ : l'ajouter ici (valeur par défaut) ET dans inc/home-admin.php.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function klo_defaults() {
	static $d = null; // Le tableau n'est construit qu'une fois par requête.
	if ( null !== $d ) { return $d; }
	$d = array(
		'hero_kicker'   => 'Collectif artistique indépendant depuis 2001',
		'hero_title'    => "FAIRE GRANDIR\nVOS PROJETS.\nFAIRE ENTENDRE\nVOTRE MUSIQUE.",
		'hero_desc'     => "Promotion, relations presse, développement artistique, stratégie digitale et conseils. Nous accompagnons les artistes et leurs projets avec exigence, proximité et une connaissance concrète du terrain.",



		'services_intro' => "Interventions à la carte ou accompagnement global. On privilégie les décisions utiles, le bon calendrier et les outils adaptés.",
		'svc1_t' => 'Relations presse & promotion',
		'svc1_p' => 'Communiqués, dossiers de presse, ciblage médias, diffusion, suivi des chroniques et interviews, bilans de campagne.',
		'svc2_t' => 'Stratégie & développement',
		'svc2_p' => 'Audit de projet, positionnement, rétroplanning, plan de sortie, conseil de carrière et accompagnement personnalisé.',
		'svc3_t' => 'Digital & publicités',
		'svc3_p' => 'Campagnes Meta, YouTube/Google et outils Spotify lorsque le projet y est éligible. Coordination des contenus et analyse.',
		'svc4_t' => 'Réseau & démarchage',
		'svc4_p' => 'Approche de labels, tourneurs, distributeurs, médias, playlists, créateurs de contenus et influenceurs pertinents.',
		'svc5_t' => 'Diffusion & partenaires',
		'svc5_p' => 'Orientation vers des partenaires de distribution physique et numérique, préparation des éléments et coordination des sorties.',
		'svc6_t' => 'Conseils en visio',
		'svc6_p' => 'Échanges ciblés pour répondre aux questions sur vos sorties, budgets, contrats, promotion et priorités de développement.',

		'partners_intro' => 'Notre travail s’appuie sur des relations de longue date avec la presse musicale, les radios et les médias spécialisés. Voici quelques-uns de nos interlocuteurs réguliers, parmi beaucoup d’autres.',
		'news_intro'     => 'Un espace consacré aux groupes actuellement en promotion, avec un article dédié à chaque projet.',

		'contact_intro' => "Plus votre demande arrive tôt, plus nous pouvons préparer une campagne cohérente. <strong>Idéalement : 8 à 12 semaines avant une sortie</strong> pour une campagne complète, à ajuster selon le projet et la disponibilité.",
		'contact_list'  => "Présentation du groupe et liens d'écoute privés/publics\nSortie prévue, dates clés et objectif de la demande\nEPK : bio, photos HD, visuels, vidéo si disponible\nRéférences, réseaux sociaux et chiffres utiles\nTerritoires visés et budget indicatif",
		'contact_note'  => "Les demandes sont étudiées selon l'intérêt artistique, le calendrier et les disponibilités. Aucun résultat presse ou playlist ne peut être garanti.",
		'contact_to'    => 'klonosphere@hotmail.com',
		'contact_from'  => '',

		'facebook'  => 'https://www.facebook.com/KLONOSPHEREPR',
		'instagram' => 'https://www.instagram.com/klonosphere/',
		'spotify'   => 'https://open.spotify.com/playlist/',
		'spotify_label' => 'Playlist – lien à définir',

		// --- Haut et bas de page ---
		'logo_id'          => '',
		'logo_alt'         => 'KLONOSPHERE, logo officiel noir et or, orbites dorées',
		'masthead_caption' => 'COLLECTIF INDÉPENDANT / PROMOTION / STRATÉGIE / DÉVELOPPEMENT ARTISTIQUE',
		'nav_about'        => 'À propos',
		'nav_services'     => 'Services',
		'nav_news'         => 'Actualités',
		'nav_network'      => 'Réseau',
		'nav_contact'      => 'Contact',
		'footer_info'      => 'Association loi 1901 · Poitiers, France · Depuis 2001',

		// --- Accueil (hero) ---
		'orbit_label'    => 'KLONOSPHERE / DEPUIS 2001',
		'hero_btn1_text' => 'Découvrir nos services ↗',
		'hero_btn1_url'  => '#services',
		'hero_btn2_text' => 'Présenter votre projet ↗',
		'hero_btn2_url'  => '#contact',
		'genre_label'    => 'Spécialisé dans le',
		'genres'         => "Rock\nMetal\nPost-rock\nMusiques alternatives",
		'hero_proof'     => "DÉVELOPPEMENT ARTISTIQUE\nPROMOTION\nRÉSEAU",

		// --- Titres des sections ---
		'services_kicker' => 'Notre savoir-faire',
		'services_title'  => 'Nos services',
		'partners_kicker' => 'Notre équipe de partenaires',
		'partners_title'  => 'Un réseau de compétences.',
		'news_kicker'     => 'Vie des projets',
		'news_title'      => 'Actualités',
		'news_count'      => '6',
		'news_all_btn'    => 'Toutes les actualités ↗',
		'news_follow'     => 'Suivez-nous sur les réseaux :',
		'news_read'       => 'Lire l\'article complet',
		'news_page'       => 'Page dédiée ↗',

		// --- Contact et formulaire ---
		'contact_kicker'     => 'Un projet à nous présenter ?',
		'contact_title'      => 'Parlons-en.',
		'contact_list_title' => 'Merci de préparer :',
		'form_band_label'    => 'Groupe / projet *',
		'form_band_ph'       => 'Nom du projet',
		'form_email_label'   => 'Votre e-mail *',
		'form_email_ph'      => 'vous@exemple.com',
		'form_type_label'    => 'Votre besoin',
		'form_types'         => "Promotion / relations presse\nStratégie / accompagnement\nPublicités digitales\nConseil en visio\nDémarchage / réseau\nAutre demande",
		'form_date_label'    => 'Date de sortie / échéance',
		'form_links_label'   => 'Liens de musique, EPK et réseaux',
		'form_links_ph'      => 'https://...',
		'form_msg_label'     => 'Présentation et objectifs *',
		'form_msg_ph'        => 'Parlez-nous de votre projet, du calendrier, de votre budget indicatif et de vos attentes.',
		'form_submit'        => 'Envoyer ma demande ↗',
		'form_legal'         => 'Vos données servent uniquement à répondre à votre demande',
		'form_legal_link'    => 'politique de confidentialité',
		'form_ok'            => 'Merci, votre message a bien été envoyé. Nous vous répondons dès que possible.',

		// --- Afficher / masquer les sections ('1' = affichée, '0' = masquée) ---
		'show_histoire'    => '1',
		'show_services'    => '1',
		'show_partenaires' => '1',
		'show_actualites'  => '1',
		'show_contact'     => '1',

		'meta_desc' => 'KLONOSPHERE, collectif artistique indépendant depuis 2001. Promotion, relations presse, stratégie, développement de projets rock, metal, post-rock et musiques alternatives.',
	);
	return $d;
}

/** Valeur d'un texte (réglage Personnaliser, sinon défaut). */
function klo_opt( $key ) {
	$d = klo_defaults();
	$v = get_theme_mod( 'klo_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
	return is_string( $v ) ? $v : '';
}

/** Texte multi-lignes en tableau de lignes non vides. */
function klo_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/** Vrai si la section (histoire, services, partenaires, actualites, contact) est affichée. */
function klo_section_on( $name ) {
	return '0' !== klo_opt( 'show_' . $name );
}

/** HTML autorisé dans les textes qui acceptent le gras, l'italique, les retours à la ligne et les liens. */
function klo_allowed_html() {
	return array(
		'strong' => array(), 'em' => array(), 'br' => array(),
		'a'      => array( 'href' => array(), 'target' => array(), 'rel' => array() ),
	);
}

/** Lien saisi par l'utilisateur : ancre (#services) ou adresse complète. */
function klo_clean_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) { return ''; }
	if ( preg_match( '/^[A-Za-z0-9_-]+$/', $value ) ) { return '#' . $value; } // « contact » devient « #contact ».
	if ( '#' === $value[0] ) { return '#' . preg_replace( '/[^A-Za-z0-9_-]/', '', substr( $value, 1 ) ); }
	return esc_url_raw( $value );
}
