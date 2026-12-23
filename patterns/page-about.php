<?php
/**
 * Title: About
 * Slug: gc/page-about
 * Categories: gc-pages
 * Description: Who you are, how you got here, how you use AI, and a facts table.
 * Block Types: core/post-content
 * Post Types: page
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:paragraph {"className":"is-style-section-number"} -->
<p class="is-style-section-number">4</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label">Who is behind this site</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"fontSize":"lede"} -->
<p class="has-lede-font-size">[One sentence: who you are and what you do.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:heading -->
<h2 class="wp-block-heading">What I do</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-spec"} -->
<figure class="wp-block-table is-style-spec"><table><tbody><tr><td>Writing</td><td>[What you write about.] <a href="<?php echo esc_url( home_url( '/writing/' ) ); ?>">Read the writing</a></td></tr><tr><td>Projects</td><td>[What you build for yourself.] <a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">See the projects</a></td></tr><tr><td>Client work</td><td>[What you do for clients.] <a href="<?php echo esc_url( home_url( '/client-work/' ) ); ?>">See client work</a></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:heading -->
<h2 class="wp-block-heading">How I got here</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p>[Where you started: the first job or project that pulled you into this work.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>[What you do now, and who you do it for.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>[What you care about in your work.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"300px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:300px"><!-- wp:image {"className":"is-style-plate gc-portrait"} -->
<figure class="wp-block-image is-style-plate gc-portrait"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:heading -->
<h2 class="wp-block-heading">How I use AI</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p>[Where you use AI in your work, and where you don't.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>[How readers can tell when AI was involved.]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:heading -->
<h2 class="wp-block-heading">At a glance</h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-spec"} -->
<figure class="wp-block-table is-style-spec"><table><tbody><tr><td>Based in</td><td>[City, country]</td></tr><tr><td>Works with</td><td>[Tools you use]</td></tr><tr><td>Available for</td><td>[Kind of work, from when]</td></tr><tr><td>Languages</td><td>[Languages]</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<?php
require __DIR__ . '/contact.php';
