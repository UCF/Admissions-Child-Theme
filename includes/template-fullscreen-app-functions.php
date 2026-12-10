<?php

/**
 * Determine if a given object is a page using the
 * Full Screen (No Title) template.
 *
 * @since 1.2.0
 * @author Jim Barnes
 * @param mixed $obj A queried object (e.g. WP_Post, WP_Term), or null
 * @return bool
 */
function admissions_is_fullscreen_app( $obj ) {
	return (
		$obj instanceof WP_Post
		&& get_page_template_slug( $obj ) === 'template-fullscreen-app.php'
	);
}


/**
 * Forces the default (non-media) header on Full Screen (No Title) pages,
 * so header images or videos set on the page are never displayed.
 *
 * @since 1.2.0
 * @author Jim Barnes
 * @param string $header_type The header type determined by the parent theme
 * @param mixed $obj A queried object (e.g. WP_Post, WP_Term), or null
 * @return string
 */
function admissions_fullscreen_app_header_type( $header_type, $obj ) {
	return admissions_is_fullscreen_app( $obj ) ? '' : $header_type;
}

add_filter( 'ucfwp_get_header_type', 'admissions_fullscreen_app_header_type', 10, 2 );


/**
 * Removes the header content (page title and subtitle) on
 * Full Screen (No Title) pages. The site navigation is unaffected.
 *
 * @since 1.2.0
 * @author Jim Barnes
 * @param string $markup Header content markup from the parent theme
 * @param mixed $obj A queried object (e.g. WP_Post, WP_Term), or null
 * @return string
 */
function admissions_fullscreen_app_header_content( $markup, $obj ) {
	return admissions_is_fullscreen_app( $obj ) ? '' : $markup;
}

add_filter( 'ucfwp_get_header_content_markup', 'admissions_fullscreen_app_header_content', 10, 2 );
