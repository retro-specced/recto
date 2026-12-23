<?php
/**
 * Title: Contact and links
 * Slug: gc/page-contact
 * Categories: gc-pages
 * Description: Your links at the top, then the latest writing, projects and client work. Works as a link-in-bio page.
 * Block Types: core/post-content
 * Post Types: page
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:image {"className":"gc-avatar"} -->
<figure class="wp-block-image gc-avatar"><img alt=""/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Where to find me</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"fontSize":"lede"} -->
<p class="has-lede-font-size">[One sentence: who you are and what you do.]</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"is-style-links","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-buttons is-style-links"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Email me</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Instagram]</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[LinkedIn]</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[GitHub]</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">[Another link]</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">No form. Your email goes straight to me.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<?php
require __DIR__ . '/latest-writing.php';
require __DIR__ . '/latest-projects.php';
require __DIR__ . '/latest-client-work.php';
