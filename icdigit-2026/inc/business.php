<?php
/**
 * Business details, editable under Settings > General. Used by structured data and the contact form.
 */
defined( 'ABSPATH' ) || exit;

const ICD_FORM_TITLE  = 'טופס יצירת קשר ICDigit';

function icd_business_fields() {
	return array(
		'phone' => array( 'טלפון העסק', '054-4920004' ),
		'email' => array( 'אימייל העסק', 'contact@icdigit.com' ),
		'owner' => array( 'שם בעלת העסק', 'אירה כהן' ),
		'gtm'   => array( 'מזהה Google Tag Manager', 'GTM-WXJ7RCS' ),
	);
}

function icd_business( $key ) {
	$fields = icd_business_fields();
	return get_option( 'icd_' . $key, $fields[ $key ][1] );
}

add_action( 'admin_init', function () {
	foreach ( icd_business_fields() as $key => $field ) {
		register_setting( 'general', 'icd_' . $key, array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => $field[1] ) );
		add_settings_field( 'icd_' . $key, $field[0], function () use ( $key ) {
			printf( '<input type="text" class="regular-text" id="icd_%1$s" name="icd_%1$s" value="%2$s">', esc_attr( $key ), esc_attr( icd_business( $key ) ) );
		}, 'general', 'default', array( 'label_for' => 'icd_' . $key ) );
	}
} );

/* Google Tag Manager, as on the previous site. Clear the ID under Settings > General to switch it off. */
function icd_gtm_id() {
	$id = strtoupper( trim( icd_business( 'gtm' ) ) );
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}
add_action( 'wp_head', function () {
	if ( icd_gtm_id() ) {
		printf( "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','%s');</script>\n", esc_js( icd_gtm_id() ) );
	}
}, 20 );
add_action( 'wp_body_open', function () {
	if ( icd_gtm_id() ) {
		printf( '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>', esc_attr( icd_gtm_id() ) );
	}
} );
