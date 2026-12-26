<?php
/** Only explicitly approved field names may participate in public search. */
defined( 'ABSPATH' ) || exit;

class Search_Anything_Anywhere_ACF_Search {
	public static function public_keys( $input ): array {
		$keys = array();
		$names = is_string( $input ) ? explode( ',', $input ) : (array) $input;
		foreach ( $names as $key ) {
			if ( ! is_string( $key ) ) {
				continue;
			}
			$key = trim( $key );
			if ( preg_match( '/^[a-zA-Z0-9][a-zA-Z0-9_-]{0,254}$/D', $key ) && ! is_protected_meta( $key, 'post' ) ) {
				$keys[] = $key;
			}
		}
		return array_values( array_unique( $keys ) );
	}

	/** Match exact keys, even on case-insensitive database collations. */
	public static function match_sql( array $keys, string $like ): string {
		global $wpdb;

		$slots = implode( ', ', array_fill( 0, count( $keys ), '%s' ) );
		return $wpdb->prepare(
			"EXISTS (SELECT 1 FROM {$wpdb->postmeta} saa_meta
				WHERE saa_meta.post_id = {$wpdb->posts}.ID
				AND BINARY saa_meta.meta_key IN ($slots)
				AND saa_meta.meta_value LIKE %s)",
			array_merge( $keys, array( $like ) )
		);
	}
}
