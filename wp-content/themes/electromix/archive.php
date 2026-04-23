<?php
/**
 * The template for displaying archive pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Electromix 
 */

get_header();
?>
<div class="post-section st-py-default3" id="archive-page">
	<div class="container">
		<div class="row ">
			<div class="<?php echo esc_attr(electromix_blog_column_layout()); ?> col-12">
				<div class="row">
					<?php if( have_posts() ): ?>
					<?php while( have_posts() ) : the_post(); ?>											
					<div class="<?php echo esc_attr(electromix_post_layout()); ?> col-12 pb-4">					
						<?php get_template_part('template-parts/content/content','page'); ?>
					</div>
				<?php endwhile; ?>
					
				<?php else: ?>					
					<?php get_template_part('template-parts/content/content','none'); ?>						
				<?php endif; ?>
					<div class="col-12 text-center mt-lg-4 wow zoomIn" data-wow-delay="0ms" data-wow-duration="1500ms">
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
			<?php get_sidebar(); ?>
		</div>			
	</div>
</div>
<?php get_footer(); ?>