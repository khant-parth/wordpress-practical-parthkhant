<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Electromix 
 */

if ( ! function_exists( 'electromix_posted_on' ) ) :
/**
 * Prints HTML with meta information for the current post-date/time and author.
 */
function electromix_posted_on() {
	$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
	}

	$time_string = sprintf( $time_string,
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		esc_attr( get_the_modified_date( 'c' ) ),
		esc_html( get_the_modified_date() )
	);

	$posted_on = sprintf(
		esc_html_x( 'Posted on %s', 'post date', 'electromix' ),
		'<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
	);

	$byline = sprintf(
		esc_html_x( 'by %s', 'post author', 'electromix' ),
		'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
	);
	echo '<span class="posted-on">' . $posted_on . '</span><span class="byline"> ' . $byline . '</span>'; // WPCS: XSS OK.
}
endif;

if ( ! function_exists( 'electromix_entry_footer' ) ) :
/**
 * Prints HTML with meta information for the categories, tags and comments.
 */
function electromix_entry_footer() {
	// Hide category and tag text for pages.
	if ( 'post' === get_post_type() ) {
		/* translators: used between list items, there is a space after the comma */
		$categories_list = get_the_category_list( esc_html__( ', ', 'electromix' ) );
		if ( $categories_list && electromix_categorized_blog() ) {
			printf( '<span class="cat-links">' . esc_html__( 'Posted in %1$s', 'electromix' ) . '</span>', $categories_list ); // WPCS: XSS OK.
		}

		/* translators: used between list items, there is a space after the comma */
		$tags_list = get_the_tag_list( '', esc_html__( ', ', 'electromix' ) );
		if ( $tags_list ) {
			printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'electromix' ) . '</span>', $tags_list ); // WPCS: XSS OK.
		}
	}

	if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="comments-link">';
		/* translators: %s: post title */
		comments_popup_link( sprintf( wp_kses( __( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'electromix' ), array( 'span' => array( 'class' => array() ) ) ), get_the_title() ) );
		echo '</span>';
	}

	edit_post_link(
		sprintf(
			/* translators: %s: Name of current post */
			esc_html__( 'Edit %s', 'electromix' ),
			the_title( '<span class="screen-reader-text">"', '"</span>', false )
		),
		'<span class="edit-link">',
		'</span>'
	);
}
endif;

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function electromix_categorized_blog() {
	if ( false === ( $all_the_cool_cats = get_transient( 'electromix_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$all_the_cool_cats = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$all_the_cool_cats = count( $all_the_cool_cats );

		set_transient( 'electromix_categories', $all_the_cool_cats );
	}

	if ( $all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so electromix_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so electromix_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in electromix_categorized_blog.
 */
function electromix_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'electromix_categories' );
}
add_action( 'edit_category', 'electromix_category_transient_flusher' );
add_action( 'save_post',     'electromix_category_transient_flusher' );

/**
 * Function that returns if the menu is sticky
 */
if (!function_exists('electromix_sticky_menu')):
    function electromix_sticky_menu()
    {
        $is_sticky = get_theme_mod('hide_show_sticky','1');

        if ($is_sticky == '1'):
            return 'is-sticky-on';
        else:
            return;
        endif;
    }
endif;

/**
 * Register Breadcrumb for Multiple Variation
 */
function electromix_breadcrumbs_content() {
	$hs_breadcrumb					= get_theme_mod('hs_breadcrumb','1');
	$breadcrumb_title_enable		= get_theme_mod('breadcrumb_title_enable','1');
	$breadcrumb_path_enable			= get_theme_mod('breadcrumb_path_enable','1');
	$breadcrumb_bg_img				= get_theme_mod('breadcrumb_bg_img', get_template_directory_uri().'/assets/images/breadcrumb/img.png');
if($hs_breadcrumb == '1') {	
?>

<section id="breadcrumb-section" class="breadcrumb-section">
	<div class="container">
		<div class="breadcrumb-wrapper">
			<div class="breadcrumb-text">
			<?php if($breadcrumb_title_enable == '1') { ?>
			   <div class="breadcrumb-heading wow zoomIn">
					<h2>
						<?php 
							if ( is_home() || is_front_page()):

								single_post_title();
						
							elseif ( is_day() ) : 
							
								printf( __( 'Daily Archives: %s', 'electromix' ), get_the_date() );
							
							elseif ( is_month() ) :
							
								printf( __( 'Monthly Archives: %s', 'electromix' ), (get_the_date( 'F Y' ) ));
								
							elseif ( is_year() ) :
							
								printf( __( 'Yearly Archives: %s', 'electromix' ), (get_the_date( 'Y' ) ) );
								
							elseif ( is_category() ) :
							
								printf( __( 'Category Archives: %s', 'electromix' ), (single_cat_title( '', false ) ));

							elseif ( is_tag() ) :
							
								printf( __( 'Tag Archives: %s', 'electromix' ), (single_tag_title( '', false ) ));
								
							elseif ( is_404() ) :

								printf( __( 'Error 404', 'electromix' ));
								
							elseif ( is_author() ) :
							
								printf( __( 'Author: %s', 'electromix' ), (get_the_author( '', false ) ));		
							
							elseif ( is_tax( 'portfolio_categories' ) ) :

								printf( __( 'Portfolio Categories: %s', 'electromix' ), (single_term_title( '', false ) ));	
								
							elseif ( is_tax( 'pricing_categories' ) ) :

								printf( __( 'Pricing Categories: %s', 'electromix' ), (single_term_title( '', false ) ));	
								
							elseif ( class_exists( 'woocommerce' ) ) : 
								
								if ( is_shop() ) {
									woocommerce_page_title();
								}
								
								elseif ( is_cart() ) {
									the_title();
								}
								
								elseif ( is_checkout() ) {
									the_title();
								}
								
								elseif ( is_product_category() ) {
									$term = get_queried_object(); 
									if ( $term && ! is_wp_error( $term ) ) {
										echo $term->name;
									}
								}
								
								else {
									the_title();
								}
							else :
									the_title();
									
							endif;
								
						?>
					</h2>
				</div>
				<?php } ?>	
				<?php if($breadcrumb_path_enable == '1') { ?>
				<ul class="breadcrumb-list wow zoomIn" data-wow-delay="200ms" data-wow-duration="1500ms">
					<?php if (function_exists('electromix_breadcrumbs')) electromix_breadcrumbs();?>
				</ul>
				<?php } ?>	
			</div>
			<div class="breadcrumb-img wow zoomIn" data-wow-delay="300ms" data-wow-duration="1500ms">
				<img src="<?php echo esc_url($breadcrumb_bg_img); ?>" alt="<?php esc_attr_e('Breadcrumb Image','electromix'); ?>" />
			</div>
		</div>
	</div>
	<div class="bubble x1"></div>
	<div class="bubble x2"></div>
	<div class="bubble x3"></div>
	<div class="bubble x4"></div>
</section>
<?php } }