<?php
/**
 * Contact Form 7 forms: created once, with a consent box and spam protection. Editable under "Contact".
 */
defined( 'ABSPATH' ) || exit;

const ICD_REVIEW_TITLE = 'טופס השארת המלצה ICDigit';

/** Consent box shown in every form. */
function icd_form_privacy( $purpose ) {
	$link = '<a href="/privacy-policy/" target="_blank" rel="noopener">מדיניות הפרטיות</a>';
	return '[acceptance consent]קראתי והבנתי את ' . $link . ', ואני מסכים/ה לשמירת הפרטים שמסרתי ולעיבודם לצורך ' . $purpose . '.[/acceptance]';
}

function icd_contact_form_markup() {
	return '<label>שם [text* your-name autocomplete:name]</label>' . "\n\n" .
		'<label>טלפון [tel* your-phone autocomplete:tel]</label>' . "\n\n" .
		'<label>אימייל [email* your-email autocomplete:email]</label>' . "\n\n" .
		'<label>הודעה [textarea your-message]</label>' . "\n\n" .
		icd_form_privacy( 'טיפול בפנייה' ) . "\n\n" .
		'[submit "שליחת הודעה"]';
}

function icd_review_form_markup() {
	return '<label>שם מלא [text* your-name autocomplete:name]</label>' . "\n\n" .
		'<label>אימייל (לא יפורסם) [email* your-email autocomplete:email]</label>' . "\n\n" .
		'<label>שם החברה [text your-company autocomplete:organization]</label>' . "\n\n" .
		'<label>כתובת האתר [url your-site autocomplete:url]</label>' . "\n\n" .
		'<label>ההמלצה [textarea* your-message]</label>' . "\n\n" .
		'<label>תמונה או לוגו (לא חובה, עד 3MB) [file your-photo limit:3mb filetypes:jpg|jpeg|png|webp]</label>' . "\n\n" .
		icd_form_privacy( 'פרסום ההמלצה באתר' ) . "\n\n" .
		'[submit "שליחת ההמלצה"]';
}

function icd_create_form( $title, $markup, $mail ) {
	if ( get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => $title, 'numberposts' => 1 ) ) ) {
		return;
	}
	$form = WPCF7_ContactForm::get_template( array( 'title' => $title, 'locale' => 'he_IL' ) );
	$form->set_properties( array(
		'form'     => $markup,
		'mail'     => array_merge( $form->prop( 'mail' ), array( 'recipient' => icd_business( 'email' ), 'additional_headers' => 'Reply-To: [your-email]' ), $mail ),
		'messages' => array_merge( $form->prop( 'messages' ), array(
			'mail_sent_ok'            => 'תודה, ההודעה נשלחה.',
			'mail_sent_ng'            => 'ההודעה לא נשלחה. אפשר לנסות שוב או להתקשר ' . icd_business( 'phone' ) . '.',
			'validation_error'        => 'יש שדות שצריך לתקן. בדקו את ההערות בטופס.',
			'spam'                    => 'ההודעה לא נשלחה. אפשר לנסות שוב או להתקשר ' . icd_business( 'phone' ) . '.',
			'accept_terms'            => 'צריך לאשר את מדיניות הפרטיות לפני השליחה.',
			'invalid_required'        => 'צריך למלא את השדה הזה.',
			'invalid_email'           => 'כתובת האימייל לא תקינה.',
			'invalid_tel'             => 'מספר הטלפון לא תקין.',
			'invalid_url'             => 'כתובת האתר לא תקינה.',
			'upload_file_type_invalid' => 'אפשר לצרף רק תמונה מסוג JPG, PNG או WebP.',
			'upload_file_too_large'   => 'הקובץ גדול מדי. הגודל המרבי הוא 3MB.',
		) ),
	) );
	$form->save();
}

