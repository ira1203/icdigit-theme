<?php
/**
 * Loading speed: fewer files before the first paint, smaller pictures, reCAPTCHA only when a form is used.
 */
defined( 'ABSPATH' ) || exit;

/*
 * WordPress prints small stylesheets inside the page when it knows their path. The host serves files over HTTP/1.1,
 * where every separate stylesheet delays the first paint.
 */
add_action( 'wp_enqueue_scripts', function () {
	/* Block themes build the page before the head, so it is already known whether it holds a form. */
	if ( empty( $GLOBALS['icd_has_form'] ) ) {
		foreach ( array( 'contact-form-7', 'contact-form-7-rtl' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
		wp_dequeue_script( 'contact-form-7' );
	}
	$files = array(
		'icdigit-2026'       => get_theme_file_path( 'style.css' ),
		'contact-form-7'     => WP_PLUGIN_DIR . '/contact-form-7/includes/css/styles.css',
		'contact-form-7-rtl' => WP_PLUGIN_DIR . '/contact-form-7/includes/css/styles-rtl.css',
		'ea11y-skip-link'    => WP_PLUGIN_DIR . '/pojo-accessibility/assets/build/skip-link.css',
	);
	foreach ( $files as $handle => $path ) {
		if ( wp_style_is( $handle ) && is_readable( $path ) ) {
			wp_style_add_data( $handle, 'path', $path );
		}
	}
}, 100 );
add_filter( 'styles_inline_size_limit', function ( $limit ) {
	return max( (int) $limit, 150000 );
} );

/* The accessibility widget's fonts are needed only once its panel opens: load them without holding up the page. */
add_filter( 'style_loader_tag', function ( $tag, $handle ) {
	if ( 'ea11y-widget-fonts' !== $handle || is_admin() ) {
		return $tag;
	}
	$late = preg_replace( '/\smedia=([\'"])all\1/', ' media="print" onload="this.media=\'all\'"', $tag, 1, $done );
	return $done ? $late . '<noscript>' . trim( $tag ) . "</noscript>\n" : $tag;
}, 10, 2 );

/* The accessibility widget comes from another server. "defer" lets the page finish first; the widget works the same. */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'ea11y-widget' !== $handle || preg_match( '/\s(defer|async)[\s>=]/', $tag ) ) {
		return $tag;
	}
	return str_replace( ' src=', ' defer src=', $tag );
}, 10, 2 );

/* assets/theme.js loads reCAPTCHA when a visitor starts using a form (see recaptcha() there). */
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_script( 'wpcf7-recaptcha' );
	wp_dequeue_script( 'google-recaptcha' );
}, 100 );

/* The brush ring behind the title is the largest thing on the first screen, but it is only named in the CSS. */
add_action( 'wp_head', function () {
	if ( is_page_template( array( 'landing', 'page-blank' ) ) ) {
		return;
	}
	/* The same address as in the inlined CSS, or the browser would fetch it twice. */
	printf( '<link rel="preload" href="%s" as="image" type="image/webp" fetchpriority="high">' . "\n", esc_url( get_theme_file_uri( 'assets/img/ring.webp' ) ) );
}, 2 );

/** srcset for a theme picture that has smaller copies: name.webp, name-480w.webp and so on. */
function icd_srcset( $file, $full, $widths ) {
	$set = array();
	foreach ( $widths as $w ) {
		$set[] = get_theme_file_uri( "$file-{$w}w.webp" ) . " {$w}w";
	}
	$set[] = get_theme_file_uri( "$file.webp" ) . " {$full}w";
	return implode( ', ', $set );
}

/* A card-sized copy of every new picture. */
add_action( 'after_setup_theme', function () {
	add_image_size( 'icd-card', 480 );
} );

/* Cards in a grid are far narrower than the screen: tell the browser, so it picks a smaller file. */
add_filter( 'render_block_core/query', function ( $html, $block ) {
	$class = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
	if ( false === strpos( $class, ' works ' ) ) {
		return $html;
	}
	$lead = false !== strpos( $class, ' is-lead ' );
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( array( 'tag_name' => 'img', 'class_name' => 'wp-post-image' ) ) ) {
		/* On the home page the cards start far below the first screen. */
		if ( is_front_page() ) {
			$tags->set_attribute( 'loading', 'lazy' );
		}
		$auto = 'lazy' === $tags->get_attribute( 'loading' ) ? 'auto, ' : '';
		$tags->set_attribute( 'sizes', $auto . '(max-width: 559px) 92vw, (max-width: 899px) 46vw, ' . ( $lead ? '820px' : '400px' ) );
		$lead = false;
	}
	return $tags->get_updated_html();
}, 10, 2 );
