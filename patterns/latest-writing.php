<?php
/**
 * Title: Latest writing
 * Slug: gc/latest-writing
 * Categories: gc-parts
 * Description: The three newest essays, with a link to all of them.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:paragraph {"className":"is-style-section-number"} -->
<p class="is-style-section-number">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Writing</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Essays, newest first</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"taxQuery":{"include":{"category":[<?php echo gc_section_id( 'writing' ); ?>]}}},"className":"is-style-register"} -->
<div class="wp-block-query is-style-register"><!-- wp:group {"className":"gc-register-head","layout":{"type":"default"}} -->
<div class="wp-block-group gc-register-head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">No.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Title</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Date</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gc/entry-number"}}},"className":"gc-number is-style-label"} -->
<p class="gc-number is-style-label"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true} /--></div>
<!-- /wp:group -->
<!-- wp:post-date {"format":"j M Y","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"is-style-arrow"} -->
<p class="is-style-arrow"><a href="<?php echo esc_url( home_url( '/writing/' ) ); ?>">All writing →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
