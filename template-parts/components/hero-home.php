
<?php
/**
 * Meybell Framework
 *
 * Component: Homepage Hero
 *
 * @package meybell-framework
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="mnco-hero" aria-labelledby="mnco-hero-title">
	<div class="mnco-container mnco-hero__inner">

		<p class="mnco-hero__eyebrow">
			Meybell &amp; Co.
		</p>

		<h1 id="mnco-hero-title" class="mnco-hero__title">
			Clarity before cleverness.
		</h1>

		<p class="mnco-hero__description">
			Thoughtful design, practical systems, and creative
			problem-solving for organizations ready to move forward.
		</p>

		<a
			class="mnco-hero__action"
			href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"
		>
			Start a Conversation
			<span aria-hidden="true">&rarr;</span>
		</a>

	</div>
</section>
