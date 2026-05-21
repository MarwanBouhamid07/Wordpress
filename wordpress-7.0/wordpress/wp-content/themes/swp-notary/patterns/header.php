<?php
/**
 * Title: Header
 * Slug: swp-notary/header
 * Categories: header, swp-notary
 * Description: A centered call-to-action with two buttons.
 */
?>

<!-- wp:cover {"overlayColor":"white","isUserOverlayColor":true,"minHeight":115,"minHeightUnit":"px","isDark":false,"style":{"spacing":{"padding":{"top":"10px","bottom":"10px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light" style="padding-top:10px;padding-bottom:10px;min-height:115px"><span aria-hidden="true" class="wp-block-cover__background has-white-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","className":"header","style":{"spacing":{"padding":{"top":"1.1rem","bottom":"1.1rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide header" style="padding-top:1.1rem;padding-bottom:1.1rem"><!-- wp:columns {"verticalAlignment":"center","className":"header-row","style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center header-row"><!-- wp:column {"verticalAlignment":"center","width":"20%","className":"logo-col"} -->
<div class="wp-block-column is-vertically-aligned-center logo-col" style="flex-basis:20%"><!-- wp:image {"id":8,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/header/logo.png" alt="" class="wp-image-8"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%","className":"nav-col"} -->
<div class="wp-block-column is-vertically-aligned-center nav-col" style="flex-basis:50%">
    <!-- wp:navigation {"style":{"typography":{"fontStyle":"normal","fontWeight":"500","lineHeight":"1.25"},"spacing":{"blockGap":"var:preset|spacing|60"}},"fontSize":"menu","fontFamily":"montserrat","layout":{"type":"flex","justifyContent":"center"}} -->
    <!-- wp:navigation-link {"label":"Home","type":"custom","url":"#","kind":"custom","isTopLevelLink":true} /-->

    <!-- wp:navigation-link {"label":"About","type":"custom","url":"#","kind":"custom","isTopLevelLink":true} /-->

    <!-- wp:navigation-link {"label":"Services","type":"custom","url":"#","kind":"custom","isTopLevelLink":true} /-->

    <!-- wp:navigation-link {"label":"Pages","type":"custom","url":"#","kind":"custom","isTopLevelLink":true} /-->

    <!-- wp:navigation-link {"label":"Blog","type":"custom","url":"#","kind":"custom","isTopLevelLink":true} /-->
    <!-- /wp:navigation -->
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"30%","className":"contact-col"} -->
<div class="wp-block-column is-vertically-aligned-center contact-col" style="flex-basis:30%"><!-- wp:buttons {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"border":{"width":"0px","style":"none","radius":{"topLeft":"0px","topRight":"0px","bottomLeft":"0px","bottomRight":"0px"}},"shadow":"none","typography":{"lineHeight":"1.5","fontStyle":"normal","fontWeight":"700"},"spacing":{"padding":{"left":"10px","right":"10px","top":"10px","bottom":"10px"}}},"fontSize":"paragraph","fontFamily":"montserrat"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-montserrat-font-family has-paragraph-font-size has-custom-font-size wp-element-button" style="border-style:none;border-width:0px;border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;padding-top:10px;padding-right:10px;padding-bottom:10px;padding-left:10px;box-shadow:none;font-style:normal;font-weight:700;line-height:1.5">(555) 123-4567</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-fill","style":{"shadow":"none","typography":{"lineHeight":"1.5","fontStyle":"normal","fontWeight":"700"},"spacing":{"padding":{"left":"20px","right":"20px","top":"10px","bottom":"10px"}},"color":{"background":"#1111d4"},"border":{"radius":{"topLeft":"8px","topRight":"8px","bottomLeft":"8px","bottomRight":"8px"}}},"fontSize":"paragraph","fontFamily":"montserrat"} -->
<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-background has-montserrat-font-family has-paragraph-font-size has-custom-font-size wp-element-button" style="border-top-left-radius:8px;border-top-right-radius:8px;border-bottom-left-radius:8px;border-bottom-right-radius:8px;background-color:#1111d4;padding-top:10px;padding-right:20px;padding-bottom:10px;padding-left:20px;box-shadow:none;font-style:normal;font-weight:700;line-height:1.5">Contact Us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->