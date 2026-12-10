<?php
/**
 * HDS Contact page content fields.
 *
 * @package HDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the editable contact page field definitions.
 *
 * @return array<string, array<string, string>> Field definitions.
 */
function hds_contact_content_fields(): array {
	return [
		'contact_info_heading'    => [
			'label'   => 'Contactgegevens',
			'default' => 'Contactgegevens',
			'type'    => 'text',
		],
		'contact_phone_heading'   => [
			'label'   => 'Telefoonkaart',
			'default' => 'Telefoon',
			'type'    => 'text',
		],
		'contact_mobile_label'    => [
			'label'   => 'Mobiel',
			'default' => 'Mobiel',
			'type'    => 'text',
		],
		'contact_landline_label'  => [
			'label'   => 'Vaste lijn',
			'default' => 'Vaste lijn',
			'type'    => 'text',
		],
		'contact_email_heading'   => [
			'label'   => 'E-mailadres kaart',
			'default' => 'E-mailadres',
			'type'    => 'text',
		],
		'contact_social_heading'  => [
			'label'   => 'Social media kop',
			'default' => 'Volg Hamdoun Schoonmaak',
			'type'    => 'text',
		],
		'contact_address_heading' => [
			'label'   => 'Adres kaart',
			'default' => 'Adres',
			'type'    => 'text',
		],
		'contact_hours_heading'   => [
			'label'   => 'Bereikbaarheid kop',
			'default' => 'Telefonische bereikbaarheid',
			'type'    => 'text',
		],
		'contact_form_heading'    => [
			'label'   => 'Formulier kop',
			'default' => 'Stuur ons een bericht',
			'type'    => 'text',
		],
		'contact_form_intro'      => [
			'label'   => 'Formulier introductie',
			'default' => 'Vul het formulier in en wij nemen zo snel mogelijk contact met u op. Velden met een * zijn verplicht.',
			'type'    => 'textarea',
		],
		'contact_direct_heading'  => [
			'label'   => 'Direct contact kop',
			'default' => 'Direct contact',
			'type'    => 'text',
		],
		'contact_direct_text'     => [
			'label'   => 'Direct contact tekst',
			'default' => 'Heeft u een vraag of wilt u direct een afspraak maken?',
			'type'    => 'textarea',
		],
		'contact_area_heading'    => [
			'label'   => 'Werkgebied kop',
			'default' => 'Werkgebied',
			'type'    => 'text',
		],
		'contact_area_text'       => [
			'label'   => 'Werkgebied tekst',
			'default' => 'Wij zijn werkzaam in de hele provincie Groningen. Ons team staat voor u klaar. Ook voor spoedklussen of grote projecten kunt u contact met ons opnemen.',
			'type'    => 'textarea',
		],
		'contact_cta_heading'     => [
			'label'   => 'CTA kop',
			'default' => 'Klaar om samen te werken?',
			'type'    => 'text',
		],
		'contact_cta_text'        => [
			'label'   => 'CTA tekst',
			'default' => 'Vraag vandaag nog een vrijblijvende offerte aan.',
			'type'    => 'textarea',
		],
		'contact_cta_button'      => [
			'label'   => 'CTA knop',
			'default' => 'Offerte aanvragen',
			'type'    => 'text',
		],
	];
}

/**
 * Get a saved contact page content value.
 *
 * @param string $key Content field key.
 * @return string Field value.
 */
function hds_contact_content( string $key ): string {
	$fields = hds_contact_content_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return '';
	}
	$value = get_theme_mod( 'hds_' . $key, '' );
	return '' !== trim( (string) $value ) ? (string) $value : $fields[ $key ]['default'];
}

/**
 * Validate and save contact page content.
 *
 * @return void
 */
function hds_contact_content_save(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toestemming om deze inhoud te wijzigen.', 'hds' ) );
	}

	if ( ! isset( $_POST['hds_contact_content_nonce'] ) ) {
		return;
	}

	check_admin_referer( 'hds_contact_content_save', 'hds_contact_content_nonce' );

	if ( ! isset( $_POST['hds_contact_content_action'] ) || 'save' !== sanitize_key( wp_unslash( $_POST['hds_contact_content_action'] ) ) ) {
		return;
	}
	foreach ( hds_contact_content_fields() as $key => $field ) {
		if ( isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ) {
			$value = 'textarea' === $field['type']
				? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) )
				: sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
		} else {
			$value = '';
		}
		set_theme_mod( 'hds_' . $key, $value );
	}
	wp_safe_redirect(
		add_query_arg(
			[
				'page'    => 'hds-contact-content',
				'updated' => '1',
			],
			admin_url( 'admin.php' )
		)
	);
	exit;
}
add_action( 'admin_init', 'hds_contact_content_save' );

/**
 * Register the contact page content management screen.
 *
 * @return void
 */
function hds_contact_content_menu(): void {
	add_submenu_page( 'hds-content-manager', __( 'Contactpagina', 'hds' ), __( 'Contactpagina', 'hds' ), 'edit_hds_content', 'hds-contact-content', 'hds_contact_content_render' );
}
add_action( 'admin_menu', 'hds_contact_content_menu', 20 );

/**
 * Render the contact page content management screen.
 *
 * @return void
 */
function hds_contact_content_render(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toegang tot deze pagina.', 'hds' ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Contactpagina', 'hds' ); ?></h1>
		<p><?php esc_html_e( 'Wijzig de teksten van de contactpagina. Telefoonnummers, e-mailadres en sociale links worden beheerd bij Bedrijfsgegevens. De werking van het formulier blijft ongewijzigd.', 'hds' ); ?></p>
		<?php if ( '1' === filter_input( INPUT_GET, 'updated', FILTER_SANITIZE_NUMBER_INT ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Contactpagina is opgeslagen.', 'hds' ); ?></p></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'hds_contact_content_save', 'hds_contact_content_nonce' ); ?>
			<input type="hidden" name="hds_contact_content_action" value="save">
			<table class="form-table" role="presentation"><tbody>
			<?php
			foreach ( hds_contact_content_fields() as $key => $field ) :
				$value = get_theme_mod( 'hds_' . $key, $field['default'] );
				?>
				<tr><th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th><td>
				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea class="large-text" rows="4" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"><?php echo esc_textarea( (string) $value ); ?></textarea>
				<?php else : ?>
					<input class="regular-text" type="text" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( (string) $value ); ?>">
				<?php endif; ?>
				</td></tr>
			<?php endforeach; ?>
			</tbody></table>
			<?php submit_button( __( 'Contactpagina opslaan', 'hds' ) ); ?>
		</form>
	</div>
	<?php
}
