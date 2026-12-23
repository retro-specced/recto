<?php
/**
 * Title: Latest client work
 * Slug: gc/latest-client-work
 * Categories: gc-parts
 * Description: The three newest client projects, with a link to all of them.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:paragraph {"className":"is-style-section-number"} -->
<p class="is-style-section-number">3</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Client work</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Case studies</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:query {"queryId":4,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"taxQuery":{"include":{"category":[<?php echo gc_section_id( 'client-work' ); ?>]}}},"className":"is-style-register-client"} -->
<div class="wp-block-query is-style-register-client"><!-- wp:group {"className":"gc-register-head","layout":{"type":"default"}} -->
<div class="wp-block-group gc-register-head"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Client</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">What I did</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Type</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-template {"style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":100} /-->
<!-- wp:post-terms {"term":"post_tag"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Nothing here yet.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"is-style-arrow"} -->
<p class="is-style-arrow"><a href="<?php echo esc_url( home_url( '/client-work/' ) ); ?>">All client work →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
