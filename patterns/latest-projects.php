<?php
/**
 * Title: Latest projects
 * Slug: gc/latest-projects
 * Categories: gc-parts
 * Description: The three newest projects, with a link to all of them.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:paragraph {"className":"is-style-section-number"} -->
<p class="is-style-section-number">2</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Projects</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Things I built for myself</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"taxQuery":{"include":{"category":[<?php echo gc_section_id( 'projects' ); ?>]}}},"className":"gc-cards"} -->
<div class="wp-block-query gc-cards"><!-- wp:post-template {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"260px"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"gc-shot"} /-->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","className":"gc-disc"} /-->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gc/entry-number"}}},"className":"gc-number is-style-label"} -->
<p class="gc-number is-style-label"></p>
<!-- /wp:paragraph -->
<!-- wp:post-terms {"term":"gc_status"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":100} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"is-style-arrow"} -->
<p class="is-style-arrow"><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">All projects →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
