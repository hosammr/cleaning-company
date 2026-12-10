<?php
/**
 * HDS About and Quality page content controls.
 * Section order, markup, and visual design remain fixed in templates.
 *
 * @package HDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the editable fields for the About and Quality pages.
 *
 * @return array<string, array<string, string>> Field definitions.
 */
function hds_about_content_fields(): array {
	return [
		'over_mission_heading'           => [
			'label'   => 'Over HDS - missiekop',
			'default' => 'Onze missie',
			'type'    => 'text',
		],
		'over_mission'                   => [
			'label'   => 'Over HDS - missie (één alinea per regel)',
			'default' => 'Wij geloven dat een schone werkomgeving de basis is voor productiviteit, gezondheid en een goede eerste indruk. Hamdoun Schoonmaak is ongeveer twee jaar actief en levert hoogwaardige schoonmaakdiensten aan bedrijven in de provincie Groningen.',
			'type'    => 'lines',
		],
		'over_values_heading'            => [
			'label'   => 'Over HDS - kernwaardenkop',
			'default' => 'Onze kernwaarden',
			'type'    => 'text',
		],
		'over_values'                    => [
			'label'   => 'Over HDS - kernwaarden (titel || beschrijving per regel)',
			'default' => "Betrouwbaarheid || Afspraak is afspraak. U kunt op ons rekenen, elke dag weer.\nKwaliteit || Wij leveren consequent hoge kwaliteit met oog voor detail.\nFlexibiliteit || Wij stemmen onze werkzaamheden af op uw planning en bedrijfsprocessen.\nDuurzaamheid || Milieubewust werken met professionele producten en methoden.",
			'type'    => 'pairs',
		],
		'over_why_heading'               => [
			'label'   => 'Over HDS - waaromkop',
			'default' => 'Waarom bedrijven kiezen voor Hamdoun Schoonmaak',
			'type'    => 'text',
		],
		'over_why'                       => [
			'label'   => 'Over HDS - voordelen (titel || beschrijving per regel)',
			'default' => "Jong en groeiend bedrijf || Hamdoun Schoonmaak is ongeveer twee jaar actief en blijft zich ontwikkelen en uitbreiden.\nRegionale partner || Wij kennen de provincie Groningen als geen ander.\nPersoonlijk contact || Geen callcenter, maar een vaste contactpersoon die u kent.\nVolledig verzekerd || U zit nooit met risico's. Onze diensten zijn volledig verzekerd.",
			'type'    => 'pairs',
		],
		'quality_hero_subtitle'          => [
			'label'   => 'Kwaliteit - Hero ondertitel',
			'default' => 'Zorgvuldig werken, duidelijke afspraken en aandacht voor veiligheid.',
			'type'    => 'textarea',
		],
		'quality_about_heading'          => [
			'label'   => 'Kwaliteit - introductiekop',
			'default' => 'Kwaliteit begint met duidelijke afspraken',
			'type'    => 'text',
		],
		'quality_about_text'             => [
			'label'   => 'Kwaliteit - introductietekst',
			'default' => 'Kwaliteit begint met goed luisteren. Wij nemen de tijd om uw wensen te begrijpen, maken duidelijke afspraken en voeren het werk vervolgens zorgvuldig uit. Zo weet u wat u van ons kunt verwachten.',
			'type'    => 'textarea',
		],
		'quality_principles_heading'     => [
			'label'   => 'Kwaliteit - principeskop',
			'default' => 'Onze kwaliteitsprincipes',
			'type'    => 'text',
		],
		'quality_principles'             => [
			'label'   => 'Kwaliteit - principes (titel || beschrijving per regel)',
			'default' => "Zorgvuldigheid || Wij werken nauwkeurig en met oog voor detail, zodat het resultaat er verzorgd uitziet.\nDuidelijke afspraken || Vooraf spreken wij helder af wat wij doen, wanneer en hoe. Geen verrassingen achteraf.\nVaste werkwijze || Wij werken volgens een vaste, betrouwbare aanpak die wij per locatie afstemmen.\nAandacht voor veiligheid || Wij houden rekening met uw werkomgeving, de mensen om ons heen en onze eigen medewerkers.",
			'type'    => 'pairs',
		],
		'quality_safety_heading'         => [
			'label'   => 'Kwaliteit - veilig werken kop',
			'default' => 'Veilig werken',
			'type'    => 'text',
		],
		'quality_safety_text'            => [
			'label'   => 'Kwaliteit - veilig werken tekst',
			'default' => 'Veiligheid is onderdeel van onze werkwijze. Wij letten op uw werkomgeving, de materialen die wij gebruiken en de mensen om ons heen. Onze medewerkers zijn in vaste dienst en kennen de locatie. Tijdens de werkzaamheden houden wij rekening met uw bedrijfsprocessen en openingstijden.',
			'type'    => 'textarea',
		],
		'quality_safety_list'            => [
			'label'   => 'Kwaliteit - veiligheidskenmerken (één per regel)',
			'default' => "Vast opgeleid personeel\nEén vast aanspreekpunt\nWerkzaamheden buiten kantooruren mogelijk",
			'type'    => 'lines',
		],
		'quality_safety_button'          => [
			'label'   => 'Kwaliteit - veiligheidsknop',
			'default' => 'Bespreek uw wensen',
			'type'    => 'text',
		],
		'quality_process_heading'        => [
			'label'   => 'Kwaliteit - proceskop',
			'default' => 'Onze kwaliteitsaanpak',
			'type'    => 'text',
		],
		'quality_process'                => [
			'label'   => 'Kwaliteit - processtappen (titel || beschrijving per regel)',
			'default' => "Bespreken || Wij bespreken uw wensen en de werkzaamheden.\nAfspraken maken || Wij maken duidelijke afspraken over de uitvoering.\nZorgvuldig uitvoeren || Wij voeren de werkzaamheden zorgvuldig uit volgens afspraak.\nEvalueren || Wij blijven openstaan voor feedback en eventuele verbeteringen.",
			'type'    => 'pairs',
		],
		'quality_sustainability_heading' => [
			'label'   => 'Kwaliteit - duurzaamheidkop',
			'default' => 'Duurzaamheid',
			'type'    => 'text',
		],
		'quality_sustainability_text'    => [
			'label'   => 'Kwaliteit - duurzaamheidstekst',
			'default' => 'Milieubewust werken met professionele producten en methoden. Waar mogelijk werken wij bewust met professionele en milieubewuste schoonmaakmiddelen.',
			'type'    => 'textarea',
		],
		'quality_expect_heading'         => [
			'label'   => 'Kwaliteit - verwachtingenkop',
			'default' => 'Wat mag u van ons verwachten?',
			'type'    => 'text',
		],
		'quality_expectations'           => [
			'label'   => 'Kwaliteit - verwachtingen (titel || beschrijving per regel)',
			'default' => "Duidelijke communicatie || U heeft één vast aanspreekpunt dat helder communiceert en met u meedenkt.\nZorgvuldige uitvoering || Wij voeren de afgesproken werkzaamheden zorgvuldig en consequent uit.\nBetrouwbare samenwerking || Wij komen onze afspraken na en blijven openstaan voor uw feedback.",
			'type'    => 'pairs',
		],
		'quality_faq_heading'            => [
			'label'   => 'Kwaliteit - FAQ kop',
			'default' => 'Veelgestelde vragen',
			'type'    => 'text',
		],
		'quality_faq_intro'              => [
			'label'   => 'Kwaliteit - FAQ introductie',
			'default' => 'Antwoorden op veelgestelde vragen over onze werkwijze en afspraken.',
			'type'    => 'textarea',
		],
		'quality_faq'                    => [
			'label'   => 'Kwaliteit - FAQ (vraag || antwoord per regel)',
			'default' => "Hoe gaat Hamdoun Schoonmaak te werk? || Wij bespreken eerst uw wensen en de werkzaamheden. Daarna maken wij duidelijke afspraken over de uitvoering en stemmen wij de werkwijze af op uw locatie.\nKunnen wij vooraf onze wensen bespreken? || Ja. U heeft één vast aanspreekpunt dat de tijd neemt om uw wensen en de mogelijkheden te bespreken.\nHoe houden jullie rekening met veiligheid? || Wij houden rekening met uw werkomgeving, de gebruikte materialen en de mensen om ons heen. Onze medewerkers zijn in vaste dienst en kennen de locatie.\nHoe gaan jullie om met feedback op het werk? || Wij blijven openstaan voor feedback en gebruiken uw opmerkingen om de werkzaamheden waar mogelijk te verbeteren.\nKunnen jullie buiten kantooruren werken? || Ja. Wij kunnen werkzaamheden uitvoeren buiten uw openingstijden, zodat u er geen hinder van ondervindt.\nKan ik vrijblijvend een offerte aanvragen? || Ja. Wij maken graag een offerte op maat, zonder verplichtingen. Bespreek uw wensen met ons, dan denken wij graag mee.",
			'type'    => 'pairs',
		],
		'quality_cta_heading'            => [
			'label'   => 'Kwaliteit - CTA kop',
			'default' => 'Samen werken aan een schoon en verzorgd resultaat',
			'type'    => 'text',
		],
		'quality_cta_text'               => [
			'label'   => 'Kwaliteit - CTA tekst',
			'default' => 'Vraag vrijblijvend een offerte aan en bespreek uw wensen met een vast aanspreekpunt.',
			'type'    => 'textarea',
		],
	];
}

