<?php
/**
 * Title: Newsletter sign-up
 * Slug: appcave/newsletter
 * Categories: appcave, call-to-action
 * Keywords: newsletter, email, subscribe, updates, sign up, form
 * Viewport Width: 1280
 * Description: Card with a heading and text next to a form slot. The theme does not send email or store addresses: replace the slot's text with the sign-up form block of your newsletter service's plugin. Email fields, buttons, hints and error messages placed in the slot are styled to match the design. Source: design/Sections.dc.html section J.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","layout":{"type":"constrained"}} -->
<section id="updates" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-news","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-news">
		<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-section__head">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><strong>@</strong><?php echo esc_html__( 'Updates', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading" id="news-title"><?php echo esc_html__( 'Get notified about new versions', 'appcave' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"is-style-lede"} -->
			<p class="is-style-lede"><?php echo esc_html__( 'One short email per release. Unsubscribe any time.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-news__form","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-news__form">
			<!-- wp:paragraph {"className":"appcave-news__slot"} -->
			<p class="appcave-news__slot"><strong><?php echo esc_html__( 'Sign-up form goes here', 'appcave' ); ?></strong><br><?php echo esc_html__( 'Replace this box with the form block from your newsletter plugin. Ask for the email address only, and say what you will send.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
