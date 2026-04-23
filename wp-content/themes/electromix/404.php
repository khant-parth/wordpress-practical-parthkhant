<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Electromix 
 */


get_header();
$pg_error_img			= get_theme_mod('pg_error_img', get_template_directory_uri().'/assets/images/404-img.png');
?>
<section id="section404" class="section404 st-py-default3">
	<div class="container">
		<div class="row">
			<div class="col-12 text-center mx-auto">
				<div class="card404">
					<h1 class="wow zoomIn" data-wow-delay="0ms" data-wow-duration="1500ms">
						<span><?php echo esc_html('4'); ?></span><img src="<?php echo esc_url($pg_error_img); ?>" alt="<?php echo esc_attr('0'); ?>"> <span><?php echo esc_html('4'); ?></span>
					</h1>
					<h4 class="wow zoomIn" data-wow-delay="200ms" data-wow-duration="1500ms"><?php echo esc_html__('Oops! The page you requested was not found!','electromix'); ?></h4>
					<p class="wow zoomIn" data-wow-delay="400ms" data-wow-duration="1500ms"><?php echo esc_html__('Sorry, but the page you are looking for does not exist or has been removed.','electromix'); ?></p>
					<div class="card404-btn wow zoomIn" data-wow-delay="500ms" data-wow-duration="1500ms">
						<a href="<?php echo esc_url(esc_url( home_url( '/' ))); ?>" class="btn btn-primary"><?php echo esc_html__('Go to Home','electromix'); ?> <i class="fa fa-house"></i></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>