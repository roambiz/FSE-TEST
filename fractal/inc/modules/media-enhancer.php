<?php
/**
 * Media Enhancer
 * 优化媒体上传体验和 SEO 自动化。
 *
 * @package Fractal
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. 强制上传文件名为小写
 * 解决 Linux 服务器大小写敏感导致的 404 问题，保持 URL 规范。
 */
add_filter( 'sanitize_file_name', 'mb_strtolower' );


if ( ! function_exists( 'fractal_auto_set_media_metadata' ) ) :
	/**
	 * 2. 自动根据文件名设置附件元数据 (ALT 文本和标题)
	 * 挂载点: add_attachment (仅在附件首次创建时触发，最高效)
	 * 适用于所有媒体类型 (图片、PDF、视频等)，不区分类型，统一处理。
	 *
	 * @param int $attachment_id 附件 ID.
	 */
	function fractal_auto_set_media_metadata( $attachment_id ) {
		
		// 检查是否已经有 ALT (虽然非图片文件不常显示ALT，但统一检查逻辑更简单)
		if ( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) {
			return;
		}

		// 获取文件路径
		$file = get_attached_file( $attachment_id );
		if ( ! $file ) {
			return;
		}

		// 从文件名获取基础名称 (去掉路径和扩展名)
		$filename = pathinfo( $file, PATHINFO_FILENAME );

		// 清理文件名:
		// 1. 将 - 和 _ 替换为空格
		// 2. 过滤掉特殊字符
		$alt_text = sanitize_text_field( str_replace( array( '-', '_' ), ' ', $filename ) );

		// 美化: 首字母大写 (例如 "my-new-product" -> "My new product")
		$alt_text = ucfirst( $alt_text );

		// 更新元数据
		if ( ! empty( $alt_text ) ) {
			// 1. 设置 ALT 文本 (为所有媒体设置，简单统一)
			update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt_text );
			
			// 2. 同时也自动设置附件的“标题”(Title)
			// 这对所有文件类型（视频、PDF）在媒体库中的查找和管理都非常有帮助
			$post_update = array(
				'ID'         => $attachment_id,
				'post_title' => $alt_text,
			);
			wp_update_post( $post_update );
		}
	}
endif;
add_action( 'add_attachment', 'fractal_auto_set_media_metadata' );


/**
 * 3. 修复媒体库中 SVG 的显示问题
 * WordPress 媒体库默认无法正确缩放 SVG 预览图，此 CSS 强制其正确显示。
 * * 即使上传功能在外部插件中管理，主题保留此显示修复也是有益的，
 * * 确保已存在的 SVG 资源在后台能被正确预览。
 */
if ( ! function_exists( 'fractal_fix_svg_display' ) ) :
	function fractal_fix_svg_display() {
		echo '<style>
			.attachment-266x266, .thumbnail img {
				 width: 100% !important; height: auto !important;
			}
			</style>';
	}
endif;
add_action( 'admin_head', 'fractal_fix_svg_display' );
