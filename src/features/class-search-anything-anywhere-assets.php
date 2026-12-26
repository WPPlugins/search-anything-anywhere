<?php
defined( 'ABSPATH' ) || exit;

class Search_Anything_Anywhere_Assets {
	/** Called only when the plugin actually renders a search form. */
	public static function enqueue( bool $needs_script ): void {
		wp_enqueue_style(
			'search-anything-anywhere-style',
			SEARCH_ANYTHING_ANYWHERE_URI . 'assets/css/style.css',
			array(),
			SEARCH_ANYTHING_ANYWHERE_VERSION
		);
		if ( $needs_script ) {
			wp_enqueue_script(
				'search-anything-anywhere-script',
				plugins_url( 'build/search-anything-anywhere.js', dirname( __DIR__ ) ),
				array(),
				SEARCH_ANYTHING_ANYWHERE_VERSION,
				true
			);
		}
	}
}
