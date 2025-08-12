<?php

namespace GLFB;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GLFB_Admin {
	public function __construct() {
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
	}
	
	public function register_settings() {
		register_setting( 'glfb_settings_group', 'glfb_settings' );
	}
	
	public function add_settings_page() {
		add_options_page(
			'GL Floating Button Settings',
			'GL Floating Button',
			'manage_options',
			'glfb-settings',
			[ $this, 'render_settings_page' ]
		);
	}
	
	public function render_settings_page() {
		$options = get_option( 'glfb_settings' );
		?>
		<div class="wrap">
			<h1>GL Floating Button Settings</h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'glfb_settings_group' ); ?>
				<table class="form-table">
					<tr>
						<th>Button Text</th>
						<td><input type="text" name="glfb_settings[text]" value="<?php echo esc_attr( $options['text'] ?? 'Click Me' ); ?>"/></td>
					</tr>
					<tr>
						<th>Button Link (URL)</th>
						<td><input type="text" name="glfb_settings[link]" value="<?php echo esc_attr( $options['link'] ?? '#' ); ?>"/></td>
					</tr>
					<tr>
						<th>Open in New Tab</th>
						<td><input type="checkbox" name="glfb_settings[new_tab]" value="1" <?php checked( $options['new_tab'] ?? 0, 1 ); ?> /></td>
					</tr>
					<tr>
						<th>Alignment</th>
						<td>
							<select name="glfb_settings[align]">
								<option value="right" <?php selected( $options['align'] ?? '', 'right' ); ?>>Right</option>
								<option value="left" <?php selected( $options['align'] ?? '', 'left' ); ?>>Left</option>
							</select>
						</td>
					</tr>
					<tr>
						<th>Background Color</th>
						<td><input type="color" name="glfb_settings[bg_color]" value="<?php echo esc_attr( $options['bg_color'] ?? '#0073aa' ); ?>"/></td>
					</tr>
					<tr>
						<th>Text Color</th>
						<td><input type="color" name="glfb_settings[text_color]" value="<?php echo esc_attr( $options['text_color'] ?? '#ffffff' ); ?>"/></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
