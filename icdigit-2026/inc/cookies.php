<?php
/**
 * Cookie notice, shown once per visit until "הבנתי" is pressed (see notice() in assets/theme.js).
 * The text is the "הודעת עוגיות" template part, editable in the Site Editor.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'wp_footer', function () {
	/* Never show two notices: wait until the "Cookies and Content Security Policy" plugin is off. */
	if ( function_exists( 'get_cacsp_options' ) ) {
		return;
	}
	$reading = is_page( array( 'privacy-policy', 'terms', 'accessibility-statement' ) );
	echo '<div class="cookie-notice" role="dialog" aria-label="הודעה על שימוש בעוגיות"' . ( $reading ? ' data-reading' : '' ) . ' hidden><div class="cookie-bar" tabindex="-1">';
	block_template_part( 'cookie-notice' );
	echo '</div></div>';
}, 5 );
