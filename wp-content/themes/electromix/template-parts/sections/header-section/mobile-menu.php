<?php 
	$electromix_header_type 	=	get_theme_mod('electromix_header_type');
?>
	
<div class="main-mobile-nav sticky-nav">
	<div class="container">
		<div class="row">
			<div class="col-12 p-0">
				<div class="main-mobile-menu navbar-area">
					<div class="main-menu-right main-mobile-left">
						<div class="logo">
							<?php do_action('electromix_logo'); ?>
						</div>
					</div>					
					<div class="main-mobile-right">
						<ul class="menu-right-list">
						<?php 
							do_action('electromix_hdr_wishlist'); 
							do_action('electromix_hdr_compare'); 
							do_action('electromix_hdr_account');
						?> 
						</ul>
					</div>
					<!--<div class="menu-collapse-wrap">
						<div class="hamburger-menu">
							<button type="button" class="menu-collapsed" aria-label="Menu Collaped">
								<div class="top-bun"></div>
								<div class="meat"></div>
								<div class="bottom-bun"></div>
							</button>
						</div>
					</div> -->
				</div>
			</div>
			<div class="col-12 d-flex">
				<?php do_action('electromix_hdr_product_search'); ?>
			</div>
		</div>
	</div>
</div>
<!-- end middle-area -->