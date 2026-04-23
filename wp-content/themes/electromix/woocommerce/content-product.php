<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>

<li <?php  wc_product_class( 'product type-product show mix ', $product ); ?>> 
    <div class="product">
		<div class="product-single">
			<div class="product-img">				
				<a href="<?php the_permalink(); ?>">
					<?php 
						if ( $product->is_on_sale() ) : 
							echo apply_filters( 'woocommerce_sale_flash', '<div class="sale-ribbon"><span class="tag-line">' . esc_html__( 'Sale', 'electromix' ) . '</span></div>', $post, $product ); 
						endif; 
						the_post_thumbnail();
					?>
				</a>				
				
			</div>
			<div class="product-content-outer">
				<div class="product-content">					
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						
						<?php if ($average = $product->get_average_rating()) : ?>
						<?php echo '<div class="star-rating" title="'.sprintf(__( 'Rated %s out of 5', 'electromix' ), $average).'"><span style="width:'.( ( $average / 5 ) * 100 ) . '%"><strong itemprop="ratingValue" class="rating">'.$average.'</strong> '.__( 'out of 5', 'electromix' ).'</span></div>'; ?>
						<?php endif; ?>
					
					<div class="price">
						<?php echo $product->get_price_html(); ?>
					</div>
    			</div>
				<div class="product-action">
					<div class="home-single-fields">
					<?php woocommerce_template_loop_add_to_cart(); ?>
					</div>
					<?php 
						do_action('electromix_woowishlist_add_button_loop');
						do_action('electromix_woocompare_add_button_loop'); 
					?>
				</div>
			</div>					
		</div>			
	</div>
</li>