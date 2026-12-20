<?php

/**
 * Meybell Framework — Site Header
 *
 * @package Meybell_Framework
 */

if (! defined('ABSPATH')) {
	exit;
}

$primary_items = array();

if (has_nav_menu('primary')) {
	$locations = get_nav_menu_locations();
	$menu      = wp_get_nav_menu_object($locations['primary']);

	if ($menu) {
		$primary_items = wp_get_nav_menu_items($menu->term_id);
	}
}

$primary_items = is_array($primary_items)
	? array_values(array_filter($primary_items, function ($item) {
		return '0' === (string) $item->menu_item_parent;
	}))
	: array();

$left_items  = array_slice($primary_items, 0, 2);
$right_items = array_slice($primary_items, 2);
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
		<?php esc_html_e('Skip to content', 'meybell-framework'); ?>
	</a>

	<div class="mnco-site">
		<header class="mnco-site-header">
			<div class="mnco-container mnco-header-inner">

				<nav class="mnco-primary-nav mnco-nav-left"
					aria-label="Primary navigation, first group">
					<ul class="mnco-nav-list">
						<?php foreach ($left_items as $item) : ?>
							<li>
								<a href="<?php echo esc_url($item->url); ?>">
									<?php echo esc_html($item->title); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>

				<a class="mnco-site-brand"
					href="<?php echo esc_url(home_url('/')); ?>"
					aria-label="<?php esc_attr_e('Meybell & Co. — Home', 'meybell-framework'); ?>">
					<img
						src="https://assets.meybell.com/brand/logos/mnco-logo-full-color-cream.svg?v=2"
						alt=""
						width="220"
						height="80"
						decoding="async">
				</a>

				<nav class="mnco-primary-nav mnco-nav-right"
					aria-label="Primary navigation, second group">
					<ul class="mnco-nav-list">
						<?php foreach ($right_items as $item) : ?>
							<li class="<?php echo esc_attr(implode(' ', (array) $item->classes)); ?>">
								<a href="<?php echo esc_url($item->url); ?>">
									<?php echo esc_html($item->title); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>

			</div>
		</header>
