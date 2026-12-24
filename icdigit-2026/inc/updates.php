<?php
/**
 * Theme updates from the site's own public GitHub repository.
 *
 * version.json on the main branch names the current version, for example {"version":"1.6.1"},
 * and releases/icdigit-2026-1.6.1.zip holds it. WordPress then offers it like any other update.
 * The repository is fixed here on purpose: a site login alone cannot point it elsewhere.
 */
defined( 'ABSPATH' ) || exit;

const ICD_UPDATE_REPO = 'ira1203/icdigit-theme'; // owner/name.

/* The hook name carries the host of "Update URI" in style.css. */
add_filter( 'update_themes_www.icdigit.com', function ( $update, $data, $stylesheet ) {
	if ( ! ICD_UPDATE_REPO || 'icdigit-2026' !== $stylesheet ) {
		return $update;
	}
	$raw = 'https://raw.githubusercontent.com/' . ICD_UPDATE_REPO . '/main/';
	$res = wp_remote_get( $raw . 'version.json', array( 'timeout' => 8, 'user-agent' => 'WordPress' ) );
	if ( 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return $update;
	}
	$info    = json_decode( wp_remote_retrieve_body( $res ), true );
	$version = is_array( $info ) ? ( $info['version'] ?? '' ) : '';
	if ( ! is_string( $version ) || ! preg_match( '/^\d+\.\d+\.\d+\z/', $version ) ) {
		return $update;
	}
	return array(
		'theme'        => $stylesheet,
		'version'      => $version,
		'url'          => 'https://github.com/' . ICD_UPDATE_REPO,
		'package'      => $raw . 'releases/icdigit-2026-' . $version . '.zip',
		'requires'     => $data['RequiresWP'] ?? '',
		'requires_php' => $data['RequiresPHP'] ?? '',
	);
}, 10, 3 );
