<?php
/**
 * Homepage content controls for HDS Content Manager.
 * Fixed section order and layout remain in the theme.
 *
 * @package HDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the editable homepage field definitions.
 *
 * @return array<string, array<string, string>> Field definitions.
 */
function hds_home_content_fields(): array {
	return [
		'trust_items'            => [
			'label'   => __( 'Vertrouwenspunten (één per regel)', 'hds' ),
			'default' => "Vast opgeleid personeel\nBetrouwbaar en flexibel\nEén vast aanspreekpunt\nActief in de provincie Groningen",
			'type'    => 'lines',
		],
		'services_eyebrow'       => [
			'label'   => __( 'Diensten - label', 'hds' ),
			'default' => 'Onze diensten',
			'type'    => 'text',
		],
		'services_title'         => [
			'label'   => __( 'Diensten - koptekst', 'hds' ),
			'default' => 'Professionele oplossingen voor elke ruimte',
			'type'    => 'text',
		],
		'services_subtitle'      => [
			'label'   => __( 'Diensten - beschrijving', 'hds' ),
			'default' => 'Professionele schoonmaak- en onderhoudsdiensten voor uw bedrijf.',
			'type'    => 'textarea',
		],
		'services_link_text'     => [
			'label'   => __( 'Diensten - linktekst', 'hds' ),
			'default' => 'Alle diensten bekijken',
			'type'    => 'text',
		],
		'why_eyebrow'            => [
			'label'   => __( 'Waarom HDS - label', 'hds' ),
			'default' => 'Waarom Hamdoun Schoonmaak',
			'type'    => 'text',
		],
		'why_title'              => [
			'label'   => __( 'Waarom HDS - koptekst', 'hds' ),
			'default' => 'Uw betrouwbare schoonmaakpartner in Groningen',
			'type'    => 'text',
		],
		'why_text'               => [
			'label'   => __( 'Waarom HDS - tekst', 'hds' ),
			'default' => 'Daarom kiezen bedrijven in de provincie Groningen voor Hamdoun Schoonmaak als vaste schoonmaakpartner.',
			'type'    => 'textarea',
		],
		'why_benefits'           => [
			'label'   => __( 'Waarom HDS - voordelen (één per regel)', 'hds' ),
			'default' => "Vakbekwaam en ervaren team\nPersoonlijk contact en korte lijnen\nFlexibele inzet voor uw situatie\nProfessionele en verzorgde uitvoering\nDuurzame dienstverlening",
			'type'    => 'lines',
		],
		'why_link_text'          => [
			'label'   => __( 'Waarom HDS - linktekst', 'hds' ),
			'default' => 'Meer over Hamdoun',
			'type'    => 'text',
		],
		'video_eyebrow'          => [
			'label'   => __( 'Video - label', 'hds' ),
			'default' => 'Onze identiteit',
			'type'    => 'text',
		],
		'video_title'            => [
			'label'   => __( 'Video - koptekst', 'hds' ),
			'default' => 'Vakmanschap begint met aandacht voor detail',
			'type'    => 'text',
		],
		'video_text'             => [
			'label'   => __( 'Video - tekst', 'hds' ),
			'default' => 'Bij Hamdoun staat kwaliteit centraal. Van het kleinste detail tot onze professionele uitstraling.',
			'type'    => 'textarea',
		],
		'quality_title'          => [
			'label'   => __( 'Kwaliteit - koptekst', 'hds' ),
			'default' => 'Kwaliteit die u kunt vertrouwen',
			'type'    => 'text',
		],
		'quality_subtitle'       => [
			'label'   => __( 'Kwaliteit - beschrijving', 'hds' ),
			'default' => 'Kwaliteit en veiligheid staan centraal in onze werkwijze. Ons team is vakbekwaam en opgeleid en werkt volgens een duidelijke aanpak.',
			'type'    => 'textarea',
		],
		'quality_cards'          => [
			'label'   => __( 'Kwaliteit - kaarten (titel || beschrijving per regel)', 'hds' ),
			'default' => "Kwaliteit en controle || Wij controleren onze werkzaamheden en leveren werk van een constant niveau.\nVeilig werken || Wij werken veilig en volgens de geldende veiligheidsnormen.\nVakbekwaam en opgeleid || Ons team wordt opgeleid en bijgeschoold om vakbekwaam te blijven.\nDuidelijke werkwijze || U weet precies wat u van ons kunt verwachten; wij leggen afspraken helder vast.",
			'type'    => 'pairs',
		],
		'quality_link_text'      => [
			'label'   => __( 'Kwaliteit - linktekst', 'hds' ),
			'default' => 'Meer over kwaliteit & veiligheid',
			'type'    => 'text',
		],
		'gallery_eyebrow'        => [
			'label'   => __( 'Diensten-slider - label', 'hds' ),
			'default' => 'Onze diensten',
			'type'    => 'text',
		],
		'gallery_title'          => [
			'label'   => __( 'Diensten-slider - koptekst', 'hds' ),
			'default' => 'Onze schoonmaakdiensten in beeld',
			'type'    => 'text',
		],
		'testimonials_title'     => [
			'label'   => __( 'Referenties - koptekst', 'hds' ),
			'default' => 'Wat onze klanten zeggen',
			'type'    => 'text',
		],
		'testimonials_link_text' => [
			'label'   => __( 'Referenties - linktekst', 'hds' ),
			'default' => 'Bekijk alle referenties',
			'type'    => 'text',
		],
		'cta_eyebrow'            => [
			'label'   => __( 'Offertebanner - label', 'hds' ),
			'default' => 'Vrijblijvende offerte',
			'type'    => 'text',
		],
		'cta_title'              => [
			'label'   => __( 'Offertebanner - koptekst', 'hds' ),
			'default' => 'Wilt u een vrijblijvende offerte?',
			'type'    => 'text',
		],
		'cta_text'               => [
			'label'   => __( 'Offertebanner - tekst', 'hds' ),
			'default' => 'Wij denken graag met u mee over de beste oplossing voor uw situatie.',
			'type'    => 'textarea',
		],
		'cta_button_text'        => [
			'label'   => __( 'Offertebanner - knoptekst', 'hds' ),
			'default' => 'Offerte aanvragen',
			'type'    => 'text',
		],
		'cta_trust'              => [
			'label'   => __( 'Offertebanner - zekerheden (één per regel)', 'hds' ),
			'default' => "Geen verplichtingen\nReactie binnen één werkdag\nOfferte op maat",
			'type'    => 'lines',
		],
		'cta_secondary_text'     => [
			'label'   => __( 'Offertebanner - tweede knop', 'hds' ),
			'default' => 'Contact met ons opnemen',
			'type'    => 'text',
		],
		'news_title'             => [
			'label'   => __( 'Nieuws - koptekst', 'hds' ),
			'default' => 'Laatste nieuws',
			'type'    => 'text',
		],
		'news_subtitle'          => [
			'label'   => __( 'Nieuws - beschrijving', 'hds' ),
			'default' => 'Tips, nieuws en updates van Hamdoun Schoonmaak.',
			'type'    => 'textarea',
		],
	];
}

