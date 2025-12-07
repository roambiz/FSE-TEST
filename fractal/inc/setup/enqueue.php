<?php
/**
 * Enqueue Scripts and Styles
 * 加载前台所需的样式表和脚本文件。
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fractal_enqueue_scripts' ) ) :
	/**
	 * Enqueue frontend assets.
	 * 注册并加载主题的主样式表，包含智能版本控制和内联性能优化。
	 */
	function fractal_enqueue_scripts() {
		/**
		 * 1. 智能判断版本后缀
		 * 如果开启了 SCRIPT_DEBUG (调试模式)，加载未压缩版；否则加载 .min 版。
		 */
		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : ''; 
		
		$version = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? time() : FRACTAL_VERSION;
		$filename = 'style' . $suffix . '.css';

		// 注册并入列主样式表
		wp_enqueue_style(
			'fractal-style',
			get_parent_theme_file_uri( $filename ), // URL 地址 (给浏览器用)
			array(),
			$version
		);

		/**
		 * 2. 性能优化关键点 (TT5 #63007)
		 * 将文件的物理路径绑定到样式句柄上。
		 * 允许 WordPress 核心检查文件大小，并在文件较小时直接内联 CSS，减少 HTTP 请求。
		 */
		wp_style_add_data(
			'fractal-style',
			'path',
			get_parent_theme_file_path( $filename ) // 物理路径 (给服务器读取文件用)
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'fractal_enqueue_scripts' );
