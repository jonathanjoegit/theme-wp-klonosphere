<?php

get_header();

$img = get_template_directory_uri() . '/assets/img/';

/* Logo : celui choisi dans « Page d'accueil » > Haut et bas de page, sinon celui du thème. */
$logo_id  = (int) klo_opt( 'logo_id' );
$logo_src = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;
$logo_url = $logo_src ? $logo_src[0] : $img . 'logo.webp';
$logo_w   = $logo_src ? (int) $logo_src[1] : 2048;
$logo_h   = $logo_src ? (int) $logo_src[2] : 689;

$hero_lines = klo_lines( klo_opt( 'hero_title' ) );

$h_title = '';

foreach ( $hero_lines as $i => $line ) {

if ( $i > 0 ) { $h_title .= '<br>'; }

$h_title .= ( 1 === $i ) ? '<span>' . esc_html( $line ) . '</span>' : esc_html( $line );

}

$news_count = (int) klo_opt( 'news_count' );
if ( $news_count < 1 ) { $news_count = 6; }
$news_count = min( $news_count, 24 );

$press = klo_section_on( 'partenaires' ) ? new WP_Query( array( 'post_type' => 'klo_partenaire', 'posts_per_page' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC', 'no_found_rows' => true ) ) : null;

$news = klo_section_on( 'actualites' ) ? new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => $news_count, 'ignore_sticky_posts' => true ) ) : null;

$about_page = klo_section_on( 'histoire' ) ? get_page_by_path( 'a-propos', OBJECT, 'page' ) : null;

?>

<?php
/* Textes modifiables : voir « Page d'accueil » dans le menu de l'administration. */
$caption = klo_opt( 'masthead_caption' );
$orbit   = klo_opt( 'orbit_label' );
$kicker  = klo_opt( 'hero_kicker' );
$b1_text = klo_opt( 'hero_btn1_text' ); $b1_url = klo_clean_link( klo_opt( 'hero_btn1_url' ) );
$b2_text = klo_opt( 'hero_btn2_text' ); $b2_url = klo_clean_link( klo_opt( 'hero_btn2_url' ) );
$genres  = klo_lines( klo_opt( 'genres' ) );
$proof   = klo_lines( klo_opt( 'hero_proof' ) );
?>
<section class="masthead-logo" aria-label="Identité KLONOSPHERE"><div class="container masthead-logo-inner">
	<a class="masthead-logo-link" href="<?php echo esc_url( wp_make_link_relative( home_url( '/' ) ) ); ?>" aria-label="Retour à l’accueil KLONOSPHERE">
		<img src="<?php echo esc_url( $logo_url ); ?>" width="<?php echo esc_attr( $logo_w ); ?>" height="<?php echo esc_attr( $logo_h ); ?>" alt="<?php echo esc_attr( klo_opt( 'logo_alt' ) ); ?>" decoding="async" fetchpriority="high">
	</a>
	<?php if ( '' !== $caption ) : ?><div class="masthead-caption"><?php echo esc_html( $caption ); ?></div><?php endif; ?>
</div></section>

<section class="hero" id="accueil">
	<div class="orbital-hero" aria-hidden="true"><div class="orbit-ring"></div><div class="orbit-ring tilt"></div><div class="orbit-ring opposite"></div><div class="orbit-crosshair"></div><div class="orbit-core"></div><div class="orbit-point p1"></div><div class="orbit-point p2"></div><div class="orbit-point p3"></div><?php if ( '' !== $orbit ) : ?><div class="orbit-label"><?php echo esc_html( $orbit ); ?></div><?php endif; ?></div>
	<div class="container hero-inner">
		<?php if ( '' !== $kicker ) : ?><div class="kicker"><?php echo esc_html( $kicker ); ?></div><?php endif; ?>
		<h1 class="headline h1"><?php echo $h_title; // phpcs:ignore -- échappé ligne par ligne ?></h1>
		<p class="hero-desc"><?php echo esc_html( klo_opt( 'hero_desc' ) ); ?></p>
		<?php if ( ( $b1_text && $b1_url ) || ( $b2_text && $b2_url ) ) : ?>
		<div style="display:flex;gap:12px;flex-wrap:wrap"><?php if ( $b1_text && $b1_url ) : ?><a class="btn" href="<?php echo esc_url( $b1_url ); ?>"><?php echo esc_html( $b1_text ); ?></a><?php endif; ?><?php if ( $b2_text && $b2_url ) : ?><a class="btn alt" href="<?php echo esc_url( $b2_url ); ?>"><?php echo esc_html( $b2_text ); ?></a><?php endif; ?></div>
		<?php endif; ?>
		<?php if ( $genres ) : ?>
		<div class="hero-bottom"><div class="genre-line"><?php if ( '' !== klo_opt( 'genre_label' ) ) : ?><span class="genre-label"><?php echo esc_html( klo_opt( 'genre_label' ) ); ?></span><?php endif; ?><ul class="genre-list" aria-label="Styles musicaux"><?php foreach ( $genres as $g ) : ?><li><?php echo esc_html( $g ); ?></li><?php endforeach; ?></ul></div></div>
		<?php endif; ?>
		<?php if ( $proof ) : ?>
		<div class="hero-proof"><?php echo implode( '<span> / </span>', array_map( 'esc_html', $proof ) ); // phpcs:ignore -- chaque mot-clé est échappé ?></div>
		<?php endif; ?>
	</div>
