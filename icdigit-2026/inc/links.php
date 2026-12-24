<?php
/** Links to other websites open in a new tab, in content and in template parts. */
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
