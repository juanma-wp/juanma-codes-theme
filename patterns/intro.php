<?php
/**
 * Title: Intro
 * Slug: juanmagarrido/intro
 * Categories: juanmagarrido
 * Description: First-person introduction with portrait and memorable figures.
 * Block Types: core/group
 */
$img480     = get_theme_file_uri( 'assets/juanma-480.jpg' );
$img960     = get_theme_file_uri( 'assets/juanma-960.jpg' );
$img480_w   = get_theme_file_uri( 'assets/juanma-480.webp' );
$img960_w   = get_theme_file_uri( 'assets/juanma-960.webp' );
?>
<!-- wp:html -->
<section class="intro" aria-labelledby="intro-heading">
  <div class="intro-hero">
    <picture>
      <source type="image/webp" srcset="<?php echo esc_url( $img480_w ); ?> 480w, <?php echo esc_url( $img960_w ); ?> 960w" sizes="(min-width: 40rem) 12rem, 10rem">
      <img
        class="intro-portrait"
        src="<?php echo esc_url( $img480 ); ?>"
        srcset="<?php echo esc_url( $img480 ); ?> 480w, <?php echo esc_url( $img960 ); ?> 960w"
        sizes="(min-width: 40rem) 12rem, 10rem"
        width="480"
        height="480"
        alt="Black-and-white portrait of JuanMa Garrido, smiling, wearing a dark polo shirt.">
    </picture>
    <div>
      <h1 id="intro-heading" class="intro-hello">Hi. I’m JuanMa.</h1>
      <p class="intro-lead"><mark>Developer Relations since 2020.</mark> I connect products with the developers and AI agents who build on them, and I help them succeed and be effective: through documentation, tools, examples, articles and talks.</p>
    </div>
  </div>
  <section class="intro-manifesto" aria-labelledby="manifesto-heading">
    <h2 id="manifesto-heading" class="manifesto-eyebrow">As a DevRel</h2>
    <div class="manifesto-bridge">
      <p class="manifesto-side"><span class="side-label">For the product,</span> I represent the developers<span class="late-add-group"><span class="late-add"><span class="late-add-caret" aria-hidden="true"></span><span class="late-add-text"> and AI agents</span></span>.</span></p>
      <p class="manifesto-side"><span class="side-label">For the developers<span class="late-add-group"><span class="late-add"><span class="late-add-caret" aria-hidden="true"></span><span class="late-add-text"> and AI agents</span></span>,</span></span> I represent the product.</p>
    </div>
    <p class="manifesto-both">&hellip;and I keep the interests of both in mind, all the time.</p>
  </section>
</section>
<!-- /wp:html -->
