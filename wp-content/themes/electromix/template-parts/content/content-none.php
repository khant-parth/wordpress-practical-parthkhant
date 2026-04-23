<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Electromix 
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('home-blog p-4 border border-info rounded'); ?>>
	<div class="blog-wrapup">
		<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
			<p class="m-0"><?php printf( __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'electromix' ), esc_url( admin_url( 'post-new.php' ) ) ); ?></p>
		<?php elseif ( is_search() ) : ?>
			<p class="m-0"><?php echo esc_html( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'electromix' ); ?></p>
		<?php else : ?>
			<p class="m-0"><?php echo esc_html( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'electromix' ); ?></p>
		<?php endif; ?>
	</div>
</article>
