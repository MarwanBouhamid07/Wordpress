<?php
/**
 * Title: Blog Post
 * Slug: swp-notary/blog-post
 * Categories: posts, swp-notary
 * Description: A centered call-to-action with two buttons.
 */
?>
<!-- wp:cover {"overlayColor":"white","isUserOverlayColor":true,"isDark":false,"style":{"spacing":{"margin":{"top":"0px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="margin-top:0px"><span aria-hidden="true" class="wp-block-cover__background has-white-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"blogs-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group blogs-section" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"className":"small-head","style":{"color":{"background":"#1111d41a"},"spacing":{"padding":{"top":"10px","bottom":"10px"},"blockGap":"15px"},"border":{"radius":{"topLeft":"50px","topRight":"50px","bottomLeft":"50px","bottomRight":"50px"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group small-head has-background" style="border-top-left-radius:50px;border-top-right-radius:50px;border-bottom-left-radius:50px;border-bottom-right-radius:50px;background-color:#1111d41a;padding-top:10px;padding-bottom:10px"><!-- wp:image {"id":8,"sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"top":"0px"}}}} -->
<figure class="wp-block-image size-full" style="margin-top:0px"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/teams/verified-user.png" alt="" class="wp-image-8"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.25"},"spacing":{"margin":{"top":"0px","bottom":"0px"}},"color":{"text":"#1111d4"},"elements":{"link":{"color":{"text":"#1111d4"}}}},"fontFamily":"montserrat"} -->
<p class="has-text-color has-link-color has-montserrat-font-family" style="color:#1111d4;margin-top:0px;margin-bottom:0px;font-size:14px;font-style:normal;font-weight:500;line-height:1.25">Our Latest Blogs</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"42px","lineHeight":"1.3","fontStyle":"normal","fontWeight":"700"}},"fontFamily":"montserrat"} -->
<h2 class="wp-block-heading has-text-align-center has-montserrat-font-family" style="font-size:42px;font-style:normal;font-weight:700;line-height:1.3">Insights &amp; News</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"16px","lineHeight":"1.5","fontStyle":"normal","fontWeight":"400"},"color":{"text":"#383838"},"elements":{"link":{"color":{"text":"#383838"}}},"spacing":{"margin":{"top":"10px"}}},"fontFamily":"montserrat"} -->
<p class="has-text-align-center has-text-color has-link-color has-montserrat-font-family" style="color:#383838;margin-top:10px;font-size:16px;font-style:normal;font-weight:400;line-height:1.5">Legal updates, notary guides, and expert advice for individuals and businesses navigating<br> document authentication.</p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":8,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"metadata":{"categories":["posts"],"patternName":"core/query-grid-posts","name":"Grid"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"fontSize":"h5","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"border":{"color":"#f1f5f9","width":"1px","radius":{"topLeft":"12px","topRight":"12px","bottomLeft":"12px","bottomRight":"12px"}},"spacing":{"padding":{"right":"0px","left":"0px"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-border-color" style="border-color:#f1f5f9;border-width:1px;border-top-left-radius:12px;border-top-right-radius:12px;border-bottom-left-radius:12px;border-bottom-right-radius:12px;margin-top:0;padding-right:0px;padding-left:0px"><!-- wp:post-featured-image /-->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"25px","bottom":"35px","left":"25px","right":"25px"},"margin":{"top":"0px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:0px;padding-top:25px;padding-right:25px;padding-bottom:35px;padding-left:25px"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","style":{"typography":{"textDecoration":"none","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|blue"}}}},"textColor":"blue","fontSize":"font-12","fontFamily":"montserrat"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"var:preset|color|blog-date-color"}}},"typography":{"fontStyle":"normal","fontWeight":"700"}},"textColor":"blog-date-color","fontSize":"font-12","fontFamily":"montserrat"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true,"style":{"elements":{"link":{"color":{"text":"var:preset|color|blog-title-color"}}},"spacing":{"margin":{"top":"20px"}}},"textColor":"blog-title-color","fontSize":"h5"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"style":{"elements":{"link":{"color":{"text":"var:preset|color|blog-desc-color"}}},"typography":{"lineHeight":"1.7"},"spacing":{"margin":{"top":"15px"}}},"textColor":"blog-desc-color","fontSize":"regular-14-blog"} /-->

<!-- wp:group {"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:read-more {"style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|black"}}}},"textColor":"black","fontFamily":"montserrat"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->