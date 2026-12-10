<?php
namespace LTMCore\Blocks\Shared;

/**
 * Custom colour for the line under an event block's `.bordered-title` heading.
 *
 * The colour is the block's `headingLineColor` attribute, declared in each
 * consuming block's block.json and set from the Styles tab by
 * src/shared/heading-line-color.js. Same attribute-driven approach as the
 * custom colours in event-navigation-menu-block.
 *
 * @package LTMCore
 */
class HeadingLineColor {

	/**
	 * Extra attributes for a block's `.bordered-title` element, or '' unless the
	 * Custom block style is selected and a (valid) colour is set.
	 *
	 * The colour travels as a CSS custom property, applied by the
	 * `[data-heading-line-color]` rule in src/shared/heading-line-color/style.scss.
	 * It can't be an inline `border-bottom-color: … !important`: ACF rebuilds
	 * the editor preview as React elements, turning `style` into a React style
	 * object, and React drops any value carrying `!important` -- so the line
	 * never changed in the editor. Custom properties and data-* attributes pass
	 * through ACF's parser untouched, and the `!important` (needed to beat the
	 * theme's Pink/Blue rules) lives in the stylesheet instead.
	 *
	 * @param array $block The ACF block array.
	 * @return string
	 */
	public static function attributes( array $block ): string {
		if ( ! in_array( 'is-style-custom', explode( ' ', $block['className'] ?? '' ), true ) ) {
			return '';
		}

		$color = sanitize_hex_color( $block['headingLineColor'] ?? '' );

		if ( ! $color ) {
			return '';
		}

		return sprintf( ' data-heading-line-color style="%s"', esc_attr( "--ltm-heading-line-color: {$color};" ) );
	}
}
