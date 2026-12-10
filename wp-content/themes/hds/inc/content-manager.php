<?php
/**
 * HDS Content Manager — editorial access to approved site content.
 *
 * The first screen manages company details while preserving the existing
 * theme_mod storage keys used by the front end.
 *
 * @package HDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Grant the dedicated editorial capability to administrators and editors.
 *
 * @return void
 */
function hds_content_manager_grant_capabilities(): void {
	foreach ( [ 'administrator', 'editor' ] as $role_name ) {
		$role = get_role( $role_name );
		if ( ! $role ) {
			continue;
		}

		if ( ! $role->has_cap( 'edit_hds_content' ) ) {
			$role->add_cap( 'edit_hds_content' );
		}

		// Keep the Editor focused on content. These capabilities are not
		// needed for HDS content editing and must never be granted to Editor.
		if ( 'editor' === $role_name ) {
			$restricted_caps = [
				'manage_options',
				'edit_theme_options',
				'switch_themes',
				'edit_themes',
				'edit_plugins',
				'edit_files',
				'install_plugins',
				'activate_plugins',
				'update_plugins',
				'delete_plugins',
				'install_themes',
				'update_themes',
				'delete_themes',
				'list_users',
				'create_users',
				'edit_users',
				'delete_users',
				'promote_users',
				'unfiltered_html',
			];

			foreach ( $restricted_caps as $cap ) {
				if ( $role->has_cap( $cap ) ) {
					$role->remove_cap( $cap );
				}
			}
		}
	}
}
add_action( 'admin_init', 'hds_content_manager_grant_capabilities' );

/**
 * Register the HDS Content Manager menu.
 *
 * @return void
 */
function hds_content_manager_register_menu(): void {
	add_menu_page(
		__( 'HDS Content Manager', 'hds' ),
		__( 'HDS Content', 'hds' ),
		'edit_hds_content',
		'hds-content-manager',
		'hds_content_manager_render_company_page',
		'dashicons-edit-page',
		26
	);

	add_submenu_page(
		'hds-content-manager',
		__( 'Bedrijfsgegevens', 'hds' ),
		__( 'Bedrijfsgegevens', 'hds' ),
		'edit_hds_content',
		'hds-content-manager',
		'hds_content_manager_render_company_page'
	);
}
add_action( 'admin_menu', 'hds_content_manager_register_menu' );

/**
 * Return the approved company detail fields.
 *
 * @return array<string, array<string, string>>
 */
function hds_content_manager_company_fields(): array {
	return [
		'hds_address'          => [
			'label' => __( 'Adres (straat + huisnummer)', 'hds' ),
			'type'  => 'text',
		],
		'hds_postal_city'      => [
			'label' => __( 'Postcode en plaats', 'hds' ),
			'type'  => 'text',
		],
		'hds_phone'            => [
			'label' => __( 'Telefoonnummer', 'hds' ),
			'type'  => 'text',
		],
		'hds_phone_secondary' => [
			'label' => __( 'Telefoonnummer (vast)', 'hds' ),
			'type'  => 'text',
		],
		'hds_email'            => [
			'label' => __( 'E-mailadres', 'hds' ),
			'type'  => 'email',
		],
		'hds_kvk'              => [
			'label' => __( 'KVK-nummer', 'hds' ),
			'type'  => 'text',
		],
		'hds_btw'              => [
			'label' => __( 'BTW-nummer', 'hds' ),
			'type'  => 'text',
		],
		'hds_facebook_url'     => [
			'label' => __( 'Facebook URL', 'hds' ),
			'type'  => 'url',
		],
		'hds_instagram_url'    => [
			'label' => __( 'Instagram URL', 'hds' ),
			'type'  => 'url',
		],
		'hds_tiktok_url'       => [
			'label' => __( 'TikTok URL', 'hds' ),
			'type'  => 'url',
		],
		'hds_gbp_url'          => [
			'label' => __( 'Google Business Profile URL', 'hds' ),
			'type'  => 'url',
		],
		'hds_opening_hours'    => [
			'label' => __( 'Openingstijden', 'hds' ),
			'type'  => 'textarea',
		],
	];
}

/**
 * Save company details submitted from the Content Manager.
 *
 * @return void
 */
function hds_content_manager_save_company_details(): void {
	if ( ! isset( $_POST['hds_content_manager_action'] ) || 'save_company_details' !== sanitize_key( wp_unslash( $_POST['hds_content_manager_action'] ) ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toestemming om deze gegevens te wijzigen.', 'hds' ) );
	}

	check_admin_referer( 'hds_save_company_details', 'hds_company_details_nonce' );

	foreach ( hds_content_manager_company_fields() as $key => $field ) {
		$value = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';

		if ( 'textarea' === $field['type'] ) {
			$value = sanitize_textarea_field( $value );
		} elseif ( 'email' === $field['type'] ) {
			$value = sanitize_email( $value );
			if ( '' !== $value && ! is_email( $value ) ) {
				continue;
			}
		} elseif ( 'url' === $field['type'] ) {
			$value = esc_url_raw( $value );
		} else {
			$value = sanitize_text_field( $value );
		}

		set_theme_mod( $key, $value );
	}

	$redirect_url = add_query_arg(
		[
			'page'    => 'hds-content-manager',
			'updated' => '1',
		],
		admin_url( 'admin.php' )
	);

	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_init', 'hds_content_manager_save_company_details' );

/**
 * Render the company details screen.
 *
 * @return void
 */
function hds_content_manager_render_company_page(): void {
	if ( ! current_user_can( 'edit_hds_content' ) ) {
		wp_die( esc_html__( 'U heeft geen toegang tot deze pagina.', 'hds' ) );
	}

	$fields = hds_content_manager_company_fields();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'HDS Content Manager', 'hds' ); ?></h1>
		<p><?php esc_html_e( 'Beheer hier de bedrijfsgegevens die op de website worden gebruikt.', 'hds' ); ?></p>

		<?php if ( isset( $_GET['updated'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['updated'] ) ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Bedrijfsgegevens zijn opgeslagen.', 'hds' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'hds_save_company_details', 'hds_company_details_nonce' ); ?>
			<input type="hidden" name="hds_content_manager_action" value="save_company_details">

			<table class="form-table" role="presentation">
				<tbody>
					<?php foreach ( $fields as $key => $field ) : ?>
						<tr>
							<th scope="row">
								<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
							</th>
							<td>
								<?php if ( 'textarea' === $field['type'] ) : ?>
									<textarea
										name="<?php echo esc_attr( $key ); ?>"
										id="<?php echo esc_attr( $key ); ?>"
										class="large-text"
										rows="5"
									><?php echo esc_textarea( (string) get_theme_mod( $key, '' ) ); ?></textarea>
								<?php else : ?>
									<input
										type="<?php echo esc_attr( $field['type'] ); ?>"
										name="<?php echo esc_attr( $key ); ?>"
										id="<?php echo esc_attr( $key ); ?>"
										class="regular-text"
										value="<?php echo esc_attr( (string) get_theme_mod( $key, '' ) ); ?>"
									>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php submit_button( __( 'Bedrijfsgegevens opslaan', 'hds' ) ); ?>
		</form>
	</div>
	<?php
}