/* Create missing forms. A failure here must never lock anyone out of the dashboard. */
add_action( 'admin_init', function () {
	if ( ! class_exists( 'WPCF7_ContactForm' ) || wp_doing_ajax() ) {
		return;
	}
	try {
		icd_create_form( ICD_FORM_TITLE, icd_contact_form_markup(), array(
			'subject' => 'פנייה חדשה מהאתר: [your-name]',
			'body'    => "שם: [your-name]\nטלפון: [your-phone]\nאימייל: [your-email]\n\n[your-message]\n\nנשלח מהדף: [_url]",
		) );
		icd_create_form( ICD_REVIEW_TITLE, icd_review_form_markup(), array(
			'subject'     => 'המלצה חדשה מהאתר: [your-name]',
			'body'        => "שם: [your-name]\nאימייל: [your-email]\nחברה: [your-company]\nאתר: [your-site]\n\n[your-message]",
			'attachments' => '[your-photo]',
		) );
	} catch ( Throwable $e ) {
		error_log( 'ICDigit forms: ' . $e->getMessage() ); // phpcs:ignore
	}
}, 20 );

/* Every new form starts with the same fields and consent box. */
add_filter( 'wpcf7_default_template', function ( $template, $prop ) {
	return 'form' === $prop ? icd_contact_form_markup() : $template;
}, 10, 2 );

/** Is Google reCAPTCHA v3 connected? The keys are entered under Contact > Integration. */
function icd_recaptcha_on() {
	return class_exists( 'WPCF7_RECAPTCHA' ) && WPCF7_RECAPTCHA::get_instance()->is_active();
}

/* Google allows hiding the reCAPTCHA badge (see style.css) only when this notice is shown with the form. */
add_filter( 'wpcf7_form_elements', function ( $html ) {
	$GLOBALS['icd_has_form'] = true;
	if ( ! icd_recaptcha_on() ) {
		return $html;
	}
	return $html . '<p class="form-recaptcha">הטופס מוגן באמצעות reCAPTCHA של Google. <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">פרטיות</a> · <a href="https://policies.google.com/terms" target="_blank" rel="noopener">תנאים</a></p>';
}, 5 );

/*
 * The "Cookies and Content Security Policy" plugin blocks outside scripts until a visitor accepts cookies.
 * Without its script, reCAPTCHA fails and the message is rejected as spam, so its two addresses are always allowed.
 */
foreach ( array( 'cacsp_option_always_scripts', 'cacsp_option_always_frames' ) as $icd_option ) {
	$icd_allow = function ( $value ) {
		if ( ! icd_recaptcha_on() ) {
			return $value;
		}
		$value = is_string( $value ) ? $value : '';
		foreach ( array( 'https://www.google.com/recaptcha/', 'https://www.gstatic.com/recaptcha/' ) as $url ) {
			if ( false === strpos( $value, $url ) ) {
				$value = trim( $value . "\n" . $url );
			}
		}
		return $value;
	};
	add_filter( "option_$icd_option", $icd_allow );
	add_filter( "default_option_$icd_option", $icd_allow );
}
unset( $icd_option, $icd_allow );

/* Load reCAPTCHA only on pages that contain a form. */
add_action( 'wp_footer', function () {
	if ( empty( $GLOBALS['icd_has_form'] ) ) {
		wp_dequeue_script( 'wpcf7-recaptcha' );
	}
}, 1 );

/* A hidden field that people never see and bots fill in. Added to every Contact Form 7 form. */
add_filter( 'wpcf7_form_elements', function ( $html ) {
	return $html . '<div class="icd-hp" aria-hidden="true"><label>אין למלא שדה זה <input type="text" name="icd-fax" value="" tabindex="-1" autocomplete="off"></label></div>';
} );
add_filter( 'wpcf7_spam', function ( $spam, $submission = null ) {
	if ( $spam || empty( $_POST['icd-fax'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return $spam;
	}
	if ( is_object( $submission ) && method_exists( $submission, 'add_spam_log' ) ) {
		$submission->add_spam_log( array( 'agent' => 'icdigit', 'reason' => 'Hidden field was filled in.' ) );
	}
	return true;
}, 10, 2 );

/* If Contact Form 7 is ever switched off, show contact details instead of a raw shortcode. */
add_action( 'init', function () {
	if ( shortcode_exists( 'contact-form-7' ) ) {
		return;
	}
	add_shortcode( 'contact-form-7', function () {
		$phone = icd_business( 'phone' );
		$email = icd_business( 'email' );
		return sprintf( '<p>אפשר להתקשר <a href="tel:%1$s">%2$s</a> או לכתוב ל-<a href="mailto:%3$s">%3$s</a>.</p>', esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ), esc_html( $phone ), esc_attr( $email ) );
	} );
}, 99 );
