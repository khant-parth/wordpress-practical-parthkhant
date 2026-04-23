<?php
function electromix_tech_header_settings( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';

	$wp_customize->add_setting( 
		'above_header_third' , 
			array(
			'default' => 'custom',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_html',
		) 
	);
	
	$wp_customize->add_control(
	'above_header_third' , 
		array(
			'label'          => __( 'Section Middle', 'electromix-tech' ),
			'section'        => 'above_header',
			'type'           => 'hidden',
		) 
	);		
	
	// Header First Link // 
	$wp_customize->add_setting(
    	'enbale_tracking_third',
    	array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_html',
		)
	);	

	$wp_customize->add_control( 
		'enbale_tracking_third',
		array(
		    'label'   		=> __('Enable Track Link','electromix-tech'),
		    'section'		=> 'above_header',
			'type' 			=> 'checkbox',
		)  
	);	
	
	// Contact
	$wp_customize->add_setting(
		'hdr_cnt'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_text',
			'priority' => 7,
		)
	);

	$wp_customize->add_control(
	'hdr_cnt',
		array(
			'type' => 'hidden',
			'label' => __('Contact','electromix-tech'),
			'section' => 'header_navigation',
		)
	);
	
	$wp_customize->add_setting( 
		'hide_show_hdr_contact' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_checkbox',
			'priority' => 8,
		) 
	);
	
	$wp_customize->add_control(
	'hide_show_hdr_contact', 
		array(
			'label'	      => esc_html__( 'Hide/Show', 'electromix-tech' ),
			'section'     => 'header_navigation',
			'type'        => 'checkbox'
		) 
	);
	
	if ( class_exists( 'Electromix_Icon_Picker_Control' ) ) :
	$wp_customize->add_setting(
		'hdr_contact_icon',
		array(
			'default' => 'fa-truck',
			'sanitize_callback' => 'sanitize_text_field',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control(new Electromix_Icon_Picker_Control($wp_customize, 
		'hdr_contact_icon',
		array(
			'label'   		=> __('Icon','electromix-tech'),
			'section' 		=> 'header_navigation',
			'iconset' => 'fa',
			
		))  
	);
	endif;
	
	$wp_customize->add_setting( 
		'hdr_right_cnt_ttl' , 
			array(
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_text',
		) 
	);

	$wp_customize->add_control(
	'hdr_right_cnt_ttl', 
		array(
			'label'	      => esc_html__( 'Contact Title', 'electromix-tech' ),
			'section'     => 'header_navigation',
		) 
	);
		
		$wp_customize->add_setting( 
		'hdr_right_cnt_subttl' , 
			array(
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_text',
		) 
	);

	$wp_customize->add_control(
	'hdr_right_cnt_subttl', 
		array(
			'label'	      => esc_html__( 'Contact Subtitle', 'electromix-tech' ),
			'section'     => 'header_navigation',
		) 
	);			
}
add_action( 'customize_register', 'electromix_tech_header_settings', 12 );