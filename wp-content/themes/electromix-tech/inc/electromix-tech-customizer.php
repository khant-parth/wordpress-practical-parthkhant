<?php
/**
 * Daily Mart Theme Customizer.
 *
 * @package Daily Mart 
 */

 if ( ! class_exists( 'ELECTROMIX_TECH__Customizer' ) ) {

	/**
	 * Customizer Loader
	 *
	 * @since 1.0.0
	 */
	class ELECTROMIX_TECH__Customizer {

		/**
		 * Instance
		 *
		 * @access private
		 * @var object
		 */
		private static $instance;

		/**
		 * Initiator
		 */
		public static function get_instance() {
			if ( ! isset( self::$instance ) ) {
				self::$instance = new self;
			}
			return self::$instance;
		}

		/**
		 * Constructor
		 */
		public function __construct() {
			/**
			 * Customizer
			 */
			add_action( 'admin_enqueue_scripts',array( $this, 'electromix_tech_admin_script' ) );
		}
		
		
		/**
		 * Admin Script
		 */
		function electromix_tech_admin_script() {
			wp_enqueue_script( 'electromix-tech-customizer-section-script', get_stylesheet_directory_uri() . '/assets/js/customizer-section.js', array( 'jquery' ), '', true );
		}
	}
}// End if().

/**
 *  Kicking this off by calling 'get_instance()' method
 */
ELECTROMIX_TECH__Customizer::get_instance();