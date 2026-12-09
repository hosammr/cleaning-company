<?php
/**
 * Template Name: Kwaliteit & Veiligheid
 *
 * Dedicated template for the Kwaliteit & Veiligheid page (P57).
 *
 * Approved section order:
 *   hero → intro → four quality principles → veilig werken →
 *   visual break → kwaliteitsaanpak → duurzaamheid → verwachtingen →
 *   FAQ → final CTA
 *
 * The Visual Break and Veilig werken images are prepared as post-meta
 * hooks (hds_visual_break_image / hds_safety_image) so dedicated images
 * can be assigned later without touching this template.
 *
 * @package HDS
 */

get_header();
?>

<main id="main" class="site-main">

	<?php
	$hero_title     = get_the_title();
	$hero_subtitle  = hds_about_content( 'quality_safety_text' );
	$hero_image_id  = (int) get_post_meta( get_the_ID(), 'hds_hero_image', true );
	$hero_image_url = $hero_image_id ? wp_get_attachment_image_url( $hero_image_id, 'hds-hero' ) : '';
	$hero_image_alt = __( 'Zorgvuldig en veilig schoonmaken door Hamdoun Schoonmaak', 'hds' );
	$hero_cta_text  = __( 'Vrijblijvende offerte', 'hds' );
	$hero_cta_url   = home_url( '/offerte-aanvragen/' );

	set_query_var( 'hero_title', $hero_title );
	set_query_var( 'hero_subtitle', $hero_subtitle );
	set_query_var( 'hero_image_url', $hero_image_url );
	set_query_var( 'hero_image_id', $hero_image_id );
	set_query_var( 'hero_image_alt', $hero_image_alt );
	set_query_var( 'hero_cta_text', $hero_cta_text );
	set_query_var( 'hero_cta_url', $hero_cta_url );

	get_template_part( 'parts/hero' );
	?>

	<?php hds_breadcrumbs(); ?>

	<section class="hds-usp-section" aria-labelledby="kwaliteit-intro-heading">
		<div class="container">
			<header class="hds-usp-header">
				<h2 id="kwaliteit-intro-heading"><?php echo esc_html( hds_about_content( 'quality_about_heading' ) ); ?></h2>
			</header>
			<p class="about-mission-text">
				<?php echo esc_html( hds_about_content( 'quality_about_text' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/over-hds/' ) ); ?>"><?php esc_html_e( 'Lees meer over Hamdoun Schoonmaak.', 'hds' ); ?></a>
			</p>
		</div>
	</section>

	<section class="hds-usp-section" aria-labelledby="kwaliteit-principes-heading">
		<div class="container">
			<header class="hds-usp-header">
				<h2 id="kwaliteit-principes-heading"><?php echo esc_html( hds_about_content( 'quality_principles_heading' ) ); ?></h2>
			</header>
			<div class="hds-usp-grid">
				<?php
				$principes = array(
					array(
						'title' => __( 'Zorgvuldigheid', 'hds' ),
						'desc'  => __( 'Wij werken nauwkeurig en met oog voor detail, zodat het resultaat er verzorgd uitziet.', 'hds' ),
						'icon'  => 'award',
					),
					array(
						'title' => __( 'Duidelijke afspraken', 'hds' ),
						'desc'  => __( 'Vooraf spreken wij helder af wat wij doen, wanneer en hoe. Geen verrassingen achteraf.', 'hds' ),
						'icon'  => 'check',
					),
					array(
						'title' => __( 'Vaste werkwijze', 'hds' ),
						'desc'  => __( 'Wij werken volgens een vaste, betrouwbare aanpak die wij per locatie afstemmen.', 'hds' ),
						'icon'  => 'refresh',
					),
					array(
						'title' => __( 'Aandacht voor veiligheid', 'hds' ),
						'desc'  => __( 'Wij houden rekening met uw werkomgeving, de mensen om ons heen en onze eigen medewerkers.', 'hds' ),
						'icon'  => 'shield',
					),
				);

				if ( function_exists( 'hds_about_content_pairs' ) ) {
					$icons = [ 'award', 'check', 'refresh', 'shield' ];
					$principes = array_map( static function ( $item, $index ) use ( $icons ) {
						return [ 'title' => $item['title'], 'desc' => $item['description'], 'icon' => $icons[ $index ] ?? 'check' ];
					}, hds_about_content_pairs( 'quality_principles' ), array_keys( hds_about_content_pairs( 'quality_principles' ) ) );
				}
				foreach ( $principes as $principe ) :
					echo hds_usp_card( $principe['title'], $principe['desc'], hds_svg_icon( $principe['icon'], 22 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endforeach;
				?>
			</div>
		</div>
	</section>

	<section class="kwaliteit-veilig" aria-labelledby="kwaliteit-veilig-heading">
		<div class="container">
			<header class="kwaliteit-veilig__header">
				<h2 id="kwaliteit-veilig-heading"><?php echo esc_html( hds_about_content( 'quality_safety_heading' ) ); ?></h2>
			</header>
			<div class="kwaliteit-veilig__grid">
				<div class="kwaliteit-veilig__content">
					<p>
						<?php echo esc_html( hds_about_content( 'quality_safety_text' ) ); ?>
					</p>
					<ul class="kwaliteit-veilig__list">
						<?php foreach ( hds_about_content_lines( 'quality_safety_list' ) as $safety_item ) : ?><li><?php echo esc_html( $safety_item ); ?></li><?php endforeach; ?>
					</ul>
					<p>
						<a href="<?php echo esc_url( home_url( '/offerte-aanvragen/' ) ); ?>" class="btn btn--primary">
							<?php echo esc_html( hds_about_content( 'quality_safety_button' ) ); ?>
						</a>
					</p>
				</div>
				<div class="kwaliteit-veilig__media">
					<?php
					$safety_image = (int) get_post_meta( get_the_ID(), 'hds_safety_image', true );
					if ( ! $safety_image ) {
						$safety_image = hds_get_attachment_id_by_filename( 'hamdoun-veilig-werken-1.png' );
					}
					if ( $safety_image && wp_get_attachment_image_url( $safety_image, 'large' ) ) {
						$webp_source = hds_below_fold_webp_source( $safety_image, 'large' );
						if ( $webp_source ) {
							echo '<picture>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							echo $webp_source; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							$safety_image,
							'large',
							false,
							array(
								'alt'     => __( 'Schoonmaakmedewerker van Hamdoun werkt veilig met beschermende handschoenen en veiligheidsbril in een moderne werkomgeving.', 'hds' ),
								'loading' => 'lazy',
							)
						);
						if ( $webp_source ) {
							echo '</picture>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
					} else {
						echo '<div class="kwaliteit-veilig__placeholder" aria-hidden="true"></div>';
					}
					?>
				</div>
			</div>
		</div>
	</section>

	<?php
	$visual_break_id = (int) get_post_meta( get_the_ID(), 'hds_visual_break_image', true );
	if ( ! $visual_break_id ) {
		$visual_break_id = hds_get_attachment_id_by_filename( 'hamdoun-kwaliteit-veiligheid-visual-break3.webp' );
	}
	echo hds_render_service_visual_break( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$visual_break_id,
		__( 'Schoonmaakmedewerker van Hamdoun reinigt een moderne werkomgeving met aandacht voor kwaliteit en veiligheid.', 'hds' )
	);
	?>

	<?php
	echo hds_render_process_timeline( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		hds_about_content( 'quality_process_heading' ),
		array(
			array(
				'title'       => __( 'Bespreken', 'hds' ),
				'description' => __( 'Wij bespreken uw wensen en de werkzaamheden.', 'hds' ),
			),
			array(
				'title'       => __( 'Afspraken maken', 'hds' ),
				'description' => __( 'Wij maken duidelijke afspraken over de uitvoering.', 'hds' ),
			),
			array(
				'title'       => __( 'Zorgvuldig uitvoeren', 'hds' ),
				'description' => __( 'Wij voeren de werkzaamheden zorgvuldig uit volgens afspraak.', 'hds' ),
			),
			array(
				'title'       => __( 'Evalueren', 'hds' ),
				'description' => __( 'Wij blijven openstaan voor feedback en eventuele verbeteringen.', 'hds' ),
			),
		)
	);
	?>

	<section class="hds-usp-section" aria-labelledby="kwaliteit-duurzaamheid-heading">
		<div class="container">
			<header class="hds-usp-header">
				<h2 id="kwaliteit-duurzaamheid-heading"><?php echo esc_html( hds_about_content( 'quality_sustainability_heading' ) ); ?></h2>
			</header>
			<p class="about-mission-text">
				<?php echo esc_html( hds_about_content( 'quality_sustainability_text' ) ); ?>
			</p>
		</div>
	</section>

	<section class="hds-usp-section" aria-labelledby="kwaliteit-verwachtingen-heading">
		<div class="container">
			<header class="hds-usp-header">
				<h2 id="kwaliteit-verwachtingen-heading"><?php echo esc_html( hds_about_content( 'quality_expect_heading' ) ); ?></h2>
			</header>
			<div class="hds-usp-grid">
				<?php
				$verwachtingen = array(
					array(
						'title' => __( 'Duidelijke communicatie', 'hds' ),
						'desc'  => __( 'U heeft één vast aanspreekpunt dat helder communiceert en met u meedenkt.', 'hds' ),
						'icon'  => 'phone',
					),
					array(
						'title' => __( 'Zorgvuldige uitvoering', 'hds' ),
						'desc'  => __( 'Wij voeren de afgesproken werkzaamheden zorgvuldig en consequent uit.', 'hds' ),
						'icon'  => 'check',
					),
					array(
						'title' => __( 'Betrouwbare samenwerking', 'hds' ),
						'desc'  => __( 'Wij komen onze afspraken na en blijven openstaan voor uw feedback.', 'hds' ),
						'icon'  => 'shield',
					),
				);

				foreach ( $verwachtingen as $verwachting ) :
					echo hds_usp_card( $verwachting['title'], $verwachting['desc'], hds_svg_icon( $verwachting['icon'], 22 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				endforeach;
				?>
			</div>
<p class="kwaliteit-verwachtingen__link">
			<a href="<?php echo esc_url( home_url( '/referenties/' ) ); ?>"><?php esc_html_e( 'Bekijk wat onze klanten over ons zeggen', 'hds' ); ?></a>
		</p>
		</div>
	</section>

	<section class="hds-faq-section" aria-labelledby="kwaliteit-faq-heading">
		<div class="container">
			<header class="hds-faq-header">
				<h2 id="kwaliteit-faq-heading"><?php echo esc_html( hds_about_content( 'quality_faq_heading' ) ); ?></h2>
				<p class="hds-faq-header__intro"><?php echo esc_html( hds_about_content( 'quality_faq_intro' ) ); ?></p>
			</header>
			<div class="hds-faq-list">
				<?php
				$faq_items = array_map( static function ( $item ) {
					return [ 'q' => $item['title'], 'a' => $item['description'] ];
				}, hds_about_content_pairs( 'quality_faq' ) );

				foreach ( $faq_items as $faq_item ) :
					?>
					<details class="hds-faq-item">
						<summary class="hds-faq-item__question"><?php echo esc_html( $faq_item['q'] ); ?></summary>
						<div class="hds-faq-item__answer">
							<p><?php echo esc_html( $faq_item['a'] ); ?></p>
						</div>
					</details>
					<?php
				endforeach;
				?>
			</div>
		</div>
	</section>

	<?php
	echo hds_cta_section( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		hds_about_content( 'quality_cta_heading' ),
		hds_about_content( 'quality_cta_text' ),
		__( 'Offerte aanvragen', 'hds' ),
		home_url( '/offerte-aanvragen/' )
	);
	?>
</main>

<?php
get_footer();