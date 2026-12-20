<?php

/**
 * ================================================================
 * Meybell Framework
 * ----------------------------------------------------------------
 * File: enqueue.php
 *
 * Responsibility:
 * Registers and enqueues the theme's front-end assets.
 *
 * Guiding Principle:
 * Load only the assets required for the current request.
 *
 * This file is responsible for stylesheets, JavaScript,
 * asset versioning, and loading dependencies through the
 * WordPress enqueue system.
 *
 * Related Files:
 * - setup.php
 * - editor.php
 *
 * @package meybell-framework
 * ================================================================
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Enqueues the theme's front-end assets.
 *
 * @return void
 */

/**
 * Enqueues the theme's front-end assets.
 *
 * @return void
 */
function mnco_enqueue_assets()
{
	$theme_version = wp_get_theme()->get('Version');

	$fonts_css_path = get_template_directory() . '/assets/css/fonts.css';
	$main_css_path  = get_template_directory() . '/assets/css/main.css';

	$fonts_css_version = file_exists($fonts_css_path)
		? filemtime($fonts_css_path)
		: $theme_version;

	$main_css_version = file_exists($main_css_path)
		? filemtime($main_css_path)
		: $theme_version;

	wp_enqueue_style(
		'mnco-style',
		get_stylesheet_uri(),
		array(),
		$theme_version
	);

	wp_enqueue_style(
		'mnco-fonts',
		get_template_directory_uri() . '/assets/css/fonts.css',
		array('mnco-style'),
		$fonts_css_version
	);

	wp_enqueue_style(
		'mnco-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array('mnco-fonts'),
		$main_css_version
	);
}

add_action('wp_enqueue_scripts', 'mnco_enqueue_assets');
