<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://https://moxcar.com
 * @since      1.0.0
 *
 * @package    Moxcar_Ai_Schema_Generator
 * @subpackage Moxcar_Ai_Schema_Generator/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Moxcar_Ai_Schema_Generator
 * @subpackage Moxcar_Ai_Schema_Generator/includes
 * @author     Moxcar Communications <gpeterson@moxcar.com>
 */
class Moxcar_Ai_Schema_Generator_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'moxcar-ai-schema-generator',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
