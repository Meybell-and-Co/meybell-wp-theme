<?php
/**
 * Meybell Framework — Homepage
 *
 * Assembles the homepage from reusable components.
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;

get_header();
?>

<main id="main-content" class="mnco-home">

    <?php
    get_template_part('template-parts/components/hero', 'home');
    get_template_part('template-parts/components/bridge/bridge');
    get_template_part('template-parts/components/capabilities/capabilities');
    get_template_part('template-parts/components/selected-work/selected-work');
    get_template_part('template-parts/components/process/process');
    get_template_part('template-parts/components/callout/callout');
    ?>

</main>

<?php get_footer(); ?>
