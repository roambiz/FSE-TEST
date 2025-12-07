# Fractal Framework

**Contributors:** YourName
**Tags:** full-site-editing, block-theme, minimalist, one-column, custom-colors, custom-menu, editor-style, featured-images, full-width-template, wide-blocks
**Requires at least:** 6.4
**Tested up to:** 6.5
**Stable tag:** 1.0.0
**License:** GPLv2 or later
**License URI:** http://www.gnu.org/licenses/gpl-2.0.html

Fractal Framework is a highly extensible WordPress Block Theme (FSE) skeleton based on theme.json V3 standards.

## Description

> "From Basic Shapes to Infinite Possibilities."

Fractal Framework is not just a theme; it is a production-grade architecture designed for professional B2B and manufacturing websites. It adopts a strict "Typography-Driven" design philosophy and Material Design 3 spatial concepts.

### Key Features:

*   **Strict V3 Compliance:** Built entirely on the latest WordPress `theme.json` V3 schema.
*   **Local Static Fonts:** Optimized Inter 18pt font stack for pixel-perfect rendering on Windows and Mac.
*   **Fluid Typography & Spacing:** Automated `clamp()` calculations for seamless mobile adaptation.
*   **Shadow-as-Border:** A sophisticated shadow system mimicking physical borders (M3 inspired).
*   **Variations System:** Pre-configured block variations for rapid UI construction.

## Installation

1.  Upload the theme folder to your `/wp-content/themes/` directory.
2.  **Crucial Step:** Ensure the font files are present. You must upload the 6 static `.woff2` files (Inter 18pt series) to `assets/fonts/inter/`.
3.  Activate the theme through the 'Appearance' menu in WordPress.
4.  *(Optional)* No plugins are required, but the "Create Block Theme" plugin is recommended for exporting changes.

## Developer Notes

*   **Font Source:** We use the static version of Inter (18pt optical size) to ensure solid rendering weights, avoiding the "thinning" issue of variable fonts on specific OS.
*   **Border Logic:** While border settings are enabled, the design system encourages using the card shadow preset to create borders.
*   **PHP Registration:** Remember to register block styles (like `shadow-card`, `contrast button`) in `functions.php`.

## Changelog

### 1.0
*   Initial release.
*   Implemented Fluid Spacing (Step 10-100).
*   Integrated Local Inter Fonts (300-800).
*   Added custom templates: Front Page, Landing Page, Full Width Page.

---

# Fractal Framework: Theme.json (V3) 架构文档

**版本:** 1.0 Gold Master
**基于标准:** WordPress Theme JSON V3
**最后更新:** 2025
**核心理念:** "From Basic Shapes to Infinite Possibilities"

## 1. 概述 (Overview)

Fractal Framework 是一个高度可扩展的 WordPress 全站编辑 (FSE) 主题骨架。本配置文件 (`theme.json`) 是框架的大脑，它定义了网站的物理规则（颜色、排版、间距）和全局外观。

## 2. 设置 (Settings) - 物理规则

### 2.1 调色板 (Color Palette)

**策略：** 采用 “结构层”与“交互层”分离 的语义化命名。

*   **Base (Background) / `#ffffff`:** 网页基础底色。
*   **Contrast (Background) / `#000000`:** 深色背景。
*   **Primary / `#000000`:** 核心交互色。虽然色值同 Contrast，但语义不同，方便独立换色。
*   **Secondary / `#ffffff`:** 次要交互色。
*   **Tertiary (Background) / `#f8f8f8`:** 浅灰背景，用于区分层级。
*   **Accent (Border Gray) / `#e0e0e0`:** 边框与装饰线专用色。

### 2.2 排版系统 (Typography)

**设计决策：** 经历“可变字体”与“静态字体”的对比测试。
**最终选择：** 本地静态字体 (Local Static Fonts)。

*   **字体源：** Inter 18pt 系列 (文本优化版)。
*   **原因：** 解决可变字体在 Windows 下渲染发虚、笔画过细的问题，追求极致的“扎实”质感。
*   **配置：** 加载 6 个字重 (300, 400, 500, 600, 700, 800)。
*   **流体排版：** 开启 `fluid: true`，适配移动端大标题。

### 2.3 间距系统 (Spacing)

**设计决策：** 全面拥抱 流体间距 (Fluid Spacing)。
**技术：** `clamp()` 函数。

