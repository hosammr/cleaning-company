<?php
/**
 * HDS Service Content Manager.
 *
 * Stores editor overrides separately from the theme's approved defaults.
 * Existing service copy remains the fallback until an Editor changes it.
 *
 * @package HDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parse a newline-separated list into sanitized non-empty strings.
 *
 * @param string $raw Raw textarea value.
 * @return string[]
 */
function hds_content_manager_parse_lines( string $raw ): array {
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	$items = [];

	foreach ( $lines as $line ) {
		$value = sanitize_text_field( trim( $line ) );
		if ( '' !== $value ) {
			$items[] = $value;
		}
	}

	return $items;
}

/**
 * Parse FAQ rows formatted as question || answer.
 *
 * @param string $raw Raw textarea value.
 * @return array<int, array{q:string,a:string}>
 */
function hds_content_manager_parse_faq( string $raw ): array {
	$items = [];
	$lines = preg_split( '/\r\n|\r|\n/', $raw );

	foreach ( $lines as $line ) {
		$parts = explode( '||', $line, 2 );
		if ( 2 !== count( $parts ) ) {
			continue;
		}

		$question = sanitize_text_field( trim( $parts[0] ) );
		$answer   = sanitize_textarea_field( trim( $parts[1] ) );

		if ( '' !== $question && '' !== $answer ) {
			$items[] = [
				'q'          => $question,
				'a'          => $answer,
			];
		}
	}

	return $items;
}

/**
 * Convert a list to newline-separated editor text.
 *
 * @param array $items List values.
 * @return string
 */
function hds_content_manager_lines_value( array $items ): string {
	return implode( "\n", array_map( 'strval', $items ) );
}

/**
 * Convert FAQ rows to editable text.
 *
 * @param array $items FAQ rows.
 * @return string
 */
function hds_content_manager_faq_value( array $items ): string {
	$lines = [];
	foreach ( $items as $item ) {
		if ( isset( $item['q'], $item['a'] ) ) {
			$lines[] = $item['q'] . ' || ' . $item['a'];
		}
	}
	return implode( "\n", $lines );
}

/**
 * Register the Services submenu.
 *
 * @return void
 */
function hds_content_manager_register_services_menu(): void {
	add_submenu_page(
		'hds-content-manager',
		__( 'Diensten beheren', 'hds' ),
		__( 'Diensten', 'hds' ),
		'edit_hds_content',
		'hds-content-services',
		'hds_content_manager_render_services_page'
	);
}
add_action( 'admin_menu', 'hds_content_manager_register_services_menu' );

/**
 * Save service editor overrides.
 *
 * @return void
 */
