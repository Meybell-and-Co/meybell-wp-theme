<?php

/**
 * Meybell Framework — Site Header
 *
 * @package Meybell_Framework
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<a class="mnco-skip-link screen-reader-text" href="#main-content">
		<?php esc_html_e('Skip to content', 'meybell'); ?>
	</a>

	<div class="mnco-site">

		<header class="mnco-site-header">
			<div class="mnco-container mnco-header-inner">

				<a
					class="mnco-site-brand"
					href="<?php echo esc_url(home_url('/')); ?>"
					aria-label="<?php esc_attr_e('Meybell & Co. — Home', 'meybell'); ?>">
					<?php bloginfo('name'); ?>
				</a>

				<nav class="mnco-primary-nav" aria-label="<?php esc_attr_e('Primary navigation', 'meybell'); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'mnco-nav-list',
							'fallback_cb'    => false,
							'depth'          => 1,
						)
					);
					?>
				</nav>

			</div>
		</header>
