<?php
/**
 * Block Style Variations
 * 区块样式变体注册
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fractal_register_block_styles' ) ) :
	/**
	 * Register block styles during init.
	 * 在 init 钩子中注册所有区块样式
	 */
	function fractal_register_block_styles() {

		// -------------------------------------------------------------------------
		// 1. Group Block Styles (组区块样式)
		// -------------------------------------------------------------------------
		// 这些样式依赖于 theme.json 中的定义，这里负责注册名称使其在编辑器可见。

		$group_styles = array(
			'shadow-card'        => __( 'Card Container', 'fractal' ),
			'shadow-panel'       => __( 'Panel Container', 'fractal' ),
			'shadow-label'       => __( 'Label Container', 'fractal' ),
			'shadow-floating'    => __( 'Floating Effect', 'fractal' ),
			'inverse'            => __( 'Dark Section (Black BG)', 'fractal' ),
			'tertiary'           => __( 'Gray Section (Tertiary BG)', 'fractal' ),
			'article-item'       => __( 'Article Item (News Row)', 'fractal' ),
			'animate-fade-in-up' => __( 'Fade In Up (Animation)', 'fractal' ),
		);

		foreach ( $group_styles as $name => $label ) {
			register_block_style(
				'core/group',
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}

		// -------------------------------------------------------------------------
		// 2. Button Block Styles (按钮区块样式)
		// -------------------------------------------------------------------------

		register_block_style(
			'core/button',
			array(
				'name'  => 'contrast',
				'label' => __( 'Contrast Button (White)', 'fractal' ),
			)
		);

		// -------------------------------------------------------------------------
		// 3. Image Block Styles (图片区块样式)
		// -------------------------------------------------------------------------
		// 将 CSS 动画类也注册给图片区块使用

		register_block_style(
			'core/image',
			array(
				'name'  => 'animate-fade-in-up',
				'label' => __( 'Fade In Up (Animation)', 'fractal' ),
			)
		);

		// -------------------------------------------------------------------------
		// 4. List Block Styles (列表区块样式) - 借鉴 TT5
		// -------------------------------------------------------------------------
		// 这里展示了如何使用 inline_style 直接注入 CSS，无需修改 style.css。
		// 均使用 Unicode 字符代替图标，保持零依赖、极简风格。

		// 样式 A: 对号列表 (Checkmark) - 适合：服务优势、质检标准、包含项
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark List', 'fractal' ),
				'inline_style' => '
					ul.is-style-checkmark-list {
						list-style-type: "\2714"; /* 使用加粗对号，更扎实 */
					}
					ul.is-style-checkmark-list li {
						padding-inline-start: 1ch;
					}
				',
			)
		);

		// 样式 B: 叉号列表 (Cross) - 适合：避坑指南、错误示范、不包含项、竞品对比
		register_block_style(
			'core/list',
			array(
				'name'         => 'cross-list',
				'label'        => __( 'Cross List', 'fractal' ),
				'inline_style' => '
					ul.is-style-cross-list {
						list-style-type: "\2716"; /* 加粗叉号 */
					}
					ul.is-style-cross-list li {
						padding-inline-start: 1ch;
					}
				',
			)
		);

		// 样式 C: 箭头列表 (Arrow) - 适合：流程步骤、跳转链接、落地页引导
		register_block_style(
			'core/list',
			array(
				'name'         => 'arrow-list',
				'label'        => __( 'Arrow List', 'fractal' ),
				'inline_style' => '
					ul.is-style-arrow-list {
						list-style-type: "\2192"; /* 右箭头 */
					}
					ul.is-style-arrow-list li {
						padding-inline-start: 1ch;
					}
				',
			)
		);

		// 样式 D: 方块列表 (Square) - 适合：技术参数、规格列表、工业数据
		register_block_style(
			'core/list',
			array(
				'name'         => 'square-list',
				'label'        => __( 'Square List', 'fractal' ),
				'inline_style' => '
					ul.is-style-square-list {
						list-style-type: "\25A0"; /* 实心方块 */
					}
					ul.is-style-square-list li {
						padding-inline-start: 1ch;
					}
				',
			)
		);

		// 样式 E: 加号列表 (Plus) - 适合：增值服务、扩展功能、优点罗列
		register_block_style(
			'core/list',
			array(
				'name'         => 'plus-list',
				'label'        => __( 'Plus List', 'fractal' ),
				'inline_style' => '
					ul.is-style-plus-list {
						list-style-type: "\002B"; /* 加号 */
					}
					ul.is-style-plus-list li {
						padding-inline-start: 1ch;
					}
				',
			)
		);
	}
endif;
add_action( 'init', 'fractal_register_block_styles' );