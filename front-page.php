<?php

/**
 * Meybell Framework — Homepage
 *
 * Responsibility:
 * Assembles the homepage from reusable components.
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="mnco-home">

	<?php get_template_part('template-parts/components/hero', 'home'); ?>

</main>

<?php get_footer(); ?>
