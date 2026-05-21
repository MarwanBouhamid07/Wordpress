<?php
$bosa_finance_company_blogOffersoneID = get_theme_mod( 'bosa_finance_company_blog_exclusive_offers_one','');
$bosa_finance_company_blogOffersoneLabel = get_theme_mod( 'bosa_finance_company_blog_offer_one_label', '');
$bosa_finance_company_blogOfferstwoID = get_theme_mod( 'bosa_finance_company_blog_exclusive_offers_two','');       
$bosa_finance_company_blogOfferstwoLabel = get_theme_mod( 'bosa_finance_company_blog_offer_two_label', '');
$bosa_finance_company_blogOffersthreeID = get_theme_mod( 'bosa_finance_company_blog_exclusive_offers_three','');
$bosa_finance_company_blogOffersthreeLabel = get_theme_mod( 'bosa_finance_company_blog_offer_three_label', '');

$bosa_finance_company_Offers_array = array();
$bosa_finance_company_has_Offers = false;
$bosa_finance_company_has_label = false;
if( !empty( $bosa_finance_company_blogOffersoneID ) || !empty( $bosa_finance_company_blogOffersoneLabel ) ){
	$bosa_finance_company_blog_exclusive_offers_one  = wp_get_attachment_image_src( $bosa_finance_company_blogOffersoneID,'bosa-finance-company-590-310');
 	if ( is_array(  $bosa_finance_company_blog_exclusive_offers_one ) ){
 		$bosa_finance_company_has_Offers = true;
 		$bosa_finance_company_has_label = true;
   	 	$bosa_finance_company_blog_exclusive_offerss_one = $bosa_finance_company_blog_exclusive_offers_one[0];
   	 	$bosa_finance_company_Offers_array['image_one'] = array(
			'ID' => $bosa_finance_company_blog_exclusive_offerss_one,
			'offer_label' => $bosa_finance_company_blogOffersoneLabel,
		);	
  	}
}
if( !empty( $bosa_finance_company_blogOfferstwoID  ) || !empty( $bosa_finance_company_blogOfferstwoLabel ) ){
	$bosa_finance_company_blog_exclusive_offers_two = wp_get_attachment_image_src( $bosa_finance_company_blogOfferstwoID,'bosa-finance-company-590-310');
	if ( is_array(  $bosa_finance_company_blog_exclusive_offers_two ) ){
		$bosa_finance_company_has_Offers = true;
		$bosa_finance_company_has_label = true;	
        $bosa_finance_company_blog_exclusive_offerss_two = $bosa_finance_company_blog_exclusive_offers_two[0];
        $bosa_finance_company_Offers_array['image_two'] = array(
			'ID' => $bosa_finance_company_blog_exclusive_offerss_two,
			'offer_label' => $bosa_finance_company_blogOfferstwoLabel,
		);	
  	}
}
if( !empty( $bosa_finance_company_blogOffersthreeID ) || !empty( $bosa_finance_company_blogOffersthreeLabel )){	
	$bosa_finance_company_blog_exclusive_offers_three = wp_get_attachment_image_src( $bosa_finance_company_blogOffersthreeID,'bosa-finance-company-590-310');
	if ( is_array(  $bosa_finance_company_blog_exclusive_offers_three ) ){
		$bosa_finance_company_has_Offers = true;
		$bosa_finance_company_has_label = true;
      	$bosa_finance_company_blog_exclusive_offerss_three = $bosa_finance_company_blog_exclusive_offers_three[0];
      	$bosa_finance_company_Offers_array['image_three'] = array(
			'ID' => $bosa_finance_company_blog_exclusive_offerss_three,
			'offer_label' => $bosa_finance_company_blogOffersthreeLabel,
		);	
  	}
}

if( !get_theme_mod( 'bosa_finance_company_disable_exclusive_offers_section', true ) && $bosa_finance_company_has_Offers && $bosa_finance_company_has_label ){ ?>
	<section class="section-exclusive_offers-area">
		<div class="content-wrap">
			<div class="row justify-content-center">
				<?php foreach( $bosa_finance_company_Offers_array as $bosa_finance_company_each_Offers ){ ?>
					<div class="col-sm-6 col-md-4">
						<article class="exclusive_offers-content-wrap">
							<figure class= "featured-image">
								<?php if( !empty( $bosa_finance_company_each_Offers['offer_label'] ) ) { ?>
									<span class="overlay-txt">
										<?php echo esc_html( $bosa_finance_company_each_Offers['offer_label'] ); ?>
									</span>
								<?php } ?>
								<img src="<?php echo esc_url( $bosa_finance_company_each_Offers['ID'] ); ?>">
							</figure>
						</article>
					</div>
				<?php } ?>
			</div>	
		</div>
	</section>
<?php } 