*   **逻辑：**
    *   **Step 10-40 (小间距)：** 固定 rem，保证组件紧凑。
    *   **Step 50-100 (大间距)：** 流体缩放。例：Step 90 (桌面 6rem -> 手机 3.5rem)。

### 2.4 阴影与边框 (Shadow & Border)

**设计决策：** 借鉴 Material Design 3，“以阴影模拟边框”。
**Border：** 功能全开启 (`true`) 以保持灵活性，但推荐使用阴影。

*   **Shadow 预设：**
    *   **Card (Border):** 模拟 1px 实线边框。
    *   **Panel:** 低层级悬浮。
    *   **Label:** 中层级悬浮。
    *   **Floating:** 高层级悬浮。

## 3. 样式 (Styles) - 全局外观

### 3.1 根元素与基础元素

*   **全局：** 强制 Base 背景，Contrast 文字。
*   **链接：** 借鉴 TT5，移除了导航和标题的默认下划线，仅保留正文链接交互。
*   **按钮：**
    *   **智能 Hover：** 采用 `color-mix(in srgb, ...)`，悬浮时背景自动混合 15% 白色，无需硬编码颜色。
*   **列表：** 借鉴 TT5，为 `li` 增加 `0.5rem` 间距，提升可读性。

### 3.2 区块变体 (定义)

*   **Group:** 定义了 `shadow-card`, `inverse` (黑底), `tertiary` (灰底), `article-item` (新闻列表专用样式)。
*   **Button:** 定义了 `contrast` (白底黑字)。
*   **Read More:** 定义为大写、半粗、底部黑线边框风格。

## 4. 模板与部件 (Templates & Parts)

### 4.1 自定义模板

*   **Landing Page (`blank`):** 无头无尾。
*   **Full Width Page (`full-width`):** 保留标题，全宽内容。
*   **Front Page (`page-no-title`):** 首页专用。移除系统 H1，由 Hero 区块接管视觉。

### 4.2 模板部件

*   **Header / Footer:** 标准。
*   **Footer Columns:** 专用于复杂的 3 列页脚。
*   **Newsletter / Contact:** 全局功能部件。
*   **Interactions:** 全局交互/弹窗挂载点。

## 5. 灾难恢复提示词 (AI Recovery Prompts)

如果文件丢失，发送以下 Prompt 给 AI 以复现配置：

### Prompt:

```text
我需要重建 "Fractal Framework" 的 WordPress theme.json (V3) 文件。

配置模式开关 (Configuration Mode):
请生成 [Full Framework Mode] (默认)。
解释：
Full Framework Mode: 显式列出 V3 标准下的所有 settings 选项（即使是 false），方便后续开发修改开关。
Production Mode: 仅输出为 true 或已修改的选项，代码更精简。

核心技术要求：
1. 基础架构：Schema V3，开启 appearanceTools, rootPaddingAware。
2. 色彩系统：语义化调色板 (Base, Contrast, Primary, Secondary, Tertiary, Accent)。Base/Secondary=White, Contrast/Primary=Black, Tertiary=#f8f8f8, Accent=#e0e0e0。
3. 字体策略：本地静态字体 (Local Static Fonts)。必须使用 Inter 18pt 系列路径 (./assets/fonts/inter/subset-Inter18pt-{Weight}.woff2)。加载 6 个字重 (300, 400, 500, 600, 700, 800)。
4. 流体间距：定义 Step 10-100。Step 50 以上必须使用 clamp() 函数适配移动端（如 Step 90: 6rem -> 3.5rem）。
5. 阴影系统：基于 M3 标准，设置 4 个语义化预设：Card (模拟1px边框), Panel, Label, Floating。

全局样式：
- 默认黑底白字逻辑。
- 导航/标题链接无下划线。
- 按钮 Hover 使用 color-mix 混合 15% 白色。
- 列表项 li 增加 0.5rem 间距。
- core/read-more 样式：大写、半粗、底部 2px 黑边框。

变体定义 (Styles):
- Group: inverse, tertiary, shadow-card, article-item。
- Button: contrast。

模板架构：注册 Landing Page (blank), Full Width Page, Front Page (page-no-title)。
部件注册：Header, Footer, Footer Columns, Sidebar, Newsletter, Contact, Interactions。

请直接生成完整的 JSON 代码。