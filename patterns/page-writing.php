<?php
/**
 * Title: Writing
 * Slug: gc/page-writing
 * Categories: gc-pages
 * Description: Every essay, newest first.
 * Block Types: core/post-content
 * Post Types: page
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:paragraph {"className":"is-style-section-number"} -->
<p class="is-style-section-number">1</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gc/entry-count","args":{"section":"writing","one":"essay","many":"essays"}}}},"className":"is-style-label"} -->
<p class="is-style-label"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"fontSize":"lede"} -->
<p class="has-lede-font-size">[What you write about.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:heading -->
<h2 class="wp-block-heading">All essays</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Newest first</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><a href="<?php echo esc_url( get_category_feed_link( gc_section_id( 'writing' ) ) ); ?>">RSS feed</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:query {"queryId":5,"query":{"perPage":20,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"taxQuery":{"include":{"category":[<?php echo gc_section_id( 'writing' ); ?>]}}},"className":"is-style-register"} -->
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
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":100} /--></div>
<!-- /wp:group -->
<!-- wp:post-date {"format":"j M Y","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}}} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"Newer"} /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next {"label":"Older"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
