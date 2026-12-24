<?php
/**
 * Structured data that complements Yoast SEO: business, services and FAQ.
 * Titles, descriptions, sitemap and llms.txt stay with Yoast.
 */
defined( 'ABSPATH' ) || exit;

function icd_find_faq( $blocks, $inside = false ) {
	$out = array();
	foreach ( $blocks as $block ) {
		$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		$in    = $inside || preg_match( '/(^|\s)faq(\s|$)/', $class );
		if ( $in && 'core/details' === $block['blockName'] ) {
			$question = preg_match( '~<summary[^>]*>(.*?)</summary>~s', $block['innerHTML'], $m ) ? wp_strip_all_tags( $m[1] ) : '';
			$answer   = '';
			foreach ( $block['innerBlocks'] as $inner ) {
				$answer .= ' ' . wp_strip_all_tags( render_block( $inner ) );
			}
			if ( $question && trim( $answer ) ) {
				$out[] = array(
					'@type'          => 'Question',
					'name'           => $question,
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => trim( preg_replace( '/\s+/u', ' ', $answer ) ) ),
				);
			}
		} elseif ( ! empty( $block['innerBlocks'] ) ) {
			$out = array_merge( $out, icd_find_faq( $block['innerBlocks'], $in ) );
		}
	}
	return $out;
}

add_action( 'wp_head', function () {
	if ( ! is_singular() ) {
		return;
	}
	$post  = get_queried_object();
	$biz   = home_url( '/#business' );
	$graph = array();

	if ( is_front_page() || is_page( array( 'contact', 'about' ) ) ) {
		$graph[] = array(
			'@type'                     => 'ProfessionalService',
			'@id'                       => $biz,
			'name'                      => 'ICDigit',
			'url'                       => home_url( '/' ),
			'description'               => 'בניית אתרים, חנויות וירטואליות, דפי נחיתה, קורסים דיגיטליים, סרטונים שיווקיים וכרטיסי ביקור דיגיטליים לעסקים.',
			'telephone'                 => '+972-' . ltrim( icd_business( 'phone' ), '0' ),
			'email'                     => icd_business( 'email' ),
			'image'                     => wp_get_attachment_url( (int) get_theme_mod( 'custom_logo' ) ) ?: get_theme_file_uri( 'assets/img/site-eb.webp' ),
			'founder'                   => array( '@type' => 'Person', 'name' => icd_business( 'owner' ), 'jobTitle' => 'בעלת העסק ובונת אתרים' ),
			'areaServed'                => array( '@type' => 'Country', 'name' => 'IL' ),
			'openingHoursSpecification' => array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday' ),
				'opens'     => '09:00',
				'closes'    => '18:00',
			),
			'sameAs'                    => array(
				'https://www.facebook.com/ICDigit-102589887876292',
				'https://www.instagram.com/icdigit/',
				'https://www.linkedin.com/in/irena-cohen-364006177/',
			),
			'makesOffer'                => array_map( function ( $name ) {
				return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => $name ) );
			}, array( 'בניית אתרי אינטרנט', 'בניית חנות וירטואלית', 'דפי נחיתה', 'כרטיס ביקור דיגיטלי', 'תחזוקת אתרים', 'קטלוגים דיגיטליים', 'בניית קורסים דיגיטליים', 'סרטוני פרומו לעסק', 'סרטונים שיווקיים' ) ),
		);
	}

	$parent = is_page() && $post->post_parent ? get_post( $post->post_parent ) : null;
	if ( $parent && 'services' === $parent->post_name && has_excerpt( $post ) ) {
		$graph[] = array(
			'@type'       => 'Service',
			'name'        => get_the_title( $post ),
			'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'url'         => get_permalink( $post ),
			'provider'    => array( '@type' => 'ProfessionalService', '@id' => $biz, 'name' => 'ICDigit' ),
		);
	}

	$faq = icd_find_faq( parse_blocks( $post->post_content ) );
	if ( $faq ) {
		$graph[] = array( '@type' => 'FAQPage', '@id' => get_permalink( $post ) . '#faq', 'mainEntity' => $faq );
	}
	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
	}

	/* Fallback only when no SEO plugin is active. */
	if ( ! defined( 'WPSEO_VERSION' ) && has_excerpt( $post ) ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( get_the_excerpt( $post ) ) ) );
	}
}, 20 );

/* With Yoast active: use the page excerpt wherever no meta description was written by hand. */
function icd_default_description( $text ) {
	if ( '' === trim( (string) $text ) && is_singular() && has_excerpt( get_queried_object_id() ) ) {
		return wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) );
	}
	return $text;
}
add_filter( 'wpseo_metadesc', 'icd_default_description' );
add_filter( 'wpseo_opengraph_desc', 'icd_default_description' );