/**
 * Get a saved About or Quality page value.
 *
 * @param string $key Content field key.
 * @return string Field value.
 */
function hds_about_content( string $key ): string {
	$fields = hds_about_content_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return ''; }
	$values = get_option( 'hds_about_content', [] );
	$value  = is_array( $values ) && isset( $values[ $key ] ) ? $values[ $key ] : $fields[ $key ]['default'];
	return is_string( $value ) ? $value : $fields[ $key ]['default'];
}

/**
 * Get non-empty lines from an About or Quality page field.
 *
 * @param string $key Content field key.
 * @return array<int, string> Content lines.
 */
function hds_about_content_lines( string $key ): array {
	return array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\r\n|\r|\n/', hds_about_content( $key ) ) ),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);
}

/**
 * Parse paired title and description values.
 *
 * @param string $key Content field key.
 * @return array<int, array{title: string, description: string}> Parsed items.
 */
function hds_about_content_pairs( string $key ): array {
	$items = [];
	foreach ( hds_about_content_lines( $key ) as $line ) {
		$parts = explode( '||', $line, 2 );
		if ( 2 === count( $parts ) && trim( $parts[0] ) !== '' && trim( $parts[1] ) !== '' ) {
			$items[] = [
				'title'       => trim( $parts[0] ),
				'description' => trim( $parts[1] ),
			];
		}
	}
	return $items;
}

