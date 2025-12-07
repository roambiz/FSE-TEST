<?php
/**
 * Disable Bloat & Optimize Performance
 * 清理 WordPress 默认的臃肿功能，为 FSE 主题瘦身。
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fractal_disable_bloat' ) ) :
	/**
	 * Cleanup HEAD and disable unnecessary features.
	 * 挂载点: init
	 */
	function fractal_disable_bloat() {

		// 1. 清理 HTML <head> 中的无用标签
		
		// 移除离线编辑器接口 (RSD/XML-RPC)
		remove_action( 'wp_head', 'rsd_link' );
		
		// 移除 Windows Live Writer 配置文件链接
		remove_action( 'wp_head', 'wlwmanifest_link' );
		
		// 移除 WordPress 版本号 (安全加固)
		remove_action( 'wp_head', 'wp_generator' );
		
		// 移除短链接 (例如 ?p=123)
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );

		// 移除 REST API 头部链接 (wp-json)
		remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
		remove_action( 'template_redirect', 'rest_output_link_header', 11, 0 );

		// 2. 禁用远程区块样板 (Remote Patterns)
		// 避免编辑器加载默认云端样板或第三方 API，确保设计一致性并提升加载速度
		add_filter( 'should_load_remote_block_patterns', '__return_false' );

		// 3. 移除所有 Generator 元标签
		add_filter( 'the_generator', '__return_false' );
	}
endif;
add_action( 'init', 'fractal_disable_bloat' );


/**
 * 4. 移除核心默认样板 (Core Patterns)
 * 确保编辑器“样板”面板只显示主题自定义样板，保持设计纯净。
 */
if ( ! function_exists( 'fractal_remove_core_patterns' ) ) :
	function fractal_remove_core_patterns() {
		remove_theme_support( 'core-block-patterns' );
	}
endif;
add_action( 'after_setup_theme', 'fractal_remove_core_patterns' );

/**
 * 5. 仅移除 Admin Bar 中的 WordPress Logo
 */
if ( ! function_exists( 'fractal_remove_admin_bar_logo' ) ) :
	function fractal_remove_admin_bar_logo( $wp_admin_bar ) {
		$wp_admin_bar->remove_node( 'wp-logo' );
	}
endif;
add_action( 'admin_bar_menu', 'fractal_remove_admin_bar_logo', 999 );