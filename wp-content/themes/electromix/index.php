<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Electromix 
 */

get_header();  
?>
<div class="post-section st-py-default3" id="blog-page">
	<div class="container">
		<div class="row g-2 g-sm-3 gy-lg-4 ">
			<?php if( have_posts() ): ?>
			<?php while( have_posts() ) : the_post(); ?>
				<div class="col-lg-4 col-md-6 col-12 wow zoomIn" data-wow-delay="200ms" data-wow-duration="1500ms">
					<?php get_template_part('template-parts/content/content','page'); ?>
				</div>
			<?php endwhile; ?>
				
			<?php else: ?>
			
				<?php get_template_part('template-parts/content/content','none'); ?>
				
			<?php endif; ?>
			<div class="col-12 text-center mt-lg-5 wow zoomIn" data-wow-delay="0ms" data-wow-duration="1500ms">
			<?php								
				// Previous/next page navigation.
				the_posts_pagination( array(
				'prev_text'          => '<i class="fa fa-angle-left"></i>',
				'next_text'          => '<i class="fa fa-angle-right"></i>',
				) ); 
			?>						
			</div>
		</div>
	</div>
</div>	
<?php get_footer(); ?>
