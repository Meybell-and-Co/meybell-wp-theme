<?php
/**
 * Meybell Framework - Social Navigation
 *
 * @package Meybell_Framework
 */

defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
    register_nav_menu(
        'social',
        __('Social Links', 'meybell-framework')
    );
});
