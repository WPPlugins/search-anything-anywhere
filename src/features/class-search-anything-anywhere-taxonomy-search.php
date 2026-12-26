<?php
/** Match term names through the term taxonomy table. */
defined( 'ABSPATH' ) || exit;

class Search_Anything_Anywhere_Taxonomy_Search {
	public static function match_sql( array $taxonomies, string $like ): string {
		global $wpdb;

		$slots = implode( ', ', array_fill( 0, count( $taxonomies ), '%s' ) );
		return $wpdb->prepare(
			"EXISTS (SELECT 1 FROM {$wpdb->term_relationships} saa_rel
				INNER JOIN {$wpdb->term_taxonomy} saa_tax ON saa_tax.term_taxonomy_id = saa_rel.term_taxonomy_id
				INNER JOIN {$wpdb->terms} saa_term ON saa_term.term_id = saa_tax.term_id
				WHERE saa_rel.object_id = {$wpdb->posts}.ID
				AND saa_tax.taxonomy IN ($slots)
				AND saa_term.name LIKE %s)",
			array_merge( $taxonomies, array( $like ) )
		);
	}
}
