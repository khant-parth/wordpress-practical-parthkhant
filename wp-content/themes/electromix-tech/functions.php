<?php
/**
 * Define Theme Version
 */
define( 'ELECTROMIX_TECH_THEME_VERSION', '1.2' );

function electromix_digital_css() {
	$parent_style = 'electromix-tech-parent-style';
	wp_enqueue_style( $parent_style, get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'electromix-tech-style', get_stylesheet_uri(), array( $parent_style ));
	wp_enqueue_style( 'electromix-tech-default', get_stylesheet_directory_uri().'/assets/css/default.css');		
}
add_action( 'wp_enqueue_scripts', 'electromix_digital_css',99);

require get_stylesheet_directory(). '/inc/electromix-tech-customizer.php';
require get_stylesheet_directory(). '/inc/customizer/customizer-options/electromix-tech-header.php';
require get_stylesheet_directory(). '/inc/customizer/customizer-options/electromix-tech-pro.php';

function electromix_tech_custom_header_setup() {
	add_theme_support( 'custom-header', apply_filters( 'electromix_custom_header_args', array(
		'default-image'          => '',
		'default-text-color'     => 'ffffff',
		'width'                  => 2000,
		'height'                 => 200,
		'flex-height'            => true,
		'wp-head-callback'       => 'electromix_header_style',
	) ) );
}
add_action( 'after_setup_theme', 'electromix_tech_custom_header_setup' );

/**
 * Import Settings From Parent Theme
 *
 */
function electromix_digital_parent_theme_options() {
	$electromix_mods = get_option( 'theme_mods_electromix-tech' );
	if ( ! empty( $electromix_mods ) ) {
		foreach ( $electromix_mods as $electromix_mod_k => $electromix_mod_v ) {
			set_theme_mod( $electromix_mod_k, $electromix_mod_v );
		}
	}
}
add_action( 'after_switch_theme', 'electromix_digital_parent_theme_options' );

add_theme_support( 'post-thumbnails' );
add_theme_support( 'title-tag' );
add_theme_support( 'automatic-feed-links' );
add_theme_support( 'custom-background' );
add_theme_support( 'custom-logo' );
add_theme_support( 'align-wide' );
add_theme_support( 'add_editor_style()' );
add_theme_support( 'html5', array('search-form','comment-form','comment-list','gallery','caption'));

/* Remove Settings */
function electromix_digital_customize_remove( $wp_customize ) {
	$wp_customize->remove_control('hdr_nav_info_slider');
	$wp_customize->remove_control('hide_show_hdr_info_slider');
	$wp_customize->remove_control('hdr_info_slides');
	$wp_customize->remove_control('hdr_contact_icon');
	$wp_customize->remove_control('hdr_contact_ttl');
	$wp_customize->remove_control('hdr_contact_subttl');
}
add_action( 'customize_register', 'electromix_digital_customize_remove',11 );