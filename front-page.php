
<?php
/**
 * ================================================================
 * Meybell Framework
 * ----------------------------------------------------------------
 * File: front-page.php
 *
 * Responsibility:
 * Assembles the site's front page from reusable components.
 *
 * Guiding Principle:
 * Pages compose components; components define presentation.
 *
 * @package meybell-framework
 * ================================================================
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main-content" class="mnco-page mnco-home">

	<?php
	get_template_part(
		'template-parts/components/hero',
		'home'
	);
	?>

</main>

<?php
get_footer();
