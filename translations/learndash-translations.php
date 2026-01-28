<?php
/**
 * LearnDash Elementor Translation Fixes
 *
 * Prevents fatal errors when translations introduce extra or missing placeholders
 * in LearnDash Elementor strings. This is a common issue when using WPML, Polylang,
 * or other translation plugins.
 *
 * Include this file in your child theme's functions.php:
 *
 * require_once get_stylesheet_directory() . '/includes/learndash/learndash-translations.php';
 *
 * @package LearnDash_Customizations
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * -----------------------------------------------------------------------------
 * FIX: LearnDash Elementor Certificate Translation
 * -----------------------------------------------------------------------------
 * The LearnDash Elementor widget uses '%s Certificate' where %s is replaced
 * with the course name. Some translations accidentally add extra placeholders
 * (e.g., '%s %s Certificate') which causes a PHP fatal error.
 *
 * This filter checks if the translation has exactly one %s placeholder.
 * If not, it falls back to the safe English default.
 *
 * @param string $translation The translated string
 * @param string $text The original string to translate
 * @param string $context The context for the translation
 * @param string $domain The text domain
 * @return string The safe translation
 */
if ( ! function_exists( 'ld_fix_elementor_certificate_translation' ) ) {
	
	add_filter( 'gettext_with_context', 'ld_fix_elementor_certificate_translation', 9999, 4 );
	
	function ld_fix_elementor_certificate_translation( $translation, $text, $context, $domain ) {
		// Only process LearnDash Elementor certificate strings
		if ( $domain === 'learndash-elementor' && $text === '%s Certificate' && $context === 'placeholder: Course' ) {
			// Count %s placeholders in the translation (including positional like %1$s)
			$placeholder_count = preg_match_all( '/%(?:\d+\$)?s/', $translation, $matches );
			
			// If there's not exactly one placeholder, use the safe default
			if ( $placeholder_count !== 1 ) {
				return '%s Certificate';
			}
		}
		
		return $translation;
	}
}

/**
 * -----------------------------------------------------------------------------
 * FIX: General Placeholder Count Safeguard
 * -----------------------------------------------------------------------------
 * A more general safeguard that applies to ALL LearnDash Elementor translations.
 * If any translation has a different number of placeholders than the original
 * string, it falls back to the original English string.
 *
 * This prevents sprintf() errors when placeholders are mismatched.
 */
if ( ! function_exists( 'ld_count_placeholders' ) ) {
	
	/**
	 * Count sprintf placeholders in a string
	 *
	 * Matches both simple (%s, %d) and positional (%1$s, %2$d) placeholders
	 *
	 * @param string $str The string to check
	 * @return int Number of placeholders found
	 */
	function ld_count_placeholders( $str ) {
		return preg_match_all( '/%(?:\d+\$)?[sd]/', (string) $str, $matches );
	}

	/**
	 * Filter for translations with context
	 */
	add_filter( 'gettext_with_context', function ( $translation, $text, $context, $domain ) {
		if ( $domain === 'learndash-elementor' ) {
			if ( ld_count_placeholders( $translation ) !== ld_count_placeholders( $text ) ) {
				// Placeholder count mismatch - fall back to original string
				return $text;
			}
		}
		return $translation;
	}, 9999, 4 );

	/**
	 * Filter for translations without context
	 */
	add_filter( 'gettext', function ( $translation, $text, $domain ) {
		if ( $domain === 'learndash-elementor' ) {
			if ( ld_count_placeholders( $translation ) !== ld_count_placeholders( $text ) ) {
				// Placeholder count mismatch - fall back to original string
				return $text;
			}
		}
		return $translation;
	}, 9999, 3 );
}
