<?php
/**
 * Fractal Framework functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// 定义版本号常量，方便缓存管理
if ( ! defined( 'FRACTAL_VERSION' ) ) {
	define( 'FRACTAL_VERSION', '1.0.0' );
}

/**
 * Load Core Features
 * 加载核心功能模块 - 结构化引用
 */

// 1. Setup (基础设置与初始化)
require_once get_template_directory() . '/inc/setup/theme-support.php';
require_once get_template_directory() . '/inc/setup/enqueue.php';
require_once get_template_directory() . '/inc/setup/disable-bloat.php';
require_once get_template_directory() . '/inc/setup/pattern-categories.php';

// 2. Features (特定的功能特性)
require_once get_template_directory() . '/inc/features/block-style-variations.php';

// 3. Modules (独立的功能模块)
require_once get_template_directory() . '/inc/modules/media-enhancer.php';
