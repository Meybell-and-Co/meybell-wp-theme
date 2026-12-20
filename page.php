<?php

/**
 * Meybell Framework — Standard Page
 *
 * Responsibility:
 * Renders standard WordPress pages.
 *
 * Guiding Principle:
 * Content belongs in WordPress.
 * Presentation belongs in the theme.
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="mnco-page">

	<?php while (have_posts()) : the_post(); ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

			<div class="mnco-container">

				<header class="mnco-page-header">
					<h1><?php the_title(); ?></h1>
				</header>

				<div class="mnco-page-content">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>

			</div>

		</article>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>
