<?php
/** Links to other websites open in a new tab, in content and in template parts. Old addresses lead to the new ones. */
defined( 'ABSPATH' ) || exit;

function icd_external_links( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, '//' ) ) {
		return $html;
	}
	$bare = function ( $host ) {
		return preg_replace( '/^www\./', '', strtolower( (string) $host ) );
	};
	$home = $bare( wp_parse_url( home_url(), PHP_URL_HOST ) );
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'a' ) ) {
		$href = $tags->get_attribute( 'href' );
		$host = is_string( $href ) ? $bare( wp_parse_url( $href, PHP_URL_HOST ) ) : '';
		if ( ! $host || $host === $home ) {
			continue;
		}
		$rel = $tags->get_attribute( 'rel' );
		$rel = is_string( $rel ) ? preg_split( '/\s+/', $rel, -1, PREG_SPLIT_NO_EMPTY ) : array();
		$tags->set_attribute( 'target', '_blank' );
		$tags->set_attribute( 'rel', implode( ' ', array_unique( array_merge( $rel, array( 'noopener' ) ) ) ) );
	}
	return $tags->get_updated_html();
}
add_filter( 'the_content', 'icd_external_links', 99 );
add_filter( 'render_block_core/template-part', 'icd_external_links', 99 );

/* Pages that moved: old address => new address. Used only when the old page no longer exists. */
add_action( 'template_redirect', function () {
	$moved = array( 'testimonial-form' => '/testimonials/#leave-testimonial' );
	$path  = is_404() ? trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) : ''; // phpcs:ignore
	if ( isset( $moved[ $path ] ) ) {
		wp_safe_redirect( home_url( $moved[ $path ] ), 301 );
		exit;
	}
}, 5 );