</section>

<?php if ( klo_section_on( 'histoire' ) ) : ?>
<section class="about-content section" id="histoire" aria-label="À propos de KLONOSPHERE">
	<div class="container">
		<div class="about-copy">
			<?php if ( $about_page ) { echo apply_filters( 'the_content', $about_page->post_content ); } ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( klo_section_on( 'services' ) ) : ?>
<section class="section" id="services"><div class="container">
	<div class="section-heading"><div><?php if ( '' !== klo_opt( 'services_kicker' ) ) : ?><span class="kicker"><?php echo esc_html( klo_opt( 'services_kicker' ) ); ?></span><?php endif; ?><h2 class="headline"><?php echo esc_html( klo_opt( 'services_title' ) ); ?></h2></div><p><?php echo esc_html( klo_opt( 'services_intro' ) ); ?></p></div>
	<div class="grid services">
		<?php
		$shown = 0;
		for ( $n = 1; $n <= 6; $n++ ) :
			$svc_t = klo_opt( "svc{$n}_t" ); $svc_p = klo_opt( "svc{$n}_p" );
			if ( '' === $svc_t && '' === $svc_p ) { continue; } // Titre et texte vides : le bloc est masqué.
			$shown++;
		?>
			<div class="service"><span class="service-num"><?php echo esc_html( sprintf( '%02d', $shown ) ); ?> /</span><?php if ( '' !== $svc_t ) : ?><h3><?php echo esc_html( $svc_t ); ?></h3><?php endif; ?><?php if ( '' !== $svc_p ) : ?><p><?php echo esc_html( $svc_p ); ?></p><?php endif; ?></div>
		<?php endfor; ?>
	</div>
</div></section>
<?php endif; ?>

<?php if ( klo_section_on( 'partenaires' ) && $press ) : ?>
<section class="section network-section" id="partenaires" aria-labelledby="network-title">
	<div class="container">
		<header class="section-heading"><div><?php if ( '' !== klo_opt( 'partners_kicker' ) ) : ?><span class="kicker"><?php echo esc_html( klo_opt( 'partners_kicker' ) ); ?></span><?php endif; ?><h2 class="headline" id="network-title"><?php echo esc_html( klo_opt( 'partners_title' ) ); ?></h2></div><p><?php echo esc_html( klo_opt( 'partners_intro' ) ); ?></p></header>
		<div class="network-grid"><?php foreach ( $press->posts as $p ) : $terms = get_the_terms( $p->ID, 'klo_type_partenaire' ); $term_label = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Partenaire'; $partner_url = get_post_meta( $p->ID, '_klo_partner_url', true ); ?>
			<article class="network-card">
				<?php $partner_logo_id = get_post_thumbnail_id( $p->ID ); ?>
				<?php if ( $partner_url ) : ?><a class="network-card-link" href="<?php echo esc_url( $partner_url ); ?>" target="_blank" rel="noopener noreferrer"><?php endif; ?>
					<?php if ( $partner_logo_id ) : ?>
						<span class="network-card-logo"><?php echo wp_get_attachment_image( $partner_logo_id, 'medium', false, array( 'class' => 'network-logo', 'alt' => $p->post_title, 'loading' => 'lazy' ) ); ?></span>
					<?php endif; ?>
					<span class="network-card-main"><?php echo esc_html( $p->post_title ); ?><?php if ( $partner_url ) : ?> <span aria-hidden="true">↗</span><?php endif; ?></span>
				<?php if ( $partner_url ) : ?></a><?php endif; ?>
				<p><?php echo esc_html( $term_label ); ?></p>
			</article>
		<?php endforeach; ?></div>
	</div>
</section>
<?php endif; ?>

