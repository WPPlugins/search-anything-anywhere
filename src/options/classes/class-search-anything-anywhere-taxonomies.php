<?php
/**
 * Taxonomies settings for the Search Anything Anywhere plugin.
 */
class Search_Anything_Anywhere_Taxonomies extends Search_Anything_Anywhere_Options_Base {
	/**
	 * Default taxonomy filters.
	 *
	 * @var array<string,bool>
	 */
	private array $default_taxonomy_filters = array( 'category' => true );

	/**
	 * Default taxonomy priority order.
	 *
	 * @var array<string>
	 */
	private array $default_taxonomy_priority = array( 'category' );

	/**
	 * Constructor.
	 */
	public function __construct() {
	}

	/**
	 * Get the default taxonomy filters.
	 *
	 * @return array<string,bool>
	 */
	public function get_default_taxonomy_filters(): array {
		$default_taxonomy_filters = $this->default_taxonomy_filters;
		return $default_taxonomy_filters;
	}

	/**
	 * Get the default taxonomy priority order.
	 *
	 * @return array<string>
	 */
	public function get_default_taxonomy_priority(): array {
		$default_taxonomy_priority = $this->default_taxonomy_priority;
		return $default_taxonomy_priority;
	}

	/**
	 * Register settings for the Taxonomies options.
	 */
	public function register_settings(): void {
		add_settings_section(
			'search_anything_anywhere_taxonomy_filters',
			__( 'Taxonomy Filters', 'search-anything-anywhere' ),
			function () {
				echo '<p class="description">' . esc_html__( 'Select which taxonomies to display as filters in the search form.', 'search-anything-anywhere' ) . '</p>';
			},
			'search_anything_anywhere_options'
		);

		add_settings_field(
			'search_anything_anywhere_taxonomy_filters_list',
			__( 'Available Taxonomies', 'search-anything-anywhere' ),
			array( $this, 'render_taxonomy_filters' ),
			'search_anything_anywhere_options',
			'search_anything_anywhere_taxonomy_filters'
		);

		add_settings_section(
			'search_anything_anywhere_taxonomy_priority',
			__( 'Taxonomy Priority Order', 'search-anything-anywhere' ),
			function () {
				echo '<p class="description">' . esc_html__( 'Set the priority order for taxonomies. This order determines which taxonomy is assigned to a term when multiple taxonomies might contain the same term slug, ensuring unambiguous parsing in search queries. This order will be applied only when Friendly URLs are enabled in the General tab.', 'search-anything-anywhere' ) . '</p>';
			},
			'search_anything_anywhere_options'
		);

		add_settings_field(
			'search_anything_anywhere_taxonomy_priority_list',
			__( 'Taxonomy Priority Order', 'search-anything-anywhere' ),
			array( $this, 'render_taxonomy_priority' ),
			'search_anything_anywhere_options',
			'search_anything_anywhere_taxonomy_priority'
		);

		wp_enqueue_style(
			'search-anything-anywhere-options-css',
			plugins_url( '../assets/css/options.css', __FILE__ ),
			array(),
			SEARCH_ANYTHING_ANYWHERE_VERSION
		);

		wp_enqueue_script(
			'search-anything-anywhere-taxonomies-js',
			plugins_url( '../assets/js/taxonomies.js', __FILE__ ),
			array( 'jquery', 'jquery-ui-sortable' ),
			SEARCH_ANYTHING_ANYWHERE_VERSION,
			true
		);

		wp_localize_script(
			'search-anything-anywhere-taxonomies-js',
			'searchAnythingAnywhereTaxonomies',
			array(
				'nonce'    => wp_create_nonce( 'search_anything_anywhere_taxonomies_nonce' ),
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'debug'    => ! empty( get_option( 'search_anything_anywhere_miscellaneous_options', array() )['enable_debug_logging'] ),
			)
		);
	}

	/**
	 * Render the taxonomy filters settings.
	 */
	public function render_taxonomy_filters(): void {
		$options    = get_option( 'search_anything_anywhere_taxonomy_filters', $this->default_taxonomy_filters );
		$taxonomies = get_taxonomies( array( 'public' => true, 'publicly_queryable' => true ), 'objects' );
		foreach ( $taxonomies as $taxonomy ) {
			$taxonomy_name = esc_attr( $taxonomy->name );
			$checked       = checked( 1, isset( $options[ $taxonomy->name ] ) ? $options[ $taxonomy->name ] : 0, false );
			$label_name    = esc_html( $taxonomy->labels->name );
			$label_machine = esc_html( $taxonomy->name );
			?>
			<input type="hidden" name="search_anything_anywhere_taxonomy_filters[<?php echo wp_kses_post( $taxonomy_name ); ?>]" value="0">
			<label>
				<input type="checkbox" name="search_anything_anywhere_taxonomy_filters[<?php echo wp_kses_post( $taxonomy_name ); ?>]" value="1" <?php echo wp_kses_post( $checked ); ?>>
				<?php echo wp_kses_post( $label_name ); ?> (<?php echo wp_kses_post( $label_machine ); ?>)
			</label>
			<br>
			<?php
		}
	}

