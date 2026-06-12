<?php
/**
 * Native theme updates from GitHub Releases (no plugin needed).
 *
 * How it works:
 * - style.css declares `Update URI: https://github.com/OWNER/REPO`.
 * - WordPress fires the `update_themes_github.com` filter on its normal
 *   update checks; we answer it from the GitHub "latest release" API
 *   (cached 12h in a transient).
 * - When the release tag (e.g. v1.2.0) is newer than the installed Version,
 *   wp-admin shows the standard update notice, and the Themes screen
 *   auto-update toggle works too.
 * - The downloadable package is the release asset named `yestheme.zip`
 *   (built by .github/workflows/release.yml so the zip contains a proper
 *   `yestheme/` folder).
 *
 * Private repositories: define( 'YESTHEME_GITHUB_TOKEN', 'ghp_...' ) in
 * wp-config.php; the token is attached to GitHub API requests only.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parse "owner/repo" out of the theme's Update URI header.
 *
 * @return string Empty when not configured for GitHub.
 */
function yestheme_update_repo() {
	$uri = wp_get_theme( get_template() )->get( 'UpdateURI' );
	if ( $uri && preg_match( '#github\.com/([^/]+/[^/?\#]+)#i', $uri, $m ) ) {
		return trim( $m[1], '/' );
	}
	return '';
}

/**
 * GitHub API request headers (token optional, for private repos).
 *
 * @param string $accept Accept header value.
 * @return array
 */
function yestheme_github_headers( $accept = 'application/vnd.github+json' ) {
	$headers = array( 'Accept' => $accept );
	if ( defined( 'YESTHEME_GITHUB_TOKEN' ) && YESTHEME_GITHUB_TOKEN ) {
		$headers['Authorization'] = 'Bearer ' . YESTHEME_GITHUB_TOKEN;
	}
	return $headers;
}

/**
 * Answer WordPress's update check for this theme.
 *
 * @param array|false $update     Update data or false.
 * @param array       $theme_data Theme headers.
 * @param string      $stylesheet Theme stylesheet slug being checked.
 * @return array|false
 */
function yestheme_check_for_update( $update, $theme_data, $stylesheet ) {
	if ( get_template() !== $stylesheet ) {
		return $update;
	}
	$repo = yestheme_update_repo();
	if ( ! $repo ) {
		return $update;
	}

	$cached = get_transient( 'yestheme_update_check' );
	if ( false === $cached ) {
		$response = wp_remote_get(
			'https://api.github.com/repos/' . $repo . '/releases/latest',
			array(
				'timeout' => 8,
				'headers' => yestheme_github_headers(),
			)
		);
		$cached = array( 'version' => '' );
		if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
			$release = json_decode( wp_remote_retrieve_body( $response ), true );
			$version = ltrim( (string) ( $release['tag_name'] ?? '' ), 'vV' );
			$package = '';
			foreach ( (array) ( $release['assets'] ?? array() ) as $asset ) {
				if ( 'yestheme.zip' === ( $asset['name'] ?? '' ) ) {
					// The asset API URL works for public and private repos
					// (with the octet-stream Accept header, see filter below).
					$package = $asset['url'];
					break;
				}
			}
			if ( $version && $package ) {
				$cached = array(
					'version' => $version,
					'package' => $package,
					'url'     => (string) ( $release['html_url'] ?? 'https://github.com/' . $repo ),
				);
			}
		}
		set_transient( 'yestheme_update_check', $cached, 12 * HOUR_IN_SECONDS );
	}

	if ( empty( $cached['version'] ) || ! version_compare( $cached['version'], $theme_data['Version'], '>' ) ) {
		return $update;
	}

	return array(
		'theme'        => $stylesheet,
		'new_version'  => $cached['version'],
		'url'          => $cached['url'],
		'package'      => $cached['package'],
		'requires'     => $theme_data['RequiresWP'] ?? '6.5',
		'requires_php' => $theme_data['RequiresPHP'] ?? '8.1',
	);
}
add_filter( 'update_themes_github.com', 'yestheme_check_for_update', 10, 3 );

/**
 * When WordPress downloads the package from the GitHub asset API, it must
 * send Accept: application/octet-stream (plus the token for private repos).
 *
 * @param array  $args Request args.
 * @param string $url  Request URL.
 * @return array
 */
function yestheme_github_download_args( $args, $url ) {
	if ( 0 === strpos( $url, 'https://api.github.com/repos/' ) && false !== strpos( $url, '/releases/assets/' ) ) {
		$args['headers'] = array_merge(
			(array) ( $args['headers'] ?? array() ),
			yestheme_github_headers( 'application/octet-stream' )
		);
	}
	return $args;
}
add_filter( 'http_request_args', 'yestheme_github_download_args', 10, 2 );