/**
 * Get a saved homepage content value.
 *
 * @param string $key Content field key.
 * @return string Field value.
 */
function hds_home_content( string $key ): string {
	$fields = hds_home_content_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return ''; }
	$values = get_option( 'hds_home_content', [] );
	$value  = is_array( $values ) && isset( $values[ $key ] ) ? $values[ $key ] : $fields[ $key ]['default'];
	return is_string( $value ) ? $value : $fields[ $key ]['default'];
}

/**
 * Get non-empty lines from a homepage content field.
 *
 * @param string $key Content field key.
 * @return array<int, string> Content lines.
 */
function hds_home_content_lines( string $key ): array {
	return array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\r\n|\r|\n/', hds_home_content( $key ) ) ),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);
}

/**
 * Parse paired title and description values for the homepage.
 *
 * @param string $key Content field key.
 * @return array<int, array{title: string, desc: string}> Parsed items.
 */
function hds_home_content_pairs( string $key ): array {
	$items = [];
	foreach ( preg_split( '/\r\n|\r|\n/', hds_home_content( $key ) ) as $line ) {
		$parts = explode( '||', $line, 2 );
		if ( 2 === count( $parts ) && trim( $parts[0] ) !== '' && trim( $parts[1] ) !== '' ) {
			$items[] = [
				'title' => trim( $parts[0] ),
				'desc'  => trim( $parts[1] ),
			];
		}
	}
	return $items;
}

/**
 * Register the homepage content management screen.
 *
 * @return void
 */
