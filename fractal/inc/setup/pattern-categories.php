<?php
/**
 * Pattern Categories
 * 注册 Fractal 主题专用的样板分类（抽屉）。
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fractal_pattern_categories' ) ) :
	/**
	 * Register pattern categories.
	 * 注册 Fractal 主题专用的样板分类，便于用户在编辑器中快速查找特定场景的设计。
	 */
	function fractal_pattern_categories() {

		$block_pattern_categories = array(
			// 1. 落地页 (Landing Page) - 营销、转化页专用
			'fractal_landing_page' => array(
				'label'       => __( 'Landing Page', 'fractal' ),
				'description' => __( 'Patterns designed for marketing and conversion pages.', 'fractal' ),
			),
			
			// 2. 首页 (Front Page) - 首页布局组件
			'fractal_front_page' => array(
				'label'       => __( 'Front Page', 'fractal' ),
				'description' => __( 'Patterns specifically tailored for the homepage.', 'fractal' ),
			),

			// 3. 内页 (Inner Page) - 关于、服务、详情页布局
			'fractal_inner_page' => array(
				'label'       => __( 'Inner Page', 'fractal' ),
				'description' => __( 'Layouts for standard content pages like About or Services.', 'fractal' ),
			),

			// 4. Hero - 首屏区域
			'fractal_hero' => array(
				'label'       => __( 'Hero', 'fractal' ),
				'description' => __( 'Hero sections and page headers.', 'fractal' ),
			),

			// 5. Sections - 完整内容分区 (如核心优势、团队展示、图文布局等常用排版)
			'fractal_sections' => array(
				'label'       => __( 'Sections', 'fractal' ),
				'description' => __( 'Full width content sections like features, testimonials, team, etc.', 'fractal' ),
			),

			// 6. Components - UI 组件/小部件
			'fractal_components' => array(
				'label'       => __( 'Components', 'fractal' ),
				'description' => __( 'Small UI components like features, stats, pricing tables, etc.', 'fractal' ),
			),

			// 7. Form - 联系表单布局 (包含订阅表单)
			'fractal_form' => array(
				'label'       => __( 'Form', 'fractal' ),
				'description' => __( 'Contact forms, newsletters, and input layouts.', 'fractal' ),
			),

			// 8. Interactions - 互动/弹窗/特殊功能
			'fractal_interactions' => array(
				'label'       => __( 'Interactions', 'fractal' ),
				'description' => __( 'Interactive elements, modals, or special functional blocks.', 'fractal' ),
			),

			// 9. Dynamic Data - 动态数据/查询循环
			'fractal_dynamic' => array(
				'label'       => __( 'Dynamic Data', 'fractal' ),
				'description' => __( 'Patterns utilizing query loops, post meta bindings, and dynamic content.', 'fractal' ),
			),
		);

		// 遍历自定义分类数组，检查是否存在，避免重复注册，然后将其注册到 WordPress
		foreach ( $block_pattern_categories as $name => $properties ) {
			if ( ! WP_Block_Patterns_Registry::get_instance()->is_registered( $name ) ) {
				register_block_pattern_category( $name, $properties );
			}
		}
	}
endif;
add_action( 'init', 'fractal_pattern_categories' );