	/**
	 * Render the taxonomy priority order settings.
	 */
	public function render_taxonomy_priority(): void {
		$taxonomy_filters  = self::public_filters();
		$taxonomy_priority = get_option( 'search_anything_anywhere_taxonomy_priority', $this->get_default_taxonomy_priority() );
		$priority          = ! empty( $taxonomy_priority ) ? $taxonomy_priority : array_keys( $taxonomy_filters );
		$taxonomies        = get_taxonomies( array( 'public' => true, 'publicly_queryable' => true ), 'objects' );

		if ( ! empty( $taxonomy_filters ) && array_filter( $taxonomy_filters ) ) {
			echo '<ul id="taxonomy-priority-list">';
			$used_taxonomies = array();
			foreach ( $priority as $taxonomy ) {
				if ( isset( $taxonomy_filters[ $taxonomy ] ) && $taxonomy_filters[ $taxonomy ] && isset( $taxonomies[ $taxonomy ] ) ) {
					echo '<li data-taxonomy="' . esc_attr( $taxonomy ) . '">' . esc_html( $taxonomies[ $taxonomy ]->labels->name ) . ' (' . esc_html( $taxonomy ) . ')</li>';
					$used_taxonomies[] = $taxonomy;
				}
			}
			foreach ( $taxonomy_filters as $taxonomy => $enabled ) {
				if ( $enabled && ! in_array( $taxonomy, $used_taxonomies, true ) && isset( $taxonomies[ $taxonomy ] ) ) {
					echo '<li data-taxonomy="' . esc_attr( $taxonomy ) . '">' . esc_html( $taxonomies[ $taxonomy ]->labels->name ) . ' (' . esc_html( $taxonomy ) . ')</li>';
					$used_taxonomies[] = $taxonomy;
				}
			}
			echo '</ul>';
			echo '<input type="hidden" name="search_anything_anywhere_taxonomy_priority[taxonomy_priority]" id="taxonomy-priority-field" value="' . esc_attr( wp_json_encode( $used_taxonomies ) ) . '">';
			echo '<p>' . esc_html__( 'Drag and drop to reorder taxonomies.', 'search-anything-anywhere' ) . '</p>';
		} else {
			echo '<p>' . esc_html__( 'No taxonomies are enabled. Please select taxonomies above to configure priority.', 'search-anything-anywhere' ) . '</p>';
		}
	}

	/** Keep only taxonomies that can still be shown on the front end. */
	public static function public_filters(): array {
		$filters = get_option( 'search_anything_anywhere_taxonomy_filters', array( 'category' => true ) );
		return array_intersect_key( (array) $filters, get_taxonomies( array( 'public' => true, 'publicly_queryable' => true ) ) );
	}

	/** A missing field is different from a form containing all unchecked boxes. */
	public function sanitize_taxonomy_filters( $input ): array {
		if ( ! is_array( $input ) ) {
			return self::public_filters();
		}

		$filters = array();
		foreach ( get_taxonomies( array( 'public' => true, 'publicly_queryable' => true ) ) as $name ) {
			$filters[ $name ] = in_array( $input[ $name ] ?? null, array( true, 1, '1' ), true );
		}
		return $filters;
	}

	/**
	 * The Settings API saves filters before priority. Use the saved option so
	 * programmatic updates and repeat sanitization work without form globals.
	 */
	public function sanitize_taxonomy_priority( $input ): array {
		$enabled = array_keys( array_filter( self::public_filters() ) );
		$order   = is_array( $input ) ? ( $input['taxonomy_priority'] ?? $input ) : $input;
		if ( is_string( $order ) ) {
			$order = json_decode( $order, true );
		}
		if ( ! is_array( $order ) || ! $order || array_values( $order ) !== $order || array_filter( $order, 'is_string' ) !== $order ) {
			$order = get_option( 'search_anything_anywhere_taxonomy_priority', $this->default_taxonomy_priority );
		}

		$priority = array();
		foreach ( array_merge( (array) $order, $enabled ) as $name ) {
			if ( in_array( $name, $enabled, true ) && ! in_array( $name, $priority, true ) ) {
				$priority[] = $name;
			}
		}
		return $priority;
	}

	public function reset_options(): void {
		update_option( 'search_anything_anywhere_taxonomy_filters', $this->default_taxonomy_filters );
		update_option( 'search_anything_anywhere_taxonomy_priority', $this->default_taxonomy_priority );
	}
}
