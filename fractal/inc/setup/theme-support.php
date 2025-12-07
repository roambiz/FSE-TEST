<?php
/**
 * Theme Support Registration
 * 注册主题对 WordPress 核心功能的各项支持。
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fractal_theme_support' ) ) :
	/**
	 * Sets up theme defaults.
	 * 设置主题默认值并注册各种 WordPress 功能支持。
	 */
	function fractal_theme_support() {
		// 1. 国际化支持 (I18n)
		// 使主题支持翻译
		load_theme_textdomain( 'fractal', get_template_directory() . '/languages' );

		// 2. 区块编辑器特定支持
		// 加载核心区块的默认样式 (Opinionated Styles)
		// 包含引用块、表格块等基础美化
		add_theme_support( 'wp-block-styles' );

		// 关键：加载编辑器样式
		// 确保后台编辑器能读取 style.css 中的样式，实现所见即所得
		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'fractal_theme_support' );
