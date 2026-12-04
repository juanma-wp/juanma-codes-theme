<?php
/**
 * Title: Now
 * Slug: juanmagarrido/snapshot
 * Categories: juanmagarrido
 * Description: One card: current role and focus, with a link to the full story.
 */
$about = esc_url( home_url( '/about/' ) );
?>
<!-- wp:group {"tagName":"section","className":"snapshot snapshot--solo","layout":{"type":"default"}} -->
<section class="wp-block-group snapshot snapshot--solo"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Now</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Developer Advocate at <a href="https://automattic.com/">Automattic</a>. I work with the <a href="https://developer.wordpress.org/">WordPress developer community</a> and the developers who build on Automattic products.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"snapshot-more"} -->
<p class="snapshot-more"><a href="<?php echo $about; ?>">See my story →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
