<?php
function electromix_tech_upsale_setting( $wp_customize ) {
	
	$wp_customize->add_section(
        'electromix_upsale',
        array(
            'title' 		=> __('More Features in Electromix Tech Pro','electromix-tech'),
			'priority'      => 1,
		)
    );
	
	/*=========================================
	 Buttons
	=========================================*/
	
	class Electromix_Tech_Button_Customize_Control extends WP_Customize_Control {
	public $type = 'electromix_upsale';

	   function render_content() {
		?>
			<div class="upsale_info">
				<ul>
					<li><a href="https://preview.sellerthemes.com/pro/electromix-tech/" class="btn-secondary" target="_blank"><i class="dashicons dashicons-desktop"></i><?php esc_html_e( 'Pro Demo','electromix-tech' ); ?> </a></li>
					
					<li><a href="https://sellerthemes.com/electromix-tech-premium/" class="btn-primary" target="_blank"><i class="dashicons dashicons-cart"></i><?php esc_html_e( 'Purchase Now','electromix-tech' ); ?> </a></li>
					
					<li><a href="https://sellerthemes.ticksy.com/" class="btn-secondary" target="_blank"><i class="dashicons dashicons-sos"></i><?php esc_html_e( 'Ask for Support','electromix-tech' ); ?> </a></li>
					
					<li><a href="https://wordpress.org/support/theme/electromix-tech/reviews/#new-post" class="btn-green" target="_blank"><i class="dashicons dashicons-heart"></i><?php esc_html_e( 'Give us Rating','electromix-tech' ); ?> </a></li>
				</ul>
			</div>
		<?php
	   }
	}
	
	$wp_customize->add_setting(
		'electromix_upsale_btns',
		array(
		   'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'electromix_sanitize_text',
		)	
	);
	
	$wp_customize->add_control( new Electromix_Tech_Button_Customize_Control( $wp_customize, 'electromix_upsale_btns', array(
		'section' => 'electromix_upsale',
    ))
);
}
add_action( 'customize_register', 'electromix_tech_upsale_setting', 20 );