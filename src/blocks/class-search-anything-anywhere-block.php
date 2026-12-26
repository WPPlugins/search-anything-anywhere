<?php
/**
 * Search Anything Anywhere Block
 *
 * @package Search_Anything_Anywhere
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
class Search_Anything_Anywhere_Block {

	/**
	 * Register the block and its render callback.
	 */
	public function register() {
		add_action( 'init', array( $this, 'register_block' ) );
		add_filter( 'render_block_core/search', array( $this, 'render_core_search_block' ), 10, 2 );
	}

	/**
	 * Register the Search Anything Anywhere block.
	 *
	 * This block replaces the core search block with a custom search form.
	 */
	public function register_block() {
		// wp.domReady is accessed via the global in addition to the compiled imports.
		$asset_path = dirname( __DIR__, 2 ) . '/build/block-editor.asset.php';
		if ( ! is_readable( $asset_path ) ) {
			return;
		}
		$asset = require $asset_path;
		wp_register_script(
			'search-anything-anywhere-search-block',
			plugins_url( 'build/block-editor.js', dirname( __DIR__, 1 ) ),
			array_merge( $asset['dependencies'], array( 'wp-dom-ready' ) ),
			$asset['version'],
			true
		);

		// Localize block script
		wp_localize_script(
			'search-anything-anywhere-search-block',
			'searchAnythingAnywhereSettings',
			array(
				'replaceCoreSearch' => ! empty( get_option( 'search_anything_anywhere_general_options', ( new Search_Anything_Anywhere_General() )->get_default_options() )['replace_core_search'] ),
			)
		);

		// Register block style
		wp_register_style(
			'search-anything-anywhere-search-block-style',
			SEARCH_ANYTHING_ANYWHERE_URI . 'assets/css/style.css',
			array(),
			SEARCH_ANYTHING_ANYWHERE_VERSION
		);

		// Register the block type
		register_block_type(
			SEARCH_ANYTHING_ANYWHERE_PATH . 'blocks/search-anything-anywhere/block.json',
			array(
				'render_callback' => array( $this, 'render_search_anything_anywhere_search_block' ),
			)
		);
	}

	/** Count published, unprotected posts in this scope without loading individual posts. */
	private function get_term_counts( string $taxonomy, array $post_types ): array {
		global $wpdb;

		$types = get_taxonomy( $taxonomy )->object_type;
		if ( array( 'any' ) !== $post_types ) {
			$types = array_intersect( $types, $post_types );
		}
		$types = array_filter( array_intersect( $types, get_post_types( array( 'exclude_from_search' => false ) ) ), 'is_post_type_viewable' );
		if ( ! $types ) {
			return array();
		}
		sort( $types );
		$key    = 'search_anything_anywhere_term_counts_v2_' . md5( wp_json_encode( array( $taxonomy, $types ) ) );
		$counts = get_transient( $key );
		if ( is_array( $counts ) ) {
			return $counts;
		}

		$slots = implode( ', ', array_fill( 0, count( $types ), '%s' ) );
		$rows  = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT tt.term_id, COUNT(*) AS total
				FROM {$wpdb->term_taxonomy} tt
				INNER JOIN {$wpdb->term_relationships} tr ON tr.term_taxonomy_id = tt.term_taxonomy_id
				INNER JOIN {$wpdb->posts} p ON p.ID = tr.object_id
				WHERE tt.taxonomy = %s AND p.post_type IN ($slots)
				AND p.post_status = 'publish' AND p.post_password = ''
				GROUP BY tt.term_id",
				array_merge( array( $taxonomy ), $types )
			)
		);
		if ( $wpdb->last_error ) {
			return array();
		}
		$counts = array_map( 'intval', wp_list_pluck( $rows, 'total', 'term_id' ) );
		set_transient( $key, $counts, ( new Search_Anything_Anywhere_Cache() )->get_cache_duration() );
		if ( wp_using_ext_object_cache() ) {
			$keys = get_option( 'search_anything_anywhere_transient_keys', array() );
			if ( ! in_array( $key, $keys, true ) ) {
				$keys[] = $key;
				update_option( 'search_anything_anywhere_transient_keys', $keys, false );
			}
		}
		return $counts;
	}

	/**
	 * Render the Search Anything Anywhere search block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Rendered block HTML.
	 */
	public function render_core_search_block( $block_content, $block ): string {
		$options = get_option(
			'search_anything_anywhere_general_options',
			( new Search_Anything_Anywhere_General() )->get_default_options()
		);
		if ( empty( $options['replace_core_search'] ) ) {
			return $block_content;
		}

		Search_Anything_Anywhere::debug_log( 'render_block', 'Replacing core/search block with search-anything-anywhere/search-form' );

		$attributes = $block['attrs'] ?? array();
		return $this->render_search_anything_anywhere_search_block(
			array(
				'placeholder' => $attributes['placeholder'] ?? '',
			)
		);
	}

	/**
	 * Render the Search Anything Anywhere search block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string Rendered block HTML.
	 */
	public function render_search_anything_anywhere_search_block( $attributes ) {
		$general_options       = get_option(
			'search_anything_anywhere_general_options',
			( new Search_Anything_Anywhere_General() )->get_default_options()
		);
		$display_options       = get_option(
			'search_anything_anywhere_display_options',
			( new Search_Anything_Anywhere_Display() )->get_default_options()
		);
		$miscellaneous_options = get_option(
			'search_anything_anywhere_miscellaneous_options',
			( new Search_Anything_Anywhere_Miscellaneous() )->get_default_options()
		);

		// Determine current post type(s).
		$current_post_types = array( 'any' );
		$archive_term       = is_tax() || is_category() || is_tag() ? get_queried_object() : null;
		if ( is_search() && is_array( get_query_var( 'post_type' ) ) ) {
			$current_post_types = array_values( array_intersect( get_query_var( 'post_type' ), get_post_types( array( 'public' => true ) ) ) );
		} elseif ( is_post_type_archive() && get_queried_object() instanceof WP_Post_Type ) {
			$current_post_types = array( get_queried_object()->name );
		} elseif ( is_home() ) {
			$selected           = (array) ( $miscellaneous_options['homepage_post_types'] ?? array() );
			$current_post_types = array_values( array_intersect( $selected, get_post_types( array( 'public' => true ) ) ) );
			if ( ! $current_post_types ) {
				$current_post_types = array( 'post' );
			}
		} elseif ( $archive_term instanceof WP_Term ) {
			$current_post_types = array_values( array_filter( get_taxonomy( $archive_term->taxonomy )->object_type, 'is_post_type_viewable' ) );
		} elseif ( is_search() && is_string( get_query_var( 'post_type' ) ) && post_type_exists( get_query_var( 'post_type' ) ) ) {
			$current_post_types = array( get_query_var( 'post_type' ) );
		}

		if ( ! $current_post_types ) {
			$current_post_types = array( 'any' );
		}

		// Set placeholder
		$placeholder = ! empty( $attributes['placeholder'] ) ? $attributes['placeholder'] : 'Search...';
		if ( 'Search...' === $placeholder && ! empty( $display_options['context_aware_placeholder'] ) && 1 === count( $current_post_types ) && 'any' !== $current_post_types[0] ) {
			$post_type_obj = get_post_type_object( $current_post_types[0] );
			// translators: %s is the post type name
			$placeholder = sprintf( __( 'Search %s...', 'search-anything-anywhere' ), strtolower( $post_type_obj->labels->name ) );
		}

		$filters = array();
		if ( ! empty( $general_options['show_taxonomy_filters'] ) ) {
			$allowed = array_filter( Search_Anything_Anywhere_Taxonomies::public_filters() );
			$chosen  = Search_Anything_Anywhere_Search_Results::friendly_terms( get_query_var( 'search_anything_anywhere_taxonomies' ), $allowed );
			foreach ( $allowed as $taxonomy => $enabled ) {
				$counts = $this->get_term_counts( $taxonomy, $current_post_types );
				if ( ! $counts ) {
					continue;
				}
				$terms = get_terms(
					array(
						'taxonomy'               => $taxonomy,
						'include'                => array_keys( $counts ),
						'hide_empty'             => false,
						'orderby'                => 'name',
						'update_term_meta_cache' => false,
					)
				);
				if ( is_wp_error( $terms ) || ! $terms ) {
					continue;
				}
				// Term filters may return additional terms outside this post type.
				$terms = array_filter( $terms, static fn( $term ) => isset( $counts[ $term->term_id ] ) );
				if ( ! $terms ) {
					continue;
				}
				if ( 'count' === ( $display_options['taxonomy_filter_sort'] ?? 'count' ) ) {
					usort( $terms, static function ( $a, $b ) use ( $counts ) {
						return $counts[ $b->term_id ] <=> $counts[ $a->term_id ];
					} );
				}
				$selected = $chosen[ $taxonomy ] ?? Search_Anything_Anywhere_Search_Results::dropdown_terms( $taxonomy );
				if ( ! $selected && $archive_term instanceof WP_Term && $archive_term->taxonomy === $taxonomy ) {
					$selected[] = $archive_term->slug;
				}
				$filters[ $taxonomy ] = compact( 'terms', 'counts', 'selected' );
			}
		}

		$friendly = ! empty( $general_options['enable_friendly_urls'] ) && get_option( 'permalink_structure' );
		$reset    = home_url( '/' );
		if ( 1 === count( $current_post_types ) && 'any' !== $current_post_types[0] ) {
			$reset = get_post_type_archive_link( $current_post_types[0] ) ?: $reset;
		}
		Search_Anything_Anywhere_Assets::enqueue( $friendly || ! empty( $filters ) );
		ob_start();
		include SEARCH_ANYTHING_ANYWHERE_PATH . 'blocks/template-search-block.php';
		return ob_get_clean();
	}
}
