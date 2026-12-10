<?php
namespace LTMCore\Blocks\Shared;

/**
 * The Custom block style's "Block elements color": one colour that recolours
 * everything the Pink/Blue styles do (heading line, links, buttons, accents),
 * so choosing Custom no longer drops a block back to the default green.
 *
 * The colour is the block's `blockElementsColor` attribute, declared in each
 * consuming block's block.json and set from the Styles tab by
 * src/shared/custom-colors.js. It reaches CSS as custom properties on the
 * block wrapper -- the same reason as HeadingLineColor: ACF's editor preview
 * keeps custom properties but drops `!important` inline values. Each block's
 * style.scss applies them under `.has-block-elements-color`.
 *
 * @package LTMCore
 */
class BlockElementsColor {

	/**
	 * Opacity of the pale tint used for button shadows and similar accents --
	 * what the Pink/Blue styles use: $pink_shadow is $primary-pink at ~10% over
	 * white, $primary_blue_shadow is $primary-blue at ~10%.
	 */
	const TINT_OPACITY = 0.1;

	/**
	 * The wrapper class that switches on the block's Custom colour rules, or ''.
	 *
	 * @param array $block The ACF block array.
	 * @return string
	 */
	public static function class_name( array $block ): string {
		return self::color( $block ) ? 'has-block-elements-color' : '';
	}

	/**
	 * Custom properties for the wrapper's `style` attribute, or ''.
	 *
	 * @param array $block The ACF block array.
	 * @return string
	 */
	public static function style( array $block ): string {
		$color = self::color( $block );

		if ( ! $color ) {
			return '';
		}

		$hex = ltrim( $color, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}

		// The tint is 8-digit hex (#rrggbbaa), not rgba(): get_block_wrapper_attributes()
		// runs `style` through safecss_filter_attr(), which drops any declaration
		// containing a CSS function other than a few (var, calc, url, ...).
		return sprintf(
			'--ltm-block-color: #%1$s; --ltm-block-color-tint: #%1$s%2$02x;',
			$hex,
			(int) round( self::TINT_OPACITY * 255 )
		);
	}

	/**
	 * The block's colour, only under the Custom style and only if a valid hex.
	 *
	 * @param array $block The ACF block array.
	 * @return string|null
	 */
	private static function color( array $block ): ?string {
		if ( ! in_array( 'is-style-custom', explode( ' ', $block['className'] ?? '' ), true ) ) {
			return null;
		}

		return sanitize_hex_color( $block['blockElementsColor'] ?? '' ) ?: null;
	}
}
