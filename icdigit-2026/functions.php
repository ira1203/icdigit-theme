<?php
/**
 * ICDigit 2026: block theme setup.
 */
defined( 'ABSPATH' ) || exit;

require __DIR__ . '/inc/business.php';
require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/demo.php';
require __DIR__ . '/inc/forms.php';
require __DIR__ . '/inc/project.php';
require __DIR__ . '/inc/cookies.php';
require __DIR__ . '/inc/links.php';
require __DIR__ . '/inc/speed.php';
require __DIR__ . '/inc/updates.php';

add_action( 'after_setup_theme', function () {
	add_editor_style( array( 'style.css', 'editor.css' ) );
	add_post_type_support( 'page', 'excerpt' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'icdigit-2026', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'icdigit-2026', get_theme_file_uri( 'assets/theme.js' ), array(), wp_get_theme()->get( 'Version' ), array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

/* Preload the Hebrew font so headings do not shift. */
add_action( 'wp_head', function () {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/google-sans-hebrew.woff2' ) ) );
}, 2 );

/* Section backgrounds, selectable in the editor sidebar under "Styles". */
add_action( 'init', function () {
	foreach ( array( 'leaf' => 'רקע ירוק', 'ink' => 'רקע כהה', 'mist' => 'רקע בהיר' ) as $name => $label ) {
		register_block_style( 'core/group', array( 'name' => $name, 'label' => $label ) );
	}
	register_block_pattern_category( 'icdigit', array( 'label' => 'ICDigit' ) );
} );

/** Is this category "portfolio" or one of its children? */
function icd_is_portfolio_term( $term ) {
	$root = get_category_by_slug( 'portfolio' );
	return $root && $term && ( (int) $term->term_id === (int) $root->term_id || cat_is_ancestor_of( $root, $term ) );
}

/** Is this post a portfolio project? */
function icd_is_project( $post = null ) {
	foreach ( (array) get_the_category( $post ? $post : get_queried_object_id() ) as $term ) {
		if ( icd_is_portfolio_term( $term ) ) {
			return true;
		}
	}
	return false;
}

/* All portfolio categories share one archive template; projects get their own single template. */
add_filter( 'category_template_hierarchy', function ( $templates ) {
	if ( icd_is_portfolio_term( get_queried_object() ) ) {
		array_unshift( $templates, 'category-portfolio.php' );
	}
	return $templates;
} );
add_filter( 'single_template_hierarchy', function ( $templates ) {
	if ( is_singular( 'post' ) && icd_is_project() ) {
		array_unshift( $templates, 'single-project.php' );
	}
	return $templates;
} );

/* The posts page lists guides only; projects live in the portfolio. */
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$guides = get_category_by_slug( 'guides' );
		if ( $guides ) {
			$query->set( 'cat', $guides->term_id );
		}
	}
	if ( $query->is_home() || $query->is_category() ) {
		$query->set( 'posts_per_page', 12 );
	}
} );


/* "More projects" and "More guides" never repeat the post being read. */
add_filter( 'query_loop_block_query_vars', function ( $vars ) {
	if ( is_singular( 'post' ) ) {
		$vars['post__not_in'] = array( get_queried_object_id() );
	}
	return $vars;
} );

/* Mark the current page in menus. */
add_filter( 'render_block', function ( $html, $block ) {
	if ( ! in_array( $block['blockName'], array( 'core/navigation-link', 'core/navigation-submenu' ), true ) || empty( $block['attrs']['url'] ) ) {
		return $html;
	}
	$here = trailingslashit( rawurldecode( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ) ) );
	$link = trailingslashit( rawurldecode( (string) wp_parse_url( $block['attrs']['url'], PHP_URL_PATH ) ) );
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $here === $link && $tags->next_tag( array( 'class_name' => 'wp-block-navigation-item__content' ) ) ) {
		$tags->set_attribute( 'aria-current', 'page' );
		return $tags->get_updated_html();
	}
	return $html;
}, 10, 2 );

/* The moving wall is the first thing people see: never lazy-load it. */
add_filter( 'render_block_core/image', function ( $html ) {
	if ( false === strpos( $html, '/assets/img/site-' ) ) {
		return $html;
	}
	static $n = 0;
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'width', '900' );
		$tags->set_attribute( 'height', '600' );
		$tags->set_attribute( 'loading', 'eager' );
		if ( preg_match( '~/(assets/img/site-[a-z]+)\.webp~', (string) $tags->get_attribute( 'src' ), $file ) && is_readable( get_theme_file_path( $file[1] . '-480w.webp' ) ) ) {
			$tags->set_attribute( 'srcset', icd_srcset( $file[1], 900, array( 480, 720 ) ) );
			$tags->set_attribute( 'sizes', '(max-width: 899px) 56vw, max(360px, 30vw)' );
		}
		if ( ++$n < 3 ) {
			$tags->set_attribute( 'fetchpriority', 'high' );
		}
	}
	return $tags->get_updated_html();
}, 20 );

/* Breadcrumbs: projects sit under the portfolio, guides under one "guides" item. */
add_filter( 'block_core_breadcrumbs_items', function ( $items ) {
	if ( ! is_singular( 'post' ) ) {
		return $items;
	}
	$posts_page = get_permalink( (int) get_option( 'page_for_posts' ) );
	$project    = icd_is_project();
	$seen       = array();
	return array_values( array_filter( $items, function ( $item ) use ( $posts_page, $project, &$seen ) {
		if ( $project && isset( $item['url'] ) && $item['url'] === $posts_page ) {
			return false;
		}
		if ( isset( $seen[ $item['label'] ] ) ) {
			return false;
		}
		$seen[ $item['label'] ] = true;
		return true;
	} ) );
} );

/*
 * First activation only: switch Elementor off. While it is active it replaces page content with its own saved
 * layouts, and the new pages would not show. The plugins are not deleted and can be switched on again.
 */
add_action( 'after_switch_theme', function () {
	if ( get_option( 'icd_switched' ) ) {
		return;
	}
	update_option( 'icd_switched', time(), false );
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	deactivate_plugins( array( 'elementor-pro/elementor-pro.php', 'elementor/elementor.php' ) );
} );
