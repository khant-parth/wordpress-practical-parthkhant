<?php
function electromix_upsale_setting( $wp_customize ) {
	
	$wp_customize->add_section(
        'electromix_upsale',
        array(
            'title' 		=> __('Get More Features in Electromix Pro','electromix'),
			'priority'      => 1,
		)
    );
	
	/*=========================================
	 Buttons
	=========================================*/
	
	class Electromix_Button_Customize_Control extends WP_Customize_Control {
	public $type = 'electromix_upsale';

	   function render_content() {
		?>
			<div class="upsale_info">
				<ul>
					<li><a href="https://preview.sellerthemes.com/pro/electromix/" class="btn-secondary" target="_blank"><i class="dashicons dashicons-desktop"></i><?php _e( 'Pro Demo','electromix' ); ?> </a></li>
					
					<li><a href="https://sellerthemes.com/electromix-premium/" class="btn-primary" target="_blank"><i class="dashicons dashicons-cart"></i><?php _e( 'Purchase Now','electromix' ); ?> </a></li>
					
					<li><a href="https://sellerthemes.ticksy.com/" class="btn-secondary" target="_blank"><i class="dashicons dashicons-sos"></i><?php _e( 'Ask for Support','electromix' ); ?> </a></li>
					
					<li><a href="https://wordpress.org/support/theme/electromix/reviews/#new-post" class="btn-green" target="_blank"><i class="dashicons dashicons-heart"></i><?php _e( 'Give us Rating','electromix' ); ?> </a></li>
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
	
	$wp_customize->add_control( new Electromix_Button_Customize_Control( $wp_customize, 'electromix_upsale_btns', array(
		'section' => 'electromix_upsale',
    ))
);
}
add_action( 'customize_register', 'electromix_upsale_setting' );