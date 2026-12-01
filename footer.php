
<?php
/**
 * ================================================================
 * Meybell Framework
 * ----------------------------------------------------------------
 * File: footer.php
 *
 * Responsibility:
 * Renders the site footer and closes the HTML document.
 *
 * @package Meybell
 * ================================================================
 */

defined( 'ABSPATH' ) || exit;
?>

<footer class="mnco-footer">
	<div class="mnco-container">
		<p>
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
			<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
