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
		/* Three seconds after the page has loaded, or on the first move, tap, scroll or key, so that it never competes with the page itself. */
		printf( "<script>(function(w,d,i){w.dataLayer=w.dataLayer||[];var on=['pointerdown','pointermove','touchstart','keydown','scroll'],done;function go(){if(done)return;done=1;on.forEach(function(n){w.removeEventListener(n,go,true)});w.dataLayer.push({'gtm.start':new Date().getTime(),event:'gtm.js'});var j=d.createElement('script');j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i;d.head.appendChild(j)}on.forEach(function(n){w.addEventListener(n,go,{capture:true,passive:true})});w.addEventListener('load',function(){setTimeout(go,3000)})})(window,document,'%s');</script>\n", esc_js( icd_gtm_id() ) );
	}
}, 20 );
add_action( 'wp_body_open', function () {
	if ( icd_gtm_id() ) {
		printf( '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>', esc_attr( icd_gtm_id() ) );
	}
} );
