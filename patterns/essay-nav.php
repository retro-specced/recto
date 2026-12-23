<?php
/**
 * Title: Previous entry and all writing
 * Slug: gc/essay-nav
 * Categories: gc-parts
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-sheet gc-entry-nav","style":{"spacing":{"blockGap":"var:preset|spacing|40","padding":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group is-style-sheet gc-entry-nav" style="padding-top:var(--wp--preset--spacing--40)"><!-- wp:post-navigation-link {"type":"previous","label":"Previous","showTitle":true,"taxonomy":"category"} /-->
<!-- wp:paragraph {"className":"is-style-arrow"} -->
<p class="is-style-arrow"><a href="<?php echo esc_url( home_url( '/writing/' ) ); ?>">All writing →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
