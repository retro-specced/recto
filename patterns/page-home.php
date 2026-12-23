<?php
/**
 * Title: Home
 * Slug: gc/page-home
 * Categories: gc-pages
 * Description: Introduction, latest essays, projects and client work.
 * Block Types: core/post-content
 * Post Types: page
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">No. 000</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Index of this site</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gc/updated","args":{"scope":"site"}}}},"className":"is-style-label"} -->
<p class="is-style-label"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">A place to write, and to show what I've built.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"lede"} -->
<p class="has-lede-font-size">[What you write about.] Below are projects I build for myself and the work I do for clients.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/writing/' ) ); ?>">Read the writing</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"is-style-arrow"} -->
<p class="is-style-arrow"><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Work with me →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<?php
require __DIR__ . '/latest-writing.php';
require __DIR__ . '/latest-projects.php';
require __DIR__ . '/latest-client-work.php';
require __DIR__ . '/contact.php';
