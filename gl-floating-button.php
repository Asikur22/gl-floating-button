<?php
/*
* Plugin Name: GL Floating Button
* Plugin URI: https://greenlifeit.com/
* Description: A WordPress plugin to add a floating button to your website.
* Version: 1.0.0
* Author: Asiqur Rahman <asiq.webdev@gmail.com>
* Author URI: https://asique.net/
* License: GPL v2 or later
* License URI: https://www.gnu.org/licenses/gpl-2.0.html
* Text Domain: gl-floating-button
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GLFB_PATH', plugin_dir_path( __FILE__ ) );
define( 'GLFB_URL', plugin_dir_url( __FILE__ ) );

final class GL_Floating_Button {
	private static $instance = null;
	
	private function __construct() {
		// Load admin settings
		require_once GLFB_PATH . 'admin/class-glfb-admin.php';
		
		// Initialize Admin class
		new \GLFB\GLFB_Admin();
		
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_action( 'wp_footer', [ $this, 'render_button' ] );
	}
	
	public static function instance() {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		
		return self::$instance;
	}
	
	public function enqueue_assets() {
		wp_enqueue_style( 'glfb-style', GLFB_URL . 'assets/css/style.css' );
	}
	
	public function render_button() {
		$options = get_option( 'glfb_settings' );
		$align   = $options['align'] ?? 'right';
		$bg      = $options['bg_color'] ?? '#0073aa';
		$color   = $options['text_color'] ?? '#ffffff';
		$text    = $options['text'] ?? 'Click Me';
		$link    = $options['link'] ?? '#';
		$target  = $options['new_tab'] ?? false;
		
		$align_class = $align === 'left' ? 'glfb-align-left' : 'glfb-align-right';
		
		echo sprintf(
			'<a id="glfb-button" class="%s" href="%s" target="%s" rel="noopener" style="background: %s; color: %s;">%s</a>',
			esc_attr( $align_class ),
			esc_url( $link ),
			$target ? '_blank' : '_self',
			esc_attr( $bg ),
			esc_attr( $color ),
			esc_html( $text )
		);
	}
}

// Initialize plugin
add_action( 'plugins_loaded', function () {
	GL_Floating_Button::instance();
} );
