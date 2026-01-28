<?php
/**
 * LearnDash Core Hooks
 *
 * This file contains filter hooks that modify LearnDash's default behavior.
 * Include this file in your child theme's functions.php:
 *
 * require_once get_stylesheet_directory() . '/includes/learndash/learndash-hooks.php';
 *
 * @package LearnDash_Customizations
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * -----------------------------------------------------------------------------
 * HOOK: Expand Course Steps by Default
 * -----------------------------------------------------------------------------
 * By default, LearnDash collapses course content (lessons, topics, quizzes).
 * This filter expands all course steps automatically so users can see the
 * full course structure without clicking to expand.
 *
 * To disable: Change '__return_true' to '__return_false'
 */
add_filter( 'learndash_course_steps_expand_all', '__return_true' );

/**
 * -----------------------------------------------------------------------------
 * HOOK: Disable Course Review Popup
 * -----------------------------------------------------------------------------
 * LearnDash shows a review popup when users complete a course, asking them
 * to rate and review. This filter disables that popup globally.
 *
 * To enable reviews: Change '__return_false' to '__return_true'
 */
add_filter( 'learndash_show_course_review_popup', '__return_false' );

/**
 * -----------------------------------------------------------------------------
 * HOOK: Disable Ratings and Reviews Globally
 * -----------------------------------------------------------------------------
 * Completely disables the LearnDash ratings and reviews feature across
 * the entire site. This removes review forms and star ratings.
 *
 * To enable reviews: Change '__return_false' to '__return_true'
 */
add_filter( 'learndash_course_review_enabled', '__return_false' );

/**
 * -----------------------------------------------------------------------------
 * HOOK: Custom Login URL Redirect
 * -----------------------------------------------------------------------------
 * Redirects LearnDash login links to a custom login page instead of the
 * default WordPress login (wp-login.php).
 *
 * CONFIGURATION: Update the URL path below to match your login page slug.
 * Current setting: /login
 *
 * @param string $login_url The default LearnDash login URL
 * @return string The custom login URL
 */
add_filter( 'learndash_login_url', 'ld_custom_login_redirect', 10, 1 );

function ld_custom_login_redirect( $login_url ) {
	/**
	 * Change '/login' to your custom login page slug
	 * Examples:
	 *   - '/login'
	 *   - '/sign-in'
	 *   - '/member-login'
	 *   - '/account/login'
	 */
	return home_url( '/login' );
}
