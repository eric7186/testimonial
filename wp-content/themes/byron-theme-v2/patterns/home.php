<?php
/**
 * Title: home
 * Slug: blank-block-starter-v2/home
 * Inserter: no
 */
?>
<!-- wp:template-part {"slug":"header","tagName":"header","className":"site-header"} /-->

<!-- wp:group {"tagName":"main","className":"","layout":{"type":"constrained"}} -->
<main class="wp-block-group"><!-- wp:heading {"level":1,"align":"wide","className":"","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<h1 class="wp-block-heading alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><?php esc_html_e('Blog Page', 'blank-block-starter-v2');?></h1>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"blank-block-starter-v2/post-grid"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","className":"site-footer"} /-->