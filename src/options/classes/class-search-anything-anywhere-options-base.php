<?php
/**
 * Base class for Search Anything Anywhere Options classes.
 *
 * Provides shared functionality like debug logging and field rendering.
 */
abstract class Search_Anything_Anywhere_Options_Base {
	/**
	 * Reset options to defaults.
	 */
	abstract public function reset_options(): void;

	/**
	 * Register settings for the tab.
	 */
	abstract public function register_settings(): void;
}
