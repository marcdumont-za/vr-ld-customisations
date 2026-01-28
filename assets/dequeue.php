<?php
/**
 * Dequeue LearnDash Plugin Stylesheets
 *
 * Removes specific third-party stylesheets from LearnDash add-on plugins
 * that may conflict with your custom design or are unnecessary.
 *
 * Include this file in your child theme's functions.php:
 *
 * require_once get_stylesheet_directory() . '/includes/learndash/dequeue.php';
 *
 * @package LearnDash_Customizations
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Remove specific third-party stylesheets
 *
 * This function runs late in the enqueue process (priority 100) to ensure
 * the styles have been registered before we try to remove them.
 *
 * HOW TO ADD MORE STYLESHEETS:
 * 1. Find the stylesheet URL in your browser's Network tab or page source
 * 2. Copy the path portion after 'wp-content/'
 * 3. Add it to the $stylesheets_to_remove array below
 *
 * Example paths:
 *   - 'plugins/plugin-name/assets/css/style.css'
 *   - 'plugins/plugin-name/build/style.css'
 */
function ld_dequeue_specific_stylesheets() {
	global $wp_styles;

	/**
	 * Stylesheets to remove
	 *
	 * Add partial URL paths to stylesheets you want to dequeue.
	 * The function matches these strings against registered stylesheet URLs.
	 */
	$stylesheets_to_remove = [
		// LearnDash ProPanel - Reports base styles
		// These styles can conflict with custom dashboard designs
		'plugins/learndash-propanel/includes/reports-base/assets/css/style.css',

		// Instructor Role - Quiz builder styles
		// Remove if not using the quiz builder or if styles conflict
		'plugins/instructor-role/blocks/build/quiz-builder/style-index.css',

		// Add more stylesheets here as needed:
		// 'plugins/another-plugin/assets/css/unwanted-style.css',
	];

	// Loop through all registered styles
	foreach ( $wp_styles->registered as $handle => $style ) {
		// Check each stylesheet against our removal list
		foreach ( $stylesheets_to_remove as $target_url ) {
			if ( isset( $style->src ) && strpos( $style->src, $target_url ) !== false ) {
				// Dequeue and deregister the stylesheet
				wp_dequeue_style( $handle );
				wp_deregister_style( $handle );
			}
		}
	}
}

/**
 * Hook into wp_enqueue_scripts with high priority (100)
 * 
 * Priority 100 ensures this runs after most plugins have enqueued their styles.
 * Increase if needed (e.g., 999) if styles are still loading.
 */
add_action( 'wp_enqueue_scripts', 'ld_dequeue_specific_stylesheets', 100 );
