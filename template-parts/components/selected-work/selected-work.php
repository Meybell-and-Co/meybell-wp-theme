<?php
/**
 * Meybell Framework - Selected Work
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;
?>

<section class="mnco-section mnco-selected-work"
         aria-labelledby="mnco-work-title">

    <div class="mnco-container">

        <p class="mnco-section-eyebrow">Selected work</p>

        <h2 id="mnco-work-title" class="mnco-section-title">
            Good work, in practice.
        </h2>

        <div class="mnco-work-grid">

            <article class="mnco-work-item mnco-work-featured">
                <p class="mnco-section-eyebrow">Featured project</p>
                <h3>Tera Miranda</h3>
                <p>Brand identity &amp; communications</p>
            </article>

            <article class="mnco-work-item">
                <p class="mnco-section-eyebrow">Selected project</p>
                <h3>First Hand</h3>
            </article>

        </div>

        <a class="mnco-editorial-link"
           href="<?php echo esc_url(home_url('/work/')); ?>">
            Explore Our Work
            <span aria-hidden="true">&nearr;</span>
        </a>

    </div>

</section>
