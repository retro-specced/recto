<?php
/**
 * Title: Contact section
 * Slug: gc/contact
 * Categories: gc-parts
 * Description: A short invitation with a button to the contact page. Goes at the end of a page.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div id="contact" class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:heading -->
<h2 class="wp-block-heading">Contact</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"backgroundColor":"paper-sunk","layout":{"type":"default"}} -->
<div class="wp-block-group has-paper-sunk-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"fontSize":"lede"} -->
<p class="has-lede-font-size">[What someone could ask you about.] Send me a short note about it.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact me</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">No form. Your email goes straight to me.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
