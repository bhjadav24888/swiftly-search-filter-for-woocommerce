<?php
/*
Plugin Name: Swiftly Search & Filter Pro for WooCommerce
Plugin URI: https://wordpress.org/plugins/swiftly-search-filter-for-woocommerce/
Description: Fast AJAX-powered product filtering and search for WooCommerce. Includes price slider, rating filter, and stock status filters. Implement using the [swsf_filter] shortcode.
Version: 1.0.0
Author: Bhavesh Jadav
Text Domain: swiftly-search-filter-for-woocommerce
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Requires Plugins: woocommerce
*/

if ( ! defined( 'ABSPATH' ) ) exit;

define('SWSF_PATH', plugin_dir_path(__FILE__));
define('SWSF_VERSION', '1.0.0');

// Include core files
require_once SWSF_PATH . 'includes/ajax-functions.php';

/**
 * Helper function to allow SVG in wp_kses.
 * This is needed to pass security checks while keeping our star icons.
 */
function swsf_kses_allowed_html( $allowed, $context ) {
	if ( $context === 'post' ) {
		$allowed['svg'] = array(
			'xmlns'       => true,
			'width'       => true,
			'height'      => true,
			'fill'        => true,
			'viewbox'     => true,
			'style'       => true,
			'class'       => true,
		);
		$allowed['path'] = array(
			'd'    => true,
			'fill' => true,
		);
	}
	return $allowed;
}
add_filter( 'wp_kses_allowed_html', 'swsf_kses_allowed_html', 10, 2 );

// Enqueue assets
function swsf_enqueue_assets() {
	
	// Bootstrap CSS
	wp_enqueue_style( 'bootstrap-css', plugin_dir_url( __FILE__ ) . 'assets/css/bootstrap.min.css', [], SWSF_VERSION );
	
	// custom CSS
    wp_enqueue_style( 'swsf-style', plugin_dir_url( __FILE__ ) . 'assets/css/styles.css', [], SWSF_VERSION );
    
	// custom script
	wp_enqueue_script( 'swsf-script', plugin_dir_url( __FILE__ ) . 'assets/js/scripts.js', array( 'jquery' ), SWSF_VERSION, true );
	
	// jQuery UI CSS
    wp_enqueue_style( 'jquery-ui-css', plugin_dir_url( __FILE__ ) . 'assets/css/jquery-ui.css', [], SWSF_VERSION );

    // jQuery & jQuery UI
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'jquery-ui-slider' );	

    wp_localize_script('swsf-script', 'swsf_ajax_obj', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'swsf_enqueue_assets');

// Shortcode
function swsf_display_products_shortcode() {
    ob_start();
    include SWSF_PATH . 'includes/frontend-template.php';
    return ob_get_clean();
}
add_shortcode('swsf_filter', 'swsf_display_products_shortcode');
