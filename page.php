
<?php
/**
 * ================================================================
 * Meybell Framework
 * ----------------------------------------------------------------
 * File: page.php
 *
 * Responsibility:
 * Renders standard WordPress pages.
 *
 * Guiding Principle:
 * Content belongs in WordPress; presentation belongs in the theme.
 *
 * @package Meybell
 * ================================================================
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main-content" class="mnco-site">
	<?php while ( have_posts() ) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'mnco-page' ); ?>>
			<?php the_content(); ?>
		</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