/**
 * Register the About and Quality content management screen.
 *
 * @return void
 */
function hds_about_content_register_menu(): void {
	add_submenu_page( 'hds-content-manager', __( 'Over HDS en Kwaliteit', 'hds' ), __( 'Over HDS & Kwaliteit', 'hds' ), 'edit_hds_content', 'hds-content-about', 'hds_about_content_render_page' );
}
add_action( 'admin_menu', 'hds_about_content_register_menu' );

/**
 * Validate and save About and Quality page content.
 *
 * @return void
 */
function hds_about_content_save(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toestemming om deze inhoud te wijzigen.', 'hds' ) );
	}

	if ( ! isset( $_POST['hds_about_content_nonce'] ) ) {
		return;
	}

	check_admin_referer( 'hds_save_about_content', 'hds_about_content_nonce' );

	if ( ! isset( $_POST['hds_about_content_action'] ) || 'save_about_content' !== sanitize_key( wp_unslash( $_POST['hds_about_content_action'] ) ) ) {
		return;
	}
	$values = [];
	foreach ( hds_about_content_fields() as $key => $field ) {
		if ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) {
			$values[ $key ] = 'text' === $field['type']
				? sanitize_text_field( wp_unslash( $_POST[ $key ] ) )
				: sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
		} else {
			$values[ $key ] = '';
		}
	}
	update_option( 'hds_about_content', $values, false );
	wp_safe_redirect(
		add_query_arg(
			[
				'page'    => 'hds-content-about',
				'updated' => '1',
			],
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'hds_about_content_save' );

/**
 * Render the About and Quality content management screen.
 *
 * @return void
 */
function hds_about_content_render_page(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toegang tot deze pagina.', 'hds' ) ); }
	$fields = hds_about_content_fields();
	$groups = [
		'Over HDS'               => [ 'over_mission_heading', 'over_mission', 'over_values_heading', 'over_values', 'over_why_heading', 'over_why' ],
		'Kwaliteit & Veiligheid' => [ 'quality_hero_subtitle', 'quality_about_heading', 'quality_about_text', 'quality_principles_heading', 'quality_principles', 'quality_safety_heading', 'quality_safety_text', 'quality_safety_list', 'quality_safety_button', 'quality_process_heading', 'quality_process', 'quality_sustainability_heading', 'quality_sustainability_text', 'quality_expect_heading', 'quality_expectations', 'quality_faq_heading', 'quality_faq_intro', 'quality_faq', 'quality_cta_heading', 'quality_cta_text' ],
	];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Over HDS en Kwaliteit & Veiligheid beheren', 'hds' ); ?></h1>
		<p><?php esc_html_e( 'Wijzig teksten en lijsten. De volgorde en vormgeving van de paginaonderdelen blijven vast. Gebruik één regel per item en titel || beschrijving voor kaarten, stappen en vragen.', 'hds' ); ?></p>
		<?php
		if ( '1' === filter_input( INPUT_GET, 'updated', FILTER_SANITIZE_NUMBER_INT ) ) :
			?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Inhoud is opgeslagen.', 'hds' ); ?></p></div><?php endif; ?>
		<form method="post" action="">
			<?php wp_nonce_field( 'hds_save_about_content', 'hds_about_content_nonce' ); ?>
			<input type="hidden" name="hds_about_content_action" value="save_about_content">
			<?php foreach ( $groups as $heading => $keys ) : ?>
				<h2><?php echo esc_html( $heading ); ?></h2>
				<table class="form-table" role="presentation"><tbody>
					<?php
					foreach ( $keys as $key ) :
						$field = $fields[ $key ];
						$value = hds_about_content( $key );
						?>
						<tr><th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th><td>
							<?php if ( 'text' === $field['type'] ) : ?>
								<input class="large-text" type="text" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>">
							<?php else : ?>
								<textarea class="large-text" rows="<?php echo 'textarea' === $field['type'] ? 3 : 7; ?>" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( $value ); ?></textarea>
								<p class="description"><?php esc_html_e( 'Gebruik één regel per item. Voor kaarten, stappen en FAQ: titel || beschrijving.', 'hds' ); ?></p>
							<?php endif; ?>
						</td></tr>
					<?php endforeach; ?>
				</tbody></table>
			<?php endforeach; ?>
			<?php submit_button( __( 'Inhoud opslaan', 'hds' ) ); ?>
		</form>
	</div>
	<?php
}
