
<?php
/**
 * ================================================================
 * Meybell Framework
 * ----------------------------------------------------------------
 * File: header.php
 *
 * Responsibility:
 * Opens the HTML document and renders the site header.
 *
 * Guiding Principle:
 * Structure first; presentation through reusable components.
 *
 * @package Meybell
 * ================================================================
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="mnco-skip-link screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'meybell-framework' ); ?>
</a>

<header class="mnco-header" role="banner">
	<div class="mnco-container">
		<p class="mnco-site-title">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
			</a>
		</p>
	</div>
</header>
