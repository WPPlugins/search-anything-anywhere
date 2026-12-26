<?php
/** Search form with native GET submission and optional friendly URLs. */
defined( 'ABSPATH' ) || exit;
?>
<div class="search-anything-anywhere-search-form">
	<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-anything-anywhere-search"
		<?php if ( $friendly ) : ?>data-friendly="<?php echo esc_url( home_url( '/search/' ) ); ?>"<?php endif; ?>>
		<input type="search" name="s" aria-label="<?php esc_attr_e( 'Search', 'search-anything-anywhere' ); ?>"
			placeholder="<?php echo esc_attr( $placeholder ); ?>" value="<?php echo esc_attr( get_search_query( false ) ); ?>">
		<?php foreach ( $current_post_types as $type ) : ?>
			<?php if ( 'any' !== $type ) : ?>
				<input type="hidden" name="<?php echo count( $current_post_types ) > 1 ? 'post_type[]' : 'post_type'; ?>" value="<?php echo esc_attr( $type ); ?>">
			<?php endif; ?>
		<?php endforeach; ?>
		<?php foreach ( $filters as $taxonomy => $filter ) : ?>
			<?php
			$label = get_taxonomy( $taxonomy )->labels->name;
			$total = count( array_intersect( $filter['selected'], wp_list_pluck( $filter['terms'], 'slug' ) ) );
			?>
			<details class="saa-filter">
				<summary><?php echo esc_html( $label ); ?> <span><?php echo $total ? '(' . (int) $total . ')' : ''; ?></span></summary>
				<div class="saa-options" role="group" aria-label="<?php echo esc_attr( $label ); ?>">
					<?php if ( count( $filter['terms'] ) > 8 ) : ?>
						<?php /* translators: %s is a taxonomy label. */ ?>
						<input type="search" hidden aria-label="<?php echo esc_attr( sprintf( __( 'Filter %s', 'search-anything-anywhere' ), $label ) ); ?>"
							placeholder="<?php esc_attr_e( 'Filter options', 'search-anything-anywhere' ); ?>">
						<span role="status" hidden><?php esc_html_e( 'No matching options', 'search-anything-anywhere' ); ?></span>
					<?php endif; ?>
					<?php foreach ( $filter['terms'] as $term ) : ?>
						<label>
							<input type="checkbox" name="taxonomy_<?php echo esc_attr( $taxonomy ); ?>[]" value="<?php echo esc_attr( $term->slug ); ?>"
								<?php checked( in_array( $term->slug, $filter['selected'], true ) ); ?>>
							<?php echo esc_html( $term->name ); ?>
							<?php if ( ! empty( $display_options['show_term_counts'] ) ) : ?>
								(<?php echo (int) $filter['counts'][ $term->term_id ]; ?>)
							<?php endif; ?>
						</label>
					<?php endforeach; ?>
				</div>
			</details>
		<?php endforeach; ?>
		<button type="submit"><?php esc_html_e( 'Search', 'search-anything-anywhere' ); ?></button>
		<a class="search-anything-anywhere-reset" href="<?php echo esc_url( $reset ); ?>"><?php esc_html_e( 'Reset', 'search-anything-anywhere' ); ?></a>
	</form>
</div>
