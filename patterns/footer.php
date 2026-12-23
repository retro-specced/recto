<?php
/**
 * Title: Colophon footer
 * Slug: gc/footer
 * Categories: gc-parts
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"className":"is-style-sheet","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns is-style-sheet"><!-- wp:column {"width":"220px","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:220px"><!-- wp:site-title {"level":0,"isLink":false,"className":"gc-label"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-colophon"} -->
<figure class="wp-block-table is-style-colophon"><table><tbody><tr><td>Built with</td><td>Recto, a WordPress block theme</td></tr><tr><td>Type</td><td>Atkinson Hyperlegible Next and Mono, and a serif based on Charis SIL</td></tr><tr><td>Elsewhere</td><td><a href="<?php echo esc_url( get_feed_link() ); ?>">RSS</a> · <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