function hds_content_manager_save_service(): void {
	if ( ! isset( $_POST['hds_content_manager_action'] ) || 'save_service' !== sanitize_key( wp_unslash( $_POST['hds_content_manager_action'] ) ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toestemming om deze dienst te wijzigen.', 'hds' ) );
	}

	check_admin_referer( 'hds_save_service', 'hds_service_nonce' );

	$slug     = isset( $_POST['service_slug'] ) ? sanitize_title( wp_unslash( $_POST['service_slug'] ) ) : '';
	$services = hds_get_services();

	if ( ! isset( $services[ $slug ] ) ) {
		wp_die( esc_html__( 'De geselecteerde dienst bestaat niet.', 'hds' ) );
	}

	$base      = $services[ $slug ];
	$overrides = get_option( 'hds_service_content_overrides', [] );
	if ( ! is_array( $overrides ) ) {
		$overrides = [];
	}

	$overrides[ $slug ] = [
		'title'           => isset( $_POST['service_title'] ) ? sanitize_text_field( wp_unslash( $_POST['service_title'] ) ) : $base['title'],
		'subtitle'        => isset( $_POST['service_subtitle'] ) ? sanitize_textarea_field( wp_unslash( $_POST['service_subtitle'] ) ) : $base['subtitle'],
		'eyebrow'         => isset( $_POST['service_eyebrow'] ) ? sanitize_text_field( wp_unslash( $_POST['service_eyebrow'] ) ) : $base['eyebrow'],
		'intro'           => [
			'eyebrow'    => isset( $_POST['intro_eyebrow'] ) ? sanitize_text_field( wp_unslash( $_POST['intro_eyebrow'] ) ) : $base['intro']['eyebrow'],
			'title'      => isset( $_POST['intro_title'] ) ? sanitize_text_field( wp_unslash( $_POST['intro_title'] ) ) : $base['intro']['title'],
			'intro_text' => isset( $_POST['intro_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['intro_text'] ) ) : $base['intro']['intro_text'],
			'paragraphs' => hds_content_manager_parse_lines( isset( $_POST['intro_paragraphs'] ) && is_string( $_POST['intro_paragraphs'] ) ? sanitize_textarea_field( wp_unslash( $_POST['intro_paragraphs'] ) ) : '' ),
			'benefits'   => hds_content_manager_parse_lines( isset( $_POST['intro_benefits'] ) && is_string( $_POST['intro_benefits'] ) ? sanitize_textarea_field( wp_unslash( $_POST['intro_benefits'] ) ) : '' ),
		],
		'checklist'       => array_map(
			static function ( string $item ): array {
				return [ 'text' => $item ];
			},
			hds_content_manager_parse_lines( isset( $_POST['service_checklist'] ) && is_string( $_POST['service_checklist'] ) ? sanitize_textarea_field( wp_unslash( $_POST['service_checklist'] ) ) : '' )
		),
		'industries'      => hds_content_manager_parse_lines( isset( $_POST['service_industries'] ) && is_string( $_POST['service_industries'] ) ? sanitize_textarea_field( wp_unslash( $_POST['service_industries'] ) ) : '' ),
		'faq'             => hds_content_manager_parse_faq( isset( $_POST['service_faq'] ) && is_string( $_POST['service_faq'] ) ? sanitize_textarea_field( wp_unslash( $_POST['service_faq'] ) ) : '' ),
		'seo_title'       => isset( $_POST['service_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['service_seo_title'] ) ) : $base['seo_title'],
		'seo_description' => isset( $_POST['service_seo_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['service_seo_description'] ) ) : $base['seo_description'],
	];

	update_option( 'hds_service_content_overrides', $overrides, false );

	$redirect_url = add_query_arg(
		[
			'page'    => 'hds-content-services',
			'service' => $slug,
			'updated' => '1',
		],
		admin_url( 'admin.php' )
	);

	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_init', 'hds_content_manager_save_service' );

/**
 * Render the Services editor.
 *
 * @return void
 */
function hds_content_manager_render_services_page(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toegang tot deze pagina.', 'hds' ) );
	}

	$services = hds_get_services();
	$slug = isset( $_GET['service'] ) ? sanitize_title( wp_unslash( $_GET['service'] ) ) : array_key_first( $services );
	if ( ! isset( $services[ $slug ] ) ) {
		$slug = array_key_first( $services );
	}

	$service = hds_get_service( $slug );
	$intro   = $service['intro'];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Diensten beheren', 'hds' ); ?></h1>
		<p><?php esc_html_e( 'Pas de inhoud van een dienst aan. Gebruik één regel per alinea of lijstitem. De volgorde van de regels is de volgorde op de website.', 'hds' ); ?></p>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Diensten', 'hds' ); ?>">
			<?php foreach ( $services as $service_slug => $service_data ) : ?>
				<?php
				$service_url = add_query_arg(
					[
						'page'    => 'hds-content-services',
						'service' => $service_slug,
					],
					admin_url( 'admin.php' )
				);
				?>
				<a
					class="nav-tab<?php echo $slug === $service_slug ? ' nav-tab-active' : ''; ?>"
					href="<?php echo esc_url( $service_url ); ?>"
				><?php echo esc_html( $service_data['title'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( isset( $_GET['updated'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['updated'] ) ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'De dienst is opgeslagen.', 'hds' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'hds_save_service', 'hds_service_nonce' ); ?>
			<input type="hidden" name="hds_content_manager_action" value="save_service">
			<input type="hidden" name="service_slug" value="<?php echo esc_attr( $slug ); ?>">

			<h2><?php esc_html_e( 'Algemene inhoud', 'hds' ); ?></h2>
			<table class="form-table" role="presentation"><tbody>
				<tr><th><label for="service_title"><?php esc_html_e( 'Titel', 'hds' ); ?></label></th><td><input class="large-text" id="service_title" name="service_title" value="<?php echo esc_attr( $service['title'] ); ?>"></td></tr>
				<tr><th><label for="service_subtitle"><?php esc_html_e( 'Ondertitel', 'hds' ); ?></label></th><td><textarea class="large-text" rows="2" id="service_subtitle" name="service_subtitle"><?php echo esc_textarea( $service['subtitle'] ); ?></textarea></td></tr>
				<tr><th><label for="service_eyebrow"><?php esc_html_e( 'Hero eyebrow', 'hds' ); ?></label></th><td><input class="large-text" id="service_eyebrow" name="service_eyebrow" value="<?php echo esc_attr( $service['eyebrow'] ); ?>"></td></tr>
			</tbody></table>

			<h2><?php esc_html_e( 'Introductie', 'hds' ); ?></h2>
			<table class="form-table" role="presentation"><tbody>
				<tr><th><label for="intro_eyebrow"><?php esc_html_e( 'Label', 'hds' ); ?></label></th><td><input class="large-text" id="intro_eyebrow" name="intro_eyebrow" value="<?php echo esc_attr( $intro['eyebrow'] ); ?>"></td></tr>
				<tr><th><label for="intro_title"><?php esc_html_e( 'Koptekst', 'hds' ); ?></label></th><td><input class="large-text" id="intro_title" name="intro_title" value="<?php echo esc_attr( $intro['title'] ); ?>"></td></tr>
				<tr><th><label for="intro_text"><?php esc_html_e( 'Introductietekst', 'hds' ); ?></label></th><td><textarea class="large-text" rows="3" id="intro_text" name="intro_text"><?php echo esc_textarea( $intro['intro_text'] ); ?></textarea></td></tr>
				<tr><th><label for="intro_paragraphs"><?php esc_html_e( 'Alineas', 'hds' ); ?></label></th><td><textarea class="large-text" rows="6" id="intro_paragraphs" name="intro_paragraphs"><?php echo esc_textarea( hds_content_manager_lines_value( $intro['paragraphs'] ) ); ?></textarea><p class="description"><?php esc_html_e( 'Eén alinea per regel. Pas de volgorde aan door regels te verplaatsen.', 'hds' ); ?></p></td></tr>
				<tr><th><label for="intro_benefits"><?php esc_html_e( 'Voordelen', 'hds' ); ?></label></th><td><textarea class="large-text" rows="6" id="intro_benefits" name="intro_benefits"><?php echo esc_textarea( hds_content_manager_lines_value( $intro['benefits'] ) ); ?></textarea><p class="description"><?php esc_html_e( 'Eén voordeel per regel.', 'hds' ); ?></p></td></tr>
			</tbody></table>

			<h2><?php esc_html_e( 'Wat is inbegrepen?', 'hds' ); ?></h2>
			<p><?php esc_html_e( 'Eén checklist-item per regel.', 'hds' ); ?></p>
			<textarea class="large-text" rows="8" id="service_checklist" name="service_checklist"><?php echo esc_textarea( hds_content_manager_lines_value( array_column( $service['checklist'], 'text' ) ) ); ?></textarea>

			<h2><?php esc_html_e( 'Branches', 'hds' ); ?></h2>
			<p><?php esc_html_e( 'Gebruik de bestaande branchesleutels, één per regel. Voorbeelden: kantoren, scholen, retail, woningen, vve.', 'hds' ); ?></p>
			<textarea class="large-text" rows="5" id="service_industries" name="service_industries"><?php echo esc_textarea( hds_content_manager_lines_value( $service['industries'] ) ); ?></textarea>

			<h2><?php esc_html_e( 'Veelgestelde vragen', 'hds' ); ?></h2>
			<p><?php esc_html_e( 'Eén vraag en antwoord per regel. Gebruik exact dit formaat: vraag || antwoord. Verplaats regels om de volgorde te wijzigen.', 'hds' ); ?></p>
			<textarea class="large-text" rows="10" id="service_faq" name="service_faq"><?php echo esc_textarea( hds_content_manager_faq_value( $service['faq'] ) ); ?></textarea>

			<h2><?php esc_html_e( 'SEO', 'hds' ); ?></h2>
			<table class="form-table" role="presentation"><tbody>
				<tr><th><label for="service_seo_title"><?php esc_html_e( 'SEO-titel', 'hds' ); ?></label></th><td><input class="large-text" id="service_seo_title" name="service_seo_title" value="<?php echo esc_attr( $service['seo_title'] ); ?>"></td></tr>
				<tr><th><label for="service_seo_description"><?php esc_html_e( 'Meta description', 'hds' ); ?></label></th><td><textarea class="large-text" rows="3" id="service_seo_description" name="service_seo_description"><?php echo esc_textarea( $service['seo_description'] ); ?></textarea></td></tr>
			</tbody></table>

			<?php submit_button( __( 'Dienst opslaan', 'hds' ) ); ?>
		</form>
	</div>
	<?php
}
