<?php
/**
 * Portfolio project details: the link to the site and the type of site.
 * Same post meta keys as the earlier Advanced Custom Fields group ("exturl", "website_type"),
 * so existing values keep working with or without that plugin.
 */
defined( 'ABSPATH' ) || exit;

function icd_project_fields() {
	return array(
		'exturl'       => array( 'קישור לאתר', 'url', 'esc_url_raw', 'אם השדה ריק, הכפתור "קישור לאתר" לא יופיע בדף.' ),
		'website_type' => array( 'תחום האתר', 'text', 'sanitize_text_field', 'יופיע בתחתית הדף: "מעוניינים לבנות [תחום האתר] או אתר דומה?"' ),
	);
}

function icd_project_field( $key ) {
	return trim( (string) get_post_meta( get_queried_object_id(), $key, true ) );
}

add_action( 'init', function () {
	foreach ( icd_project_fields() as $key => $field ) {
		register_post_meta( 'post', $key, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => $field[2],
			'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		) );
	}
} );

/* The "project-link" button in the project template: hidden while the link field is empty. */
add_filter( 'render_block_core/buttons', function ( $html, $block ) {
	if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'project-link' ) ) {
		return $html;
	}
	$url = is_singular( 'post' ) ? esc_url_raw( icd_project_field( 'exturl' ), array( 'http', 'https' ) ) : '';
	if ( ! $url ) {
		return '';
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'href', $url );
		$tags->set_attribute( 'target', '_blank' );
		$tags->set_attribute( 'rel', 'noopener' );
	}
	return $tags->get_updated_html();
}, 10, 2 );

/* The closing heading on a project page names the type of site. */
add_filter( 'render_block_core/heading', function ( $html, $block ) {
	if ( ! is_singular( 'post' ) || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'project-cta' ) ) {
		return $html;
	}
	$type = preg_replace( '/^בניית\s+/u', '', icd_project_field( 'website_type' ) );
	if ( ! $type ) {
		return $html;
	}
	return '<h2 class="wp-block-heading project-cta">' . esc_html( "מעוניינים לבנות $type או אתר דומה?" ) . '</h2>';
}, 10, 2 );

/* Editing fields for when Advanced Custom Fields is not active. */
add_action( 'add_meta_boxes_post', function () {
	if ( class_exists( 'ACF' ) ) {
		return;
	}
	add_meta_box( 'icd-project', 'פרטי הפרויקט (לתיק העבודות)', function ( $post ) {
		wp_nonce_field( 'icd_project', 'icd_project_nonce' );
		foreach ( icd_project_fields() as $key => $field ) {
			printf(
				'<p><label for="icd-%1$s"><strong>%2$s</strong></label></p><input type="%3$s" class="widefat" id="icd-%1$s" name="icd_project[%1$s]" value="%4$s"%5$s><p class="description">%6$s</p>',
				esc_attr( $key ),
				esc_html( $field[0] ),
				esc_attr( $field[1] ),
				esc_attr( get_post_meta( $post->ID, $key, true ) ),
				'url' === $field[1] ? ' dir="ltr" placeholder="https://"' : '',
				esc_html( $field[3] )
			);
		}
	}, 'post', 'side' );
} );
add_action( 'save_post_post', function ( $post_id ) {
	if ( ! isset( $_POST['icd_project_nonce'], $_POST['icd_project'] ) || ! is_array( $_POST['icd_project'] ) || ! wp_verify_nonce( sanitize_key( $_POST['icd_project_nonce'] ), 'icd_project' ) || wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( icd_project_fields() as $key => $field ) {
		if ( isset( $_POST['icd_project'][ $key ] ) && is_string( $_POST['icd_project'][ $key ] ) ) {
			update_post_meta( $post_id, $key, call_user_func( $field[2], trim( wp_unslash( $_POST['icd_project'][ $key ] ) ) ) ); // phpcs:ignore
		}
	}
} );