function hds_home_content_register_menu(): void {
	add_submenu_page( 'hds-content-manager', __( 'Homepage beheren', 'hds' ), __( 'Homepage', 'hds' ), 'edit_hds_content', 'hds-content-home', 'hds_home_content_render_page' );
}
add_action( 'admin_menu', 'hds_home_content_register_menu' );

/**
 * Validate and save homepage content.
 *
 * @return void
 */
function hds_home_content_save(): void {
	if ( ! isset( $_POST['hds_home_content_nonce'] ) ) {
		return;
	}

	check_admin_referer( 'hds_save_home_content', 'hds_home_content_nonce' );

	if ( ! isset( $_POST['hds_home_content_action'] ) || 'save_home_content' !== sanitize_key( wp_unslash( $_POST['hds_home_content_action'] ) ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toestemming om de homepage te wijzigen.', 'hds' ) );
	}
	$values = [];
	foreach ( hds_home_content_fields() as $key => $field ) {
		if ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) {
			$values[ $key ] = 'text' === $field['type']
				? sanitize_text_field( wp_unslash( $_POST[ $key ] ) )
				: sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
		} else {
			$values[ $key ] = '';
		}
	}
	update_option( 'hds_home_content', $values, false );
	wp_safe_redirect(
		add_query_arg(
			[
				'page'    => 'hds-content-home',
				'updated' => '1',
			],
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'hds_home_content_save' );

/**
 * Render the homepage content management screen.
 *
 * @return void
 */
function hds_home_content_render_page(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toegang tot deze pagina.', 'hds' ) ); }
	$fields = hds_home_content_fields();
	$groups = [
		'Vertrouwenspunten en diensten'  => [ 'trust_items', 'services_eyebrow', 'services_title', 'services_subtitle', 'services_link_text' ],
		'Waarom Hamdoun'                 => [ 'why_eyebrow', 'why_title', 'why_text', 'why_benefits', 'why_link_text' ],
		'Video en identiteit'            => [ 'video_eyebrow', 'video_title', 'video_text' ],
		'Kwaliteit en veiligheid'        => [ 'quality_title', 'quality_subtitle', 'quality_cards', 'quality_link_text' ],
		'Diensten-slider en referenties' => [ 'gallery_eyebrow', 'gallery_title', 'testimonials_title', 'testimonials_link_text' ],
		'Offertebanner en nieuws'        => [ 'cta_eyebrow', 'cta_title', 'cta_text', 'cta_button_text', 'cta_trust', 'cta_secondary_text', 'news_title', 'news_subtitle' ],
	];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Homepage beheren', 'hds' ); ?></h1>
		<p><?php esc_html_e( 'De vaste volgorde en vormgeving blijven behouden. Wijzig hier de teksten. Eén regel staat voor één item; verplaats regels om de volgorde te wijzigen.', 'hds' ); ?></p>
		<?php if ( '1' === filter_input( INPUT_GET, 'updated', FILTER_SANITIZE_NUMBER_INT ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Homepage-inhoud is opgeslagen.', 'hds' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="">
			<?php wp_nonce_field( 'hds_save_home_content', 'hds_home_content_nonce' ); ?>
			<input type="hidden" name="hds_home_content_action" value="save_home_content">
			<?php foreach ( $groups as $heading => $keys ) : ?>
				<h2><?php echo esc_html( $heading ); ?></h2>
				<table class="form-table" role="presentation"><tbody>
					<?php
					foreach ( $keys as $key ) :
						$field = $fields[ $key ];
						$value = hds_home_content( $key );
						?>
						<tr><th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th><td>
							<?php if ( 'text' === $field['type'] ) : ?>
								<input class="large-text" type="text" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
							<?php else : ?>
								<textarea class="large-text" rows="<?php echo 'textarea' === $field['type'] ? 3 : 6; ?>" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
								<?php
								if ( 'lines' === $field['type'] ) :
									?>
									<p class="description"><?php esc_html_e( 'Eén item per regel. De volgorde op de website volgt de volgorde hier.', 'hds' ); ?></p><?php endif; ?>
								<?php
								if ( 'pairs' === $field['type'] ) :
									?>
									<p class="description"><?php esc_html_e( 'Eén kaart per regel in het formaat titel || beschrijving.', 'hds' ); ?></p><?php endif; ?>
							<?php endif; ?>
						</td></tr>
					<?php endforeach; ?>
				</tbody></table>
			<?php endforeach; ?>
			<?php submit_button( __( 'Homepage opslaan', 'hds' ) ); ?>
		</form>
	</div>
	<?php
}
