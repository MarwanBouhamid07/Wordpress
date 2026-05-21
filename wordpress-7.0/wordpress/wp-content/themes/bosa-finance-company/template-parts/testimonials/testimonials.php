<?php
$bosa_finance_company_page_one 		= get_theme_mod( 'bosa_finance_company_testimonials_page_one', '' );
$bosa_finance_company_page_two 		= get_theme_mod( 'bosa_finance_company_testimonials_page_two', '' );
$bosa_finance_company_page_three	= get_theme_mod( 'bosa_finance_company_testimonials_page_three', '' );
$bosa_finance_company_page_four		= get_theme_mod( 'bosa_finance_company_testimonials_page_four', '' );
$bosa_finance_company_page_five		= get_theme_mod( 'bosa_finance_company_testimonials_page_five', '' );
$bosa_finance_company_page_six		= get_theme_mod( 'bosa_finance_company_testimonials_page_six', '' );

$bosa_finance_company_page_array = array();
$bosa_finance_company_has_page = false;
if( !empty( $bosa_finance_company_page_one ) ){
	$bosa_finance_company_has_page = true;
	$bosa_finance_company_page_array['page_one'] = array(
		'ID' => $bosa_finance_company_page_one,
	);
}
if( !empty( $bosa_finance_company_page_two ) ){
	$bosa_finance_company_has_page = true;
	$bosa_finance_company_page_array['page_two'] = array(
		'ID' => $bosa_finance_company_page_two,
	);
}
if( !empty( $bosa_finance_company_page_three ) ){
	$bosa_finance_company_has_page = true;
	$bosa_finance_company_page_array['page_three'] = array(
		'ID' => $bosa_finance_company_page_three,
	);
}
if( !empty( $bosa_finance_company_page_four ) ){
	$bosa_finance_company_has_page = true;
	$bosa_finance_company_page_array['page_four'] = array(
		'ID' => $bosa_finance_company_page_four,
	);
}
if( !empty( $bosa_finance_company_page_five ) ){
	$bosa_finance_company_has_page = true;
	$bosa_finance_company_page_array['page_five'] = array(
		'ID' => $bosa_finance_company_page_five,
	);
}

if( !empty( $bosa_finance_company_page_six ) ){
	$bosa_finance_company_has_page = true;
	$bosa_finance_company_page_array['page_six'] = array(
		'ID' => $bosa_finance_company_page_five,
	);
}
if( !get_theme_mod( 'bosa_finance_company_disable_testimonials_section', true ) && $bosa_finance_company_has_page ){ ?>
	<section class="section-testimonials-area">
			<div class="row justify-content-center">
				<?php foreach( $bosa_finance_company_page_array as $bosa_finance_company_each_page ){ ?>
					<div class="col-sm-6 col-lg-4">
						<article class="testimonials-item">
							<div class="author-content">
								<h3 class="entry-title">
									<a href="<?php echo esc_url( get_permalink( $bosa_finance_company_each_page[ 'ID' ] ) ); ?>">
										<?php echo esc_html( get_the_title( $bosa_finance_company_each_page[ 'ID' ] ) ); ?>
									</a>
								</h3>	
								<div class="rating-stars d-flex mb-1 align-item-center">
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
								</div>
								<p class="entry-text">	
									<?php 
									$bosa_finance_company_excerpt = get_the_excerpt( $bosa_finance_company_each_page[ 'ID' ] );
									$bosa_finance_company_result  = wp_trim_words( $bosa_finance_company_excerpt, 10, '' );
									echo esc_html( $bosa_finance_company_result );
									?>
								</p>
							</div>
							<figure class= "featured-image">
								<?php echo get_the_post_thumbnail( $bosa_finance_company_each_page[ 'ID' ], 'bosa-finance-company-420-300' ); ?>
							</figure>
						</article>
					</div>
				<?php } ?>
			</div>
	</section>
<?php } 