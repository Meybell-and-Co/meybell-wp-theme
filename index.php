<?php
/**
 * Meybell Framework — Fallback Template
 *
 * Responsibility:
 * Renders WordPress content when no more specific template exists.
 *
 * Guiding Principle:
 * Every request should receive a meaningful response.
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="mnco-page">
    <div class="mnco-container">

        <?php if (! is_singular()) : ?>

            <header class="mnco-page-header">

                <h1>
                    <?php
                    if (is_archive()) {
                        the_archive_title();
                    } elseif (is_search()) {
                        esc_html_e('Search results', 'meybell-framework');
                    } elseif (is_404()) {
                        esc_html_e('Page not found', 'meybell-framework');
                    } else {
                        esc_html_e('Notes from the Field', 'meybell-framework');
                    }
                    ?>
                </h1>

            </header>

        <?php endif; ?>

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                    <?php if (is_singular()) : ?>

                        <h1><?php the_title(); ?></h1>

                        <div class="mnco-page-content">
                            <?php the_content(); ?>
                            <?php wp_link_pages(); ?>
                        </div>

                    <?php else : ?>

                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <?php the_excerpt(); ?>

                    <?php endif; ?>

                </article>

            <?php endwhile; ?>

            <?php if (! is_singular()) : ?>
                <?php the_posts_navigation(); ?>
            <?php endif; ?>

        <?php else : ?>

            <p>
                <?php esc_html_e('We couldn’t find what you were looking for.', 'meybell-framework'); ?>
            </p>

            <?php get_search_form(); ?>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