<?php if ( klo_section_on( 'actualites' ) && $news ) : ?>
<section class="section" id="actualites"><div class="container">
	<div class="section-heading"><div><?php if ( '' !== klo_opt( 'news_kicker' ) ) : ?><span class="kicker"><?php echo esc_html( klo_opt( 'news_kicker' ) ); ?></span><?php endif; ?><h2 class="headline"><?php echo esc_html( klo_opt( 'news_title' ) ); ?></h2></div><p><?php echo esc_html( klo_opt( 'news_intro' ) ); ?></p></div>
	<div class="grid news news-featured"><?php foreach ( $news->posts as $i => $p ) { klo_news_card( $p, $i ); } ?></div>
	<?php
	$fb = klo_opt( 'facebook' ); $ig = klo_opt( 'instagram' );
	$all_news   = (int) wp_count_posts( 'post' )->publish;
	$posts_page = (int) get_option( 'page_for_posts' );
	$all_btn    = klo_opt( 'news_all_btn' );
	$follow     = klo_opt( 'news_follow' );
	?>
	<div class="news-follow">
		<?php if ( $all_news > $news_count && $posts_page && '' !== $all_btn ) : ?><a class="btn" href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>"><?php echo esc_html( $all_btn ); ?></a><?php endif; ?>
		<?php if ( $fb || $ig ) : ?>
			<?php if ( '' !== $follow ) : ?><p><?php echo esc_html( $follow ); ?></p><?php endif; ?>
			<div class="news-social-links">
				<?php if ( $fb ) : ?><a href="<?php echo esc_url( $fb ); ?>" rel="noopener noreferrer" target="_blank">Facebook ↗</a><?php endif; ?>
				<?php if ( $ig ) : ?><a href="<?php echo esc_url( $ig ); ?>" rel="noopener noreferrer" target="_blank">Instagram ↗</a><?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div></section>
<?php endif; ?>

<?php if ( klo_section_on( 'contact' ) ) : ?>
<section class="section" id="contact"><div class="container contact-grid">
	<div>
		<?php if ( '' !== klo_opt( 'contact_kicker' ) ) : ?><span class="kicker"><?php echo esc_html( klo_opt( 'contact_kicker' ) ); ?></span><?php endif; ?><h2 class="headline"><?php echo esc_html( klo_opt( 'contact_title' ) ); ?></h2>
		<p><?php echo wp_kses( klo_opt( 'contact_intro' ), klo_allowed_html() ); ?></p>
		<?php if ( '' !== klo_opt( 'contact_list_title' ) ) : ?><p><strong><?php echo esc_html( klo_opt( 'contact_list_title' ) ); ?></strong></p><?php endif; ?>
		<ul class="check"><?php foreach ( klo_lines( klo_opt( 'contact_list' ) ) as $li ) : ?><li><?php echo esc_html( $li ); ?></li><?php endforeach; ?></ul>
		<p class="note"><?php echo esc_html( klo_opt( 'contact_note' ) ); ?></p>
	</div>
	<div>
		<form id="klo-contact" method="post" action="#contact" novalidate>
			<div class="input-grid">
				<div class="field"><label for="band"><?php echo esc_html( klo_opt( 'form_band_label' ) ); ?></label><input id="band" name="band" placeholder="<?php echo esc_attr( klo_opt( 'form_band_ph' ) ); ?>" required maxlength="120"></div>
				<div class="field"><label for="email"><?php echo esc_html( klo_opt( 'form_email_label' ) ); ?></label><input id="email" name="email" type="email" placeholder="<?php echo esc_attr( klo_opt( 'form_email_ph' ) ); ?>" required maxlength="150" autocomplete="email"></div>
			</div>
			<div class="input-grid">
				<div class="field"><label for="type"><?php echo esc_html( klo_opt( 'form_type_label' ) ); ?></label><select id="type" name="type"><?php foreach ( klo_contact_types() as $t ) : ?><option><?php echo esc_html( $t ); ?></option><?php endforeach; ?></select></div>
				<div class="field"><label for="date"><?php echo esc_html( klo_opt( 'form_date_label' ) ); ?></label><input id="date" name="date" type="date"></div>
			</div>
			<div class="field"><label for="links"><?php echo esc_html( klo_opt( 'form_links_label' ) ); ?></label><input id="links" name="links" placeholder="<?php echo esc_attr( klo_opt( 'form_links_ph' ) ); ?>" maxlength="1000"></div>
			<div class="field"><label for="message"><?php echo esc_html( klo_opt( 'form_msg_label' ) ); ?></label><textarea id="message" name="message" required maxlength="5000" placeholder="<?php echo esc_attr( klo_opt( 'form_msg_ph' ) ); ?>"></textarea></div>
			<div class="klo-hp" aria-hidden="true"><label for="klo_hp_9f3">Ne pas remplir</label><input id="klo_hp_9f3" name="klo_hp_9f3" type="text" tabindex="-1" autocomplete="off"></div>
			<button class="btn" type="submit"><?php echo esc_html( klo_opt( 'form_submit' ) ); ?></button>
			<?php $pc = klo_legal_page( 'confidentialite' ); $legal_link = klo_opt( 'form_legal_link' ); ?>
			<p class="form-legal"><?php echo esc_html( klo_opt( 'form_legal' ) ); ?><?php if ( $pc && '' !== $legal_link ) : ?> (<a href="<?php echo esc_url( get_permalink( $pc ) ); ?>"><?php echo esc_html( $legal_link ); ?></a>)<?php endif; ?>.</p>
		</form>
	</div>
</div></section>
<?php endif; ?>
<?php get_footer(); ?>
