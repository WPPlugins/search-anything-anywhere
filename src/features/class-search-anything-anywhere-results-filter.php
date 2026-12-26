<?php

/**
 * Filter search results to hide posts without featured images
 *
 * @package Search_Anything_Anywhere
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Search_Anything_Anywhere_Results_Filter {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'pre_get_posts', array( $this, 'filter_search_results' ) );
	}

	/**
	 * Filter search results to exclude posts without featured images.
	 *
	 * @param WP_Query $query The current query object.
	 */
	public function filter_search_results( $query ) {
		// Only modify public-facing queries that are main query
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		// Apply filter to search results
		if ( $query->is_search() ) {
			$clauses = array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) );
			if ( $query->get( 'meta_query' ) ) {
				$clauses[] = $query->get( 'meta_query' );
			}
			$query->set( 'meta_query', $clauses );
		}
	}
}
