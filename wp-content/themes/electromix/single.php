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
<section class="post-section st-py-default3" id="page-single">
	<div class="container">
		<div class="row">
			<div class="<?php echo esc_attr(electromix_blog_column_layout()); ?> col-12">
				<?php if( have_posts() ): ?>
						<?php while( have_posts() ): the_post(); ?>
							<div class="col-12">
								<?php get_template_part('template-parts/content/content','page'); ?>
							</div>							
							<?php endwhile; ?>
					<?php endif; ?>
					<?php comments_template( '', true ); // show comments  ?>
			</div>
			<?php  get_sidebar(); ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
