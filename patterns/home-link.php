<?php
/**
 * Title: Link to the home page
 * Slug: gc/home-link
 * Categories: gc-parts
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"className":"is-style-arrow"} -->
<p class="is-style-arrow"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the home page →</a></p>
<!-- /wp:paragraph -->
