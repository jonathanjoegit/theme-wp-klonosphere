<?php
/**
 * Page d'administration « Page d'accueil ».
 *
 * Une seule page, un onglet par section du site, dans l'ordre de la page d'accueil.
 * Les valeurs sont stockées avec set_theme_mod( 'klo_' . $clé ) : c'est exactement
 * ce que lit klo_opt() dans les gabarits. Rien d'autre à brancher.
 *
 * Pour ajouter un champ modifiable :
 *  1. ajouter sa valeur par défaut dans inc/defaults.php ;
 *  2. le déclarer dans klo_home_tabs() ci-dessous ;
 *  3. l'afficher dans le gabarit avec klo_opt( 'clé' ).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ---------- Menu ---------- */
add_action( 'admin_menu', function () {
	add_menu_page( 'Page d’accueil', 'Page d’accueil', 'edit_klo_site_content', 'klo-home', 'klo_home_admin_page', 'dashicons-admin-home', 5 );
}, 999 );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_klo-home' === $hook ) { wp_enqueue_media(); }
} );

/* ---------- Description des onglets et des champs ---------- */
function klo_home_tabs() {
	$about     = get_page_by_path( 'a-propos', OBJECT, 'page' );
	$about_url = $about ? get_edit_post_link( $about->ID, 'raw' ) : admin_url( 'post-new.php?post_type=page' );

	$tabs = array();

	$tabs['haut'] = array(
		'title'  => 'Haut et bas de page',
		'intro'  => 'Le logo en tête de page, la ligne sous le logo, les mots du menu de navigation et la ligne d’information en bas de page.',
		'anchor' => '',
		'fields' => array(
			array( 'key' => 'logo_id', 'type' => 'image', 'label' => 'Logo en haut de page', 'help' => 'Laissez vide pour garder le logo d’origine. Conseillé : fond blanc ou transparent, format paysage (environ 3 fois plus large que haut), moins de 300 Ko.' ),
			array( 'key' => 'logo_alt', 'type' => 'text', 'label' => 'Description du logo (pour les malvoyants et Google)', 'help' => 'Une courte phrase qui décrit le logo. Elle ne s’affiche pas à l’écran.' ),
			array( 'key' => 'masthead_caption', 'type' => 'text', 'label' => 'Ligne sous le logo', 'help' => 'Petite ligne en majuscules sous le logo. Laissez vide pour ne rien afficher.' ),
			array( 'key' => 'nav_about', 'type' => 'text', 'group' => 'Mots du menu de navigation', 'label' => 'Menu : À propos' ),
			array( 'key' => 'nav_services', 'type' => 'text', 'label' => 'Menu : Services' ),
			array( 'key' => 'nav_news', 'type' => 'text', 'label' => 'Menu : Actualités' ),
			array( 'key' => 'nav_network', 'type' => 'text', 'label' => 'Menu : Réseau (partenaires)' ),
			array( 'key' => 'nav_contact', 'type' => 'text', 'label' => 'Menu : Contact' ),
			array( 'key' => 'footer_info', 'type' => 'text', 'group' => 'Bas de page', 'label' => 'Ligne d’information en bas de page', 'help' => 'Le copyright de l’année est ajouté automatiquement dessous.' ),
		),
	);

	$tabs['accueil'] = array(
		'title'  => 'Accueil (grand titre)',
		'intro'  => 'La grande zone d’accueil : titre, texte de présentation, les deux boutons et la liste des styles musicaux.',
		'anchor' => '#accueil',
		'fields' => array(
			array( 'key' => 'hero_kicker', 'type' => 'text', 'label' => 'Petite phrase au-dessus du titre' ),
			array( 'key' => 'hero_title', 'required' => true, 'type' => 'textarea', 'rows' => 4, 'label' => 'Grand titre', 'help' => 'Une ligne par ligne d’affichage. La 2e ligne s’affiche en couleur.' ),
			array( 'key' => 'hero_desc', 'type' => 'textarea', 'rows' => 4, 'label' => 'Texte de présentation' ),
			array( 'key' => 'hero_btn1_text', 'type' => 'text', 'group' => 'Bouton 1 (plein)', 'label' => 'Texte du bouton', 'help' => 'Vide = le bouton disparaît. La flèche ↗ peut être gardée ou retirée.' ),
			array( 'key' => 'hero_btn1_url', 'type' => 'link', 'label' => 'Où mène le bouton', 'help' => 'Une section du site : #services, #actualites, #partenaires, #histoire ou #contact. Ou une adresse complète : https://...' ),
			array( 'key' => 'hero_btn2_text', 'type' => 'text', 'group' => 'Bouton 2 (contour)', 'label' => 'Texte du bouton' ),
			array( 'key' => 'hero_btn2_url', 'type' => 'link', 'label' => 'Où mène le bouton' ),
			array( 'key' => 'genre_label', 'type' => 'text', 'group' => 'Styles musicaux', 'label' => 'Phrase avant la liste', 'help' => 'Ex : « Spécialisé dans le ». Laissez vide si vous masquez la liste.' ),
			array( 'key' => 'genres', 'type' => 'lines', 'rows' => 5, 'label' => 'Liste des styles', 'help' => 'Un style par ligne. Liste vide = toute la zone disparaît.' ),
			array( 'key' => 'hero_proof', 'type' => 'lines', 'rows' => 3, 'group' => 'Autres textes', 'label' => 'Mots-clés sous les boutons (téléphone)', 'help' => 'Un mot-clé par ligne, séparés automatiquement par « / ». Visible surtout sur téléphone.' ),
			array( 'key' => 'orbit_label', 'type' => 'text', 'label' => 'Texte dans le cercle décoratif', 'help' => 'Visible sur grand écran uniquement.' ),
		),
	);

	$tabs['histoire'] = array(
		'title'  => 'Histoire (À propos)',
		'intro'  => 'Cette section affiche le contenu de la page « À propos ». Le texte se modifie dans l’éditeur de page de WordPress (titres, gras, liens, images).',
		'anchor' => '#histoire',
		'toggle' => 'histoire',
		'cards'  => array(
			array( 'Modifier le texte de la section Histoire', $about_url, 'Ouvre la page « À propos » dans l’éditeur. Enregistrez avec « Mettre à jour » : la page d’accueil est changée immédiatement.' ),
		),
		'fields' => array(),
	);

	$tabs['services'] = array(
		'title'  => 'Services',
		'intro'  => 'Les six blocs de services. Pour masquer un bloc, videz son titre et son texte.',
		'anchor' => '#services',
		'toggle' => 'services',
		'fields' => array(
			array( 'key' => 'services_kicker', 'type' => 'text', 'label' => 'Petite phrase au-dessus du titre' ),
			array( 'key' => 'services_title', 'required' => true, 'type' => 'text', 'label' => 'Titre de la section' ),
			array( 'key' => 'services_intro', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte d’introduction' ),
			array( 'key' => 'svc1_t', 'type' => 'text', 'group' => 'Service 1', 'label' => 'Titre' ),
			array( 'key' => 'svc1_p', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte' ),
			array( 'key' => 'svc2_t', 'type' => 'text', 'group' => 'Service 2', 'label' => 'Titre' ),
			array( 'key' => 'svc2_p', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte' ),
			array( 'key' => 'svc3_t', 'type' => 'text', 'group' => 'Service 3', 'label' => 'Titre' ),
			array( 'key' => 'svc3_p', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte' ),
			array( 'key' => 'svc4_t', 'type' => 'text', 'group' => 'Service 4', 'label' => 'Titre' ),
			array( 'key' => 'svc4_p', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte' ),
			array( 'key' => 'svc5_t', 'type' => 'text', 'group' => 'Service 5', 'label' => 'Titre' ),
			array( 'key' => 'svc5_p', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte' ),
			array( 'key' => 'svc6_t', 'type' => 'text', 'group' => 'Service 6', 'label' => 'Titre' ),
			array( 'key' => 'svc6_p', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte' ),
		),
	);

	$tabs['partenaires'] = array(
		'title'  => 'Réseau (partenaires)',
		'intro'  => 'Les titres et l’introduction de la section. Les logos et noms des partenaires se gèrent dans leur propre liste.',
		'anchor' => '#partenaires',
		'toggle' => 'partenaires',
		'cards'  => array(
			array( 'Gérer les médias et partenaires', admin_url( 'edit.php?post_type=klo_partenaire' ), 'Ajouter, retirer ou réordonner les partenaires, leur logo (« Image mise en avant »), leur catégorie et leur site internet.' ),
		),
		'fields' => array(
			array( 'key' => 'partners_kicker', 'type' => 'text', 'label' => 'Petite phrase au-dessus du titre' ),
			array( 'key' => 'partners_title', 'required' => true, 'type' => 'text', 'label' => 'Titre de la section' ),
			array( 'key' => 'partners_intro', 'type' => 'textarea', 'rows' => 4, 'label' => 'Texte d’introduction' ),
		),
	);

	$tabs['actualites'] = array(
		'title'  => 'Actualités',
		'intro'  => 'Les titres et textes fixes de la section. Les actualités elles-mêmes sont des articles WordPress.',
		'anchor' => '#actualites',
		'toggle' => 'actualites',
		'cards'  => array(
			array( 'Écrire une nouvelle actualité', admin_url( 'post-new.php' ), 'Un article = une carte sur la page d’accueil. Pensez au champ « Extrait » (résumé) et à l’« Image mise en avant ».' ),
			array( 'Voir toutes les actualités', admin_url( 'edit.php' ), 'Modifier, dépublier ou supprimer une actualité existante.' ),
		),
		'fields' => array(
			array( 'key' => 'news_kicker', 'type' => 'text', 'label' => 'Petite phrase au-dessus du titre' ),
			array( 'key' => 'news_title', 'required' => true, 'type' => 'text', 'label' => 'Titre de la section' ),
			array( 'key' => 'news_intro', 'type' => 'textarea', 'rows' => 3, 'label' => 'Texte d’introduction' ),
			array( 'key' => 'news_count', 'type' => 'number', 'min' => 1, 'max' => 24, 'label' => 'Nombre d’actualités affichées', 'help' => 'Les plus récentes. Entre 1 et 24.' ),
			array( 'key' => 'news_all_btn', 'type' => 'text', 'group' => 'Textes des boutons', 'label' => 'Bouton « toutes les actualités »', 'help' => 'Il n’apparaît que s’il y a plus d’actualités que le nombre affiché.' ),
			array( 'key' => 'news_follow', 'type' => 'text', 'label' => 'Phrase avant les liens Facebook / Instagram', 'help' => 'Les adresses des réseaux se règlent dans l’onglet « Réseaux et e-mails ».' ),
			array( 'key' => 'news_read', 'type' => 'text', 'label' => 'Lien qui déplie l’article sur une carte' ),
			array( 'key' => 'news_page', 'type' => 'text', 'label' => 'Lien vers la page de l’article' ),
		),
	);

	$tabs['contact'] = array(
		'title'  => 'Contact et formulaire',
		'intro'  => 'Le texte à côté du formulaire, les noms des champs et les messages. Les messages reçus arrivent à l’adresse réglée dans l’onglet « Réseaux et e-mails ».',
		'anchor' => '#contact',
		'toggle' => 'contact',
		'fields' => array(
			array( 'key' => 'contact_kicker', 'type' => 'text', 'label' => 'Petite phrase au-dessus du titre' ),
			array( 'key' => 'contact_title', 'required' => true, 'type' => 'text', 'label' => 'Titre de la section' ),
			array( 'key' => 'contact_intro', 'type' => 'html', 'rows' => 4, 'label' => 'Texte au-dessus du formulaire', 'help' => 'Pour mettre des mots en gras, entourez-les de deux étoiles : **comme ceci**.' ),
			array( 'key' => 'contact_list_title', 'type' => 'text', 'label' => 'Titre de la liste', 'help' => 'Ex : « Merci de préparer : ».' ),
			array( 'key' => 'contact_list', 'type' => 'lines', 'rows' => 6, 'label' => 'Liste des éléments à préparer', 'help' => 'Un élément par ligne.' ),
			array( 'key' => 'contact_note', 'type' => 'textarea', 'rows' => 3, 'label' => 'Petite note sous la liste' ),
			array( 'key' => 'form_band_label', 'type' => 'text', 'group' => 'Noms des champs du formulaire', 'group_open' => false, 'label' => 'Champ 1 : nom' ),
			array( 'key' => 'form_band_ph', 'type' => 'text', 'label' => 'Champ 1 : exemple grisé' ),
			array( 'key' => 'form_email_label', 'type' => 'text', 'label' => 'Champ 2 : nom' ),
			array( 'key' => 'form_email_ph', 'type' => 'text', 'label' => 'Champ 2 : exemple grisé' ),
			array( 'key' => 'form_type_label', 'type' => 'text', 'label' => 'Champ 3 (liste déroulante) : nom' ),
			array( 'key' => 'form_types', 'type' => 'lines', 'rows' => 6, 'label' => 'Champ 3 : choix proposés', 'help' => 'Un choix par ligne, 80 caractères maximum chacun. Le dernier sert de choix par défaut si besoin.' ),
			array( 'key' => 'form_date_label', 'type' => 'text', 'label' => 'Champ 4 (date) : nom' ),
			array( 'key' => 'form_links_label', 'type' => 'text', 'label' => 'Champ 5 : nom' ),
			array( 'key' => 'form_links_ph', 'type' => 'text', 'label' => 'Champ 5 : exemple grisé' ),
			array( 'key' => 'form_msg_label', 'type' => 'text', 'label' => 'Champ 6 (message) : nom' ),
			array( 'key' => 'form_msg_ph', 'type' => 'textarea', 'rows' => 3, 'label' => 'Champ 6 : exemple grisé' ),
			array( 'key' => 'form_submit', 'type' => 'text', 'group' => 'Bouton et messages', 'group_open' => false, 'label' => 'Texte du bouton d’envoi' ),
			array( 'key' => 'form_legal', 'type' => 'text', 'label' => 'Mention sous le bouton' ),
			array( 'key' => 'form_legal_link', 'type' => 'text', 'label' => 'Texte du lien vers la politique de confidentialité', 'help' => 'Le lien n’apparaît que si la page « confidentialite » est publiée.' ),
			array( 'key' => 'form_ok', 'type' => 'textarea', 'rows' => 2, 'label' => 'Message affiché après un envoi réussi' ),
		),
	);

	$tabs['reseaux'] = array(
		'title'  => 'Réseaux et e-mails',
		'intro'  => 'Les liens des réseaux sociaux (icônes en haut de page) et les adresses e-mail utilisées par le formulaire.',
		'anchor' => '',
		'fields' => array(
			array( 'key' => 'facebook', 'type' => 'url', 'label' => 'Lien Facebook', 'help' => 'Adresse complète, qui commence par https://. Vide = l’icône disparaît.' ),
			array( 'key' => 'instagram', 'type' => 'url', 'label' => 'Lien Instagram' ),
			array( 'key' => 'spotify', 'type' => 'url', 'label' => 'Lien de la playlist Spotify' ),
			array( 'key' => 'spotify_label', 'type' => 'text', 'label' => 'Nom de la playlist (pour les lecteurs d’écran)' ),
			array( 'key' => 'contact_to', 'type' => 'email', 'group' => 'Formulaire de contact', 'label' => 'Adresse qui reçoit les messages du formulaire' ),
			array( 'key' => 'contact_from', 'type' => 'email', 'label' => 'Adresse d’expédition', 'help' => 'Laissez vide en cas de doute : le site choisit une adresse adaptée.' ),
			array( 'key' => 'meta_desc', 'type' => 'textarea', 'rows' => 3, 'group' => 'Google', 'label' => 'Description du site pour Google (150 à 160 caractères)', 'help' => 'Utilisée seulement si aucun plugin SEO n’est actif. Avec SEOPress, la description se règle dans SEOPress.' ),
		),
	);

	return $tabs;
}

/* ---------- Nettoyage des valeurs ---------- */
function klo_home_md_to_html( $text ) {
	return preg_replace( '/\*\*(.+?)\*\*/s', '<strong>$1</strong>', (string) $text );
}

function klo_home_html_to_md( $text ) {
	return preg_replace( '#<strong>(.*?)</strong>#s', '**$1**', (string) $text );
}

function klo_home_sanitize( $field, $raw ) {
	$raw = is_scalar( $raw ) ? wp_unslash( (string) $raw ) : '';
	switch ( $field['type'] ) {
		case 'html':
			return wp_kses( klo_home_md_to_html( $raw ), klo_allowed_html() );
		case 'textarea':
		case 'lines':
			return sanitize_textarea_field( $raw );
		case 'link':
			return klo_clean_link( $raw );
		case 'url':
			return esc_url_raw( trim( $raw ) );
		case 'email':
			return sanitize_email( trim( $raw ) );
		case 'number':
			$min = isset( $field['min'] ) ? (int) $field['min'] : 0;
			$max = isset( $field['max'] ) ? (int) $field['max'] : 999;
			return (string) max( $min, min( $max, absint( $raw ) ) );
		case 'image':
			$id = absint( $raw );
			return ( $id && wp_attachment_is_image( $id ) ) ? (string) $id : '';
		default:
			return sanitize_text_field( $raw );
	}
}

/* ---------- Enregistrement ---------- */
add_action( 'admin_post_klo_save_home', 'klo_home_save' );
function klo_home_save() {
	if ( ! current_user_can( 'edit_klo_site_content' ) ) {
		wp_die( 'Vous n’avez pas le droit de modifier ces réglages.', 403 );
	}
	$tabs = klo_home_tabs();
	$tab  = ( isset( $_POST['tab'] ) && is_string( $_POST['tab'] ) ) ? sanitize_key( wp_unslash( $_POST['tab'] ) ) : '';
	if ( ! isset( $tabs[ $tab ] ) ) {
		wp_die( 'Onglet inconnu.', 400 );
	}
	check_admin_referer( 'klo_save_home_' . $tab, '_klo_nonce' );

	$def    = $tabs[ $tab ];
	$values = ( isset( $_POST['klo'] ) && is_array( $_POST['klo'] ) ) ? $_POST['klo'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- chaque valeur est nettoyée dans klo_home_sanitize().
	$status = 'saved';

	if ( ! empty( $_POST['klo_reset'] ) ) {
		foreach ( $def['fields'] as $f ) { remove_theme_mod( 'klo_' . $f['key'] ); }
		if ( ! empty( $def['toggle'] ) ) { remove_theme_mod( 'klo_show_' . $def['toggle'] ); }
		$status = 'reset';
	} else {
		foreach ( $def['fields'] as $f ) {
			$raw = isset( $values[ $f['key'] ] ) ? $values[ $f['key'] ] : '';
			if ( 'number' === $f['type'] && '' === trim( (string) ( is_scalar( $raw ) ? $raw : '' ) ) ) {
				remove_theme_mod( 'klo_' . $f['key'] );
				continue;
			}
			$clean = klo_home_sanitize( $f, $raw );
			if ( '' === $clean && ! empty( $f['required'] ) ) {
				remove_theme_mod( 'klo_' . $f['key'] ); // Un titre ne peut pas rester vide : on revient au texte d'origine.
				continue;
			}
			set_theme_mod( 'klo_' . $f['key'], $clean );
		}
		if ( ! empty( $def['toggle'] ) ) {
			set_theme_mod( 'klo_show_' . $def['toggle'], isset( $values[ 'show_' . $def['toggle'] ] ) ? '1' : '0' );
		}
	}

	do_action( 'litespeed_purge_all' ); // Vide le cache LiteSpeed (sans effet si le plugin est absent).
	do_action( 'klo_home_saved', $tab );

	wp_safe_redirect( add_query_arg( array( 'page' => 'klo-home', 'tab' => $tab, 'klo_status' => $status ), admin_url( 'admin.php' ) ) );
	exit;
}

/* ---------- Affichage d'un champ ---------- */
function klo_home_render_field( $f ) {
	$key  = $f['key'];
	$id   = 'klo_f_' . $key;
	$name = 'klo[' . $key . ']';
	$val  = klo_opt( $key );
	$type = $f['type'];

	$req = ! empty( $f['required'] );
	echo '<div class="klo-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . ( $req ? ' (obligatoire)' : '' ) . '</label>';

	if ( 'image' === $type ) {
		$img_id  = (int) $val;
		$preview = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : '';
		echo '<div class="klo-image" data-klo-image>';
		echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $img_id ? $img_id : '' ) . '">';
		echo '<div class="klo-image-preview">' . ( $preview ? '<img src="' . esc_url( $preview ) . '" alt="">' : '<span>Logo d’origine du thème</span>' ) . '</div>';
		echo '<p><button type="button" class="button" data-klo-pick>Choisir une image</button> <button type="button" class="button-link" data-klo-clear>Revenir au logo d’origine</button></p>';
		echo '</div>';
	} elseif ( in_array( $type, array( 'textarea', 'lines', 'html' ), true ) ) {
		$rows = isset( $f['rows'] ) ? (int) $f['rows'] : 4;
		if ( 'html' === $type ) { $val = klo_home_html_to_md( $val ); }
		echo '<textarea class="large-text" rows="' . esc_attr( $rows ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . ( $req ? ' required' : '' ) . '>' . esc_textarea( $val ) . '</textarea>';
	} else {
		$input_type = array( 'url' => 'url', 'email' => 'email', 'number' => 'number' );
		$t          = isset( $input_type[ $type ] ) ? $input_type[ $type ] : 'text';
		$extra      = ( 'number' === $type ) ? ' min="' . (int) $f['min'] . '" max="' . (int) $f['max'] . '"' : '';
		$cls        = ( 'number' === $type ) ? 'small-text' : 'large-text';
		echo '<input type="' . esc_attr( $t ) . '" class="' . esc_attr( $cls ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '"' . $extra . ( $req ? ' required' : '' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput -- $extra est construit avec des entiers.
	}

	if ( ! empty( $f['help'] ) ) {
		echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
	}
	echo '</div>';
}

/* ---------- Page ---------- */
function klo_home_admin_page() {
	if ( ! current_user_can( 'edit_klo_site_content' ) ) { return; }

	$tabs = klo_home_tabs();
	$keys = array_keys( $tabs );
	$tab  = ( isset( $_GET['tab'] ) && is_string( $_GET['tab'] ) ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : $keys[0]; // phpcs:ignore WordPress.Security.NonceVerification -- simple navigation.
	if ( ! isset( $tabs[ $tab ] ) ) { $tab = $keys[0]; }
	$def    = $tabs[ $tab ];
	$status = ( isset( $_GET['klo_status'] ) && is_string( $_GET['klo_status'] ) ) ? sanitize_key( wp_unslash( $_GET['klo_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$base   = admin_url( 'admin.php?page=klo-home' );
	$site   = home_url( '/' );
	?>
	<style>
		.klo-home { max-width: 980px; }
		.klo-home .klo-lead { font-size: 14px; max-width: 720px; }
		.klo-home .nav-tab-wrapper { margin-bottom: 0; }
		.klo-home .klo-panel { padding: 22px 26px 26px; border: 1px solid #c3c4c7; border-top: 0; background: #fff; }
		.klo-home .klo-panel h2 { margin-top: 0; }
		.klo-home .klo-where { margin: 4px 0 18px; }
		.klo-home .klo-toggle { margin: 0 0 22px; padding: 12px 14px; border-left: 4px solid #2271b1; background: #f0f6fc; }
		.klo-home .klo-cards { display: grid; gap: 12px; margin: 0 0 22px; }
		.klo-home .klo-card { padding: 14px 16px; border: 1px solid #dcdcde; background: #fafafa; }
		.klo-home .klo-card p { margin: 6px 0 0; }
		.klo-home .klo-field { margin: 0 0 20px; }
		.klo-home .klo-field > label { display: block; margin-bottom: 6px; font-weight: 600; }
		.klo-home .klo-field .description { margin-top: 5px; }
		.klo-home .klo-group { margin: 0 0 18px; border: 1px solid #dcdcde; background: #fcfcfc; }
		.klo-home .klo-group > summary { padding: 10px 14px; font-weight: 600; cursor: pointer; }
		.klo-home .klo-group-body { padding: 14px 16px 0; border-top: 1px solid #e5e5e5; }
		.klo-home .klo-image-preview { display: flex; align-items: center; justify-content: center; max-width: 420px; min-height: 90px; padding: 10px; border: 1px dashed #c3c4c7; background: #fff; color: #646970; }
		.klo-home .klo-image-preview img { max-width: 100%; height: auto; }
		.klo-home .klo-actions { display: flex; align-items: center; gap: 18px; margin-top: 24px; padding-top: 18px; border-top: 1px solid #e5e5e5; }
		.klo-home .klo-reset { color: #b32d2e; }
	</style>

	<div class="wrap klo-home">
		<h1>Page d’accueil du site</h1>
		<p class="klo-lead">
			Chaque onglet correspond à une zone de la page d’accueil, <strong>dans l’ordre où elle apparaît</strong>.
			Modifiez les textes, cliquez sur <strong>Enregistrer</strong> : le site est mis à jour tout de suite.
			Les changements d’un onglet ne sont enregistrés que lorsque vous cliquez sur son bouton.
			<a href="<?php echo esc_url( $site ); ?>" target="_blank" rel="noopener">Voir le site ↗</a>
		</p>

		<?php if ( 'saved' === $status ) : ?>
			<div class="notice notice-success is-dismissible"><p>Modifications enregistrées. <a href="<?php echo esc_url( $site . $def['anchor'] ); ?>" target="_blank" rel="noopener">Voir le résultat sur le site ↗</a></p></div>
		<?php elseif ( 'reset' === $status ) : ?>
			<div class="notice notice-info is-dismissible"><p>Les textes d’origine de cet onglet ont été remis.</p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper" aria-label="Zones de la page d’accueil">
			<?php
			$n = 0;
			foreach ( $tabs as $slug => $t ) {
				$n++;
				printf(
					'<a class="nav-tab%1$s" href="%2$s">%3$d. %4$s</a>',
					$slug === $tab ? ' nav-tab-active' : '',
					esc_url( add_query_arg( 'tab', $slug, $base ) ),
					(int) $n,
					esc_html( $t['title'] )
				);
			}
			?>
		</nav>

		<div class="klo-panel">
			<h2><?php echo esc_html( $def['title'] ); ?></h2>
			<p class="klo-where">
				<?php echo esc_html( $def['intro'] ); ?>
				<?php if ( '' !== $def['anchor'] ) : ?>
					<a href="<?php echo esc_url( $site . $def['anchor'] ); ?>" target="_blank" rel="noopener">Voir cette zone sur le site ↗</a>
				<?php endif; ?>
			</p>

			<?php if ( ! empty( $def['cards'] ) ) : ?>
				<div class="klo-cards">
					<?php foreach ( $def['cards'] as $c ) : ?>
						<div class="klo-card">
							<a class="button button-primary" href="<?php echo esc_url( $c[1] ); ?>"><?php echo esc_html( $c[0] ); ?> →</a>
							<p><?php echo esc_html( $c[2] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="klo-home-form">
				<input type="hidden" name="action" value="klo_save_home">
				<input type="hidden" name="tab" value="<?php echo esc_attr( $tab ); ?>">
				<?php wp_nonce_field( 'klo_save_home_' . $tab, '_klo_nonce' ); ?>

				<?php if ( ! empty( $def['toggle'] ) ) : ?>
					<div class="klo-toggle">
						<label>
							<input type="checkbox" name="klo[show_<?php echo esc_attr( $def['toggle'] ); ?>]" value="1" <?php checked( klo_section_on( $def['toggle'] ) ); ?>>
							<strong>Afficher cette section sur le site</strong>
						</label>
						<p class="description" style="margin:4px 0 0">Décochée, la section et son lien dans le menu disparaissent. Rien n’est supprimé, vous pouvez la réafficher à tout moment.</p>
					</div>
				<?php endif; ?>

				<?php
				$current_group = null;
				foreach ( $def['fields'] as $f ) {
					$group = isset( $f['group'] ) ? $f['group'] : null;
					if ( null !== $group && $group !== $current_group ) {
						if ( null !== $current_group ) { echo '</div></details>'; }
						$open = ! isset( $f['group_open'] ) || $f['group_open'];
						echo '<details class="klo-group"' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( $group ) . '</summary><div class="klo-group-body">';
						$current_group = $group;
					}
					klo_home_render_field( $f );
				}
				if ( null !== $current_group ) { echo '</div></details>'; }
				?>

				<?php if ( ! empty( $def['fields'] ) || ! empty( $def['toggle'] ) ) : ?>
					<div class="klo-actions">
						<?php submit_button( 'Enregistrer', 'primary large', 'submit', false ); ?>
						<?php if ( ! empty( $def['fields'] ) ) : ?>
							<button type="submit" name="klo_reset" value="1" formnovalidate class="button-link klo-reset" onclick="return confirm('Remettre les textes d’origine de cet onglet ? Vos modifications de cet onglet seront perdues.');">Remettre les textes d’origine de cet onglet</button>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</form>
		</div>
	</div>

	<script>
	(function () {
		var form = document.getElementById('klo-home-form');
		if (!form) { return; }

		// Prévient avant de quitter l'onglet si des modifications ne sont pas enregistrées.
		var dirty = false, saving = false;
		form.addEventListener('input', function () { dirty = true; });
		form.addEventListener('submit', function () { saving = true; });
		window.addEventListener('beforeunload', function (e) {
			if (dirty && !saving) { e.preventDefault(); e.returnValue = ''; }
		});

		// Sélecteur d'image de la médiathèque.
		document.querySelectorAll('[data-klo-image]').forEach(function (box) {
			var input = box.querySelector('input[type="hidden"]');
			var preview = box.querySelector('.klo-image-preview');
			var frame;
			box.querySelector('[data-klo-pick]').addEventListener('click', function () {
				if (!window.wp || !wp.media) { return; }
				if (!frame) {
					frame = wp.media({ title: 'Choisir une image', button: { text: 'Utiliser cette image' }, library: { type: 'image' }, multiple: false });
					frame.on('select', function () {
						var a = frame.state().get('selection').first().toJSON();
						var url = (a.sizes && a.sizes.medium) ? a.sizes.medium.url : a.url;
						input.value = a.id;
						preview.innerHTML = '';
						var img = document.createElement('img');
						img.src = url; img.alt = '';
						preview.appendChild(img);
						dirty = true;
					});
				}
				frame.open();
			});
			box.querySelector('[data-klo-clear]').addEventListener('click', function () {
				input.value = '';
				preview.innerHTML = '<span>Logo d’origine du thème</span>';
				dirty = true;
			});
		});
	})();
	</script>
	<?php
}
