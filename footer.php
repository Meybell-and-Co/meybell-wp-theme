<?php
/**
 * Meybell Framework - Site Footer
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;
?>

<footer class="mnco-site-footer">

    <div class="mnco-container">

        <div class="mnco-footer-grid">

            <div class="mnco-footer-brand">

                <a href="<?php echo esc_url(home_url('/')); ?>"
                   aria-label="Meybell &amp; Co. - Home">

                    <img
                        class="mnco-footer-logo"
                        src="https://assets.meybell.com/brand/logos/mnco-logo-full-color-cream.svg?v=2"
                        alt="Meybell &amp; Co."
                        width="220"
                        height="80"
                        loading="lazy"
                        decoding="async">

                </a>

                <p class="mnco-footer-tagline">
                    Beautifully practical.
                </p>

                <p class="mnco-footer-description">
                    Design, technology and operations consultancy.
                </p>

                <p class="mnco-footer-location">
                    Kansas City, Missouri
                </p>

            </div>

            <div class="mnco-footer-explore">

                <h2 class="mnco-footer-heading">Explore</h2>

                <nav aria-label="Footer navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => has_nav_menu('footer')
                            ? 'footer'
                            : 'primary',
                        'container' => false,
                        'menu_class' => 'mnco-footer-links',
                        'fallback_cb' => false,
                        'depth' => 1,
                    ));
                    ?>
                </nav>

            </div>

            <div class="mnco-footer-connect">

                <h2 class="mnco-footer-heading">Connect</h2>

                <ul class="mnco-footer-links">
                    <li>
                        <a href="mailto:ideas@meybell.com">
                            Email us
                        </a>
                    </li>
                </ul>

                <?php if (has_nav_menu('social')) : ?>

                    <nav aria-label="Social media">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'social',
                            'container' => false,
                            'menu_class' => 'mnco-footer-links',
                            'fallback_cb' => false,
                            'depth' => 1,
                        ));
                        ?>
                    </nav>

                <?php endif; ?>

            </div>

        </div>

        <div class="mnco-footer-bottom">

            <p>
                &copy; <?php echo esc_html(wp_date('Y')); ?>
                Meybell &amp; Co., LLC
            </p>

            <?php if (get_privacy_policy_url()) : ?>
                <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">
                    Privacy Policy
                </a>
            <?php endif; ?>

        </div>

    </div>

</footer>

</div><!-- .mnco-site -->

<?php wp_footer(); ?>
</body>
</html>
